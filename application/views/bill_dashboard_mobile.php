<!DOCTYPE html>
<html lang="en">

<head>
    <title>Bill Dashboard - HotelPro</title>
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
    
    <!-- CSRF Protection - Token variables (required for csrfFetch function) -->
    <script>
        // CSRF Token variables for AJAX requests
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
.faded-border {
  position: relative;
}

.faded-border::after {
  content: '';
  position: absolute;
  top: 0;
  right: 0;
  bottom: 0;
  width: 4px; /* Adjust the border width */
  background: linear-gradient(
    to bottom,
    transparent,  /* Start transparent */
    white 50%,    /* Solid color in the middle */
    transparent   /* End transparent */
  );
}

</style>
<style>
    :root {
        /* Match desktop dashboard palette exactly */
        --bg: #f8fafc;
        --card: #ffffff;
        --text: #1e293b;
        --text-light: #64748b;
        --muted: #94a3b8;
        --primary: #0891b2;
        --primary-dark: #0e7490;
        --primary-light: #06b6d4;
        --primary-50: #ecfeff;
        --success: #10b981;
        --success-light: #34d399;
        --danger: #ef4444;
        --border: #e2e8f0;
        --border-light: #f1f5f9;
        --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.08);
        --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        --shadow-md: 0 10px 15px rgba(0, 0, 0, 0.1);
        --shadow-lg: 0 20px 25px rgba(0, 0, 0, 0.15);
        --radius: 10px;
        --radius-sm: 8px;
        --radius-lg: 14px;
    }

    html, html * {
        scroll-behavior: auto !important;
    }

    body, .pcoded-content {
        background: #f8fafc !important;
        color: var(--text);
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        min-height: 100vh;
        scroll-behavior: auto !important;
    }

    /* Mobile app shell */
    .app-shell {
        display: flex;
        flex-direction: column;
        min-height: 100vh;
        gap: 12px;
        padding-top: 20px;
        padding-bottom: 20px;
    }

    .app-header {
        position: sticky;
        top: 0;
        z-index: 50;
        background: #ffffff;
        border: none;
        border-left: 5px solid var(--primary);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow);
        padding: 12px 16px;
        margin: 0 12px 12px 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: relative;
        overflow: hidden;
    }
    
    .app-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--primary), var(--primary-light));
    }
    
    .app-title { 
        font-weight: 700; 
        letter-spacing: .3px; 
        color: var(--text); 
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .app-title i {
        color: var(--primary);
    }
    
    .app-subtitle { 
        font-size: 12px; 
        color: var(--text-light); 
        margin: 0; 
    }

    .app-body { flex: 1; padding: 0 12px 12px 12px; }

    .card-mobile {
        border-radius: var(--radius-lg) !important;
        background: #ffffff !important;
        border: 1px solid var(--border) !important;
        box-shadow: var(--shadow) !important;
        padding: 16px;
        position: relative;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        overflow: hidden;
    }
    
    .card-mobile::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--primary), var(--primary-light));
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .card-mobile:hover::before {
        opacity: 1;
    }

    label { 
        color: var(--text); 
        font-size: 12px; 
        margin-bottom: 6px; 
        font-weight: 600;
    }
    
    .form-control {
        background: #ffffff;
        border: 1px solid var(--border);
        color: var(--text);
        border-radius: var(--radius-sm);
        height: 40px;
        transition: all 0.2s ease;
    }
    
    .form-control:focus { 
        background: #ffffff; 
        border-color: var(--primary); 
        box-shadow: 0 0 0 3px var(--primary-50); 
        outline: none;
    }
    
    .choices__inner { 
        background: #ffffff !important; 
        border: 1px solid var(--border) !important; 
        color: var(--text) !important; 
        border-radius: var(--radius-sm) !important; 
    }
    
    .is-open .choices__list--dropdown { 
        background: #ffffff !important; 
        border-color: var(--border) !important; 
    }

    .input-group .btn {
        border-color: var(--border) !important;
        color: var(--text);
        background: #ffffff;
    }

    .btn-primary {
        background: var(--primary);
        border: none;
        color: #fff !important;
        box-shadow: var(--shadow);
        border-radius: var(--radius-sm);
        height: 44px;
        font-weight: 600;
        transition: all 0.2s ease;
    }
    
    .btn-primary:hover { 
        background: var(--primary-dark);
        box-shadow: var(--shadow-md);
        transform: translateY(-1px);
    }
    
    .btn-primary:active {
        transform: translateY(0);
    }

    .controls-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 12px;
    }

    .pill-total {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 14px;
        border-radius: var(--radius);
        background: var(--primary-50);
        border: 1px solid var(--primary);
        color: var(--primary-dark);
        min-width: 140px;
        justify-content: center;
        font-weight: 700;
        box-shadow: var(--shadow-sm);
    }

    .table-mobile { 
        width: 100%; 
        border-collapse: separate; 
        border-spacing: 0 8px; 
    }
    
    .table-mobile thead th { 
        color: var(--text); 
        font-size: 12px; 
        font-weight: 700; 
        background: var(--primary-50); 
        border: 1px solid var(--border); 
        padding: 10px 8px;
    }
    
    .table-mobile tbody tr { 
        background: #ffffff; 
        border: 1px solid var(--border); 
        border-radius: var(--radius-sm); 
    }
    
    .table-mobile td, .table-mobile th { 
        padding: 10px 8px; 
    }
    
    .table-mobile .qty-input { 
        max-width: 98px; 
    }

    /* Fixed bottom bar */
    .bottom-bar {
        position: sticky;
        bottom: 0;
        background: #ffffff;
        border-top: 1px solid var(--border);
        box-shadow: 0 -2px 8px rgba(0, 0, 0, 0.05);
        padding: 10px 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .btn-wide { 
        width: 100%; 
        height: 44px; 
        border-radius: var(--radius-sm); 
    }

    /* Only show this mobile view; you can serve this file on mobile routes */
    @media (min-width: 768px) {
        .only-mobile-note { display: block; color: #f59e0b; margin-bottom: 8px; }
    }
    /* Make modal bodies scrollable within viewport */
    #addItemsModal .modal-body {
        max-height: calc(100vh - 220px);
        overflow-y: auto;
    }
    #addItemsModal .modal-dialog {
        margin: 10px;
    }
    /* Mobile-native qty controls inside table rows */
    .qty-inline { display: flex; align-items: center; justify-content: center; gap: 0px; }
    .qty-btn-sm {
        width: 36px; 
        height: 36px; 
        border-radius: var(--radius-sm); 
        border: 1px solid var(--border) !important;
        background: #ffffff; 
        color: var(--text); 
        box-shadow: var(--shadow-sm);
        padding: 0; 
        line-height: 1; 
        font-size: 18px;
        transition: all 0.2s ease;
    }
    
    .qty-btn-sm:hover {
        background: var(--primary-50);
        border-color: var(--primary);
    }
    
    .qty-btn-sm:active { 
        transform: scale(0.98); 
    }
    
    .qty-input-sm { 
        width: 72px; 
        height: 36px; 
        border-radius: var(--radius-sm) !important; 
        font-weight: 700; 
        border: 1px solid var(--border);
    }

	/* Header pills - keep in one line; trim labels on very small widths */
	.header-actions { flex-wrap: nowrap !important; white-space: nowrap !important; overflow: hidden; }
	.header-pill .lbl { display: inline; }
	@media (max-width: 420px) {
		.header-pill .lbl { display: none; }
		/* Always show full timestamp text */
		.header-pill .lbl.time-full { display: inline !important; }
	}
