<?php
declare(strict_types=1);

namespace Newtron\Core\Reactor\Commands\Route;

use Newtron\Core\Application\App;
use Newtron\Core\Http\Request;
use Newtron\Core\Reactor\Color;
use Newtron\Core\Reactor\Command;
use Newtron\Core\Reactor\Input;
use Newtron\Core\Reactor\Output;
use Newtron\Core\Routing\AbstractRouter;
use Newtron\Core\Routing\RouteDefinition;

class RouteCommand extends Command {
  public function __construct() {
    parent::__construct("route", "Test route resolution");

    $this->addFlag('method', 'm', "HTTP method to use in resolution", 'GET');
    $this->addArgument('path', true, "URL path to trace");
  }

  protected function execute(Input $input): int {
    $path = $input->getArgument('path');
    $method = strtoupper($input->getFlag('method'));

    $_SERVER['REQUEST_URI'] = $path;
    $_SERVER['REQUEST_METHOD'] = $method;

    /** @var AbstractRouter $router */
    $router = App::getContainer()->get(AbstractRouter::class);

    $request = new Request();
    $route = $router->dispatch($request);

    $this->formatRouteReport($path, $route);

    return 0;
  }

  private function formatRouteReport(string $path, ?RouteDefinition $route): void {
    $result = Output::_("No registered route found", Color::RED);
    if ($route) {
      $result = sprintf(
        <<<OUT
          Route Souce: %s
        OUT,
        $route->getSourceFile(),
      );
    }

    Output::write(sprintf(
      <<<OUT

        %s
        %s
        Path: %s
      %s
        %s

      OUT,
      Output::_("Route Resolution", Color::CYAN),
      Output::_(str_repeat('─', 40), Color::GRAY),
      $path,
      $result,
      Output::_(str_repeat('─', 40), Color::GRAY),
    ));
  }
}
