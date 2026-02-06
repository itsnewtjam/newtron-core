<?php
declare(strict_types=1);

namespace Newtron\Core\Form\Fields;

use Newtron\Core\Form\AbstractFieldType;
use Newtron\Core\Form\HtmlAttribute;

class CheckboxField extends AbstractFieldType {
  #[HtmlAttribute]
  private string $value = '1';
  #[HtmlAttribute]
  private bool $checked = false;

  protected bool $alwaysPopulate = true;

  public function setValue(mixed $value): void {
    $this->checked = ($value === $this->value || $value === true || $value === 'on');
  }

  public function getValue(): mixed {
    return $this->checked ? $this->value : null;
  }

  public function checked(bool $isChecked = true): self {
    $this->checked = $isChecked;
    return $this;
  }

  public function checkboxValue(string $value): self {
    $this->value = $value;
    return $this;
  }

  public function render(): string {
    return <<<HTML
      <label for="{$this->getId()}">
        <input type="checkbox" {$this->getAttributeString()}>
        {$this->getLabel()}
      </label>
    HTML;
  }
}
