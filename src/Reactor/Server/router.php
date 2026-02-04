<?php

$watchPaths = ['app', 'config', 'public', 'routes', 'templates'];
$excludePaths = ['vendor', 'cache'];

if ($_SERVER['REQUEST_URI'] === '/__newtron/reload-check') {
  $currentHash = getCurrentFileHash($watchPaths, $excludePaths);
  $hashFile = sys_get_temp_dir() . '/newtron_hash_' . md5(getcwd());

  $lastHash = null;
  if (file_exists($hashFile)) {
    $lastHash = file_get_contents($hashFile);
  }

  if ($lastHash !== null && $currentHash !== $lastHash) {
    error_log("[Newtron] Files changed, triggering reload");
  }

  file_put_contents($hashFile, $currentHash);

  header('Content-Type: application/json');
  echo json_encode(['hash' => $currentHash]);
  exit;
}

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$documentRoot = $_SERVER['DOCUMENT_ROOT'];
$path = $documentRoot . $uri;

if ($uri !== '/' && file_exists($path) && is_file($path)) {
  return false;
}

$method = $_SERVER['REQUEST_METHOD'];
error_log("[Newtron] {$method} {$uri}");

try {
  ob_start();

  require $documentRoot . '/index.php';

  $content = ob_get_clean();

  if (isHtmlResponse($content)) {
    $content = injectReloadScript($content);
  }

  echo $content;
} catch (\Throwable $e) {
  ob_end_clean();
  http_response_code(500);
  echo renderError($e);
}

function getCurrentFileHash(array $watchPaths, array $excludePaths): string {
  $hashes = [];

  foreach ($watchPaths as $path) {
    $fullPath = getcwd() . '/' . $path;
    if (is_dir($fullPath)) {
      $hashes = array_merge($hashes, scanDirectory($fullPath, $excludePaths));
    }
  }

  return md5(serialize($hashes));
}

function scanDirectory(string $dir, array $excludePaths): array {
  $hashes = [];

  if (!is_dir($dir)) {
    return $hashes;
  }

  $items = @scandir($dir);
  if ($items === false) {
    return $hashes;
  }

  foreach ($items as $item) {
    if ($item === '.' || $item === '..') {
      continue;
    }

    $path = $dir . '/' . $item;

    if (is_dir($path)) {
      $basename = basename($path);
      if (in_array($basename, $excludePaths)) {
        continue;
      }
      $hashes = array_merge($hashes, scanDirectory($path, $excludePaths));
    } else {
      $ext = pathinfo($path, PATHINFO_EXTENSION);
      if (in_array($ext, ['php', 'html', 'css', 'js'])) {
        $hashes[$path] = filemtime($path);
      }
    }
  }

  return $hashes;
}

function isHtmlResponse(string $content): bool {
  return stripos(ltrim($content), '<!DOCTYPE') === 0 ||
    stripos(ltrim($content), '<html') === 0 ||
    preg_match('/<body[\s>]/i', $content);
}

function injectReloadScript(string $html): string {
  $script = <<<HTML
  <script>
    (function() {
      let lastHash = null;

      async function checkReload() {
        try {
          const res = await fetch('/__newtron/reload-check');
          const data = await res.json();

          if (lastHash && data.hash !== lastHash) {
            console.log('[Newtron] Files changed, reloading...');
            location.reload();
          }

          lastHash = data.hash;
        } catch (e) {}
      }

      setInterval(checkReload, 1000);
      checkReload();
    })();
  </script>
  HTML;

  if (stripos($html, '</body>') !== false) {
    return preg_replace('/<\/body>/i', $script . '</body>', $html, 1);
  }

  return $html . $script;
}

function renderError(\Throwable $e): string {
  $class = htmlspecialchars(get_class($e));
  $message = htmlspecialchars($e->getMessage());
  $file = htmlspecialchars($e->getFile());
  $line = $e->getLine();
  $trace = htmlspecialchars($e->getTraceAsString());
  $url = $_SERVER['REQUEST_URI'];
  $method = $_SERVER['REQUEST_METHOD'];
  $trace = "";
  foreach ($e->getTrace() as $i => $item) {
    $itemFileHtml = "";
    if (isset($item['file'])) {
      $itemFile = htmlspecialchars($item['file']);
      $itemFileHtml = <<<HTML
        <span class="trace-file">{$itemFile}</span>
        <span class="trace-line">({$item['line']})</span>:
      HTML;
    }
    $itemClass = isset($item['class']) ? htmlspecialchars($item['class'] . $item['type']) : '';
    $itemFunction = htmlspecialchars($item['function']);

    $trace .= <<<HTML
    <div class="trace-item">
      #{$i} 
      {$itemFileHtml}
      <span class="trace-function">
        {$itemClass}{$itemFunction}()
      </span>
    </div>
    HTML;
  }

  return <<<HTML
  <!DOCTYPE html>
  <html>
    <head>
      <title>Error - {$class}</title>
      <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background: #15171b; }
        .error-container { background: #f8f8f2; color: #15171b; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .error-header { color: #d32f2f; border-bottom: 2px solid #d32f2f; padding-bottom: 15px; margin-bottom: 20px; }
        .error-message { font-size: 18px; margin-bottom: 20px; }
        .error-location { background: #414558; color: #f8f8f2; padding: 10px; border-left: 4px solid #05b6e7; margin-bottom: 20px; }
        .stack-trace { background: #21222c; color: #f8f8f2; padding: 15px; border-radius: 4px; overflow-x: auto; }
        .trace-item { margin-bottom: 10px; }
        .trace-file { color: #05b6e7; }
        .trace-line { color: #fd971f; }
        .trace-function { color: #a6e22e; }
        .request-info { margin-top: 20px; padding: 15px; background: #cdf0fa; border-radius: 4px; }
      </style>
    </head>
    <body>
      <div class="error-container">
        <h1 class="error-header">
          {$class}
        </h1>
        
        <div class="error-message">
          <strong>{$message}</strong>
        </div>
        
        <div class="error-location">
          <strong>File:</strong> {$file}<br>
          <strong>Line:</strong> {$line}
        </div>
        
        <h3>Stack Trace:</h3>
        <div class="stack-trace">
          {$trace}
        </div>
        
        <div class="request-info">
          <h3>Request Information:</h3>
          <strong>URL:</strong> {$url}<br>
          <strong>Method:</strong> {$method}<br>
        </div>
      </div>
    </body>
  </html>
  HTML;
}
