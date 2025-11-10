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
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css">
	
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

	.bottom-section {
		display: flex;
		justify-content: space-between;
		margin-top: 10px;
	}

	/* Professional Header Styles */
	.pcoded-header {
		background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%) !important;
		border-bottom: 3px solid #06b6d4;
		box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
		padding: 0 16px !important;
		min-height: 55px;
	}

	.pcoded-header .m-header {
		width: auto;
		min-width: 200px;
		padding: 0 16px;
	}

	.pcoded-header .m-header h4 {
		color: #ffffff;
		font-size: 16px;
		font-weight: 700;
		letter-spacing: 0.3px;
		margin: 0;
		text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
	}
	
	.pcoded-header .m-header h4 i {
		font-size: 16px;
		margin-right: 6px;
	}

	.header-actions-container {
		display: flex;
		align-items: center;
		gap: 8px;
		padding-right: 8px;
	}

	.header-time-display {
		display: flex;
		align-items: center;
		gap: 6px;
		padding: 6px 12px;
		background: rgba(6, 182, 212, 0.2);
		border: 1px solid rgba(6, 182, 212, 0.4);
		border-radius: 8px;
		box-shadow: 0 2px 8px rgba(6, 182, 212, 0.2);
		backdrop-filter: blur(10px);
		white-space: nowrap;
	}

	.header-time-display i {
		color: #22d3ee;
		font-size: 12px;
	}

	.header-time-display span {
		color: #ffffff;
		font-weight: 600;
		font-size: 11px;
		letter-spacing: 0.2px;
	}

	.header-btn {
		display: inline-flex;
		align-items: center;
		gap: 6px;
		padding: 6px 12px;
		border-radius: 8px;
		font-weight: 600;
		font-size: 11px;
		text-decoration: none;
		transition: all 0.3s ease;
		white-space: nowrap;
		box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
		border: none;
		line-height: 1.2;
	}

	.header-btn-primary {
		background: linear-gradient(135deg, #0891b2, #0e7490);
		color: #ffffff;
	}

	.header-btn-primary:hover {
		background: linear-gradient(135deg, #0e7490, #155e75);
		transform: translateY(-2px);
		box-shadow: 0 6px 16px rgba(8, 145, 178, 0.4);
		color: #ffffff;
		text-decoration: none;
	}

	.header-btn-danger {
		background: linear-gradient(135deg, #dc2626, #b91c1c);
		color: #ffffff;
	}

	.header-btn-danger:hover {
		background: linear-gradient(135deg, #b91c1c, #991b1b);
		transform: translateY(-2px);
		box-shadow: 0 6px 16px rgba(220, 38, 38, 0.4);
		color: #ffffff;
		text-decoration: none;
	}

	.header-btn i {
		font-size: 11px;
	}

	/* Responsive Header Design */
	@media (max-width: 991px) {
		.pcoded-header {
			padding: 0 12px !important;
			min-height: 50px;
		}
		.pcoded-header .m-header {
			min-width: 180px;
			padding: 0 12px;
		}
		.pcoded-header .m-header h4 {
			font-size: 15px;
		}
		.header-actions-container {
			flex-wrap: wrap;
			gap: 6px;
			padding-right: 4px;
		}
		.header-time-display {
			padding: 5px 10px;
			font-size: 11px;
		}
		.header-time-display span {
			font-size: 10px;
		}
		.header-btn {
			padding: 5px 10px;
			font-size: 10px;
		}
		.header-btn span {
			display: none;
		}
		.header-btn i {
			margin: 0;
			font-size: 10px;
		}
	}

	@media (max-width: 767px) {
		.pcoded-header {
			padding: 0 10px !important;
			min-height: 48px;
		}
		.pcoded-header .m-header {
			min-width: 140px;
			padding: 0 8px;
		}
		.pcoded-header .m-header h4 {
			font-size: 14px;
		}
		.pcoded-header .m-header h4 i {
			font-size: 14px;
			margin-right: 4px;
		}
		.header-actions-container {
			gap: 6px;
		}
		.header-time-display {
			padding: 5px 10px;
		}
		.header-time-display i {
			font-size: 11px;
		}
		.header-time-display span {
			font-size: 10px;
		}
		.header-btn {
			padding: 5px 10px;
			font-size: 10px;
			border-radius: 6px;
		}
		.header-btn i {
			font-size: 10px;
		}
	}

	@media (max-width: 575px) {
		.pcoded-header {
			flex-direction: column;
			padding: 8px 10px !important;
			min-height: auto;
		}
		.pcoded-header .m-header {
			width: 100%;
			padding: 0 0 8px 0;
			justify-content: center;
		}
		.pcoded-header .m-header h4 {
			font-size: 14px;
		}
		.collapse.navbar-collapse {
			width: 100%;
			justify-content: center !important;
		}
		.header-actions-container {
			width: 100%;
			justify-content: center;
			gap: 6px;
		}
		.header-time-display {
			flex: 1;
			justify-content: center;
			padding: 5px 10px;
		}
		.header-btn {
			flex: 1;
			justify-content: center;
			padding: 5px 10px;
			font-size: 10px;
		}
		.header-btn i {
			font-size: 10px;
		}
	}
</style>
</head>
<body class="">
	
	<!-- [ Header ] start -->
	<header class="navbar pcoded-header navbar-expand-lg navbar-light header-dark">
		<div class="m-header" style="display: flex; align-items: center; flex-shrink: 0;">
			<h4><i class="fa-solid fa-hotel" style="margin-right: 10px; color: #22d3ee;"></i>Hotel Name</h4>
		</div>
		<div class="collapse navbar-collapse" style="flex: 1; display: flex; justify-content: flex-end; align-items: center; min-width: 0;">
			<div class="header-actions-container">
				<div class="header-time-display">
					<i class="feather icon-clock"></i>
					<span id="currentTime"></span>
				</div>
				<?php 
					$logged_in = $this->session->userdata('logged_in');
					$department_id = isset($logged_in['department_id']) ? $logged_in['department_id'] : null;

					if ($department_id >= 1 && $department_id <= 5) {
				?>
				<a href="<?php echo base_url('index.php/home'); ?>" class="header-btn header-btn-primary">
					<i class="fa-solid fa-user-tie"></i>
					<span>Admin Panel</span>
				</a>
				<?php } ?>
				<a href="<?php echo base_url('index.php/login/logout'); ?>" class="header-btn header-btn-danger">
					<i class="fa-solid fa-right-from-bracket"></i>
					<span>Logout</span>
				</a>
			</div>
		</div>			
	</header>
	<!-- [ Header ] end -->
	<!-- [ Main Content ] start -->
	<div class="pcoded-main-container" style="margin-left: 5px;">
		<div class="pcoded-content">