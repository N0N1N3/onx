<?php
/**
 * Phase 1 obfuscation inventory generator.
 *
 * Usage:
 *   php tools/list_obf.php
 *   php tools/list_obf.php /workspace/onx
 */

$root = isset($argv[1]) ? rtrim($argv[1], '/') : dirname(__DIR__);
$targets = array_merge(glob($root . '/*.php') ?: [], [
    $root . '/includes',
    $root . '/apps',
    $root . '/api',
    $root . '/style',
    $root . '/V6'
]);

$phpFiles = [];
foreach( $targets as $target ) 
{
    if( is_file($target) && substr($target, -4) === '.php' ) 
    {
        $phpFiles[] = $target;
        continue;
    }
    if( !is_dir($target) ) 
    {
        continue;
    }
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($target));
    foreach( $it as $fileInfo ) 
    {
        if( $fileInfo->isFile() && substr($fileInfo->getFilename(), -4) === '.php' ) 
        {
            $phpFiles[] = $fileInfo->getPathname();
        }
    }
}

$defs = [];
$uses = [];

foreach( $phpFiles as $file ) 
{
    $content = @file_get_contents($file);
    if( $content === false ) 
    {
        continue;
    }
    $rel = ltrim(str_replace($root, '', $file), '/');

    $previous = null;
    $pending = null;
    $offset = 0;
    foreach (token_get_all($content) as $token) {
        $type = is_array($token) ? $token[0] : $token;
        $text = is_array($token) ? $token[1] : $token;
        $offset += strlen($text);
        if (in_array($type, [T_COMMENT, T_DOC_COMMENT, T_WHITESPACE], true)) {
            continue;
        }
        if ($pending !== null && $type === '(') {
            list($name, $line, $definition) = $pending;
            if ($definition) {
                $args = trim(explode(')', substr($content, $offset), 2)[0]);
                $defs[$name] = [
                    'defined_in' => $rel,
                    'defined_line' => $line,
                    'arg_count' => $args === '' ? 0 : count(explode(',', $args)),
                    'args_raw' => $args
                ];
            } else {
                $uses[$name][] = ['file' => $rel, 'line' => $line];
            }
        }
        $pending = null;
        if ($type === T_STRING && stripos($text, '_obf_') === 0
            && $previous !== T_OBJECT_OPERATOR && $previous !== T_DOUBLE_COLON) {
            $pending = [$text, $token[2], $previous === T_FUNCTION];
        }
        $previous = $type;
    }
}

$out = [];
$all = array_unique(array_merge(array_keys($defs), array_keys($uses)));
sort($all);

foreach( $all as $name ) 
{
    $def = isset($defs[$name]) ? $defs[$name] : null;
    $u = isset($uses[$name]) ? $uses[$name] : [];
    $files = [];
    foreach( $u as $one ) 
    {
        $files[$one['file']] = true;
    }
    $out[] = [
        'name' => $name,
        'defined_in' => ($def ? $def['defined_in'] : null),
        'defined_line' => ($def ? $def['defined_line'] : null),
        'arg_count' => ($def ? $def['arg_count'] : null),
        'args_raw' => ($def ? $def['args_raw'] : null),
        'usage_count' => count($u),
        'used_in_files_count' => count($files),
        'sample_uses' => array_slice($u, 0, 10)
    ];
}

$report = [
    'generated_at' => date('c'),
    'root' => $root,
    'php_files_scanned' => count($phpFiles),
    'obf_function_count' => count($out),
    'functions' => $out
];

$outputFile = $root . '/docs/obf_inventory.json';
file_put_contents($outputFile, json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

echo "Scanned files: " . count($phpFiles) . PHP_EOL;
echo "Obf functions: " . count($out) . PHP_EOL;
echo "Report: docs/obf_inventory.json" . PHP_EOL;
