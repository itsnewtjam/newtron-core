<?php
declare(strict_types=1);

namespace Newtron\Core\Form\Validation\Validators;

use Newtron\Core\Form\AbstractFieldType;
use Newtron\Core\Form\Validation\AbstractValidator;

class MinLengthValidator extends AbstractValidator {
  private int $minLength;

  public function __construct(int $minLength, ?string $message = null) {
    $this->minLength = $minLength;
    parent::__construct($message);
  }

  protected function getDefaultMessage(): string {
    return '{field} must be at least ' . $this->minLength . ' characters';
  }

  public function validate(mixed $value, AbstractFieldType $field): bool {
    if (empty($value)) return true;
    return mb_strlen((string) $value) >= $this->minLength;
  }
}
