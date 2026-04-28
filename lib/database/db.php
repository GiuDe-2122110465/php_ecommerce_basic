<?php
    require_once __DIR__ . '/../../config.php';

class Database {
    private $conn;
    public function __construct()
    {
        $this->connect();
    }
    private function connect()
    {
        $this->conn = new mysqli(DB_HOST,DB_USER,DB_PASS,DB_NAME);
        if($this->conn->connect_error)
        {
            die ('kết nối thất bại: '.$this->conn->connect_error);
        } else // echo "kết nối thành công </br>";
        $this->conn->set_charset("utf8mb4");
    }
    public function getConnection()
    {
        return $this->conn;
    }
    public function close()
    {
        if($this->conn)
        {
            $this->conn->close();
        }
    }
}


 $data=new Database();
 $data ->getConnection();