<?php
declare(strict_types=1);

namespace Newtron\Core\Form\Validation\Validators;

use Newtron\Core\Form\AbstractFieldType;
use Newtron\Core\Form\Validation\AbstractValidator;

class EmailValidator extends AbstractValidator {
  protected function getDefaultMessage(): string {
    return '{field} must be a valid email address';
  }

  public function validate(mixed $value, AbstractFieldType $field): bool {
    if (empty($value)) return true;
    return filter_var($value, FILTER_VALIDATE_EMAIL) !== false;
  }
}
