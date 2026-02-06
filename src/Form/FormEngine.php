<?php
declare(strict_types=1);

namespace Newtron\Core\Form;

class FormEngine {
  private static array $fieldTypes = [];

  public static function registerFieldType(string $fieldTypeClass): void {
    if (!is_subclass_of($fieldTypeClass, AbstractFieldType::class)) {
      throw new \InvalidArgumentException("Field type '{$fieldTypeClass}' must extend AbstractFieldType");
    }
    static::$fieldTypes[] = $fieldTypeClass;
  }

  public static function hasFieldType(string $fieldTypeClass): bool {
    return array_key_exists(static::$fieldTypes, $fieldTypeClass);
  }

  public static function getFieldTypes(): array {
    return static::$fieldTypes;
  }
}
