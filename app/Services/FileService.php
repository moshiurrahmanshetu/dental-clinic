<?php
/**
 * File Service
 * 
 * Handles file upload and management
 */

namespace App\Services;

class FileService extends Service
{
    /**
     * Allowed file types
     */
    private array $allowedTypes = [
        'image/jpeg',
        'image/jpg',
        'image/png',
        'image/gif',
        'application/pdf',
        'application/dicom',
        'text/plain',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
    ];

    /**
     * Maximum file size (10MB)
     */
    private int $maxFileSize = 10485760;

    /**
     * Upload file
     *
     * @param array $file
     * @param string $directory
     * @return string
     * @throws \Exception
     */
    public function uploadFile(array $file, string $directory): string
    {
        // Validate file
        $this->validateFile($file);

        // Create directory if it doesn't exist
        $uploadPath = PUBLIC_PATH . '/uploads/' . $directory;
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        // Generate unique filename
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid() . '_' . time() . '.' . $extension;
        $filepath = $uploadPath . '/' . $filename;

        // Move file
        if (!move_uploaded_file($file['tmp_name'], $filepath)) {
            throw new \Exception('Failed to upload file');
        }

        // Return relative path for storage
        return 'uploads/' . $directory . '/' . $filename;
    }

    /**
     * Validate file with comprehensive security checks
     *
     * @param array $file
     * @return void
     * @throws \Exception
     */
    private function validateFile(array $file): void
    {
        // Check for upload errors
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new \Exception('File upload error: ' . $this->getUploadErrorMessage($file['error']));
        }

        // Check file size
        if ($file['size'] > $this->maxFileSize) {
            throw new \Exception('File size exceeds maximum limit of 10MB');
        }

        // Check if file was actually uploaded
        if (!is_uploaded_file($file['tmp_name'])) {
            throw new \Exception('File upload validation failed');
        }

