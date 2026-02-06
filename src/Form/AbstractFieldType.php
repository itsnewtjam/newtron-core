<?php
declare(strict_types=1);

namespace Newtron\Core\Form;

use Newtron\Core\Form\Validation\AbstractValidator;
use Newtron\Core\Form\Validation\Validators\RequiredValidator;

abstract class AbstractFieldType {
  private mixed $value;
  private string $label;
  private array $validators = [];
  protected bool $alwaysPopulate = false;

  #[HtmlAttribute]
  private string $id;
  #[HtmlAttribute]
  private string $name;
  #[HtmlAttribute]
  private bool $required;

  public function __construct(string $name, ?string $id = null) {
    $this->name = $name;
    $this->id = $id ?? $name;
    $this->label = ucfirst(str_replace(['-', '_'], ' ', $name));
  }

  public function getName(): string {
    return $this->name;
  }

  public function getId(): string {
    return $this->id;
  }

  public function setValue(mixed $value): void {
    $this->value = $value;
  }

  public function getValue(): mixed {
    return $this->value ?? '';
  }

  public function setLabel(string $label): self {
    $this->label = $label;
    return $this;
  }

  public function getLabel(): string {
    return $this->label;
  }

  public function required(bool $isRequired = true): self {
    $this->required = $isRequired;
    if ($isRequired) {
      $this->addValidator(new RequiredValidator());
    } else {
      $this->validators = array_filter(
        $this->validators,
        fn($v) => !($v instanceof RequiredValidator),
      );
    }
    return $this;
  }

  public function addValidator(AbstractValidator $validator): self {
    $this->validators[] = $validator;
    return $this;
  }

  public function validate(): array {
    $errors = [];
    /** @var AbstractValidator $validator */
    foreach ($this->validators as $validator) {
      if (!$validator->validate($this->getValue(), $this)) {
        $errors[] = $validator->getMessage($this);
      }
    }
    return $errors;
  }

  public function alwaysPopulate(): bool {
    return $this->alwaysPopulate;
  }

  protected function getAttributeString(): string {
    $attrs = [];
    $reflection = new \ReflectionClass($this);

    $fieldProperties = $reflection->getProperties(\ReflectionProperty::IS_PRIVATE);
    $rootProperties = $reflection->getParentClass()->getProperties(\ReflectionProperty::IS_PRIVATE);
    foreach (array_merge($rootProperties, $fieldProperties) as $property) {
      $htmlAttrs = $property->getAttributes(HtmlAttribute::class);
      if (empty($htmlAttrs)) continue;

      $attrName = $htmlAttrs[0]->newInstance()->name
        ?? strtolower(preg_replace('/([a-z])([A-Z])/', '$1-$2', $property->getName()));

      if (!$property->isInitialized($this)) continue;

      $value = $property->getValue($this);

      if ($value === null || $value === '') continue;

      if (is_bool($value)) {
        if ($value) $attrs[] = $attrName;
      } else {
        $attrs[] = sprintf('%s="%s"', $attrName, htmlspecialchars($value, ENT_QUOTES));
      }
    }
    return implode(' ', $attrs);
  }

  abstract function render(): string;
}
