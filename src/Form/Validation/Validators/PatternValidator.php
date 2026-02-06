<?php
declare(strict_types=1);

namespace Newtron\Core\Form\Validation\Validators;

use Newtron\Core\Form\AbstractFieldType;
use Newtron\Core\Form\Validation\AbstractValidator;

class PatternValidator extends AbstractValidator {
  private string $pattern;

  public function __construct(string $pattern, ?string $message = null) {
    $this->pattern = $pattern;
    parent::__construct($message);
  }

  protected function getDefaultMessage(): string {
    return '{field} format is invalid';
  }

  public function validate(mixed $value, AbstractFieldType $field): bool {
    if (empty($value)) return true;
    return preg_match('/' . $this->pattern . '/', (string) $value) === 1;
  }
}
