<?php

    require_once LIB_DIR.'/database/db.php';

    class PageModel
    {
        private $conn;
        public function __construct()
        {
            $db = new Database();
            $this->conn = $db->getConnection();
        }
        
         public function getAll($status=1,$trash=0)
        {
            $sql = "SELECT page_id,title FROM giude_pages WHERE status = ? AND trash = ?  ";

            $stmt =$this->conn->prepare($sql);
            $stmt ->bind_param( "ii",$status,$trash);
            $stmt ->execute();
            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        }
        public function getById($Id)
        {
            $sql = "SELECT * FROM giude_pages WHERE page_id = ? AND trash = 0 AND status = 1";

            $stmt =$this->conn->prepare($sql);
            $stmt ->bind_param("i",$Id);
            $stmt ->execute();
            return $stmt->get_result()->fetch_assoc();
        }
    }