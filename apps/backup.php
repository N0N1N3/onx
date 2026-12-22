<?php 
class Backup_AppAdmin
{
    public $appname = null;
    public $base = null;
    public $img_path = null;
    public function __construct($appname, $base, $img_path = '')
    {
        global $intro;
        $this->admin = $intro->auth->sess_admin();
        if( $this->admin['level'] != 1 ) 
        {
            exit( '<h3>Error: you don\'t have permisions to access this file.</h3>' );
        }
        $this->appname = $appname;
        $this->base = $base;
        $this->img_path = $img_path;
    }
    public function nav()
    {
        global $cur_file;
        echo "<div class=\"app_nav\">\n\t\t<a class=\"btn btn-" . action_button_class('index') . ('" href="' . $this->base . "/index\"><icon class=\"icon-hdd\"> Remote Backup</icon> </a> \n\t\t<a class=\"btn btn-") . action_button_class('options') . ('" href="' . $this->base . "/options\"><icon class=\"icon-cog\"> Options </icon> </a> \n\t\t</div>");
        echo '<h1>Comming Soon ... </h1>';
    }
    public function index()
    {
        global $intro;
        global $array;
        $sql = $intro->db->query('select * from ' . PREFIX . '_options');
        while( $row = $intro->db->fetch_assoc($sql) ) 
        {
            $op_name = trim($row['name']);
            $options[$op_name] = trim($row['val']);
        }
        $this->nav();
        echo panel_open('<i class="icon-star"></i> Backup Status ');
        echo "\n\t\t<form method=\"GET\" name=\"form_add\" action=\"" . $this->base . "/run_backup\" enctype=\"multipart/form-data\">\n\t\t<table cellspacing=\"2\" style=\"margin:auto;width:95%\">\n\t\t<tr>\n\t\t\t<td> Status:</td>\n\t\t\t<td>" . $options['backup_ftp_status'] . "</td>\n\t\t</tr>\n\n\t\t</table>\n\t\t<br/>\n\t\t<br/>\n\t\t<input class=\"btn btn-primary\" type=\"submit\" value=\" Run Backup Now\" />\n\t\t</form>";
        echo panel_close();
    }
    public function run_backup()
    {
        global $intro;
        global $array;
        global $config;
        $this->nav();
        $username = $config['db']['username'];
        $password = $config['db']['password'];
        $database = $config['db']['database'];
        $port = $config['db']['port'];
        $file = date('Y-m-d_H_i_s');
        $dumpCmd = 'MYSQL_PWD=' . escapeshellarg($password) . ' mysqldump -u' . escapeshellarg($username) . ' -P' . intval($port) . ' ' . escapeshellarg($database);
        exec('(' . $dumpCmd . ' | gzip > /var/www/b/' . $file . '.gz) 2>&1', $output, $result);
        if( class_exists('PanelLogger') ) 
        {
            PanelLogger::event('BACKUP_RUN', 'manual backup executed', ['result' => $result, 'file' => $file . '.gz']);
        }
        var_dump($result);
        echo '<br />';
        var_dump($output);
        echo '<br />';
    }
    public function options()
    {
        echo render_alert('Only local backups are enabled.', 'warning');
    }
    public function Save()
    {
        echo render_alert('Only local backups are enabled.', 'warning');
    }
    public function OptionsCheckNew($name)
    {
        global $intro;
        $sql = $intro->db->query('select * from ' . PREFIX . ('_options where name=\'' . $name . '\''));
        if( mysqli_num_rows($sql) == 0 ) 
        {
            $intro->db->insert(PREFIX . '_options', ['name' => $name]);
        }
    }
}
