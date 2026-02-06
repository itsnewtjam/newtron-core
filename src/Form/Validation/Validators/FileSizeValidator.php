<?php
declare(strict_types=1);

namespace Newtron\Core\Form\Validation\Validators;

use Newtron\Core\Form\AbstractFieldType;
use Newtron\Core\Form\Validation\AbstractValidator;

class FileSizeValidator extends AbstractValidator {
  private int $maxSizeBytes;
  private string $displaySize;

  public function __construct(int $maxSizeBytes, ?string $message = null) {
    $this->maxSizeBytes = $maxSizeBytes;
    $this->displaySize = $this->formatBytes($maxSizeBytes);
    parent::__construct($message);
  }

  protected function getDefaultMessage(): string {
    return '{field} must be no larger than ' . $this->displaySize;
  }

  public function validate(mixed $value, AbstractFieldType $field): bool {
    if (!is_array($value) || !isset($value['size'])) return true;
    if ($value['error'] === UPLOAD_ERR_NO_FILE) return true;

    return $value['size'] <= $this->maxSizeBytes;
  }

  private function formatBytes(int $bytes): string {
    $units = ['B', 'KB', 'MB', 'GB'];
    $i = 0;
    while ($bytes >= 1024 && $i < count($units) - 1) {
      $bytes /= 1024;
      $i++;
    }
    return round($bytes, 2) . ' ' . $units[$i];
  }
}
