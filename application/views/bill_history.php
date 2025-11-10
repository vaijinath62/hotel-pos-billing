<?php $this->load->view('common/header'); ?>

<br>
<div class="page-header">
    <div class="page-block">
        <div class="row align-items-center">
            <div class="col-md-12">
                <div class="page-header-title">
                    <h4 class="m-b-10 text-primary"><i class="fa-solid fa-clock-rotate-left"></i> Bill History</h4>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">    
    <div class="col-sm-12">
        <div class="card">
            <div class="card-body">
                <table id="example" class="display table table-bordered" style="width:100%">
                    <h5 class="text-info"><i class="fa-solid fa-list"></i> Bill List</h5><hr>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th class="text-left">Bill No.</th>
                            <th class="text-left">Table Name</th>
                            <th class="text-left">Total</th>
                            <th class="text-left">Time</th>
                            <th class="text-left">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i=0; foreach ($bills as $bill): $i++; ?>
                        <tr>
                            <td class="text-left"><?php echo $i; ?></td>
                            <td class="text-left"><?php echo $bill['bill_no']; ?></td>
                            <td class="text-left"><?php echo $bill['table_name'].' - '.$bill['table_category']; ?></td>
                            <td class="text-left"><?php echo $bill['total_amount']; ?></td>
                            <td class="text-left"><?php $timestamp = strtotime($bill['created_at']); $formattedDate = date('M d, Y h:i A', $timestamp); echo $formattedDate; ?></td>

                            <td>
                                <button class="btn btn-primary btn-sm btn-view-bill" data-bill-no="<?php echo $bill['bill_no']; ?>">
                                    <i class="fa-solid fa-eye"></i> View
                                </button>
                                <button class="btn btn-warning btn-sm btn-edit-bill" data-bill-no="<?php echo $bill['bill_no']; ?>">
                                    <i class="fa-solid fa-pen-to-square"></i> Edit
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

