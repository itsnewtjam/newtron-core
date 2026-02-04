<?php
declare(strict_types=1);

namespace Newtron\Core\Reactor\Server;

use Newtron\Core\Reactor\Color;
use Newtron\Core\Reactor\Output;

class DevServer {
  private string $host;
  private int $port;
  private string $routerScript;
  private array $fileHashes = [];
  private array $watchPaths = ['app', 'config', 'public', 'routes', 'templates'];
  private array $excludePaths = ['vendor', 'cache'];

  public function __construct(string $host = '127.0.0.1', int $port = 1337) {
    $this->host = $host;
    $this->port = $port;
    $this->routerScript = $this->prepareRouterScript();
  }

  public function start(): void {
    Output::write(sprintf(
      <<<OUT
        %s

        %s
        %s
        Local:   http://%s:%d
        %s
        %s

      OUT, 
      Output::_(<<<OUT
           1t                           1t    
          ttttttttt                    ttttttttt
        ,tttttttttt                  ,ittttttttt
        ,ttttttttttt                 ,tttttttttt
        ,itttttttttttttt   1t     ittttttttttttt
           ,tttt,;itttttttttttttt  ,ttt ,ttttt  
           ,tttt    ,itttttttttttt ,    ,ttttt  
           ,tttt       itttttttttt      ,ttttt  
           ,tttt    t  itttttttttttttt  ,ttttt  
           ttttttttttt   ,ittti:itttttttttttttt 
        ,tttttttttttt1            ,itttttttttttt
        ,tttttttttt                  ,ittttttttt
        ,tttttttttt                  ,ittttttttt
         .,itttt1                      ,ittttt
      OUT, Color::CYAN),
      Output::_(str_repeat(' ', 11) . "Newtron Dev Server" . str_repeat(' ', 11), Color::CYAN),
      Output::_(str_repeat('─', 40), Color::GRAY),
      $this->host,
      $this->port,
      Output::_(str_repeat('─', 40), Color::GRAY),
      Output::_("Press Ctrl+C to stop", Color::GRAY),
    ));

    $this->cacheFileHashes();

    $command = sprintf(
      'php -S %s:%d -t public %s 2>&1',
      $this->host,
      $this->port,
      $this->routerScript,
    );

    $process = proc_open($command, [
      0 => ['pipe', 'r'], // stdin
      1 => ['pipe', 'w'], // stdout
      2 => ['pipe', 'w'], // stderr
    ], $pipes);

    if (!is_resource($process)) {
      throw new \RuntimeException("Failed to start dev server");
    }

    stream_set_blocking($pipes[1], false);
    stream_set_blocking($pipes[2], false);

    $startupComplete = false;

    while (!feof($pipes[1]) || is_resource($process)) {
      $stdoutLine = fgets($pipes[1]);
      $stderrLine = fgets($pipes[2]);

      if ($stdoutLine !== false) {
        $this->processLogLine($stdoutLine, $startupComplete);
      }

      if ($stderrLine !== false) {
        $this->processLogLine($stderrLine, $startupComplete);
      }


      usleep(10000);

      $status = proc_get_status($process);
      if (!$status['running']) {
        break;
      }
    }

    fclose($pipes[0]);
    fclose($pipes[1]);
    fclose($pipes[2]);
    proc_close($process);

    $this->cleanupRouterScript();
  }

  private function processLogLine(string $line, bool &$startupComplete): void {
    if (!$startupComplete && str_contains($line, 'Development Server')) {
      $startupComplete = true;
      return;
    }

    if (!$startupComplete && str_contains($line, 'Document root')) {
      return;
    }

    if (!$startupComplete && str_contains($line, 'Press Ctrl-C')) {
      return;
    }

    if (str_contains($line, '__newtron/reload-check')) {
      return;
    }

    if (preg_match('/\[Newtron\] (GET|POST|PUT|DELETE|PATCH) (.+)/', $line, $matches)) {
      $timestamp = date('H:i:s');
      $method = $matches[1];
      $path = $matches[2];

      $methodColor = match($method) {
        'GET' => Color::GREEN,
        'POST' => Color::YELLOW,
        'PUT' => Color::CYAN,
        'DELETE' => Color::RED,
        'PATCH' => Color::PURPLE,
        default => Color::WHITE,
      };

      Output::write(sprintf(
        "[%s] %s %s",
        Output::_($timestamp, Color::GRAY),
        Output::_($method, $methodColor),
        $path,
      ));
      return;
    }

    if (str_contains($line, '[Newtron] Files changed')) {
      $timestamp = date('H:i:s');
      Output::write(sprintf(
        "[%s] %s",
        Output::_($timestamp, Color::GRAY),
        Output::_("Files changed, reloading browser...", Color::YELLOW),
      ));
      return;
    }

    if (preg_match('/\[([^\]]+)\] ([0-9.]+):(\d+) \[(\d+)\]: (GET|POST|PUT|DELETE|PATCH) (.+)/', $line, $matches)) {
      $timestamp = date('H:i:s');
      $method = $matches[5];
      $path = $matches[6];
      
      $methodColor = match($method) {
        'GET' => Color::GREEN,
        'POST' => Color::YELLOW,
        'PUT' => Color::CYAN,
        'DELETE' => Color::RED,
        'PATCH' => Color::PURPLE,
        default => Color::WHITE,
      };

      Output::write(sprintf(
        "[%s] %s %s",
        Output::_($timestamp, Color::GRAY),
        Output::_($method, $methodColor),
        $path,
      ));
      return;
    }
    
    if (preg_match('/\[([^\]]+)\] ([0-9.]+):(\d+) Accepted/', $line, $matches)) {
      return;
    }
    
    if (preg_match('/\[([^\]]+)\] ([0-9.]+):(\d+) Closing/', $line, $matches)) {
      return;
    }
    
    if (!str_contains($line, '[Newtron]') && (str_contains($line, 'Warning') || str_contains($line, 'Error') || str_contains($line, 'Fatal'))) {
      Output::error($line);
      return;
    }
    
    $trimmed = trim($line);
    if ($trimmed !== '' && !str_contains($trimmed, 'listening on')) {
      Output::write($line);
    }
  }

