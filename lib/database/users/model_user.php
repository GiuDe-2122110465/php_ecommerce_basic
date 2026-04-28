<?php
    require_once LIB_DIR.'/database/db.php';

    class UserModel {
        private $conn;
        public function __construct()
        {
            $db=new Database();
            $this->conn=$db->getConnection();
        }

        public function addUser($data)
        {
            $error=[];
            if(empty($data['username']))
            {
                $error []="tên đăng nhập không được để trống";
            }
             if(empty($data['fullname']))
            {
                $error []="họ tên không được để trống";
            } 
            if(empty($data['email']) || !filter_var($data['email'],FILTER_VALIDATE_EMAIL)) 

            {
                $error[]="email không hợp lệ";
            }
            if(empty($data['password']))
            {
                $error[]="mật khẩu không được để trống";
            }
            if($data['password']!==($data['confirm_password'] ??''))
            {
                $error[]="mật khẩu xác nhận không khớp";
            }
            if(!empty($error))
            {
                throw new Exception("lỗi dữ liệu : \n".implode("\n",$error));
            }
            $checkUser=$this->conn->prepare("SELECT user_id FROM giude_users WHERE username =  ? ");
            $checkUser ->bind_param("s",$data['username']);
            $checkUser->execute();
            $checkUser->store_result();
            if($checkUser->num_rows()>0)
            {
                throw new Exception("tên đăng nhập đã tồn tại");
            }
            $checkEmail=$this->conn->prepare("SELECT user_id from giude_users   WHERE  email =?");
             $checkEmail ->bind_param("s",$data['email']);
            $checkEmail->execute();
            $checkEmail->store_result();
                if($checkEmail->num_rows()>0)
                {
                    throw new Exception("email này đã được sử dụng");
                }

            $hashedPass=password_hash(  $data['password'],PASSWORD_DEFAULT);

            $data['avatar']=$data['avatar'] ?? null;
            $data['status']=$data['status'] ?? 1;
            $data['trash']=$data['trash'] ?? 0;
            $data['user_type']=$data['user_type'] ?? 'user';
            $created_at = date('Y-m-d H:i:s');


            $updated_at = $created_at;
            $sql=" INSERT INTO giude_users
                    (username,fullname,email,pass,avatar,status,trash,user_type,created_at,updated_at)
                    VALUES (?,?,?,?,?,?,?,?,?,?)";
            $stmt=$this->conn->prepare($sql);
            if(!$stmt)
            {
                throw new Exception("lỗi prepare sql: ".$this->conn->error);
            }
            $stmt->bind_param(
                "sssssiisss",
                $data['username'],
                $data['fullname'],
                $data['email'],
                $hashedPass,
                $data['avatar'],
                $data['status'],
                $data['trash'],
                $data['user_type'],
                $created_at,
                $updated_at,
            );
            if($stmt->execute())
            {
                return $this->conn->insert_id;
            }else   
            {
                throw new Exception("lỗi khi thêm người dùng: ".$stmt->error);
            }
        }

        public function loginUser($data)
        {
                $error=[];
                if(empty($data['username']))
                {
                    $error[]=' tên đăng nhập không được để trống';
                }
                if(empty($data['password']))
                {
                    $error[]='mật khẩu không được để trống>';
                }
                if(!empty($error))
                {
                    throw new Exception("lỗi dữ liệu:\n".implode("\n",$error));
                }
                $sql="SELECT user_id,username,fullname,email,pass,status,user_type,avatar FROM giude_users
                        WHERE username =? AND  trash =0
                        LIMIT 1";
                        $stmt =$this->conn->prepare($sql);
                        if(!$stmt)
                        {
                            throw new Exception("lỗi prepare SQL:".$this->conn->error);
                        }
                        $stmt->bind_param("s",$data['username']);
                        $stmt->execute();
                        $result =$stmt->get_result();
                        if($result->num_rows===0)
                        {
                            throw new Exception("tên đăng nhập không tồn tại");
                        }
                        $user =$result->fetch_assoc();
                        if((int)$user['status']!==1)
                        {
                            throw new Exception ("tài khoản của bạn đang bị khóa hoặc chưa được kích hoạt");
                        }
                        if(!password_verify($data['password'],$user['pass']))
                        {
                            throw new Exception("mật khẩu không chính xác,");
                        }
                        return [
                            'user_id'=> $user['user_id'],
                            'username'=> $user['username'],
                            'fullname'=> $user['fullname'],
                            'email'=> $user['email'],
                            'user_type'=> $user['user_type'],
                            'avatar'=> $user['avatar']
                        ]; 
        }
    }