<div class="modal fade" id="billDetailsModal" tabindex="-1" role="dialog" aria-labelledby="billDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document" style="max-width: 95%; margin: 20px auto;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-primary" id="billDetailsModalLabel">
                    <i class="fa-solid fa-list"></i> Bill Details
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="max-height: 70vh; overflow-y: auto; overflow-x: auto;">
                <div id="thermalPrintContent">
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm" style="margin-bottom: 0;">
                            <thead class="thead-light">
                                <tr>
                                    <th style="min-width: 50px;">#</th>
                                    <th style="min-width: 120px;">Bill Number</th>
                                    <th style="min-width: 150px;">Table</th>
                                    <th style="min-width: 200px;">Menu Name</th>
                                    <th style="min-width: 100px;">Rate</th>
                                    <th style="min-width: 80px;">Quantity</th>
                                    <th style="min-width: 100px;">Total</th>
                                    <th style="min-width: 150px;">Date</th>
                                </tr>
                            </thead>
                            <tbody id="billDetailsTable">
                                <!-- Dynamic content will be inserted here -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-success" id="printBillButton">
                    <i class="fa-solid fa-print"></i> Print
                </button>
            </div>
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
    });

    // Store bill details globally for printing
    let currentBillDetails = null;
    
    $(document).ready(function () {
        // Handle View Button Click (delegated to support DataTables pagination)
        $(document).on('click', '.btn-view-bill', function (e) {
            e.preventDefault();
            e.stopPropagation();
            
            let billNo = $(this).data('bill-no'); // Get bill_no from button data

            // Prepare data with CSRF token
            var requestData = { bill_no: billNo };
            
            // Add CSRF token if available
            if (typeof csrfTokenValue !== 'undefined' && csrfTokenValue) {
                requestData.csrf_test_name = csrfTokenValue;
            }

            // Make an AJAX call to fetch bill details
            $.ajax({
                url: '<?= base_url("index.php/home/getBillDetails"); ?>', // Controller method to fetch bill details
                method: 'POST',
                data: requestData,
                dataType: 'json',
                success: function (response) {
                    if (response.status === 'success') {
                        let billDetails = response.data;
                        
                        // Store bill details for printing
                        currentBillDetails = billDetails;
                        
                        // Clear the table content
                        $('#billDetailsTable').empty();

                        // Populate the table with bill details
                        billDetails.forEach((item, index) => {

                            const formatDate = (dateString) => {
                                const date = new Date(dateString);
                                const options = { month: 'short', day: 'numeric', year: 'numeric', hour: '2-digit', minute: '2-digit', hour12: true };
                                return date.toLocaleString('en-US', options);
                            };
                            const date = item.created_at;
                            const formattedDate = formatDate(date);

                            $('#billDetailsTable').append(`
                                <tr>
                                    <td style="white-space: nowrap;">${index + 1}</td>
                                    <td style="white-space: nowrap;">${item.bill_no || ''}</td>
                                    <td style="white-space: nowrap;">${(item.table_name || '') + ' - ' + (item.table_category || '')}</td>
                                    <td>${item.menu_name || ''}</td>
                                    <td style="white-space: nowrap; text-align: right;">₹${parseFloat(item.menu_rate || 0).toFixed(2)}</td>
                                    <td style="white-space: nowrap; text-align: center;">${item.quantity || 0}</td>
                                    <td style="white-space: nowrap; text-align: right;">₹${(parseFloat(item.menu_rate || 0) * parseFloat(item.quantity || 0)).toFixed(2)}</td>
                                    <td style="white-space: nowrap;">${formattedDate}</td>
                                </tr>
                            `);
                        });

                        // Show the modal
                        $('#billDetailsModal').modal('show');
                    } else {
                        Swal.fire({
                            title: "Error!",
                            text: response.message || 'Failed to fetch bill details!',
                            icon: "error"
                        });
                    }
                },
                error: function (xhr, textStatus, errorThrown) {
                    console.error('AJAX Error:', textStatus, errorThrown);
                    console.error('Response:', xhr.responseText);
                    
                    let errorMsg = 'An error occurred while fetching bill details.';
                    
                    // Check if it's a CSRF error
                    if (xhr.status === 403) {
                        errorMsg = 'Security token validation failed. Please refresh the page and try again.';
                        Swal.fire({
                            title: "Security Error!",
                            text: errorMsg,
                            icon: "warning",
                            confirmButtonText: "Refresh Page"
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            title: "Error!",
                            text: errorMsg,
                            icon: "error"
                        });
                    }
                }
            });
            
            return false;
        });
    });


    $(document).ready(function () {
        // Handle Edit Button Click (delegated to support DataTables pagination)
        $(document).on('click', '.btn-edit-bill', function (e) {
            e.preventDefault();
            e.stopPropagation();
            
            let billNo = $(this).data('bill-no');

            // Prepare data with CSRF token
            var requestData = { bill_no: billNo };
            
            // Add CSRF token if available
            if (typeof csrfTokenValue !== 'undefined' && csrfTokenValue) {
                requestData.csrf_test_name = csrfTokenValue;
            }

            $.ajax({
                url: '<?= base_url("index.php/home/getBillDetails"); ?>',
                method: 'POST',
                data: requestData,
                dataType: 'json',
                success: function (response) {
                    if (response.status === 'success') {
                        const billDetails = response.data;
                        $('#editBillNumber').text(billNo);
                        const tbody = $('#editBillDetailsTable');
                        tbody.empty();

                        billDetails.forEach((item, index) => {
                            const row = `
                                <tr data-bill-id="${item.bill_id}">
                                    <td>${index + 1}</td>
                                    <td>${item.menu_name}</td>
                                    <td>${Number(item.menu_rate).toFixed(2)}</td>
                                    <td>
                                        <div class="input-group input-group-sm" style="width:120px;">
                                            <div class="input-group-prepend">
                                                <button class="btn btn-outline-secondary btn-qty-minus" type="button"><i class="fa-solid fa-minus"></i></button>
                                            </div>
                                            <input type="number" min="1" class="form-control form-control-sm qty-input text-center" value="${item.quantity}">
                                            <div class="input-group-append">
                                                <button class="btn btn-outline-secondary btn-qty-plus" type="button"><i class="fa-solid fa-plus"></i></button>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="line-total">${(Number(item.menu_rate) * Number(item.quantity)).toFixed(2)}</td>
                                    <td>
                                        <button type="button" class="btn btn-danger btn-sm btn-remove-line"><i class="fa-solid fa-trash"></i></button>
                                    </td>
                                </tr>
                            `;
                            tbody.append(row);
                        });

                        // Prevent duplicate bindings across multiple opens
                        tbody.off('input', '.qty-input');
                        tbody.off('click', '.btn-remove-line');
                        tbody.off('click', '.btn-qty-minus');
                        tbody.off('click', '.btn-qty-plus');

                        // Recalc on qty change
                        tbody.on('input', '.qty-input', function () {
                            const tr = $(this).closest('tr');
                            const rate = parseFloat(tr.find('td').eq(2).text());
                            const qty = Math.max(1, parseInt($(this).val() || '1'));
                            $(this).val(qty);
                            tr.find('.line-total').text((rate * qty).toFixed(2));
                            updateEditGrandTotal();
                        });

                        // +/- buttons
                        tbody.on('click', '.btn-qty-minus', function () {
                            const input = $(this).closest('.input-group').find('.qty-input');
                            let val = parseInt(input.val() || '1');
                            val = Math.max(1, val - 1);
                            input.val(val).trigger('input');
                        });
                        tbody.on('click', '.btn-qty-plus', function () {
                            const input = $(this).closest('.input-group').find('.qty-input');
                            let val = parseInt(input.val() || '1');
                            val = val + 1;
                            input.val(val).trigger('input');
                        });

                        // Remove line (soft-delete marking in UI)
                        tbody.on('click', '.btn-remove-line', function () {
                            $(this).closest('tr').toggleClass('to-delete');
                            const btn = $(this);
                            if ($(this).closest('tr').hasClass('to-delete')) {
                                btn.removeClass('btn-danger').addClass('btn-secondary');
                                btn.html('<i class="fa-solid fa-rotate-left"></i>');
                            } else {
                                btn.removeClass('btn-secondary').addClass('btn-danger');
                                btn.html('<i class="fa-solid fa-trash"></i>');
                            }
                            updateEditGrandTotal();
                        });

                        // Load menus for Add Item
                        const menuSelect = $('#addItemMenu');
                        menuSelect.empty();
                        // Add placeholder option (disabled + selected)
                        menuSelect.append('<option value="" disabled selected>Select item</option>');
                        $.getJSON('<?= base_url("index.php/home/getMenus"); ?>', function (res) {
                            if (res && res.success && Array.isArray(res.menus)) {
                                res.menus.forEach(m => {
                                    menuSelect.append(`<option value="${m.menu_id}" data-rate="${m.rate}">${m.name} - ${Number(m.rate).toFixed(2)}</option>`);
                                });
                            }
                        });

                        // Add Item handler
                        $('#addItemBtn').on('click', function () {
                            const selected = $('#addItemMenu option:selected');
                            const menuId = selected.val();
                            if (!menuId) { return; }
                            const menuName = selected.text();
                            const rate = parseFloat(selected.data('rate')) || 0;
                            const qty = Math.max(1, parseInt($('#addItemQty').val() || '1'));
                            const index = $('#editBillDetailsTable tr').length;

                            const newRow = `
                                <tr data-new-item="1" data-menu-id="${menuId}">
                                    <td>${index + 1}</td>
                                    <td>${menuName.split(' - ')[0]}</td>
                                    <td>${rate.toFixed(2)}</td>
                                    <td>
                                        <div class="input-group input-group-sm" style="width:120px;">
                                            <div class="input-group-prepend">
                                                <button class="btn btn-outline-secondary btn-qty-minus" type="button"><i class="fa-solid fa-minus"></i></button>
                                            </div>
                                            <input type="number" min="1" class="form-control form-control-sm qty-input text-center" value="${qty}">
                                            <div class="input-group-append">
                                                <button class="btn btn-outline-secondary btn-qty-plus" type="button"><i class="fa-solid fa-plus"></i></button>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="line-total">${(rate * qty).toFixed(2)}</td>
                                    <td>
                                        <button type="button" class="btn btn-danger btn-sm btn-remove-line"><i class="fa-solid fa-trash"></i></button>
                                    </td>
                                </tr>`;
                            $('#editBillDetailsTable').append(newRow);
                            updateEditGrandTotal();
                             // Reset selection back to placeholder and qty to 1
                             $('#addItemMenu').val('');
                             $('#addItemQty').val('1');
                        });

                        updateEditGrandTotal();
                        $('#editBillModal').modal('show');
                    } else {
                        Swal.fire({
                            title: "Error!",
                            text: 'Failed to load bill for edit',
                            icon: "error"
                        });
                    }
                },
                error: function (xhr, textStatus, errorThrown) {
                    console.error('AJAX Error:', textStatus, errorThrown);
                    console.error('Response:', xhr.responseText);
                    
                    let errorMsg = 'An error occurred while loading bill for edit.';
                    
                    // Check if it's a CSRF error
                    if (xhr.status === 403) {
                        errorMsg = 'Security token validation failed. Please refresh the page and try again.';
                        Swal.fire({
                            title: "Security Error!",
                            text: errorMsg,
                            icon: "warning",
                            confirmButtonText: "Refresh Page"
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            title: "Error!",
                            text: errorMsg,
                            icon: "error"
                        });
                    }
                }
            });
            
            return false;
        });

        function updateEditGrandTotal() {
            let sum = 0;
            $('#editBillDetailsTable tr').each(function () {
                if (!$(this).hasClass('to-delete')) {
                    const line = parseFloat($(this).find('.line-total').text() || '0');
                    sum += line;
                }
            });
            $('#editGrandTotal').text(sum.toFixed(2));
        }

        // Save edited bill
        $('#saveEditBill').on('click', function () {
            const billNo = $('#editBillNumber').text();
            const items = [];
            const deleteIds = [];
            const newItems = [];

            $('#editBillDetailsTable tr').each(function () {
                const billId = $(this).data('bill-id');
                const isNew = $(this).data('new-item') ? true : false;
                if ($(this).hasClass('to-delete')) {
                    if (!isNew && billId) { deleteIds.push(billId); }
                } else if (isNew) {
                    const qty = parseInt($(this).find('.qty-input').val() || '1');
                    const menuId = $(this).data('menu-id');
                    newItems.push({ menu_id: menuId, quantity: qty });
                } else {
                    const qty = parseInt($(this).find('.qty-input').val() || '1');
                    items.push({ bill_id: billId, quantity: qty });
                }
            });

            // Prepare data with CSRF token
            var updateData = {
                bill_no: billNo,
                items: JSON.stringify(items),
                delete_ids: JSON.stringify(deleteIds),
                new_items: JSON.stringify(newItems)
            };
            
            // Add CSRF token if available
            if (typeof csrfTokenValue !== 'undefined' && csrfTokenValue) {
                updateData.csrf_test_name = csrfTokenValue;
            }
            
            $.ajax({
                url: '<?= base_url("index.php/home/updateBillDetails"); ?>',
                method: 'POST',
                dataType: 'json',
                data: updateData,
                success: function (resp) {
                    if (resp.success) {
                        // Close modal first
                        $('#editBillModal').modal('hide');
                        
                        // Show SweetAlert after modal closes (wait for animation to complete)
                        setTimeout(function() {
                            Swal.fire({
                                title: "Success!",
                                text: resp.message || "Bill updated successfully!",
                                icon: "success",
                                timer: 2000,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload();
                            });
                        }, 400); // Wait for modal close animation (300ms) + small buffer
                    } else {
                        Swal.fire({
                            title: "Error!",
                            text: resp.message || 'Failed to update bill',
                            icon: "error"
                        });
                    }
                },
                error: function (xhr, textStatus, errorThrown) {
                    console.error('AJAX Error:', textStatus, errorThrown);
                    console.error('Response:', xhr.responseText);
                    
                    let errorMsg = 'Error while saving bill.';
                    
                    // Try to parse error response
                    if (xhr.responseText) {
                        try {
                            const errorResponse = JSON.parse(xhr.responseText);
                            if (errorResponse.message) {
                                errorMsg = errorResponse.message;
                            }
                        } catch (e) {
                            // Not JSON, use default message
                        }
                    }
                    
                    Swal.fire({
                        title: "Error!",
                        text: errorMsg,
                        icon: "error"
                    });
                }
            });
        });
    });

    // Edit modal HTML template
    </script>

