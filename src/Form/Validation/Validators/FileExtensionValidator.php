<?php
declare(strict_types=1);

namespace Newtron\Core\Form\Validation\Validators;

use Newtron\Core\Form\AbstractFieldType;
use Newtron\Core\Form\Validation\AbstractValidator;

class FileExtensionValidator extends AbstractValidator {
  private array $allowedExtensions;

  public function __construct(array $allowedExtensions, ?string $message = null) {
    $this->allowedExtensions = array_map('strtolower', $allowedExtensions);
    parent::__construct($message);
  }

  protected function getDefaultMessage(): string {
    return '{field} must have one of the following extensions: ' . implode (', ', $this->allowedExtensions);
  }

  public function validate(mixed $value, AbstractFieldType $field): bool {
    if (!is_array($value) || !isset($value['name'])) return true;
    if ($value['error'] === UPLOAD_ERR_NO_FILE) return true;

    $extension = strtolower(pathinfo($value['name'], PATHINFO_EXTENSION));
    return in_array($extension, $this->allowedExtensions, true);
  }
}
