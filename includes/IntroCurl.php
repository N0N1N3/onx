<?php 
class IntroCurl
{
    public $url = '';
    public $post = [];
    public $timeout = 5;
    public function __construct($url = '')
    {
        $this->url = $url;
    }
    public function getM3uVOD()
    {
        $this->post = [
            'mode' => 'm3u_vod', 
            'u' => 'm3u_vod', 
            'p' => 'm3u_vod', 
            'e' => 'expire', 
            'url' => $this->url
        ];
        return $this->runCurl();
    }
    public function runCurl()
    {
        throw new RuntimeException('External service disabled.');
    }
    public function set($name, $value)
    {
        $this->$name = $value;
    }
    public function post($api, $post)
    {
        throw new RuntimeException('External service disabled.');
    }
}