<div class="modal fade" id="editBillModal" tabindex="-1" role="dialog" aria-labelledby="editBillModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document" style="max-width: 90%;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-primary" id="editBillModalLabel"><i class="fa-solid fa-pen-to-square"></i> Edit Bill <span id="editBillNumber" class="text-muted"></span></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Item</th>
                                <th>Rate</th>
                                <th>Qty</th>
                                <th>Total</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="editBillDetailsTable"></tbody>
                        <tfoot>
                            <tr>
                                <th colspan="4" class="text-right">Grand Total</th>
                                <th id="editGrandTotal">0.00</th>
                                <th></th>
                            </tr>
                            <tr>
                                <td colspan="6">
                                    <div class="form-inline">
                                        <label class="mr-2">Add Item:</label>
                                        <select id="addItemMenu" class="form-control form-control-sm mr-2" style="min-width:220px;"></select>
                                        <input type="number" id="addItemQty" class="form-control form-control-sm mr-2" value="1" min="1" style="width:90px;">
                                        <button type="button" class="btn btn-sm btn-success" id="addItemBtn"><i class="fa-solid fa-plus"></i> Add</button>
                                    </div>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="saveEditBill"><i class="fa-solid fa-floppy-disk"></i> Save</button>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // Handle Print Button Click - use event delegation to ensure it works even if button is dynamically added
        $(document).on('click', '#printBillButton', function (e) {
            e.preventDefault();
            e.stopPropagation();
            
            // Check if we have bill details stored
            if (!currentBillDetails || currentBillDetails.length === 0) {
                Swal.fire({
                    title: "Error!",
                    text: "No bill details to print. Please view a bill first.",
                    icon: "error"
                });
                return false;
            }
            
            // Get bill number from stored data
            let billNo = currentBillDetails[0].bill_no || '';
            
            if (!billNo) {
                Swal.fire({
                    title: "Error!",
                    text: "Bill number not found.",
                    icon: "error"
                });
                return false;
            }
            
            // Use iframe approach like bill dashboard - more reliable
            const url = '<?= base_url("index.php/home/bill_print/") ?>' + billNo;
            let frame = document.getElementById('printFrame');
            if (!frame) {
                frame = document.createElement('iframe');
                frame.id = 'printFrame';
                frame.style.position = 'fixed';
                frame.style.right = '0';
                frame.style.bottom = '0';
                frame.style.width = '0';
                frame.style.height = '0';
                frame.style.border = '0';
                document.body.appendChild(frame);
            }
            
            frame.onload = function() {
                try {
                    var cw = frame.contentWindow;
                    if (cw) {
                        cw.focus();
                        cw.print();
                    }
                } catch (e) {
                    console.error('Print error:', e);
                    Swal.fire({
                        title: "Print Error!",
                        text: "Failed to open print dialog. Please try again.",
                        icon: "error"
                    });
                }
            };
            
            frame.src = url;
            
            return false;
        });
    });

</script>