</style>
</head>
<body class="">
	
	<!-- [ Header ] start -->
	<header class="navbar pcoded-header navbar-light header-dark" style="padding: 8px 12px;">
		<div style="width:100%;">
			<div style="display:flex; align-items:center; justify-content:center;">
				<h4 style="color:white; margin: 0;">Hotel Name</h4>
			</div>
			<div class="header-actions" style="display:flex; align-items:center; justify-content:center; gap:12px; flex-wrap:wrap; margin-top:6px;">
				<?php 
					$logged_in = $this->session->userdata('logged_in');
					$department_id = isset($logged_in['department_id']) ? $logged_in['department_id'] : null;
					if ($department_id >= 1 && $department_id <= 5) {
				?>
					<a href="<?php echo base_url('index.php/home'); ?>" title="Admin Login" aria-label="Admin Login"
						class="header-pill" style="display:inline-flex; align-items:center; gap:8px; padding:8px 14px; border-radius:9999px; color:#ffffff; text-decoration:none; background:rgba(255,255,255,0.14); border:1px solid rgba(255,255,255,0.55); box-shadow:0 4px 10px rgba(2,6,23,0.18);">
						<i class="fa-solid fa-user-tie"></i>
						<span class="lbl" style="font-weight:700; letter-spacing:.2px;">Admin Login</span>
					</a>
				<?php } ?>
				<a href="<?php echo base_url('index.php/login/logout'); ?>" title="Logout" aria-label="Logout"
					class="header-pill" style="display:inline-flex; align-items:center; gap:8px; padding:8px 14px; border-radius:9999px; color:#ffffff; text-decoration:none; background:rgba(239,68,68,0.9); border:1px solid rgba(255,255,255,0.55); box-shadow:0 4px 10px rgba(2,6,23,0.18);">
					<i class="fa-solid fa-right-from-bracket"></i>
					<span class="lbl" style="font-weight:700; letter-spacing:.2px;">Logout</span>
				</a>
				<span class="header-pill" style="display:inline-flex; align-items:center; gap:8px; padding:6px 12px; border-radius:9999px; color:#ffffff; background:rgba(255,255,255,0.12); border:1px solid rgba(255,255,255,0.45);">
					<i class="feather icon-clock"></i>
					<span class="lbl time-full" id="currentTime"></span>
				</span>
			</div>
		</div>
	</header>
	<!-- [ Header ] end -->
	<!-- [ Main Content ] start -->
	<div class="pcoded-main-container mt-5" style="margin-left: 5px;">
		<div class="pcoded-content">
