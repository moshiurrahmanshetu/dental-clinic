<?php
/**
 * XSS Protection Helper
 * 
 * Provides XSS prevention utilities following OWASP standards
 */

namespace App\Helpers;

class XssProtection
{
    /**
     * Sanitize string for XSS
     *
     * @param string $string
     * @param string $encoding
     * @return string
     */
    public static function sanitize(string $string, string $encoding = 'UTF-8'): string
    {
        return htmlspecialchars($string, ENT_QUOTES | ENT_HTML5, $encoding);
    }

    /**
     * Sanitize array recursively
     *
     * @param array $array
     * @return array
     */
    public static function sanitizeArray(array $array): array
    {
        $sanitized = [];
        foreach ($array as $key => $value) {
            if (is_array($value)) {
                $sanitized[self::sanitize($key)] = self::sanitizeArray($value);
            } elseif (is_string($value)) {
                $sanitized[self::sanitize($key)] = self::sanitize($value);
            } else {
                $sanitized[self::sanitize($key)] = $value;
            }
        }
        return $sanitized;
    }

    /**
     * Sanitize JSON output
     *
     * @param mixed $data
     * @return string
     */
    public static function sanitizeJson($data): string
    {
        $json = json_encode($data);
        return self::sanitize($json);
    }

    /**
     * Clean HTML using HTML Purifier (if available)
     *
     * @param string $html
     * @return string
     */
    public static function cleanHtml(string $html): string
    {
        // If HTML Purifier is available, use it
        if (class_exists('HTMLPurifier')) {
            $config = \HTMLPurifier_Config::createDefault();
            $config->set('HTML.Allowed', 'p,b,i,u,a[href],strong,em,ul,ol,li,br,span[style]');
            $config->set('URI.AllowedSchemes', ['http', 'https']);
            $purifier = new \HTMLPurifier($config);
            return $purifier->purify($html);
        }
        
        // Fallback: strip tags and sanitize
        return strip_tags($html, '<p><b><i><u><a><strong><em><ul><ol><li><br><span>');
    }

    /**
     * Escape JavaScript
     *
     * @param string $string
     * @return string
     */
    public static function escapeJs(string $string): string
    {
        return json_encode($string);
    }

    /**
     * Escape CSS
     *
     * @param string $string
     * @return string
     */
    public static function escapeCss(string $string): string
    {
        return preg_replace('/[^a-zA-Z0-9\-_:#.]/', '', $string);
    }

    /**
     * Escape URL parameter
     *
     * @param string $string
     * @return string
     */
    public static function escapeUrl(string $string): string
    {
        return rawurlencode($string);
    }

    /**
     * Validate and sanitize input
     *
     * @param mixed $input
     * @param string $type
     * @return mixed
     */
    public static function validateInput($input, string $type = 'string')
    {
        switch ($type) {
            case 'int':
                return filter_var($input, FILTER_SANITIZE_NUMBER_INT);
            case 'float':
                return filter_var($input, FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
            case 'email':
                return filter_var($input, FILTER_SANITIZE_EMAIL);
            case 'url':
                return filter_var($input, FILTER_SANITIZE_URL);
            case 'string':
            default:
                return self::sanitize($input);
        }
    }

    /**
     * Check for XSS patterns
     *
     * @param string $string
     * @return bool
     */
    public static function containsXss(string $string): bool
    {
        $xssPatterns = [
            '/<script\b[^>]*>(.*?)<\/script>/is',
            '/<iframe\b[^>]*>(.*?)<\/iframe>/is',
            '/javascript:/i',
            '/on\w+\s*=/i',
            '/<\?php/i',
            '/<\?=/i',
            '/eval\s*\(/i',
            '/expression\s*\(/i'
        ];
        
        foreach ($xssPatterns as $pattern) {
            if (preg_match($pattern, $string)) {
                return true;
            }
        }
        
        return false;
    }

    /**
     * Remove potentially dangerous HTML attributes
     *
     * @param string $html
     * @return string
     */
    public static function removeDangerousAttributes(string $html): string
    {
        $dangerousAttributes = [
            'on\w+',
            'javascript:',
            'vbscript:',
            'data:',
            'expression\('
        ];
        
        foreach ($dangerousAttributes as $attr) {
            $html = preg_replace('/\s' . $attr . '\s*=\s*["\'][^"\']*["\']?/i', '', $html);
        }
        
        return $html;
    }

    /**
     * Encode for HTML attribute
     *
     * @param string $string
     * @return string
     */
    public static function encodeAttribute(string $string): string
    {
        return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
    }

    /**
     * Encode for JavaScript string
     *
     * @param string $string
     * @return string
     */
    public static function encodeJsString(string $string): string
    {
        return str_replace(
            ['\\', '"', "'", "\n", "\r", "\t", "\x08", "\x0c"],
            ['\\\\', '\\"', "\\'", '\\n', '\\r', '\\t', '\\b', '\\f'],
            $string
        );
    }

    /**
     * Sanitize filename for XSS
     *
     * @param string $filename
     * @return string
     */
    public static function sanitizeFilename(string $filename): string
    {
        // Remove path traversal attempts
        $filename = str_replace(['../', '..\\'], '', $filename);
        
        // Remove null bytes
        $filename = str_replace("\0", '', $filename);
        
        // Sanitize the name
        $filename = self::sanitize($filename);
        
        // Remove dangerous characters
        $filename = preg_replace('/[^a-zA-Z0-9._-]/', '_', $filename);
        
        return $filename;
    }
}
