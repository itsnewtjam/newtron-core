<?php
declare(strict_types=1);

namespace Newtron\Core\Form\Fields;

use Newtron\Core\Form\AbstractFieldType;

class CheckboxGroupField extends AbstractFieldType {
  private array $options = [];
  private array $checkedValues = [];

  protected bool $alwaysPopulate = true;

  public function options(array $options): self {
    $this->options = $options;
    return $this;
  }

  public function setValue(mixed $value): void {
    if (is_array($value)) {
      $this->checkedValues = $value;
    } else if ($value !== null) {
      $this->checkedValues [$value];
    }
  }

  public function getValue(): mixed {
    return $this->checkedValues;
  }

  public function checked(array $values): self {
    $this->checkedValues = $values;
    return $this;
  }

  public function render(): string {
    $checkboxesHtml = '';
    foreach ($this->options as $value => $label) {
      $checkboxId = $this->getId() . '_' . $value; 
      $isChecked = in_array($value, $this->checkedValues) ? 'checked' : '';
      $nameAttr = $this->getName() . '[]';

      $checkboxesHtml .= <<<HTML
        <label for="{$checkboxId}">
          <input type="checkbox" id="{$checkboxId}" name="{$nameAttr}" value="{$value}" {$isChecked}>
          {$label}
        </label>
      HTML;
    }

    return <<<HTML
      <fieldset>
        <legend>{$this->getLabel()}</legend>
        {$checkboxesHtml}
      </fieldset>
    HTML;
  }
}
