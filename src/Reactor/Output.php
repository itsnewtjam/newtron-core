<?php
declare(strict_types=1);

namespace Newtron\Core\Reactor;

class Output {
  public static function _(string $message, Color $color = null, bool $bold = false): string {
    if ($color) {
      if ($bold) {
        $message = sprintf("\e[1;%sm%s\e[0m", $color->value, $message);
      } else {
        $message = sprintf("\e[0;%sm%s\e[0m", $color->value, $message);
      }

      return $message;
    }

    if ($bold) {
      $message = sprintf("\e[1m%s\e[0m", $message);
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

  public static function box(string $title, array $content, Color $color = null, int $width = 0): string {
    if ($width === 0) {
      $max = strlen(static::stripANSI($title)) + 6;
      foreach ($content as $line) {
        $stripped = strlen(static::stripANSI($line));
        if ($stripped + 4 > $max) {
          $max = $stripped + 4;
        }
      }
      $width = $max;
    }

    $corners = ['╭', '╮', '╯', '╰'];
    $v = '│';
    $h = '─';
    if ($color) {
      foreach ($corners as $i => $corner) {
        $corners[$i] = static::_($corner, $color);
      }
      $v = static::_($v, $color);
      $h = static::_($h, $color);
    }

    $top = sprintf("%s%s %s %s%s", $corners[0], $h, $title, str_repeat($h, $width - (5 + strlen(static::stripANSI($title)))), $corners[1]);
    $spacer = sprintf("%s%s%s", $v, str_repeat(' ', $width - 2), $v);
    $mid = "";
    foreach ($content as $row) {
      $lines = explode("\n", wordwrap($row, $width - 4, "\n", true));
      foreach ($lines as $line) {
        $mid .= sprintf("%s %s%s %s", $v, $line, str_repeat(' ', ($width - 4) - strlen(static::stripANSI($line))), $v);
      }
    }
    $bottom = sprintf("%s%s%s", $corners[3], str_repeat($h, $width - 2), $corners[2]);

    return implode("\n", [$top, $spacer, $mid, $spacer, $bottom]);
  }

  private static function stripANSI(string $text): string {
    return preg_replace('/\e[[][A-Za-z0-9];?[0-9]*m?/', '', $text);
  }
}
