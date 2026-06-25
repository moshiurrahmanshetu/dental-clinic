<?php
/**
 * Base Service
 * 
 * Provides common functionality for all services
 */

namespace App\Services;

abstract class Service
{
    /**
     * Handle service exceptions
     *
     * @param \Exception $e
     * @return void
     * @throws \Exception
     */
    protected function handleException(\Exception $e): void
    {
        // Log the error
        error_log($e->getMessage());
        
        // Re-throw for controller to handle
        throw $e;
    }

    /**
     * Validate data
     *
     * @param array $data
     * @param array $rules
     * @return array
     * @throws \InvalidArgumentException
     */
    protected function validate(array $data, array $rules): array
    {
        $errors = [];
        
        foreach ($rules as $field => $rule) {
            $ruleArray = explode('|', $rule);
            $value = $data[$field] ?? null;
            
            foreach ($ruleArray as $r) {
                if ($r === 'required' && empty($value)) {
                    $errors[$field][] = "The {$field} field is required.";
                }
                
                if (strpos($r, 'min:') === 0 && strlen($value) < (int) substr($r, 4)) {
                    $errors[$field][] = "The {$field} must be at least " . substr($r, 4) . " characters.";
                }
                
                if (strpos($r, 'max:') === 0 && strlen($value) > (int) substr($r, 4)) {
                    $errors[$field][] = "The {$field} must not exceed " . substr($r, 4) . " characters.";
                }
                
                if ($r === 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $errors[$field][] = "The {$field} must be a valid email address.";
                }
            }
        }
        
        if (!empty($errors)) {
            throw new \InvalidArgumentException(json_encode($errors));
        }
        
        return $data;
    }
}
