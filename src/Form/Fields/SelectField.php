<?php
declare(strict_types=1);

namespace Newtron\Core\Form\Fields;

use Newtron\Core\Form\AbstractFieldType;
use Newtron\Core\Form\HtmlAttribute;

class SelectField extends AbstractFieldType {
  #[HtmlAttribute]
  private bool $multiple;
  #[HtmlAttribute]
  private int $size;

  private array $options = [];
  private mixed $selectedValue = null;
  private array $selectedValues = [];

  public function options(array $options): self {
    $this->options = $options;
    return $this;
  }

  public function multiple(bool $multiple = true): self {
    $this->multiple = $multiple;
    $this->alwaysPopulate = $multiple;
    return $this;
  }

  public function size(int $size): self {
    $this->size = $size;
    return $this;
  }

  public function setValue(mixed $value): void {
    if ($this->multiple ?? false) {
      $this->selectedValues = is_array($value) ? $value : ($value !== null ? [$value] : []);
    } else {
      $this->selectedValue = $value;
    }
  }

  public function getValue(): mixed {
    return ($this->multiple ?? false) ? $this->selectedValues : $this->selectedValue;
  }

  public function selected(mixed $value): self {
    if ($this->multiple ?? false) {
      $this->selectedValues = is_array($value) ? $value : [$value];
    } else {
      $this->selectedValue = $value;
    }
    return $this;
  }

  public function render(): string {
    $optionsHtml = '';
    foreach ($this->options as $value => $label) {
      if (is_array($label)) {
        $optgroupHtml = '';
        foreach ($label as $optValue => $optLabel) {
          $isSelected = $this->isSelected($optValue) ? 'selected' : '';
          $optgroupHtml .= sprintf(
            '<option value="%s" %s>%s</option>',
            htmlspecialchars($optValue, ENT_QUOTES),
            $isSelected,
            htmlspecialchars($optLabel, ENT_QUOTES),
          );
        }
        $optionsHtml .= sprintf(
          '<optgroup label="%s">%s</optgroup>',
          htmlspecialchars($value, ENT_QUOTES),
          $optgroupHtml,
        );
      } else {
        $isSelected = $this->isSelected($value) ? 'selected' : '';
        $optionsHtml .= sprintf(
          '<option value="%s" %s>%s</option>',
          htmlspecialchars($value, ENT_QUOTES),
          $isSelected,
          htmlspecialchars($label, ENT_QUOTES),
        );
      }
    }

    $nameAttr = ($this->multiple ?? false) ? $this->getName() . '[]' : $this->getName();

    return <<<HTML
      <label for="{$this->getId()}">{$this->getLabel()}</label>
      <select name="{$nameAttr}" {$this->getAttributeString()}>
        {$optionsHtml}
      </select>
    HTML;
  }

  private function isSelected(mixed $value): bool {
    if ($this->multiple ?? false) {
      return in_array($value, $this->selectedValues);
    } else {
      return $value == $this->selectedValue;
    }
  }
}
