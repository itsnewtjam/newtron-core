<?php
declare(strict_types=1);

namespace Newtron\Core\Reactor\Commands\Cache;

use Newtron\Core\Reactor\Command;
use Newtron\Core\Reactor\Input;
use Newtron\Core\Reactor\Output;

class CacheClearCommand extends Command {
  public function __construct() {
    parent::__construct("clear", "Clear the cache");
  }

  protected function execute(Input $input): int {
    if (!is_dir(NEWTRON_CACHE)) {
      Output::error("Cache directory not found");
      return 1;
    }

    $files = scandir(NEWTRON_CACHE);

    foreach ($files as $file) {
      if ($file === '.' || $file === '..') {
        continue;
      }

      $filePath = NEWTRON_CACHE . '/' . $file;

      unlink($filePath);
    }

    Output::success("Successfully cleared cache");
    return 0;
  }
}
