<?php
declare(strict_types=1);

namespace Newtron\Core\Form;

use Newtron\Core\Application\App;

class Form {
  private array $fields = [];
  private array $errors = [];
  private array $data = [];
  private array $uploadedFiles = [];
  private string $id;
  private bool $wasSubmitted = false;

  public function __construct(string $id) {
    $this->id = $id;
  }

  public static function new(string $id): Form {
    return new Form($id);
  }

  public function fields(AbstractFieldType ...$fields): self {
    foreach ($fields as $field) {
      if (!($field instanceof AbstractFieldType)) {
        throw new \InvalidArgumentException("Field '" . $field::class . "' must extend AbstractFieldType"); 
      }
      $this->fields[$field->getName()] = $field;
    }

    return $this;
  }

  public function submitted(): bool {
    if ($this->wasSubmitted) {
      return true;
    }

    $request = App::getRequest();

    if ($request->data('_form') === $this->id) {
      $this->populate($request->data());
      $this->populateFiles($request->getFiles());
      $this->wasSubmitted = true;
      return true;
    }

    return false;
  }

  public function validate(): bool {
    $this->errors = [];

    /** @var AbstractFieldType $field */
    foreach ($this->fields as $name => $field) {
      $fieldErrors = $field->validate();
      if (!empty($fieldErrors)) {
        $this->errors[$name] = $fieldErrors;
      }
    }

    return empty($this->errors);
  }

  public function getErrors(): array {
    return $this->errors;
  }

  public function hasErrors(): bool {
    return !empty($this->errors);
  }

  public function data(): array {
    return [
      'fields' => $this->data,
      'files' => $this->uploadedFiles,
    ];
  }

  public function render(?string $action = null, string $method = 'post'): string {
    if ($action === null) {
      $action = App::getRequest()->getPath();
    }

    $fieldsHtml = '';
    /** @var AbstractFieldType $field */
    foreach ($this->fields as $name => $field) {
      $errorsHtml = '';
      if (isset($this->errors[$name])) {
        $errorItems = array_map(
          fn($error) => "<li>{$error}</li>",
          $this->errors[$name],
        );
        $errorsHtml = '<ul class="form-errors">' . implode('', $errorItems) . '</ul>';
      }

      $fieldsHtml .= <<<HTML
        <div class="form-field">
          {$field->render()}
          {$errorsHtml}
        </div>
      HTML;
    }

    $output = <<<HTML
    <form action="{$action}" method="{$method}">
      {$fieldsHtml}
      <input type="hidden" name="_form" value="{$this->id}">
      <button type="submit">Submit</button>
    </form>
    HTML;

    return $output;
  }

  private function populate(array $data): void {
    /** @var AbstractFieldType $field */
    foreach ($this->fields as $name => $field) {
      if ($field->alwaysPopulate() || isset($data[$name])) {
        $field->setValue($data[$name] ?? null);
        $this->data[$name] = $data[$name] ?? null;
      }
    }
  }

  private function populateFiles(array $files): void {
    /** @var AbstractFieldType $field */
    foreach ($this->fields as $name => $field) {
      if (isset($files[$name])) {
        $field->setValue($files[$name]);
        $this->uploadedFiles[$name] = $files[$name];
      }
    }
  }
}
