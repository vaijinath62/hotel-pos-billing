<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class CommonModel extends CI_Model {

    // Constructor to load the database
    public function __construct()
    {
        parent::__construct();
        $this->load->database(); // Load the database
    }

    // Generic activity logger
    public function log_activity($userId, $action, $entity, $billNo = null, $billId = null, $details = null)
    {
        $userName = null;
        if (!empty($userId)) {
            $u = $this->db->select('name')->from('users')->where('user_id', $userId)->get()->row_array();
            if (!empty($u) && isset($u['name'])) { $userName = $u['name']; }
        }

        $data = [
            'user_id' => $userId ?: null,
            'user_name' => $userName,
            'action' => $action,
            'entity' => $entity,
            'bill_no' => $billNo,
            'bill_id' => $billId,
            'details' => is_array($details) ? json_encode($details) : $details,
            'created_at' => date('Y-m-d H:i:s')
        ];
        return $this->db->insert('activity_log', $data);
    }

    public function table_list() {
        $this->db->select('tables.*, IF(bill_temp.table_id IS NOT NULL, "occupied", "available") AS status');
        $this->db->from('tables');
        $this->db->join('bill_temp', 'tables.table_id = bill_temp.table_id', 'left');
        $this->db->group_by('tables.table_id');
        $query = $this->db->get();
        return $query->result_array();
    }

    public function menu_list() {
        $query = $this->db->get('menu');
        return $query->result_array();
    }

    public function get_top_selling_items($limit = 10) {
        $this->db->select('b.menu_id, m.name as menu_name, m.rate as menu_rate, SUM(b.quantity) as total_quantity, COUNT(DISTINCT b.bill_no) as order_count');
        $this->db->from('bill b');
        $this->db->join('menu m', 'b.menu_id = m.menu_id', 'inner');
        $this->db->where('b.is_deleted', 0);
        $this->db->group_by('b.menu_id, m.name, m.rate');
        $this->db->order_by('total_quantity', 'DESC');
        $this->db->limit($limit);
        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_matching_menus($menu_name)
    {
        $this->db->like('name', $menu_name);
        $query = $this->db->get('menu'); // Replace 'menus' with your table name
        return $query->result_array();
    }

    public function save_menu($data) {
        return $this->db->insert('menu', $data);
    }

    public function update_menu($menu_id, $data) {
        $this->db->where('menu_id', $menu_id);
        return $this->db->update('menu', $data);
    }

    public function get_menu_by_id($menu_id) {
        $this->db->where('menu_id', $menu_id);
        return $this->db->get('menu')->row_array();
    }

    public function delete_menu($menu_id) {
        $this->db->where('menu_id', $menu_id);
        return $this->db->delete('menu');
    }

    // Menu Card Images Methods
    public function get_menu_card_images() {
        try {
            // Check if table exists
            if (!$this->db->table_exists('menu_card_images')) {
                return [];
            }
            $this->db->order_by('display_order', 'ASC');
            $this->db->order_by('created_at', 'DESC');
            $query = $this->db->get('menu_card_images');
            return $query->result_array();
        } catch (Exception $e) {
            log_message('error', 'Error getting menu card images: ' . $e->getMessage());
            return [];
        }
    }

    public function save_menu_card_image($data) {
        try {
            // Check if table exists
            if (!$this->db->table_exists('menu_card_images')) {
                log_message('error', 'menu_card_images table does not exist');
                return false;
            }
            return $this->db->insert('menu_card_images', $data);
        } catch (Exception $e) {
            log_message('error', 'Error saving menu card image: ' . $e->getMessage());
            return false;
        }
    }

    public function get_menu_card_image_by_id($image_id) {
        try {
            if (!$this->db->table_exists('menu_card_images')) {
                return null;
            }
            $this->db->where('id', $image_id);
            return $this->db->get('menu_card_images')->row_array();
        } catch (Exception $e) {
            log_message('error', 'Error getting menu card image by id: ' . $e->getMessage());
            return null;
        }
    }

    public function delete_menu_card_image($image_id) {
        try {
            if (!$this->db->table_exists('menu_card_images')) {
                return false;
            }
            $this->db->where('id', $image_id);
            return $this->db->delete('menu_card_images');
        } catch (Exception $e) {
            log_message('error', 'Error deleting menu card image: ' . $e->getMessage());
            return false;
        }
    }

    public function update_menu_card_image($image_id, $data) {
        try {
            if (!$this->db->table_exists('menu_card_images')) {
                return false;
            }
            $this->db->where('id', $image_id);
            return $this->db->update('menu_card_images', $data);
        } catch (Exception $e) {
            log_message('error', 'Error updating menu card image: ' . $e->getMessage());
            return false;
        }
    }

    public function get_max_menu_card_image_order() {
        try {
            if (!$this->db->table_exists('menu_card_images')) {
                return 0;
            }
            $this->db->select_max('display_order');
            $query = $this->db->get('menu_card_images');
            $result = $query->row_array();
            return isset($result['display_order']) ? (int)$result['display_order'] : 0;
        } catch (Exception $e) {
            log_message('error', 'Error getting max menu card image order: ' . $e->getMessage());
            return 0;
        }
    }


    // Save item to bill_temp table
    public function save_temp_bill($tableId, $itemId, $quantity, $userId = '', $note = '') {
        $data = [
            'table_id' => $tableId,
            'menu_id' => $itemId,
            'quantity' => $quantity,
            'added_by' => $userId,
            'note' => $note
        ];
        return $this->db->insert('bill_temp', $data);
    }

    // Get items from bill_temp table
    public function get_temp_bill_items($tableId) {
        // Join bill_temp with menus table to get menu name and rate
        // Group by menu_id and get only the original entry (lowest id) for each menu item
        // This prevents duplicates when quantity is updated (which creates a new entry for kitchen notification)
        $this->db->select('bill_temp.*, menu.name AS menu_name, menu.rate AS menu_rate');
        $this->db->from('bill_temp');
        $this->db->join('menu', 'bill_temp.menu_id = menu.menu_id', 'left');
        $this->db->where('bill_temp.table_id', $tableId);
        $this->db->order_by('bill_temp.id', 'ASC'); // Sort ascending to get original entries first
    
        $query = $this->db->get();
        $allItems = $query->result_array();
        
        // Group by menu_id and keep only the original entry (first one after ASC sort = lowest id)
        // The original entry is the one that gets updated with new quantity
        // New entries created for kitchen notification are ignored for bill display
        $uniqueItems = [];
        foreach ($allItems as $item) {
            $menuId = $item['menu_id'];
            if (!isset($uniqueItems[$menuId])) {
                $uniqueItems[$menuId] = $item;
            }
        }
        
        // Return as indexed array, sorted by id ascending for consistent display order
        $result = array_values($uniqueItems);
        usort($result, function($a, $b) {
            return $a['id'] - $b['id'];
        });
        
        return $result;
    }

    public function mark_kitchen_ready($id)
    {
        $this->db->where('id', $id);
        return $this->db->update('bill_temp', [
            'ready_status' => 1,
            'ready_at' => date('Y-m-d H:i:s')
        ]);
    }

    public function bill_list()
    {
        $this->db->select('bill.*, SUM(bill.total) as total_amount, tables.name as table_name, tables.category as table_category');
        $this->db->from('bill');
        $this->db->join('tables', 'bill.table_id = tables.table_id', 'left'); // Join with tables
        $this->db->where('bill.is_deleted', 0);
        $this->db->group_by('bill.bill_no'); // Group by bill_no
        $this->db->order_by('bill.created_at', 'DESC');
        return $this->db->get()->result_array();
    }

    public function getBillDetailsByNumber($billNo)
    {
        $this->db->select('bill.*,  tables.name as table_name, tables.category as table_category');
        $this->db->from('bill');
        $this->db->join('tables', 'bill.table_id = tables.table_id', 'left');
        $this->db->where('bill.bill_no', $billNo);
        $this->db->where('bill.is_deleted', 0);
        return $this->db->get()->result_array();
    }

    public function update_bill_items($billNo, array $items, array $deleteIds, array $newItems = [], string $userId = '')
    {
        $this->db->trans_start();

        // Soft delete selected rows
        if (!empty($deleteIds)) {
            // Fetch info for details before delete
            $deletedRows = [];
            if (!empty($deleteIds)) {
                $deletedRows = $this->db->select('bill_id, menu_id, menu_name, menu_rate, quantity')
                    ->from('bill')
                    ->where_in('bill_id', $deleteIds)
                    ->where('bill_no', $billNo)
                    ->get()->result_array();
            }

            $this->db->where_in('bill_id', $deleteIds)
                ->where('bill_no', $billNo)
                ->update('bill', [
                    'is_deleted' => 1,
                    'deleted_at' => date('Y-m-d H:i:s'),
                    'updated_by' => $userId
                ]);

            // Log deletions with details
            $byId = [];
            foreach ($deletedRows as $r) { $byId[(int)$r['bill_id']] = $r; }
            foreach ($deleteIds as $did) {
                $r = $byId[(int)$did] ?? null;
                $this->log_activity($userId, 'delete', 'bill_item', $billNo, (int)$did, $r ? [
                    'menu_id' => (int)$r['menu_id'],
                    'menu_name' => $r['menu_name'],
                    'menu_rate' => (float)$r['menu_rate'],
                    'quantity' => (int)$r['quantity']
                ] : 'Deleted bill item');
            }
        }

        // Update quantities and totals
        foreach ($items as $item) {
            if (!isset($item['bill_id']) || !isset($item['quantity'])) { continue; }
            $billId = (int)$item['bill_id'];
            $newQty = max(1, (int)$item['quantity']);

            // Fetch current row for old values and rate
            $row = $this->db->select('menu_id, menu_name, menu_rate, quantity, total')
                ->from('bill')
                ->where('bill_id', $billId)
                ->where('bill_no', $billNo)
                ->where('is_deleted', 0)
                ->get()->row_array();
            if (!$row) { continue; }

            $rate = (float)$row['menu_rate'];
            $oldQty = (int)($row['quantity'] ?? 0);
            $oldTotal = (float)($row['total'] ?? 0);
            $newTotal = $rate * $newQty;

            $this->db->where('bill_id', $billId)->where('bill_no', $billNo)
                ->update('bill', [
                    'quantity' => $newQty,
                    'total' => $newTotal,
                    'updated_by' => $userId
                ]);

            // Log update with old and new values
            $this->log_activity($userId, 'update', 'bill_item', $billNo, $billId, [
                'menu_id' => (int)$row['menu_id'],
                'menu_name' => $row['menu_name'],
                'menu_rate' => $rate,
                'old_quantity' => $oldQty,
                'new_quantity' => $newQty,
                'old_total' => $oldTotal,
                'new_total' => $newTotal
            ]);
        }

        // Add new items
        if (!empty($newItems)) {
            // Determine table_id from existing bill rows
            $header = $this->db->select('table_id')
                ->from('bill')
                ->where('bill_no', $billNo)
                ->where('is_deleted', 0)
                ->get()->row_array();
            $tableId = $header['table_id'] ?? null;
            if ($tableId) {
                foreach ($newItems as $new) {
                    if (!isset($new['menu_id']) || !isset($new['quantity'])) { continue; }
                    $menuId = (int)$new['menu_id'];
                    $qty = max(1, (int)$new['quantity']);

                    // Lookup menu details
                    $menu = $this->db->select('name, rate')
                        ->from('menu')
                        ->where('menu_id', $menuId)
                        ->get()->row_array();
                    if (!$menu) { continue; }

                    $data = [
                        'bill_no' => $billNo,
                        'table_id' => $tableId,
                        'menu_id' => $menuId,
                        'menu_name' => $menu['name'],
                        'menu_rate' => $menu['rate'],
                        'quantity' => $qty,
                        'total' => (float)$menu['rate'] * $qty,
                        'created_at' => date('Y-m-d H:i:s'),
                        'added_by' => $userId
                    ];
                    $this->db->insert('bill', $data);
                    $newBillId = $this->db->insert_id();
                    // Log addition with menu details
                    $this->log_activity($userId, 'create', 'bill_item', $billNo, $newBillId, [
                        'menu_id' => $menuId,
                        'menu_name' => $menu['name'],
                        'menu_rate' => (float)$menu['rate'],
                        'quantity' => $qty
                    ]);
                }
            }
        }

        $this->db->trans_complete();
        return $this->db->trans_status();
    }


    // Remove item from bill_temp table
    public function remove_temp_item($itemId, $tableId) {
        $this->db->where('id', $itemId);
        $this->db->where('table_id', $tableId);
        return $this->db->delete('bill_temp');
    }

    // Function to update quantity in the database
    public function updateQuantity($itemId, $quantity) {
        // First, get the current item details
        $this->db->where('id', $itemId);
        $item = $this->db->get('bill_temp')->row_array();
        
        if (!$item) {
            return false;
        }
        
        $oldQuantity = (int)$item['quantity'];
        $newQuantity = (int)$quantity;
        
        // If quantity hasn't actually changed, don't create a new entry
        if ($oldQuantity == $newQuantity) {
            // Just update the existing record
            $this->db->where('id', $itemId);
            return $this->db->update('bill_temp', ['quantity' => $quantity]);
        }
        
        // Update the existing record with new quantity (for bill display)
        $this->db->where('id', $itemId);
        $updateResult = $this->db->update('bill_temp', ['quantity' => $quantity]);
        
        // Create a new entry in bill_temp so it appears as a fresh order in kitchen
        // This ensures kitchen updates show the quantity change as a new entry
        $qtyChange = $newQuantity > $oldQuantity ? '+' . ($newQuantity - $oldQuantity) : ($newQuantity - $oldQuantity);
        $qtyNote = "Qty Updated: {$oldQuantity} → {$newQuantity} ({$qtyChange})";
        
        $newEntry = [
            'table_id' => $item['table_id'],
            'menu_id' => $item['menu_id'],
            'quantity' => $quantity, // Show the new total quantity
            'added_by' => $item['added_by'],
            'note' => $item['note'] ? $item['note'] . ' | ' . $qtyNote : $qtyNote,
            'created_at' => date('Y-m-d H:i:s'),
            'ready_status' => 0
        ];
        $insertResult = $this->db->insert('bill_temp', $newEntry);
        
        return $updateResult && $insertResult;
    }

    public function validate_user($mobile, $password) {
        $this->db->where('mobile', $mobile);
        $this->db->where('password', $password);
        $query = $this->db->get('users');

        if ($query->num_rows() == 1) {
            return $query->row_array();
        } else {
            return false;
        }
    }

    public function get_all_users() {
        $this->db->select('u.*, d.name as department_name');
        $this->db->from('users u'); // Specify the table to query
        $this->db->join('departments d', 'd.department_id = u.department_id', 'left'); // Perform the join
        $query = $this->db->get(); // Execute the query
        return $query->result_array(); // Return the result as an array
    }

    public function get_all_departments() {
        $query = $this->db->get('departments');
        return $query->result_array();
    }

    public function get_activity_logs($limit = 500, $filters = [])
    {
        $this->db->select('al.*, u.name AS user_name_joined')
                 ->from('activity_log al')
                 ->join('users u', 'u.user_id = al.user_id', 'left')
                 ->order_by('al.created_at', 'DESC')
                 ->limit($limit);

        if (!empty($filters['bill_no'])) {
            $this->db->where('al.bill_no', $filters['bill_no']);
        }
        if (!empty($filters['action'])) {
            $this->db->where('al.action', $filters['action']);
        }
        if (!empty($filters['entity'])) {
            $this->db->where('al.entity', $filters['entity']);
        }
        if (!empty($filters['user_id'])) {
            $this->db->where('al.user_id', $filters['user_id']);
        }
        if (!empty($filters['from'])) {
            $this->db->where('DATE(al.created_at) >=', $filters['from']);
        }
        if (!empty($filters['to'])) {
            $this->db->where('DATE(al.created_at) <=', $filters['to']);
        }

        return $this->db->get()->result_array();
    }

    public function save_expense($data) {
        return $this->db->insert('expenses', $data); // Replace 'expenses' with your table name
    }

    public function get_all_expenses() {
        $this->db->select('e.*, u.name as staff_name');
        $this->db->from('expenses e');
        $this->db->join('users u', 'e.staff_id = u.user_id', 'left');
        $this->db->order_by('e.created_at', 'DESC');
        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_expense_by_id($expense_id) {
        $this->db->select('e.*, u.name as staff_name');
        $this->db->from('expenses e');
        $this->db->join('users u', 'e.staff_id = u.user_id', 'left');
        $this->db->where('e.expense_id', $expense_id);
        $query = $this->db->get();
        return $query->row_array();
    }

    public function update_expense($expense_id, $data) {
        $this->db->where('expense_id', $expense_id);
        return $this->db->update('expenses', $data);
    }

    public function delete_expense($expense_id) {
        $this->db->where('expense_id', $expense_id);
        return $this->db->delete('expenses');
    }

    public function get_todays_sales() {
        $this->db->select("DATE(created_at) AS sale_date, SUM(total) AS today_total");
        $this->db->from("bill");
        $this->db->where("DATE(created_at)", date('Y-m-d')); // Today's date
        return $this->db->get()->row_array(); // Fetch a single result as array
    }

    public function get_todays_expense() {
        $this->db->select("DATE(created_at) AS expense_date, SUM(rent_amount) AS total_rent_amount, SUM(payment_amount) AS total_payment_amount");
        $this->db->from("expenses");
        $this->db->where("DATE(created_at)", date('Y-m-d')); // Today's date
        return $this->db->get()->row_array(); // Fetch a single result as array
    }

    public function get_staff_report($start_date, $end_date, $report_range) {
        // Base query
        $this->db->select('u.*, d.name as department_name');
        $this->db->from('users u');

        // Filter out deleted users
        $this->db->where('(u.delete_status IS NULL OR u.delete_status = "")', NULL, FALSE);

        // Apply filters based on the report range
        if ($report_range == 'Date' && !empty($start_date) && !empty($end_date)) {
            $this->db->where('DATE(u.added_on) >=', $start_date);
            $this->db->where('DATE(u.added_on) <=', $end_date);
        }
        
        $this->db->join('departments d', 'd.department_id = u.department_id', 'left');
        $this->db->order_by('u.added_on', 'DESC');
        $query = $this->db->get();

        return $query->result_array();
    }

    public function get_captains() {
        $this->db->select('u.*, d.name as department_name, COALESCE(u.status, "active") as status');
        $this->db->from('users u');
        $this->db->join('departments d', 'd.department_id = u.department_id', 'left');
        $this->db->where('u.department_id', 6); // Captain department
        $this->db->order_by('u.name', 'ASC');
        $query = $this->db->get();
        return $query->result_array();
    }

    public function update_captain_status($user_id, $status) {
        $this->db->where('user_id', $user_id);
        $this->db->where('department_id', 6); // Ensure it's a captain
        return $this->db->update('users', ['status' => $status]);
    }

    public function get_last_bills($limit = 30) {
        $this->db->select('bill.*, SUM(bill.total) as total_amount, tables.name as table_name, tables.category as table_category');
        $this->db->from('bill');
        $this->db->join('tables', 'bill.table_id = tables.table_id', 'left');
        $this->db->where('bill.is_deleted', 0);
        $this->db->group_by('bill.bill_no');
        $this->db->order_by('bill.created_at', 'DESC');
        $this->db->limit($limit);
        return $this->db->get()->result_array();
    }

    public function get_product_report($start_date, $end_date, $report_range) {
        // Base query for products with sales statistics
        $this->db->select('m.menu_id, m.name as menu_name, m.rate as menu_rate, m.category, 
                          COALESCE(SUM(b.quantity), 0) as total_quantity_sold,
                          COALESCE(SUM(b.total), 0) as total_revenue,
                          COUNT(DISTINCT b.bill_no) as total_orders,
                          m.stock_quantity');
        $this->db->from('menu m');
        $this->db->join('bill b', 'm.menu_id = b.menu_id AND b.is_deleted = 0', 'left');
        
        // Apply date filters if specified
        if ($report_range == 'Date' && !empty($start_date) && !empty($end_date)) {
            $this->db->where('DATE(b.created_at) >=', $start_date);
            $this->db->where('DATE(b.created_at) <=', $end_date);
        }
        
        $this->db->group_by('m.menu_id, m.name, m.rate, m.category, m.stock_quantity');
        $this->db->order_by('total_revenue', 'DESC');
        $query = $this->db->get();
        
        return $query->result_array();
    }

    public function get_sales_report($start_date, $end_date, $report_range) {
        // Base query for sales grouped by bill
        $this->db->select('b.bill_no, 
                          DATE(b.created_at) as sale_date,
                          b.table_id,
                          t.name as table_name,
                          t.category as table_category,
                          COUNT(DISTINCT b.menu_id) as total_items,
                          SUM(b.quantity) as total_quantity,
                          SUM(b.total) as total_amount,
                          u.name as added_by_name,
                          MIN(b.created_at) as created_at');
        $this->db->from('bill b');
        $this->db->join('tables t', 'b.table_id = t.table_id', 'left');
        $this->db->join('users u', 'b.added_by = u.user_id', 'left');
        $this->db->where('b.is_deleted', 0);
        
        // Apply date filters if specified
        if ($report_range == 'Date' && !empty($start_date) && !empty($end_date)) {
            $this->db->where('DATE(b.created_at) >=', $start_date);
            $this->db->where('DATE(b.created_at) <=', $end_date);
        }
        
        $this->db->group_by('b.bill_no, DATE(b.created_at), b.table_id, t.name, t.category, u.name');
        $this->db->order_by('b.created_at', 'DESC');
        $query = $this->db->get();
        
        return $query->result_array();
    }

    public function get_expense_report($start_date, $end_date, $report_range) {
        // Base query for expenses
        $this->db->select('e.*, s.name as staff_name');
        $this->db->from('expenses e');
        $this->db->join('staff s', 'e.staff_id = s.staff_id', 'left');
        
        // Apply date filters if specified
        if ($report_range == 'Date' && !empty($start_date) && !empty($end_date)) {
            $this->db->where('DATE(e.created_at) >=', $start_date);
            $this->db->where('DATE(e.created_at) <=', $end_date);
        }
        
        $this->db->order_by('e.created_at', 'DESC');
        $query = $this->db->get();
        
        return $query->result_array();
    }

    // Profit & Loss Report
    public function get_profit_loss_report($start_date, $end_date, $report_range) {
        $data = [];
        
        // Get Sales
        $this->db->select('COALESCE(SUM(total), 0) as total_sales');
        $this->db->from('bill');
        $this->db->where('is_deleted', 0);
        $this->db->where('is_cancelled', 0);
        
        if ($report_range == 'Date' && !empty($start_date) && !empty($end_date)) {
            $this->db->where('DATE(created_at) >=', $start_date);
            $this->db->where('DATE(created_at) <=', $end_date);
        }
        $sales = $this->db->get()->row_array();
        $data['total_sales'] = $sales['total_sales'] ?? 0;
        
        // Get Expenses
        $this->db->select('COALESCE(SUM(CASE WHEN expense_type = "Rent" THEN rent_amount ELSE payment_amount END), 0) as total_expenses');
        $this->db->from('expenses');
        
        if ($report_range == 'Date' && !empty($start_date) && !empty($end_date)) {
            $this->db->where('DATE(created_at) >=', $start_date);
            $this->db->where('DATE(created_at) <=', $end_date);
        }
        $expenses = $this->db->get()->row_array();
        $data['total_expenses'] = $expenses['total_expenses'] ?? 0;
        
        // Calculate Profit/Loss
        $data['net_profit'] = $data['total_sales'] - $data['total_expenses'];
        $data['profit_margin'] = $data['total_sales'] > 0 ? (($data['net_profit'] / $data['total_sales']) * 100) : 0;
        
        return $data;
    }

    // Revenue Report
    public function get_revenue_report($start_date, $end_date, $report_range, $group_by = 'day') {
        $this->db->select('DATE(created_at) as period_date, SUM(total) as revenue, COUNT(DISTINCT bill_no) as total_bills');
        $this->db->from('bill');
        $this->db->where('is_deleted', 0);
        $this->db->where('is_cancelled', 0);
        
        if ($report_range == 'Date' && !empty($start_date) && !empty($end_date)) {
            $this->db->where('DATE(created_at) >=', $start_date);
            $this->db->where('DATE(created_at) <=', $end_date);
        }
        
        if ($group_by == 'week') {
            $this->db->select('YEARWEEK(created_at) as period_date, SUM(total) as revenue, COUNT(DISTINCT bill_no) as total_bills');
            $this->db->group_by('YEARWEEK(created_at)');
        } elseif ($group_by == 'month') {
            $this->db->select('DATE_FORMAT(created_at, "%Y-%m") as period_date, SUM(total) as revenue, COUNT(DISTINCT bill_no) as total_bills');
            $this->db->group_by('DATE_FORMAT(created_at, "%Y-%m")');
        } elseif ($group_by == 'year') {
            $this->db->select('YEAR(created_at) as period_date, SUM(total) as revenue, COUNT(DISTINCT bill_no) as total_bills');
            $this->db->group_by('YEAR(created_at)');
        } else {
            $this->db->group_by('DATE(created_at)');
        }
        
        $this->db->order_by('period_date', 'DESC');
        $query = $this->db->get();
        
        return $query->result_array();
    }

    // Expense Category Report
    public function get_expense_category_report($start_date, $end_date, $report_range) {
        $this->db->select('expense_type, 
                          COUNT(*) as expense_count,
                          SUM(CASE WHEN expense_type = "Rent" THEN rent_amount ELSE payment_amount END) as total_amount,
                          AVG(CASE WHEN expense_type = "Rent" THEN rent_amount ELSE payment_amount END) as avg_amount');
        $this->db->from('expenses');
        
        if ($report_range == 'Date' && !empty($start_date) && !empty($end_date)) {
            $this->db->where('DATE(created_at) >=', $start_date);
            $this->db->where('DATE(created_at) <=', $end_date);
        }
        
        $this->db->group_by('expense_type');
        $this->db->order_by('total_amount', 'DESC');
        $query = $this->db->get();
        
        return $query->result_array();
    }

    // Payment Mode Report
    public function get_payment_mode_report($start_date, $end_date, $report_range) {
        // Build sales query with proper subquery
        $where_conditions = "is_deleted = 0 AND is_cancelled = 0";
        if ($report_range == 'Date' && !empty($start_date) && !empty($end_date)) {
            $where_conditions .= " AND DATE(created_at) >= '" . $this->db->escape_str($start_date) . "'";
            $where_conditions .= " AND DATE(created_at) <= '" . $this->db->escape_str($end_date) . "'";
        }
        
        $sales_query = "SELECT 
                        COALESCE(payment_mode, 'Cash') as payment_mode, 
                        COUNT(DISTINCT bill_no) as transaction_count,
                        SUM(total_amount) as total_amount
                        FROM (
                            SELECT bill_no, COALESCE(payment_mode, 'Cash') as payment_mode, SUM(total) as total_amount
                            FROM bill
                            WHERE " . $where_conditions . "
                            GROUP BY bill_no, payment_mode
                        ) as bill_totals
                        GROUP BY payment_mode";
        
        $bill_data = $this->db->query($sales_query)->result_array();
        
        // Expense payment modes
        $this->db->select('COALESCE(payment_mode, "Cash") as payment_mode, 
                          COUNT(*) as transaction_count,
                          SUM(CASE WHEN expense_type = "Rent" THEN rent_amount ELSE payment_amount END) as total_amount');
        $this->db->from('expenses');
        
        if ($report_range == 'Date' && !empty($start_date) && !empty($end_date)) {
            $this->db->where('DATE(created_at) >=', $start_date);
            $this->db->where('DATE(created_at) <=', $end_date);
        }
        
        $this->db->group_by('payment_mode');
        $expense_data = $this->db->get()->result_array();
        
        // Ensure payment_mode is never null and data types are correct
        foreach ($bill_data as &$row) {
            if (empty($row['payment_mode'])) {
                $row['payment_mode'] = 'Cash';
            }
            $row['transaction_count'] = (int)($row['transaction_count'] ?? 0);
            $row['total_amount'] = (float)($row['total_amount'] ?? 0);
        }
        unset($row);
        
        foreach ($expense_data as &$row) {
            if (empty($row['payment_mode'])) {
                $row['payment_mode'] = 'Cash';
            }
            $row['transaction_count'] = (int)($row['transaction_count'] ?? 0);
            $row['total_amount'] = (float)($row['total_amount'] ?? 0);
        }
        unset($row);
        
        return ['sales' => $bill_data ?: [], 'expenses' => $expense_data ?: []];
    }

    // Profit Margin Report by Product
    public function get_profit_margin_report($start_date, $end_date, $report_range) {
        $this->db->select('m.menu_id, m.name as menu_name, m.rate as menu_rate,
                          SUM(b.quantity) as total_quantity_sold,
                          SUM(b.total) as total_revenue,
                          COUNT(DISTINCT b.bill_no) as order_count');
        $this->db->from('menu m');
        $this->db->join('bill b', 'm.menu_id = b.menu_id AND b.is_deleted = 0 AND b.is_cancelled = 0', 'left');
        
        if ($report_range == 'Date' && !empty($start_date) && !empty($end_date)) {
            $this->db->where('DATE(b.created_at) >=', $start_date);
            $this->db->where('DATE(b.created_at) <=', $end_date);
        }
        
        $this->db->group_by('m.menu_id, m.name, m.rate');
        $this->db->having('total_revenue >', 0);
        $this->db->order_by('total_revenue', 'DESC');
        $query = $this->db->get();
        
        $results = $query->result_array();
        
        // Calculate profit margin (assuming cost is 60% of rate for simplicity)
        // In real scenario, you'd have a cost_price field in menu table
        foreach ($results as &$row) {
            $cost_price = $row['menu_rate'] * 0.60; // 60% cost assumption
            $total_cost = $cost_price * $row['total_quantity_sold'];
            $row['total_cost'] = $total_cost;
            $row['profit'] = $row['total_revenue'] - $total_cost;
            $row['profit_margin'] = $row['total_revenue'] > 0 ? (($row['profit'] / $row['total_revenue']) * 100) : 0;
        }
        
        return $results;
    }

}

