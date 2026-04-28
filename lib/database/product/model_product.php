<?php


    require_once LIB_DIR.'/database/db.php';
    require_once LIB_DIR.'/alias.php';
    class ProductModel
    {
        private $conn;
        public function __construct()
        {
            $db = new Database();
            $this->conn = $db->getConnection();
        }
        //lấy tất cả sp
        //----------------------------------------------

        // public function getAll($status = 1, $trash = 0, $limit = LIMIT)
        // {
        // // SQL chuẩn, khoảng trắng đầy đủ, LIMIT không dùng ?
        // $sql = "SELECT * FROM giude_products WHERE trash = ? AND status = ? 
        //         ORDER BY created_at DESC 
        //         LIMIT ?";

        // $stmt = $this->conn->prepare($sql);

        // if (!$stmt) {
        //     die("Lỗi prepare: " . $this->conn->error);
        // }

        // $stmt->bind_param('iii', $trash, $status, $limit);
        // $stmt->execute();

        // return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        // }
        //----------------------------------------------
        // public function getAll($status =1 , $trash=0,$limit= LIMIT)
        // {
        //     $sql="SELECT * FROM giude_products WHERE trash = ? AND status = ?";
        //     $type='ii';
        //     $params=[$trash,$status];

        //     $sql.= 'ORDER BY created_at DESC LIMIT';
        //     $type.='i';
        //     $params[]=$limit;

        //     $stmt = $this->conn->prepare($sql);
        //     $stmt->bind_param($type,...$params);
        //     $stmt->execute();
        //     return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        // }
        //----------------------------------------------

        public function getAll($filters=[],$status = 1, $trash = 0, $limit = LIMIT,$offset = 0)
        {
            if($status==-1)
            {
                $sql = "SELECT * FROM giude_products WHERE trash = ? ";
                $type = 'i';
                $params = [$trash];
            }
            else
            {
                $sql = "SELECT * FROM giude_products WHERE trash = ? AND status = ?";
                $type = 'ii';
                $params = [$trash, $status];
            }
           
            // nếu có lọc category
            if(isset($filters['cat_id'])){
                $sql .= " AND cat_id = ?";
                $type .= 'i';
                $params[] = $filters['cat_id'];
            }
            if(isset($filters['search'])){
                $sql .= " AND product_name like ?";
                $type .= 's';
                $params[] ='%'. $filters['search'].'%';
            }
             if(isset($filters['min_price'])){
                $sql .= " AND price>=  ?";
                $type .= 'i';
                $params[] ='%'. $filters['min_price'];
            } if(isset($filters['max_price'])){
                $sql .= " AND price<=?";
                $type .= 'i';
                $params[] = $filters['max_price'].'%';
            }
            if($limit==-1)
           {
                $sql .= " ORDER BY created_at"; 
           }
           else
           {
                $sql .= " ORDER BY created_at DESC LIMIT ?,?";
                $type .= 'ii';
                $params[] = $offset;
                $params[] = $limit;
           }
            // thêm ORDER BY & LIMIT cuối cùng
            
            $stmt = $this->conn->prepare($sql);
            if(!$stmt){
                die("SQL Prepare Error: ".$this->conn->error);
            }

            $stmt->bind_param($type, ...$params);
            $stmt->execute();

            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        }

        public function getTopView($filters=[],$status = 1, $trash = 0, $limit = LIMIT)
        {
            $sql = "SELECT * FROM giude_products WHERE trash = ? AND status = ?";

            $type = 'ii';
            $params = [$trash, $status];

            // nếu có lọc category
            if(isset($filters['cat_id'])){
                $sql .= " AND cat_id = ?";
                $type .= 'i';
                $params[] = $filters['cat_id'];
            }
            if(isset($filters['search'])){
                $sql .= " AND product_name like ?";
                $type .= 's';
                $params[] ='%'. $filters['search'].'%';
            }
             if(isset($filters['min_price'])){
                $sql .= " AND price>=  ?";
                $type .= 'i';
                $params[] ='%'. $filters['min_price'];
            } if(isset($filters['max_price'])){
                $sql .= " AND price<=?";
                $type .= 'i';
                $params[] = $filters['max_price'].'%';
            }
            // thêm ORDER BY & LIMIT cuối cùng
            $sql .= " ORDER BY view DESC LIMIT ?";

            $type .= 'i';
            $params[] = $limit;

            $stmt = $this->conn->prepare($sql);
            if(!$stmt){
                die("SQL Prepare Error: ".$this->conn->error);
            }

            $stmt->bind_param($type, ...$params);
            $stmt->execute();

            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        }
        public function getHotProduct($filters=[],$status = 1, $trash = 0, $limit = LIMIT)
        {
            $sql = "SELECT * FROM giude_products WHERE trash = ? AND status = ?";

            $type = 'ii';
            $params = [$trash, $status];

            // nếu có lọc category
            if(isset($filters['cat_id'])){
                $sql .= " AND cat_id = ?";
                $type .= 'i';
                $params[] = $filters['cat_id'];
            }
            if(isset($filters['search'])){
                $sql .= " AND product_name like ?";
                $type .= 's';
                $params[] ='%'. $filters['search'].'%';
            }
             if(isset($filters['min_price'])){
                $sql .= " AND price>=  ?";
                $type .= 'i';
                $params[] ='%'. $filters['min_price'];
            } if(isset($filters['max_price'])){
                $sql .= " AND price<=?";
                $type .= 'i';
                $params[] = $filters['max_price'].'%';
            }
            // thêm ORDER BY & LIMIT cuối cùng
            $sql .= " AND tag LIKE '%hot%' ORDER BY created_at DESC LIMIT ? ";

            $type .= 'i';
            $params[] = $limit;

            $stmt = $this->conn->prepare($sql);
            if(!$stmt){
                die("SQL Prepare Error: ".$this->conn->error);
            }

            $stmt->bind_param($type, ...$params);
            $stmt->execute();

            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        }
        public function getNewProduct($filters=[],$status = 1, $trash = 0, $limit = LIMIT)
        {
            $sql = "SELECT * FROM giude_products WHERE trash = ? AND status = ?";

            $type = 'ii';
            $params = [$trash, $status];

            // nếu có lọc category
            if(isset($filters['cat_id'])){
                $sql .= " AND cat_id = ?";
                $type .= 'i';
                $params[] = $filters['cat_id'];
            }
            if(isset($filters['search'])){
                $sql .= " AND product_name like ?";
                $type .= 's';
                $params[] ='%'. $filters['search'].'%';
            }
             if(isset($filters['min_price'])){
                $sql .= " AND price>=  ?";
                $type .= 'i';
                $params[] ='%'. $filters['min_price'];
            } if(isset($filters['max_price'])){
                $sql .= " AND price<=?";
                $type .= 'i';
                $params[] = $filters['max_price'].'%';
            }
            // thêm ORDER BY & LIMIT cuối cùng
            $sql .= " ORDER BY launch_date DESC LIMIT ?";

            $type .= 'i';
            $params[] = $limit;

            $stmt = $this->conn->prepare($sql);
            if(!$stmt){
                die("SQL Prepare Error: ".$this->conn->error);
            }

            $stmt->bind_param($type, ...$params);
            $stmt->execute();

            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        }

        //----------------------------------------------

        // public function getAll($filters=[],$status = 1, $trash = 0, $limit = LIMIT)
        // {
        //     // SQL với 3 placeholder: trash, status, limit

        //     $sql = "SELECT * FROM giude_products WHERE trash = ? AND status = ? ORDER BY created_at DESC LIMIT ?";



        //     // Kiểu tham số: 3 số nguyên
        //     $type = 'iii';
        //     $params = [$trash, $status, $limit];



        //     if (isset($filters['cat_id']))
        //     {
        //         $sql.="AND cat_id=?";
        //         $type.='i';
        //         $params[]=$filters['cat_id'];
        //     }


            
        //     $stmt = $this->conn->prepare($sql);
        //     if (!$stmt) {
        //         die("SQL Prepare Error: " . $this->conn->error);
        //     }

        //     // Dùng spread operator để bind param
        //     $stmt->bind_param($type, ...$params);
        //     $stmt->execute();

        //     return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        // }
        //----------------------------------------------
        //lấy tất cả sản phẩm

        public function getByAlias($alias)
        {
            $sql = "SELECT * FROM giude_products WHERE alias = ? AND trash = 0 AND status = 1";

            $stmt =$this->conn->prepare($sql);
            $stmt ->bind_param("s",$alias);
            $stmt ->execute();
            return $stmt->get_result()->fetch_assoc();
        }
        public function getById($product_id)
        {
            $sql = "SELECT * FROM giude_products WHERE product_id = ? AND trash = 0 ";

            $stmt =$this->conn->prepare($sql);
            $stmt ->bind_param("i",$product_id);
            $stmt ->execute();
            return $stmt->get_result()->fetch_assoc();
        }

        public function getCount($filters=[], $status = 1, $trash = 0)
{
    $sql = "SELECT COUNT(*) FROM giude_products WHERE trash = ? AND status = ?";
    $type = "ii";
    $params = [$trash, $status];

    if(isset($filters['cat_id'])) {
        $sql .= " AND cat_id = ?";
        $type .= "i";
        $params[] = $filters['cat_id'];
    }

    if(isset($filters['search'])) {
        $sql .= " AND product_name LIKE ?";
        $type .= "s";
        $params[] = "%".$filters['search']."%";
    }

    if(isset($filters['min_price'])) {
        $sql .= " AND price >= ?";
        $type .= "i";
        $params[] = $filters['min_price'];
    }

    if(isset($filters['max_price'])) {
        $sql .= " AND price <= ?";
        $type .= "i";
        $params[] = $filters['max_price'];
    }

    $stmt = $this->conn->prepare($sql);
    if(!$stmt){
        die("SQL Prepare Error: ".$this->conn->error);
    }

    $stmt->bind_param($type, ...$params);
    $stmt->execute();

    $row = $stmt->get_result()->fetch_row();
    return $row[0];
}

    public function MoveToTrash($id)
    {
        $sql="UPDATE giude_products SET trash = 1 WHERE product_id= ?";
        $stmt=$this->conn->prepare($sql);
        $stmt->bind_param('i',$id);
        return $stmt->execute();
    }
    public function Restore($id)
    {
        $sql="UPDATE giude_products SET trash = 0 WHERE product_id= ?";
        $stmt=$this->conn->prepare($sql);
        $stmt->bind_param('i',$id);
        return $stmt->execute();
    }
    public function Remove($id)
    {
        $sql="DELETE from giude_products   WHERE product_id= ?";
        $stmt=$this->conn->prepare($sql);
        $stmt->bind_param('i',$id);
        return $stmt->execute();
    }
    public function ToggleStatus($id,$status)
    {
        if($status==1) $status=0;
        else $status=1;
        $sql="UPDATE giude_products SET status = ? WHERE product_id= ?";
        $stmt=$this->conn->prepare($sql);
        $stmt->bind_param('ii',$status,$id);
        return $stmt->execute();
    }


    public function add(&$data)
    
            {
                $error = [];

                        // Validate tên sản phẩm
                        if (empty($data['product_name'])) {
                            $error[] = 'Tên sản phẩm không được để trống';
                        }

                        // Validate cat_id
                        if (empty($data['cat_id']) || !is_numeric($data['cat_id'])) {
                            $error[] = 'Danh mục (cat_id) không hợp lệ';
                        }

                        // Validate price
                        if (!isset($data['price']) || !is_numeric($data['price']) || $data['price'] < 0) {
                            $error[] = 'Giá sản phẩm không hợp lệ';
                        }

                        // Nếu có lỗi -> dừng lại
                        if (!empty($error)) {
                            throw new Exception(implode(" | ", $error));
                        }

                $alias = createAlias($data['product_name']);

                $data['brand_id']  = $data['brand_id'] ?? null;
                $data['detail']    = $data['detail'] ?? '';
                $data['image']     = $data['image'] ?? '';
                $data['trash']     = $data['trash'] ?? 0;
                $data['status']    = $data['status'] ?? 1;
                $data['launch_date']= $data['launch_date'] ?? null;
                $data['tag']       = $data['tag'] ?? '';
                $data['view']      = $data['view'] ?? 0;
                $data['sale_price']= $data['sale_price'] ?? 0;
                $data['summary']   = $data['summary'] ?? '';

                $created_at = date('Y-m-d H:i:s');
                $updated_at = $created_at;

                $sql = "INSERT INTO giude_products 
                (product_name, alias, cat_id, brand_id, detail, price, image, trash, status, created_at, updated_at, launch_date, tag, view, sale_price, summary)
                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

                $stmt = $this->conn->prepare($sql);

                $stmt->bind_param(
                    "ssissdsiissssids",
                    $data['product_name'],
                    $alias,
                    $data['cat_id'],
                    $data['brand_id'],
                    $data['detail'],
                    $data['price'],
                    $data['image'],
                    $data['trash'],
                    $data['status'],
                    $created_at,
                    $updated_at,
                    $data['launch_date'],
                    $data['tag'],
                    $data['view'],
                    $data['sale_price'],
                    $data['summary'],
                );

                if ($stmt->execute()) return $this->conn->insert_id;
                throw new Exception("Insert lỗi: ".$stmt->error);
            }


            public function update($product_id, $data)
                    {
                        $error = [];

                        // Validate tên sản phẩm
                        if (empty($data['product_name'])) {
                            $error[] = 'Tên sản phẩm không được để trống';
                        }

                        // Validate cat_id
                        if (empty($data['cat_id']) || !is_numeric($data['cat_id'])) {
                            $error[] = 'Danh mục (cat_id) không hợp lệ';
                        }

                        // Validate price
                        if (!isset($data['price']) || !is_numeric($data['price']) || $data['price'] < 0) {
                            $error[] = 'Giá sản phẩm không hợp lệ';
                        }

                        // Nếu có lỗi -> dừng lại
                        if (!empty($error)) {
                            throw new Exception(implode(" | ", $error));
                        }

                        // Chuẩn hóa dữ liệu
                       // LUÔN tạo alias mới từ tên
                        $alias = createAlias($data['product_name']);

                        $data['brand_id']   = $data['brand_id']   ?? null;
                        $data['detail']     = $data['detail']     ?? '';
                        $data['trash']      = $data['trash']      ?? 0;
                        $data['status']     = $data['status']     ?? 1;
                        $data['launch_date']= $data['launch_date']?? null;
                        $data['tag']        = $data['tag']        ?? '';
                        $data['view']       = $data['view']       ?? 0;
                        $data['sale_price'] = $data['sale_price'] ?? 0;
                        $data['summary']    = $data['summary']    ?? '';
                        $updated_at         = date('Y-m-d H:i:s');

                        // SQL UPDATE — KHÔNG CÓ image
                        $sql = "UPDATE giude_products SET 
                                    product_name=?,
                                    alias=?,
                                    cat_id=?,
                                    brand_id=?,
                                    detail=?,
                                    price=?,
                                    trash=?,
                                    status=?,
                                    updated_at=?,
                                    launch_date=?,
                                    tag=?,
                                    view=?,
                                    sale_price=?,
                                    summary=?
                                WHERE product_id=?";

                        $stmt = $this->conn->prepare($sql);

                        // Kiểm tra prepare lỗi
                        if (!$stmt) {
                            throw new Exception("Lỗi prepare SQL: " . $this->conn->error);
                        }

                        // Gán tham số đúng thứ tự
                        $stmt->bind_param(
                            "ssiisdisssssiis",
                            $data['product_name'],
                            $alias,
                            $data['cat_id'],
                            $data['brand_id'],
                            $data['detail'],
                            $data['price'],
                            $data['trash'],
                            $data['status'],
                            $updated_at,
                            $data['launch_date'],
                            $data['tag'],
                            $data['view'],
                            $data['sale_price'],
                            $data['summary'],
                            $product_id
                        );

                        // Thực thi
                        if (!$stmt->execute()) {
                            throw new Exception("Cập nhật lỗi: " . $stmt->error);
                        }

                        return true; // thành công
                    }

}


    