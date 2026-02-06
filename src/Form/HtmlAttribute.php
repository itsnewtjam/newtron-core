<?php
declare(strict_types=1);

namespace Newtron\Core\Form;

#[\Attribute(\Attribute::TARGET_PROPERTY)]
class HtmlAttribute {
  public ?string $name;

  public function __construct(?string $name = null) {
    $this->name = $name;
  }
}
