<?php


    require_once LIB_DIR.'/database/db.php';

    class CategoryModel
    {
        private $conn;
        public function __construct()
        {
            $db = new Database();
            $this->conn = $db->getConnection();
        }
        
         public function getAll($status=1,$trash=0)
        {
            $sql = "SELECT * FROM giude_categories WHERE status = ? AND trash = ? ORDER BY parent_id,cat_name ";

            $stmt =$this->conn->prepare($sql);
            $stmt ->bind_param( "ii",$status,$trash);
            $stmt ->execute();
            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        }
    }