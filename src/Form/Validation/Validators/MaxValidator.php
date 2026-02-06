<?php
declare(strict_types=1);

namespace Newtron\Core\Form\Validation\Validators;

use Newtron\Core\Form\AbstractFieldType;
use Newtron\Core\Form\Validation\AbstractValidator;

class MaxValidator extends AbstractValidator {
  private float $max;

  public function __construct(float $max, ?string $message = null) {
    $this->max = $max;
    parent::__construct($message);
  }

  protected function getDefaultMessage(): string {
    return '{field} must be no more than ' . $this->min;
  }

  public function validate(mixed $value, AbstractFieldType $field): bool {
    if (empty($value)) return true;
    return is_numeric($value) && (float) $value <= $this->max;
  }
}
