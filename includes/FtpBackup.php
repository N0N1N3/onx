<?php 
class FtpBackup
{
    public $db_count = -1;
    public $ftp_count = -1;
    public $db = null;
    public $ftp = [];
    public function __construct()
    {
        set_time_limit(0);
        $this->db_count++;
        $this->db[$this->db_count]['db_user'] = '';
        $this->db[$this->db_count]['db_password'] = '';
        $this->db[$this->db_count]['db_name'] = '';
        $this->db[$this->db_count]['sql_file'] = 'dump_' . date('Y-m-d_H-i-s') . ('_' . $this->db[$this->db_count]['db_name'] . '.sql');
        $this->ftp_count++;
        $this->ftp[$this->ftp_count]['ftps'] = false;
        $this->ftp[$this->ftp_count]['ftp_server'] = '';
        $this->ftp[$this->ftp_count]['ftp_user'] = '';
        $this->ftp[$this->ftp_count]['ftp_password'] = '';
        $this->ftp[$this->ftp_count]['ftp_passive_mode'] = true;
        $this->ftp[$this->ftp_count]['ftp_remote_folder'] = '';
    }
    public function run()
    {
        throw new RuntimeException('Remote backups are disabled. Use the local backup action.');
    }
}
