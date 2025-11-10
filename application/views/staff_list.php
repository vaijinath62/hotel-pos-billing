<?php $this->load->view('common/header'); ?>

<br>
<div class="page-header">
    <div class="page-block">
        <div class="row align-items-center">
            <div class="col-md-12">
                <div class="page-header-title">
                    <h4 class="m-b-10"><i class="fa-solid fa-users"></i> Staff Details</h4>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <!-- [ sample-page ] start -->    
    <div class="col-sm-12">
        <div class="card">
            <div class="card-header row">
                <h4><i class="fa-solid fa-list"></i> Staff List</h4>
                <button class="btn btn-info btn-sm ml-5" style="color:white;" data-toggle="modal" data-target="#staffModal" onclick="resetForm()">
                    <i class="fa-solid fa-user-plus"></i> Add New Staff
                </button>
            </div>
            <div class="card-body">
                <table id="example" class="display table table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th class="text-left">Full Name</th>
                            <th class="text-left">Mobile</th>
                            <th class="text-left">Password</th>                
                            <th class="text-left">Department</th>
                            <th class="text-left">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i=0; foreach ($users as $user): $i++; ?>
                        <tr>
                            <td class="text-left"><?php echo $i; ?></td>
                            <td class="text-left"><?php echo html_escape($user['name']); ?></td>
                            <td class="text-left"><?php echo html_escape($user['mobile']); ?></td>
                            <td class="text-left"><?php echo html_escape($user['password']); ?></td>
                            <td class="text-left"><?php echo html_escape($user['department_name']); ?></td>
                            <td>
                                <button class="text-white btn btn-info btn-sm" onclick="editStaff(<?php echo htmlspecialchars(json_encode($user)); ?>)">
                                    <i class="fa-solid fa-pencil"></i> Edit
                                </button>
                                <button class="text-white btn btn-danger btn-sm" onclick="deleteStaff(<?php echo $user['user_id']; ?>)">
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

