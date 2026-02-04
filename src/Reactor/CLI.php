<?php
declare(strict_types=1);

namespace Newtron\Core\Reactor;

use Newtron\Core\Reactor\Commands\RootCommand;

class CLI {
  private array $commands = [];
  private Command $rootCommand;

  public function __construct() {
    $this->rootCommand = new RootCommand();
  }

  public function addCommand(Command $command): void {
    $this->commands[$command->getName()] = $command;
    $this->rootCommand->addSubcommand($command);
  }

  public function run(): int {
    $argv = $_SERVER['argv'];
    array_shift($argv);

    if (empty($argv)) {
      $this->rootCommand->showHelp();
      return 0;
    }

    $input = new Input($argv);

    try {
      $command = $this->findCommand($input);
      return $command->run($input);
    } catch (\Exception $e) {
      Output::error($e->getMessage());
      return 1;
    }
  }

  private function findCommand(Input $input): Command {
    $current = $this->rootCommand;
    $commandPath = [];

    while ($input->hasMoreTokens()) {
      $token = $input->peekToken();

      if (str_starts_with($token, '-')) {
        break;
      }

      $subcommand = $current->getSubcommand($token);
      if ($subcommand === null) {
        if (empty($commandPath)) {
          throw new \Exception("Unknown command: {$token}");
        }

        if ($current->hasSubcommands()) {
          throw new \Exception("Unknown subcommand: {$token}");
        }

        break;
      }

      $input->consumeToken();
      $commandPath[] = $token;
      $current = $subcommand;
    }

    return $current;
  }
}
