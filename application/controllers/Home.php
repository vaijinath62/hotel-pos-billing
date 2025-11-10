<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('CommonModel');

        $logged_in = $this->session->userdata('logged_in');
        $this->department_id = isset($logged_in['department_id']) ? $logged_in['department_id'] : null;
        $this->user_id = isset($logged_in['user_id']) ? $logged_in['user_id'] : null;
        
        // Skip authentication check for public menu card
        // Check URI segments to determine if this is the public menu card
        $uri_segment_2 = $this->uri->segment(2);
        $current_uri = $this->uri->uri_string();
        $current_method = $this->router->method;
        
        // Allow access to public_menucard method and 'menu' route without login
        $is_public_menu = ($uri_segment_2 === 'public_menucard' || $current_uri === 'menu' || $current_method === 'public_menucard');
        
        if ($is_public_menu) {
            // Allow public access - skip authentication check for public menu
            return;
        }
        
        // For all other methods, require authentication
        if (!$this->session->userdata('logged_in')) {
            redirect('login'); // Replace 'login' with your actual login route
        }
    }

    public function index()
    {   
        if ($this->department_id >= 1 && $this->department_id <= 5) {

            $data['users'] = $this->CommonModel->get_all_users();
            $data['menus'] = $this->CommonModel->menu_list();
            $data['today_sale'] = $this->CommonModel->get_todays_sales();
            $data['today_expense'] = $this->CommonModel->get_todays_expense();
            $this->load->view('dashboard', $data);
        } else {
            $this->load->view('login');
        }
    }


    public function bill_dashboard()
    {        
        $data['tables'] = $this->CommonModel->table_list();
        $data['menus'] = $this->CommonModel->menu_list();
        $data['top_selling_items'] = $this->CommonModel->get_top_selling_items(10);
        // Load different views for mobile vs desktop
        $this->load->library('user_agent');
        if ($this->agent->is_mobile()) {
            $this->load->view('bill_dashboard_mobile', $data);
        } else {
            $this->load->view('bill_dashboard', $data);
        }
        
    }

    // Force-load the mobile bill dashboard regardless of user agent
    public function bill_dashboard_mobile()
    {
        $data['tables'] = $this->CommonModel->table_list();
        $data['menus'] = $this->CommonModel->menu_list();
        $this->load->view('bill_dashboard_mobile', $data);
    }

    // Function to save item to bill_temp table
    public function save_temp_bill() {
        // Manually verify CSRF token for JSON request
        if (!$this->verify_json_csrf()) {
            $this->json_error('CSRF token validation failed', 403);
            return;
        }
        
        // Get JSON input
        $raw_input = isset($GLOBALS['_RAW_INPUT']) ? $GLOBALS['_RAW_INPUT'] : file_get_contents('php://input');
        $data = json_decode($raw_input, true);

        // Validate JSON input
        if (json_last_error() !== JSON_ERROR_NONE) {
            $this->json_error('Invalid JSON data');
            return;
        }

        // Remove CSRF token from data if present
        if (isset($data['csrf_test_name'])) {
            unset($data['csrf_test_name']);
        }

        // Validate and sanitize input
        $tableId = isset($data['tableId']) ? $this->validate_input($data['tableId'], 'int') : null;
        $itemId = isset($data['itemId']) ? $this->validate_input($data['itemId'], 'int') : null;
        $quantity = isset($data['quantity']) ? $this->validate_input($data['quantity'], 'int') : null;
        $note = isset($data['note']) ? $this->validate_input($data['note'], 'string', 500, '') : '';

        // Validate table and item
        if (empty($tableId) || $tableId <= 0 || empty($itemId) || $itemId <= 0 || empty($quantity) || $quantity <= 0) {
            $this->json_error('Invalid table, item, or quantity');
            return;
        }

        // Identify the user adding the item
        $logged_in = $this->session->userdata('logged_in');
        $userId = isset($logged_in['user_id']) ? (string)$logged_in['user_id'] : '';

        // Save the item in the bill_temp table
        $result = $this->CommonModel->save_temp_bill($tableId, $itemId, $quantity, $userId, $note);
        if ($result) {
            $this->json_success(null, 'Item added successfully');
        } else {
            $this->json_error('Failed to add item');
        }
    }


    // Function to fetch items from bill_temp table
    public function fetch_temp_bill($tableId) {
        $items = $this->CommonModel->get_temp_bill_items($tableId);
        echo json_encode(['items' => $items]);
    }

    public function bill_print()
    {        
        $billNo = $this->uri->segment(3);
        $data['bill_details'] = $this->CommonModel->getBillDetailsByNumber($billNo);

        $this->load->view('bill_print', $data);
        
    }

    // Direct print - bypasses browser dialog (requires printer configuration)
    public function bill_print_direct()
    {
        $billNo = $this->uri->segment(3);
        $bill_details = $this->CommonModel->getBillDetailsByNumber($billNo);
        
        if (empty($bill_details)) {
            echo json_encode(['success' => false, 'message' => 'Bill not found']);
            return;
        }

        // Generate ESC/POS commands for thermal printer
        $escpos = $this->generate_escpos($bill_details, $billNo);
        
        // Try to print directly (Windows)
        $printer_name = $this->input->get('printer') ?: 'default';
        $result = $this->print_direct($escpos, $printer_name);
        
        if ($result) {
            echo json_encode(['success' => true, 'message' => 'Print job sent']);
        } else {
            // Fallback to browser print
            $data['bill_details'] = $bill_details;
            $this->load->view('bill_print', $data);
        }
    }

    // Generate ESC/POS commands for thermal printer
    private function generate_escpos($bill_details, $billNo)
    {
        $output = "\x1B\x40"; // Initialize printer
        $output .= "\x1B\x61\x01"; // Center align
        
        // Title
        $output .= "\x1B\x21\x38"; // Double height, double width
        $output .= "Hotel Name\n";
        $output .= "\x1B\x21\x00"; // Normal text
        $output .= "Address\n";
        $output .= "6 M.G. Road, Pune - 411 001\n";
        $output .= "\x1B\x61\x00"; // Left align
        $output .= "GSTIN: 27360011875\n";
        $output .= "Date: " . date('d/m/y') . " Time: " . date('H:i:s') . "\n";
        $output .= "\x1B\x61\x01"; // Center align
        $output .= "Bill No: " . $billNo . "\n";
        $output .= "\x1B\x61\x00"; // Left align
        $output .= "--------------------------------\n";
        
        // Items
        $sub_total = 0;
        foreach ($bill_details as $bill) {
            $total = $bill['quantity'] * $bill['menu_rate'];
            $sub_total += $total;
            $output .= $bill['menu_name'] . "\n";
            $output .= sprintf("%-20s %3s %8s %8s\n", 
                '', 
                $bill['quantity'], 
                number_format($bill['menu_rate'], 0), 
                number_format($total, 0)
            );
        }
        
        $output .= "--------------------------------\n";
        $output .= "\x1B\x61\x02"; // Right align
        $output .= "Sub-Total: " . number_format($sub_total, 0) . "\n";
        $sgst = ($sub_total * 2.5) / 100;
        $cgst = ($sub_total * 2.5) / 100;
        $output .= "SGST(2.5%): " . number_format($sgst, 2) . "\n";
        $output .= "CGST(2.5%): " . number_format($cgst, 2) . "\n";
        $total_amt = $sub_total + $sgst + $cgst;
        $output .= "\x1B\x21\x08"; // Bold
        $output .= "Total: " . number_format($total_amt, 0) . "\n";
        $output .= "\x1B\x21\x00"; // Normal
        $output .= "\x1B\x61\x01"; // Center align
        $output .= "Thank You Visit Again!\n";
        $output .= "\n\n\n";
        $output .= "\x1D\x56\x00"; // Cut paper
        
        return $output;
    }

    // Print directly to Windows printer
    private function print_direct($data, $printer_name = 'default')
    {
        if (strtoupper(substr(PHP_OS, 0, 3)) !== 'WIN') {
            return false; // Only works on Windows
        }

        // Create temporary file
        $temp_file = sys_get_temp_dir() . '/bill_' . time() . '.txt';
        file_put_contents($temp_file, $data);
        
        // Try to print using Windows command
        if ($printer_name === 'default') {
            $command = 'print /D:"' . $printer_name . '" "' . $temp_file . '"';
        } else {
            // Get default printer
            $command = 'powershell -Command "Get-Content \'' . $temp_file . '\' | Out-Printer"';
        }
        
        exec($command, $output, $return_var);
        
        // Clean up
        @unlink($temp_file);
        
        return $return_var === 0;
    }

    // Function to remove item from bill_temp table
    public function remove_temp_item() {
        // Manually verify CSRF token for JSON request
        if (!$this->verify_json_csrf()) {
            $this->json_error('CSRF token validation failed', 403);
            return;
        }
        
        // Get JSON input
        $raw_input = isset($GLOBALS['_RAW_INPUT']) ? $GLOBALS['_RAW_INPUT'] : file_get_contents('php://input');
        $data = json_decode($raw_input, true);

        // Validate JSON
        if (json_last_error() !== JSON_ERROR_NONE) {
            $this->json_error('Invalid JSON data');
            return;
        }

        // Remove CSRF token from data if present
        if (isset($data['csrf_test_name'])) {
            unset($data['csrf_test_name']);
        }

        // Validate and sanitize input
        $itemId = isset($data['itemId']) ? $this->validate_input($data['itemId'], 'int') : null;
        $tableId = isset($data['tableId']) ? $this->validate_input($data['tableId'], 'int') : null;

        if (empty($itemId) || $itemId <= 0 || empty($tableId) || $tableId <= 0) {
            $this->json_error('Invalid item or table ID');
            return;
        }

        // Remove the item from the bill_temp table
        $result = $this->CommonModel->remove_temp_item($itemId, $tableId);
        if ($result) {
            $this->json_success(null, 'Item removed successfully');
        } else {
            $this->json_error('Failed to remove item');
        }
    }

    // Method to update quantity
    public function update_quantity() {
        // Manually verify CSRF token for JSON request
        if (!$this->verify_json_csrf()) {
            $this->json_error('CSRF token validation failed', 403);
            return;
        }
        
        // Get JSON input
        $raw_input = isset($GLOBALS['_RAW_INPUT']) ? $GLOBALS['_RAW_INPUT'] : file_get_contents('php://input');
        $input = json_decode($raw_input, true);
        
        // Validate JSON
        if (json_last_error() !== JSON_ERROR_NONE) {
            $this->json_error('Invalid JSON data');
            return;
        }

        // Remove CSRF token from data if present
        if (isset($input['csrf_test_name'])) {
            unset($input['csrf_test_name']);
        }
        
        // Validate and sanitize input
        $itemId = isset($input['id']) ? $this->validate_input($input['id'], 'int') : null;
        $quantity = isset($input['quantity']) ? $this->validate_input($input['quantity'], 'int') : null;

        if (empty($itemId) || $itemId <= 0 || empty($quantity) || $quantity <= 0) {
            $this->json_error('Invalid item ID or quantity');
            return;
        }

        // Update the quantity in the database
        $result = $this->CommonModel->updateQuantity($itemId, $quantity);

        if ($result) {
            $this->json_success(null, 'Quantity updated successfully');
        } else {
            $this->json_error('Failed to update quantity');
        }
    }

    public function save_bill()
    {
        // Retrieve form data
        $billNo = 'BILL-' . time();

        $table_id = $this->input->post('table_id');
        $menu_ids = $this->input->post('menu_id');
        $menu_names = $this->input->post('menu_name');
        $menu_rates = $this->input->post('menu_rate');
        $quantities = $this->input->post('quantity');

        // Identify the user
        $logged_in = $this->session->userdata('logged_in');
        $userId = isset($logged_in['user_id']) ? (string)$logged_in['user_id'] : '';

        // Check if data exists
        if (!empty($menu_ids) && is_array($menu_ids)) {
            // Loop through the menu items
            for ($i = 0; $i < count($menu_ids); $i++) {
                $data = [
                    'bill_no' => $billNo,
                    'table_id' => $table_id,
                    'menu_id' => $menu_ids[$i],
                    'menu_name' => $menu_names[$i],
                    'menu_rate' => $menu_rates[$i],
                    'quantity' => $quantities[$i],
                    'total' => $menu_rates[$i] * $quantities[$i],
                    'created_at' => date('Y-m-d H:i:s'),
                    'added_by' => $userId
                ];
                $this->db->insert('bill', $data);
                $billItemId = $this->db->insert_id();
                // Per-item activity log with menu name, rate, qty
                $this->CommonModel->log_activity($userId, 'create', 'bill_item', $billNo, $billItemId, [
                    'menu_id' => (int)$menu_ids[$i],
                    'menu_name' => $menu_names[$i],
                    'menu_rate' => (float)$menu_rates[$i],
                    'quantity' => (int)$quantities[$i]
                ]);
            }
            $this->db->where('table_id', $table_id);
            $this->db->delete('bill_temp');
            // Log activity
            $this->CommonModel->log_activity($userId, 'create', 'bill', $billNo, null, 'Created bill');
            // $this->session->set_flashdata('success', 'Bill saved successfully!');
            redirect(base_url('index.php/home/bill_dashboard')); 
        } else {
            // $this->session->set_flashdata('error', 'No items to save!');
            // redirect('home/index');
        }
    }

    // AJAX: Save bill and return bill_no for print preview
    public function save_bill_ajax()
    {
        try {
            $billNo = 'BILL-' . time();
            $table_id = $this->input->post('table_id');
            $menu_ids = $this->input->post('menu_id');
            $menu_names = $this->input->post('menu_name');
            $menu_rates = $this->input->post('menu_rate');
            $quantities = $this->input->post('quantity');

            // Validate table_id
            if (empty($table_id) || $table_id == '0') {
                echo json_encode(['success' => false, 'message' => 'Table ID is required']);
                return;
            }

            // Validate arrays
            if (empty($menu_ids) || !is_array($menu_ids)) {
                echo json_encode(['success' => false, 'message' => 'No items to save']);
                return;
            }

            // Validate array lengths match
            if (count($menu_ids) != count($menu_names) || 
                count($menu_ids) != count($menu_rates) || 
                count($menu_ids) != count($quantities)) {
                echo json_encode(['success' => false, 'message' => 'Invalid item data: array lengths do not match']);
                return;
            }

            // Identify the user
            $logged_in = $this->session->userdata('logged_in');
            $userId = isset($logged_in['user_id']) ? (string)$logged_in['user_id'] : '';

            if (empty($userId)) {
                echo json_encode(['success' => false, 'message' => 'User not logged in']);
                return;
            }

            // Start database transaction
            $this->db->trans_start();

            // Insert each bill item
            for ($i = 0; $i < count($menu_ids); $i++) {
                // Validate each item
                if (empty($menu_ids[$i]) || empty($menu_names[$i]) || 
                    empty($menu_rates[$i]) || empty($quantities[$i])) {
                    $this->db->trans_rollback();
                    echo json_encode(['success' => false, 'message' => 'Invalid item data at index ' . $i]);
                    return;
                }

                $data = [
                    'bill_no' => $billNo,
                    'table_id' => $table_id,
                    'menu_id' => $menu_ids[$i],
                    'menu_name' => $menu_names[$i],
                    'menu_rate' => floatval($menu_rates[$i]),
                    'quantity' => intval($quantities[$i]),
                    'total' => floatval($menu_rates[$i]) * intval($quantities[$i]),
                    'created_at' => date('Y-m-d H:i:s'),
                    'added_by' => $userId
                ];

                if (!$this->db->insert('bill', $data)) {
                    $this->db->trans_rollback();
                    echo json_encode(['success' => false, 'message' => 'Database error: Failed to insert bill item']);
                    return;
                }

                $billItemId = $this->db->insert_id();
                
                // Per-item activity log with menu name, rate, qty (AJAX)
                if (method_exists($this->CommonModel, 'log_activity')) {
                    $this->CommonModel->log_activity($userId, 'create', 'bill_item', $billNo, $billItemId, [
                        'menu_id' => (int)$menu_ids[$i],
                        'menu_name' => $menu_names[$i],
                        'menu_rate' => (float)$menu_rates[$i],
                        'quantity' => (int)$quantities[$i]
                    ]);
                }
            }

            // Clear the temp bill for this table
            $this->db->where('table_id', $table_id);
            $this->db->delete('bill_temp');

            // Log activity
            if (method_exists($this->CommonModel, 'log_activity')) {
                $this->CommonModel->log_activity($userId, 'create', 'bill', $billNo, null, 'Created bill (AJAX)');
            }

            // Complete transaction
            $this->db->trans_complete();

            if ($this->db->trans_status() === FALSE) {
                echo json_encode(['success' => false, 'message' => 'Transaction failed']);
                return;
            }

            echo json_encode(['success' => true, 'bill_no' => $billNo]);
            return;

        } catch (Exception $e) {
            // Log the error
            log_message('error', 'save_bill_ajax error: ' . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'Error saving bill: ' . $e->getMessage()]);
            return;
        }
    }

    public function staff_list()
    {   
        $data['users'] = $this->CommonModel->get_all_users();
        $data['departments'] = $this->CommonModel->get_all_departments();    
        $this->load->view('staff_list', $data);
    }

    public function save_staff() {
        // Validate and sanitize input
        $user_id = $this->validate_post('user_id', 'int', null, null);
        $name = $this->validate_post('name', 'string', 100);
        $mobile = $this->validate_post('mobile', 'mobile');
        $password = $this->input->post('password'); // Password will be hashed if provided
        $department_id = $this->validate_post('department_id', 'int');
        
        // Validate required fields (for new entries, password is required; for updates, it's optional)
        if (empty($name) || empty($mobile) || empty($department_id)) {
            $this->json_error('Name, mobile, and department are required.');
            return;
        }
        
        // Password is required only for new entries
        if (empty($user_id) && empty($password)) {
            $this->json_error('Password is required for new staff.');
            return;
        }
        
        // Validate mobile number format (10 digits starting with 6-9)
        if (empty($mobile) || !preg_match('/^[6-9][0-9]{9}$/', $mobile)) {
            $this->json_error('Please enter a valid 10-digit mobile number starting with 6-9.');
            return;
        }
    
        // Check for duplicate mobile number (only for new entries or if mobile changed)
        if (empty($user_id)) {
            // New entry - check if mobile exists
            $this->db->where('mobile', $mobile);
            $query = $this->db->get('users');
    
            if ($query->num_rows() > 0) {
                $this->json_error('Mobile number already exists.');
                return;
            }
        } else {
            // Update - check if mobile exists for another user
            $this->db->where('mobile', $mobile);
            $this->db->where('user_id !=', $user_id);
            $query = $this->db->get('users');
    
            if ($query->num_rows() > 0) {
                $this->json_error('Mobile number already exists for another user.');
                return;
            }
        }
        
        // Prepare data for database
        $data = array(
            'name' => $this->security->xss_clean($name),
            'mobile' => $mobile,
            'department_id' => $department_id
        );
        
        // Only hash and update password if it's provided (and not empty)
        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }
        
        if (empty($user_id)) {
            // Insert new staff
            if ($this->db->insert('users', $data)) {
                $this->json_success(null, 'Staff added successfully!');
            } else {
                $this->json_error('Failed to add staff.');
            }
        } else {
            // Update existing staff
            $this->db->where('user_id', $user_id);
    
            if ($this->db->update('users', $data)) {
                $this->json_success(null, 'Staff updated successfully!');
            } else {
                $this->json_error('Failed to update staff.');
            }
        }
    }
    
    
    
    

    public function delete_staff() {
        // Validate and sanitize input
        $user_id = $this->validate_post('user_id', 'int');
        
        if (empty($user_id)) {
            $this->json_error('Invalid staff ID provided.');
            return;
        }
        
        // Check if user exists
        $this->db->where('user_id', $user_id);
        $query = $this->db->get('users');
        
        if ($query->num_rows() === 0) {
            $this->json_error('Staff member not found.');
            return;
        }
        
        // Attempt to delete the user
        $this->db->where('user_id', $user_id);
        if ($this->db->delete('users')) {
            $this->json_success(null, 'Staff deleted successfully!');
        } else {
            $this->json_error('Failed to delete the staff. Please try again.');
        }
    }
    
    public function expense_list()
    {   
        $data['users'] = $this->CommonModel->get_all_users();
        $data['expenses'] = $this->CommonModel->get_all_expenses();
        $this->load->view('expense_manager', $data);
    }

    public function save_expense() 
    {    
        $this->load->library('upload');
        
        $logged_in = $this->session->userdata('logged_in');
        $user_id = isset($logged_in['user_id']) ? $logged_in['user_id'] : null;

        $expense_id = $this->input->post('expense_id');
        
        $data = [
            'expense_type' => $this->input->post('expense_type'),
            'staff_id' => $this->input->post('staff_id') ?: null,
            'rent_amount' => $this->input->post('rent_amount') ?: null,
            'gas_details' => $this->input->post('gas_details') ?: null,
            'other_details' => $this->input->post('other_details') ?: null,
            'payment_amount' => $this->input->post('payment_amount') ?: null,
            'payment_mode' => $this->input->post('payment_mode') ?: null,
        ];
        
        // Only set added_by for new expenses
        if (empty($expense_id)) {
            $data['added_by'] = $user_id;
        }
        
        // Define upload directory
        $upload_path = './uploads/';

        // Create directory if it doesn't exist
        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0755, true); // Create with proper permissions
        }

        // Handle Light Bill Upload
        if (!empty($_FILES['light_bill']['name'])) {
            $config['upload_path'] = $upload_path;
            $config['allowed_types'] = 'jpg|png|pdf|jpeg';
            $config['max_size']      = 20048;
            $config['file_name'] = time() . '_' . $_FILES['light_bill']['name'];

            $this->upload->initialize($config);

            if ($this->upload->do_upload('light_bill')) {
                $data['light_bill'] = $this->upload->data('file_name');
            }
        }

        // Handle Payment Screenshot Upload
        if (!empty($_FILES['payment_screenshot']['name'])) {
            $config['upload_path'] = $upload_path;
            $config['allowed_types'] = 'jpg|png|pdf|jpeg';
            $config['max_size']      = 20048;
            $config['file_name'] = time() . '_' . $_FILES['payment_screenshot']['name'];

            $this->upload->initialize($config);

            if ($this->upload->do_upload('payment_screenshot')) {
                $data['payment_screenshot'] = $this->upload->data('file_name');
            }
        }

        // Save or update to database
        if (!empty($expense_id)) {
            // Update existing expense
            if ($this->CommonModel->update_expense($expense_id, $data)) {
                $this->session->set_flashdata('success', 'Expense updated successfully!');
            } else {
                $this->session->set_flashdata('error', 'Failed to update expense. Please try again.');
            }
        } else {
            // Insert new expense
            if ($this->CommonModel->save_expense($data)) {
                $this->session->set_flashdata('success', 'Expense saved successfully!');
            } else {
                $this->session->set_flashdata('error', 'Failed to save expense. Please try again.');
            }
        }
        
        redirect('home/expense_list');
    }

    public function get_expense($expense_id) {
        // Validate expense_id
        if (empty($expense_id) || !is_numeric($expense_id)) {
            $this->output
                ->set_content_type('application/json')
                ->set_status_header(400)
                ->set_output(json_encode(['status' => 'error', 'message' => 'Invalid expense ID.']));
            return;
        }
        
        // Sanitize input
        $expense_id = (int)$expense_id;
        
        $expense = $this->CommonModel->get_expense_by_id($expense_id);
        
        if ($expense && !empty($expense)) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(['status' => 'success', 'data' => $expense]));
        } else {
            $this->output
                ->set_content_type('application/json')
                ->set_status_header(404)
                ->set_output(json_encode(['status' => 'error', 'message' => 'Expense not found.']));
        }
    }

    public function delete_expense($expense_id) {
        if ($this->CommonModel->delete_expense($expense_id)) {
            $response = ['status' => 'success', 'message' => 'Expense deleted successfully!'];
        } else {
            $response = ['status' => 'error', 'message' => 'Failed to delete the expense. Please try again.'];
        }

        // Send JSON response
        echo json_encode($response);
        exit;
    }

    public function menu_list()
    {   
        $data['menus'] = $this->CommonModel->menu_list();
        $data['departments'] = $this->CommonModel->get_all_departments();    
        $this->load->view('menu_list', $data);
    }
    
    public function check_menu_name()
    {
        $menu_name = $this->input->post('menu_name');
        $menus = $this->CommonModel->get_matching_menus($menu_name);

        echo json_encode(['menus' => $menus]);
    }

    public function save_menu() {
        // Validate and sanitize input
        $menu_name = $this->validate_post('menu_name', 'string', 100);
        $rate = $this->validate_post('rate', 'float');
        $category = $this->input->post('category');
        $kitchen_alert = $this->input->post('kitchen_alert');
        
        // Validate required fields
        if (empty($menu_name) || strlen(trim($menu_name)) < 2) {
            $this->session->set_flashdata('error', 'Menu name must be at least 2 characters long.');
            redirect('home/menu_list');
            return;
        }
        
        if (empty($rate) || $rate < 0.01 || $rate > 99999.99) {
            $this->session->set_flashdata('error', 'Rate must be between ₹0.01 and ₹99,999.99.');
            redirect('home/menu_list');
            return;
        }
        
        // Validate category
        if (empty($category) || !in_array($category, ['Food', 'Drink'])) {
            $this->session->set_flashdata('error', 'Please select a valid category (Food or Drink).');
            redirect('home/menu_list');
            return;
        }
        
        // Validate kitchen alert
        if (empty($kitchen_alert) || !in_array($kitchen_alert, ['Yes', 'No'])) {
            $this->session->set_flashdata('error', 'Please select Yes or No for Kitchen Alert.');
            redirect('home/menu_list');
            return;
        }
        
        // Sanitize menu name
        $menu_name = $this->security->xss_clean(trim($menu_name));
        
        $data = [
            'name' => $menu_name,
            'rate' => $rate,
            'category' => $category,
            'kitchen_alert' => $kitchen_alert,
            'added_by' => $this->user_id
        ];
    
        if ($this->CommonModel->save_menu($data)) {
            $this->session->set_flashdata('success', 'Menu item added successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to add menu item.');
        }
    
        redirect('home/menu_list');
    }

    public function edit_menu() {
        // Validate and sanitize input
        $menu_id = $this->validate_post('menu_id', 'int');
        $menu_name = $this->validate_post('menu_name', 'string', 100);
        $rate = $this->validate_post('rate', 'float');
        $category = $this->input->post('category');
        $kitchen_alert = $this->input->post('kitchen_alert');
        
        // Validate menu ID
        if (empty($menu_id)) {
            $this->session->set_flashdata('error', 'Invalid menu ID.');
            redirect('home/menu_list');
            return;
        }
        
        // Validate required fields
        if (empty($menu_name) || strlen(trim($menu_name)) < 2) {
            $this->session->set_flashdata('error', 'Menu name must be at least 2 characters long.');
            redirect('home/menu_list');
            return;
        }
        
        if (empty($rate) || $rate < 0.01 || $rate > 99999.99) {
            $this->session->set_flashdata('error', 'Rate must be between ₹0.01 and ₹99,999.99.');
            redirect('home/menu_list');
            return;
        }
        
        // Validate category
        if (empty($category) || !in_array($category, ['Food', 'Drink'])) {
            $this->session->set_flashdata('error', 'Please select a valid category (Food or Drink).');
            redirect('home/menu_list');
            return;
        }
        
        // Validate kitchen alert
        if (empty($kitchen_alert) || !in_array($kitchen_alert, ['Yes', 'No'])) {
            $this->session->set_flashdata('error', 'Please select Yes or No for Kitchen Alert.');
            redirect('home/menu_list');
            return;
        }
        
        // Sanitize menu name
        $menu_name = $this->security->xss_clean(trim($menu_name));
        
        $data = [
            'name' => $menu_name,
            'rate' => $rate,
            'category' => $category,
            'kitchen_alert' => $kitchen_alert,
            'updated_by' => $this->user_id
        ];
    
        if ($this->CommonModel->update_menu($menu_id, $data)) {
            $this->session->set_flashdata('success', 'Menu item updated successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to update menu item.');
        }
    
        redirect('home/menu_list');
    }
    
    public function delete_menu($menu_id) {
    
        if ($this->CommonModel->delete_menu($menu_id)) {
            $this->session->set_flashdata('success', 'Menu item deleted successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete menu item.');
        }
    
        redirect('home/menu_list');
    }
    
    public function menucard()
    {   
        $data['menus'] = $this->CommonModel->menu_list();
        // Use clean route that doesn't expose controller/method
        // site_url() automatically includes index.php if configured
        $data['public_url'] = site_url('menu');
        $data['menu_card_images'] = $this->CommonModel->get_menu_card_images();
        $this->load->view('menucard', $data);
    }
    
    public function public_menucard()
    {   
        // Public method - no authentication required
        // Only load menu card images, not menu items
        $data['menu_card_images'] = $this->CommonModel->get_menu_card_images();
        $this->load->view('public_menucard', $data);
    }

    public function upload_menu_card_image()
    {
        // Check if file was uploaded
        if (!isset($_FILES['menu_card_image']) || empty($_FILES['menu_card_image']['name'])) {
            $this->session->set_flashdata('error', 'Please select a file to upload.');
            redirect('home/menucard');
            return;
        }
        
        // Check upload error code
        if (isset($_FILES['menu_card_image']['error']) && $_FILES['menu_card_image']['error'] != UPLOAD_ERR_OK) {
            $error_message = 'No file uploaded or upload error occurred.';
            
            // Check for specific upload errors
            if (isset($_FILES['menu_card_image']['error'])) {
                switch ($_FILES['menu_card_image']['error']) {
                    case UPLOAD_ERR_INI_SIZE:
                    case UPLOAD_ERR_FORM_SIZE:
                        $error_message = 'File size exceeds maximum allowed size.';
                        break;
                    case UPLOAD_ERR_PARTIAL:
                        $error_message = 'File was only partially uploaded.';
                        break;
                    case UPLOAD_ERR_NO_FILE:
                        $error_message = 'No file was selected for upload.';
                        break;
                    case UPLOAD_ERR_NO_TMP_DIR:
                        $error_message = 'Missing temporary folder.';
                        break;
                    case UPLOAD_ERR_CANT_WRITE:
                        $error_message = 'Failed to write file to disk.';
                        break;
                    case UPLOAD_ERR_EXTENSION:
                        $error_message = 'File upload stopped by extension.';
                        break;
                }
            }
            
            $this->session->set_flashdata('error', $error_message);
            redirect('home/menucard');
            return;
        }
        
        $this->load->library('upload');
        
        // Define upload directory
        $upload_path = './uploads/menu_cards/';
        
        // Create directory if it doesn't exist
        if (!is_dir($upload_path)) {
            if (!mkdir($upload_path, 0755, true)) {
                $this->session->set_flashdata('error', 'Failed to create upload directory. Please check permissions.');
                redirect('home/menucard');
                return;
            }
        }
        
        // Check if directory is writable
        if (!is_writable($upload_path)) {
            $this->session->set_flashdata('error', 'Upload directory is not writable. Please check permissions.');
            redirect('home/menucard');
            return;
        }
        
        // Validate file type
        $allowed_extensions = array('jpg', 'jpeg', 'png', 'gif', 'webp');
        $original_name = $_FILES['menu_card_image']['name'];
        $file_extension = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));
        
        if (!in_array($file_extension, $allowed_extensions)) {
            $this->session->set_flashdata('error', 'Invalid file type. Allowed types: JPG, JPEG, PNG, GIF, WEBP');
            redirect('home/menucard');
            return;
        }
        
        // Check file size (10MB limit)
        $max_size = 10 * 1024 * 1024; // 10MB in bytes
        if ($_FILES['menu_card_image']['size'] > $max_size) {
            $this->session->set_flashdata('error', 'File size exceeds 10MB limit.');
            redirect('home/menucard');
            return;
        }
        
        // Sanitize filename
        $sanitized_name = preg_replace('/[^a-zA-Z0-9._-]/', '_', pathinfo($original_name, PATHINFO_FILENAME));
        $new_filename = time() . '_' . uniqid() . '.' . $file_extension;
        
        // Configure upload
        $config['upload_path'] = $upload_path;
        $config['allowed_types'] = 'jpg|jpeg|png|gif|webp';
        $config['max_size'] = 10240; // 10MB in KB
        $config['file_name'] = $new_filename;
        $config['overwrite'] = false;
        $config['remove_spaces'] = true;
        $config['encrypt_name'] = false;
        
        $this->upload->initialize($config);
        
        // Log upload attempt
        log_message('debug', 'Upload attempt - File: ' . $original_name . ', Size: ' . $_FILES['menu_card_image']['size'] . ', Path: ' . $upload_path);
        
        if ($this->upload->do_upload('menu_card_image')) {
            $upload_data = $this->upload->data();
            
            // Get the highest display order
            $max_order = $this->CommonModel->get_max_menu_card_image_order();
            $display_order = ($max_order ? $max_order + 1 : 1);
            
            // Save to database
            $data = [
                'image_name' => $upload_data['file_name'],
                'display_order' => $display_order,
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            if ($this->CommonModel->save_menu_card_image($data)) {
                $this->session->set_flashdata('success', 'Menu card image uploaded successfully!');
            } else {
                // If database save fails, delete the uploaded file
                $file_path = $upload_path . $upload_data['file_name'];
                if (file_exists($file_path)) {
                    unlink($file_path);
                }
                
                // Check if table exists
                $error_msg = 'Image uploaded but failed to save to database. ';
                if (!$this->db->table_exists('menu_card_images')) {
                    $error_msg .= 'Please create the menu_card_images table first. Run the SQL file: application/sql/menu_card_images_table.sql';
                } else {
                    $error_msg .= 'Please check database connection and try again.';
                }
                
                $this->session->set_flashdata('error', $error_msg);
            }
        } else {
            $error = $this->upload->display_errors('', '');
            
            // Log detailed error information
            log_message('error', 'Upload failed - Error: ' . $error);
            log_message('error', 'Upload config - Path: ' . $upload_path . ', Allowed: ' . $config['allowed_types']);
            log_message('error', 'File info - Name: ' . $original_name . ', Size: ' . $_FILES['menu_card_image']['size'] . ', Error code: ' . $_FILES['menu_card_image']['error']);
            
            // Check common issues
            $detailed_error = $error;
            if (strpos($error, 'upload path') !== false || strpos($error, 'no_filepath') !== false) {
                $detailed_error .= ' Please ensure the uploads/menu_cards directory exists and is writable.';
            } elseif (strpos($error, 'invalid_filetype') !== false) {
                $detailed_error .= ' File type must be: JPG, JPEG, PNG, GIF, or WEBP.';
            } elseif (strpos($error, 'invalid_filesize') !== false) {
                $detailed_error .= ' File size must be less than 10MB.';
            } elseif (strpos($error, 'unable_to_write_file') !== false) {
                $detailed_error .= ' Permission denied. Please check directory permissions.';
            }
            
            $this->session->set_flashdata('error', 'Upload failed: ' . $detailed_error);
        }
        
        redirect('home/menucard');
    }
    
    public function delete_menu_card_image($image_id)
    {
        // Get image info before deletion
        $image = $this->CommonModel->get_menu_card_image_by_id($image_id);
        
        if ($image) {
            // Delete file
            $file_path = './uploads/menu_cards/' . $image['image_name'];
            if (file_exists($file_path)) {
                unlink($file_path);
            }
            
            // Delete from database
            if ($this->CommonModel->delete_menu_card_image($image_id)) {
                $this->session->set_flashdata('success', 'Menu card image deleted successfully!');
            } else {
                $this->session->set_flashdata('error', 'Failed to delete image from database.');
            }
        } else {
            $this->session->set_flashdata('error', 'Image not found.');
        }
        
        redirect('home/menucard');
    }
    
    public function update_menu_card_image_order()
    {
        $image_id = $this->input->post('image_id');
        $display_order = $this->input->post('display_order');
        
        if ($image_id && $display_order) {
            $data = ['display_order' => (int)$display_order];
            if ($this->CommonModel->update_menu_card_image($image_id, $data)) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to update order']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid parameters']);
        }
    }
    

    public function bill_history()
    {   
        $data['bills'] = $this->CommonModel->bill_list();   
        $this->load->view('bill_history', $data);
    }

    public function getBillDetails()
    {
        // Validate input
        $billNo = $this->input->post('bill_no');
        
        if (empty($billNo)) {
            $this->output
                ->set_content_type('application/json')
                ->set_status_header(400)
                ->set_output(json_encode(['status' => 'error', 'message' => 'Bill number is required.']));
            return;
        }
        
        // Sanitize input
        $billNo = $this->security->xss_clean($billNo);
        
        $billDetails = $this->CommonModel->getBillDetailsByNumber($billNo);

        if ($billDetails && is_array($billDetails) && count($billDetails) > 0) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(['status' => 'success', 'data' => $billDetails]));
        } else {
            $this->output
                ->set_content_type('application/json')
                ->set_status_header(404)
                ->set_output(json_encode(['status' => 'error', 'message' => 'No details found for this bill.']));
        }
    }

    public function updateBillDetails()
    {
        $billNo = $this->input->post('bill_no');
        $itemsJson = $this->input->post('items');
        $deleteJson = $this->input->post('delete_ids');
        $newItemsJson = $this->input->post('new_items');
        $logged_in = $this->session->userdata('logged_in');
        $userId = isset($logged_in['user_id']) ? (string)$logged_in['user_id'] : '';

        if (empty($billNo)) {
            echo json_encode(['success' => false, 'message' => 'Missing bill number']);
            return;
        }

        $items = [];
        $deleteIds = [];
        $newItems = [];
        if (!empty($itemsJson)) {
            $items = json_decode($itemsJson, true) ?: [];
        }
        if (!empty($deleteJson)) {
            $deleteIds = json_decode($deleteJson, true) ?: [];
        }
        if (!empty($newItemsJson)) {
            $newItems = json_decode($newItemsJson, true) ?: [];
        }

        $ok = $this->CommonModel->update_bill_items($billNo, $items, $deleteIds, $newItems, $userId);
        echo json_encode(['success' => (bool)$ok]);
    }

    // Provide menus for add-item dropdown
    public function getMenus()
    {
        $menus = $this->CommonModel->menu_list();
        echo json_encode(['success' => true, 'menus' => $menus]);
    }


    public function kitchen()
    {      
        $this->load->view('kitchen');
    }
    
    public function kitchen_updates() {
        // Set headers for SSE
        header('Content-Type: text/event-stream');
        header('Cache-Control: no-cache');
        header('Connection: keep-alive');
        header('X-Accel-Buffering: no'); // Disable buffering in some servers

        // Release session lock so other requests (navigation, API) aren't blocked
        if (session_status() === PHP_SESSION_ACTIVE) { session_write_close(); }
        ignore_user_abort(true);
        set_time_limit(0);

        // Read last event id (from EventSource) if provided
        $lastEventId = 0;
        if (!empty($_SERVER['HTTP_LAST_EVENT_ID'])) {
            $lastEventId = (int)$_SERVER['HTTP_LAST_EVENT_ID'];
        } else if ($this->input->get('last_id')) {
            $lastEventId = (int)$this->input->get('last_id');
        }

        $ticks = 0;
        $sleepSeconds = 5; // poll cadence
        while ($ticks < 60) { // run for ~5 minutes then let client reconnect
            if (connection_aborted()) { break; }

            // Fetch only new items since lastEventId
            $this->db->select('bill_temp.id, bill_temp.table_id, bill_temp.menu_id, bill_temp.quantity, bill_temp.note, bill_temp.created_at, bill_temp.added_by as added_by, bill_temp.ready_status, bill_temp.ready_at, users.name as user_name, tables.name as table_name, tables.category as table_category, menu.name as menu_name, menu.category')
                     ->from('bill_temp')
                     ->join('tables', 'bill_temp.table_id = tables.table_id', 'left')
                     ->join('menu', 'bill_temp.menu_id = menu.menu_id', 'left')
                     ->join('users', 'users.user_id = bill_temp.added_by', 'left')
                     ->where('bill_temp.table_id >', 0)
                     ->where('bill_temp.id >', $lastEventId)
                     ->order_by('bill_temp.id', 'ASC')
                     ->limit(100);
            $orders = $this->db->get()->result_array();

            // Determine new last id
            $maxId = $lastEventId;
            foreach ($orders as $o) { if ((int)$o['id'] > $maxId) { $maxId = (int)$o['id']; } }

            // Stream data (send heartbeat if no data)
            if (!empty($orders)) {
                echo "id: {$maxId}\n";
                echo "event: orders\n";
                echo "data: " . json_encode($orders) . "\n\n";
                $lastEventId = $maxId;
            } else {
                echo ": ping\n\n"; // comment line as heartbeat
            }

            @ob_flush();
            @flush();

            sleep($sleepSeconds);
            $ticks++;
        }
    }

    // Mark kitchen item ready
    public function kitchen_ready()
    {
        $id = $this->input->post('id');
        if (!$id) {
            echo json_encode(['success' => false, 'message' => 'Missing id']);
            return;
        }
        $ok = $this->CommonModel->mark_kitchen_ready($id);
        echo json_encode(['success' => (bool)$ok]);
    }

    public function getDailyData()
    {
        $response = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));

            // Get sales for the day
            $sales = $this->db->select("SUM(total) AS total_sales")
                ->from("bill")
                ->where("DATE(created_at)", $date)
                ->get()
                ->row()->total_sales ?? 0;

            // Get expenses for the day
            $expenses = $this->db->select("SUM(rent_amount + payment_amount) AS total_expenses")
                ->from("expenses")
                ->where("DATE(created_at)", $date)
                ->get()
                ->row()->total_expenses ?? 0;

            $response[] = [
                'date' => $date,
                'sales' => $sales,
                'expenses' => $expenses
            ];
        }

        // Prepare data for chart
        $result = [
            'dates' => array_column($response, 'date'),
            'sales' => array_column($response, 'sales'),
            'expenses' => array_column($response, 'expenses'),
        ];

        echo json_encode($result); // Return as JSON
    }

    public function getWeeklyData()
    {
        $response = [];
        $currentDate = date('Y-m-d');

        // Calculate the start of the current week (Monday) and end of the current week (Sunday)
        $currentStartOfWeek = date('Y-m-d', strtotime('this week monday'));
        $currentEndOfWeek = date('Y-m-d', strtotime('this week sunday'));

        // Get the last 6 weeks (starting from the current week)
        for ($i = 5; $i >= 0; $i--) {
            // Calculate the start and end of the week
            $startOfWeek = date('Y-m-d', strtotime("-$i weeks", strtotime($currentStartOfWeek)));
            $endOfWeek = date('Y-m-d', strtotime("-$i weeks", strtotime($currentEndOfWeek)));

            
            // Get sales for the week
            $sales = $this->db->select("SUM(total) AS total_sales")
                ->from("bill")
                ->where("DATE(created_at) >=", $startOfWeek)
                ->where("DATE(created_at) <=", $endOfWeek)
                ->get()
                ->row()->total_sales ?? 0;

            // Get expenses for the week
            $expenses = $this->db->select("SUM(rent_amount + payment_amount) AS total_expenses")
                ->from("expenses")
                ->where("DATE(created_at) >=", $startOfWeek)
                ->where("DATE(created_at) <=", $endOfWeek)
                ->get()
                ->row()->total_expenses ?? 0;

            // Store the weekly data in the response array
            $response[] = [
                'date' => "Week " . (6 - $i) . " ($startOfWeek - $endOfWeek)",  // Adjust week number
                'sales' => $sales,
                'expenses' => $expenses
            ];
        }

        // Prepare data for chart
        $result = [
            'dates' => array_column($response, 'date'),
            'sales' => array_column($response, 'sales'),
            'expenses' => array_column($response, 'expenses'),
        ];

        echo json_encode($result); // Return as JSON
    }

    public function getMonthlyData()
    {
        $response = [];
        
        // Get the last 6 months (starting from the current month)
        for ($i = 5; $i >= 0; $i--) {
            // Get the first day of the month
            $firstOfMonth = date('Y-m-01', strtotime("-$i month"));
            // Get the last day of the month
            $lastOfMonth = date('Y-m-t', strtotime("-$i month"));

            // Get sales for the month
            $sales = $this->db->select("SUM(total) AS total_sales")
                ->from("bill")
                ->where("DATE(created_at) >=", $firstOfMonth)
                ->where("DATE(created_at) <=", $lastOfMonth)
                ->get()
                ->row()->total_sales ?? 0;

            // Get expenses for the month
            $expenses = $this->db->select("SUM(rent_amount + payment_amount) AS total_expenses")
                ->from("expenses")
                ->where("DATE(created_at) >=", $firstOfMonth)
                ->where("DATE(created_at) <=", $lastOfMonth)
                ->get()
                ->row()->total_expenses ?? 0;

            // Format the month as "Month Year"
            $response[] = [
                'date' => date('F Y', strtotime($firstOfMonth)),
                'sales' => $sales,
                'expenses' => $expenses
            ];
        }

        // Prepare data for chart
        $result = [
            'dates' => array_column($response, 'date'),
            'sales' => array_column($response, 'sales'),
            'expenses' => array_column($response, 'expenses'),
        ];

        echo json_encode($result); // Return as JSON
    }

    public function getDailyTopProduct()
    {
        $response = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));

            // Get the top product based on quantity sold for the day
            $topProduct = $this->db->select("menu_name, COUNT(menu_id) AS occurrences, SUM(quantity) AS total_quantity")
                ->from("bill")
                ->where("DATE(created_at)", $date)
                ->group_by("menu_id")
                ->order_by("total_quantity", "DESC") // Prioritize total quantity
                ->order_by("occurrences", "DESC") // Fallback to occurrences if quantities are equal
                ->limit(1)
                ->get()
                ->row();

            $response[] = [
                'date' => $date,
                'menu_name' => $topProduct->menu_name ?? 'No sales',
                'total_quantity' => $topProduct->total_quantity ?? 0,
                'occurrences' => $topProduct->occurrences ?? 0
            ];
        }

        // Prepare data for chart
        $result = [
            'dates' => array_column($response, 'date'),
            'top_products' => array_column($response, 'menu_name'),
            'total_quantity' => array_column($response, 'total_quantity'),
            'occurrences' => array_column($response, 'occurrences'),
        ];

        echo json_encode($result);
    }

    public function getWeeklyTopProduct()
    {
        $response = [];
        $currentDate = date('Y-m-d');

        // Calculate the start of the current week (Monday) and end of the current week (Sunday)
        $currentStartOfWeek = date('Y-m-d', strtotime('this week monday'));
        $currentEndOfWeek = date('Y-m-d', strtotime('this week sunday'));

        // Loop through the last 6 weeks (starting from the current week)
        for ($i = 5; $i >= 0; $i--) {
            // Calculate the start and end of the week
            $startOfWeek = date('Y-m-d', strtotime("-$i weeks", strtotime($currentStartOfWeek)));
            $endOfWeek = date('Y-m-d', strtotime("-$i weeks", strtotime($currentEndOfWeek)));

            // Get the top product for the week
            $topProduct = $this->db->select("menu_name, COUNT(menu_id) AS occurrences, SUM(quantity) AS total_quantity")
                ->from("bill")
                ->where("DATE(created_at) >=", $startOfWeek)
                ->where("DATE(created_at) <=", $endOfWeek)
                ->group_by("menu_id")
                ->order_by("total_quantity", "DESC") // Prioritize total quantity
                ->order_by("occurrences", "DESC") // Fallback to occurrences if quantities are equal
                ->limit(1)
                ->get()
                ->row();

            // Store the weekly top product data in the response array
            $response[] = [
                'date' => "Week " . (6 - $i) . " ($startOfWeek - $endOfWeek)",  // Format week number with start and end dates
                'menu_name' => $topProduct->menu_name ?? 'No sales', // Handle case when no product is sold
                'total_quantity' => $topProduct->total_quantity ?? 0, // Ensure it defaults to 0 if no sales
                'occurrences' => $topProduct->occurrences ?? 0 // Ensure it defaults to 0 if no occurrences
            ];
        }

        // Prepare data for chart
        $result = [
            'dates' => array_column($response, 'date'),
            'top_products' => array_column($response, 'menu_name'),
            'total_quantity' => array_column($response, 'total_quantity'),
            'occurrences' => array_column($response, 'occurrences'),
        ];

        echo json_encode($result); // Return as JSON
    }

    public function getMonthlyTopProduct()
    {
        $response = [];

        // Loop through the last 6 months (starting from the current month)
        for ($i = 5; $i >= 0; $i--) {
            // Get the first day of the month
            $firstOfMonth = date('Y-m-01', strtotime("-$i month"));
            // Get the last day of the month
            $lastOfMonth = date('Y-m-t', strtotime("-$i month"));

            // Get the top product for the month
            $topProduct = $this->db->select("menu_name, COUNT(menu_id) AS occurrences, SUM(quantity) AS total_quantity")
                ->from("bill")
                ->where("DATE(created_at) >=", $firstOfMonth)
                ->where("DATE(created_at) <=", $lastOfMonth)
                ->group_by("menu_id")
                ->order_by("total_quantity", "DESC") // Prioritize total quantity
                ->order_by("occurrences", "DESC") // Fallback to occurrences if quantities are equal
                ->limit(1)
                ->get()
                ->row();

            // Store the monthly top product data in the response array
            $response[] = [
                'date' => date('F Y', strtotime($firstOfMonth)), // Format as "Month Year"
                'menu_name' => $topProduct->menu_name ?? 'No sales', // Handle case when no product is sold
                'total_quantity' => $topProduct->total_quantity ?? 0, // Ensure it defaults to 0 if no sales
                'occurrences' => $topProduct->occurrences ?? 0 // Ensure it defaults to 0 if no occurrences
            ];
        }

        // Prepare data for chart
        $result = [
            'dates' => array_column($response, 'date'),
            'top_products' => array_column($response, 'menu_name'),
            'total_quantity' => array_column($response, 'total_quantity'),
            'occurrences' => array_column($response, 'occurrences'),
        ];

        echo json_encode($result); // Return as JSON
    }

    public function reports()
    {     
        $this->load->view('reports');
    }

    public function activity_log()
    {
        $filters = [];
        if ($this->input->get('bill_no')) { $filters['bill_no'] = $this->input->get('bill_no'); }
        if ($this->input->get('action')) { $filters['action'] = $this->input->get('action'); }
        if ($this->input->get('entity')) { $filters['entity'] = $this->input->get('entity'); }
        if ($this->input->get('user_id')) { $filters['user_id'] = $this->input->get('user_id'); }
        if ($this->input->get('from')) { $filters['from'] = $this->input->get('from'); }
        if ($this->input->get('to')) { $filters['to'] = $this->input->get('to'); }

        $data['logs'] = $this->CommonModel->get_activity_logs(1000, $filters);
        $this->load->view('activity_log', $data);
    }


    public function staff_report() {
        // Get the input values from the form
        $start_date = $this->input->post('start_date');
        $end_date = $this->input->post('end_date');
        $report_range = $this->input->post('report_range') ?: 'All';

        // Fetch the report data from the model
        $data = $this->CommonModel->get_staff_report($start_date, $end_date, $report_range);

        // Return the data in JSON format
        echo json_encode([
            "draw" => $this->input->post('draw') ?: 1,
            "recordsTotal" => count($data),
            "recordsFiltered" => count($data),
            "data" => $data
        ]);
    }

    public function product_report() {
        // Get the input values from the form
        $start_date = $this->input->post('start_date');
        $end_date = $this->input->post('end_date');
        $report_range = $this->input->post('report_range') ?: 'All';

        // Fetch the report data from the model
        $data = $this->CommonModel->get_product_report($start_date, $end_date, $report_range);

        // Return the data in JSON format
        echo json_encode([
            "draw" => $this->input->post('draw') ?: 1,
            "recordsTotal" => count($data),
            "recordsFiltered" => count($data),
            "data" => $data
        ]);
    }

    public function sales_report() {
        // Get the input values from the form
        $start_date = $this->input->post('start_date');
        $end_date = $this->input->post('end_date');
        $report_range = $this->input->post('report_range') ?: 'All';

        // Fetch the report data from the model
        $data = $this->CommonModel->get_sales_report($start_date, $end_date, $report_range);

        // Return the data in JSON format
        echo json_encode([
            "draw" => $this->input->post('draw') ?: 1,
            "recordsTotal" => count($data),
            "recordsFiltered" => count($data),
            "data" => $data
        ]);
    }

    public function expense_report() {
        // Get the input values from the form
        $start_date = $this->input->post('start_date');
        $end_date = $this->input->post('end_date');
        $report_range = $this->input->post('report_range') ?: 'All';

        // Fetch the report data from the model
        $data = $this->CommonModel->get_expense_report($start_date, $end_date, $report_range);

        // Return the data in JSON format
        echo json_encode([
            "draw" => $this->input->post('draw') ?: 1,
            "recordsTotal" => count($data),
            "recordsFiltered" => count($data),
            "data" => $data
        ]);
    }

    public function get_captains() {
        $captains = $this->CommonModel->get_captains();
        echo json_encode([
            'success' => true,
            'captains' => $captains
        ]);
    }

    public function update_captain_status() {
        // Manually verify CSRF token for JSON request
        if (!$this->verify_json_csrf()) {
            $this->json_error('CSRF token validation failed', 403);
            return;
        }
        
        // Get JSON input (stored by verify_json_csrf)
        $raw_input = isset($GLOBALS['_RAW_INPUT']) ? $GLOBALS['_RAW_INPUT'] : '';
        $data = json_decode($raw_input, true);
        
        // Validate JSON
        if (json_last_error() !== JSON_ERROR_NONE) {
            $this->json_error('Invalid JSON data');
            return;
        }
        
        // Remove CSRF token from data if present
        if (isset($data['csrf_test_name'])) {
            unset($data['csrf_test_name']);
        }
        
        // Validate required fields
        if (!isset($data['user_id']) || !isset($data['status'])) {
            $this->json_error('Invalid data: user_id and status are required');
            return;
        }

        // Validate and sanitize input
        $user_id = $this->validate_input($data['user_id'], 'int');
        $status = $this->validate_input($data['status'], 'string', 10);
        
        if (empty($user_id) || $user_id <= 0) {
            $this->json_error('Invalid user ID');
            return;
        }

        // Validate status value
        if (!in_array($status, ['active', 'inactive'])) {
            $this->json_error('Invalid status value. Must be "active" or "inactive"');
            return;
        }

        // Update status
        $result = $this->CommonModel->update_captain_status($user_id, $status);
        
        if ($result) {
            $this->json_success(null, 'Status updated successfully');
        } else {
            $this->json_error('Failed to update status');
        }
    }

    public function get_last_bills() {
        $bills = $this->CommonModel->get_last_bills(30); // Get last 30 bills
        echo json_encode([
            'success' => true,
            'bills' => $bills
        ]);
    }

    // Advanced Reports
    public function profit_loss_report() {
        $start_date = $this->input->post('start_date');
        $end_date = $this->input->post('end_date');
        $report_range = $this->input->post('report_range') ?: 'All';

        $data = $this->CommonModel->get_profit_loss_report($start_date, $end_date, $report_range);
        echo json_encode([
            "draw" => $this->input->post('draw') ?: 1,
            "data" => [$data]
        ]);
    }

    public function revenue_report() {
        $start_date = $this->input->post('start_date');
        $end_date = $this->input->post('end_date');
        $report_range = $this->input->post('report_range') ?: 'All';
        $group_by = $this->input->post('group_by') ?: 'day';

        $data = $this->CommonModel->get_revenue_report($start_date, $end_date, $report_range, $group_by);
        echo json_encode([
            "draw" => $this->input->post('draw') ?: 1,
            "recordsTotal" => count($data),
            "recordsFiltered" => count($data),
            "data" => $data
        ]);
    }

    public function expense_category_report() {
        $start_date = $this->input->post('start_date');
        $end_date = $this->input->post('end_date');
        $report_range = $this->input->post('report_range') ?: 'All';

        $data = $this->CommonModel->get_expense_category_report($start_date, $end_date, $report_range);
        echo json_encode([
            "draw" => $this->input->post('draw') ?: 1,
            "recordsTotal" => count($data),
            "recordsFiltered" => count($data),
            "data" => $data
        ]);
    }

    public function payment_mode_report() {
        $start_date = $this->input->post('start_date');
        $end_date = $this->input->post('end_date');
        $report_range = $this->input->post('report_range') ?: 'All';

        $data = $this->CommonModel->get_payment_mode_report($start_date, $end_date, $report_range);
        echo json_encode([
            "draw" => $this->input->post('draw') ?: 1,
            "data" => $data
        ]);
    }

    public function profit_margin_report() {
        $start_date = $this->input->post('start_date');
        $end_date = $this->input->post('end_date');
        $report_range = $this->input->post('report_range') ?: 'All';

        $data = $this->CommonModel->get_profit_margin_report($start_date, $end_date, $report_range);
        echo json_encode([
            "draw" => $this->input->post('draw') ?: 1,
            "recordsTotal" => count($data),
            "recordsFiltered" => count($data),
            "data" => $data
        ]);
    }
}
