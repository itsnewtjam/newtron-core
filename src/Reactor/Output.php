<?php
declare(strict_types=1);

namespace Newtron\Core\Reactor;

class Output {
  public static function _(string $message, Color $color = null): string {
    if ($color) {
      $message = sprintf("\e[0;%sm%s\e[0m", $color->value, $message);
    }

    return $message;
  }

  public static function write(string $message): void {
    printf("%s\n", $message);
  }

  public static function success(string $message): void {
    static::write($message, Color::GREEN);
  }

  public static function error(string $message): void {
    static::write($message, Color::RED);
  }
}
