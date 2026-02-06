<?php
declare(strict_types=1);

namespace Newtron\Core\Form\Validation\Validators;

use Newtron\Core\Form\AbstractFieldType;
use Newtron\Core\Form\Validation\AbstractValidator;

class MaxLengthValidator extends AbstractValidator {
  private int $maxLength;

  public function __construct(int $maxLength, ?string $message = null) {
    $this->maxLength = $maxLength;
    parent::__construct($message);
  }

  protected function getDefaultMessage(): string {
    return '{field} must be no more than ' . $this->maxLength . ' characters';
  }

  public function validate(mixed $value, AbstractFieldType $field): bool {
    if (empty($value)) return true;
    return mb_strlen((string) $value) <= $this->maxLength;
  }
}