<div class="app-shell">
    <div class="app-header">
        <div>
            <h4 class="app-title">
                <i class="fa-solid fa-file-invoice-dollar"></i> Bill Desk
            </h4>
            <div class="app-subtitle">Bill Entry</div>
        </div>
    </div>

    <div class="app-body">
        <div class="only-mobile-note" style="display:none;">This is a mobile-focused view.</div>

        <?php $table_id = $this->uri->segment(3); ?>
        <div class="card-mobile" style="margin-bottom:12px;">
            <div style="display:flex; align-items:center; justify-content:space-between; gap:8px; margin-bottom:8px;">
                <div style="font-weight:700;">Tables</div>
                <div style="font-size:12px;">
                    Select a table to start billing
                </div>
            </div>
            <div style="color:#0c4bb7; font-size:12px; margin-bottom:12px;">Tap a table below. You can switch anytime.</div>

            <div style="display:flex; align-items:center; justify-content:space-between; margin:4px 0 8px 0;">
                <div style="color:#0f1c4d; font-weight:700;">Regular Tables</div>
            </div>
            <div id="regularTablesWrap" class="table-grid" style="display:grid; grid-template-columns: repeat(3, 1fr); gap:10px;">
                <?php foreach ($tables as $table) { if($table['category'] == 'Regular'){ ?>
                    <a href="#" class="table-tile-link" data-table-id="<?= $table['table_id'] ?>" data-table-name="<?= htmlspecialchars($table['name'], ENT_QUOTES, 'UTF-8') ?>" style="text-decoration:none;">
                        <div class="card-mobile" style="padding:10px; text-align:center; background:#ffffff; cursor: pointer;">
                            <div style="color:var(--text); font-weight:700; font-size:15px;"><?php echo $table['name'];?></div>
                            <div style="font-size:11px; color: <?php echo ($table['status'] == 'occupied') ? 'var(--success)' : 'var(--primary)'; ?>; font-weight: 600;">
                                <?php echo ($table['status'] == 'occupied') ? 'Occupied' : 'Available'; ?>
                            </div>
                        </div>
                    </a>
                <?php } else{} } ?>
            </div>

            <div style="display:flex; align-items:center; justify-content:space-between; margin:16px 0 8px 0;">
                <div style="color:#0f1c4d; font-weight:700;">Parcel Tables</div>
            </div>
            <div id="parcelTablesWrap" class="table-grid" style="display:grid; grid-template-columns: repeat(3, 1fr); gap:10px;">
                <?php foreach ($tables as $table) { if($table['category'] == 'Parcel'){ ?>
                    <a href="#" class="table-tile-link" data-table-id="<?= $table['table_id'] ?>" data-table-name="<?= htmlspecialchars($table['name'], ENT_QUOTES, 'UTF-8') ?>" style="text-decoration:none;">
                        <div class="card-mobile" style="padding:10px; text-align:center; background:#ffffff; cursor: pointer;">
                            <div style="color:var(--text); font-weight:700; font-size:15px;"><?php echo $table['name'];?></div>
                            <div style="font-size:11px; color: <?php echo ($table['status'] == 'occupied') ? 'var(--success)' : 'var(--primary)'; ?>; font-weight: 600;">
                                <?php echo ($table['status'] == 'occupied') ? 'Occupied' : 'Available'; ?>
                            </div>
                        </div>
                    </a>
                <?php } else{} }?>
            </div>
        </div>

        <input type="hidden" value="<?php echo $table_id = $this->uri->segment(3); ?>" id="table_id">
    </div>

    <!-- Footer -->
    <div class="app-footer" style="padding: 12px; text-align: center; border-top: 1px solid var(--border); background: var(--card); margin-top: auto;">
        <small style="color: var(--text-light); font-size: 11px;">
            Powered by <a href="https://flairbyte.in" target="_blank" rel="noopener noreferrer" style="color: var(--primary); text-decoration: none; font-weight: 600;">FlairByte Technologies Pvt Ltd</a>
        </small>
    </div>
</div>

