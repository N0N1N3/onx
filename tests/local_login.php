<?php
if (PHP_SAPI !== 'cli') {
    exit;
}
define('PREFIX', 'fixture');
require __DIR__ . '/../includes/Auth.php';
foreach (['http', 'https', 'ftp'] as $protocol) {
    if (in_array($protocol, stream_get_wrappers(), true)) {
        stream_wrapper_unregister($protocol);
    }
}
$db = new class {
    public $queries = [];
    public $returned_rows = 1;
    public function ip_address() { return '127.0.0.1'; }
    public function query($sql) { $this->queries[] = $sql; return true; }
    public function fetch_assoc($result) {
        return [
            'adminid' => '1', 'adm_username' => 'test', 'adm_password' => 'fixture',
            'level' => '1', 'suspend' => '0', 'allowed_ips' => '', 'ipaddress' => '127.0.0.1',
            'lastlogin' => '', 'resel_bouquets' => '', 'can_delete' => '0',
            'can_change' => '0', 'num_free' => '0',
        ];
    }
};
$intro = (object)['input' => $db, 'db' => $db];
$auth = new Auth($db);
$auth->flag = 'fixture';
if (!$auth->check_admin_and_login('test', 'fixture') || !isset($_SESSION['fixture']['SessionValid'])
    || count($db->queries) !== 2 || strpos($db->queries[1], 'UPDATE fixture_admin') !== 0) {
    throw new RuntimeException('Unexpected local login behavior');
}
$_SESSION = [];
$db->returned_rows = 0;
if ($auth->check_admin_and_login('test', 'wrong') || $_SESSION || count($db->queries) !== 3) {
    throw new RuntimeException('Unexpected failed login behavior');
}
echo "Local login checks passed\n";
