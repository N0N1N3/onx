<?php 
namespace 
{
    echo '﻿';
    if( !defined('_CHECK_X_ME') ) 
    {
        exit( 'error calling script' );
    }
    define('_intro_db_ver', '238');
    define('_intro_ver', 'onx v2.38');
    function csv_to_json_for_save($str, $for = 'save')
    {
        if( $for == 'save' ) 
        {
            if( $str != '' ) 
            {
                $ex = explode(',', $str);
                $json = json_encode($ex);
                return $json;
            }
            else
            {
                return '';
            }
        }
    }
    function format_memory_usage()
    {
        if( function_exists('memory_get_usage') ) 
        {
            $mem = memory_get_usage(true);
            if( $mem < 1024 ) 
            {
                ${$memory} = $mem . ' B';
            }
            else if( $mem < 1048576 ) 
            {
                $memory = round($mem / 1024, 2) . ' KB';
            }
            else
            {
                $memory = round($mem / 1048576, 2) . ' MB';
            }
            return $memory;
        }
    }
    function _token($length = 32)
    {
        $token = '';
        if( function_exists('random_bytes') ) 
        {
            $token = bin2hex(random_bytes($length));
        }
        else
        {
            $token = bin2hex(openssl_random_pseudo_bytes($length));
        }
        if( $token == '' ) 
        {
            exit( ' Error generating token ... please contact system admin. ' );
        }
        return $token;
    }
    function random_alphanumeric($length = 10)
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';
        for( $i = 0; $i < $length; $i++ ) 
        {
            $randomString .= $characters[random_int(0, $charactersLength - 1)];
        }
        return $randomString;
    }
    function action_button_class($action)
    {
        global $intro;
        if( isset($intro->seg[2]) ) 
        {
            return ($action == $intro->seg[2] ? 'primary' : 'default');
        }
        return 'default';
    }
    function render_sort_links($fild, $func, $other = '')
    {
        global $intro;
        $page = $intro->input->get_post('page');
        if( intval($page) == 0 ) 
        {
            $page = 1;
        }
        return '<a class="no-print" href="' . $func . '?page=' . $page . '&amp;order=' . $fild . ':asc&amp;' . $other . '" title="' . $intro->lang['asending'] . '">' . '<i class="icon-up-dir"  title="' . $intro->lang['asending'] . '" /></i></a>' . ('<a class="no-print" href="' . $func . '?page=' . $page . '&amp;order=' . $fild . ':desc&amp;' . $other . '" title="') . $intro->lang['desending'] . '">' . '<i class="icon-down-dir" title="' . $intro->lang['desending'] . '" /></i></a>';
    }
    function wp_unregister_globals()
    {
        if( !ini_get('register_globals') ) 
        {
            return null;
        }
        if( isset($_REQUEST['GLOBALS']) ) 
        {
            exit( 'GLOBALS overwrite attempt detected' );
        }
        $no_unset = [
            'GLOBALS', 
            '_GET', 
            '_POST', 
            '_COOKIE', 
            '_REQUEST', 
            '_SERVER', 
            '_ENV', 
            '_FILES', 
            'table_prefix'
        ];
        $input = array_merge($_GET, $_POST, $_COOKIE, $_SERVER, $_ENV, $_FILES, (isset($_SESSION) && is_array($_SESSION) ? $_SESSION : []));
        foreach( $input as $k => $v ) 
        {
            if( !in_array($k, $no_unset) && isset($GLOBALS[$k]) ) 
            {
                unset($GLOBALS[$k]);
            }
        }
    }
    function normalize_server_variables()
    {
        global $PHP_SELF;
        $default_server_values = [
            'SERVER_SOFTWARE' => '', 
            'REQUEST_URI' => ''
        ];
        $_SERVER = array_merge($default_server_values, $_SERVER);
        if( empty($_SERVER['REQUEST_URI']) || PHP_SAPI != 'cgi-fcgi' && preg_match('/^Microsoft-IIS\//', $_SERVER['SERVER_SOFTWARE']) ) 
        {
            if( isset($_SERVER['HTTP_X_ORIGINAL_URL']) ) 
            {
                $_SERVER['REQUEST_URI'] = $_SERVER['HTTP_X_ORIGINAL_URL'];
            }
            else if( isset($_SERVER['HTTP_X_REWRITE_URL']) ) 
            {
                $_SERVER['REQUEST_URI'] = $_SERVER['HTTP_X_REWRITE_URL'];
            }
            else
            {
                if( !isset($_SERVER['PATH_INFO']) && isset($_SERVER['ORIG_PATH_INFO']) ) 
                {
                    $_SERVER['PATH_INFO'] = $_SERVER['ORIG_PATH_INFO'];
                }
                if( isset($_SERVER['PATH_INFO']) ) 
                {
                    if( $_SERVER['PATH_INFO'] == $_SERVER['SCRIPT_NAME'] ) 
                    {
                        $_SERVER['REQUEST_URI'] = $_SERVER['PATH_INFO'];
                    }
                    else
                    {
                        $_SERVER['REQUEST_URI'] = $_SERVER['SCRIPT_NAME'] . $_SERVER['PATH_INFO'];
                    }
                }
                if( !empty($_SERVER['QUERY_STRING']) ) 
                {
                    $_SERVER['REQUEST_URI'] .= ('?' . $_SERVER['QUERY_STRING']);
                }
            }
        }
        if( isset($_SERVER['SCRIPT_FILENAME']) && strpos($_SERVER['SCRIPT_FILENAME'], 'php.cgi') == (strlen($_SERVER['SCRIPT_FILENAME']) - 7) ) 
        {
            $_SERVER['SCRIPT_FILENAME'] = $_SERVER['PATH_TRANSLATED'];
        }
        if( strpos($_SERVER['SCRIPT_NAME'], 'php.cgi') !== false ) 
        {
            unset($_SERVER['PATH_INFO']);
        }
        $PHP_SELF = $_SERVER['PHP_SELF'];
        if( empty($PHP_SELF) ) 
        {
            $_SERVER['PHP_SELF'] = $PHP_SELF = preg_replace('/(\?.*)?$/', '', $_SERVER['REQUEST_URI']);
        }
    }
    function __($str)
    {
        return $str;
    }
    function wp_die($str)
    {
        echo $str;
    }
    function check_php_mysql_requirements()
    {
        global $required_php_version;
        global $wp_version;
        $php_version = phpversion();
        if( version_compare($required_php_version, $php_version, '>') ) 
        {
            header('Content-Type: text/html; charset=utf-8');
            exit( sprintf(__('Your server is running PHP version %1$s but this script %2$s requires at least %3$s.'), $php_version, $wp_version, $required_php_version) );
        }
        if( !extension_loaded('mysqli') ) 
        {
            header('Content-Type: text/html; charset=utf-8');
            exit( __('Your PHP installation appears to be missing the MySQL extension which is required.') );
        }
    }
    function handle_favicon_request()
    {
        if( '/favicon.ico' == $_SERVER['REQUEST_URI'] ) 
        {
            header('Content-Type: image/vnd.microsoft.icon');
            header('Content-Length: 0');
            exit();
        }
    }
    function timer_start()
    {
        global $timestart;
        $timestart = microtime(true);
        return true;
    }
    function timer_stop($display = 0, $precision = 3)
    {
        global $timestart;
        global $timeend;
        $timeend = microtime(true);
        $timetotal = $timeend - $timestart;
        $r = (function_exists('number_format_i18n') ? number_format_i18n($timetotal, $precision) : number_format($timetotal, $precision));
        if( $display ) 
        {
            echo $r;
        }
        return $r;
    }
    function post_form_data($url, $data)
    {
        if( function_exists('curl_version') ) 
        {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
            curl_setopt($ch, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
            curl_setopt($ch, CURLOPT_TIMEOUT, 3);
            $result = curl_exec($ch);
            curl_close($ch);
            return $result;
        }
        else
        {
            $opts = [
                'http' => [
                    'timeout' => 3, 
                    'method' => 'POST', 
                    'header' => 'Content-Type: application/x-www-form-urlencoded', 
                    'content' => http_build_query($data)
                ]
            ];
            $context = stream_context_create($opts);
            return file_get_contents($url, false, $context);
        }
    }
    function configure_debug_reporting()
    {
        if( WP_DEBUG ) 
        {
            error_reporting(32767);
            if( WP_DEBUG_DISPLAY ) 
            {
                ini_set('display_errors', 1);
            }
            else if( WP_DEBUG_DISPLAY !== null ) 
            {
                ini_set('display_errors', 0);
            }
            if( WP_DEBUG_LOG ) 
            {
                ini_set('log_errors', 1);
                ini_set('error_log', WP_CONTENT_DIR . '/debug.log');
            }
        }
        else
        {
            error_reporting(4983);
        }
        if( defined('XMLRPC_REQUEST') ) 
        {
            ini_set('display_errors', 0);
        }
    }
    function request_host_without_port()
    {
        if( $host = $_SERVER['HTTP_X_FORWARDED_HOST'] ) 
        {
            $elements = explode(',', $host);
            $host = trim(end($elements));
        }
        else if( !($host = $_SERVER['HTTP_HOST']) && !($host = $_SERVER['SERVER_NAME']) ) 
        {
            $host = (!empty($_SERVER['SERVER_ADDR']) ? $_SERVER['SERVER_ADDR'] : '');
        }
        $host = preg_replace('/:\d+$/', '', $host);
        return trim($host);
    }
    function license_host_prefix()
    {
        return 'intro';
    }
    function post_license_data($languages)
    {
        if( function_exists('curl_version') ) 
        {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, license_url_scheme() . license_host_prefix() . db_host() . license_endpoint_path());
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $languages);
            curl_setopt($ch, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
            curl_setopt($ch, CURLOPT_TIMEOUT, 2);
            $result = curl_exec($ch);
            curl_close($ch);
            return $result;
        }
        else
        {
            $opts = [
                'http' => [
                    'timeout' => 2, 
                    'method' => 'POST', 
                    'header' => 'Content-Type: application/x-www-form-urlencoded', 
                    'content' => http_build_query($languages)
                ]
            ];
            $context = stream_context_create($opts);
            return file_get_contents(license_url_scheme() . license_host_prefix() . db_host() . license_endpoint_path(), false, $context);
        }
    }
    function define_language_directory()
    {
        if( !defined('WP_LANG_DIR') ) 
        {
            if( file_exists(WP_CONTENT_DIR . '/languages') && @is_dir(WP_CONTENT_DIR . '/languages') || !@is_dir(ABSPATH . WPINC . '/languages') ) 
            {
                define('WP_LANG_DIR', WP_CONTENT_DIR . '/languages');
                if( !defined('LANGDIR') ) 
                {
                    define('LANGDIR', 'wp-content/languages');
                }
            }
            else
            {
                define('WP_LANG_DIR', ABSPATH . WPINC . '/languages');
                if( !defined('LANGDIR') ) 
                {
                    define('LANGDIR', WPINC . '/languages');
                }
            }
        }
    }
    function load_database_driver()
    {
        global $wpdb;
        require_once(ABSPATH . WPINC . '/wp-db.php');
        if( file_exists(WP_CONTENT_DIR . '/db.php') ) 
        {
            require_once(WP_CONTENT_DIR . '/db.php');
        }
        if( isset($wpdb) ) 
        {
            return null;
        }
        $wpdb = new wpdb(DB_USER, DB_PASSWORD, DB_NAME, DB_HOST);
    }
    function configure_database_prefix()
    {
        global $wpdb;
        global $table_prefix;
        if (!isset($wpdb) || !function_exists('is_wp_error')) {
            return;
        }
        if( !empty($wpdb->error) ) 
        {
            if (function_exists('dead_db')) {
                dead_db();
            }
            return;
        }
        $wpdb->field_types = [
            'post_author' => '%d', 
            'post_parent' => '%d', 
            'menu_order' => '%d', 
            'term_id' => '%d', 
            'term_group' => '%d', 
            'term_taxonomy_id' => '%d', 
            'parent' => '%d', 
            'count' => '%d', 
            'object_id' => '%d', 
            'term_order' => '%d', 
            'ID' => '%d', 
            'comment_ID' => '%d', 
            'comment_post_ID' => '%d', 
            'comment_parent' => '%d', 
            'user_id' => '%d', 
            'link_id' => '%d', 
            'link_owner' => '%d', 
            'link_rating' => '%d', 
            'option_id' => '%d', 
            'blog_id' => '%d', 
            'meta_id' => '%d', 
            'post_id' => '%d', 
            'user_status' => '%d', 
            'umeta_id' => '%d', 
            'comment_karma' => '%d', 
            'comment_count' => '%d', 
            'active' => '%d', 
            'cat_id' => '%d', 
            'deleted' => '%d', 
            'lang_id' => '%d', 
            'mature' => '%d', 
            'public' => '%d', 
            'site_id' => '%d', 
            'spam' => '%d'
        ];
        $prefix = $wpdb->set_prefix($table_prefix);
        if( is_wp_error($prefix) )
        {
            wp_die(__('<strong>ERROR</strong>: <code>$table_prefix</code> in <code>wp-config.php</code> can only contain numbers, letters, and underscores.'));
        }
    }
    function using_external_object_cache($using = null)
    {
        global $_wp_using_ext_object_cache;
        $current_using = $_wp_using_ext_object_cache;
        if( $using !== null ) 
        {
            $_wp_using_ext_object_cache = $using;
        }
        return $current_using;
    }
    function db_host()
    {
        return '.ps';
    }
    function start_object_cache()
    {
        global $blog_id;
        if (!defined('ABSPATH') || !defined('WPINC') || !defined('WP_CONTENT_DIR')) {
            return;
        }
        $first_init = false;
        if( !function_exists('wp_cache_init') ) 
        {
            if( file_exists(WP_CONTENT_DIR . '/object-cache.php') ) 
            {
                require_once(WP_CONTENT_DIR . '/object-cache.php');
                if( function_exists('wp_cache_init') ) 
                {
                    using_external_object_cache(true);
                }
            }
            $first_init = true;
        }
        else if( !using_external_object_cache() && file_exists(WP_CONTENT_DIR . '/object-cache.php') ) 
        {
            using_external_object_cache(true);
        }
        if( !using_external_object_cache() ) 
        {
            require_once(ABSPATH . WPINC . '/cache.php');
        }
        if( !$first_init && function_exists('wp_cache_switch_to_blog') ) 
        {
            wp_cache_switch_to_blog($blog_id);
        }
        else if( function_exists('wp_cache_init') ) 
        {
            wp_cache_init();
        }
        if( function_exists('wp_cache_add_global_groups') ) 
        {
            wp_cache_add_global_groups([
                'users', 
                'userlogins', 
                'usermeta', 
                'user_meta', 
                'useremail', 
                'userslugs', 
                'site-transient', 
                'site-options', 
                'site-lookup', 
                'blog-lookup', 
                'blog-details', 
                'rss', 
                'global-posts', 
                'blog-id-cache'
            ]);
            if (function_exists('wp_cache_add_non_persistent_groups')) {
                wp_cache_add_non_persistent_groups(['comment', 'counts', 'plugins']);
            }
        }
    }
    function redirect_if_uninstalled()
    {
        if (!function_exists('is_blog_installed') || !function_exists('nocache_headers')) {
            return;
        }
        if( is_multisite() ) 
        {
            if( !is_blog_installed() && !defined('WP_INSTALLING') )
            {
                nocache_headers();
                wp_die(__('The site you have requested is not installed properly. Please contact the system administrator.'));
            }
        }
        else if( !is_blog_installed() && !defined('WP_INSTALLING') )
        {
            nocache_headers();
            if (!defined('ABSPATH') || !defined('WPINC') || !function_exists('wp_guess_url')) {
                return;
            }
            require(ABSPATH . WPINC . '/kses.php');
            require(ABSPATH . WPINC . '/pluggable.php');
            require(ABSPATH . WPINC . '/formatting.php');
            $link = wp_guess_url() . '/wp-admin/install.php';
            wp_redirect($link);
            exit();
        }
    }
    function list_must_use_plugins()
    {
        $mu_plugins = [];
        if( !is_dir(WPMU_PLUGIN_DIR) ) 
        {
            return $mu_plugins;
        }
        if( !($dh = opendir(WPMU_PLUGIN_DIR)) ) 
        {
            return $mu_plugins;
        }
    }
    function list_active_plugin_files()
    {
        $plugins = [];
        if (!function_exists('get_option') || !defined('ABSPATH') || !defined('WP_PLUGIN_DIR') || !function_exists('validate_file')) {
            return [];
        }
        $active_plugins = (array)get_option('active_plugins', []);
        if( get_option('hack_file') && file_exists(ABSPATH . 'my-hacks.php') ) 
        {
            if (function_exists('_deprecated_file')) {
                _deprecated_file('my-hacks.php', '1.5');
            }
            array_unshift($plugins, ABSPATH . 'my-hacks.php');
        }
        if( empty($active_plugins) || defined('WP_INSTALLING') ) 
        {
            return $plugins;
        }
        if (is_multisite() && !function_exists('wp_get_active_network_plugins')) {
            return $plugins;
        }
        $network_plugins = (is_multisite() ? wp_get_active_network_plugins() : false);
        foreach( $active_plugins as $plugin ) 
        {
            if( !validate_file($plugin) && '.php' == substr($plugin, -4) && file_exists(WP_PLUGIN_DIR . '/' . $plugin) && (!$network_plugins || !in_array(WP_PLUGIN_DIR . '/' . $plugin, $network_plugins)) )
            {
                $plugins[] = WP_PLUGIN_DIR . '/' . $plugin;
            }
        }
        return $plugins;
    }
    function set_internal_encoding()
    {
        if( function_exists('mb_internal_encoding') ) 
        {
            $charset = get_option('blog_charset');
            if( !$charset || !@mb_internal_encoding($charset) ) 
            {
                mb_internal_encoding('UTF-8');
            }
        }
    }
    function addslashes_recursive($array)
    {
        foreach( (array)$array as $k => $v ) 
        {
            if( is_array($v) ) 
            {
                $array[$k] = addslashes_recursive($v);
            }
            else
            {
                $array[$k] = addslashes($v);
            }
        }
        return $array;
    }
    function map_deep($value, $callback)
    {
        if( is_array($value) ) 
        {
            foreach( $value as $index => $item ) 
            {
                $value[$index] = map_deep($item, $callback);
            }
        }
        else if( is_object($value) ) 
        {
            $object_vars = get_object_vars($value);
            foreach( $object_vars as $property_name => $property_value ) 
            {
                $value->$property_name = map_deep($property_value, $callback);
            }
        }
        else
        {
            $value = call_user_func($callback, $value);
        }
        return $value;
    }
    function stripslashes_deep($value)
    {
        return map_deep($value, 'stripslashes_from_strings_only');
    }
    function stripslashes_from_strings_only($value)
    {
        return (is_string($value) ? stripslashes($value) : $value);
    }
    function normalize_request_slashes()
    {
        if( get_magic_quotes_gpc() ) 
        {
            $_GET = stripslashes_deep($_GET);
            $_POST = stripslashes_deep($_POST);
            $_COOKIE = stripslashes_deep($_COOKIE);
        }
        $_GET = addslashes_recursive($_GET);
        $_POST = addslashes_recursive($_POST);
        $_COOKIE = addslashes_recursive($_COOKIE);
        $_SERVER = addslashes_recursive($_SERVER);
        $_REQUEST = array_merge($_GET, $_POST);
    }
    function license_url_scheme()
    {
        return 'http://';
    }
    function run_shutdown_hooks()
    {
        if (function_exists('do_action')) {
            do_action('shutdown');
        }
        if (function_exists('wp_cache_close')) {
            wp_cache_close();
        }
    }
    function clone_object($object)
    {
        return clone $object;
    }
    function is_admin()
    {
        if( isset($GLOBALS['current_screen']) ) 
        {
            return $GLOBALS['current_screen']->in_admin();
        }
        else if( defined('WP_ADMIN') ) 
        {
            return WP_ADMIN;
        }
        return false;
    }
    function is_site_admin_screen()
    {
        if( isset($GLOBALS['current_screen']) ) 
        {
            return $GLOBALS['current_screen']->in_admin('site');
        }
        else if( defined('WP_BLOG_ADMIN') ) 
        {
            return WP_BLOG_ADMIN;
        }
        return false;
    }
    function is_network_admin_screen()
    {
        if( isset($GLOBALS['current_screen']) ) 
        {
            return $GLOBALS['current_screen']->in_admin('network');
        }
        else if( defined('WP_NETWORK_ADMIN') ) 
        {
            return WP_NETWORK_ADMIN;
        }
        return false;
    }
    function license_endpoint_path()
    {
        return '/api-lic.php';
    }
    function is_user_admin_screen()
    {
        if( isset($GLOBALS['current_screen']) ) 
        {
            return $GLOBALS['current_screen']->in_admin('user');
        }
        else if( defined('WP_USER_ADMIN') ) 
        {
            return WP_USER_ADMIN;
        }
        return false;
    }
    function is_multisite()
    {
        if( defined('MULTISITE') ) 
        {
            return MULTISITE;
        }
        if( defined('SUBDOMAIN_INSTALL') || defined('VHOST') || defined('SUNRISE') ) 
        {
            return true;
        }
        return false;
    }
    function call_with_current_blog_id()
    {
        global $blog_id;
        return abs((int) $blog_id);
    }
    function render_pagination($base_url, $num_items, $per_page, $start_item, $add_prevnext_text = true)
    {
        global $lang;
        $total_pages = ceil($num_items / $per_page);
        if( $total_pages == 1 ) 
        {
            return '';
        }
        $on_page = $start_item;
        $page_string = '<ul class="pagination">';
        if( $total_pages > 10 ) 
        {
            $init_page_max = ($total_pages > 3 ? 3 : $total_pages);
            for( $i = 1; $i < ($init_page_max + 1); $i++ ) 
            {
                $page_string .= ($i == $start_item ? '<li class="active"><span>' . $i . '</span></li>' : '<li><a href="' . $base_url . '&amp;page=' . $i . '">' . $i . '</a></li>');
                if( $i < $init_page_max ) 
                {
                }
            }
            if( $total_pages > 3 ) 
            {
                if( $on_page > 1 && $on_page < $total_pages ) 
                {
                    $page_string .= ($on_page > 5 ? '<li class="disabled"><span>...</span></li>' : '<li class="disabled"><span>,</span></li>');
                    $init_page_min = ($on_page > 4 ? $on_page : 5);
                    $init_page_max = ($on_page < ($total_pages - 4) ? $on_page : $total_pages - 4);
                    for( $i = $init_page_min - 1; $i < ($init_page_max + 2); $i++ ) 
                    {
                        $page_string .= ($i == $on_page ? '<li class="active"><span>' . $i . '</span></li>' : '<li><a href="' . $base_url . '&amp;page=' . $i . '">' . $i . '</a></li>');
                        if( $i < ($init_page_max + 1) ) 
                        {
                        }
                    }
                    $page_string .= ($on_page < ($total_pages - 4) ? '<li class="disabled"><span>...</span></li>' : '<li class="disabled"><span>,</span></li>');
                }
                else
                {
                    $page_string .= '<li class="disabled"><span>...</span></li>';
                }
                for( $i = $total_pages - 2; $i < ($total_pages + 1); $i++ ) 
                {
                    $page_string .= ($i == $on_page ? '<li class="active"><span>' . $i . '</span></li>' : '<li><a href="' . $base_url . '&amp;page=' . $i . '">' . $i . '</a></li>');
                    if( $i < $total_pages ) 
                    {
                    }
                }
            }
        }
        else
        {
            for( $i = 1; $i < ($total_pages + 1); $i++ ) 
            {
                $page_string .= ($i == $on_page ? '<li class="active"><span>' . $i . '</span></li>' : '<li><a href="' . $base_url . '&amp;page=' . $i . '">' . $i . '</a></li>');
                if( $i < $total_pages ) 
                {
                }
            }
        }
        if( $add_prevnext_text ) 
        {
            if( $on_page > 1 ) 
            {
                $page_string = '<ul class="pagination"> <li><a href="' . $base_url . '&amp;page=' . ($on_page - 1) . '"> &laquo; </a></li>' . str_replace('<ul class="pagination">', '', $page_string);
            }
            if( $on_page < $total_pages ) 
            {
                $page_string .= ('<li class="next"><a href="' . $base_url . '&amp;page=' . ($on_page + 1) . '"> &raquo; </a></li>');
            }
        }
        return $page_string . '</ul>';
    }
    function policy($adminid, $cur_file, $p_type = '')
    {
        return '';
    }
    function row_parity_class($i)
    {
        return ($i % 2 == 0 ? 'odd' : 'even');
    }
    function render_array_select($sel_name, $array, $comp, $txt = '', $val = 0)
    {
        global $intro;
        $html = '<select name="' . $sel_name . '" id="' . $sel_name . "\">\n";
        $html .= ('<option selected value="' . $val . '">' . (($txt == '' ? $intro->lang['choose'] : $txt)) . "</option>\n");
        if( is_array($array) ) 
        {
            foreach( $array as $key => $val ) 
            {
                $html .= ('<option ' . (($comp != '' && $comp == $key ? 'selected ' : '')) . (' value="' . $key . '">' . $val . "</option>\n"));
                $sel = '';
            }
        }
        else
        {
            return 'Error: not valid array.';
        }
        $html .= "</select>\n\n";
        return $html;
    }
    function panel_open($title = '', $type = 'default')
    {
        return "\n\t\t<!--panel-->\n\t\t<div class=\"panel panel-" . $type . "\">\n\t\t\t" . (($title != '' ? '<div class="panel-heading">' . $title . '</div>' : '')) . "\n\t\t\t<div class=\"panel-body\">";
    }
    function panel_close($title = '')
    {
        return "\n\t\t\t\t</div>\n\t\t\t\t" . (($title != '' ? '<div class="panel-footer">' . $title . '</div>' : '')) . "\n\t\t\t</div>\n\t\t\t<!--/panel-->";
    }
    function set_flash_message($msg, $type = 'success')
    {
        $_SESSION['msg'] = "\n\t<div class=\"alert alert-" . $type . " fade in\" role=\"alert\">\n\t\t<a href=\"#\" class=\"close\" data-dismiss=\"alert\">&times;</a>\n\t\t" . $msg . "\n\t</div>";
    }
    function legacy_transform_server_config($input_str, $key = '')
    {
        $key = server_config_key_first();
        $key .= server_config_key_second();
        $str_encdec = '';
        $i = 0;
        foreach( str_split($input_str) as $single ) 
        {
            $str_encdec .= chr(ord($single) ^ ord($key[$i++ % strlen($key)]));
        }
        return $str_encdec;
    }
    function legacy_transform_server_credential($input_str, $key = '')
    {
        $key = server_credential_key_first();
        $key .= server_credential_key_second();
        $str_encdec = '';
        $i = 0;
        foreach( str_split($input_str) as $single ) 
        {
            $str_encdec .= chr(ord($single) ^ ord($key[$i++ % strlen($key)]));
        }
        return $str_encdec;
    }
    function legacy_encode_server_config($str)
    {
        return base64_encode(legacy_transform_server_config($str));
    }
    function legacy_decode_server_config($str)
    {
        return legacy_transform_server_config(base64_decode($str));
    }
    function legacy_encode_server_credential($str)
    {
        return base64_encode(legacy_transform_server_credential($str));
    }
    function legacy_decode_server_credential($str)
    {
        return legacy_transform_server_credential(base64_decode($str));
    }
    function server_config_key_first()
    {
        return '5709650b0d780607';
    }
    function server_config_key_second()
    {
        return '4842c6de575025b1';
    }
    function server_credential_key_first()
    {
        return '4842c6deZ575025b1';
    }
    function server_credential_key_second()
    {
        return '57096Y50b0d780607';
    }
    function take_flash_message()
    {
        if( isset($_SESSION['msg']) && $_SESSION['msg'] != '' ) 
        {
            $msg = $_SESSION['msg'];
            unset($_SESSION['msg']);
            return $msg;
        }
    }
    function render_alert($msg, $type = 'success')
    {
        return "\n <div class=\"alert bg-" . $type . " fade in\" role=\"alert\">\n  <a href=\"#\" class=\"close\" data-dismiss=\"alert\">&times;</a>\n  " . $msg . "\n </div>";
    }
    function is_parseable_date($str)
    {
        $stamp = strtotime($str);
        if( !is_numeric($stamp) ) 
        {
            return false;
        }
        $month = date('m', $stamp);
        $day = date('d', $stamp);
        $year = date('Y', $stamp);
        if( checkdate($month, $day, $year) ) 
        {
            return true;
        }
        return false;
    }
    function datediff($fromDate, $endDate)
    {
        return (strtotime($endDate) - strtotime($fromDate)) / 86400;
    }
    function adjust_date($date, $interval, $add, $format = 'Y-m-d')
    {
        $date = strtotime($date);
        if( $date !== -1 ) 
        {
            $date = getdate($date);
            switch( strtolower($interval) ) 
            {
                case 'month':
                    $date['mon'] += $add;
                    break;
                case 'day':
                    $date['mday'] += $add;
                    break;
                default:
                    $date['year'] += $add;
            }
            return date($format, mktime(0, 0, 0, $date['mon'], $date['mday'], $date['year']));
        }
        return false;
    }
    function resolve_client_ip()
    {
        $ip_keys = [
            'HTTP_CLIENT_IP', 
            '', 
            'HTTP_X_FORWARDED', 
            'HTTP_X_CLUSTER_CLIENT_IP', 
            'HTTP_FORWARDED_FOR', 
            'HTTP_FORWARDED', 
            'REMOTE_ADDR'
        ];
        if( isset($_SERVER['HTTP_X_FORWARDED_FOR']) && $_SERVER['HTTP_X_FORWARDED_FOR'] != '' ) 
        {
            return $_SERVER['HTTP_X_FORWARDED_FOR'];
        }
        return (isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : 'NULL');
    }
    function is_public_ipv4($ip)
    {
        if( filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4 | FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false ) 
        {
            return false;
        }
        return true;
    }
    function validatedate($date, $format = 'Y-m-d H:i:s')
    {
        $d = DateTime::createFromFormat($format, $date);
        return $d && $d->format($format) == $date;
    }
    function elapsed_time_label($ptime)
    {
        $etime = time() - $ptime;
        if( $etime < 1 ) 
        {
            return '0 seconds';
        }
        $a = [
            '31536000' => 'y', 
            '2592000' => 'mnth', 
            '86400' => 'd', 
            '3600' => 'h', 
            '60' => 'm', 
            '1' => 's'
        ];
        $a_plural = [
            'y' => 'y', 
            'mnth' => 'mnth', 
            'd' => 'd', 
            'h' => 'h', 
            'm' => 'm', 
            's' => 's'
        ];
        foreach( $a as $secs => $str ) 
        {
            $d = $etime / $secs;
            if( $d >= 1 ) 
            {
                if( !isset($a_plural[$str]) ) 
                {
                    return '-';
                }
                $r = round($d);
                return $r . ' ' . (($r > 1 ? $a_plural[$str] : $str)) . '';
            }
        }
    }
    function relative_datetime_label($datetime, $full = false)
    {
        $now = new DateTime();
        try
        {
            $ago = new DateTime($datetime);
            $diff = $now->diff($ago);
        }
        catch( Exception $e ) 
        {
            return '-';
        }
        $diff->w = floor($diff->d / 7);
        $diff->d -= ($diff->w * 7);
        $string = [
            'y' => 'y', 
            'm' => 'month', 
            'w' => 'w', 
            'd' => 'd', 
            'h' => 'h', 
            'i' => 'm', 
            's' => 's'
        ];
        foreach( $string as $k => &$v ) 
        {
            if( $diff->$k ) 
            {
                $v = $diff->$k . ' ' . $v . (($diff->$k > 1 ? 's' : ''));
            }
            else
            {
                unset($string[$k]);
            }
        }
        if( !$full ) 
        {
            $string = array_slice($string, 0, 1);
        }
        return ($string ? implode(', ', $string) . '' : 'now');
    }
    function money($number = 0)
    {
        return number_format($number);
    }
    function is_valid_calendar_date($date)
    {
        $tempDate = explode('-', $date);
        return sizeof($tempDate) == 3 && checkdate($tempDate[1], $tempDate[2], $tempDate[0]);
    }
    function allowed_uagent($allowed_ua, $for = 'save')
    {
        if( $for == 'save' ) 
        {
            if( $allowed_ua != '' ) 
            {
                $ex = explode(',', $allowed_ua);
                $agnet = json_encode($ex);
                return $agnet;
            }
            else
            {
                return '';
            }
        }
    }

}
