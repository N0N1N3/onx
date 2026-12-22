<?php
// Run with php tests/helper_regression.php. No panel configuration is loaded.
if (PHP_SAPI !== 'cli') {
    exit;
}
date_default_timezone_set('UTC');
define('_CHECK_X_ME', true);
$root = dirname(__DIR__);
ob_start();
require $root . '/load.php';
ob_end_clean();

$check = static function ($ok, $name) {
    if (!$ok) {
        throw new RuntimeException($name);
    }
};
$today = new DateTimeImmutable('today');
foreach (['renew', 'codes_mini', 'mag'] as $module) {
    require $root . '/apps/' . $module . '.php';
    $class = new ReflectionClass(ucfirst($module) . '_AppAdmin');
    $panel = $class->newInstanceWithoutConstructor();
    foreach (['-', 'yesterday', 'today', '+10 days'] as $offset) {
        $expiry = $offset === '-' ? '-' : $today->modify($offset)->format('Y-m-d');
        $days = $offset === '+10 days' ? 11 : 1;
        $expected = $today->modify("+$days days")->format('Y-m-d');
        $check($panel->getEndDate($expiry, 101) === $expected, "$module renewal from $offset");
    }
    $future = $today->modify('first day of next month');
    $check($panel->getEndDate($future->format('Y-m-d'), 1) === $future->modify('+1 month')->format('Y-m-d'), "$module monthly renewal");
}

$check(preg_match('/^[a-zA-Z0-9]{10}$/', random_alphanumeric()) === 1, 'generated password');
$blog_id = -42;
$check(call_with_current_blog_id() === 42, 'absolute blog ID');
configure_database_prefix();
start_object_cache();
redirect_if_uninstalled();
run_shutdown_hooks();
$check(list_active_plugin_files() === [], 'standalone plugin list');

if (extension_loaded('gmp')) {
    require $root . '/includes/Maxmind.php';
    $stream = fopen('php://memory', 'w+');
    fwrite($stream, pack('N', 1));
    $decoder = new Decoder($stream, 1099511627776);
    $uint = new ReflectionMethod($decoder, 'decodeUint');
    $pointer = new ReflectionMethod($decoder, 'decodePointer');
    if (PHP_VERSION_ID < 80100) {
        $uint->setAccessible(true);
        $pointer->setAccessible(true);
    }
    $check($uint->invoke($decoder, str_repeat(chr(255), 8), 8) === '18446744073709551615', 'unsigned 64-bit value');
    $check($pointer->invoke($decoder, 24, 0)[0] === '1099511627777', 'large pointer');
    fclose($stream);
} else {
    echo "GMP checks skipped\n";
}
echo "Helper checks passed\n";
