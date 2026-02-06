<?php
declare(strict_types=1);

namespace Newtron\Core\Form\Validation\Validators;

use Newtron\Core\Form\AbstractFieldType;
use Newtron\Core\Form\Validation\AbstractValidator;

class NumericValidator extends AbstractValidator {
  protected function getDefaultMessage(): string {
    return '{field} must be a number';
  }

  public function validate(mixed $value, AbstractFieldType $field): bool {
    if (empty($value)) return true;
    return is_numeric($value);
  }
}
