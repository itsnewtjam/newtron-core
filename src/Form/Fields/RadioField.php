<?php
declare(strict_types=1);

namespace Newtron\Core\Form\Fields;

use Newtron\Core\Form\AbstractFieldType;

class RadioField extends AbstractFieldType {
  private array $options = [];
  private mixed $selectedValue = null;

  public function options(array $options): self {
    $this->options = $options;
    return $this;
  }

  public function setValue(mixed $value): void {
    $this->selectedValue = $value;
  }

  public function getValue(): mixed {
    return $this->selectedValue;
  }

  public function selected(mixed $value): self {
    $this->selectedValue = $value;
    return $this;
  }

  public function render(): string {
    $radiosHtml = '';
    foreach ($this->options as $value => $label) {
      $radioId = $this->getId() . '_' . $value;
      $isChecked = ($value == $this->selectedValue) ? 'checked' : '';

      $radiosHtml .= <<<HTML
        <label for="{$radioId}">
          <input type="radio" id="{$radioId}" name="{$this->getName()}" value="{$value}" {$isChecked}>
          {$label}
        </label>
      HTML;
    }

    return <<<HTML
      <fieldset>
        <legend>{$this->getLabel()}</legend>
        {$radiosHtml}
      </fieldset>
    HTML;
  }
}
