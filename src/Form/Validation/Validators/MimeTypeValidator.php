<?php
declare(strict_types=1);

namespace Newtron\Core\Form\Validation\Validators;

use Newtron\Core\Form\AbstractFieldType;
use Newtron\Core\Form\Validation\AbstractValidator;

class MimeTypeValidator extends AbstractValidator {
  private array $allowedTypes;

  public function __construct(array $allowedTypes, ?string $message = null) {
    $this->allowedTypes = $allowedTypes;
    parent::__construct($message);
  }

  protected function getDefaultMessage(): string {
    return '{field} must be one of the following types: ' . implode(', ', $this->allowedTypes);
  }

  public function validate(mixed $value, AbstractFieldType $field): bool {
    if (!is_array($value) || !isset($value['type'])) return true;
    if ($value['error'] === UPLOAD_ERR_NO_FILE) return true;

    return in_array($value['type'], $this->allowedTypes, true);
  }
}
