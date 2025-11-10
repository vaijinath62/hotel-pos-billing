<?php $this->load->view('common/header'); ?>

<br>
<div class="page-header">
    <div class="page-block">
        <div class="row align-items-center">
            <div class="col-md-12">
                <div class="page-header-title">
                    <h4 class="m-b-10"><i class="fa-solid fa-users"></i> Expense Details</h4>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-sm-12">
        <div class="card">
            <div class="card-header">
                <h5><i class="fa-solid fa-indian-rupee-sign"></i> Add New Expense Entry</h5>
            </div>
                
            <!-- In your View -->
            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success" id="flashSuccess">
                    <?php echo html_escape($this->session->flashdata('success')); ?>
                </div>
            <?php endif; ?>

            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger" id="flashError">
                    <?php echo html_escape($this->session->flashdata('error')); ?>
                </div>
            <?php endif; ?>

            <div class="card-body">
                <?php echo form_open_multipart('index.php/home/save_expense', array('method' => 'POST')); ?>
                <input type="hidden" name="expense_id" id="expense_id" value="">
                    <div class="row">
                        <!-- Expense Type Selection -->
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label class="floating-label" for="expense_type">Expense Type</label>
                                <select class="form-control" name="expense_type" id="expense_type" required>
                                    <option value="">Select Expense Type</option>
                                    <option value="Staff Salary">Staff Salary</option>
                                    <option value="Light Bill">Light Bill</option>
                                    <option value="Rent">Rent</option>
                                    <option value="Gas">Gas</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>

                        <!-- Staff Selection -->
                        <div class="col-sm-3" id="staffSelection" style="display: none;">
                            <div class="form-group">
                                <label class="floating-label" for="staff">Select Staff</label>
                                <select class="form-control" name="staff_id" id="staff">
                                    <option value="">Select Staff</option>
                                    <?php foreach ($users as $user): ?>
                                        <option value="<?php echo $user['user_id']; ?>"><?php echo $user['name']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <!-- Light Bill Upload -->
                        <div class="col-sm-3" id="lightBillUpload" style="display: none;">
                            <div class="form-group">
                                <label class="floating-label" for="lightBill">Upload Light Bill</label>
                                <input type="file" class="form-control" name="light_bill" id="lightBill">
                            </div>
                        </div>
                        <!-- Rent Amount -->
                        <div class="col-sm-3" id="rentAmount" style="display: none;">
                            <div class="form-group">
                                <label class="floating-label" for="rent">Enter Rent Amount</label>
                                <input type="number" class="form-control" name="rent_amount" id="rent">
                            </div>
                        </div>

                        <!-- Gas Details -->
                        <div class="col-sm-3" id="gasDetails" style="display: none;">
                            <div class="form-group">
                                <label class="floating-label" for="gas">Enter Gas Details</label>
                                <input type="text" class="form-control" name="gas_details" id="gas">
                            </div>
                        </div>

                        <!-- Other Details -->
                        <div class="col-sm-3" id="otherDetails" style="display: none;">
                            <div class="form-group">
                                <label class="floating-label" for="other">Enter Other Details</label>
                                <input type="text" class="form-control" name="other_details" id="other">
                            </div>
                        </div>

                        <!-- Payment Amount -->
                        <div class="col-sm-3" id="paymentAmount" style="display: none;">
                            <div class="form-group">
                                <label class="floating-label" for="payment_amount">Enter Payment Amount</label>
                                <input type="number" class="form-control" name="payment_amount" id="payment_amount">
                            </div>
                        </div>

                        <!-- Payment Mode -->
                        <div class="col-sm-3" id="paymentMode" style="display: none;">
                            <div class="form-group">
                                <label class="floating-label" for="payment_mode">Select Payment Mode</label>
                                <select class="form-control" name="payment_mode" id="payment_mode">
                                    <option value="">Select Mode</option>
                                    <option value="Online">Online</option>
                                    <option value="Cash">Cash</option>
                                </select>
                            </div>
                        </div>

                        <!-- Payment Screenshot -->
                        <div class="col-sm-3" id="paymentScreenshot" style="display: none;">
                            <div class="form-group">
                                <label class="floating-label" for="payment_screenshot">Upload Payment Screenshot</label>
                                <input type="file" class="form-control" name="payment_screenshot" id="payment_screenshot">
                            </div>
                        </div>                        
                    </div><hr>
                    <button type="submit" id="saveButton" class="btn btn-primary float-right" disabled><i class="fa fa-check" aria-hidden="true"></i> Save Details</button>
                </form>
                

            </div>
        </div>
    </div>
    <div class="col-sm-12">
        <div class="card">
            <div class="card-header row">
                <h4><i class="fa-solid fa-list"></i> Expense List</h4>
            </div>
            <div class="card-body">
                <table id="example" class="display table table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th class="text-left">Expense Type</th>
                            <th class="text-left">Staff Name</th>
                            <th class="text-left">Amount</th>                            
                            <th class="text-left">Date</th>
                            <th class="text-left">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i=0; foreach ($expenses as $expense): $i++; ?>
                        <tr>
                            <td class="text-left"><?php echo $i; ?></td>
                            <td class="text-left"><?php echo html_escape($expense['expense_type']); ?></td>
                            <td class="text-left"><?php echo html_escape($expense['staff_name'] ?: 'N/A'); ?></td>
                            <td class="text-left"><?php echo html_escape($expense['expense_type'] === 'Rent' ? $expense['rent_amount'] : $expense['payment_amount']); ?></td>
                            <td class="text-left"><?php echo html_escape($expense['created_at']); ?></td>
                            <td>
                                <button class="text-white btn btn-info btn-sm" onclick="editExpense(<?php echo $expense['expense_id']; ?>)">
                                    <i class="fa-solid fa-pencil"></i> Edit
                                </button>
                                <button class="text-white btn btn-danger btn-sm" onclick="deleteExpense(<?php echo $expense['expense_id']; ?>)">
                                    <i class="fa-solid fa-trash"></i> Delete
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>    
    <!-- [ sample-page ] end -->
