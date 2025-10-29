<?php

namespace App\Helpers;

class UploadFileHelper {
    private $uploadDir = 'storage/files';
    private $maxFileSize = 10 * 1024 * 1024; // 10MB
    private $allowedMimes = [
        'application/pdf' => '.pdf',
        'application/msword' => '.doc',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => '.docx',
        'image/jpeg' => '.jpg',
        'image/png' => '.png'
    ];

    public function __construct($uploadDir = null)
    {           
        if ($uploadDir) {
            $this->uploadDir = $uploadDir;
        }
        $this->createUploadDirectory();
    }

    private function createUploadDirectory(){
        if (!is_dir($this->uploadDir)) {
            mkdir($this->uploadDir, 0755, true);
        }
    }
 
    public function upload($file){        
        // Kiểm tra xem có file được upload không
        if (!isset($file['tmp_name']) || empty($file['tmp_name'])) {
            return [
                'success' => false,
                'message' => 'Không có file được chọn'
            ];
        }

        // Kiểm tra lỗi upload
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return [
                'success' => false,
                'message' => $this->getUploadErrorMessage($file['error'])
            ];
        }

        // Kiểm tra kích thước file
        if ($file['size'] > $this->maxFileSize) {
            return [
                'success' => false,
                'message' => 'File quá lớn. Kích thước tối đa là ' . $this->formatBytes($this->maxFileSize)
            ];
        }

        // Kiểm tra loại file bằng MIME type
        $mimeType = mime_content_type($file['tmp_name']);        
        if (!array_key_exists($mimeType, $this->allowedMimes)) {
            return [
                'success' => false,
                'message' => 'Loại file không được hỗ trợ'
            ];
        }

        // Lấy thông tin file
        $fileName = basename($file['name']);
        $fileExtension = $this->allowedMimes[$mimeType];
        $newFileName = $this->generateFileName($fileName, $fileExtension);
        $filePath = $this->uploadDir . $newFileName;

        // Di chuyển file từ temporary đến thư mục upload
        if (move_uploaded_file($file['tmp_name'], $filePath)) {
            return [
                'success' => true,
                'message' => 'File uploaded thành công',
                'file_name' => $newFileName,
                'file_path' => $filePath,
                'original_name' => $fileName,
                'file_size' => $file['size']
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Không thể di chuyển file. Vui lòng kiểm tra quyền thư mục'
            ];
        }
    }

    /**
     * Tạo tên file duy nhất
     */
    private function generateFileName($originalName, $extension)
    {
        $nameWithoutExt = pathinfo($originalName, PATHINFO_FILENAME);
        $timestamp = time();
        $randomStr = bin2hex(random_bytes(5));
        return $nameWithoutExt . '_' . $timestamp . '_' . $randomStr . $extension;
    }

    /**
     * Lấy thông báo lỗi upload
     */
    private function getUploadErrorMessage($errorCode)
    {
        $errors = [
            UPLOAD_ERR_OK => 'Không có lỗi',
            UPLOAD_ERR_INI_SIZE => 'File vượt quá kích thước tối đa do server cho phép',
            UPLOAD_ERR_FORM_SIZE => 'File vượt quá kích thước tối đa do form cho phép',
            UPLOAD_ERR_PARTIAL => 'File chỉ được upload một phần',
            UPLOAD_ERR_NO_FILE => 'Không có file được chọn',
            UPLOAD_ERR_NO_TMP_DIR => 'Không tìm thấy thư mục tạm thời',
            UPLOAD_ERR_CANT_WRITE => 'Không thể ghi file',
            UPLOAD_ERR_EXTENSION => 'Upload bị hủy bởi extension'
        ];
        return $errors[$errorCode] ?? 'Lỗi upload không xác định';
    }

    /**
     * Format bytes thành dạng dễ đọc
     */
    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= (1 << (10 * $pow));
        return round($bytes, $precision) . ' UploadFileHelper.php' . $units[$pow];
    }

    /**
     * Xóa file
     */
    public function delete($filePath)
    {
        if (file_exists($filePath) && is_file($filePath)) {
            if (unlink($filePath)) {
                return ['success' => true, 'message' => 'File đã được xóa'];
            }
            return ['success' => false, 'message' => 'Không thể xóa file'];
        }
        return ['success' => false, 'message' => 'File không tồn tại'];
    }
    
// ============== CÁCH SỬ DỤNG ==============

// Khi người dùng submit form
// if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['decision_file'])) {
//     // Tạo instance của class
//     $fileUpload = new Fileupload('uploads/decisions/');

//     // Upload file
//     $result = $fileUpload->upload($_FILES['decision_file']);

//     // Trả về JSON response
//     header('Content-Type: application/json');
//     echo json_encode($result);
//     exit;
// }
// }
}
