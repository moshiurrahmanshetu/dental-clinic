<?php
/**
 * Response Helper
 * 
 * Handles HTTP responses
 */

namespace App\Helpers;

class Response
{
    /**
     * Redirect to URL
     *
     * @param string $url
     * @return void
     */
    public static function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }

    /**
     * Redirect back to previous page
     *
     * @return void
     */
    public static function back(): void
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? '/';
        self::redirect($referer);
    }

    /**
     * Return JSON response
     *
     * @param array $data
     * @param int $status
     * @return void
     */
    public static function json(array $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    /**
     * Return JSON success response
     *
     * @param mixed $data
     * @param string $message
     * @return void
     */
    public static function success(mixed $data = null, string $message = 'Success'): void
    {
        self::json([
            'success' => true,
            'data' => $data,
            'message' => $message
        ]);
    }

    /**
     * Return JSON error response
     *
     * @param string $message
     * @param int $status
     * @param array $errors
     * @return void
     */
    public static function error(string $message, int $status = 400, array $errors = []): void
    {
        self::json([
            'success' => false,
            'message' => $message,
            'errors' => $errors
        ], $status);
    }

    /**
     * Abort request with error code
     *
     * @param int $code
     * @param string $message
     * @return void
     */
    public static function abort(int $code, string $message = ''): void
    {
        http_response_code($code);
        
        $errorView = APP_PATH . '/Views/errors/' . $code . '.php';
        
        if (file_exists($errorView)) {
            require $errorView;
        } else {
            echo "<h1>Error {$code}</h1>";
            if ($message) {
                echo "<p>{$message}</p>";
            }
        }
        
        exit;
    }

    /**
     * Set response header
     *
     * @param string $key
     * @param string $value
     * @return void
     */
    public static function header(string $key, string $value): void
    {
        header("{$key}: {$value}");
    }

    /**
     * Set response status code
     *
     * @param int $code
     * @return void
     */
    public static function status(int $code): void
    {
        http_response_code($code);
    }

    /**
     * Download file
     *
     * @param string $filePath
     * @param string $fileName
     * @return void
     */
    public static function download(string $filePath, string $fileName = ''): void
    {
        if (!file_exists($filePath)) {
            self::abort(404, 'File not found');
        }

        $fileName = $fileName ?: basename($filePath);
        
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $fileName . '"');
        header('Content-Length: ' . filesize($filePath));
        header('Cache-Control: no-cache, must-revalidate');
        header('Pragma: no-cache');
        
        readfile($filePath);
        exit;
    }
}
