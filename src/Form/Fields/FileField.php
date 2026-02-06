<?php
declare(strict_types=1);

namespace Newtron\Core\Form\Fields;

use Newtron\Core\Form\AbstractFieldType;
use Newtron\Core\Form\HtmlAttribute;
use Newtron\Core\Form\Validation\Validators\FileExtensionValidator;
use Newtron\Core\Form\Validation\Validators\FileSizeValidator;
use Newtron\Core\Form\Validation\Validators\MimeTypeValidator;

class FileField extends AbstractFieldType {
  #[HtmlAttribute]
  private string $accept;
  #[HtmlAttribute]
  private bool $multiple;

  public function accept(string $accept): self {
    $this->accept($accept);
    return $this;
  }

  public function multiple(bool $multiple = true): self {
    $this->multiple = $multiple;
    return $this;
  }
  
  public function maxSize(int $bytes): self {
    $this->addValidator(new FileSizeValidator($bytes));
    return $this;
  }

  public function allowedTypes(array $mimeTypes): self {
    $this->addValidator(new MimeTypeValidator($mimeTypes));
    return $this;
  }

  public function allowedExtensions(array $extensions): self {
    $this->addValidator(new FileExtensionValidator($extensions));
    return $this;
  }
  
  public function render(): string {
    return <<<HTML
      <label for="{$this->getId()}">{$this->getLabel()}</label>
      <input type="file" {$this->getAttributeString()}>
    HTML;
  }
}
