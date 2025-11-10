<?php $this->load->view('common/header'); ?>
<br>
    <!-- [ breadcrumb ] start -->
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="row col-md-12">
                    <div class="col-sm-8 page-header-title">
                        <h4 class="m-b-10"><i class="feather icon-home"></i> Dashboard</h4>
                    </div>
                    <ul class="col-sm-4 breadcrumb" style="justify-content: end;">
                        <li class="breadcrumb-item"><a href="index.html"><i class="feather icon-home"></i></a></li>
                        <li class="breadcrumb-item"><a href="#!">Dashboard</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- [ breadcrumb ] end -->
    <!-- [ Main Content ] start -->
    <div class="row">
        <!-- table card-1 start -->
        <div class="col-sm-12">
            <!-- widget primary card start -->
            <div class="row">
                <div class="col-sm-3">
                    <div class="card flat-card widget-primary-card">
                        <div class="row-table">
                            <div class="col-sm-3 card-body">
                            <i class="fa fa-shopping-cart" aria-hidden="true"></i>
                            </div>
                            <div class="col-sm-9">
                                <h4><i class="fas fa-rupee-sign"></i> <?php if($today_sale['today_total'] == NULL){ echo "0"; } else{ echo $today_sale['today_total']; }?></h4>
                                <h6>Today's Sale</h6>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="card flat-card widget-purple-card" style="background-color: #4379F2;">
                        <div class="row-table">
                            <div class="col-sm-3 card-body" style="background-color: #87A2FF;">
                            <i class="fa-solid fa-bag-shopping"></i>
                            </div>
                            <div class="col-sm-9">
                                <h4><i class="fas fa-rupee-sign"></i> <?php $expense = $today_expense['total_rent_amount'] + $today_expense['total_payment_amount']; if($expense == NULL){ echo "0"; } else{ echo $expense; }?></h4>
                                <h6>Today's Expense</h6>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-3">
                    <a href="<?php echo base_url('index.php/home/menu_list'); ?>">
                        <div class="card flat-card widget-purple-card" style="background-color: #FF90BC;">
                            <div class="row-table">
                                <div class="col-sm-3 card-body" style="background-color: #FFC0D9;">
                                <i class="fa-solid fa-utensils"></i>
                                </div>
                                <div class="col-sm-9">
                                    <h4><?php echo count($menus);?></h4>
                                    <h6>Total Products</h6>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-sm-3">
                    <a href="<?php echo base_url('index.php/home/staff_list'); ?>">
                        <div class="card flat-card widget-purple-card" style="background-color: #86469C;">
                            <div class="row-table">
                                <div class="col-sm-3 card-body" style="background-color: #BC7FCD;">
                                <i class="fa-solid fa-users"></i>
                                </div>
                                <div class="col-sm-9">
                                    <h4><?php echo count($users);?></h4>
                                    <h6>Total Staff</h6>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-6">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">Sales Vs Expense Chart</h5>
                            <div>
                                <button class="btn btn-outline-primary btn-sm" id="dailyBtn">Daily</button>
                                <button class="btn btn-outline-secondary btn-sm" id="weeklyBtn">Weekly</button>
                                <button class="btn btn-outline-danger btn-sm" id="monthlyBtn">Monthly</button>
                            </div>
                        </div>
                        <div class="card-body">
                            <canvas id="expenseSalesChart"></canvas>
                        </div>
                    </div>            
                </div>
                <div class="col-sm-6">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">Top Product Report</h5>
                            <div>
                                <button class="btn btn-outline-primary btn-sm" id="dailyprodBtn">Daily</button>
                                <button class="btn btn-outline-secondary btn-sm" id="weeklyprodBtn">Weekly</button>
                                <button class="btn btn-outline-danger btn-sm" id="monthlyprodBtn">Monthly</button>
                            </div>
                        </div>
                        <div class="card-body">
                            <canvas id="topProductChart"></canvas>
                        </div>
                    </div>            
                </div>
            </div>     
        </div>
        <!-- table card-1 end -->
    </div>
    
<?php $this->load->view('common/footer'); ?>
<script>

// Add event listeners to buttons
document.getElementById('dailyBtn').addEventListener('click', () => {
    fetchDailyData(); // Fetch and update chart with daily data
});

document.getElementById('weeklyBtn').addEventListener('click', () => {
    fetchWeeklyData(); // Fetch and update chart with weekly data
});

document.getElementById('monthlyBtn').addEventListener('click', () => {
    fetchMonthlyData(); // Fetch and update chart with monthly data
});


// Function to fetch daily data
async function fetchDailyData() {
    const url = '<?php echo base_url("index.php/home/getDailyData");?>'; // CI3 route for fetching daily data
    const response = await fetch(url);
    const data = await response.json();
    updateChart(data); // Update the chart with the fetched daily data
}

// Function to fetch weekly data
async function fetchWeeklyData() {
    const url = '<?php echo base_url("index.php/home/getWeeklyData");?>'; // CI3 route for fetching weekly data
    const response = await fetch(url);
    const data = await response.json();
    updateChart(data); // Update the chart with the fetched weekly data
}

// Function to fetch monthly data
async function fetchMonthlyData() {
    const url = '<?php echo base_url("index.php/home/getMonthlyData");?>'; // CI3 route for fetching monthly data
    const response = await fetch(url);
    const data = await response.json();
    updateChart(data); // Update the chart with the fetched monthly data
}


