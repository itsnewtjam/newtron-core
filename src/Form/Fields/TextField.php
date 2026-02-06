<?php
declare(strict_types=1);

namespace Newtron\Core\Form\Fields;

use Newtron\Core\Form\AbstractFieldType;
use Newtron\Core\Form\HtmlAttribute;
use Newtron\Core\Form\Validation\Validators\EmailValidator;
use Newtron\Core\Form\Validation\Validators\MaxLengthValidator;
use Newtron\Core\Form\Validation\Validators\MinLengthValidator;
use Newtron\Core\Form\Validation\Validators\NumericValidator;
use Newtron\Core\Form\Validation\Validators\PatternValidator;
use Newtron\Core\Form\Validation\Validators\UrlValidator;

class TextField extends AbstractFieldType {
  #[HtmlAttribute]
  private string $type = 'text';
  #[HtmlAttribute('minlength')]
  private int $minLength;
  #[HtmlAttribute('maxlength')]
  private int $maxLength;
  #[HtmlAttribute]
  private string $pattern;
  #[HtmlAttribute]
  private string $placeholder;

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

  public function pattern(string $pattern): self {
    $this->pattern = $pattern;
    $this->addValidator(new PatternValidator($pattern));
    return $this;
  }

  public function placeholder(string $placeholder): self {
    $this->placeholder = $placeholder;
    return $this;
  }

  public function email(): self {
    $this->type = 'email';
    $this->addValidator(new EmailValidator());
    return $this;
  }

  public function url(): self {
    $this->type = 'url';
    $this->addValidator(new UrlValidator());
    return $this;
  }

  public function numeric(): self {
    $this->type = 'number';
    $this->addValidator(new NumericValidator());
    return $this;
  }

  public function render(): string {
    return <<<HTML
      <label for="{$this->getName()}">{$this->getLabel()}</label>
      <input type="{$this->type}" value="{$this->getValue()}" {$this->getAttributeString()}>
    HTML;
  }
}
