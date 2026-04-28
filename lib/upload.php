<?php 
function uploadImage($fieldName, $uploadDir = UPLOAD_DIR . "/images", $maxSize = 2 * 1024 * 1024)
{
    try {

        // I/ Nếu không có file upload
        if (!isset($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] !== UPLOAD_ERR_OK) {
            return [
                'status' => 'error',
                'message' => 'Không có tệp được tải lên.'
            ];
        }

        $fileTmp  = $_FILES[$fieldName]['tmp_name'];
        $fileName = basename($_FILES[$fieldName]['name']);
        $fileExt  = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        // Kiểm tra loại file
        $allowedExt = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (!in_array($fileExt, $allowedExt)) {
            return [
                'status' => 'error',
                'message' => 'Định dạng ảnh không hợp lệ. Chỉ chấp nhận JPG, JPEG, PNG, GIF, WEBP.'
            ];
        }

        // Kiểm tra kích thước file
        if ($_FILES[$fieldName]['size'] > $maxSize) {
            return [
                'status' => 'error',
                'message' => 'Kích thước ảnh vượt quá giới hạn 2MB.'
            ];
        }

        // Kiểm tra MIME thực sự của file
        $mimeType = mime_content_type($fileTmp);
        if (strpos($mimeType, 'image/') !== 0) {
            return [
                'status' => 'error',
                'message' => 'File không phải là ảnh hợp lệ.'
            ];
        }

        // Tạo thư mục nếu chưa có
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        // Tạo tên file tránh trùng
        $safeName = time() . '_' . preg_replace('/[^a-zA-Z0-9_\-]/', '.', $fileName);
        $targetPath = rtrim($uploadDir, '/') . '/' . $safeName;

        // Di chuyển file về thư mục đích
        if (!move_uploaded_file($fileTmp, $targetPath)) {
            return [
                'status' => 'error',
                'message' => 'Không thể lưu file lên máy chủ.'
            ];
        }

        // Thành công
        return [
            'status' => 'success',
            'message' => 'Tải ảnh thành công',
            'filename' => $safeName
        ];

    } catch (Exception $e) {
        return [
            'status' => 'error',
            'message' => 'Lỗi: ' . $e->getMessage()
        ];
    }
}