<?php $this->load->view('common/footer'); ?>
<script>
    // Helper function to escape HTML
    function escapeHtml(text) {
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return text.replace(/[&<>"']/g, m => map[m]);
    }
    
    // Full timestamp updater (updates every second)
    (function() {
        function updateClock() {
            var el = document.getElementById('currentTime');
            if (!el) return;
            try {
                var now = new Date();
                var months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
                var weekdays = ['Sun','Mon','Tue','Wed','Thu','Fri','Sat'];
                var dd = String(now.getDate()).padStart(2, '0');
                var mon = months[now.getMonth()];
                var yyyy = now.getFullYear();
                var hh = now.getHours();
                var mm = String(now.getMinutes()).padStart(2, '0');
                var ss = String(now.getSeconds()).padStart(2, '0');
                var ampm = hh >= 12 ? 'PM' : 'AM';
                var hour12 = hh % 12; if (hour12 === 0) hour12 = 12;
                var hhStr = String(hour12).padStart(2, '0');
                var wk = weekdays[now.getDay()];
                el.textContent = wk + ', ' + dd + ' ' + mon + ' ' + yyyy + ' ' + hhStr + ':' + mm + ':' + ss + ' ' + ampm;
            } catch (e) {
                el.textContent = new Date().toLocaleString();
            }
        }
        updateClock();
        setInterval(updateClock, 1000);
    })();
    // Open modal with add-items UI when clicking a table tile (mobile)
    document.addEventListener('click', function(e) {
        var link = e.target.closest('.table-tile-link');
        if (!link) return;
        e.preventDefault();
        var tableId = link.getAttribute('data-table-id');
        var tableName = link.getAttribute('data-table-name');
        if (!tableName || tableName === '') {
            try { tableName = (link.textContent || '').trim(); } catch (err) { tableName = ''; }
        }
        if (!tableName || tableName === '') { tableName = 'Table ' + tableId; }
        var hiddenTable = document.getElementById('table_id');
        if (hiddenTable) hiddenTable.value = tableId;
        window.currentTableName = tableName;
        // Keep header static; show table name only in modal
        // Load items to right area in modal
        fetchBillTempData(tableId);
        openAddItemsModal(tableId, tableName);
        try { setTimeout(function(){ updateOverallTotal(); }, 50); } catch (e) {}
    });

    function openAddItemsModal(tableId, tableName) {
        try {
            var modal = document.getElementById('addItemsModal');
            if (!modal) return;
            var title = modal.querySelector('#addItemsModalLabel');
            // Derive a robust table label from passed name, stored global, or tile text
            var resolvedName = (tableName && tableName.trim()) ? tableName.trim() : (window.currentTableName || (function(){
                try{
                    var link = document.querySelector('.table-tile-link[data-table-id="'+tableId+'"]');
                    if (link) {
                        var txt = (link.getAttribute('data-table-name') || link.textContent || '').trim();
                        if (txt) return txt;
                    }
                } catch (e) {}
                return 'Table ' + tableId;
            })());
            if (title) title.textContent = 'Add Items - ' + resolvedName;
            window.currentTableName = resolvedName;
            if (window.jQuery && typeof jQuery === 'function') {
                jQuery('#addItemsModal').off('shown.bs.modal.__setTitle').on('shown.bs.modal.__setTitle', function(){
                    var t = document.querySelector('#addItemsModalLabel');
                    if (t) { t.textContent = 'Table No. - ' + (window.currentTableName || ('Table ' + tableId)); }
                    try { updateAddButtonState(); } catch (e) {}
                    try { updateOverallTotal(); } catch (e) {}
                });
            }
            updateAddButtonState();
            $('#addItemsModal').modal('show');
        } catch (e) {}
    }
    // Reuse same script logic as desktop, with minor additions to sync bottom total
    document.addEventListener('DOMContentLoaded', function() {
        var selectElement = document.getElementById('SelectItem');
        if (selectElement) {
            try {
                // Keep a reference to Choices for reliable resets
                window.selectItemChoices = new Choices(selectElement, {
                    searchEnabled: true,
                    removeItemButton: true,
                    placeholder: true,
                    placeholderValue: 'Select an item',
                    shouldSort: false
                });
            } catch (e) {}
        }
        updateAddButtonState();
    });

    try {
        var addBtn = document.getElementById('addBtn');
        var tableIdHidden = document.getElementById('table_id');
        if (addBtn && tableIdHidden) {
            if (!tableIdHidden.value || tableIdHidden.value === '0') {
                addBtn.setAttribute('disabled', 'disabled');
            } else {
                addBtn.removeAttribute('disabled');
            }
        }
    } catch (e) {}

    let selectedRate = 0;

    function updateDisplayedTotals(totalSum) {
        var bill = document.getElementById('totalBill');
        if (bill) bill.innerHTML = `<i class="fas fa-indian-rupee-sign"></i> ${Number(totalSum||0).toFixed(2)}`;
        var billBottom = document.getElementById('totalBillBottom');
        if (billBottom) billBottom.innerHTML = `<i class=\"fas fa-indian-rupee-sign\"></i> ${Number(totalSum||0).toFixed(2)}`;
    }

    function updateTotal() {
        const quantity = document.getElementById('quantity').value;
        const totalPrice = selectedRate * quantity;
        document.getElementById('totalPrice').innerText = Number(totalPrice).toFixed(2);
    }

    function incrementQuantity() {
        let quantity = document.getElementById('quantity').value;
        quantity = parseInt(quantity) + 1;
        document.getElementById('quantity').value = quantity;
        updateTotal();
    }

    function decrementQuantity() {
        let quantity = document.getElementById('quantity').value;
        if (quantity > 1) {
            quantity = parseInt(quantity) - 1;
            document.getElementById('quantity').value = quantity;
            updateTotal();
        }
    }

    // Use delegated handler so it works even if modal/Choices re-renders the select
    document.addEventListener('change', function(e) {
        if (e.target && e.target.id === 'SelectItem') {
            var select = e.target;
            const selectedOption = select.options ? select.options[select.selectedIndex] : null;
            const rateAttr = selectedOption ? selectedOption.getAttribute('data-rate') : null;
            selectedRate = rateAttr ? parseFloat(rateAttr) : 0;
            updateTotal();
            updateAddButtonState();
        }
    });

    function updateAddButtonState() {
        var addBtn = document.getElementById('addBtn');
        var tableIdHidden = document.getElementById('table_id');
        var selectEl = document.getElementById('SelectItem');
        if (!addBtn || !tableIdHidden || !selectEl) return;
        var tableOk = !!tableIdHidden.value && tableIdHidden.value !== '0';
        var itemOk = !!selectEl.value && selectEl.value !== '';
        if (tableOk && itemOk) {
            addBtn.removeAttribute('disabled');
        } else {
            addBtn.setAttribute('disabled', 'disabled');
        }
    }

    function addItem() {
        const tableId = document.getElementById('table_id').value;
        const selectedItem = document.getElementById('SelectItem').value;
        const quantity = document.getElementById('quantity').value;
        const note = (document.getElementById('item_note') && document.getElementById('item_note').value) || '';
        
        // Validate inputs
        if (!tableId || tableId === '0') {
            alert('Please select a table first');
            return;
        }
        if (!selectedItem || selectedItem === '') {
            alert('Please select an item to add');
            return;
        }
        if (!quantity || quantity <= 0) {
            alert('Please enter a valid quantity');
            return;
        }
        
        const itemData = {
            tableId: parseInt(tableId, 10) || 0,
            itemId: parseInt(selectedItem, 10) || 0,
            quantity: parseInt(quantity, 10) || 0,
            note: note
        };

        csrfFetch('<?= site_url('home/save_temp_bill') ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(itemData)
        })
        .then(response => {
            // Try to parse JSON even if response is not ok to get error message
            return response.json().then(data => {
                if (!response.ok) {
                    // Response was not ok, but we have JSON data
                    throw new Error(data.message || 'Network response was not ok (Status: ' + response.status + ')');
                }
                return data;
            }).catch(err => {
                // If JSON parsing fails, throw a more descriptive error
                if (!response.ok) {
                    throw new Error('Server error (Status: ' + response.status + '). ' + err.message);
                }
                throw err;
            });
        })
        .then(data => {
            if (data.success) {
                // Keep modal open; just refresh the temp bill list
                fetchBillTempData(tableId);
                // Reset selection and inputs after successful add
                resetAddItemForm();
            } else {
                alert('Error adding item: ' + (data.message || 'Unknown error'));
            }
        })
        .catch(error => {
            console.error('Error adding item:', error);
            alert('Error adding item to the bill: ' + (error.message || 'Please check your connection and try again.'));
        });
    }

    $(document).ready(function() {
        const tableId = document.getElementById('table_id').value;
        if (tableId && tableId !== '0') {
            fetchBillTempData(tableId);
        }
    });

    function fetchBillTempData(tableId) {
        fetch('<?= site_url('home/fetch_temp_bill') ?>/' + tableId)
            .then(response => response.json())
            .then(data => {
                const tableBody = document.getElementById('billTempTableBody');
                tableBody.innerHTML = '';
                let i = 0;
                let totalSum = 0;

                if (data.items && data.items.length > 0) {
                    data.items.forEach(item => {
                        const row = document.createElement('tr');
                        i++;
                        let total = (item.menu_rate * item.quantity);
                        totalSum += total;
                        row.innerHTML = `
                            <td class=\"text-center\"><div>${i}</div><div><a onclick=\"removeItem(${item.id})\"><i class=\"text-danger fa-solid fa-xmark fa-lg\"></i></a></div></td>
                            <td>
                                <input type=\"hidden\" name=\"menu_id[]\" value=\"${item.menu_id}\">
                                <input type=\"hidden\" name=\"menu_name[]\" value=\"${escapeHtml(item.menu_name)}\">
                                <input type=\"hidden\" name=\"menu_rate[]\" value=\"${item.menu_rate}\">
                                <input type=\"hidden\" name=\"quantity[]\" id=\"hidden_quantity_${item.id}\" value=\"${item.quantity}\">
                                ${item.menu_name}<br><small>₹${item.menu_rate}</small>
                            </td>
                            <td class=\"text-center\" style=\"padding: 5px;\">\
                                <div class=\"qty-inline\">\
                                    <button class=\"btn qty-btn-sm\" type=\"button\" onclick=\"updateQuantity(${item.id}, -1)\">−</button>\
                                    <input type=\"number\" class=\"form-control text-center qty-input-sm\" id=\"quantity_${item.id}\" placeholder=\"1\" value=\"${item.quantity}\" data-rate=\"${item.menu_rate}\" data-item-id=\"${item.id}\">\
                                    <button class=\"btn qty-btn-sm\" type=\"button\" onclick=\"updateQuantity(${item.id}, 1)\">+</button>\
                                </div>\
                                <div style=\"margin-top: 4px; font-weight: 700; color: var(--primary-dark); font-size: 13px;\">₹${total.toFixed(2)}</div>\
                            </td>
                        `;
                        tableBody.appendChild(row);
                    });
                    document.getElementById('printBtn').style.display = 'block';
                } else {
                    document.getElementById('printBtn').style.display = 'none';
                }

                updateTotalBill(totalSum);
                updateDisplayedTotals(totalSum);
                var mft = document.getElementById('modalFooterTotal');
                if (mft) { mft.textContent = Number(totalSum||0).toFixed(0); }
                addQuantityEventListeners();
            })
            .catch(() => {});
    }

    function removeItem(itemId) {
        const tableId = document.getElementById('table_id').value;
        csrfFetch('<?= site_url('home/remove_temp_item') ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ itemId: itemId, tableId: tableId })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                fetch('<?= site_url('home/fetch_temp_bill') ?>/' + tableId)
                    .then(response => response.json())
                    .then(tempBillData => {
                        if (tempBillData.items && tempBillData.items.length === 0) {
                            location.reload();
                        } else {
                            fetchBillTempData(tableId);
                        }
                    })
                    .catch(() => alert('Error checking the bill data.'));
            } else {
                alert('Error removing item.');
            }
        })
        .catch(() => {});
    }

    function updateRowTotal(itemId, quantity) {
        const quantityInput = document.getElementById(`quantity_${itemId}`);
        if (quantityInput) {
            const rateAttr = quantityInput.getAttribute('data-rate');
            const rate = rateAttr ? parseFloat(rateAttr) : 0;
            const row = quantityInput.closest('tr');
            const cells = row ? row.querySelectorAll('td') : [];
            const total = rate * quantity;
            
            // Update the total displayed in the quantity column
            const qtyColumn = cells && cells.length >= 3 ? cells[2] : null;
            if (qtyColumn) {
                let totalDiv = qtyColumn.querySelector('div[style*="margin-top: 4px"]');
                if (!totalDiv) {
                    totalDiv = document.createElement('div');
                    totalDiv.style.cssText = 'margin-top: 4px; font-weight: 700; color: var(--primary-dark); font-size: 13px;';
                    qtyColumn.appendChild(totalDiv);
                }
                totalDiv.textContent = '₹' + total.toFixed(2);
            }
        }
    }

    function updateOverallTotal() {
        const tableBody = document.getElementById('billTempTableBody');
        const rows = tableBody.querySelectorAll('tr');
        let totalSum = 0;
        rows.forEach(row => {
            // Get total from the quantity column (3rd column)
            const qtyColumn = row.querySelector('td:nth-of-type(3)');
            if (qtyColumn) {
                const totalDiv = qtyColumn.querySelector('div[style*="margin-top: 4px"]');
                if (totalDiv) {
                    const totalText = totalDiv.textContent.replace('₹', '').trim();
                    const total = parseFloat(totalText) || 0;
                    totalSum += total;
                }
            }
        });
        updateTotalBill(totalSum);
        updateDisplayedTotals(totalSum);
        var mft = document.getElementById('modalFooterTotal');
        if (mft) { mft.textContent = Number(totalSum||0).toFixed(0); }
    }

    function updateQuantity(itemId, delta) {
        const tableId = document.getElementById('table_id').value;
        const quantityInput = document.getElementById(`quantity_${itemId}`);
        const hiddenQuantityInput = document.getElementById(`hidden_quantity_${itemId}`);
        let newQuantity = parseInt(quantityInput.value) + delta;
        if (newQuantity < 1) newQuantity = 1;
        quantityInput.value = newQuantity;
        if (hiddenQuantityInput) {
            hiddenQuantityInput.value = newQuantity;
        }

        updateRowTotal(itemId, newQuantity);
        updateOverallTotal();

        csrfFetch('<?= site_url('home/update_quantity') ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id: itemId, quantity: newQuantity })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update hidden input to keep in sync
                if (hiddenQuantityInput) {
                    hiddenQuantityInput.value = newQuantity;
                }
            } else {
                // Revert on error
                fetchBillTempData(tableId);
            }
        })
        .catch(() => {
            // Revert on error
            fetchBillTempData(tableId);
        });
    }

    function handleQuantityInputChange(itemId) {
        const quantityInput = document.getElementById(`quantity_${itemId}`);
        const hiddenQuantityInput = document.getElementById(`hidden_quantity_${itemId}`);
        if (quantityInput) {
            let quantity = parseInt(quantityInput.value) || 1;
            if (quantity < 1) { quantity = 1; quantityInput.value = quantity; }
            if (hiddenQuantityInput) {
                hiddenQuantityInput.value = quantity;
            }
            updateRowTotal(itemId, quantity);
            updateOverallTotal();
            clearTimeout(window.quantityUpdateTimeout);
            window.quantityUpdateTimeout = setTimeout(() => {
                const tableId = document.getElementById('table_id').value;
                csrfFetch('<?= site_url('home/update_quantity') ?>', {
                    method: 'POST', headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: itemId, quantity: quantity })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success && hiddenQuantityInput) {
                        hiddenQuantityInput.value = quantity;
                    } else {
                        fetchBillTempData(tableId);
                    }
                })
                .catch(() => {
                    fetchBillTempData(tableId);
                });
            }, 400);
        }
    }

    function addQuantityEventListeners() {
        const quantityInputs = document.querySelectorAll('input[id^="quantity_"]');
        quantityInputs.forEach(input => {
            input.addEventListener('input', function() {
                const itemId = this.id.replace('quantity_', '');
                handleQuantityInputChange(itemId);
            });
            input.addEventListener('change', function() {
                const itemId = this.id.replace('quantity_', '');
                handleQuantityInputChange(itemId);
            });
        });
    }

    function updateTotalBill(totalSum) {
        var el = document.getElementById('totalBill');
        if (el) { el.innerHTML = `<i class="fas fa-indian-rupee-sign"></i> ${Number(totalSum||0).toFixed(2)}`; }
    }

    // Collapsing removed per request; tables always visible
    
    // Reset add-item controls (select, qty, note, total, button)
    function resetAddItemForm() {
        try {
            var selectEl = document.getElementById('SelectItem');
            if (window.selectItemChoices && typeof window.selectItemChoices.removeActiveItems === 'function') {
                window.selectItemChoices.removeActiveItems();
            }
            if (selectEl) {
                selectEl.selectedIndex = 0;
                var evt = new Event('change');
                selectEl.dispatchEvent(evt);
            }
        } catch (e) {}

        try {
            var qtyEl = document.getElementById('quantity');
            if (qtyEl) { qtyEl.value = 1; }
            selectedRate = 0;
            updateTotal();
            var tp = document.getElementById('totalPrice');
            if (tp) { tp.textContent = '0.00'; }
        } catch (e) {}

        try {
            var noteEl = document.getElementById('item_note');
            if (noteEl) { noteEl.value = ''; }
        } catch (e) {}

        try {
            updateAddButtonState();
        } catch (e) {}
    }
