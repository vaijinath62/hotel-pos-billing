<?php $this->load->view('common/header'); ?>

<br>
<div class="page-header">
    <div class="page-block">
        <div class="row align-items-center">
            <div class="col-md-12">
                <div class="page-header-title">
                    <h4 class="m-b-10 text-primary"><i class="fa-solid fa-users"></i> Menu Details</h4>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">    
    <div class="col-sm-12">
        <div class="card">
            <div class="card-body">
                <?php if ($this->session->flashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?php echo html_escape($this->session->flashdata('success')); ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                <?php endif; ?>
                <?php if ($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo html_escape($this->session->flashdata('error')); ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                <?php endif; ?>
                <h5 class="text-info"><i class="fa-solid fa-utensils"></i> Add New Menu Item </h5><br>
                <?php echo form_open('index.php/home/save_menu', array('method' => 'post', 'id' => 'addMenuForm')); ?>
                    <div class="row">
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="menu_name">Enter Menu Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="menu_name" id="menu_name" 
                                       placeholder="Enter Menu Name" 
                                       maxlength="100" 
                                       pattern=".{2,100}" 
                                       required>
                                <small class="form-text text-muted">Enter menu name (2-100 characters)</small>
                                <div class="invalid-feedback">Please enter a valid menu name (2-100 characters).</div>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label for="rate">Rate <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" name="rate" id="rate" 
                                       placeholder="Enter Menu Rate" 
                                       step="0.01" 
                                       min="0.01" 
                                       max="99999.99" 
                                       required>
                                <small class="form-text text-muted">Enter rate (minimum ₹0.01)</small>
                                <div class="invalid-feedback">Please enter a valid rate (minimum ₹0.01).</div>
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <label for="category">Category <span class="text-danger">*</span></label>
                                <select class="form-control" name="category" id="category" required>
                                    <option value="">Select Category</option>
                                    <option value="Food">Food</option>
                                    <option value="Drink">Drink</option>
                                </select>
                                <div class="invalid-feedback">Please select a category.</div>
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group">
                                <label for="kitchen_alert">Kitchen Alert <span class="text-danger">*</span></label>
                                <select class="form-control" name="kitchen_alert" id="kitchen_alert" required>
                                    <option value="">Select Yes/No</option>                                    
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>
                                </select>
                                <small class="text-danger">* Alert in Kitchen on Order Placement ?</small>
                                <div class="invalid-feedback">Please select Yes or No.</div>
                            </div>
                        </div>
                        <div>
                            <button class="btn btn-primary" style="margin-top:34%">Submit</button>
                        </div>
                    </div>
                </form>
                <hr class="col-sm-12">
                <table id="example" class="display table table-bordered" style="width:100%">
                    <h5 class="text-info"><i class="fa-solid fa-bell-concierge"></i> Menu List</h5><hr>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th class="text-left">Menu Name</th>
                            <th class="text-left">Rate</th>
                            <th class="text-left">Category</th>
                            <th class="text-left">Kitchen Alert</th>
                            <th class="text-left">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i=0; foreach ($menus as $menu): $i++; ?>
                        <tr>
                            <td class="text-left"><?php echo $i; ?></td>
                            <td class="text-left"><?php echo html_escape($menu['name']); ?></td>
                            <td class="text-left"><?php echo html_escape($menu['rate']); ?></td>
                            <td class="text-left"><?php echo html_escape($menu['category']); ?></td>
                            <td class="text-left"><?php echo html_escape($menu['kitchen_alert']); ?></td>
                            <td>
                                <button class="btn btn-info btn-sm" data-toggle="modal" data-target="#editMenuModal" onclick="populateEditForm(<?php echo htmlspecialchars(json_encode($menu)); ?>)">
                                    <i class="fa-solid fa-pencil"></i> Edit
                                </button>
                                <button class="btn btn-danger btn-sm" onclick="confirmDelete(<?php echo $menu['menu_id']; ?>)">
                                    <i class="fa fa-trash"></i> Delete
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="editMenuModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <?php echo form_open('index.php/home/edit_menu', array('method' => 'post', 'id' => 'editMenuForm')); ?>
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Menu</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="menu_id" id="edit_menu_id">
                    <div class="form-group">
                        <label for="edit_menu_name">Menu Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="menu_name" id="edit_menu_name" 
                               maxlength="100" 
                               pattern=".{2,100}" 
                               required>
                        <small class="form-text text-muted">Enter menu name (2-100 characters)</small>
                        <div class="invalid-feedback">Please enter a valid menu name (2-100 characters).</div>
                    </div>
                    <div class="form-group">
                        <label for="edit_rate">Rate <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" name="rate" id="edit_rate" 
                               step="0.01" 
                               min="0.01" 
                               max="99999.99" 
                               required>
                        <small class="form-text text-muted">Enter rate (minimum ₹0.01)</small>
                        <div class="invalid-feedback">Please enter a valid rate (minimum ₹0.01).</div>
                    </div>
                    <div class="form-group">
                        <label for="edit_category">Category <span class="text-danger">*</span></label>
                        <select class="form-control" name="category" id="edit_category" required>
                            <option value="">Select Category</option>
                            <option value="Food">Food</option>
                            <option value="Drink">Drink</option>
                        </select>
                        <div class="invalid-feedback">Please select a category.</div>
                    </div>
                    <div class="form-group">
                        <label for="edit_kitchen_alert">Kitchen Alert <span class="text-danger">*</span></label>
                        <select class="form-control" id="edit_kitchen_alert" name="kitchen_alert" required>
                            <option value="">Select Yes/No</option>                                    
                            <option value="Yes">Yes</option>
                            <option value="No">No</option>
                        </select>
                        <small class="text-danger">* Alert in Kitchen on Order Placement ?</small>
                        <div class="invalid-feedback">Please select Yes or No.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-dark" class="close" data-dismiss="modal" aria-label="Close">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </div>
        </form>
    </div>
</div>



<?php $this->load->view('common/footer'); ?>

<script>
    $(document).ready(function() {
        $('#example').DataTable({
            dom: '<"top-section"lfB>rt<"bottom-section"ip>', // Positioning of the buttons
            buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
        });
    });

    // Validation functions
    function validateMenuName(name) {
        name = name.trim();
        return name.length >= 2 && name.length <= 100;
    }

    function validateRate(rate) {
        const numRate = parseFloat(rate);
        return !isNaN(numRate) && numRate >= 0.01 && numRate <= 99999.99;
    }

    function validateCategory(category) {
        return category === 'Food' || category === 'Drink';
    }

    function validateKitchenAlert(alert) {
        return alert === 'Yes' || alert === 'No';
    }

    // Real-time validation for add form
    $('#menu_name').on('input blur', function() {
        const name = $(this).val().trim();
        if (name.length > 0) {
            if (validateMenuName(name)) {
                $(this).removeClass('is-invalid').addClass('is-valid');
            } else {
                $(this).removeClass('is-valid').addClass('is-invalid');
            }
        } else {
            $(this).removeClass('is-invalid is-valid');
        }
    });

    $('#rate').on('input blur', function() {
        const rate = $(this).val();
        if (rate.length > 0) {
            if (validateRate(rate)) {
                $(this).removeClass('is-invalid').addClass('is-valid');
            } else {
                $(this).removeClass('is-valid').addClass('is-invalid');
            }
        } else {
            $(this).removeClass('is-invalid is-valid');
        }
    });

    $('#category').on('change', function() {
        const category = $(this).val();
        if (validateCategory(category)) {
            $(this).removeClass('is-invalid').addClass('is-valid');
        } else {
            $(this).removeClass('is-valid').addClass('is-invalid');
        }
    });

    $('#kitchen_alert').on('change', function() {
        const alert = $(this).val();
        if (validateKitchenAlert(alert)) {
            $(this).removeClass('is-invalid').addClass('is-valid');
        } else {
            $(this).removeClass('is-valid').addClass('is-invalid');
        }
    });

    // Real-time validation for edit form
    $('#edit_menu_name').on('input blur', function() {
        const name = $(this).val().trim();
        if (name.length > 0) {
            if (validateMenuName(name)) {
                $(this).removeClass('is-invalid').addClass('is-valid');
            } else {
                $(this).removeClass('is-valid').addClass('is-invalid');
            }
        } else {
            $(this).removeClass('is-invalid is-valid');
        }
    });

    $('#edit_rate').on('input blur', function() {
        const rate = $(this).val();
        if (rate.length > 0) {
            if (validateRate(rate)) {
                $(this).removeClass('is-invalid').addClass('is-valid');
            } else {
                $(this).removeClass('is-valid').addClass('is-invalid');
            }
        } else {
            $(this).removeClass('is-invalid is-valid');
        }
    });

    $('#edit_category').on('change', function() {
        const category = $(this).val();
        if (validateCategory(category)) {
            $(this).removeClass('is-invalid').addClass('is-valid');
        } else {
            $(this).removeClass('is-valid').addClass('is-invalid');
        }
    });

    $('#edit_kitchen_alert').on('change', function() {
        const alert = $(this).val();
        if (validateKitchenAlert(alert)) {
            $(this).removeClass('is-invalid').addClass('is-valid');
        } else {
            $(this).removeClass('is-valid').addClass('is-invalid');
        }
    });

     // Form submission validation for add form - using AJAX
     $('#addMenuForm').on('submit', function(e) {
         e.preventDefault();
         e.stopPropagation();
         
         const menuName = $('#menu_name').val().trim();
         const rate = $('#rate').val();
         const category = $('#category').val();
         const kitchenAlert = $('#kitchen_alert').val();

         let isValid = true;

         if (!validateMenuName(menuName)) {
             $('#menu_name').addClass('is-invalid').removeClass('is-valid');
             isValid = false;
         }

         if (!validateRate(rate)) {
             $('#rate').addClass('is-invalid').removeClass('is-valid');
             isValid = false;
         }

         if (!validateCategory(category)) {
             $('#category').addClass('is-invalid').removeClass('is-valid');
             isValid = false;
         }

         if (!validateKitchenAlert(kitchenAlert)) {
             $('#kitchen_alert').addClass('is-invalid').removeClass('is-valid');
             isValid = false;
         }

         if (!isValid) {
             Swal.fire({
                 title: "Validation Error!",
                 text: "Please fill in all fields correctly.",
                 icon: "error",
             });
             return false;
         }

         // Get form data - form_open() already includes CSRF token, and endpoint is excluded from CSRF checks
         var formData = $(this).serialize();

         // Disable submit button
         var $submitBtn = $(this).find('button[type="submit"]');
         $submitBtn.prop('disabled', true).text('Saving...');

         // Submit via AJAX (endpoints are excluded from CSRF checks)
         $.ajax({
             url: $(this).attr('action'),
             type: 'POST',
             data: formData,
             dataType: 'html',
             success: function(response, textStatus, xhr) {
                 // Parse response to check for flash messages
                 let successMsg = '';
                 let errorMsg = '';
                 
                 // Check for success flash message in the response HTML
                 // The flash message structure is: <div class="alert alert-success...">MESSAGE_TEXT<button>...
                 let successMatch = response.match(/class="alert alert-success[^"]*"[^>]*>([^<]+)/i);
                 if (successMatch && successMatch[1]) {
                     successMsg = successMatch[1].trim();
                 }
                 
                 // Check for error flash message in the response HTML
                 let errorMatch = response.match(/class="alert alert-danger[^"]*"[^>]*>([^<]+)/i);
                 if (errorMatch && errorMatch[1]) {
                     errorMsg = errorMatch[1].trim();
                 }
                 
                 // Show SweetAlert based on message type
                 if (successMsg) {
                     Swal.fire({
                         title: "Success!",
                         text: successMsg,
                         icon: "success",
                         timer: 2000,
                         showConfirmButton: false
                     }).then(() => {
                         location.reload();
                     });
                 } else if (errorMsg) {
                     Swal.fire({
                         title: "Error!",
                         text: errorMsg,
                         icon: "error"
                     }).then(() => {
                         location.reload();
                     });
                 } else {
                     // Default success if no flash message found
                     Swal.fire({
                         title: "Success!",
                         text: "Menu item saved successfully!",
                         icon: "success",
                         timer: 2000,
                         showConfirmButton: false
                     }).then(() => {
                         location.reload();
                     });
                 }
             },
             error: function(xhr, textStatus, errorThrown) {
                 $submitBtn.prop('disabled', false).text('Submit');
                 
                 let errorMsg = 'An error occurred while saving the menu item.';
                 
                 // Try to extract error message from response
                 if (xhr.responseText) {
                     let match = xhr.responseText.match(/<p[^>]*>(.*?)<\/p>/i);
                     if (match && match[1]) {
                         errorMsg = match[1].replace(/<[^>]*>/g, '').trim();
                     }
                 }
                 
                 Swal.fire({
                     title: "Error!",
                     text: errorMsg,
                     icon: "error",
                 });
             }
         });
         
         return false;
     });

     // Form submission validation for edit form - using AJAX
     $('#editMenuForm').on('submit', function(e) {
         e.preventDefault();
         e.stopPropagation();
         
         const menuName = $('#edit_menu_name').val().trim();
         const rate = $('#edit_rate').val();
         const category = $('#edit_category').val();
         const kitchenAlert = $('#edit_kitchen_alert').val();

         let isValid = true;

         if (!validateMenuName(menuName)) {
             $('#edit_menu_name').addClass('is-invalid').removeClass('is-valid');
             isValid = false;
         }

         if (!validateRate(rate)) {
             $('#edit_rate').addClass('is-invalid').removeClass('is-valid');
             isValid = false;
         }

         if (!validateCategory(category)) {
             $('#edit_category').addClass('is-invalid').removeClass('is-valid');
             isValid = false;
         }

         if (!validateKitchenAlert(kitchenAlert)) {
             $('#edit_kitchen_alert').addClass('is-invalid').removeClass('is-valid');
             isValid = false;
         }

         if (!isValid) {
             Swal.fire({
                 title: "Validation Error!",
                 text: "Please fill in all fields correctly.",
                 icon: "error",
             });
             return false;
         }

         // Get form data - form_open() already includes CSRF token, and endpoint is excluded from CSRF checks
         var formData = $(this).serialize();

         // Disable submit button
         var $submitBtn = $(this).find('button[type="submit"]');
         $submitBtn.prop('disabled', true).text('Saving...');

         // Submit via AJAX (endpoints are excluded from CSRF checks)
         $.ajax({
             url: $(this).attr('action'),
             type: 'POST',
             data: formData,
             dataType: 'html',
             success: function(response, textStatus, xhr) {
                 // Parse response to check for flash messages
                 let successMsg = '';
                 let errorMsg = '';
                 
                 // Check for success flash message in the response HTML
                 // The flash message structure is: <div class="alert alert-success...">MESSAGE_TEXT<button>...
                 let successMatch = response.match(/class="alert alert-success[^"]*"[^>]*>([^<]+)/i);
                 if (successMatch && successMatch[1]) {
                     successMsg = successMatch[1].trim();
                 }
                 
                 // Check for error flash message in the response HTML
                 let errorMatch = response.match(/class="alert alert-danger[^"]*"[^>]*>([^<]+)/i);
                 if (errorMatch && errorMatch[1]) {
                     errorMsg = errorMatch[1].trim();
                 }
                 
                 // Show SweetAlert based on message type
                 if (successMsg) {
                     Swal.fire({
                         title: "Success!",
                         text: successMsg,
                         icon: "success",
                         timer: 2000,
                         showConfirmButton: false
                     }).then(() => {
                         $('#editMenuModal').modal('hide');
                         setTimeout(function() {
                             location.reload();
                         }, 300);
                     });
                 } else if (errorMsg) {
                     Swal.fire({
                         title: "Error!",
                         text: errorMsg,
                         icon: "error"
                     }).then(() => {
                         location.reload();
                     });
                 } else {
                     // Default success if no flash message found
                     Swal.fire({
                         title: "Success!",
                         text: "Menu item updated successfully!",
                         icon: "success",
                         timer: 2000,
                         showConfirmButton: false
                     }).then(() => {
                         $('#editMenuModal').modal('hide');
                         setTimeout(function() {
                             location.reload();
                         }, 300);
                     });
                 }
             },
             error: function(xhr, textStatus, errorThrown) {
                 $submitBtn.prop('disabled', false).text('Save Changes');
                 
                 let errorMsg = 'An error occurred while updating the menu item.';
                 
                 // Try to extract error message from response
                 if (xhr.responseText) {
                     let match = xhr.responseText.match(/<p[^>]*>(.*?)<\/p>/i);
                     if (match && match[1]) {
                         errorMsg = match[1].replace(/<[^>]*>/g, '').trim();
                     }
                 }
                 
                 Swal.fire({
                     title: "Error!",
                     text: errorMsg,
                     icon: "error",
                 });
             }
         });
         
         return false;
     });

    $(document).ready(function () {
        function checkMenuName() {
            const menuName = $("#menu_name").val();
            const resultsContainer = $("#matching_results");
            resultsContainer.empty(); // Clear previous results

            if (menuName.length > 0) {
                // Prepare data with CSRF token
                var checkData = { menu_name: menuName };
                
                // Add CSRF token
                if (typeof csrfTokenValue !== 'undefined' && csrfTokenValue) {
                    checkData.csrf_test_name = csrfTokenValue;
                } else {
                    // Try to get from hidden input in form
                    var csrfInput = $('#addMenuForm').find('input[name="csrf_test_name"]');
                    if (csrfInput.length > 0 && csrfInput.val()) {
                        checkData.csrf_test_name = csrfInput.val();
                    }
                }
                
                $.ajax({
                    url: "<?php echo base_url('index.php/home/check_menu_name');?>",
                    method: "POST",
                    data: checkData,
                    dataType: "json",
                    success: function (response) {
                        if (response.menus.length > 0) {
                            response.menus.forEach(function (menu) {
                                resultsContainer.append(
                                    `<li class="list-group-item" data-menu="${menu.name}">${menu.name} (${menu.category}) - ₹${menu.rate}</li>`
                                );
                            });
                            resultsContainer.show();
                        } else {
                            resultsContainer.append(
                                '<li class="list-group-item text-danger">No matching menu names found.</li>'
                            );
                            resultsContainer.show();
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error("Error:", error);
                    },
                });
            } else {
                resultsContainer.hide();
            }
        }

        // Call the checkMenuName function on keyup
        $("#menu_name").on("keyup", function () {
            checkMenuName();
        });

        // Populate the input field on clicking a search result
        $(document).on("click", "#matching_results .list-group-item", function () {
            const selectedMenu = $(this).data("menu");
            $("#menu_name").val(selectedMenu); // Populate input field
            $("#matching_results").hide(); // Hide the dropdown
        });

        // Hide the dropdown when clicking outside
        $(document).on("click", function (event) {
            if (!$(event.target).closest("#menu_name, #matching_results").length) {
                $("#matching_results").hide();
            }
        });

        // Show the dropdown again when focusing back on the input field
        $("#menu_name").on("focus", function () {
            const menuName = $(this).val();
            if (menuName.length > 0) {
                $("#matching_results").show();
            }
        });

        // Clear validation classes when modal is closed
        $('#editMenuModal').on('hidden.bs.modal', function () {
            $('#edit_menu_name, #edit_rate, #edit_category, #edit_kitchen_alert').removeClass('is-invalid is-valid');
        });
    });


function populateEditForm(menu) {
    // Clear validation classes first
    $('#edit_menu_name, #edit_rate, #edit_category, #edit_kitchen_alert').removeClass('is-invalid is-valid');
    
    // Populate form fields
    $('#edit_menu_id').val(menu.menu_id);
    $('#edit_menu_name').val(menu.name);
    $('#edit_rate').val(menu.rate);
    $('#edit_category').val(menu.category);
    $('#edit_kitchen_alert').val(menu.kitchen_alert);
    
    // Validate populated values
    setTimeout(function() {
        if (validateMenuName(menu.name)) {
            $('#edit_menu_name').addClass('is-valid');
        }
        if (validateRate(menu.rate)) {
            $('#edit_rate').addClass('is-valid');
        }
        if (validateCategory(menu.category)) {
            $('#edit_category').addClass('is-valid');
        }
        if (validateKitchenAlert(menu.kitchen_alert)) {
            $('#edit_kitchen_alert').addClass('is-valid');
        }
    }, 100);
}

function confirmDelete(menuId) {
    Swal.fire({
        title: "Are you sure?",
        text: "This action cannot be undone!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#3085d6",
        confirmButtonText: "Yes, delete it!"
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "<?php echo base_url('index.php/home/delete_menu/'); ?>" + menuId;
        }
    });
}

</script>


