<?php
declare(strict_types=1);

namespace Newtron\Core\Reactor\Commands;

use Newtron\Core\Application\App;
use Newtron\Core\Reactor\Command;
use Newtron\Core\Reactor\Commands\Cache\CacheCommand;
use Newtron\Core\Reactor\Commands\Route\RouteCommand;
use Newtron\Core\Reactor\Commands\Serve\ServeCommand;
use Newtron\Core\Reactor\Input;

class RootCommand extends Command {
  public function __construct() {
    parent::__construct('reactor', 'Newtron CLI (' . App::getVersion() . ')');

    $this->addSubcommand(new CacheCommand());
    $this->addSubcommand(new RouteCommand());
    $this->addSubcommand(new ServeCommand());
  }

  protected function execute(Input $input): int {
    $this->showHelp();
    return 0;
  }
}
