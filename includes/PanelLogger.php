<?php
class PanelLogger
{
    public static $requestId = '';
    public static $requestStartedAt = 0;
    public static $enabled = true;
    public static $logFile = '';
    public static $maxBytes = 10485760;
    public static $queryLogEnabled = true;
    public static $queryLogMaxLen = 800;
    public static $logDir = '';
    public static $actionTimers = [];
    public static $sensitivePatterns = [
        '/(password\\s*=\\s*)([^\\s,;]+)/i',
        '/(passwd\\s*=\\s*)([^\\s,;]+)/i',
        '/(api_pass\\s*=\\s*)([^\\s,;]+)/i',
        '/(smtp_password\\s*=\\s*)([^\\s,;]+)/i',
        '/(ftp_pass\\s*=\\s*)([^\\s,;]+)/i'
    ];
    public static function init($baseDir, $enabled = true)
    {
        self::$enabled = (bool) $enabled;
        self::$requestId = self::makeRequestId();
        self::$requestStartedAt = microtime(true);
        self::$logDir = rtrim($baseDir, '/') . '/logs';
        self::$logFile = self::$logDir . '/panel_audit.log';
        if( !is_dir(self::$logDir) ) 
        {
            @mkdir(self::$logDir, 0755, true);
        }
    }
    public static function makeRequestId()
    {
        if( function_exists('random_bytes') ) 
        {
            return bin2hex(random_bytes(8));
        }
        return md5(uniqid('', true));
    }
    public static function event($eventType, $message = '', $data = [])
    {
        if( !self::$enabled ) 
        {
            return;
        }
        $uri = (isset($_SERVER['REQUEST_URI']) ? explode('?', $_SERVER['REQUEST_URI'], 2)[0] : '');
        $ip = (isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '');
        $method = (isset($_SERVER['REQUEST_METHOD']) ? $_SERVER['REQUEST_METHOD'] : '');
        $adminId = null;
        if( isset($_SESSION['admin_id']) ) 
        {
            $adminId = $_SESSION['admin_id'];
        }
        $payload = [
            'ts' => date('c'), 
            'rid' => self::$requestId, 
            'event' => $eventType, 
            'msg' => $message, 
            'method' => $method, 
            'uri' => $uri, 
            'ip' => $ip, 
            'admin_id' => $adminId, 
            'data' => $data
        ];
        self::writeJsonLine($payload);
    }
    public static function requestStart($app = '', $act = '')
    {
        self::event('REQUEST_START', 'request started', [
            'app' => $app, 
            'act' => $act, 
            'get_keys' => array_keys($_GET), 
            'post_keys' => array_keys($_POST)
        ]);
    }
    public static function requestEnd($status = 'OK')
    {
        $durationMs = intval((microtime(true) - self::$requestStartedAt) * 1000);
        self::event('REQUEST_END', 'request ended', [
            'status' => $status, 
            'duration_ms' => $durationMs, 
            'mem_peak' => memory_get_peak_usage(true)
        ]);
    }
    public static function methodCall($className, $methodName)
    {
        self::event('APP_METHOD', 'method call', [
            'class' => $className, 
            'method' => $methodName
        ]);
    }
    public static function actionStart($module, $action)
    {
        $key = $module . '::' . $action;
        self::$actionTimers[$key] = microtime(true);
        self::event('ACTION_ENTER', 'action start', [
            'module' => $module,
            'action' => $action
        ]);
    }
    public static function actionEnd($module, $action, $status = 'OK')
    {
        $key = $module . '::' . $action;
        $durationMs = 0;
        if( isset(self::$actionTimers[$key]) ) 
        {
            $durationMs = intval((microtime(true) - self::$actionTimers[$key]) * 1000);
            unset(self::$actionTimers[$key]);
        }
        self::event('ACTION_EXIT', 'action end', [
            'module' => $module,
            'action' => $action,
            'status' => $status,
            'duration_ms' => $durationMs
        ]);
    }
    public static function actionError($module, $action, $message, $context = [])
    {
        $data = array_merge([
            'module' => $module,
            'action' => $action
        ], $context);
        self::event('ACTION_ERROR', $message, $data);
    }
    public static function query($sql, $durationMs = 0, $error = '')
    {
        if( !self::$queryLogEnabled ) 
        {
            return;
        }
        $sql = trim(preg_replace('/\\s+/', ' ', $sql));
        if( strlen($sql) > self::$queryLogMaxLen ) 
        {
            $sql = substr($sql, 0, self::$queryLogMaxLen) . '...';
        }
        $sql = self::sanitizeSql($sql);
        self::event('DB_QUERY', 'database query', [
            'duration_ms' => $durationMs, 
            'error' => $error, 
            'sql' => $sql
        ]);
    }
    public static function exception($e)
    {
        if( !is_object($e) ) 
        {
            return;
        }
        self::event('EXCEPTION', (method_exists($e, 'getMessage') ? $e->getMessage() : 'unknown exception'), [
            'file' => (method_exists($e, 'getFile') ? $e->getFile() : ''), 
            'line' => (method_exists($e, 'getLine') ? $e->getLine() : 0), 
            'trace' => (method_exists($e, 'getTraceAsString') ? substr($e->getTraceAsString(), 0, 3000) : ''),
            'class' => get_class($e)
        ]);
    }
    public static function phpError($errno, $errstr, $errfile, $errline)
    {
        self::event('PHP_ERROR', $errstr, [
            'errno' => $errno, 
            'file' => $errfile, 
            'line' => $errline
        ]);
    }
    private static function writeJsonLine($payload)
    {
        if( self::$logFile == '' ) 
        {
            return;
        }
        self::rotateIfNeeded();
        $line = json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        if( $line === false ) 
        {
            return;
        }
        @file_put_contents(self::$logFile, $line . PHP_EOL, FILE_APPEND | LOCK_EX);
    }
    private static function rotateIfNeeded()
    {
        if( !file_exists(self::$logFile) ) 
        {
            return;
        }
        $size = @filesize(self::$logFile);
        if( $size !== false && self::$maxBytes < $size ) 
        {
            $archived = self::$logDir . '/panel_audit_' . date('Ymd_His') . '.log';
            @rename(self::$logFile, $archived);
        }
    }
    private static function sanitizeSql($sql)
    {
        foreach( self::$sensitivePatterns as $pattern ) 
        {
            $sql = preg_replace($pattern, '$1***', $sql);
        }
        return $sql;
    }
}
