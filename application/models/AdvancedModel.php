<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class AdvancedModel extends CI_Model {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    // ==================== PURCHASE ORDERS ====================
    public function get_purchase_orders($filters = []) {
        $this->db->select('po.*, s.supplier_name, u.name as added_by_name');
        $this->db->from('purchase_orders po');
        $this->db->join('suppliers s', 'po.supplier_id = s.supplier_id', 'left');
        $this->db->join('users u', 'po.added_by = u.user_id', 'left');
        
        if (!empty($filters['status'])) {
            $this->db->where('po.status', $filters['status']);
        }
        if (!empty($filters['supplier_id'])) {
            $this->db->where('po.supplier_id', $filters['supplier_id']);
        }
        
        $this->db->order_by('po.order_date', 'DESC');
        return $this->db->get()->result_array();
    }

    public function get_purchase_order($order_id) {
        $this->db->select('po.*, s.supplier_name');
        $this->db->from('purchase_orders po');
        $this->db->join('suppliers s', 'po.supplier_id = s.supplier_id', 'left');
        $this->db->where('po.order_id', $order_id);
        return $this->db->get()->row_array();
    }

    public function get_purchase_order_items($order_id) {
        $this->db->where('order_id', $order_id);
        return $this->db->get('purchase_order_items')->result_array();
    }

    public function create_purchase_order($data, $items) {
        $this->db->trans_start();
        
        // Generate order number
        $data['order_number'] = 'PO-' . date('Ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
        
        $this->db->insert('purchase_orders', $data);
        $order_id = $this->db->insert_id();
        
        // Insert items
        foreach ($items as $item) {
            $item['order_id'] = $order_id;
            $item['total_price'] = $item['quantity'] * $item['unit_price'];
            $this->db->insert('purchase_order_items', $item);
        }
        
        $this->db->trans_complete();
        return $this->db->trans_status() ? $order_id : false;
    }

    public function update_purchase_order($order_id, $data, $items = null) {
        $this->db->trans_start();
        
        $this->db->where('order_id', $order_id);
        $this->db->update('purchase_orders', $data);
        
        if ($items !== null) {
            // Delete old items
            $this->db->where('order_id', $order_id);
            $this->db->delete('purchase_order_items');
            
            // Insert new items
            foreach ($items as $item) {
                $item['order_id'] = $order_id;
                $item['total_price'] = $item['quantity'] * $item['unit_price'];
                $this->db->insert('purchase_order_items', $item);
            }
        }
        
        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    public function delete_purchase_order($order_id) {
        $this->db->trans_start();
        $this->db->where('order_id', $order_id);
        $this->db->delete('purchase_order_items');
        $this->db->where('order_id', $order_id);
        $this->db->delete('purchase_orders');
        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    // ==================== SUPPLIERS ====================
    public function get_suppliers($filters = []) {
        $this->db->from('suppliers');
        if (!empty($filters['status'])) {
            $this->db->where('status', $filters['status']);
        }
        $this->db->order_by('supplier_name', 'ASC');
        return $this->db->get()->result_array();
    }

    public function get_supplier($supplier_id) {
        $this->db->where('supplier_id', $supplier_id);
        return $this->db->get('suppliers')->row_array();
    }

    public function create_supplier($data) {
        return $this->db->insert('suppliers', $data);
    }

    public function update_supplier($supplier_id, $data) {
        $this->db->where('supplier_id', $supplier_id);
        return $this->db->update('suppliers', $data);
    }

    public function delete_supplier($supplier_id) {
        $this->db->where('supplier_id', $supplier_id);
        return $this->db->delete('suppliers');
    }

    // ==================== BILL CANCELLATION ====================
    public function cancel_bill($bill_no, $reason, $user_id) {
        $this->db->trans_start();
        
        // Get bill details
        $this->db->select('SUM(total) as total_amount');
        $this->db->from('bill');
        $this->db->where('bill_no', $bill_no);
        $this->db->where('is_deleted', 0);
        $bill = $this->db->get()->row_array();
        
        // Mark bills as cancelled
        $this->db->where('bill_no', $bill_no);
        $this->db->update('bill', [
            'is_cancelled' => 1,
            'cancellation_reason' => $reason,
            'cancelled_at' => date('Y-m-d H:i:s'),
            'cancelled_by' => $user_id
        ]);
        
        // Insert cancellation record
        $this->db->insert('bill_cancellations', [
            'bill_no' => $bill_no,
            'cancellation_reason' => $reason,
            'cancelled_amount' => $bill['total_amount'] ?? 0,
            'cancelled_by' => $user_id
        ]);
        
        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    public function get_cancelled_bills($filters = []) {
        $this->db->select('bc.*, u.name as cancelled_by_name');
        $this->db->from('bill_cancellations bc');
        $this->db->join('users u', 'bc.cancelled_by = u.user_id', 'left');
        
        if (!empty($filters['from_date'])) {
            $this->db->where('DATE(bc.cancelled_at) >=', $filters['from_date']);
        }
        if (!empty($filters['to_date'])) {
            $this->db->where('DATE(bc.cancelled_at) <=', $filters['to_date']);
        }
        
        $this->db->order_by('bc.cancelled_at', 'DESC');
        return $this->db->get()->result_array();
    }

    // ==================== ORDER QUEUE ====================
    public function get_order_queue($filters = []) {
        $this->db->select('oq.*, t.name as table_name, b.total as order_total');
        $this->db->from('order_queue oq');
        $this->db->join('tables t', 'oq.table_id = t.table_id', 'left');
        $this->db->join('(SELECT bill_no, SUM(total) as total FROM bill WHERE is_deleted = 0 GROUP BY bill_no) b', 'oq.bill_no = b.bill_no', 'left');
        
        if (!empty($filters['status'])) {
            $this->db->where('oq.order_status', $filters['status']);
        }
        if (!empty($filters['table_id'])) {
            $this->db->where('oq.table_id', $filters['table_id']);
        }
        
        $this->db->order_by('oq.priority DESC, oq.created_at ASC');
        return $this->db->get()->result_array();
    }

    public function add_to_queue($bill_no, $table_id, $data = []) {
        $queue_data = [
            'bill_no' => $bill_no,
            'table_id' => $table_id,
            'order_status' => $data['order_status'] ?? 'pending',
            'priority' => $data['priority'] ?? 'normal',
            'estimated_time' => $data['estimated_time'] ?? null,
            'assigned_kitchen_station' => $data['assigned_kitchen_station'] ?? null,
            'notes' => $data['notes'] ?? null
        ];
        
        return $this->db->insert('order_queue', $queue_data);
    }

    public function update_queue_status($queue_id, $status, $data = []) {
        $update_data = ['order_status' => $status];
        
        if ($status == 'ready') {
            $update_data['actual_time'] = $data['actual_time'] ?? null;
        }
        if (!empty($data['notes'])) {
            $update_data['notes'] = $data['notes'];
        }
        
        $this->db->where('queue_id', $queue_id);
        return $this->db->update('order_queue', $update_data);
    }

    // ==================== STAFF ATTENDANCE ====================
    public function get_attendance($filters = []) {
        $this->db->select('sa.*, s.name as staff_name, u.name as marked_by_name');
        $this->db->from('staff_attendance sa');
        $this->db->join('staff s', 'sa.staff_id = s.staff_id', 'left');
        $this->db->join('users u', 'sa.marked_by = u.user_id', 'left');
        
        if (!empty($filters['staff_id'])) {
            $this->db->where('sa.staff_id', $filters['staff_id']);
        }
        if (!empty($filters['date'])) {
            $this->db->where('sa.attendance_date', $filters['date']);
        }
        if (!empty($filters['from_date'])) {
            $this->db->where('sa.attendance_date >=', $filters['from_date']);
        }
        if (!empty($filters['to_date'])) {
            $this->db->where('sa.attendance_date <=', $filters['to_date']);
        }
        
        $this->db->order_by('sa.attendance_date DESC, sa.check_in_time DESC');
        return $this->db->get()->result_array();
    }

    public function mark_attendance($data) {
        // Check if attendance already exists
        $this->db->where('staff_id', $data['staff_id']);
        $this->db->where('attendance_date', $data['attendance_date']);
        $exists = $this->db->get('staff_attendance')->row_array();
        
        if ($exists) {
            // Update existing
            $this->db->where('attendance_id', $exists['attendance_id']);
            return $this->db->update('staff_attendance', $data);
        } else {
            // Insert new
            return $this->db->insert('staff_attendance', $data);
        }
    }

    public function check_in($staff_id, $user_id) {
        $today = date('Y-m-d');
        $data = [
            'staff_id' => $staff_id,
            'attendance_date' => $today,
            'check_in_time' => date('Y-m-d H:i:s'),
            'status' => 'present',
            'marked_by' => $user_id
        ];
        return $this->mark_attendance($data);
    }

    public function check_out($staff_id, $user_id) {
        $today = date('Y-m-d');
        $this->db->where('staff_id', $staff_id);
        $this->db->where('attendance_date', $today);
        $attendance = $this->db->get('staff_attendance')->row_array();
        
        if ($attendance && $attendance['check_in_time']) {
            $check_out = date('Y-m-d H:i:s');
            $hours = (strtotime($check_out) - strtotime($attendance['check_in_time'])) / 3600;
            
            $this->db->where('attendance_id', $attendance['attendance_id']);
            return $this->db->update('staff_attendance', [
                'check_out_time' => $check_out,
                'total_hours' => round($hours, 2)
            ]);
        }
        return false;
    }

    // ==================== STAFF SALARY ====================
    public function get_salary_records($filters = []) {
        $this->db->select('ss.*, s.name as staff_name');
        $this->db->from('staff_salary ss');
        $this->db->join('staff s', 'ss.staff_id = s.staff_id', 'left');
        
        if (!empty($filters['staff_id'])) {
            $this->db->where('ss.staff_id', $filters['staff_id']);
        }
        if (!empty($filters['salary_month'])) {
            $this->db->where('ss.salary_month', $filters['salary_month']);
        }
        
        $this->db->order_by('ss.salary_month DESC, s.name ASC');
        return $this->db->get()->result_array();
    }

    public function create_salary($data) {
        // Check if salary already exists for this month
        $this->db->where('staff_id', $data['staff_id']);
        $this->db->where('salary_month', $data['salary_month']);
        $exists = $this->db->get('staff_salary')->row_array();
        
        if ($exists) {
            return false; // Already exists
        }
        
        return $this->db->insert('staff_salary', $data);
    }

    public function update_salary($salary_id, $data) {
        $this->db->where('salary_id', $salary_id);
        return $this->db->update('staff_salary', $data);
    }

    public function pay_salary($salary_id, $payment_data) {
        $this->db->trans_start();
        
        // Update salary record
        $this->db->where('salary_id', $salary_id);
        $this->db->update('staff_salary', $payment_data);
        
        // Create expense entry if not exists
        if (empty($payment_data['expense_id'])) {
            $salary = $this->db->where('salary_id', $salary_id)->get('staff_salary')->row_array();
            if ($salary) {
                $expense_data = [
                    'expense_type' => 'Staff Salary',
                    'staff_id' => $salary['staff_id'],
                    'payment_amount' => $payment_data['paid_amount'],
                    'payment_mode' => $payment_data['payment_mode'],
                    'added_by' => $payment_data['added_by']
                ];
                $this->db->insert('expenses', $expense_data);
                $expense_id = $this->db->insert_id();
                
                // Update salary with expense_id
                $this->db->where('salary_id', $salary_id);
                $this->db->update('staff_salary', ['expense_id' => $expense_id]);
            }
        }
        
        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    // ==================== PRINTER CONFIG ====================
    public function get_printers($active_only = false) {
        $this->db->from('printer_config');
        if ($active_only) {
            $this->db->where('is_active', 1);
        }
        $this->db->order_by('is_default DESC, printer_name ASC');
        return $this->db->get()->result_array();
    }

    public function get_printer($config_id) {
        $this->db->where('config_id', $config_id);
        return $this->db->get('printer_config')->row_array();
    }

    public function get_default_printer() {
        $this->db->where('is_default', 1);
        $this->db->where('is_active', 1);
        return $this->db->get('printer_config')->row_array();
    }

    public function save_printer($data) {
        if (isset($data['config_id'])) {
            $this->db->where('config_id', $data['config_id']);
            unset($data['config_id']);
            return $this->db->update('printer_config', $data);
        } else {
            return $this->db->insert('printer_config', $data);
        }
    }

    public function set_default_printer($config_id) {
        $this->db->trans_start();
        // Remove default from all
        $this->db->update('printer_config', ['is_default' => 0]);
        // Set new default
        $this->db->where('config_id', $config_id);
        $this->db->update('printer_config', ['is_default' => 1]);
        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    public function delete_printer($config_id) {
        $this->db->where('config_id', $config_id);
        return $this->db->delete('printer_config');
    }

    // ==================== BACKUP & RESTORE ====================
    public function create_backup($backup_data) {
        return $this->db->insert('backup_logs', $backup_data);
    }

    public function get_backups($limit = 50) {
        $this->db->from('backup_logs');
        $this->db->order_by('backup_date', 'DESC');
        $this->db->limit($limit);
        return $this->db->get()->result_array();
    }

    public function get_backup($backup_id) {
        $this->db->where('backup_id', $backup_id);
        return $this->db->get('backup_logs')->row_array();
    }

    public function update_backup_status($backup_id, $status, $notes = null) {
        $data = ['backup_status' => $status];
        if ($notes) {
            $data['notes'] = $notes;
        }
        $this->db->where('backup_id', $backup_id);
        return $this->db->update('backup_logs', $data);
    }

    // ==================== USER PERMISSIONS ====================
    public function get_user_permissions($user_id) {
        $this->db->where('user_id', $user_id);
        $this->db->where('is_active', 1);
        return $this->db->get('user_permissions')->result_array();
    }

    public function has_permission($user_id, $permission_type, $permission_value = 'read') {
        $this->db->where('user_id', $user_id);
        $this->db->where('permission_type', $permission_type);
        $this->db->where('is_active', 1);
        $permission = $this->db->get('user_permissions')->row_array();
        
        if (!$permission) {
            return false;
        }
        
        $levels = ['read' => 1, 'write' => 2, 'delete' => 3, 'full' => 4];
        $required = $levels[$permission_value] ?? 1;
        $user_level = $levels[$permission['permission_value']] ?? 0;
        
        return $user_level >= $required;
    }

    public function set_permission($user_id, $permission_type, $permission_value) {
        // Check if exists
        $this->db->where('user_id', $user_id);
        $this->db->where('permission_type', $permission_type);
        $exists = $this->db->get('user_permissions')->row_array();
        
        if ($exists) {
            $this->db->where('permission_id', $exists['permission_id']);
            return $this->db->update('user_permissions', [
                'permission_value' => $permission_value,
                'is_active' => 1
            ]);
        } else {
            return $this->db->insert('user_permissions', [
                'user_id' => $user_id,
                'department_id' => 0, // Can be set later
                'permission_type' => $permission_type,
                'permission_value' => $permission_value
            ]);
        }
    }

    // ==================== NOTIFICATIONS ====================
    public function get_notifications($user_id = null, $unread_only = false) {
        $this->db->from('notifications');
        if ($user_id) {
            $this->db->where('(user_id = ' . $user_id . ' OR user_id IS NULL)', null, false);
        }
        if ($unread_only) {
            $this->db->where('is_read', 0);
        }
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get()->result_array();
    }

    public function create_notification($data) {
        return $this->db->insert('notifications', $data);
    }

    public function mark_notification_read($notification_id, $user_id = null) {
        $this->db->where('notification_id', $notification_id);
        if ($user_id) {
            $this->db->where('(user_id = ' . $user_id . ' OR user_id IS NULL)', null, false);
        }
        return $this->db->update('notifications', [
            'is_read' => 1,
            'read_at' => date('Y-m-d H:i:s')
        ]);
    }

    public function get_unread_count($user_id = null) {
        $this->db->from('notifications');
        $this->db->where('is_read', 0);
        if ($user_id) {
            $this->db->where('(user_id = ' . $user_id . ' OR user_id IS NULL)', null, false);
        }
        return $this->db->count_all_results();
    }

    // ==================== USER ACTIVITY MONITORING ====================
    public function log_user_activity($data) {
        return $this->db->insert('user_activity_monitoring', $data);
    }

    public function get_user_activities($filters = []) {
        $this->db->select('uam.*, u.name as user_name');
        $this->db->from('user_activity_monitoring uam');
        $this->db->join('users u', 'uam.user_id = u.user_id', 'left');
        
        if (!empty($filters['user_id'])) {
            $this->db->where('uam.user_id', $filters['user_id']);
        }
        if (!empty($filters['module'])) {
            $this->db->where('uam.module', $filters['module']);
        }
        if (!empty($filters['from_date'])) {
            $this->db->where('DATE(uam.created_at) >=', $filters['from_date']);
        }
        if (!empty($filters['to_date'])) {
            $this->db->where('DATE(uam.created_at) <=', $filters['to_date']);
        }
        
        $this->db->order_by('uam.created_at', 'DESC');
        $this->db->limit($filters['limit'] ?? 100);
        return $this->db->get()->result_array();
    }

    // ==================== SYSTEM SETTINGS ====================
    public function get_setting($key) {
        $this->db->where('setting_key', $key);
        $result = $this->db->get('system_settings')->row_array();
        return $result ? $result['setting_value'] : null;
    }

    public function set_setting($key, $value, $updated_by = null) {
        $data = [
            'setting_key' => $key,
            'setting_value' => $value,
            'updated_by' => $updated_by
        ];
        
        // Check if exists
        $this->db->where('setting_key', $key);
        $exists = $this->db->get('system_settings')->row_array();
        
        if ($exists) {
            $this->db->where('setting_key', $key);
            return $this->db->update('system_settings', $data);
        } else {
            return $this->db->insert('system_settings', $data);
        }
    }

    public function get_all_settings() {
        return $this->db->get('system_settings')->result_array();
    }
}

