<?php
/**
 * Phase 1 obfuscation inventory generator.
 *
 * Usage:
 *   php tools/list_obf.php
 *   php tools/list_obf.php /workspace/onx
 */

$root = isset($argv[1]) ? rtrim($argv[1], '/') : dirname(__DIR__);
$targets = [
    $root . '/load.php',
    $root . '/load2.php',
    $root . '/includes',
    $root . '/apps',
    $root . '/api',
    $root . '/V6'
];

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

    if( preg_match_all('/function\\s+(_obf_[A-Za-z0-9_]+)\\s*\\(([^)]*)\\)/', $content, $m, PREG_OFFSET_CAPTURE) ) 
    {
        foreach( $m[1] as $idx => $hit ) 
        {
            $name = $hit[0];
            $offset = $hit[1];
            $line = 1 + substr_count(substr($content, 0, $offset), "\n");
            $args = trim($m[2][$idx][0]);
            $argCount = ($args === '' ? 0 : count(array_filter(array_map('trim', explode(',', $args)))));
            if( !isset($defs[$name]) ) 
            {
                $defs[$name] = [
                    'name' => $name,
                    'defined_in' => $rel,
                    'defined_line' => $line,
                    'arg_count' => $argCount,
                    'args_raw' => $args
                ];
            }
        }
    }

    if( preg_match_all('/\\b(_obf_[A-Za-z0-9_]+)\\s*\\(/', $content, $u, PREG_OFFSET_CAPTURE) ) 
    {
        foreach( $u[1] as $hit ) 
        {
            $name = $hit[0];
            $offset = $hit[1];
            $line = 1 + substr_count(substr($content, 0, $offset), "\n");
            if( !isset($uses[$name]) ) 
            {
                $uses[$name] = [];
            }
            $uses[$name][] = [
                'file' => $rel,
                'line' => $line
            ];
        }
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
