<?php
declare(strict_types=1);

namespace Newtron\Core\Reactor;

abstract class Command {
  protected string $name;
  protected string $description = '';
  protected array $subcommands = [];
  protected array $flags = [];
  protected array $arguments = [];

  public function __construct(string $name, string $description = "") {
    $this->name = $name;
    $this->description = $description;
    $this->addFlag('help', '', "Show help");
  }

  public function getName(): string {
    return $this->name;
  }

  public function getDescription(): string {
    return $this->description;
  }

  public function addSubcommand(Command $command): self {
    $this->subcommands[$command->getName()] = $command;
    return $this;
  }

  public function getSubcommand(string $name): ?Command {
    return $this->subcommands[$name] ?? null;
  }

  public function hasSubcommands(): bool {
    return !empty($this->subcommands);
  }

  public function addFlag(string $name, string $short = '', string $description = '', mixed $default = null): self {
    $this->flags[$name] = [
      'name' => $name,
      'short' => $short,
      'description' => $description,
      'default' => $default,
    ];
    return $this;
  }

  public function addArgument(string $name, bool $required = false, string $description = ''): self {
    $this->arguments[] = [
      'name' => $name,
      'required' => $required,
      'description' => $description,
    ];
    return $this;
  }

  public function run(Input $input): int {
    $parsedFlags = $this->parseFlags($input);
    $parsedArgs = $this->parseArguments($input);

    if ($parsedFlags['help']) {
      $this->showHelp();
      return 0;
    }

    foreach ($this->arguments as $arg) {
      if ($arg['required'] && !isset($parsedArgs[$arg['name']])) {
        throw new \Exception("Required argument '{$arg['name']}' is missing");
      }
    }

    return $this->execute($input->withParsed($parsedFlags, $parsedArgs));
  }

  abstract protected function execute(Input $input): int;

  private function parseFlags(Input $input): array {
    $parsed = [];

    foreach ($this->flags as $flag) {
      $parsed[$flag['name']] = $flag['default'];
    }

    while ($input->hasMoreTokens()) {
      $token = $input->peekToken();

      if (!str_starts_with($token, '-')) {
        break;
      }

      $input->consumeToken();

      if (str_starts_with($token, '--')) {
        $flagName = substr($token, 2);
        $this->processFlagValue($flagName, $input, $parsed);
      } else {
        $shorts = substr($token, 1);
        for ($i = 0; $i < strlen($shorts); $i++) {
          $short = $shorts[$i];
          $flagName = $this->findFlagByShort($short);
          if ($flagName) {
            if ($i === strlen($shorts) - 1) {
              $this->processFlagValue($flagName, $input, $parsed);
            } else {
              $parsed[$flagName] = true;
            }
          }
        }
      }
    }

    return $parsed;
  }

  private function processFlagValue(string $flagName, Input $input, array &$parsed): void {
    if (!isset($this->flags[$flagName])) {
      throw new \Exception("Unknown flag: --{$flagName}");
    }

    $flag = $this->flags[$flagName];

    if ($flag['default'] === false) {
      $parsed[$flagName] = true;
    } else {
      if ($input->hasMoreTokens() && !str_starts_with($input->peekToken(), '-')) {
        $parsed[$flagName] = $input->consumeToken();
      } else {
        $parsed[$flagName] = $flag['default'] ?? true;
      }
    }
  }

  private function findFlagByShort(string $short): ?string {
    foreach ($this->flags as $flag) {
      if ($flag['short'] === $short) {
        return $flag['name'];
      }
    }
    throw new \Exception("Unknown flag: -{$short}");
  }

  private function parseArguments(Input $input): array {
    $parsed = [];
    $argIndex = 0;

    while ($input->hasMoreTokens() && $argIndex < count($this->arguments)) {
      $token = $input->consumeToken();
      $arg = $this->arguments[$argIndex];
      $parsed[$arg['name']] = $token;
      $argIndex++;
    }

    if ($input->hasMoreTokens()) {
      $extra = [];
      while ($input->hasMoreTokens()) {
        $extra[] = $input->consumeToken();
      }
    }

    return $parsed;
  }

  public function showHelp(): void {
    $help = "Usage: {$this->name}";

    if (!empty($this->subcommands)) {
      $help .= "  [command]";
    }

    if (!empty($this->flags)) {
      $help .= " [flags]";
    }

    if (!empty($this->arguments)) {
      foreach ($this->arguments as $arg) {
        if ($arg['required']) {
          $help .= " <{$arg['name']}>";
        } else {
          $help .= " [{$arg['name']}]";
        }
      }
    }

    $help .= "\n\n";

    if ($this->description) {
      $help .= "{$this->description}\n\n";
    }

    if (!empty($this->subcommands)) {
      $help .= "Available Commands:\n";
      foreach ($this->subcommands as $cmd) {
        $help .= sprintf("  %-20s %s\n", $cmd->getName(), $cmd->getDescription());
      }
      $help .= "\n";
    }

    if (!empty($this->flags)) {
      $help .= "Flags:\n";
      foreach ($this->flags as $flag) {
        $short = $flag['short'] ? "-{$flag['short']}, " : "    ";
        $help .= sprintf("  %s--%-15s %s\n", $short, $flag['name'], $flag['description']);
      }
      $help .= "\n";
    }

    Output::write($help);
  }
}
