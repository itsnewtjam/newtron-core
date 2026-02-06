<?php
declare(strict_types=1);

namespace Newtron\Core\Form\Validation;

use Newtron\Core\Form\AbstractFieldType;

abstract class AbstractValidator {
  protected string $message;

  public function __construct(?string $message = null) {
    $this->message = $message ?? $this->getDefaultMessage();
  }

  abstract protected function getDefaultMessage(): string;
  abstract public function validate(mixed $value, AbstractFieldType $field): bool;

  public function getMessage(AbstractFieldType $field): string {
    return str_replace('{field}', $field->getLabel(), $this->message);
  }

  public function setMessage(string $message): self {
    $this->message = $message;
    return $this;
  }
}
