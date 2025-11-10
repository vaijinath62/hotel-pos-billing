<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Security Helper Library
 * 
 * Provides input validation, sanitization, and security utilities
 */
class Security_helper {
    
    /**
     * Validate and sanitize input
     * 
     * @param mixed $input Input to validate
     * @param string $type Type of validation (string, int, float, email, mobile, etc.)
     * @param int $max_length Maximum length for strings
     * @param mixed $default Default value if validation fails
     * @return mixed Sanitized input or default value
     */
    public static function validate_input($input, $type = 'string', $max_length = null, $default = null) {
        if ($input === null || $input === '') {
            return $default;
        }
        
        switch ($type) {
            case 'int':
            case 'integer':
                $value = filter_var($input, FILTER_VALIDATE_INT);
                return $value !== false ? $value : $default;
                
            case 'float':
            case 'double':
                $value = filter_var($input, FILTER_VALIDATE_FLOAT);
                return $value !== false ? $value : $default;
                
            case 'email':
                $value = filter_var($input, FILTER_VALIDATE_EMAIL);
                return $value !== false ? strtolower(trim($value)) : $default;
                
            case 'mobile':
                // Remove non-numeric characters
                $value = preg_replace('/[^0-9]/', '', $input);
                // Validate mobile number (10 digits for Indian numbers, adjust as needed)
                if (preg_match('/^[0-9]{10}$/', $value)) {
                    return $value;
                }
                return $default;
                
            case 'alphanumeric':
                $value = preg_replace('/[^a-zA-Z0-9]/', '', $input);
                if ($max_length && strlen($value) > $max_length) {
                    $value = substr($value, 0, $max_length);
                }
                return $value;
                
            case 'string':
            default:
                // Trim and sanitize string
                $value = trim($input);
                // Remove null bytes
                $value = str_replace("\0", '', $value);
                // Apply length limit
                if ($max_length && strlen($value) > $max_length) {
                    $value = substr($value, 0, $max_length);
                }
                return $value;
        }
    }
    
    /**
     * Sanitize string for database operations
     * 
     * @param string $input Input string
     * @return string Sanitized string
     */
    public static function sanitize_db_input($input) {
        if ($input === null) {
            return '';
        }
        
        // Remove null bytes
        $input = str_replace("\0", '', $input);
        
        // Trim whitespace
        $input = trim($input);
        
        return $input;
    }
    
    /**
     * Validate required fields
     * 
     * @param array $data Data array
     * @param array $required_fields Required field names
     * @return array Array of missing fields or empty array if all present
     */
    public static function validate_required($data, $required_fields) {
        $missing = array();
        
        foreach ($required_fields as $field) {
            if (!isset($data[$field]) || $data[$field] === '' || $data[$field] === null) {
                $missing[] = $field;
            }
        }
        
        return $missing;
    }
    
    /**
     * Validate string length
     * 
     * @param string $input Input string
     * @param int $min Minimum length
     * @param int $max Maximum length
     * @return bool True if valid
     */
    public static function validate_length($input, $min = 0, $max = null) {
        $length = strlen($input);
        
        if ($length < $min) {
            return false;
        }
        
        if ($max !== null && $length > $max) {
            return false;
        }
        
        return true;
    }
    
    /**
     * Escape output for HTML display
     * 
     * @param mixed $value Value to escape
     * @return string Escaped string
     */
    public static function escape_output($value) {
        if ($value === null) {
            return '';
        }
        
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
    
    /**
     * Validate file upload
     * 
     * @param array $file $_FILES array element
     * @param array $allowed_types Allowed MIME types
     * @param int $max_size Maximum file size in bytes
     * @return array ['valid' => bool, 'error' => string]
     */
    public static function validate_file_upload($file, $allowed_types = array(), $max_size = 5242880) {
        // Check for upload errors
        if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
            return array('valid' => false, 'error' => 'File upload error occurred.');
        }
        
        // Check file size
        if ($file['size'] > $max_size) {
            return array('valid' => false, 'error' => 'File size exceeds maximum allowed size.');
        }
        
        // Check file type if specified
        if (!empty($allowed_types)) {
            $file_type = $file['type'];
            if (!in_array($file_type, $allowed_types)) {
                return array('valid' => false, 'error' => 'File type not allowed.');
            }
        }
        
        return array('valid' => true, 'error' => '');
    }
}