<!-- Add/Edit Staff Modal -->
<div class="modal fade" id="staffModal" tabindex="-1" role="dialog" aria-labelledby="staffModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <?php echo form_open('index.php/home/save_staff', array('id' => 'staffForm', 'method' => 'post')); ?>
                <div class="modal-header">
                    <h5 class="modal-title" id="staffModalLabel">Add New Staff</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="hidden" name="user_id" id="staff_id">
                        <input type="text" class="form-control" name="name" id="name" required>
                    </div>
                    <div class="form-group">
                        <label for="mobile">Mobile <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="mobile" id="mobile" 
                               pattern="[0-9]{10}" 
                               maxlength="10" 
                               placeholder="Enter 10-digit mobile number"
                               required>
                        <small class="form-text text-muted">Enter a valid 10-digit mobile number (e.g., 9876543210)</small>
                        <div class="invalid-feedback">Please enter a valid 10-digit mobile number.</div>
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="text" class="form-control" name="password" id="password" required>
                    </div>
                    <div class="form-group">
                        <label for="department_id">Department</label>
                        <select class="form-control" name="department_id" id="department_id" required>
                            <option value="">Select Department</option>
                            <?php foreach ($departments as $department): ?>
                                <option value="<?php echo $department['department_id']; ?>"><?php echo $department['name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Save</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</div>

<?php $this->load->view('common/footer'); ?>

<script>
    $(document).ready(function() {
        $('#example').DataTable({
            dom: '<"top-section"lfB>rt<"bottom-section"ip>', // Positioning of the buttons
            buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
        });
        
        // Reset form when modal is closed
        $('#staffModal').on('hidden.bs.modal', function () {
            resetForm();
        });
    });

    function resetForm() {
        $('#staffForm')[0].reset();
        $('#staff_id').val('');
        $('#password').attr('required', 'required');
        $('#password').attr('placeholder', '');
        $('#staffModalLabel').text('Add New Staff');
        // Clear validation classes
        $('#mobile, #name, #department_id').removeClass('is-invalid is-valid');
    }

    function editStaff(user) {
        console.log('Editing staff:', user); // Debug log
        
        // Reset form first
        $('#staffForm')[0].reset();
        $('#staff_id').val('');
        
        // Set modal title
        $('#staffModalLabel').text('Edit Staff');
        
        // Remove any disabled/readonly attributes to ensure fields are editable
        $('#name, #mobile, #password, #department_id').prop('disabled', false).prop('readonly', false).removeAttr('disabled').removeAttr('readonly');
        
        // Clear validation classes first
        $('#mobile, #name, #department_id').removeClass('is-invalid is-valid');
        
        // Set field values
        $('#staff_id').val(user.user_id || '');
        $('#name').val(user.name || '');
        $('#mobile').val(user.mobile || '');
        
        // Don't set password when editing - leave it empty (user can change it if needed)
        $('#password').val('');
        $('#password').attr('placeholder', 'Leave empty to keep current password');
        $('#password').removeAttr('required');
        
        // Set department
        $('#department_id').val(user.department_id || '');
        
        // Show modal and ensure values are set after it's fully displayed
        $('#staffModal').modal('show');
        
        // Double-check values after a small delay to ensure they're set
        setTimeout(function() {
            $('#staff_id').val(user.user_id || '');
            $('#name').val(user.name || '');
            $('#mobile').val(user.mobile || '');
            $('#password').val('');
            $('#department_id').val(user.department_id || '');
            // Ensure fields are not disabled
            $('#name, #mobile, #password, #department_id').prop('disabled', false).prop('readonly', false);
            
            // Validate mobile if it exists
            const mobile = $('#mobile').val();
            if (mobile && validateMobile(mobile)) {
                $('#mobile').addClass('is-valid');
            }
            
            // Debug: Log current field values
            console.log('Field values after setting:', {
                staff_id: $('#staff_id').val(),
                name: $('#name').val(),
                mobile: $('#mobile').val(),
                department_id: $('#department_id').val(),
                nameDisabled: $('#name').prop('disabled'),
                mobileDisabled: $('#mobile').prop('disabled')
            });
        }, 100);
    }

    function deleteStaff(user_id) {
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
                // Prepare data with CSRF token
                var deleteData = {
                    user_id: user_id
                };
                
                // Add CSRF token
                if (typeof csrfTokenValue !== 'undefined') {
                    deleteData.csrf_test_name = csrfTokenValue;
                }
                
                // Make an AJAX request to delete the staff
                $.ajax({
                    url: '<?= base_url("index.php/home/delete_staff"); ?>',
                    type: 'POST',
                    data: deleteData,
                    dataType: 'json',
                    success: function (response) {
                        console.log('Delete response:', response);
                        if (response.status === 'success' || response.success === true) {
                            Swal.fire({
                                title: "Deleted!",
                                text: response.message || 'Staff deleted successfully!',
                                icon: "success",
                                timer: 2000,
                                showConfirmButton: false,
                            }).then(() => {
                                location.reload(); // Reload to update the staff list
                            });
                        } else {
                            Swal.fire({
                                title: "Error!",
                                text: response.message || 'Failed to delete staff.',
                                icon: "error",
                            });
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error('Delete error:', error);
                        console.error('Response:', xhr.responseText);
                        
                        // Try to parse error response
                        let errorMsg = 'An unexpected error occurred: ' + error;
                        try {
                            const errorResponse = JSON.parse(xhr.responseText);
                            if (errorResponse.message) {
                                errorMsg = errorResponse.message;
                            }
                        } catch (e) {
                            if (xhr.responseText) {
                                console.error('Server response:', xhr.responseText.substring(0, 500));
                            }
                        }
                        
                        Swal.fire({
                            title: "Error!",
                            text: errorMsg,
                            icon: "error",
                        });
                    },
                });
            }
        });
    }



    // Validate mobile number format
    function validateMobile(mobile) {
        // Remove any non-digit characters
        mobile = mobile.replace(/[^0-9]/g, '');
        // Check if it's exactly 10 digits and starts with 6-9 (Indian mobile number pattern)
        return /^[6-9][0-9]{9}$/.test(mobile);
    }

    // Real-time mobile validation using event delegation (works even if modal is not yet in DOM)
    $(document).on('input', '#mobile', function() {
        const mobile = $(this).val().replace(/[^0-9]/g, '');
        $(this).val(mobile); // Remove non-digit characters as user types
        
        if (mobile.length > 0) {
            if (validateMobile(mobile)) {
                $(this).removeClass('is-invalid').addClass('is-valid');
            } else {
                $(this).removeClass('is-valid').addClass('is-invalid');
            }
        } else {
            $(this).removeClass('is-invalid is-valid');
        }
    });

    $(document).on('submit', '#staffForm', function (e) {
        e.preventDefault();
        e.stopPropagation();
        
        // Validate mobile number before submission
        const mobile = $('#mobile').val().trim();
        if (!mobile || !validateMobile(mobile)) {
            Swal.fire({
                title: "Validation Error!",
                text: "Please enter a valid 10-digit mobile number starting with 6-9.",
                icon: "error",
            });
            $('#mobile').focus().addClass('is-invalid');
            return false;
        }
        
        // Clear any validation classes
        $('#mobile').removeClass('is-invalid');
        
        // Get form data and ensure CSRF token is included
        var formData = $(this).serialize();
        
        // If CSRF token is not in the form (fallback), add it manually
        if (typeof csrfTokenValue !== 'undefined' && formData.indexOf('csrf_test_name') === -1) {
            formData += '&csrf_test_name=' + encodeURIComponent(csrfTokenValue);
        }
        
        // Disable submit button to prevent double submission
        var $submitBtn = $(this).find('button[type="submit"]');
        $submitBtn.prop('disabled', true).text('Saving...');
        
        console.log('Submitting form data:', formData);
        $.ajax({
            url: '<?= base_url('index.php/home/save_staff'); ?>',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function (response) {
                console.log('Response received:', response); // Log the response for debugging
                
                // Re-enable submit button
                $submitBtn.prop('disabled', false).text('Save');
                
                if (response && response.success === true) {
                    // Close modal function
                    function closeModal() {
                        var $modal = $('#staffModal');
                        
                        // Try Bootstrap modal method first
                        if (typeof $modal.modal === 'function') {
                            try {
                                $modal.modal('hide');
                            } catch(e) {
                                console.warn('Bootstrap modal hide failed:', e);
                            }
                        }
                        
                        // Force close by removing classes and backdrop
                        $modal.removeClass('show');
                        $modal.css({
                            'display': 'none',
                            'padding-right': ''
                        });
                        $modal.attr('aria-hidden', 'true');
                        $('body').removeClass('modal-open').css('padding-right', '');
                        $('.modal-backdrop').remove();
                        
                        // Reset form
                        resetForm();
                    }
                    
                    // Close modal immediately
                    closeModal();
                    
                    // Show success message
                    Swal.fire({
                        title: "Success!",
                        text: response.message || 'Staff saved successfully!',
                        icon: "success",
                        timer: 2000,
                        showConfirmButton: false,
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        title: "Error!",
                        text: (response && response.message) ? response.message : 'Failed to save staff.',
                        icon: "error",
                    });
                }
            },
            error: function (xhr, status, error) {
                console.error('AJAX Error:', error);
                console.error('Status:', status);
                console.error('Response:', xhr.responseText);
                
                // Re-enable submit button
                $submitBtn.prop('disabled', false).text('Save');
                
                // Try to parse error response
                let errorMsg = 'An unexpected error occurred: ' + error;
                try {
                    const errorResponse = JSON.parse(xhr.responseText);
                    if (errorResponse.message) {
                        errorMsg = errorResponse.message;
                    }
                } catch (e) {
                    // Not JSON, show raw response if available
                    if (xhr.responseText) {
                        errorMsg = 'Server error. Please check console for details.';
                        console.error('Server response:', xhr.responseText.substring(0, 500));
                    }
                }
                
                Swal.fire({
                    title: "Error!",
                    text: errorMsg,
                    icon: "error",
                });
            }
        });
        
        return false; // Prevent default form submission
    });


</script>
