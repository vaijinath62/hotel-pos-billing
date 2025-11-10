<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Base Controller with Security Features
 * 
 * All controllers should extend this class for security features
 */
class MY_Controller extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        
        // Load security helper
        $this->load->helper('security');
        
        // Enable error logging
        log_message('info', 'Controller: ' . get_class($this) . ' | Method: ' . $this->router->method);
    }
    
    /**
     * Manually verify CSRF token for JSON requests
     * Call this method in controller methods that accept JSON and are excluded from automatic CSRF
     * 
     * @return bool True if CSRF token is valid, false otherwise
     */
    protected function verify_json_csrf() {
        // Read JSON input (php://input can only be read once, so store it)
        if (!isset($GLOBALS['_RAW_INPUT'])) {
            $GLOBALS['_RAW_INPUT'] = @file_get_contents('php://input');
        }
        
        $raw_input = $GLOBALS['_RAW_INPUT'];
        
        if (empty($raw_input)) {
            return false;
        }
        
        // Parse JSON
        $json_data = @json_decode($raw_input, true);
        
        if (json_last_error() !== JSON_ERROR_NONE || !is_array($json_data)) {
            return false;
        }
        
        // Get CSRF token from JSON - use the token name from config
        $csrf_token_name = $this->config->item('csrf_token_name');
        $csrf_cookie_name = $this->config->item('csrf_cookie_name');
        $cookie_prefix = $this->config->item('cookie_prefix');
        
        // Construct the full cookie name (with prefix if any)
        $full_cookie_name = ($cookie_prefix ? $cookie_prefix : '') . $csrf_cookie_name;
        
        // Get CSRF token from JSON
        $csrf_token = isset($json_data[$csrf_token_name]) ? $json_data[$csrf_token_name] : '';
        
        // Get CSRF cookie value
        $csrf_cookie = isset($_COOKIE[$full_cookie_name]) ? $_COOKIE[$full_cookie_name] : '';
        
        // Also check the hash from Security class (which might be different after regeneration)
        $security_hash = $this->security->get_csrf_hash();
        
        // Verify CSRF token - check against both cookie and current security hash
        // This handles token regeneration scenarios
        if (empty($csrf_token)) {
            return false;
        }
        
        // Check if token matches cookie OR current security hash (for regeneration scenarios)
        $valid = false;
        if (!empty($csrf_cookie)) {
            $valid = hash_equals($csrf_token, $csrf_cookie);
        }
        if (!$valid && !empty($security_hash)) {
            $valid = hash_equals($csrf_token, $security_hash);
        }
        
        return $valid;
    }
    
    /**
     * Validate and sanitize POST input
     * 
     * @param string $field Field name
     * @param string $type Validation type
     * @param int $max_length Maximum length
     * @param mixed $default Default value
     * @return mixed Sanitized value
     */
    protected function validate_post($field, $type = 'string', $max_length = null, $default = null) {
        $input = $this->input->post($field);
        return $this->validate_input($input, $type, $max_length, $default);
    }
    
    /**
     * Validate and sanitize GET input
     * 
     * @param string $field Field name
     * @param string $type Validation type
     * @param int $max_length Maximum length
     * @param mixed $default Default value
     * @return mixed Sanitized value
     */
    protected function validate_get($field, $type = 'string', $max_length = null, $default = null) {
        $input = $this->input->get($field);
        return $this->validate_input($input, $type, $max_length, $default);
    }
    
    /**
     * Validate and sanitize input
     * 
     * @param mixed $input Input to validate
     * @param string $type Type of validation
     * @param int $max_length Maximum length
     * @param mixed $default Default value
     * @return mixed Sanitized input
     */
    protected function validate_input($input, $type = 'string', $max_length = null, $default = null) {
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
                // Remove any non-digit characters
                $value = preg_replace('/[^0-9]/', '', $input);
                // Validate: must be exactly 10 digits and start with 6-9 (Indian mobile number pattern)
                if (preg_match('/^[6-9][0-9]{9}$/', $value)) {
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
                $value = trim($input);
                $value = str_replace("\0", '', $value);
                $value = $this->security->xss_clean($value);
                if ($max_length && strlen($value) > $max_length) {
                    $value = substr($value, 0, $max_length);
                }
                return $value;
        }
    }
    
    /**
     * Send JSON error response
     * 
     * @param string $message Error message
     * @param int $code HTTP status code
     */
    protected function json_error($message, $code = 400) {
        $this->output
            ->set_status_header($code)
            ->set_content_type('application/json')
            ->set_output(json_encode(['success' => false, 'message' => $message]));
    }
    
    /**
     * Send JSON success response
     * 
     * @param mixed $data Response data
     * @param string $message Success message
     */
    protected function json_success($data = null, $message = 'Success') {
        $response = ['success' => true, 'message' => $message];
        if ($data !== null) {
            $response['data'] = $data;
        }
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }
    
    /**
     * Log security event
     * 
     * @param string $event Event description
     * @param array $data Additional data
     */
    protected function log_security_event($event, $data = []) {
        $log_data = [
            'event' => $event,
            'ip' => $this->input->ip_address(),
            'user_agent' => $this->input->user_agent(),
            'timestamp' => date('Y-m-d H:i:s'),
            'data' => $data
        ];
        
        log_message('error', 'SECURITY: ' . json_encode($log_data));
    }
}

