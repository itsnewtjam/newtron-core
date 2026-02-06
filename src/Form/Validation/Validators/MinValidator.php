<?php
declare(strict_types=1);

namespace Newtron\Core\Form\Validation\Validators;

use Newtron\Core\Form\AbstractFieldType;
use Newtron\Core\Form\Validation\AbstractValidator;

class MinValidator extends AbstractValidator {
  private float $min;

  public function __construct(float $min, ?string $message = null) {
    $this->min = $min;
    parent::__construct($message);
  }

  protected function getDefaultMessage(): string {
    return '{field} must be at least ' . $this->min;
  }

  public function validate(mixed $value, AbstractFieldType $field): bool {
    if (empty($value)) return true;
    return is_numeric($value) && (float) $value >= $this->min;
  }
}
