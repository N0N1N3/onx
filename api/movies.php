<?php 
class Movies
{
    public function __construct($API, $mode)
    {
        echo json_encode([]);
    }
    public function intro_url($url, $data = [])
    {
        throw new RuntimeException('External service disabled.');
    }
}