</div>



<?php $this->load->view('common/footer'); ?>

<script>
    $(document).ready(function() {
        $('#example').DataTable({
            dom: '<"top-section"lfB>rt<"bottom-section"ip>', // Positioning of the buttons
            buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
        });
    });
</script>
<script>
    const expenseType = document.getElementById("expense_type");
    const staffSelection = document.getElementById("staffSelection");
    const lightBillUpload = document.getElementById("lightBillUpload");
    const rentAmount = document.getElementById("rentAmount");
    const gasDetails = document.getElementById("gasDetails");
    const otherDetails = document.getElementById("otherDetails");
    const paymentAmount = document.getElementById("paymentAmount");
    const paymentMode = document.getElementById("paymentMode");
    const paymentScreenshot = document.getElementById("paymentScreenshot");
    const paymentModeDropdown = document.getElementById("payment_mode");
    const saveButton = document.getElementById("saveButton");

    expenseType.addEventListener("change", function () {
        const selectedValue = this.value;

        // Reset visibility
        staffSelection.style.display = "none";
        lightBillUpload.style.display = "none";
        rentAmount.style.display = "none";
        gasDetails.style.display = "none";
        otherDetails.style.display = "none";
        paymentAmount.style.display = "none";
        paymentMode.style.display = "none";
        paymentScreenshot.style.display = "none";

        // Display based on expense type
        if (selectedValue === "Staff Salary") {
            staffSelection.style.display = "block";
            paymentAmount.style.display = "block";
            paymentMode.style.display = "block";
        } else if (selectedValue === "Light Bill") {
            lightBillUpload.style.display = "block";
            paymentAmount.style.display = "block";
            paymentMode.style.display = "block";
        } else if (selectedValue === "Rent") {
            rentAmount.style.display = "block";
            paymentMode.style.display = "block";
        } else if (selectedValue === "Gas") {
            gasDetails.style.display = "block";
            paymentAmount.style.display = "block";
            paymentMode.style.display = "block";
        } else if (selectedValue === "Other") {
            otherDetails.style.display = "block";
            paymentAmount.style.display = "block";
            paymentMode.style.display = "block";
        }

        validateForm(); // Call validation
    });

    paymentModeDropdown.addEventListener("change", function () {
        if (this.value === "Online") {
            paymentScreenshot.style.display = "block";
        } else {
            paymentScreenshot.style.display = "none";
        }
        validateForm(); // Call validation
    });

    // Validate form fields
    function validateForm() {
        let isValid = true;

        // Check visible fields only
        const visibleFields = document.querySelectorAll(".form-group input, .form-group select");
        visibleFields.forEach((field) => {
            if (field.offsetParent !== null && !field.value.trim()) {
                isValid = false;
            }
        });

        // Enable or disable button
        saveButton.disabled = !isValid;
    }

    // Listen to input and change events on the entire form
    document.querySelectorAll(".form-group input, .form-group select").forEach((input) => {
        input.addEventListener("input", validateForm);
        input.addEventListener("change", validateForm);
    });

    // Reset form function
    function resetExpenseForm() {
        const expenseTypeField = document.getElementById('expense_type');
        if (expenseTypeField) expenseTypeField.value = '';
        const staffField = document.getElementById('staff');
        if (staffField) staffField.value = '';
        const rentField = document.getElementById('rent');
        if (rentField) rentField.value = '';
        const gasField = document.getElementById('gas');
        if (gasField) gasField.value = '';
        const otherField = document.getElementById('other');
        if (otherField) otherField.value = '';
        const paymentAmountField = document.getElementById('payment_amount');
        if (paymentAmountField) paymentAmountField.value = '';
        const paymentModeField = document.getElementById('payment_mode');
        if (paymentModeField) paymentModeField.value = '';
        const lightBillField = document.getElementById('lightBill');
        if (lightBillField) lightBillField.value = '';
        const paymentScreenshotField = document.getElementById('payment_screenshot');
        if (paymentScreenshotField) paymentScreenshotField.value = '';
        const expenseIdField = document.getElementById('expense_id');
        if (expenseIdField) expenseIdField.value = '';
        
        // Hide all conditional fields
        document.getElementById('staffSelection').style.display = 'none';
        document.getElementById('lightBillUpload').style.display = 'none';
        document.getElementById('rentAmount').style.display = 'none';
        document.getElementById('gasDetails').style.display = 'none';
        document.getElementById('otherDetails').style.display = 'none';
        document.getElementById('paymentAmount').style.display = 'none';
        document.getElementById('paymentMode').style.display = 'none';
        document.getElementById('paymentScreenshot').style.display = 'none';
        
        // Reset form title
        document.querySelector('.card-header h5').innerHTML = '<i class="fa-solid fa-indian-rupee-sign"></i> Add New Expense Entry';
        
        validateForm();
    }

    // Edit expense function
    function editExpense(expenseId) {
        // GET requests don't need CSRF token, use regular fetch
        fetch('<?= site_url('home/get_expense') ?>/' + expenseId, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            if (!response.ok) {
                return response.text().then(text => {
                    try {
                        const errorData = JSON.parse(text);
                        throw new Error(errorData.message || 'Server error: ' + response.status);
                    } catch (e) {
                        throw new Error('Server error: ' + response.status + ' - ' + response.statusText);
                    }
                });
            }
            
            const contentType = response.headers.get('content-type');
            if (!contentType || !contentType.includes('application/json')) {
                return response.text().then(text => {
                    console.error('Unexpected response type:', contentType);
                    console.error('Response text:', text.substring(0, 500));
                    throw new Error('Server returned non-JSON response. Check console for details.');
                });
            }
            
            return response.json();
        })
        .then(data => {
            console.log('Expense data received:', data);
            
            if (data.status === 'success' && data.data) {
                const expense = data.data;
                
                // Set expense ID
                const expenseIdField = document.getElementById('expense_id');
                if (expenseIdField) {
                    expenseIdField.value = expense.expense_id || '';
                } else {
                    console.warn('Expense ID field not found');
                }
                
                // Helper function to safely set field value
                function setFieldValue(fieldId, value) {
                    const field = document.getElementById(fieldId);
                    if (field) {
                        if (value !== null && value !== undefined && value !== '') {
                            field.value = value;
                        }
                        return true;
                    } else {
                        console.warn('Field not found:', fieldId);
                        return false;
                    }
                }
                
                // Set expense type first and trigger change to show relevant fields
                if (expense.expense_type) {
                    const expenseTypeField = document.getElementById('expense_type');
                    if (expenseTypeField) {
                        expenseTypeField.value = expense.expense_type;
                        // Trigger change event to show/hide fields
                        const changeEvent = new Event('change', { bubbles: true });
                        expenseTypeField.dispatchEvent(changeEvent);
                    }
                }
                
                // Set values based on expense type - wait for fields to appear
                setTimeout(() => {
                    if (expense.expense_type === 'Staff Salary') {
                        setFieldValue('staff', expense.staff_id); // Field ID is 'staff', not 'staff_id'
                        setFieldValue('payment_amount', expense.payment_amount);
                        if (setFieldValue('payment_mode', expense.payment_mode)) {
                            if (expense.payment_mode === 'Online') {
                                setTimeout(() => {
                                    const paymentModeField = document.getElementById('payment_mode');
                                    if (paymentModeField) {
                                        paymentModeField.dispatchEvent(new Event('change', { bubbles: true }));
                                    }
                                }, 100);
                            }
                        }
                    } else if (expense.expense_type === 'Light Bill') {
                        setFieldValue('payment_amount', expense.payment_amount);
                        if (setFieldValue('payment_mode', expense.payment_mode)) {
                            if (expense.payment_mode === 'Online') {
                                setTimeout(() => {
                                    const paymentModeField = document.getElementById('payment_mode');
                                    if (paymentModeField) {
                                        paymentModeField.dispatchEvent(new Event('change', { bubbles: true }));
                                    }
                                }, 100);
                            }
                        }
                    } else if (expense.expense_type === 'Rent') {
                        setFieldValue('rent', expense.rent_amount);
                        setFieldValue('payment_mode', expense.payment_mode);
                    } else if (expense.expense_type === 'Gas') {
                        setFieldValue('gas', expense.gas_details);
                        setFieldValue('payment_amount', expense.payment_amount);
                        if (setFieldValue('payment_mode', expense.payment_mode)) {
                            if (expense.payment_mode === 'Online') {
                                setTimeout(() => {
                                    const paymentModeField = document.getElementById('payment_mode');
                                    if (paymentModeField) {
                                        paymentModeField.dispatchEvent(new Event('change', { bubbles: true }));
                                    }
                                }, 100);
                            }
                        }
                    } else if (expense.expense_type === 'Other') {
                        setFieldValue('other', expense.other_details);
                        setFieldValue('payment_amount', expense.payment_amount);
                        if (setFieldValue('payment_mode', expense.payment_mode)) {
                            if (expense.payment_mode === 'Online') {
                                setTimeout(() => {
                                    const paymentModeField = document.getElementById('payment_mode');
                                    if (paymentModeField) {
                                        paymentModeField.dispatchEvent(new Event('change', { bubbles: true }));
                                    }
                                }, 100);
                            }
                        }
                    }
                    
                    // Change form title
                    const titleElement = document.querySelector('.card-header h5');
                    if (titleElement) {
                        titleElement.innerHTML = '<i class="fa-solid fa-indian-rupee-sign"></i> Edit Expense Entry';
                    }
                    
                    // Scroll to form
                    const headerElement = document.querySelector('.card-header');
                    if (headerElement) {
                        headerElement.scrollIntoView({ behavior: 'smooth' });
                    }
                    
                    validateForm();
                }, 400);
            } else {
                const errorMsg = data.message || 'No expense data found';
                console.error('Failed to load expense:', data);
                alert('Failed to load expense details: ' + errorMsg);
            }
        })
        .catch(error => {
            console.error('Error loading expense:', error);
            alert('Error loading expense details: ' + error.message);
        });
    }

    // Delete expense function
    function deleteExpense(expenseId) {
        Swal.fire({
            title: "Are you sure?",
            text: "This action cannot be undone!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: "Yes, delete it!",
            cancelButtonText: "Cancel",
        }).then((result) => {
            if (result.isConfirmed) {
                csrfFetch('<?= site_url('home/delete_expense') ?>/' + expenseId, {
                    method: 'POST'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        Swal.fire({
                            title: "Deleted!",
                            text: data.message,
                            icon: "success",
                            timer: 2000,
                            showConfirmButton: false,
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            title: "Error!",
                            text: data.message,
                            icon: "error",
                        });
                    }
                })
                .catch(error => {
                    console.error('Error deleting expense:', error);
                    Swal.fire({
                        title: "Error!",
                        text: "An error occurred while deleting the expense.",
                        icon: "error",
                    });
                });
            }
        });
    }
</script>
<script>
    $(document).ready(function() {
        // Hide success message after 3 seconds
        setTimeout(function() {
            $('#flashSuccess').fadeOut('slow');
        }, 2000);  // 3000 ms = 3 seconds

        // Hide error message after 3 seconds
        setTimeout(function() {
            $('#flashError').fadeOut('slow');
        }, 2000);  // 3000 ms = 3 seconds
    });
</script>