  private function prepareRouterScript(): string {
    $sourceRouter = __DIR__ . '/router.php';
    $tempRouter = sys_get_temp_dir() . '/newtron_router_' . uniqid() . '.php';

    if (!file_exists($sourceRouter)) {
      throw new \RuntimeException("Router script not found at: {$sourceRouter}");
    }

    $routerContent = file_get_contents($sourceRouter);

    $routerContent = str_replace(
      [
        "\$watchPaths = ['app', 'config', 'public', 'routes', 'templates'];",
        "\$excludePaths = ['vendor', 'cache'];",
      ],
      [
        '$watchPaths = ' . var_export($this->watchPaths, true) . ';',
        '$excludePaths = ' . var_export($this->excludePaths, true) . ';',
      ],
      $routerContent,
    );

    file_put_contents($tempRouter, $routerContent);

    return $tempRouter;
  }

  private function cleanupRouterScript(): void {
    if (file_exists($this->routerScript)) {
      @unlink($this->routerScript);
    }

    $hashFile = sys_get_temp_dir() . '/newtron_hash_' . md5(getcwd());
    if (file_exists($hashFile)) {
      @unlink($hashFile);
    }
  }

  private function cacheFileHashes(): void {
    $this->fileHashes = $this->scanDirectories();
  }

  private function getCurrentFileHash(): string {
    $currentHashes = $this->scanDirectories();
    return md5(serialize($currentHashes));
  }

  private function scanDirectories(): array {
    $hashes = [];

    foreach ($this->watchPaths as $path) {
      $fullPath = getcwd() . '/' . $path;
      if (is_dir($fullPath)) {
        $hashes = array_merge($hashes, $this->scanDirectory($fullPath));
      }
    }

    return $hashes;
  }

  private function scanDirectory(string $dir): array {
    $hashes = [];

    if (!is_dir($dir)) {
      return $hashes;
    }

    $items = @scandir($dir);

    foreach ($items as $item) {
      if ($item === '.' || $item === '..') {
        continue;
      }

      $path = $dir . '/' . $item;

      if (is_dir($path)) {
        $basename = basename($path);
        if (in_array($basename, $this->excludePaths)) {
          continue;
        }
        $hashes = array_merge($hashes, $this->scanDirectory($path));
      } else {
        $ext = pathinfo($path, PATHINFO_EXTENSION);
        if (in_array($ext, ['php', 'html', 'css', 'js'])) {
          $hashes[$path] = filemtime($path);
        }
      }
    }

    return $hashes;
  }

  private function renderError(\Throwable $e): string {
    $message = htmlspecialchars($e->getMessage());
    $file = htmlspecialchars($e->getFile());
    $line = $e->getLine();

    return <<<HTML
    <!DOCTYPE html>
    <html>
      <head>
        <meta charset="UTF-8">
        <title>Error - Newtron</title>
        <style>
        </style>
      </head>
      <body>
        <div class="error-container">
          <div class="error-header">
            <h1>Newtron Error</h1>
            <div class="error-type">Application Error</div>
          </div>
          <div class="error-body">
            <div class="error-message">
              {$message}
            </div>
            <div class="error-location">
              {$file}:{$line}
            </div>
            <div class="stack-trace">
              <pre>{$this->formatStackTrace($e)}</pre>
            </div>
          </div>
        </div>
      </body>
    </html>
    HTML;
  }

  private function formatStackTrace(\Throwable $e): string {
    return htmlspecialchars($e->getTraceAsString());
  }
}