        // Check file type using MIME type
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mimeType, $this->allowedTypes)) {
            throw new \Exception('File type not allowed. Allowed types: ' . implode(', ', $this->allowedTypes));
        }

        // Check file extension matches MIME type
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $expectedExtensions = $this->getExpectedExtensions($mimeType);
        
        if (!in_array($extension, $expectedExtensions)) {
            throw new \Exception('File extension does not match file type');
        }

        // Check for double extensions
        if (preg_match('/\.[^.]+\.[^.]+$/', $file['name'])) {
            throw new \Exception('File cannot have double extensions');
        }

        // Check for null bytes
        if (strpos($file['name'], "\0") !== false) {
            throw new \Exception('Invalid filename detected');
        }

        // Check for dangerous characters in filename
        if (preg_match('/[<>:"|?*\x00-\x1F]/', $file['name'])) {
            throw new \Exception('Filename contains invalid characters');
        }

        // Check for path traversal attempts
        if (strpos($file['name'], '..') !== false || strpos($file['name'], '/') !== false || strpos($file['name'], '\\') !== false) {
            throw new \Exception('Path traversal attempt detected');
        }

        // Check file content for embedded scripts (for images)
        if (in_array($mimeType, ['image/jpeg', 'image/png', 'image/gif'])) {
            $this->validateImageContent($file['tmp_name']);
        }
    }

    /**
     * Get expected extensions for MIME type
     *
     * @param string $mimeType
     * @return array
     */
    private function getExpectedExtensions(string $mimeType): array
    {
        $mapping = [
            'image/jpeg' => ['jpg', 'jpeg'],
            'image/jpg' => ['jpg', 'jpeg'],
            'image/png' => ['png'],
            'image/gif' => ['gif'],
            'application/pdf' => ['pdf'],
            'application/dicom' => ['dcm', 'dicom'],
            'text/plain' => ['txt'],
            'application/msword' => ['doc'],
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => ['docx']
        ];
        
        return $mapping[$mimeType] ?? [];
    }

    /**
     * Validate image content for embedded scripts
     *
     * @param string $filepath
     * @return void
     * @throws \Exception
     */
    private function validateImageContent(string $filepath): void
    {
        $handle = fopen($filepath, 'rb');
        $content = fread($handle, 8192); // Read first 8KB
        fclose($handle);

        // Check for script tags
        if (preg_match('/<script/i', $content)) {
            throw new \Exception('Image file contains embedded scripts');
        }

        // Check for PHP tags
        if (preg_match('/<\?php/i', $content)) {
            throw new \Exception('Image file contains PHP code');
        }
    }

    /**
     * Get upload error message
     *
     * @param int $errorCode
     * @return string
     */
    private function getUploadErrorMessage(int $errorCode): string
    {
        $errors = [
            UPLOAD_ERR_INI_SIZE => 'The uploaded file exceeds the upload_max_filesize directive in php.ini',
            UPLOAD_ERR_FORM_SIZE => 'The uploaded file exceeds the MAX_FILE_SIZE directive that was specified in the HTML form',
            UPLOAD_ERR_PARTIAL => 'The uploaded file was only partially uploaded',
            UPLOAD_ERR_NO_FILE => 'No file was uploaded',
            UPLOAD_ERR_NO_TMP_DIR => 'Missing a temporary folder',
            UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk',
            UPLOAD_ERR_EXTENSION => 'A PHP extension stopped the file upload'
        ];

        return $errors[$errorCode] ?? 'Unknown upload error';
    }

    /**
     * Delete file
     *
     * @param string $filepath
     * @return bool
     */
    public function deleteFile(string $filepath): bool
    {
        $fullPath = PUBLIC_PATH . '/' . $filepath;
        
        if (file_exists($fullPath)) {
            return unlink($fullPath);
        }
        
        return false;
    }

    /**
     * Get file size in human readable format
     *
     * @param int $bytes
     * @return string
     */
    public function formatFileSize(int $bytes): string
    {
        if ($bytes === 0) return '0 Bytes';
        
        $k = 1024;
        $sizes = ['Bytes', 'KB', 'MB', 'GB'];
        $i = floor(log($bytes) / log($k));
        
        return round($bytes / pow($k, $i), 2) . ' ' . $sizes[$i];
    }

    /**
     * Validate image file
     *
     * @param array $file
     * @return bool
     */
    public function isImage(array $file): bool
    {
        $imageTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        
        return in_array($mimeType, $imageTypes);
    }

    /**
     * Validate PDF file
     *
     * @param array $file
     * @return bool
     */
    public function isPdf(array $file): bool
    {
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        
        return $mimeType === 'application/pdf';
    }

    /**
     * Resize image
     *
     * @param string $filepath
     * @param int $maxWidth
     * @param int $maxHeight
     * @return bool
     */
    public function resizeImage(string $filepath, int $maxWidth = 800, int $maxHeight = 600): bool
    {
        $fullPath = PUBLIC_PATH . '/' . $filepath;
        
        if (!file_exists($fullPath)) {
            return false;
        }

        $imageInfo = getimagesize($fullPath);
        if (!$imageInfo) {
            return false;
        }

        list($width, $height) = $imageInfo;
        
        // Calculate new dimensions
        $ratio = min($maxWidth / $width, $maxHeight / $height);
        $newWidth = (int)($width * $ratio);
        $newHeight = (int)($height * $ratio);

        // Create new image
        $imageType = $imageInfo[2];
        switch ($imageType) {
            case IMAGETYPE_JPEG:
                $source = imagecreatefromjpeg($fullPath);
                break;
            case IMAGETYPE_PNG:
                $source = imagecreatefrompng($fullPath);
                break;
            case IMAGETYPE_GIF:
                $source = imagecreatefromgif($fullPath);
                break;
            default:
                return false;
        }

        $newImage = imagecreatetruecolor($newWidth, $newHeight);
        
        // Preserve transparency for PNG and GIF
        if ($imageType === IMAGETYPE_PNG || $imageType === IMAGETYPE_GIF) {
            imagealphablending($newImage, false);
            imagesavealpha($newImage, true);
            $transparent = imagecolorallocatealpha($newImage, 255, 255, 255, 127);
            imagefilledrectangle($newImage, 0, 0, $newWidth, $newHeight, $transparent);
        }

        imagecopyresampled($newImage, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        // Save image
        switch ($imageType) {
            case IMAGETYPE_JPEG:
                imagejpeg($newImage, $fullPath, 90);
                break;
            case IMAGETYPE_PNG:
                imagepng($newImage, $fullPath, 9);
                break;
            case IMAGETYPE_GIF:
                imagegif($newImage, $fullPath);
                break;
        }

        imagedestroy($source);
        imagedestroy($newImage);

        return true;
    }
}
