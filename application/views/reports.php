<?php $this->load->view('common/header'); ?>
<style>
    .report-table th, .report-table td {
        text-align: left;
        vertical-align: middle;
    }
    .form-group {
        margin-bottom: 15px;
    }
    .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    .report-table {
        table-layout: auto;
    }
    .report-table td {
        word-wrap: break-word;
    }
    .report-table th {
        white-space: nowrap;
    }
    .table-responsive table {
        margin-bottom: 0;
    }
</style>
<br>
<div class="page-header">
    <div class="page-block">
        <div class="row align-items-center">
            <div class="col-md-12">
                <div class="page-header-title">
                    <h4 class="m-b-10 text-primary"><i class="fa-solid fa-circle-info"></i> All Reports</h4>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">    
    <div class="col-sm-12">
        <div class="card">
            <div class="card-body">
                <ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link text-uppercase active" id="product-tab" data-toggle="tab" href="#product" role="tab" aria-controls="product" aria-selected="true">Product Report</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-uppercase" id="sales-tab" data-toggle="tab" href="#sales" role="tab" aria-controls="sales" aria-selected="false">Sales Report</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-uppercase" id="expense-tab" data-toggle="tab" href="#expense" role="tab" aria-controls="expense" aria-selected="false">Expense Report</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-uppercase" id="profit-loss-tab" data-toggle="tab" href="#profit-loss" role="tab" aria-controls="profit-loss" aria-selected="false">Profit & Loss</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-uppercase" id="revenue-tab" data-toggle="tab" href="#revenue" role="tab" aria-controls="revenue" aria-selected="false">Revenue Report</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-uppercase" id="expense-category-tab" data-toggle="tab" href="#expense-category" role="tab" aria-controls="expense-category" aria-selected="false">Expense Category</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-uppercase" id="payment-mode-tab" data-toggle="tab" href="#payment-mode" role="tab" aria-controls="payment-mode" aria-selected="false">Payment Mode</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-uppercase" id="profit-margin-tab" data-toggle="tab" href="#profit-margin" role="tab" aria-controls="profit-margin" aria-selected="false">Profit Margin</a>
                    </li>
                </ul>
                <div class="tab-content" id="myTabContent">
                    <!-- Product Report Tab -->
                    <div class="tab-pane fade active show" id="product" role="tabpanel" aria-labelledby="product-tab">
                        <form id="product-reportForm">
                            <div class="row">
                                <div class="col-sm-2">
                                    <div class="form-group">
                                        <label>Select Report Range</label>
                                        <select class="form-control" id="product-reportRange" required>
                                            <option value="">Select Range</option>
                                            <option value="All">All</option>
                                            <option value="Date">Custom Date</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-3" id="product-startDateWrapper" style="display:none;">
                                    <div class="form-group">
                                        <label>Start Date</label>
                                        <input type="date" class="form-control" name="start_date" id="product-startDate" required>
                                    </div>
                                </div>
                                <div class="col-sm-3" id="product-endDateWrapper" style="display:none;">
                                    <div class="form-group">
                                        <label>End Date</label>
                                        <input type="date" class="form-control" name="end_date" id="product-endDate" required>
                                    </div>
                                </div>
                                <div class="col-sm-2">
                                    <div class="form-group">
                                        <label>&nbsp;</label>
                                        <button type="submit" class="btn btn-primary btn-block"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <h5 class="text-info"><i class="fa-solid fa-box"></i> Product Report Details</h5><hr>
                        <div class="table-responsive" style="overflow-x: auto; max-width: 100%;">
                            <table id="product-report-table" class="display table table-bordered report-table" style="width:100%; margin-bottom: 0;">
                                <thead>
                                    <tr>
                                        <th style="min-width: 50px;">#</th>
                                        <th style="min-width: 150px;">Product Name</th>
                                        <th style="min-width: 100px;">Category</th>
                                        <th style="min-width: 100px;">Rate</th>
                                        <th style="min-width: 120px;">Stock Quantity</th>
                                        <th style="min-width: 140px;">Total Quantity Sold</th>
                                        <th style="min-width: 120px;">Total Orders</th>
                                        <th style="min-width: 120px;">Total Revenue</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Data will be populated dynamically -->
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Sales Report Tab -->
                    <div class="tab-pane fade" id="sales" role="tabpanel" aria-labelledby="sales-tab">
                        <form id="sales-reportForm">
                            <div class="row">
                                <div class="col-sm-2">
                                    <div class="form-group">
                                        <label>Select Report Range</label>
                                        <select class="form-control" id="sales-reportRange" required>
                                            <option value="">Select Range</option>
                                            <option value="All">All</option>
                                            <option value="Date">Custom Date</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-3" id="sales-startDateWrapper" style="display:none;">
                                    <div class="form-group">
                                        <label>Start Date</label>
                                        <input type="date" class="form-control" name="start_date" id="sales-startDate" required>
                                    </div>
                                </div>
                                <div class="col-sm-3" id="sales-endDateWrapper" style="display:none;">
                                    <div class="form-group">
                                        <label>End Date</label>
                                        <input type="date" class="form-control" name="end_date" id="sales-endDate" required>
                                    </div>
                                </div>
                                <div class="col-sm-2">
                                    <div class="form-group">
                                        <label>&nbsp;</label>
                                        <button type="submit" class="btn btn-primary btn-block"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <h5 class="text-info"><i class="fa-solid fa-chart-line"></i> Sales Report Details</h5><hr>
                        <div class="table-responsive" style="overflow-x: auto; max-width: 100%;">
                            <table id="sales-report-table" class="display table table-bordered report-table" style="width:100%; margin-bottom: 0;">
                                <thead>
                                    <tr>
                                        <th style="min-width: 50px;">#</th>
                                        <th style="min-width: 120px;">Bill No</th>
                                        <th style="min-width: 120px;">Sale Date</th>
                                        <th style="min-width: 100px;">Table</th>
                                        <th style="min-width: 120px;">Table Category</th>
                                        <th style="min-width: 100px;">Total Items</th>
                                        <th style="min-width: 120px;">Total Quantity</th>
                                        <th style="min-width: 120px;">Total Amount</th>
                                        <th style="min-width: 120px;">Added By</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Data will be populated dynamically -->
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Expense Report Tab -->
                    <div class="tab-pane fade" id="expense" role="tabpanel" aria-labelledby="expense-tab">
                        <form id="expense-reportForm">
                            <div class="row">
                                <div class="col-sm-2">
                                    <div class="form-group">
                                        <label>Select Report Range</label>
                                        <select class="form-control" id="expense-reportRange" required>
                                            <option value="">Select Range</option>
                                            <option value="All">All</option>
                                            <option value="Date">Custom Date</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-3" id="expense-startDateWrapper" style="display:none;">
                                    <div class="form-group">
                                        <label>Start Date</label>
                                        <input type="date" class="form-control" name="start_date" id="expense-startDate" required>
                                    </div>
                                </div>
                                <div class="col-sm-3" id="expense-endDateWrapper" style="display:none;">
                                    <div class="form-group">
                                        <label>End Date</label>
                                        <input type="date" class="form-control" name="end_date" id="expense-endDate" required>
                                    </div>
                                </div>
                                <div class="col-sm-2">
                                    <div class="form-group">
                                        <label>&nbsp;</label>
                                        <button type="submit" class="btn btn-primary btn-block"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <h5 class="text-info"><i class="fa-solid fa-money-bill-wave"></i> Expense Report Details</h5><hr>
                        <div class="table-responsive" style="overflow-x: auto; max-width: 100%;">
                            <table id="expense-report-table" class="display table table-bordered report-table" style="width:100%; margin-bottom: 0;">
                                <thead>
                                    <tr>
                                        <th style="min-width: 50px;">#</th>
                                        <th style="min-width: 120px;">Expense Type</th>
                                        <th style="min-width: 120px;">Staff Name</th>
                                        <th style="min-width: 100px;">Rent Amount</th>
                                        <th style="min-width: 120px;">Payment Amount</th>
                                        <th style="min-width: 120px;">Payment Mode</th>
                                        <th style="min-width: 120px;">Expense Date</th>
                                        <th style="min-width: 200px;">Details</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Data will be populated dynamically -->
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Profit & Loss Report Tab -->
                    <div class="tab-pane fade" id="profit-loss" role="tabpanel" aria-labelledby="profit-loss-tab">
                        <form id="profit-loss-reportForm">
                            <div class="row">
                                <div class="col-sm-2">
                                    <div class="form-group">
                                        <label>Select Report Range</label>
                                        <select class="form-control" id="profit-loss-reportRange" required>
                                            <option value="">Select Range</option>
                                            <option value="All">All</option>
                                            <option value="Date">Custom Date</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-3" id="profit-loss-startDateWrapper" style="display:none;">
                                    <div class="form-group">
                                        <label>Start Date</label>
                                        <input type="date" class="form-control" id="profit-loss-startDate" required>
                                    </div>
                                </div>
                                <div class="col-sm-3" id="profit-loss-endDateWrapper" style="display:none;">
                                    <div class="form-group">
                                        <label>End Date</label>
                                        <input type="date" class="form-control" id="profit-loss-endDate" required>
                                    </div>
                                </div>
                                <div class="col-sm-2">
                                    <div class="form-group">
                                        <label>&nbsp;</label>
                                        <button type="submit" class="btn btn-primary btn-block"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div id="profit-loss-results" class="mt-4">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="card text-center">
                                        <div class="card-body">
                                            <h5>Total Sales</h5>
                                            <h3 class="text-success" id="pl-total-sales">₹ 0.00</h3>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card text-center">
                                        <div class="card-body">
                                            <h5>Total Expenses</h5>
                                            <h3 class="text-danger" id="pl-total-expenses">₹ 0.00</h3>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card text-center">
                                        <div class="card-body">
                                            <h5>Net Profit/Loss</h5>
                                            <h3 class="text-primary" id="pl-net-profit">₹ 0.00</h3>
                                            <small>Profit Margin: <span id="pl-profit-margin">0%</span></small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Revenue Report Tab -->
                    <div class="tab-pane fade" id="revenue" role="tabpanel" aria-labelledby="revenue-tab">
                        <form id="revenue-reportForm">
                            <div class="row">
                                <div class="col-sm-2">
                                    <div class="form-group">
                                        <label>Select Report Range</label>
                                        <select class="form-control" id="revenue-reportRange" required>
                                            <option value="">Select Range</option>
                                            <option value="All">All</option>
                                            <option value="Date">Custom Date</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-2">
                                    <div class="form-group">
                                        <label>Group By</label>
                                        <select class="form-control" id="revenue-groupBy">
                                            <option value="day">Day</option>
                                            <option value="week">Week</option>
                                            <option value="month">Month</option>
                                            <option value="year">Year</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-3" id="revenue-startDateWrapper" style="display:none;">
                                    <div class="form-group">
                                        <label>Start Date</label>
                                        <input type="date" class="form-control" id="revenue-startDate" required>
                                    </div>
                                </div>
                                <div class="col-sm-3" id="revenue-endDateWrapper" style="display:none;">
                                    <div class="form-group">
                                        <label>End Date</label>
                                        <input type="date" class="form-control" id="revenue-endDate" required>
                                    </div>
                                </div>
                                <div class="col-sm-2">
                                    <div class="form-group">
                                        <label>&nbsp;</label>
                                        <button type="submit" class="btn btn-primary btn-block"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <h5 class="text-info"><i class="fa-solid fa-chart-line"></i> Revenue Report</h5><hr>
                        <div class="table-responsive" style="overflow-x: auto; max-width: 100%;">
                            <table id="revenue-report-table" class="display table table-bordered report-table" style="width:100%; margin-bottom: 0;">
                                <thead>
                                    <tr>
                                        <th style="min-width: 50px;">#</th>
                                        <th style="min-width: 150px;">Period</th>
                                        <th style="min-width: 120px;">Revenue</th>
                                        <th style="min-width: 100px;">Total Bills</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Expense Category Report Tab -->
                    <div class="tab-pane fade" id="expense-category" role="tabpanel" aria-labelledby="expense-category-tab">
                        <form id="expense-category-reportForm">
                            <div class="row">
                                <div class="col-sm-2">
                                    <div class="form-group">
                                        <label>Select Report Range</label>
                                        <select class="form-control" id="expense-category-reportRange" required>
                                            <option value="">Select Range</option>
                                            <option value="All">All</option>
                                            <option value="Date">Custom Date</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-3" id="expense-category-startDateWrapper" style="display:none;">
                                    <div class="form-group">
                                        <label>Start Date</label>
                                        <input type="date" class="form-control" id="expense-category-startDate" required>
                                    </div>
                                </div>
                                <div class="col-sm-3" id="expense-category-endDateWrapper" style="display:none;">
                                    <div class="form-group">
                                        <label>End Date</label>
                                        <input type="date" class="form-control" id="expense-category-endDate" required>
                                    </div>
                                </div>
                                <div class="col-sm-2">
                                    <div class="form-group">
                                        <label>&nbsp;</label>
                                        <button type="submit" class="btn btn-primary btn-block"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <h5 class="text-info"><i class="fa-solid fa-tags"></i> Expense Category Report</h5><hr>
                        <div class="table-responsive" style="overflow-x: auto; max-width: 100%;">
                            <table id="expense-category-report-table" class="display table table-bordered report-table" style="width:100%; margin-bottom: 0;">
                                <thead>
                                    <tr>
                                        <th style="min-width: 50px;">#</th>
                                        <th style="min-width: 150px;">Expense Type</th>
                                        <th style="min-width: 80px;">Count</th>
                                        <th style="min-width: 120px;">Total Amount</th>
                                        <th style="min-width: 130px;">Average Amount</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Payment Mode Report Tab -->
                    <div class="tab-pane fade" id="payment-mode" role="tabpanel" aria-labelledby="payment-mode-tab">
                        <form id="payment-mode-reportForm">
                            <div class="row">
                                <div class="col-sm-2">
                                    <div class="form-group">
                                        <label>Select Report Range</label>
                                        <select class="form-control" id="payment-mode-reportRange" required>
                                            <option value="">Select Range</option>
                                            <option value="All">All</option>
                                            <option value="Date">Custom Date</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-3" id="payment-mode-startDateWrapper" style="display:none;">
                                    <div class="form-group">
                                        <label>Start Date</label>
                                        <input type="date" class="form-control" id="payment-mode-startDate" required>
                                    </div>
                                </div>
                                <div class="col-sm-3" id="payment-mode-endDateWrapper" style="display:none;">
                                    <div class="form-group">
                                        <label>End Date</label>
                                        <input type="date" class="form-control" id="payment-mode-endDate" required>
                                    </div>
                                </div>
                                <div class="col-sm-2">
                                    <div class="form-group">
                                        <label>&nbsp;</label>
                                        <button type="submit" class="btn btn-primary btn-block"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div class="row mt-4">
                            <div class="col-md-6">
                                <h5 class="text-info">Sales Payment Modes</h5>
                                <div class="table-responsive" style="overflow-x: auto; max-width: 100%;">
                                    <table id="payment-mode-sales-table" class="display table table-bordered" style="width:100%; margin-bottom: 0;">
                                        <thead>
                                            <tr>
                                                <th style="min-width: 120px;">Payment Mode</th>
                                                <th style="min-width: 100px;">Transactions</th>
                                                <th style="min-width: 120px;">Total Amount</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <h5 class="text-info">Expense Payment Modes</h5>
                                <div class="table-responsive" style="overflow-x: auto; max-width: 100%;">
                                    <table id="payment-mode-expense-table" class="display table table-bordered" style="width:100%; margin-bottom: 0;">
                                        <thead>
                                            <tr>
                                                <th style="min-width: 120px;">Payment Mode</th>
                                                <th style="min-width: 100px;">Transactions</th>
                                                <th style="min-width: 120px;">Total Amount</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Profit Margin Report Tab -->
                    <div class="tab-pane fade" id="profit-margin" role="tabpanel" aria-labelledby="profit-margin-tab">
                        <form id="profit-margin-reportForm">
                            <div class="row">
                                <div class="col-sm-2">
                                    <div class="form-group">
                                        <label>Select Report Range</label>
                                        <select class="form-control" id="profit-margin-reportRange" required>
                                            <option value="">Select Range</option>
                                            <option value="All">All</option>
                                            <option value="Date">Custom Date</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-3" id="profit-margin-startDateWrapper" style="display:none;">
                                    <div class="form-group">
                                        <label>Start Date</label>
                                        <input type="date" class="form-control" id="profit-margin-startDate" required>
                                    </div>
                                </div>
                                <div class="col-sm-3" id="profit-margin-endDateWrapper" style="display:none;">
                                    <div class="form-group">
                                        <label>End Date</label>
                                        <input type="date" class="form-control" id="profit-margin-endDate" required>
                                    </div>
                                </div>
                                <div class="col-sm-2">
                                    <div class="form-group">
                                        <label>&nbsp;</label>
                                        <button type="submit" class="btn btn-primary btn-block"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <h5 class="text-info"><i class="fa-solid fa-percent"></i> Profit Margin Report by Product</h5><hr>
                        <div class="table-responsive" style="overflow-x: auto; max-width: 100%;">
                            <table id="profit-margin-report-table" class="display table table-bordered report-table" style="width:100%; margin-bottom: 0;">
                                <thead>
                                    <tr>
                                        <th style="min-width: 50px;">#</th>
                                        <th style="min-width: 150px;">Product Name</th>
                                        <th style="min-width: 100px;">Rate</th>
                                        <th style="min-width: 120px;">Quantity Sold</th>
                                        <th style="min-width: 120px;">Total Revenue</th>
                                        <th style="min-width: 120px;">Total Cost</th>
                                        <th style="min-width: 100px;">Profit</th>
                                        <th style="min-width: 130px;">Profit Margin %</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>                
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('common/footer'); ?>