</script>

<!-- Add Items Modal (mobile table tile click) -->
<div class="modal fade" id="addItemsModal" tabindex="-1" role="dialog" aria-labelledby="addItemsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addItemsModalLabel"></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="controls-grid">
                    <div>
                        <label for="SelectItem"><b>Select Menu Item</b></label>
                        <select id="SelectItem" class="form-control" onchange="updateTotal()">
                            <option value="" selected>Select an item</option>
                            <?php foreach ($menus as $menu) { ?>
                                <option value="<?php echo $menu['menu_id']; ?>" data-rate="<?php echo $menu['rate']; ?>">
                                    <?php echo $menu['name'] . ' | ' . $menu['rate']; ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                    <div>
                        <label class="floating-label" for="quantity"><b>Quantity</b></label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <button class="btn btn-outline-secondary" type="button" onclick="decrementQuantity()" style="border-color: #253049; padding: 0px 14px;"><h3 class="mb-0">-</h3></button>
                            </div>
                            <input type="number" class="form-control text-center" id="quantity" placeholder="1" value="1" min="1" onchange="updateTotal()">
                            <div class="input-group-append">
                                <button class="btn btn-outline-secondary" type="button" onclick="incrementQuantity()" style="border-color: #253049; padding: 0px 14px;"><h3 class="mb-0">+</h3></button>
                            </div>
                        </div>
                        <div style="margin-top:6px; color:#5e6995; font-weight:600;">Item Total: <span id="totalPrice">0.00</span></div>
                    </div>
                    <div>
                        <label for="item_note"><b>Note</b></label>
                        <input type="text" id="item_note" class="form-control" placeholder="(optional) e.g. no onions">
                    </div>
                    <div>
                        <button id="addBtn" class="btn btn-primary btn-wide" onclick="addItem()"><b><i class="fa-solid fa-plus"></i> Add</b></button>
                    </div>
                </div>
                <div class="table-responsive" style="margin-top:12px;">
                    <table class="table-mobile" style="width:100%;">
                        <thead>
                            <tr>
                                <th class="text-center" width="12%">#</th>
                                <th>Item</th>
                                <th class="text-center" width="28%">Qty / Total</th>
                            </tr>
                        </thead>
                        <tbody id="billTempTableBody"></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer" style="display:flex; align-items:center; justify-content:space-between;">
                <div style="margin-right:auto; font-weight:700; color:#0f172a;">
                    <h5>Total: <span id="modalFooterTotal">0</span></h5>
                </div>
                <div>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="directPrintBill()">Print Bill</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bill Preview Modal removed - printing is now direct -->

<script>
// Direct print function - saves bill and prints immediately without preview
function directPrintBill() {
    const tableId = document.getElementById('table_id').value;
    if (!tableId || tableId === '0') {
        alert('Please select a table first');
        return;
    }
    
    // Build form data from the table rows (mobile view doesn't have a form)
    const rows = Array.from(document.querySelectorAll('#billTempTableBody tr'));
    if (!rows.length) {
        alert('No items to save. Please add items first.');
        return;
    }
    
    // Sync all visible quantity inputs to hidden inputs before collecting data
    rows.forEach(r => {
        const visibleQtyInput = r.querySelector('input[id^="quantity_"]:not([name="quantity[]"])');
        const hiddenQtyInput = r.querySelector('input[name="quantity[]"]');
        if (visibleQtyInput && hiddenQtyInput) {
            const qty = parseInt(visibleQtyInput.value) || 1;
            hiddenQtyInput.value = qty;
        }
    });
    
    // Create FormData from table data
    const formData = new FormData();
    formData.append('table_id', tableId);
    
    rows.forEach(r => {
        const menuIdInput = r.querySelector('input[name="menu_id[]"]');
        const menuNameInput = r.querySelector('input[name="menu_name[]"]');
        const menuRateInput = r.querySelector('input[name="menu_rate[]"]');
        const quantityInput = r.querySelector('input[name="quantity[]"]');
        
        if (menuIdInput && menuNameInput && menuRateInput && quantityInput) {
            formData.append('menu_id[]', menuIdInput.value);
            formData.append('menu_name[]', menuNameInput.value);
            formData.append('menu_rate[]', menuRateInput.value);
            formData.append('quantity[]', quantityInput.value);
        }
    });
    
    if (!formData.has('menu_id[]')) {
        alert('No valid items found. Please add items to the bill.');
        return;
    }
    
    csrfFetch('<?= site_url('home/save_bill_ajax') ?>', {
        method: 'POST',
        body: formData
    })
    .then(r => {
        if (!r.ok) {
            return r.text().then(text => {
                try {
                    const errorData = JSON.parse(text);
                    throw new Error(errorData.message || 'Server error: ' + r.status);
                } catch (e) {
                    throw new Error('Server error: ' + r.status + ' - ' + text);
                }
            });
        }
        return r.json();
    })
    .then(d => {
        if (d.success) {
            const url = '<?= site_url('home/bill_print/') ?>' + d.bill_no;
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
                    var redirectToDashboard = function() {
                        window.location.href = '<?= site_url('home/bill_dashboard_mobile') ?>';
                    };
                    if ('onafterprint' in cw) {
                        cw.onafterprint = function() { redirectToDashboard(); };
                    } else {
                        var onFocus = function() { window.removeEventListener('focus', onFocus); redirectToDashboard(); };
                        window.addEventListener('focus', onFocus);
                    }
                    cw.focus();
                    cw.print();
                } catch (e) {}
            };
            frame.src = url;
            $('#addItemsModal').modal('hide');
        } else {
            alert('Failed to save bill: ' + (d.message || 'Unknown error'));
        }
    })
    .catch(error => {
        console.error('Error saving bill:', error);
        alert('Error saving bill: ' + (error.message || 'Please check your connection and try again.'));
    });
}
</script>


