<?php
declare(strict_types=1);

namespace Newtron\Core\Reactor;

class Input {
  private array $tokens;
  private int $position = 0;
  private array $flags = [];
  private array $arguments = [];

  public function __construct(array $argv) {
    $this->tokens = $argv;
  }

  public function hasMoreTokens(): bool {
    return $this->position < count($this->tokens);
  }

  public function peekToken(): ?string {
    return $this->tokens[$this->position] ?? null;
  }

  public function consumeToken(): ?string {
    if (!$this->hasMoreTokens()) {
      return null;
    }
    return $this->tokens[$this->position++];
  }

  public function withParsed(array $flags, array $arguments): self {
    $clone = clone $this;
    $clone->flags = $flags;
    $clone->arguments = $arguments;
    return $clone;
  }

  public function getFlag(string $name, mixed $default = null): mixed {
    return $this->flags[$name] ?? $default;
  }

  public function getArgument(string $name, mixed $default = null): mixed {
    return $this->arguments[$name] ?? $default;
  }

  public function getAllFlags(): array {
    return $this->flags;
  }

  public function getAllArguments(): array {
    return $this->arguments;
  }
}
