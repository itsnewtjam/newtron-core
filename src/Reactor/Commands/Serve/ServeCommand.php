<?php
declare(strict_types=1);

namespace Newtron\Core\Reactor\Commands\Serve;

use Newtron\Core\Reactor\Command;
use Newtron\Core\Reactor\Input;
use Newtron\Core\Reactor\Server\DevServer;

class ServeCommand extends Command {
  public function __construct() {
    parent::__construct("serve", "Start a local development server");

    $this->addFlag('host', 'h', "Specify the development server host", '127.0.0.1');
    $this->addFlag('port', 'p', "Specify the port for the development server", 1337);
  }

  protected function execute(Input $input): int {
    $host = $input->getFlag('host');
    $port = $input->getFlag('port');

    $server = new DevServer($host, $port);

    $server->start();

    return 0;
  }
}
