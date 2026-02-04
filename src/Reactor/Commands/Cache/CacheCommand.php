<?php
declare(strict_types=1);

namespace Newtron\Core\Reactor\Commands\Cache;

use Newtron\Core\Reactor\Command;
use Newtron\Core\Reactor\Input;

class CacheCommand extends Command {
  public function __construct() {
    parent::__construct("cache", "Manage the application cache");

    $this->addSubcommand(new CacheClearCommand());
  }

  protected function execute(Input $input): int {
    $this->showHelp();
    return 0;
  }
}