<script>
$(document).ready(function() {
    // Set default values
    $('#product-reportRange').val('All');
    $('#sales-reportRange').val('All');
    $('#expense-reportRange').val('All');

    // Product Report
    var productTable = $('#product-report-table').DataTable({
        "processing": true,
        "serverSide": false,
        "paging": true,
        "searching": true,
        "ordering": true,
        "ajax": {
            "url": "<?php echo site_url('home/product_report'); ?>",
            "type": "POST",
            "data": function (d) {
                d.start_date = $('#product-startDate').val();
                d.end_date = $('#product-endDate').val();
                d.report_range = $('#product-reportRange').val() || 'All';
                d.draw = d.draw || 1;
            },
            "dataSrc": function (json) {
                if (json && json.data) {
                    return Array.isArray(json.data) ? json.data : [];
                }
                return [];
            },
            "error": function(xhr, error, thrown) {
                console.error('Error loading product report:', error);
            }
        },
        "columns": [
            {
                "data": null,
                "render": function (data, type, row, meta) {
                    return meta.row + 1;
                }
            },
            { "data": "menu_name", "defaultContent": "" },
            { "data": "category", "defaultContent": "" },
            { 
                "data": "menu_rate",
                "defaultContent": "0.00",
                "render": function(data, type, row) {
                    return parseFloat(data || 0).toFixed(2);
                }
            },
            { "data": "stock_quantity", "defaultContent": "0" },
            { "data": "total_quantity_sold", "defaultContent": "0" },
            { "data": "total_orders", "defaultContent": "0" },
            { 
                "data": "total_revenue",
                "defaultContent": "0.00",
                "render": function(data, type, row) {
                    return parseFloat(data || 0).toFixed(2);
                }
            }
        ]
    });

    // Sales Report
    var salesTable = $('#sales-report-table').DataTable({
        "processing": true,
        "serverSide": false,
        "paging": true,
        "searching": true,
        "ordering": true,
        "ajax": {
            "url": "<?php echo site_url('home/sales_report'); ?>",
            "type": "POST",
            "data": function (d) {
                d.start_date = $('#sales-startDate').val();
                d.end_date = $('#sales-endDate').val();
                d.report_range = $('#sales-reportRange').val() || 'All';
                d.draw = d.draw || 1;
            },
            "dataSrc": function (json) {
                if (json && json.data) {
                    return Array.isArray(json.data) ? json.data : [];
                }
                return [];
            },
            "error": function(xhr, error, thrown) {
                console.error('Error loading sales report:', error);
            }
        },
        "columns": [
            {
                "data": null,
                "render": function (data, type, row, meta) {
                    return meta.row + 1;
                }
            },
            { "data": "bill_no", "defaultContent": "" },
            { "data": "sale_date" },
            { "data": "table_name" },
            { "data": "table_category" },
            { "data": "total_items" },
            { "data": "total_quantity" },
            { 
                "data": "total_amount",
                "render": function(data, type, row) {
                    return parseFloat(data).toFixed(2);
                }
            },
            { "data": "added_by_name" }
        ]
    });

    // Expense Report
    var expenseTable = $('#expense-report-table').DataTable({
        "processing": true,
        "serverSide": false,
        "paging": true,
        "searching": true,
        "ordering": true,
        "ajax": {
            "url": "<?php echo site_url('home/expense_report'); ?>",
            "type": "POST",
            "data": function (d) {
                d.start_date = $('#expense-startDate').val();
                d.end_date = $('#expense-endDate').val();
                d.report_range = $('#expense-reportRange').val() || 'All';
                d.draw = d.draw || 1;
            },
            "dataSrc": function (json) {
                if (json && json.data) {
                    return Array.isArray(json.data) ? json.data : [];
                }
                return [];
            },
            "error": function(xhr, error, thrown) {
                console.error('Error loading expense report:', error);
            }
        },
        "columns": [
            {
                "data": null,
                "render": function (data, type, row, meta) {
                    return meta.row + 1;
                }
            },
            { "data": "expense_type", "defaultContent": "" },
            { "data": "staff_name", "defaultContent": "" },
            { 
                "data": "rent_amount",
                "defaultContent": "0.00",
                "render": function(data, type, row) {
                    return data ? parseFloat(data).toFixed(2) : '0.00';
                }
            },
            { 
                "data": "payment_amount",
                "defaultContent": "0.00",
                "render": function(data, type, row) {
                    return data ? parseFloat(data).toFixed(2) : '0.00';
                }
            },
            { "data": "payment_mode", "defaultContent": "" },
            { 
                "data": "created_at",
                "defaultContent": "",
                "render": function(data, type, row) {
                    return data ? data.split(' ')[0] : '';
                }
            },
            { 
                "data": null,
                "defaultContent": "-",
                "render": function(data, type, row) {
                    var details = [];
                    if (row && row.gas_details) details.push('Gas: ' + (row.gas_details || ''));
                    if (row && row.light_bill) details.push('Light Bill: ' + (row.light_bill || ''));
                    if (row && row.other_details) details.push('Other: ' + (row.other_details || ''));
                    var detailsText = details.length > 0 ? details.join('<br>') : '-';
                    // Limit text length to prevent overflow
                    if (type === 'display' && detailsText.length > 100) {
                        return '<div style="max-width: 200px; word-wrap: break-word; white-space: normal;">' + detailsText.substring(0, 100) + '...</div>';
                    }
                    return '<div style="max-width: 200px; word-wrap: break-word; white-space: normal;">' + detailsText + '</div>';
                }
            }
        ]
    });

    // Toggle date inputs for Product Report
    $('#product-reportRange').change(function () {
        if ($(this).val() == 'Date') {
            $('#product-startDateWrapper, #product-endDateWrapper').show();
            $('#product-startDate, #product-endDate').prop('required', true);
        } else {
            $('#product-startDateWrapper, #product-endDateWrapper').hide();
            $('#product-startDate, #product-endDate').prop('required', false);
        }
    });

    // Toggle date inputs for Sales Report
    $('#sales-reportRange').change(function () {
        if ($(this).val() == 'Date') {
            $('#sales-startDateWrapper, #sales-endDateWrapper').show();
            $('#sales-startDate, #sales-endDate').prop('required', true);
        } else {
            $('#sales-startDateWrapper, #sales-endDateWrapper').hide();
            $('#sales-startDate, #sales-endDate').prop('required', false);
        }
    });

    // Toggle date inputs for Expense Report
    $('#expense-reportRange').change(function () {
        if ($(this).val() == 'Date') {
            $('#expense-startDateWrapper, #expense-endDateWrapper').show();
            $('#expense-startDate, #expense-endDate').prop('required', true);
        } else {
            $('#expense-startDateWrapper, #expense-endDateWrapper').hide();
            $('#expense-startDate, #expense-endDate').prop('required', false);
        }
    });

    // Handle form submissions
    $('#product-reportForm').submit(function (e) {
        e.preventDefault();
        productTable.ajax.reload();
    });

    $('#sales-reportForm').submit(function (e) {
        e.preventDefault();
        salesTable.ajax.reload();
    });

    $('#expense-reportForm').submit(function (e) {
        e.preventDefault();
        expenseTable.ajax.reload();
    });

    // Profit & Loss Report
    $('#profit-loss-reportRange').change(function () {
        if ($(this).val() == 'Date') {
            $('#profit-loss-startDateWrapper, #profit-loss-endDateWrapper').show();
            $('#profit-loss-startDate, #profit-loss-endDate').prop('required', true);
        } else {
            $('#profit-loss-startDateWrapper, #profit-loss-endDateWrapper').hide();
            $('#profit-loss-startDate, #profit-loss-endDate').prop('required', false);
        }
    });

    $('#profit-loss-reportForm').submit(function (e) {
        e.preventDefault();
        $.ajax({
            url: '<?php echo site_url("home/profit_loss_report"); ?>',
            type: 'POST',
            data: {
                start_date: $('#profit-loss-startDate').val(),
                end_date: $('#profit-loss-endDate').val(),
                report_range: $('#profit-loss-reportRange').val() || 'All'
            },
            success: function(response) {
                var data = JSON.parse(response).data[0] || {};
                $('#pl-total-sales').text('₹ ' + parseFloat(data.total_sales || 0).toFixed(2));
                $('#pl-total-expenses').text('₹ ' + parseFloat(data.total_expenses || 0).toFixed(2));
                $('#pl-net-profit').text('₹ ' + parseFloat(data.net_profit || 0).toFixed(2));
                $('#pl-profit-margin').text(parseFloat(data.profit_margin || 0).toFixed(2) + '%');
            }
        });
    });

    // Revenue Report
    var revenueTable = $('#revenue-report-table').DataTable({
        "processing": true,
        "serverSide": false,
        "paging": true,
        "searching": true,
        "ordering": true,
        "ajax": {
            "url": "<?php echo site_url('home/revenue_report'); ?>",
            "type": "POST",
            "data": function (d) {
                d.start_date = $('#revenue-startDate').val();
                d.end_date = $('#revenue-endDate').val();
                d.report_range = $('#revenue-reportRange').val() || 'All';
                d.group_by = $('#revenue-groupBy').val() || 'day';
                d.draw = d.draw || 1;
            },
            "dataSrc": function (json) {
                if (json && json.data) {
                    return Array.isArray(json.data) ? json.data : [];
                }
                return [];
            },
            "error": function(xhr, error, thrown) {
                console.error('Error loading revenue report:', error);
            }
        },
        "columns": [
            {
                "data": null,
                "render": function (data, type, row, meta) {
                    return meta.row + 1;
                }
            },
            { "data": "period_date", "defaultContent": "" },
            { 
                "data": "revenue",
                "defaultContent": "0.00",
                "render": function(data) {
                    return '₹ ' + parseFloat(data || 0).toFixed(2);
                }
            },
            { "data": "total_bills", "defaultContent": "0" }
        ]
    });

    $('#revenue-reportRange').change(function () {
        if ($(this).val() == 'Date') {
            $('#revenue-startDateWrapper, #revenue-endDateWrapper').show();
            $('#revenue-startDate, #revenue-endDate').prop('required', true);
        } else {
            $('#revenue-startDateWrapper, #revenue-endDateWrapper').hide();
            $('#revenue-startDate, #revenue-endDate').prop('required', false);
        }
    });

    $('#revenue-reportForm').submit(function (e) {
        e.preventDefault();
        revenueTable.ajax.reload();
    });

    // Expense Category Report
    var expenseCategoryTable = $('#expense-category-report-table').DataTable({
        "processing": true,
        "serverSide": false,
        "paging": true,
        "searching": true,
        "ordering": true,
        "ajax": {
            "url": "<?php echo site_url('home/expense_category_report'); ?>",
            "type": "POST",
            "data": function (d) {
                d.start_date = $('#expense-category-startDate').val();
                d.end_date = $('#expense-category-endDate').val();
                d.report_range = $('#expense-category-reportRange').val() || 'All';
                d.draw = d.draw || 1;
            },
            "dataSrc": function (json) {
                if (json && json.data) {
                    return Array.isArray(json.data) ? json.data : [];
                }
                return [];
            },
            "error": function(xhr, error, thrown) {
                console.error('Error loading expense category report:', error);
            }
        },
        "columns": [
            {
                "data": null,
                "render": function (data, type, row, meta) {
                    return meta.row + 1;
                }
            },
            { "data": "expense_type", "defaultContent": "" },
            { "data": "expense_count", "defaultContent": "0" },
            { 
                "data": "total_amount",
                "defaultContent": "0.00",
                "render": function(data) {
                    return '₹ ' + parseFloat(data || 0).toFixed(2);
                }
            },
            { 
                "data": "avg_amount",
                "defaultContent": "0.00",
                "render": function(data) {
                    return '₹ ' + parseFloat(data || 0).toFixed(2);
                }
            }
        ]
    });

    $('#expense-category-reportRange').change(function () {
        if ($(this).val() == 'Date') {
            $('#expense-category-startDateWrapper, #expense-category-endDateWrapper').show();
            $('#expense-category-startDate, #expense-category-endDate').prop('required', true);
        } else {
            $('#expense-category-startDateWrapper, #expense-category-endDateWrapper').hide();
            $('#expense-category-startDate, #expense-category-endDate').prop('required', false);
        }
    });

    $('#expense-category-reportForm').submit(function (e) {
        e.preventDefault();
        expenseCategoryTable.ajax.reload();
    });

    // Payment Mode Report
    var paymentModeSalesTable = $('#payment-mode-sales-table').DataTable({
        "processing": true,
        "serverSide": false,
        "paging": false,
        "searching": false,
        "ordering": true,
        "data": [],
        "columns": [
            { "data": "payment_mode", "defaultContent": "" },
            { "data": "transaction_count", "defaultContent": "0" },
            { 
                "data": "total_amount",
                "defaultContent": "0.00",
                "render": function(data) {
                    return '₹ ' + parseFloat(data || 0).toFixed(2);
                }
            }
        ]
    });

    var paymentModeExpenseTable = $('#payment-mode-expense-table').DataTable({
        "processing": true,
        "serverSide": false,
        "paging": false,
        "searching": false,
        "ordering": true,
        "data": [],
        "columns": [
            { "data": "payment_mode", "defaultContent": "" },
            { "data": "transaction_count", "defaultContent": "0" },
            { 
                "data": "total_amount",
                "defaultContent": "0.00",
                "render": function(data) {
                    return '₹ ' + parseFloat(data || 0).toFixed(2);
                }
            }
        ]
    });

    $('#payment-mode-reportRange').change(function () {
        if ($(this).val() == 'Date') {
            $('#payment-mode-startDateWrapper, #payment-mode-endDateWrapper').show();
            $('#payment-mode-startDate, #payment-mode-endDate').prop('required', true);
        } else {
            $('#payment-mode-startDateWrapper, #payment-mode-endDateWrapper').hide();
            $('#payment-mode-startDate, #payment-mode-endDate').prop('required', false);
        }
    });

    $('#payment-mode-reportForm').submit(function (e) {
        e.preventDefault();
        $.ajax({
            url: '<?php echo site_url("home/payment_mode_report"); ?>',
            type: 'POST',
            data: {
                start_date: $('#payment-mode-startDate').val(),
                end_date: $('#payment-mode-endDate').val(),
                report_range: $('#payment-mode-reportRange').val() || 'All'
            },
            success: function(response) {
                try {
                    var jsonResponse = typeof response === 'string' ? JSON.parse(response) : response;
                    var data = jsonResponse.data || {};
                    
                    // Ensure we have arrays and handle null values
                    var salesData = Array.isArray(data.sales) ? data.sales : [];
                    var expensesData = Array.isArray(data.expenses) ? data.expenses : [];
                    
                    // Ensure payment_mode is never null
                    salesData = salesData.map(function(row) {
                        return {
                            payment_mode: row.payment_mode || 'Cash',
                            transaction_count: row.transaction_count || 0,
                            total_amount: parseFloat(row.total_amount || 0)
                        };
                    });
                    
                    expensesData = expensesData.map(function(row) {
                        return {
                            payment_mode: row.payment_mode || 'Cash',
                            transaction_count: row.transaction_count || 0,
                            total_amount: parseFloat(row.total_amount || 0)
                        };
                    });
                    
                    // Clear and add data
                    paymentModeSalesTable.clear();
                    if (salesData.length > 0) {
                        paymentModeSalesTable.rows.add(salesData);
                    }
                    paymentModeSalesTable.draw();
                    
                    paymentModeExpenseTable.clear();
                    if (expensesData.length > 0) {
                        paymentModeExpenseTable.rows.add(expensesData);
                    }
                    paymentModeExpenseTable.draw();
                } catch (e) {
                    console.error('Error parsing payment mode report:', e, response);
                    alert('Error loading payment mode report. Please try again.');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error loading payment mode report:', error);
                alert('Error loading payment mode report. Please check your connection and try again.');
            }
        });
    });

    // Profit Margin Report
    var profitMarginTable = $('#profit-margin-report-table').DataTable({
        "processing": true,
        "serverSide": false,
        "paging": true,
        "searching": true,
        "ordering": true,
        "ajax": {
            "url": "<?php echo site_url('home/profit_margin_report'); ?>",
            "type": "POST",
            "data": function (d) {
                d.start_date = $('#profit-margin-startDate').val();
                d.end_date = $('#profit-margin-endDate').val();
                d.report_range = $('#profit-margin-reportRange').val() || 'All';
                d.draw = d.draw || 1;
            },
            "dataSrc": function (json) {
                if (json && json.data) {
                    return Array.isArray(json.data) ? json.data : [];
                }
                return [];
            },
            "error": function(xhr, error, thrown) {
                console.error('Error loading profit margin report:', error);
            }
        },
        "columns": [
            {
                "data": null,
                "render": function (data, type, row, meta) {
                    return meta.row + 1;
                }
            },
            { "data": "menu_name", "defaultContent": "" },
            { 
                "data": "menu_rate",
                "defaultContent": "0.00",
                "render": function(data) {
                    return '₹ ' + parseFloat(data || 0).toFixed(2);
                }
            },
            { "data": "total_quantity_sold", "defaultContent": "0" },
            { 
                "data": "total_revenue",
                "defaultContent": "0.00",
                "render": function(data) {
                    return '₹ ' + parseFloat(data || 0).toFixed(2);
                }
            },
            { 
                "data": "total_cost",
                "defaultContent": "0.00",
                "render": function(data) {
                    return '₹ ' + parseFloat(data || 0).toFixed(2);
                }
            },
            { 
                "data": "profit",
                "defaultContent": "0.00",
                "render": function(data) {
                    return '₹ ' + parseFloat(data || 0).toFixed(2);
                }
            },
            { 
                "data": "profit_margin",
                "defaultContent": "0.00",
                "render": function(data) {
                    return parseFloat(data || 0).toFixed(2) + '%';
                }
            }
        ]
    });

    $('#profit-margin-reportRange').change(function () {
        if ($(this).val() == 'Date') {
            $('#profit-margin-startDateWrapper, #profit-margin-endDateWrapper').show();
            $('#profit-margin-startDate, #profit-margin-endDate').prop('required', true);
        } else {
            $('#profit-margin-startDateWrapper, #profit-margin-endDateWrapper').hide();
            $('#profit-margin-startDate, #profit-margin-endDate').prop('required', false);
        }
    });

    $('#profit-margin-reportForm').submit(function (e) {
        e.preventDefault();
        profitMarginTable.ajax.reload();
    });

    // Initialize tables when tab is shown
    $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
        var target = $(e.target).attr("href");
        if (target === '#product') {
            productTable.columns.adjust().draw();
        } else if (target === '#sales') {
            salesTable.columns.adjust().draw();
        } else if (target === '#expense') {
            expenseTable.columns.adjust().draw();
        } else if (target === '#revenue') {
            revenueTable.columns.adjust().draw();
        } else if (target === '#expense-category') {
            expenseCategoryTable.columns.adjust().draw();
        } else if (target === '#profit-margin') {
            profitMarginTable.columns.adjust().draw();
        }
    });
});
</script>
