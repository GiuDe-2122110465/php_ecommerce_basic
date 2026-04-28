<?php
    require_once LIB_DIR.'/database/db.php';
    class OrderModel
    {
        private $conn;
        public function __construct()
        {
            $db = new Database();
            $this->conn = $db->getConnection();
        }
        
         public function CreateOrder($orderData)
         {
            if(empty($_SESSION['cart']) || count($_SESSION['cart']) == 0)
            {
                throw new Exception("giỏ hàng trống không thể tạo đơn hàng.");
            }
            $this->conn->begin_transaction();
            try{
                $now=date('Y-m-d H:i:s');
                $user_id=!empty($orderData['user_id']) ? $orderData['user_id'] : null;
                $status=$orderData['status'] ?? 1;
                $note=$orderData['note'] ??null;

                $total=0;
                foreach($_SESSION['cart'] as $id =>$item)
                {
                    $total+=$item['price']*$item['quantity'];
                }
                $sql="INSERT INTO giude_orders 
                            (user_id, customer_name, address, phone, email, total, note, status, trash, created_at, updated_at)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                    ";
                    $stmt=$this->conn->prepare($sql);
                    if(!$stmt) throw new Exception("lỗi prepare order:" .$this->conn->error);
                    $trash = 0;

                            $stmt->bind_param(
                                "isssssdisii",
                                $user_id,
                                $orderData['customer_name'],
                                $orderData['address'],
                                $orderData['phone'],
                                $orderData['email'],
                                $total,
                                $note,
                                $status,
                                $trash,
                                $now,
                                $now
                            );

                    $stmt->execute();
                    $order_id =$this->conn->insert_id;

                    $sql_detail="INSERT INTO order_details (order_id,product_id,price,quantity,created_at,updated_at)
                        VALUES (?,?,?,?,?,?)";
                        $stmt_detail=$this->conn->prepare($sql_detail);
                        if(!$stmt_detail) throw new Exception("lỗi prepare order detail:" .$this->conn->error);

                        foreach($_SESSION['cart'] as $product_id => $item)
                        {
                            $price =$item['price'];
                            $quantity=$item['quantity'];
                            $stmt_detail->bind_param(
                                    'iidiss',
                                    $order_id,
                                    $product_id,
                                    $price,
                                    $quantity,
                                    $now,
                                    $now
                                );

                            $stmt_detail->execute();
                        }
                        unset($_SESSION['cart']);

                        $this->conn->commit();
                        return $order_id;
            }catch (Exception $e)
            {
                $this->conn->rollback();
                throw new Exception("tạo đơn hàng thất bại: ".$e->getMessage());
            }
         }
    }