<?php
declare(strict_types=1);

namespace Newtron\Core\Form\Validation\Validators;

use Newtron\Core\Form\AbstractFieldType;
use Newtron\Core\Form\Validation\AbstractValidator;

class RequiredValidator extends AbstractValidator {
  protected function getDefaultMessage(): string {
    return '{field} is required';
  }

  public function validate(mixed $value, AbstractFieldType $field): bool {
    if (is_string($value)) {
      return trim($value) !== '';
    }
    if (is_array($value)) {
      return !empty($value);
    }
    return $value !== null && $value !== '';
  }
}
