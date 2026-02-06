<?php
declare(strict_types=1);

namespace Newtron\Core\Form\Fields;

use Newtron\Core\Form\AbstractFieldType;
use Newtron\Core\Form\HtmlAttribute;
use Newtron\Core\Form\Validation\Validators\MaxLengthValidator;
use Newtron\Core\Form\Validation\Validators\MinLengthValidator;

class TextareaField extends AbstractFieldType {
  #[HtmlAttribute]
  private int $rows;
  #[HtmlAttribute]
  private int $cols;
  #[HtmlAttribute('maxlength')]
  private int $maxLength;
  #[HtmlAttribute('minlength')]
  private int $minLength;
  #[HtmlAttribute]
  private string $placeholder;
  #[HtmlAttribute]
  private string $wrap;

  public function rows(int $rows): self {
    $this->rows = $rows;
    return $this;
  }

  public function cols(int $cols): self {
    $this->cols = $cols;
    return $this;
  }

  public function minLength(int $minLength): self {
    $this->minLength = $minLength;
    $this->addValidator(new MinLengthValidator($minLength));
    return $this;
  }

  public function maxLength(int $maxLength): self {
    $this->maxLength = $maxLength;
    $this->addValidator(new MaxLengthValidator($maxLength));
    return $this;
  }

  public function placeholder(string $placeholder): self {
    $this->placeholder = $placeholder;
    return $this;
  }

  public function wrap(string $wrap): self {
    $this->wrap = $wrap;
    return $this;
  }

  public function render(): string {
    $value = htmlspecialchars($this->getValue(), ENT_QUOTES);
    return <<<HTML
      <label for="{$this->getId()}">{$this->getLabel()}</label>
      <textarea {$this->getAttributeString()}>{$value}</textarea>
    HTML;
  }
}