// Initialize the chart
const ctx = document.getElementById('expenseSalesChart').getContext('2d');
const expenseSalesChart = new Chart(ctx, {
    type: 'bar', // Bar chart
    data: {
        labels: [], // Dynamic labels (dates)
        datasets: [
            {
                label: 'Expenses',
                data: [], // Dynamic expense data
                backgroundColor: 'rgba(255, 99, 132, 0.5)', // Red
                borderColor: 'rgba(255, 99, 132, 1)',
                borderWidth: 1,
            },
            {
                label: 'Sales',
                data: [], // Dynamic sales data
                backgroundColor: 'rgba(54, 162, 235, 0.5)', // Blue
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1,
            },
            {
                label: 'Net Profit',
                data: [], // Dynamic net profit data
                backgroundColor: 'rgba(75, 192, 192, 0.5)', // Green
                borderColor: 'rgba(75, 192, 192, 1)',
                borderWidth: 1,
            },
        ],
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'top', // Legend position
            },
            tooltip: {
                callbacks: {
                    label: function (context) {
                        // Add the Rupee sign before each value
                        const value = context.raw || 0;
                        return `${context.dataset.label}: ₹ ${value}`;
                    },
                },
            },
        },
        scales: {
            y: {
                beginAtZero: true, // Start y-axis at 0
                ticks: {
                    callback: function (value) {
                        // Add Rupee sign to y-axis ticks
                        return `₹ ${value}`;
                    },
                },
            },
        },
    },
});

// Function to update the chart with the fetched data
function updateChart(data) {
    // Calculate Net Profit dynamically (Sales - Expenses)
    const netProfit = data.sales.map((sale, index) => sale - data.expenses[index]);

    // Update chart labels and data
    expenseSalesChart.data.labels = data.dates;
    expenseSalesChart.data.datasets[0].data = data.expenses; // Expenses data
    expenseSalesChart.data.datasets[1].data = data.sales; // Sales data
    expenseSalesChart.data.datasets[2].data = netProfit; // Net Profit data

    // Refresh the chart
    expenseSalesChart.update();
}

// Fetch and display the chart data on page load (default to 'daily')
fetchDailyData();
</script>
<script>

// Add event listeners to buttons
document.getElementById('dailyprodBtn').addEventListener('click', () => {
    fetchDailyTopProduct(); // Fetch and update chart with daily data
});

document.getElementById('weeklyprodBtn').addEventListener('click', () => {
    fetchWeeklyTopProduct(); // Fetch and update chart with weekly data
});

document.getElementById('monthlyprodBtn').addEventListener('click', () => {
    fetchMonthlyTopProduct(); // Fetch and update chart with monthly data
});

async function fetchDailyTopProduct() {
    const url = '<?php echo base_url("index.php/home/getDailyTopProduct");?>'; // CI3 route for fetching daily top product data
    const response = await fetch(url);
    const data = await response.json();
    updateTopProductChart(data); // Update the chart with the fetched data
}
async function fetchWeeklyTopProduct() {
    const url = '<?php echo base_url("index.php/home/getWeeklyTopProduct");?>'; // CI3 route for fetching daily top product data
    const response = await fetch(url);
    const data = await response.json();
    updateTopProductChart(data); // Update the chart with the fetched data
}
async function fetchMonthlyTopProduct() {
    const url = '<?php echo base_url("index.php/home/getMonthlyTopProduct");?>'; // CI3 route for fetching daily top product data
    const response = await fetch(url);
    const data = await response.json();
    updateTopProductChart(data); // Update the chart with the fetched data
}

// Store fetched data for dynamic access
let fetchedDates = []; // To store the `data.dates`

// Initialize the chart
const ctx1 = document.getElementById('topProductChart').getContext('2d');
const topProductChart = new Chart(ctx1, {
    type: 'bar', // Bar chart
    data: {
        labels: [], // Dynamic labels (top product names)
        datasets: [
            {
                label: 'Total Quantity Sold',
                data: [], // Dynamic total quantity data
                backgroundColor: 'rgba(54, 162, 235, 0.5)', // Blue
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1,
            },
        ],
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'top', // Legend position
            },
            tooltip: {
                callbacks: {
                    title: function (context) {
                        // Show menu name as title
                        return `Top Product: ${context[0].label}`;
                    },
                    label: function (context) {
                        const value = context.raw || 0;
                        if (context.dataset.label === 'Total Quantity Sold') {
                            return `Quantity Sold: ${value}`;
                        }
                        return '';
                    },
                },
            },
            datalabels: {
                color: 'black', // Label color
                anchor: 'center', // Center the label on the bar
                align: 'end', // Align label vertically at the top of the bar
                rotation: -90, // Rotate the label for vertical alignment
                formatter: function (value, context) {
                    // Show the product name on the bar
                    return context.chart.data.labels[context.dataIndex];
                },
            },
        },
        scales: {
            x: {
                beginAtZero: true, // Ensure the chart starts from zero
                ticks: {
                    callback: function (value, index) {
                        // Display dates below bars
                        return fetchedDates[index] ? fetchedDates[index] : ''; // Use fetched dates
                    },
                },
            },
            y: {
                beginAtZero: true, // Start y-axis at 0
                ticks: {
                    precision: 0, // Ensure no decimals are shown
                    callback: function (value) {
                        return Number(value); // Convert the value to an integer
                    },
                },
            },
        },
    },
    plugins: [ChartDataLabels], // Add the data labels plugin
});

// Function to update the chart with the fetched data
function updateTopProductChart(data) {
    // Update chart labels and data
    topProductChart.data.labels = data.top_products; // Top product names
    topProductChart.data.datasets[0].data = data.total_quantity;

    // Update the `fetchedDates` array
    fetchedDates = data.dates;

    // Refresh the chart
    topProductChart.update();
}

// Fetch and display the chart data on page load (default to 'daily')
fetchDailyTopProduct();
</script>
