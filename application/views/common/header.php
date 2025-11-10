<!DOCTYPE html>
<html lang="en">

<head>
    <title></title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="description" content="" />
    <meta name="keywords" content="">
    <meta name="author" content="Phoenixcoded" />
    <!-- Favicon icon -->
    <link rel="icon" href="assets/images/favicon.ico" type="image/x-icon">

    <!-- vendor css -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
	<link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
	<!-- Buttons CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.dataTables.min.css">
	
    <link rel="stylesheet" href="<?php echo base_url('assets/css/style.css'); ?>">
    
    <!-- CSRF Protection - Token variables (AJAX setup in footer) -->
    <script>
        // CSRF Token variables for reference
        var csrfTokenName = '<?php echo $this->security->get_csrf_token_name(); ?>';
        var csrfTokenValue = '<?php echo $this->security->get_csrf_hash(); ?>';
    </script>
    
<style>
	.top-section {
		display: flex;
		justify-content: space-between;
		margin-bottom: 10px;
	}

	/* Align the bottom section to split between info and pagination */
	.bottom-section {
		display: flex;
		justify-content: space-between;
		margin-top: 10px;
	}

	/* Logout Button Styling to Match Theme */
	.logout-btn {
		display: inline-flex !important;
		align-items: center;
		gap: 6px;
		padding: 8px 16px;
		background: linear-gradient(135deg, #dc2626, #b91c1c) !important;
		color: white !important;
		border: none;
		border-radius: 8px;
		font-weight: 600;
		font-size: 13px;
		text-decoration: none;
		transition: all 0.3s ease;
		box-shadow: 0 2px 8px rgba(220, 38, 38, 0.3);
	}

	.logout-btn:hover {
		background: linear-gradient(135deg, #b91c1c, #991b1b) !important;
		color: white !important;
		text-decoration: none;
		transform: translateY(-2px);
		box-shadow: 0 4px 12px rgba(220, 38, 38, 0.4);
	}

	.logout-btn:active {
		transform: translateY(0);
		box-shadow: 0 2px 6px rgba(220, 38, 38, 0.3);
	}

	.logout-btn i {
		font-size: 14px;
	}
</style>
</head>
<body class="">
	<?php 
		$logged_in = $this->session->userdata('logged_in');
		$name = isset($logged_in['name']) ? $logged_in['name'] : null;
		$mobile = isset($logged_in['mobile']) ? $logged_in['mobile'] : null;
		$department_id = isset($logged_in['department_id']) ? $logged_in['department_id'] : null;
	?>
	<!-- [ navigation menu ] start -->
	<nav class="pcoded-navbar  ">
		<div class="navbar-wrapper  ">
			<div class="navbar-content scroll-div " >
				<div class="">
					<div class="main-menu-header">
						<img class="img-radius" src="<?php echo base_url('assets/images/user/male_profile.jpg'); ?>" alt="User-Profile-Image">
						<div class="user-details">
							<span><?php echo $name; ?></span>
							<div id="more-details"><?php echo $mobile; ?></div>
							<div id="more-details" style="margin-top: 10px;">
								<a href="<?php echo base_url('index.php/login/logout')?>" class="logout-btn"><i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i> Logout</a>
							</div>
							<!-- <i class="fa fa-chevron-right m-l-5"></i> -->
						</div>
					</div>
				</div>
				
				<ul class="nav pcoded-inner-navbar ">
					<li class="nav-item pcoded-menu-caption">
						<label>Navigation</label>
					</li>
					<li class="nav-item">
					    <a href="<?php echo base_url(); ?>" class="nav-link "><span class="pcoded-micon"><i class="feather icon-home"></i></span><span class="pcoded-mtext">Home</span></a>
					</li>
					<li class="nav-item">
					    <a href="<?php echo base_url('index.php/home/bill_dashboard'); ?>" class="nav-link "><span class="pcoded-micon"><i class="fa-solid fa-file-invoice-dollar"></i></span><span class="pcoded-mtext">Bill Dashboard</span></a>
					</li>
					<?php if ($department_id != 10) { ?>
					<li class="nav-item">
					    <a href="<?php echo base_url('index.php/home/expense_list'); ?>" class="nav-link ">
							<span class="pcoded-micon"><i class="fa-solid fa-indian-rupee-sign"></i></span>
							<span class="pcoded-mtext">Expense Manager</span>
						</a>
					</li>
					<li class="nav-item">
					    <a href="<?php echo base_url('index.php/home/staff_list'); ?>" class="nav-link ">
							<span class="pcoded-micon"><i class="fa-solid fa-users"></i></span>
							<span class="pcoded-mtext">Staff Manager</span>
						</a>
					</li>
					<li class="nav-item">
					    <a href="<?php echo base_url('index.php/home/menu_list'); ?>" class="nav-link ">
							<span class="pcoded-micon"><i class="fa-solid fa-utensils"></i></span>
							<span class="pcoded-mtext">Menu Manager</span>
						</a>
					</li>
					<li class="nav-item">
					    <a href="<?php echo base_url('index.php/home/menucard'); ?>" class="nav-link ">
							<span class="pcoded-micon"><i class="fa-solid fa-book-open"></i></span>
							<span class="pcoded-mtext">Menu Card</span>
						</a>
					</li>
					<li class="nav-item">
					    <a href="<?php echo base_url('index.php/home/bill_history'); ?>" class="nav-link ">
							<span class="pcoded-micon"><i class="fa-solid fa-clock-rotate-left"></i></span>
							<span class="pcoded-mtext">Bill History</span>
						</a>
					</li>
					<?php } ?>
					<?php if ($department_id == 1 || $department_id == 10) { ?>
					<li class="nav-item">
					    <a href="<?php echo base_url('index.php/home/kitchen'); ?>" class="nav-link ">
							<span class="pcoded-micon"><i class="fa-solid fa-kitchen-set"></i></span>
							<span class="pcoded-mtext">Kitchen Updates</span>
						</a>
					</li>
					<?php } ?>
					<?php if ($department_id == 1 && $department_id != 10) { ?>
					<li class="nav-item">
					    <a href="<?php echo base_url('index.php/home/reports'); ?>" class="nav-link ">
							<span class="pcoded-micon"><i class="fa-solid fa-circle-info"></i></span>
							<span class="pcoded-mtext">Reports</span>
						</a>
					</li>
					<li class="nav-item">
					    <a href="<?php echo base_url('index.php/home/activity_log'); ?>" class="nav-link ">
							<span class="pcoded-micon"><i class="fa-solid fa-list-check"></i></span>
							<span class="pcoded-mtext">Activity Log</span>
						</a>
					</li>
					<?php } ?>
				</ul>
				<div style="position: fixed; bottom: 10px; left: 20px;">
					<small class="text-muted">Powered by <a class="text-primary" style="text-decoration:none;">Flairbyte Technologies </a></small>
				</div>

				
			</div>
		</div>
	</nav>
	<!-- [ navigation menu ] end -->
	<!-- [ Header ] start -->
	<header class="navbar pcoded-header navbar-expand-lg navbar-light header-dark">
		
			
				<div class="m-header">
					<a class="mobile-menu" id="mobile-collapse" href="#!"><span></span></a>
					<a href="#!" class="b-brand"><h4 style="color:white;">Hotel Name</h4>
						<!-- ========   change your logo hear   ============ -->
						<!-- <img src="<?= base_url('assets/images/logo.png'); ?>" alt="" class="logo">
						<img src="<?= base_url('assets/images/logo-icon.png'); ?>" alt="" class="logo-thumb"> -->
					</a>
					<a href="#!" class="mob-toggler">
						<i class="feather icon-more-vertical"></i>
					</a>
				</div>
				<div class="collapse navbar-collapse">
                <ul class="navbar-nav mr-auto">
						<li>
                            <h4 class="text-primary"></h4>
						</li>
					</ul>
					<ul class="navbar-nav ml-auto">
						<li>
							<div class="dropdown drp-user">
								<a href="#" class="dropdown-toggle" data-toggle="dropdown">
									<i class="feather icon-clock"></i>
								</a>
                                <span id="currentTime"></span>
							</div>
						</li>
					</ul>
				</div>
				
			
	</header>
	<!-- [ Header ] end -->
	<!-- [ Main Content ] start -->
	<div class="pcoded-main-container">
		<div class="pcoded-content">