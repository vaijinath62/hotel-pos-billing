<?php $this->load->view('common/header2'); ?>

<style>
    /* ============================================
       PROFESSIONAL DESIGN SYSTEM
       ============================================ */
    :root {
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
        padding-top: 12px;
        scroll-behavior: auto !important;
        font-size: 13px;
    }

    /* Page Header - Professional Design */
    .page-header {
        background: #ffffff;
        border: none;
        border-left: 5px solid var(--primary);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow);
        padding: 8px 18px;
        margin-bottom: 16px;
        position: relative;
        overflow: hidden;
    }

    .page-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--primary), var(--primary-light));
    }

    .page-header-title h4 {
        color: var(--text);
        font-weight: 700;
        font-size: 18px;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
        letter-spacing: -0.3px;
    }
    
    .page-header-title h4 i {
        color: var(--primary);
        font-size: 18px;
    }
    
    /* Ensure all buttons have consistent icon sizing */
    .btn i,
    button i {
        font-size: 11px !important;
        line-height: 1;
        vertical-align: middle;
    }

    .gmd-4 {
        box-shadow: var(--shadow);
        border-radius: var(--radius);
        border: 1px solid #cbd5e1;
        background: #ffffff;
    }

    .card {
        border-radius: var(--radius-lg) !important;
        background: #ffffff !important;
        border: 1px solid var(--border) !important;
        box-shadow: var(--shadow) !important;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        overflow: hidden;
        position: relative;
    }

    .card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--primary), var(--primary-light));
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-lg) !important;
        border-color: var(--primary-light) !important;
    }

    .card:hover::before {
        opacity: 1;
    }

    .card-body {
        color: var(--text);
        padding: 16px;
    }

    /* Inputs - Professional Design */
    .form-control {
        background: #ffffff;
        border: 1.5px solid var(--border);
        color: var(--text);
        border-radius: var(--radius-sm);
        padding: 6px 10px;
        font-size: 12px;
        font-weight: 500;
        transition: all 0.2s ease;
        height: 32px;
    }
    .form-control:focus {
        background: #ffffff;
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(8, 145, 178, 0.1);
        color: var(--text);
        outline: none;
    }
    .form-control::placeholder {
        color: var(--muted);
        font-weight: 400;
    }

    label {
        color: var(--text);
        font-weight: 600;
        margin-bottom: 6px;
        display: block;
        letter-spacing: 0.1px;
        text-transform: uppercase;
        font-size: 10px;
    }

    .input-group {
        position: relative;
        z-index: auto;
        isolation: isolate;
    }
    .input-group .btn {
        border-color: var(--border) !important;
        color: var(--text);
        background: #ffffff;
        border-radius: var(--radius-sm);
        transition: all 0.2s ease;
        font-weight: 600;
        padding: 0 8px;
        height: 32px;
        font-size: 11px;
        position: relative;
        z-index: auto;
    }
    
    .input-group .btn i {
        font-size: 11px;
    }
    .input-group-prepend .btn {
        border-right: none !important;
        border-top-right-radius: 0 !important;
        border-bottom-right-radius: 0 !important;
    }
    .input-group-append .btn {
        border-left: none !important;
        border-top-left-radius: 0 !important;
        border-bottom-left-radius: 0 !important;
    }
    .input-group .btn:hover {
        background: var(--primary-50);
        border-color: var(--primary);
        color: var(--primary-dark);
    }
    .input-group .form-control {
        border-left: none;
        border-right: none;
        height: 32px;
        position: relative;
        z-index: auto;
    }
    
    /* Glowing effect for quantity input group when item is selected */
    .input-group.glow-effect {
        box-shadow: 0 0 0 2px rgba(8, 145, 178, 0.15), 
                    0 0 8px rgba(6, 182, 212, 0.25),
                    0 0 12px rgba(6, 182, 212, 0.15) !important;
        border-radius: var(--radius-sm);
        animation: glowPulse 2s ease-in-out infinite;
    }
    
    .input-group.glow-effect #quantity {
        border-color: var(--primary) !important;
    }
    
    .input-group.glow-effect .input-group-prepend .btn,
    .input-group.glow-effect .input-group-append .btn {
        border-color: var(--primary) !important;
    }
    
    @keyframes glowPulse {
        0%, 100% {
            box-shadow: 0 0 0 2px rgba(8, 145, 178, 0.15), 
                        0 0 8px rgba(6, 182, 212, 0.25),
                        0 0 12px rgba(6, 182, 212, 0.15);
        }
        50% {
            box-shadow: 0 0 0 3px rgba(8, 145, 178, 0.2), 
                        0 0 10px rgba(6, 182, 212, 0.3),
                        0 0 15px rgba(6, 182, 212, 0.2);
        }
    }
    
    /* Shadow for plus/minus buttons */
    .input-group-prepend .btn,
    .input-group-append .btn {
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        transition: all 0.2s ease;
    }
    .input-group-prepend .btn:hover,
    .input-group-append .btn:hover {
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        transform: translateY(-1px);
    }

    /* Buttons - Professional Design - Consistent Sizing */
    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        font-weight: 600;
        font-size: 11px;
        line-height: 1.2;
        letter-spacing: 0.1px;
        white-space: nowrap;
        vertical-align: middle;
        text-align: center;
    }
    
    .btn i {
        font-size: 11px;
        line-height: 1;
        display: inline-flex;
        align-items: center;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        border: none;
        color: #fff !important;
        box-shadow: 0 4px 12px rgba(8, 145, 178, 0.3);
        border-radius: var(--radius-sm);
        padding: 6px 12px;
        min-height: 32px;
        transition: all 0.3s ease;
    }
    .btn-primary:hover {
        background: linear-gradient(135deg, var(--primary-dark), var(--primary));
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(8, 145, 178, 0.4);
        color: #fff !important;
    }
    .btn-primary:disabled {
        background: #cbd5e1;
        border: none;
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }
    .btn-info {
        background: linear-gradient(135deg, var(--primary-light), var(--primary));
        border: none;
        color: #fff;
        border-radius: var(--radius-sm);
        box-shadow: 0 4px 12px rgba(6, 182, 212, 0.3);
        padding: 6px 12px;
        min-height: 32px;
        transition: all 0.3s ease;
    }
    .btn-info:hover {
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(6, 182, 212, 0.4);
        color: #fff;
    }
    .btn-outline-secondary {
        background: #ffffff;
        border: 1.5px solid var(--border);
        color: var(--text);
        border-radius: var(--radius-sm);
        transition: all 0.2s ease;
        padding: 6px 10px;
        min-height: 32px;
    }
    
    .btn-success {
        background: linear-gradient(135deg, var(--success), #059669);
        border: none;
        color: #fff !important;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        border-radius: var(--radius-sm);
        padding: 6px 12px;
        min-height: 32px;
        transition: all 0.3s ease;
    }
    
    .btn-success:hover {
        background: linear-gradient(135deg, #059669, var(--success));
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(16, 185, 129, 0.4);
        color: #fff !important;
    }
    .btn-outline-secondary:hover {
        background: var(--primary-50);
        border-color: var(--primary);
        color: var(--primary-dark);
    }
    
    /* Block buttons - full width */
    .btn-block {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    /* Override any inline height styles */
    .btn[style*="height"] {
        min-height: 32px !important;
        height: auto !important;
    }
    
    /* Ensure all buttons align properly */
    button.btn,
    .btn {
        vertical-align: middle;
        box-sizing: border-box;
    }
    
    /* Fix button text and icon alignment */
    .btn span,
    .btn-text {
        display: inline-flex;
        align-items: center;
        line-height: 1.2;
    }
    
    /* Ensure buttons in flex containers align */
    div[style*="display: flex"] .btn {
        align-self: stretch;
    }

    /* Totals - Professional Badge */
    #totalBill {
        display: inline-flex;
        align-items: center;
        gap: 3px;
        padding: 5px 10px;
        border-radius: var(--radius);
        background: linear-gradient(135deg, var(--primary-50), #ffffff);
        border: 2px solid var(--primary);
        color: var(--primary-dark);
        box-shadow: 0 4px 12px rgba(8, 145, 178, 0.2);
        min-width: 100px;
        justify-content: center;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.1px;
    }
    
    #totalBill i {
        font-size: 11px;
    }
    
    #totalPrice {
        font-weight: 700;
        color: var(--primary-dark);
        font-size: 12px;
    }
    .text-danger {
        color: var(--danger) !important;
        font-weight: 700;
        font-size: 20px;
    }

    /* Table - Professional Design */
    .table {
        color: var(--text);
        border-collapse: separate;
        border-spacing: 0;
        width: 100%;
        background: #ffffff;
        border-radius: var(--radius-lg);
        overflow: hidden;
        box-shadow: var(--shadow);
    }
    .table thead th {
        background: linear-gradient(135deg, var(--primary-dark), var(--primary)) !important;
        border: none;
        border-bottom: 2px solid var(--primary-light);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #ffffff !important;
        font-size: 11px;
        font-weight: 700;
        padding: 10px 12px;
        text-align: left;
    }
    .table thead th.text-center {
        text-align: center;
    }
    .table tbody tr {
        background: #ffffff;
        border-bottom: 1px solid var(--border-light);
        transition: all 0.2s ease;
    }
    .table tbody tr:nth-child(even) {
        background: #f8fafc;
    }
    .table tbody tr:hover {
        background: var(--primary-50) !important;
        transform: scale(1.005);
        box-shadow: 0 2px 8px rgba(8, 145, 178, 0.1);
    }
    .table tbody tr:last-child {
        border-bottom: none;
    }
    .table tbody td {
        vertical-align: middle;
        border: none;
        padding: 10px 12px;
        color: var(--text);
        font-weight: 500;
        font-size: 12px;
    }
    .table tbody td.text-center {
        text-align: center;
    }
    .table-bordered {
        border: 1px solid var(--border);
    }

    /* Table cards grid - 5 per row */
    .row.table-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin: 0;
        align-items: flex-start;
    }
    .row.table-grid > .col-sm-2 {
        flex: 0 0 calc((100% - 32px) / 5);
        max-width: calc((100% - 32px) / 5);
        padding: 0;
        box-sizing: border-box;
        align-self: flex-start;
    }
    .table-grid .card {
        transition: all 0.2s ease;
        cursor: pointer;
        text-decoration: none;
        display: block;
        height: auto;
        min-height: auto;
    }
    .table-grid .card .card-body {
        height: auto;
        min-height: auto;
    }
    .table-grid .card:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-lg);
    }
    .table-grid .card a {
        text-decoration: none;
        color: inherit;
    }
    .occupied-card {
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.12), rgba(5, 150, 105, 0.08)) !important;
        border: 2px solid var(--success) !important;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2) !important;
        position: relative;
        transition: all 0.3s ease;
    }
    .occupied-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--success), var(--success-light));
        border-radius: var(--radius) var(--radius) 0 0;
    }
    .table-grid .card.occupied-card:hover {
        box-shadow: 0 8px 20px rgba(16, 185, 129, 0.35) !important;
        border-color: var(--success-light) !important;
        transform: translateY(-3px);
    }
    .occupied-card h2 {
        color: #047857 !important;
        font-weight: 800;
        font-size: 16px;
    }
    .available-card {
        background: #ffffff !important;
        border: 2px solid var(--border) !important;
        box-shadow: var(--shadow-sm) !important;
        transition: all 0.3s ease;
    }
    .available-card:hover {
        border-color: var(--primary) !important;
        box-shadow: var(--shadow-md) !important;
        background: var(--primary-50) !important;
        transform: translateY(-2px);
    }
    .available-card h2 {
        color: var(--primary-dark) !important;
        font-weight: 800;
        font-size: 16px;
    }

    /* Section headings - Professional Design */
    .section-title {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px 12px;
        margin: 0 0 8px 0;
        color: #ffffff !important;
        background: linear-gradient(135deg, var(--primary-dark), var(--primary)) !important;
        border: none;
        border-left: 4px solid var(--primary-light);
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        font-weight: 700;
        font-size: 13px;
        letter-spacing: 0.3px;
        text-transform: uppercase;
    }
    .section-title.text-info {
        background: linear-gradient(135deg, var(--primary-dark), var(--primary)) !important;
        border-left-color: var(--primary-light);
    }
    .section-title.text-primary {
        background: linear-gradient(135deg, #1e293b, #334155) !important;
        border-left-color: var(--primary);
    }
    .section-title i {
        color: #ffffff !important;
        font-size: 13px;
    }

    /* Action Buttons - Above Regular Tables (no longer fixed at bottom) */
    .col-sm-4.col-sm-4-css {
        position: relative;
    }

    /* Toggle Switch Styles */
    .switch {
        position: relative;
        display: inline-block;
        width: 50px;
        height: 24px;
    }

    .switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc;
        transition: .4s;
        border-radius: 24px;
    }

    .slider:before {
        position: absolute;
        content: "";
        height: 18px;
        width: 18px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        transition: .4s;
        border-radius: 50%;
    }

    input:checked + .slider {
        background-color: var(--success);
    }

    input:checked + .slider:before {
        transform: translateX(26px);
    }

    input:focus + .slider {
        box-shadow: 0 0 1px var(--success);
    }

    /* Responsive table for bill history modal */
    #lastBillsModal .modal-dialog {
        max-width: 90%;
        width: 90%;
    }
    
    @media (min-width: 1200px) {
        #lastBillsModal .modal-dialog {
            max-width: 1000px;
            width: 1000px;
        }
    }
    
    @media (max-width: 991px) {
        #lastBillsModal .modal-dialog {
            max-width: 95%;
            width: 95%;
        }
    }
    
    @media (max-width: 768px) {
        #lastBillsModal .modal-dialog {
            max-width: 98% !important;
            width: 98% !important;
            margin: 10px auto !important;
        }
    }
    
    #lastBillsModal .table {
        table-layout: fixed;
        width: 100%;
    }
    
    #lastBillsModal .table td,
    #lastBillsModal .table th {
        word-break: break-word;
        overflow-wrap: break-word;
        hyphens: auto;
        max-width: 0;
        padding: 8px;
        white-space: normal;
    }
    
    #lastBillsModal .table th {
        word-break: break-word;
        overflow-wrap: break-word;
        white-space: normal;
    }
    
    #lastBillsModal .table td {
        overflow: visible;
        word-wrap: break-word;
        white-space: normal;
    }
    
    #lastBillsModal .action-buttons-cell {
        white-space: normal;
        overflow: visible;
    }
    
    #lastBillsModal .action-buttons-cell button {
        white-space: nowrap;
        overflow: visible;
    }
    
    /* Removed blur effect - section remains visible even when table is not selected */
    
    /* Media query for smaller laptop screens (1360x760) - Compact view */
    @media (max-width: 1360px) and (max-height: 760px) {
        body, .pcoded-content {
            padding-top: 6px;
            font-size: 11px;
        }
        
        .page-header {
            padding: 5px 12px;
            margin-bottom: 10px;
        }
        
        .page-header-title h4 {
            font-size: 14px;
            gap: 5px;
        }
        
        .page-header-title h4 i {
            font-size: 15px;
        }
        
        .card-body {
            padding: 10px;
        }
        
        .form-control {
            padding: 5px 8px;
            font-size: 11px;
            height: 28px;
        }
        
        label {
            margin-bottom: 3px;
            font-size: 8px;
        }
        
        .input-group .btn {
            padding: 0 8px;
            height: 28px;
            font-size: 10px;
        }
        
        .input-group .form-control {
            height: 28px;
        }
        
        .btn-primary,
        .btn-info,
        .btn-success {
            padding: 4px 10px;
            font-size: 10px;
            min-height: 28px;
        }
        
        .btn-outline-secondary {
            padding: 0 8px;
            height: 28px;
            font-size: 10px;
        }
        
        .btn i,
        button i {
            font-size: 10px;
        }
        
        #totalBill {
            padding: 4px 8px;
            min-width: 90px;
            font-size: 11px;
            gap: 2px;
        }
        
        #totalBill i {
            font-size: 10px;
        }
        
        #totalPrice {
            font-size: 12px;
        }
        
        .text-danger {
            font-size: 16px;
        }
        
        /* Reduce table number heading */
        h2.text-danger {
            font-size: 16px !important;
        }
        
        /* Reduce container padding */
        div[style*="padding: 20px"] {
            padding: 10px !important;
        }
        
        div[style*="padding: 12px"] {
            padding: 8px !important;
        }
        
        /* Reduce gap in header flex */
        .page-header-title.d-flex[style*="gap: 12px"] {
            gap: 6px !important;
        }
        
        /* Reduce gap in header buttons */
        div[style*="gap: 8px"][style*="flex-wrap"] {
            gap: 5px !important;
        }
        
        .table thead th {
            padding: 6px 8px;
            font-size: 9px;
            letter-spacing: 0.2px;
        }
        
        .table tbody td {
            padding: 6px 8px;
            font-size: 10px;
        }
        
        .occupied-card h2,
        .available-card h2 {
            font-size: 13px;
        }
        
        .section-title {
            padding: 5px 8px;
            margin: 0 0 5px 0;
            font-size: 10px;
            gap: 5px;
        }
        
        .section-title i {
            font-size: 12px;
        }
        
        /* Reduce spacing in form groups */
        .form-group {
            margin-bottom: 6px;
        }
        
        /* Reduce table grid spacing */
        .row.table-grid {
            gap: 5px;
        }
        
        /* Reduce card spacing */
        .table-grid .card .card-body {
            padding: 6px;
        }
        
        /* Reduce top selling items section */
        h5 {
            font-size: 12px;
            margin-bottom: 8px;
        }
        
        h6 {
            font-size: 10px;
            margin-bottom: 6px;
        }
        
        /* Reduce padding in top selling items container */
        .top-selling-item {
            padding: 5px 8px;
            font-size: 10px;
        }
        
        /* Reduce modal padding */
        .modal-body {
            padding: 10px;
        }
        
        .modal-header {
            padding: 8px 10px;
        }
        
        .modal-footer {
            padding: 6px 10px;
        }
        
        /* Reduce margins and spacing */
        .page-header-title.d-flex {
            gap: 6px !important;
        }
        
        /* Reduce button container spacing */
        div[style*="margin-bottom: 12px"] {
            margin-bottom: 8px !important;
        }
        
        div[style*="gap: 8px"] {
            gap: 6px !important;
        }
        
        /* Reduce table card body padding */
        .table-grid .card .card-body[style*="padding: 14px 10px"] {
            padding: 8px 6px !important;
        }
        
        /* Reduce section title margins */
        hr {
            margin: 8px 0 !important;
        }
        
        /* Reduce all headings */
        h3, h4, h5, h6 {
            font-size: 12px;
        }
        
        /* Reduce spacing in add menu item section */
        div[style*="margin-bottom: 12px"] {
            margin-bottom: 8px !important;
        }
        
        div[style*="margin-bottom: 10px"] {
            margin-bottom: 6px !important;
        }
        
        /* Reduce top selling items max height */
        div[style*="max-height: 320px"] {
            max-height: 240px !important;
        }
        
        /* Reduce padding in containers */
        div[style*="padding: 12px"] {
            padding: 8px !important;
        }
        
        div[style*="padding: 16px"] {
            padding: 10px !important;
        }
    }
    
    @media (max-width: 768px) {
        
        #lastBillsModal .table thead {
            display: none;
        }
        
        #lastBillsModal .table tbody tr {
            display: block;
            margin-bottom: 12px;
            border-radius: 8px;
            padding: 16px;
            background: #ffffff !important;
            border: 1px solid #e5e7eb !important;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1) !important;
        }
        
        #lastBillsModal .table tbody td {
            display: block;
            text-align: left !important;
            padding: 10px 0;
            border: none;
            border-bottom: 1px solid #f1f5f9;
        }
        
        #lastBillsModal .table tbody td:before {
            content: attr(data-label);
            font-weight: 600;
            display: inline-block;
            width: 100px;
            color: #64748b;
            margin-right: 10px;
            font-size: 12px;
        }
        
        #lastBillsModal .table tbody td:last-child {
            border-bottom: none;
        }
        
        #lastBillsModal .action-buttons-cell {
            white-space: normal;
        }
        
        #lastBillsModal .action-buttons-cell button {
            display: block;
            width: 100%;
            margin-bottom: 8px;
            margin-right: 0 !important;
        }
        
        #lastBillsModal .action-buttons-cell button:last-child {
            margin-bottom: 0;
        }
    }
    
    /* Professional styling for bill history modal */
    #lastBillsModal .modal-content {
        border-radius: 8px;
        overflow: hidden;
    }
    
    #lastBillsModal .bill-history-header {
        position: relative;
    }
    
    #lastBillsModal .table thead tr th {
        text-transform: uppercase;
        font-size: 11px;
        letter-spacing: 0.5px;
    }
    
    #lastBillsModal .table tbody tr {
        transition: background-color 0.15s ease;
    }

    /* Choices.js styling */
    .choices__inner {
        background: #ffffff !important;
        border: 1px solid #cbd5e1 !important;
        color: var(--text) !important;
        border-radius: var(--radius-sm) !important;
        padding: 10px 14px;
        min-height: 44px;
    }
    .choices__inner:focus {
        border-color: #06b6d4 !important;
        box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.1) !important;
    }
    .is-open .choices__list--dropdown {
        background: #ffffff !important;
        border-color: #cbd5e1 !important;
        box-shadow: var(--shadow-lg) !important;
        border-radius: var(--radius-sm) !important;
        margin-top: 4px;
    }
    .choices__item--selectable {
        color: var(--text) !important;
        padding: 10px 14px;
    }
    .choices__item--selectable:hover {
        background: rgba(6, 182, 212, 0.08) !important;
    }
    .choices__item--choice.is-selected {
        background: rgba(6, 182, 212, 0.15) !important;
        color: #0891b2 !important;
    }

    /* Left section styling */
    .col-sm-8 .card {
        background: #ffffff !important;
        border-color: #cbd5e1 !important;
        box-shadow: 0 8px 16px rgba(6, 182, 212, 0.1) !important;
    }
    .col-sm-8 .card-body {
        color: var(--text);
    }
    .col-sm-8 .form-group label {
        color: var(--text);
    }
    .col-sm-8 .form-control {
        background: #ffffff;
        border-color: #cbd5e1;
        color: var(--text);
    }
    .col-sm-8 .form-control:focus {
        background: #ffffff;
        border-color: #06b6d4;
        box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.1);
    }
    .col-sm-8 .input-group .btn {
        background: #ffffff;
        border-color: #cbd5e1 !important;
        color: var(--text);
    }
    .col-sm-8 .input-group .btn:hover {
        background: #f1f5f9;
    }
    .col-sm-8 #totalBill {
        background: linear-gradient(135deg, rgba(6, 182, 212, 0.1), rgba(8, 145, 178, 0.08));
        border-color: #0891b2;
        color: #0e7490;
    }
    .col-sm-8 #totalPrice {
        color: #0e7490;
    }
    .col-sm-8 .table thead th {
        background: linear-gradient(135deg, #0891b2, #0e7490);
        border-color: #06b6d4;
        color: #ffffff;
    }
    .col-sm-8 .table tbody tr {
        background: #ffffff;
        border-color: #e2e8f0;
    }
    .col-sm-8 .table tbody tr:nth-child(even) {
        background: #f8fafc;
    }
    .col-sm-8 .table tbody td {
        color: var(--text);
    }

    /* Right rail styling */
    .col-sm-4-css {
        background: #ffffff !important;
        border: 1px solid var(--border);
        border-top: 4px solid var(--primary);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow);
        padding: 24px;
        align-self: flex-start !important;
        height: auto !important;
    }
    
    /* Prevent row from stretching columns */
    .row > .col-sm-4 {
        align-self: flex-start !important;
    }
    .col-sm-4 hr {
        border: none;
        border-top: 2px solid var(--border-light);
        margin: 28px 0;
    }

    /* ============================================
       RESPONSIVE DESIGN - PROFESSIONAL MOBILE
       ============================================ */

    /* Large Tablets (1199px and below) - Keep 5 per row */
    @media (max-width: 1199.98px) {
        .row.table-grid > .col-sm-2 { 
            flex: 0 0 calc((100% - 32px) / 5) !important; 
            max-width: calc((100% - 32px) / 5) !important; 
        }
        body, .pcoded-content {
            padding-top: 15px;
        }
        .page-header {
            padding: 20px 24px;
        }
    }

    /* Tablets (991px and below) */
    @media (max-width: 991.98px) {
        /* Stack main columns */
        .row > .col-sm-8, 
        .row > .col-sm-4 { 
            flex: 0 0 100% !important; 
            max-width: 100% !important; 
            margin-bottom: 20px;
        }

        /* Fixed buttons removed - now positioned above Regular Tables */

        /* Page header adjustments */
        .page-header {
            padding: 18px 20px;
            margin-bottom: 20px;
        }
        .page-header-title h4 {
            font-size: 20px;
        }
        .page-header-title.d-flex {
            flex-direction: column;
            align-items: flex-start !important;
            gap: 12px;
        }
        .page-header-title.d-flex > div:last-child {
            width: 100%;
            justify-content: space-between;
            flex-wrap: wrap;
        }

        /* Total bill badge */
        #totalBill { 
            font-size: 14px; 
            padding: 8px 16px;
            min-width: auto;
            width: 100%;
            margin-top: 8px;
        }

        /* Section titles */
        .section-title { 
            padding: 10px 16px; 
            margin: 0 0 10px 0;
            font-size: 14px;
        }

        /* Table grid - 4 per row on tablets */
        .row.table-grid > .col-sm-2 { 
            flex: 0 0 calc((100% - 24px) / 4) !important; 
            max-width: calc((100% - 24px) / 4) !important; 
        }

        /* Form layout - stack columns */
        .col-sm-6, 
        .col-sm-3, 
        .col-sm-4 {
            flex: 0 0 100% !important;
            max-width: 100% !important;
            padding: 0 0 16px 0 !important;
        }
        .col-sm-6[style*="padding"],
        .col-sm-3[style*="padding"],
        .col-sm-4[style*="padding"] {
            padding-left: 0 !important;
            padding-right: 0 !important;
        }
        /* Add Menu Item - Hide left empty column on tablets */
        .col-sm-6[style*="padding: 0 12px 0 0"] {
            display: none !important;
        }
        .col-sm-6[style*="padding: 0 0 0 12px"] {
            padding: 0 !important;
        }
        .btn-text {
            display: inline;
        }

        /* Buttons full width */
        .btn-primary, 
        .btn-info {
            width: 100%;
            margin-top: 8px;
        }

        /* Right sidebar */
        .col-sm-4-css {
            padding: 20px;
            margin-top: 0;
        }

        /* Card body padding */
        .card-body {
            padding: 20px;
        }
    }

    /* Small Tablets (767px and below) */
    @media (max-width: 767.98px) {
        body, .pcoded-content {
            padding-top: 10px;
        }

        /* Container padding */
        div[style*="padding: 20px"] {
            padding: 12px !important;
        }

        /* Page header */
        .page-header {
            padding: 16px 18px;
            margin-bottom: 16px;
        }
        .page-header-title h4 {
            font-size: 18px;
        }
        .page-header-title h4 i {
            font-size: 20px;
        }

        /* Table grid - 3 per row on small tablets */
        .row.table-grid > .col-sm-2 { 
            flex: 0 0 calc((100% - 16px) / 3) !important; 
            max-width: calc((100% - 16px) / 3) !important; 
        }

        /* Cards */
        .card {
            margin-bottom: 16px;
        }
        .card-body {
            padding: 16px;
        }

        /* Form inputs */
        .form-control {
            height: 42px;
            font-size: 14px;
        }
        .input-group .btn {
            height: 42px;
            padding: 0 14px;
        }

        /* Buttons */
        .btn {
            padding: 10px 20px;
            font-size: 13px;
        }

        /* Section titles */
        .section-title {
            padding: 10px 16px;
            font-size: 13px;
            margin-bottom: 10px;
        }

        /* Table cards */
        .table-grid .card-body {
            padding: 16px 8px;
        }
        .table-grid h2 {
            font-size: 18px;
        }

        /* Table responsive */
        .table-responsive {
            border-radius: var(--radius);
            box-shadow: var(--shadow-sm);
        }
        .table {
            min-width: 600px;
            font-size: 13px;
        }
        .table thead th {
            padding: 12px 14px;
            font-size: 11px;
        }
        .table tbody td {
            padding: 12px 14px;
            font-size: 13px;
        }
    }

    /* Mobile Phones (575px and below) */
    @media (max-width: 575.98px) {
        /* Container */
        div[style*="padding: 20px"] {
            padding: 10px !important;
        }

        /* Page header */
        .page-header {
            padding: 14px 16px;
            margin-bottom: 14px;
            border-radius: var(--radius);
        }
        .page-header-title h4 {
            font-size: 16px;
            gap: 8px;
        }
        .page-header-title h4 i {
            font-size: 18px;
        }
        .text-danger {
            font-size: 20px !important;
        }
        .page-header-title h2.text-danger {
            font-size: 24px !important;
        }

        /* Total bill */
        #totalBill {
            font-size: 13px;
            padding: 8px 14px;
            width: 100%;
            margin-top: 8px;
        }

        /* Cards */
        .card-body {
            padding: 14px;
        }

        /* Form elements */
        label {
            font-size: 10px;
            margin-bottom: 8px;
        }
        .form-control {
            height: 40px;
            padding: 10px 14px;
            font-size: 13px;
        }
        .input-group .btn {
            height: 40px;
            padding: 0 12px;
            font-size: 14px;
        }

        /* Buttons */
        .btn {
            padding: 10px 18px;
            font-size: 13px;
        }
        .btn-primary, 
        .btn-info {
            width: 100%;
        }
        .btn-text {
            display: inline;
        }

        /* Section headings */
        .section-title {
            padding: 10px 14px;
            font-size: 12px;
            margin-bottom: 10px;
        }
        .section-title i {
            font-size: 16px;
        }

        /* Table grid - 2 per row on mobile */
        .row.table-grid > .col-sm-2 { 
            flex: 0 0 calc((100% - 8px) / 2) !important; 
            max-width: calc((100% - 8px) / 2) !important; 
        }
        .table-grid .card-body {
            padding: 14px 6px;
        }
        .table-grid h2 {
            font-size: 16px;
        }

        /* Table styling */
        .table {
            min-width: 550px;
        }
        .table thead th {
            padding: 10px 12px;
            font-size: 10px;
        }
        .table tbody td {
            padding: 10px 12px;
            font-size: 12px;
        }

        /* Right sidebar */
        .col-sm-4-css {
            padding: 16px;
            border-radius: var(--radius);
        }

        /* Form section headings */
        h5 {
            font-size: 14px;
            margin-bottom: 16px;
        }
    }

    /* Very Small Phones (420px and below) */
    @media (max-width: 420px) {
        /* Container */
        div[style*="padding: 20px"] {
            padding: 8px !important;
        }

        /* Page header */
        .page-header {
            padding: 12px 14px;
        }
        .page-header-title h4 {
            font-size: 15px;
        }
        .page-header-title h2.text-danger {
            font-size: 18px !important;
        }
        .page-header-title.d-flex > div:last-child {
            flex-direction: column;
            align-items: stretch !important;
            width: 100%;
        }
        .page-header-title.d-flex > div:last-child > * {
            width: 100%;
        }

        /* Total bill */
        #totalBill {
            font-size: 12px;
            padding: 6px 12px;
            width: 100%;
        }

        /* Table grid - 1 per row on very small screens */
        .row.table-grid > .col-sm-2 { 
            flex: 0 0 100% !important; 
            max-width: 100% !important; 
        }
        .table-grid h2 {
            font-size: 18px;
            white-space: normal;
        }

        /* Cards */
        .card-body {
            padding: 12px;
        }

        /* Buttons */
        .btn {
            padding: 10px 16px;
            font-size: 12px;
        }
        .btn-text {
            display: inline;
        }

        /* Form inputs */
        .form-control {
            height: 38px;
            font-size: 12px;
        }
        .input-group .btn {
            height: 38px;
            padding: 0 10px;
        }

        /* Section titles */
        .section-title {
            padding: 8px 12px;
            font-size: 11px;
        }

        /* Table */
        .table {
            min-width: 500px;
        }
        .table thead th {
            padding: 8px 10px;
            font-size: 9px;
        }
        .table tbody td {
            padding: 8px 10px;
            font-size: 11px;
        }

        /* Form section headings */
        h5 {
            font-size: 13px;
        }
    }

    /* Table responsiveness - horizontal scroll */
    .table-responsive { 
        overflow-x: auto; 
        -webkit-overflow-scrolling: touch;
        border-radius: var(--radius);
        margin: 0 -2px;
    }
    .table { 
        min-width: 600px;
    }
    @media (max-width: 575.98px) {
        .table { 
            min-width: 550px; 
        }
    }
    @media (max-width: 420px) {
        .table { 
            min-width: 500px; 
        }
    }

    /* Modal styling */
    .modal-content {
        border-radius: var(--radius-lg);
        border: 1px solid var(--border);
        box-shadow: var(--shadow-lg);
        background: var(--card);
    }
    .modal-header, .modal-footer {
        border-color: var(--border);
    }

    /* Additional utility classes */
    .font20 { font-size: 20px; font-weight: 600; }

    /* Alignment fixes for header and form row */
    .page-header-title.d-flex {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        padding: 0;
    }
    .page-header-title.d-flex > .col-sm-5 {
        flex: 0 0 41.6667%;
        max-width: 41.6667%;
        padding: 0;
    }
    .page-header-title.d-flex > .col-sm-7 {
        flex: 0 0 58.3333%;
        max-width: 58.3333%;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 12px;
    }
    .page-header-title.d-flex h4,
    .page-header-title.d-flex h5 {
        margin: 0;
    }

    /* Form alignment */
    .col-sm-9 .row > .col-sm-3.d-flex.align-items-center {
        justify-content: flex-start;
    }
    .col-sm-9 .row > .col-sm-12 .form-group {
        margin-top: 6px;
    }

    /* Top Selling Items Styles */
    .top-selling-item {
        box-shadow: var(--shadow-sm);
    }
    .top-selling-item:hover {
        box-shadow: var(--shadow);
    }
    /* Custom scrollbar for top selling items */
    div[style*="max-height: 400px"]::-webkit-scrollbar {
        width: 6px;
    }
    div[style*="max-height: 400px"]::-webkit-scrollbar-track {
        background: var(--border-light);
        border-radius: 3px;
    }
    div[style*="max-height: 400px"]::-webkit-scrollbar-thumb {
        background: var(--primary);
        border-radius: 3px;
    }
    div[style*="max-height: 400px"]::-webkit-scrollbar-thumb:hover {
        background: var(--primary-dark);
    }
</style>
<?php 
    // Get table_id from URI segment early so it's available in header
    $table_id = $this->uri->segment(3);
?>
<div style="padding: 20px;">
<div class="row" style="margin: 0;">
    <div class="col-sm-8">
        <div class="page-header">
            <div class="page-header-title d-flex" style="justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
                <div>
                    <h4><i class="feather icon-home"></i> Bill Desk</h4>
                </div>
                <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                    <h2 class="text-danger mb-0" style="font-size: 22px; font-weight: 800; letter-spacing: 0.5px;">
                        <?php echo !empty($table_id) ? 'Table No. ' . $table_id : 'Select Table First'; ?>
                    </h2>
                    <?php if (!empty($table_id)) { ?>
                    <div id="totalBill"></div>
                    <button id="printBtn" style="display: none;" type="button" class="btn btn-info" onclick="directPrintBill()">
                        <i class="fa-solid fa-print"></i> Print Bill
                    </button>
                    <?php } ?>
                </div>
            </div>
        </div>
        <div class="col-sm-12">
            <div class="card" id="addMenuItemSection">
                <div class="card-body">
                    <div style="margin-bottom: 12px;">
                        <h5 style="color: var(--text); font-weight: 700; margin-bottom: 10px; font-size: 13px; letter-spacing: 0.2px;">
                            <i class="fa-solid fa-plus-circle" style="color: var(--primary); margin-right: 5px; font-size: 12px;"></i>Add Menu Item
                        </h5>
                        <div class="row" style="margin: 0;">
                            <!-- Left Part - Top Selling Items -->
                            <div class="col-sm-6" style="padding: 0 12px 0 0;">
                                <div style="background: linear-gradient(135deg, var(--primary-50), #ffffff); border: 1px solid var(--border); border-radius: var(--radius); padding: 12px; height: 100%;">
                                    <h6 style="color: var(--text); font-weight: 700; margin-bottom: 8px; font-size: 11px; letter-spacing: 0.2px; display: flex; align-items: center; gap: 5px;">
                                        <i class="fa-solid fa-fire" style="color: var(--primary); font-size: 11px;"></i> Top Selling Items
                                    </h6>
                                    <div style="max-height: 320px; overflow-y: auto;">
                                        <?php if (!empty($top_selling_items)) { ?>
                                            <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                                                <?php foreach ($top_selling_items as $index => $item) { ?>
                                                    <div class="top-selling-item" 
                                                         style="background: #ffffff; border: 1px solid var(--border); border-radius: var(--radius-sm); padding: 8px 12px; cursor: pointer; transition: all 0.2s ease; display: inline-flex; align-items: center; gap: 8px; flex: 0 0 auto; min-width: 0;" 
                                                         onclick="selectTopSellingItem(<?php echo $item['menu_id']; ?>, '<?php echo htmlspecialchars($item['menu_name'], ENT_QUOTES); ?>', <?php echo $item['menu_rate']; ?>)"
                                                         onmouseover="this.style.background='var(--primary-50)'; this.style.borderColor='var(--primary)'; this.style.transform='translateY(-2px)';" 
                                                         onmouseout="this.style.background='#ffffff'; this.style.borderColor='var(--border)'; this.style.transform='translateY(0)';">
                                                        <div style="flex: 1; min-width: 0;">
                                                            <div style="font-weight: 600; font-size: 12px; color: var(--text); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 140px; margin-bottom: 2px;">
                                                                <?php echo htmlspecialchars($item['menu_name']); ?>
                                                            </div>
                                                            <div style="font-size: 11px; color: var(--primary-dark); font-weight: 600;">
                                                                ₹<?php echo number_format($item['menu_rate'], 2); ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                        <?php } else { ?>
                                            <div style="text-align: center; padding: 20px; color: var(--text-light); font-size: 13px;">
                                                <i class="fa-solid fa-inbox" style="font-size: 24px; margin-bottom: 8px; display: block; opacity: 0.5;"></i>
                                                No sales data available
                                            </div>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>
                            <!-- Right Part - All Fields -->
                            <div class="col-sm-6" style="padding: 0 0 0 12px;">
                                <div class="row" style="margin: 0;">
                                    <div class="col-sm-12" style="padding: 0;">
                                        <div class="form-group" style="margin-bottom: 10px;">
                                            <input type="hidden" value="<?php echo $table_id; ?>" id="table_id">
                                            <label for="SelectItem">Select Menu Item</label>
                                            <select id="SelectItem" class="form-control">                                  
                                                <option value="" selected>Select an item</option>
                                                <?php foreach ($menus as $menu) { ?>
                                                    <option value="<?php echo $menu['menu_id']; ?>" data-rate="<?php echo $menu['rate']; ?>">
                                                        <?php echo $menu['name'] . ' | ₹' . $menu['rate']; ?>
                                                    </option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-6" style="padding: 0 8px 0 0;">
                                        <div class="form-group" style="margin-bottom: 10px;">
                                            <label for="quantity">Quantity</label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <button class="btn btn-outline-secondary" type="button" onclick="decrementQuantity()">
                                                        <i class="fa-solid fa-minus"></i>
                                                    </button>
                                                </div>
                                                <input type="number" class="form-control text-center" id="quantity" placeholder="1" value="1" min="1" onchange="updateTotal()" style="font-weight: 600;">
                                                <div class="input-group-append">
                                                    <button class="btn btn-outline-secondary" type="button" onclick="incrementQuantity()">
                                                        <i class="fa-solid fa-plus"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <small style="color: var(--text-light); font-size: 12px; margin-top: 4px; display: block;">
                                                Total: <span id="totalPrice" style="color: var(--primary-dark); font-weight: 700;">₹0.00</span>
                                            </small>
                                        </div>
                                    </div>
                                    <div class="col-sm-6" style="padding: 0 0 0 8px;">
                                        <div class="form-group" style="margin-bottom: 10px;">
                                            <label for="quantity" style="visibility: hidden;">Spacer</label>
                                            <div style="height: 32px;"></div>
                                        </div>
                                    </div>
                                    <div class="col-sm-8" style="padding: 0 8px 0 0;">
                                        <div class="form-group" style="margin-top: 0; margin-bottom: 0;">
                                            <label for="item_note">Special Instructions (Optional)</label>
                                            <input type="text" id="item_note" class="form-control" placeholder="e.g., no onions, extra spicy, etc.">
                                        </div>
                                    </div>
                                    <div class="col-sm-4" style="padding: 0 0 0 8px;">
                                        <div class="form-group" style="margin-top: 0; margin-bottom: 0;">
                                            <label for="addBtn" style="visibility: hidden;">Spacer</label>
                                            <button id="addBtn" class="btn btn-primary btn-block" onclick="addItem()" <?php echo empty($table_id) ? 'disabled' : ''; ?>>
                                                <i class="fa-solid fa-plus"></i> <span class="btn-text">Add Item</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>  
                    </div>
                    
                    
                    <div class="col-sm-12" style="margin-top: 20px;">
                      
                        <div class="table-responsive">
                            <?php echo form_open('index.php/home/save_bill', array('method' => 'post')); ?>
                                <input type="hidden" name="table_id" value="<?php echo $table_id; ?>">
                                <table class="table table-bordered">
                                    <thead>
                                    <tr>
                                        <th class="text-center" width="5%">#</th>
                                        <th>Menu Item</th>
                                        <th class="text-center" width="12%">Rate</th>
                                        <th class="text-center" width="18%">Quantity</th>
                                        <th class="text-center" width="12%">Total</th>
                                        <th class="text-center" width="8%">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody id="billTempTableBody">
                                    
                                    </tbody>
                                </table>
                            </form>
                        </div>
                    </div>                    
                </div>
            </div>
        </div>        
    </div>
    <div class="col-sm-4 col-sm-4-css">
        <!-- Action Buttons - Above Regular Tables -->
        <?php 
            $logged_in = $this->session->userdata('logged_in');
            $department_id = isset($logged_in['department_id']) ? $logged_in['department_id'] : null;
            // Hide buttons for Captains (6) and Waiters (10), show for Admin and other roles
            if ($department_id != 6 && $department_id != 10) {
        ?>
        <div style="display: flex; justify-content: space-between; align-items: stretch; margin-bottom: 12px; gap: 8px;">
            <button type="button" class="btn btn-success" onclick="openLastBillsModal()" style="flex: 1; max-width: 48%; min-height: 32px; display: flex; align-items: center; justify-content: center;">
                <i class="fa-solid fa-clock-rotate-left"></i> Bill History
            </button>
            <button type="button" class="btn btn-primary" onclick="openCaptainsModal()" style="flex: 1; max-width: 48%; min-height: 32px; display: flex; align-items: center; justify-content: center;">
                <i class="fa-solid fa-user-tie"></i> Active Captains
            </button>
        </div>
        <?php } ?>
        
        <h3 class="text-info section-title">
            <i class="fa fa-table"></i> Regular Tables
        </h3>
        <div class="row table-grid">
            <?php foreach ($tables as $table) { if($table['category'] == 'Regular'){ ?>                
                <div class="col-sm-2">
                    <a href="<?= site_url('home/bill_dashboard/').$table['table_id'] ?>" style="text-decoration: none;">
                        <div class="card <?php echo ($table['status'] == 'occupied') ? 'occupied-card' : 'available-card'; ?>">
                            <div class="card-body" style="padding: 14px 10px;">
                                <div class="text-center">
                                    <h2 style="margin: 0;"><?php echo $table['name'];?></h2>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>                
            <?php } } ?>              
        </div>
        <hr style="margin: 12px 0;">
        <h3 class="text-primary section-title">
            <i class="fa-solid fa-box-open"></i> Parcel Tables
        </h3>
        <div class="row table-grid">
            <?php foreach ($tables as $table) { if($table['category'] == 'Parcel'){ ?>
                <div class="col-sm-2">
                    <a href="<?= site_url('home/bill_dashboard/').$table['table_id'] ?>" style="text-decoration: none;">
                        <div class="card <?php echo ($table['status'] == 'occupied') ? 'occupied-card' : 'available-card'; ?>">
                            <div class="card-body" style="padding: 14px 10px;">
                                <div class="text-center">
                                    <h2 style="margin: 0;"><?php echo $table['name'];?></h2>
                                </div>
                            </div>
                        </div>
                    </a>
                </div> 
            <?php } }?>                  
        </div>
        
        <!-- Fixed Bottom Buttons removed - moved to top above Regular Tables -->
    </div>
</div>
</div>
<?php $this->load->view('common/footer'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var selectElement = document.getElementById('SelectItem');
        
        // Function to trigger glow effect on quantity input group
        function triggerQuantityGlow() {
            setTimeout(function() {
                const quantityInput = document.getElementById('quantity');
                if (quantityInput && selectedRate > 0) {
                    // Find the parent input-group and add glow effect to it
                    const inputGroup = quantityInput.closest('.input-group');
                    if (inputGroup) {
                        inputGroup.classList.add('glow-effect');
                        quantityInput.focus();
                        // Remove glow effect after 3 seconds
                        setTimeout(function() {
                            inputGroup.classList.remove('glow-effect');
                        }, 3000);
                    }
                }
            }, 100);
        }

        // Function to handle item selection and trigger glow
        function handleItemSelection() {
            const selectedOption = selectElement.options[selectElement.selectedIndex];
            const rateAttr = selectedOption ? selectedOption.getAttribute('data-rate') : null;
            if (rateAttr && selectedOption.value) {
                selectedRate = parseFloat(rateAttr);
                updateTotal();
                updateAddButtonState();
                triggerQuantityGlow();
            }
        }

        // Initialize Choices.js and keep reference for later resets
        window.selectItemChoices = new Choices(selectElement, {
            searchEnabled: true,
            removeItemButton: true,
            placeholder: true,
            placeholderValue: 'Select an item',
            shouldSort: false
        });
        
        // Listen directly to Choices.js instance events
        window.selectItemChoices.passedElement.element.addEventListener('addItem', function(event) {
            if (event.detail && event.detail.choice && event.detail.choice.value) {
                setTimeout(function() {
                    handleItemSelection();
                }, 50);
            }
        });

        // Listen to Choices.js change events (multiple event types for compatibility)
        selectElement.addEventListener('choice', function(event) {
            // Trigger glow effect when item is selected via Choices.js
            const selectedValue = event.detail.choice.value;
            if (selectedValue) {
                const option = selectElement.querySelector('option[value="' + selectedValue + '"]');
                if (option) {
                    const rateAttr = option.getAttribute('data-rate');
                    if (rateAttr) {
                        selectedRate = parseFloat(rateAttr);
                        updateTotal();
                        updateAddButtonState();
                        triggerQuantityGlow();
                    }
                }
            }
        });
        
        // Listen to native change event
        selectElement.addEventListener('change', function() {
            handleItemSelection();
        });
        
        // Also listen via Choices.js instance events
        if (window.selectItemChoices) {
            window.selectItemChoices.passedElement.element.addEventListener('change', function() {
                handleItemSelection();
            });
        }

        // Evaluate button state on load
        updateAddButtonState();
    });

    // Disable Add button if no table is selected (blur effect removed)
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

    let selectedRate = 0; // Default to 0 until an item is selected

    // Function to update total price based on quantity
    function updateTotal() {
        const quantity = document.getElementById('quantity').value;
        const totalPrice = selectedRate * quantity;
        document.getElementById('totalPrice').innerText = '₹' + totalPrice.toFixed(2); // Format total to 2 decimal places with ₹ symbol
    }

    // Function to increment quantity
    function incrementQuantity() {
        let quantity = document.getElementById('quantity').value;
        quantity = parseInt(quantity) + 1;
        document.getElementById('quantity').value = quantity;
        updateTotal(); // Update total after increment
    }

    // Function to decrement quantity
    function decrementQuantity() {
        let quantity = document.getElementById('quantity').value;
        if (quantity > 1) { // Prevent going below 1
            quantity = parseInt(quantity) - 1;
            document.getElementById('quantity').value = quantity;
            updateTotal(); // Update total after decrement
        }
    }

    // Note: Change event listener is now handled in DOMContentLoaded to work with Choices.js

    // Function to select a top selling item
    function selectTopSellingItem(menuId, menuName, menuRate) {
        const selectElement = document.getElementById('SelectItem');
        if (!selectElement) return;
        
        // Find and select the option
        for (let i = 0; i < selectElement.options.length; i++) {
            if (selectElement.options[i].value == menuId) {
                selectElement.selectedIndex = i;
                // Update Choices.js if it exists
                if (window.selectItemChoices) {
                    window.selectItemChoices.setChoiceByValue(menuId.toString());
                }
                // Update the selected rate and total
                selectedRate = parseFloat(menuRate);
                updateTotal();
                updateAddButtonState();
                
                // Add glowing effect to quantity input group and focus it
                const quantityInput = document.getElementById('quantity');
                if (quantityInput) {
                    const inputGroup = quantityInput.closest('.input-group');
                    if (inputGroup) {
                        inputGroup.classList.add('glow-effect');
                        quantityInput.focus();
                        // Remove glow effect after 3 seconds
                        setTimeout(function() {
                            inputGroup.classList.remove('glow-effect');
                        }, 3000);
                    }
                }
                break;
            }
        }
    }

    // Toggle Add button based on table selection and item selection (blur effect removed)
    function updateAddButtonState() {
        var addBtn = document.getElementById('addBtn');
        var tableIdHidden = document.getElementById('table_id');
        var selectEl = document.getElementById('SelectItem');
        if (!addBtn || !tableIdHidden || !selectEl) return;
        var tableOk = !!tableIdHidden.value && tableIdHidden.value !== '0';
        var itemOk = !!selectEl.value && selectEl.value !== '' && selectEl.selectedIndex > 0;
        
        if (tableOk && itemOk) {
            addBtn.removeAttribute('disabled');
        } else {
            addBtn.setAttribute('disabled', 'disabled');
        }
    }

    // Function to add the selected item to the bill_temp table
    function addItem() {
    const tableId = document.getElementById('table_id').value;
    const selectedItem = document.getElementById('SelectItem').value;
    const quantity = document.getElementById('quantity').value;
    const note = (document.getElementById('item_note') && document.getElementById('item_note').value) || '';

    // Prepare data to send to the server
    const itemData = {
        tableId: parseInt(tableId, 10) || 0,
        itemId: parseInt(selectedItem, 10) || 0,
        quantity: parseInt(quantity, 10) || 0,
        note: note
    };

    // Send the data to the server to save in the bill_temp table
    csrfFetch('<?= site_url('home/save_temp_bill') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(itemData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Check if it's the first entry by fetching the current items in the bill_temp table
            fetch('<?= site_url('home/fetch_temp_bill') ?>/' + tableId)
                .then(response => response.json())
                .then(tempBillData => {
                    
                    // Check the length of the 'items' array from the response
                    if (tempBillData.items && tempBillData.items.length === 1) {
                        location.reload();
                    } else {
                        // Otherwise, continue as usual and refresh the displayed items
                        fetchBillTempData(tableId);
                        // Reset selection and inputs after successful add
                        resetAddItemForm();
                    }
                })
                .catch(error => {
                    console.error('Error fetching temporary bill data:', error);
                    alert('Error checking the bill data.');
                });
        } else {
            alert('Error adding item to the bill.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error adding item to the bill.');
    });
}


// Reset add-item controls (select, qty, note, total, button)
function resetAddItemForm() {
    try {
        var selectEl = document.getElementById('SelectItem');
        if (window.selectItemChoices && typeof window.selectItemChoices.removeActiveItems === 'function') {
            // Clear current selection in Choices UI
            window.selectItemChoices.removeActiveItems();
        }
        if (selectEl) {
            // Reset underlying select to placeholder option
            selectEl.selectedIndex = 0;
            var evt = new Event('change');
            selectEl.dispatchEvent(evt);
        }
    } catch (e) {}

    try {
        // Reset quantity and computed total
        var qtyEl = document.getElementById('quantity');
        if (qtyEl) { qtyEl.value = 1; }
        selectedRate = 0;
        updateTotal();
    } catch (e) {}

    try {
        // Clear optional note
        var noteEl = document.getElementById('item_note');
        if (noteEl) { noteEl.value = ''; }
    } catch (e) {}

    try {
        // Disable Add button until next valid selection
        updateAddButtonState();
    } catch (e) {}
}


$(document).ready(function() {
    const tableId = document.getElementById('table_id').value;
    
    // Update blur state on page load
    updateAddButtonState();
    
    if (tableId && tableId !== '0') {
    fetchBillTempData(tableId);
    }
});

// Function to fetch and display the items in the bill_temp table
function fetchBillTempData(tableId) {
    fetch('<?= site_url('home/fetch_temp_bill') ?>/' + tableId)
        .then(response => response.json())        
        .then(data => {
            const tableBody = document.getElementById('billTempTableBody');
            tableBody.innerHTML = ''; // Clear existing rows
            let i = 0;
            let totalSum = 0;

            // Check if there are any items in the data
            if (data.items && data.items.length > 0) {
                // Populate the table with fetched items
                data.items.forEach(item => {
                    const row = document.createElement('tr');
                    i++;
                    let total = (item.menu_rate * item.quantity);
                    totalSum += total;
                    console.log(data);
                    row.innerHTML = `
                        <input type="hidden" name="menu_id[]" value="${item.menu_id}">
                        <input type="hidden" name="menu_name[]" value="${item.menu_name}">
                        <input type="hidden" name="menu_rate[]" value="${item.menu_rate}">
                        <input type="hidden" name="quantity[]" value="${item.quantity}">
                        <td class="text-center">${i}</td>
                        <td>${item.menu_name}</td>
                        <td class="text-center">${item.menu_rate}</td>
                        <td class="text-center" style="padding: 5px;">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <button class="btn btn-outline-secondary" type="button" onclick="updateQuantity(${item.id}, -1)" style="border-color: lightgray; padding: 0px 10px;"><h3 class="mb-0">-</h3></button>
                                </div>
                                <input type="number" class="form-control text-center" id="quantity_${item.id}" placeholder="123" value="${item.quantity}" style="padding: 10px 0px;">
                                <div class="input-group-append">
                                    <button class="btn btn-outline-secondary" type="button" onclick="updateQuantity(${item.id}, 1)" style="border-color: lightgray; padding: 0px 10px;"><h3 class="mb-0">+</h3></button>
                                </div>
                            </div>
                        </td>
                        <td class="text-center" style="font-weight: 700;">${total}</td>
                        <td class="text-center"><a onclick="removeItem(${item.id})"><i class="text-danger fa-solid fa-xmark fa-lg"></i></a></td>
                    `;
                    tableBody.appendChild(row);
                });
            }

            // Update the total bill at the bottom (will handle print button visibility)
            updateTotalBill(totalSum);
            
            // Add event listeners to all quantity inputs for live updates
            if (data.items && data.items.length > 0) {
                addQuantityEventListeners();
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
}


// Function to remove item from bill_temp table
function removeItem(itemId) {
    const tableId = document.getElementById('table_id').value;
    // Send delete request to server
    csrfFetch('<?= site_url('home/remove_temp_item') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ itemId: itemId, tableId: tableId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            fetch('<?= site_url('home/fetch_temp_bill') ?>/' + tableId)
                .then(response => response.json())
                .then(tempBillData => {
                    
                    // Check the length of the 'items' array from the response
                    if (tempBillData.items && tempBillData.items.length === 0) {
                        location.reload();  // Refresh the page if it's the first entry
                    } else {
                        // Otherwise, continue as usual and refresh the displayed items
                        fetchBillTempData(tableId);
                    }
                })
                .catch(error => {
                    console.error('Error fetching temporary bill data:', error);
                    alert('Error checking the bill data.');
                });
        } else {
            alert('Error removing item.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
}

// Function to update individual row total
function updateRowTotal(itemId, quantity) {
    console.log('updateRowTotal called with itemId:', itemId, 'quantity:', quantity);
    const quantityInput = document.getElementById(`quantity_${itemId}`);
    console.log('quantityInput found:', quantityInput);
    
    if (quantityInput) {
        const row = quantityInput.closest('tr');
        console.log('row found:', row);
        
        const rateElement = row.querySelector('td:nth-of-type(3)');
        console.log('rateElement found:', rateElement);
        const rate = parseFloat(rateElement.textContent);
        console.log('rate value:', rate);
        
        const totalCell = row.querySelector('td:nth-of-type(5)');
        console.log('totalCell found:', totalCell);
        
        const total = rate * quantity;
        console.log('calculated total:', total);
        
        totalCell.textContent = total.toFixed(2);
        console.log('totalCell updated to:', totalCell.textContent);
    } else {
        console.log('Quantity input not found for itemId:', itemId);
    }
}

// Function to update overall bill total
function updateOverallTotal() {
    console.log('updateOverallTotal called');
    const tableBody = document.getElementById('billTempTableBody');
    console.log('tableBody found:', tableBody);
    
    const rows = tableBody.querySelectorAll('tr');
    console.log('rows found:', rows.length);
    
    let totalSum = 0;
    
    rows.forEach((row, index) => {
        const totalCell = row.querySelector('td:nth-of-type(5)');
        console.log(`Row ${index} totalCell:`, totalCell);
        if (totalCell) {
            const total = parseFloat(totalCell.textContent) || 0;
            console.log(`Row ${index} total value:`, total);
            totalSum += total;
        }
    });
    
    console.log('Total sum calculated:', totalSum);
    updateTotalBill(totalSum);
}

function updateQuantity(itemId, delta) {
    console.log('updateQuantity called with itemId:', itemId, 'delta:', delta);
    const tableId = document.getElementById('table_id').value;
    const quantityInput = document.getElementById(`quantity_${itemId}`);
    let newQuantity = parseInt(quantityInput.value) + delta;
    
    // Prevent quantity from going below 1
    if (newQuantity < 1) newQuantity = 1;
    
    console.log('New quantity:', newQuantity);
    quantityInput.value = newQuantity;
    
    // Update calculations immediately
    updateRowTotal(itemId, newQuantity);
    updateOverallTotal();

    // Update quantity in the database
    csrfFetch('<?= site_url('home/update_quantity') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            id: itemId,
            quantity: newQuantity
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Refresh the entire table to ensure consistency
            fetchBillTempData(tableId);
        } else {
            console.error('Failed to update quantity in the database');
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
}

// Function to handle direct input changes in quantity fields
function handleQuantityInputChange(itemId) {
    const quantityInput = document.getElementById(`quantity_${itemId}`);
    if (quantityInput) {
        let quantity = parseInt(quantityInput.value) || 1;
        
        // Ensure minimum quantity of 1
        if (quantity < 1) {
            quantity = 1;
            quantityInput.value = quantity;
        }
        
        // Update calculations immediately
        updateRowTotal(itemId, quantity);
        updateOverallTotal();
        
        // Debounce database updates to avoid too many requests
        clearTimeout(window.quantityUpdateTimeout);
        window.quantityUpdateTimeout = setTimeout(() => {
            const tableId = document.getElementById('table_id').value;
            csrfFetch('<?= site_url('home/update_quantity') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    id: itemId,
                    quantity: quantity
                })
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (!data.success) {
                    console.error('Failed to update quantity in the database');
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        }, 500); // Wait 500ms before updating database
    }
}
// Function to add event listeners to quantity inputs
function addQuantityEventListeners() {
    const quantityInputs = document.querySelectorAll('input[id^="quantity_"]');
    quantityInputs.forEach(input => {
        // Remove existing listeners to avoid duplicates
        input.removeEventListener('input', handleQuantityInputChange);
        input.removeEventListener('change', handleQuantityInputChange);
        
        // Add new listeners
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

// Function to update the total bill display
function updateTotalBill(totalSum) {
    document.getElementById('totalBill').innerHTML = `<i class="fas fa-indian-rupee-sign"></i> ${totalSum.toFixed(2)}`;
    
    // Enable/disable print button based on total
    const printBtn = document.getElementById('printBtn');
    if (printBtn) {
        if (totalSum > 0) {
            printBtn.style.display = 'block';
            printBtn.disabled = false;
        } else {
            printBtn.style.display = 'none';
            printBtn.disabled = true;
        }
    }
}
</script>

<!-- Bill Preview Modal -->
<!-- Bill Preview Modal removed - printing is now direct -->

<!-- Captains Modal -->
<div class="modal fade" id="captainsModal" tabindex="-1" role="dialog" aria-labelledby="captainsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="captainsModalLabel">
                    <i class="fa-solid fa-user-tie"></i> Active Captains
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="captainsList">
                    <div class="text-center" style="padding: 20px;">
                        <i class="fa-solid fa-spinner fa-spin" style="font-size: 24px; color: var(--primary);"></i>
                        <p>Loading captains...</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Bill History Modal -->
<div class="modal fade" id="lastBillsModal" tabindex="-1" role="dialog" aria-labelledby="lastBillsModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document" style="max-width: 90%; width: 90%; margin: 20px auto;">
        <div class="modal-content" style="display: flex; flex-direction: column; max-height: 90vh; border: 1px solid #e5e7eb; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);">
            <div class="modal-header bill-history-header" style="flex-shrink: 0; background: #1e293b; border-bottom: 3px solid #0891b2; padding: 18px 24px;">
                <h5 class="modal-title" id="lastBillsModalLabel" style="color: #ffffff; font-weight: 600; font-size: 18px; letter-spacing: 0.3px;">
                    <i class="fa-solid fa-clock-rotate-left" style="margin-right: 8px; color: #0891b2;"></i> Bill History
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: #cbd5e1; opacity: 0.8; font-size: 24px;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" style="flex: 1; overflow-y: auto; padding: 24px; background: #f8fafc;">
                <div id="lastBillsList">
                    <div class="text-center" style="padding: 40px 20px;">
                        <i class="fa-solid fa-spinner fa-spin" style="font-size: 24px; color: #0891b2;"></i>
                        <p style="color: #64748b; font-weight: 500; margin-top: 12px;">Loading bills...</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer" style="flex-shrink: 0; background: #ffffff; border-top: 1px solid #e5e7eb; padding: 16px 24px;">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" style="background: #64748b; border: none; color: white; font-weight: 500; padding: 8px 20px; border-radius: 6px;">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Bill Modal -->
<div class="modal fade" id="editBillModal" tabindex="-1" role="dialog" aria-labelledby="editBillModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-primary" id="editBillModalLabel">
                    <i class="fa-solid fa-pen-to-square"></i> Edit Bill 
                    <span id="editBillNumber" class="text-muted"></span>
                </h5>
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
                                <th id="editGrandTotal">₹0.00</th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <div class="mt-3" style="border-top: 1px solid #dee2e6; padding-top: 15px;">
                    <h6><i class="fa-solid fa-plus-circle"></i> Add New Item</h6>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Select Menu Item</label>
                                <select class="form-control" id="addItemMenu">
                                    <option value="" disabled selected>Select item</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Quantity</label>
                                <input type="number" class="form-control" id="addItemQty" value="1" min="1">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>&nbsp;</label>
                                <button type="button" class="btn btn-primary btn-block" id="addItemBtn">
                                    <i class="fa-solid fa-plus"></i> Add
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="saveEditBill">
                    <i class="fa-solid fa-floppy-disk"></i> Save
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function openCaptainsModal() {
    $('#captainsModal').modal('show');
    loadCaptains();
}

function loadCaptains() {
    fetch('<?= site_url('home/get_captains') ?>')
        .then(response => response.json())
        .then(data => {
            const captainsList = document.getElementById('captainsList');
            if (data.success && data.captains && data.captains.length > 0) {
                let html = '<div class="table-responsive"><table class="table table-bordered table-hover">';
                html += '<thead><tr><th>#</th><th>Name</th><th>Mobile</th><th>Status</th><th>Action</th></tr></thead><tbody>';
                
                data.captains.forEach((captain, index) => {
                    const isActive = captain.status === 'active' || captain.status === null || captain.status === '';
                    html += `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${captain.name}</td>
                            <td>${captain.mobile}</td>
                            <td>
                                <span class="badge ${isActive ? 'badge-success' : 'badge-danger'}">
                                    ${isActive ? 'Active' : 'Inactive'}
                                </span>
                            </td>
                            <td>
                                <label class="switch">
                                    <input type="checkbox" ${isActive ? 'checked' : ''} 
                                           onchange="toggleCaptainStatus(${captain.user_id}, this.checked)">
                                    <span class="slider"></span>
                                </label>
                            </td>
                        </tr>
                    `;
                });
                
                html += '</tbody></table></div>';
                captainsList.innerHTML = html;
            } else {
                captainsList.innerHTML = '<div class="alert alert-info text-center">No captains found.</div>';
            }
        })
        .catch(error => {
            console.error('Error loading captains:', error);
            document.getElementById('captainsList').innerHTML = 
                '<div class="alert alert-danger text-center">Error loading captains. Please try again.</div>';
        });
}

function toggleCaptainStatus(userId, isActive) {
    const status = isActive ? 'active' : 'inactive';
    csrfFetch('<?= site_url('home/update_captain_status') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            user_id: userId,
            status: status
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            loadCaptains(); // Reload the list
        } else {
            alert('Error updating captain status: ' + (data.message || 'Unknown error'));
            loadCaptains(); // Reload to revert the change
        }
    })
    .catch(error => {
        console.error('Error updating captain status:', error);
        alert('Error updating captain status. Please try again.');
        loadCaptains(); // Reload to revert the change
    });
}

function openLastBillsModal() {
    $('#lastBillsModal').modal('show');
    loadLastBills();
}

function loadLastBills() {
    fetch('<?= site_url('home/get_last_bills') ?>')
        .then(response => response.json())
        .then(data => {
            const billsList = document.getElementById('lastBillsList');
            if (data.success && data.bills && data.bills.length > 0) {
                let html = '<div class="table-responsive" style="overflow-x: auto;"><table class="table" style="width: 100%; margin-bottom: 0; table-layout: fixed; border-collapse: separate; border-spacing: 0;">';
                html += '<thead><tr style="background: #1e293b; color: #ffffff;">';
                html += '<th style="width: 5%; min-width: 40px; padding: 14px 12px; border: none; font-weight: 600; font-size: 13px; text-align: center; letter-spacing: 0.3px;">#</th>';
                html += '<th style="width: 15%; min-width: 100px; padding: 14px 12px; border: none; font-weight: 600; font-size: 13px; letter-spacing: 0.3px;">Bill No</th>';
                html += '<th style="width: 18%; min-width: 120px; padding: 14px 12px; border: none; font-weight: 600; font-size: 13px; letter-spacing: 0.3px;">Table</th>';
                html += '<th style="width: 12%; min-width: 80px; padding: 14px 12px; border: none; font-weight: 600; font-size: 13px; text-align: right; letter-spacing: 0.3px;">Total</th>';
                html += '<th style="width: 25%; min-width: 150px; padding: 14px 12px; border: none; font-weight: 600; font-size: 13px; letter-spacing: 0.3px;">Date & Time</th>';
                html += '<th style="width: 25%; min-width: 140px; padding: 14px 12px; border: none; font-weight: 600; font-size: 13px; text-align: center; letter-spacing: 0.3px;">Action</th>';
                html += '</tr></thead><tbody>';
                
                // Professional color schemes - subtle alternating backgrounds
                const rowColors = [
                    { bg: '#ffffff', border: '#e5e7eb', accent: '#0891b2' },
                    { bg: '#f8fafc', border: '#e5e7eb', accent: '#0891b2' }
                ];
                
                data.bills.forEach((bill, index) => {
                    const date = new Date(bill.created_at);
                    const formattedDate = date.toLocaleString('en-US', { 
                        month: 'short', 
                        day: 'numeric', 
                        year: 'numeric', 
                        hour: '2-digit', 
                        minute: '2-digit', 
                        hour12: true 
                    });
                    
                    const rowColor = rowColors[index % 2];
                    const totalAmount = parseFloat(bill.total_amount || 0);
                    
                    // Professional amount badge colors based on value
                    let amountBadgeBg = '#10b981';
                    let amountBadgeText = '#ffffff';
                    if (totalAmount > 1000 && totalAmount <= 2000) {
                        amountBadgeBg = '#f59e0b';
                    } else if (totalAmount > 2000) {
                        amountBadgeBg = '#ef4444';
                    }
                    
                    html += `
                        <tr style="background: ${rowColor.bg}; border-bottom: 1px solid ${rowColor.border}; transition: background-color 0.2s ease;" 
                            onmouseover="this.style.backgroundColor='#f1f5f9';" 
                            onmouseout="this.style.backgroundColor='${rowColor.bg}';">
                            <td data-label="#" style="word-break: break-word; overflow-wrap: break-word; text-align: center; max-width: 0; padding: 16px 12px; color: #64748b; font-weight: 500; font-size: 14px; border: none;">
                                ${index + 1}
                            </td>
                            <td data-label="Bill No" style="word-break: break-word; overflow-wrap: break-word; max-width: 0; padding: 16px 12px; color: #1e293b; border: none;">
                                <span style="font-weight: 600; font-size: 14px; color: #0891b2;">${bill.bill_no}</span>
                            </td>
                            <td data-label="Table" style="word-break: break-word; overflow-wrap: break-word; max-width: 0; padding: 16px 12px; color: #1e293b; border: none;">
                                <div style="font-weight: 500; font-size: 14px; color: #334155;">${bill.table_name || 'N/A'}</div>
                                <div style="font-size: 12px; color: #64748b; margin-top: 4px;">${bill.table_category || 'N/A'}</div>
                            </td>
                            <td data-label="Total" style="word-break: break-word; overflow-wrap: break-word; text-align: right; max-width: 0; padding: 16px 12px; border: none;">
                                <span style="background: ${amountBadgeBg}; color: ${amountBadgeText}; padding: 6px 12px; border-radius: 6px; font-weight: 600; font-size: 14px; display: inline-block;">
                                    ₹${totalAmount.toFixed(2)}
                                </span>
                            </td>
                            <td data-label="Date & Time" style="word-break: break-word; overflow-wrap: break-word; font-size: 13px; max-width: 0; padding: 16px 12px; color: #64748b; border: none;">
                                <i class="fa-solid fa-calendar-days" style="margin-right: 6px; color: #94a3b8;"></i>${formattedDate}
                            </td>
                            <td data-label="Action" class="action-buttons-cell" style="max-width: 0; overflow: visible; padding: 16px 12px; border: none; text-align: center;">
                                <button class="btn btn-sm" onclick="viewBillDetails('${bill.bill_no}')" style="margin-right: 6px; padding: 6px 14px; font-size: 12px; white-space: nowrap; background: #0891b2; border: none; color: white; font-weight: 500; border-radius: 6px; transition: all 0.2s;" 
                                        onmouseover="this.style.background='#0e7490'; this.style.transform='translateY(-1px)';" 
                                        onmouseout="this.style.background='#0891b2'; this.style.transform='translateY(0)';">
                                    <i class="fa-solid fa-eye"></i> View
                                </button>
                                <button class="btn btn-sm" onclick="editBillFromHistory('${bill.bill_no}')" style="padding: 6px 14px; font-size: 12px; white-space: nowrap; background: #64748b; border: none; color: white; font-weight: 500; border-radius: 6px; transition: all 0.2s;" 
                                        onmouseover="this.style.background='#475569'; this.style.transform='translateY(-1px)';" 
                                        onmouseout="this.style.background='#64748b'; this.style.transform='translateY(0)';">
                                    <i class="fa-solid fa-pen-to-square"></i> Edit
                                </button>
                            </td>
                        </tr>
                    `;
                });
                
                html += '</tbody></table></div>';
                billsList.innerHTML = html;
            } else {
                billsList.innerHTML = '<div class="alert alert-info text-center" style="background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; padding: 20px; border-radius: 8px; font-weight: 500;">No bills found.</div>';
            }
        })
        .catch(error => {
            console.error('Error loading bills:', error);
            document.getElementById('lastBillsList').innerHTML = 
                '<div class="alert alert-danger text-center" style="background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; padding: 20px; border-radius: 8px; font-weight: 500;">Error loading bills. Please try again.</div>';
        });
}

function viewBillDetails(billNo) {
    csrfFetch('<?= site_url('home/getBillDetails') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'bill_no=' + encodeURIComponent(billNo)
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        if (data.status === 'success' && data.data && data.data.length > 0) {
            let html = '<div class="table-responsive"><table class="table table-bordered">';
            html += '<thead><tr><th>#</th><th>Menu Item</th><th>Rate</th><th>Qty</th><th>Total</th></tr></thead><tbody>';
            
            let grandTotal = 0;
            data.data.forEach((item, index) => {
                const total = parseFloat(item.menu_rate) * parseInt(item.quantity);
                grandTotal += total;
                html += `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${item.menu_name}</td>
                        <td>₹${parseFloat(item.menu_rate).toFixed(2)}</td>
                        <td>${item.quantity}</td>
                        <td>₹${total.toFixed(2)}</td>
                    </tr>
                `;
            });
            
            html += '</tbody></table></div>';
            html += `<div class="text-right mt-3"><h5>Grand Total: <strong>₹${grandTotal.toFixed(2)}</strong></h5></div>`;
            
            // Show in a new modal or alert
            const billDetailsModal = `
                <div class="modal fade" id="billDetailsViewModal" tabindex="-1" role="dialog">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Bill Details - ${billNo}</h5>
                                <button type="button" class="close" data-dismiss="modal">
                                    <span>&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">${html}</div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            // Remove existing modal if any
            const existingModal = document.getElementById('billDetailsViewModal');
            if (existingModal) {
                existingModal.remove();
            }
            
            // Add new modal to body
            document.body.insertAdjacentHTML('beforeend', billDetailsModal);
            $('#billDetailsViewModal').modal('show');
            
            // Remove modal from DOM after it's closed
            $('#billDetailsViewModal').on('hidden.bs.modal', function () {
                $(this).remove();
            });
        } else {
            alert('Failed to fetch bill details!');
        }
    })
    .catch(error => {
        console.error('Error fetching bill details:', error);
        alert('Error fetching bill details. Please try again.');
    });
}

function editBillFromHistory(billNo) {
    csrfFetch('<?= site_url('home/getBillDetails') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'bill_no=' + encodeURIComponent(billNo)
    })
    .then(response => {
        // Check if response is OK
        if (!response.ok) {
            // Try to get error message from response
            return response.text().then(text => {
                try {
                    const errorData = JSON.parse(text);
                    throw new Error(errorData.message || 'Server error: ' + response.status);
                } catch (e) {
                    // If not JSON, it's probably an HTML error page
                    throw new Error('Server error: ' + response.status + ' - ' + response.statusText);
                }
            });
        }
        
        // Check content type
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
        console.log('Bill details response:', data);
        
        if (data.status === 'success' && data.data && Array.isArray(data.data) && data.data.length > 0) {
            $('#editBillNumber').text(billNo);
            const tbody = $('#editBillDetailsTable');
            tbody.empty();

            data.data.forEach((item, index) => {
                const rate = parseFloat(item.menu_rate) || 0;
                const qty = parseInt(item.quantity) || 1;
                const total = rate * qty;
                
                const row = `
                    <tr data-bill-id="${item.bill_id}">
                        <td>${index + 1}</td>
                        <td>${item.menu_name}</td>
                        <td>₹${rate.toFixed(2)}</td>
                        <td>
                            <input type="number" class="form-control form-control-sm qty-input" 
                                   value="${qty}" min="1" style="width: 80px;" 
                                   onchange="updateEditLineTotal(this)">
                        </td>
                        <td class="line-total">₹${total.toFixed(2)}</td>
                        <td>
                            <button type="button" class="btn btn-danger btn-sm btn-remove-line">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
                tbody.append(row);
            });

            // Load menus for Add Item dropdown
            loadMenusForEdit();
            
            updateEditGrandTotal();
            $('#editBillModal').modal('show');
        } else {
            const errorMsg = data.message || 'No bill data found or bill is empty';
            console.error('Bill data validation failed:', data);
            alert('Failed to load bill for edit: ' + errorMsg);
        }
    })
    .catch(error => {
        console.error('Error loading bill for edit:', error);
        alert('An error occurred while loading bill for edit: ' + error.message);
    });
}

function loadMenusForEdit() {
    fetch('<?= site_url('home/getMenus') ?>')
        .then(response => response.json())
        .then(res => {
            const menuSelect = $('#addItemMenu');
            menuSelect.empty();
            menuSelect.append('<option value="" disabled selected>Select item</option>');
            if (res && res.success && Array.isArray(res.menus)) {
                res.menus.forEach(m => {
                    menuSelect.append(`<option value="${m.menu_id}" data-rate="${m.rate}">${m.name} - ₹${parseFloat(m.rate).toFixed(2)}</option>`);
                });
            }
        })
        .catch(error => {
            console.error('Error loading menus:', error);
        });
}

// Add Item handler for edit bill modal
$(document).on('click', '#addItemBtn', function () {
    const selected = $('#addItemMenu option:selected');
    const menuId = selected.val();
    if (!menuId) { 
        alert('Please select a menu item');
        return; 
    }
    const menuName = selected.text().split(' - ')[0];
    const rate = parseFloat(selected.data('rate')) || 0;
    const qty = Math.max(1, parseInt($('#addItemQty').val() || '1'));
    const index = $('#editBillDetailsTable tr').length;

    const newRow = `
        <tr data-new-item="1" data-menu-id="${menuId}">
            <td>${index + 1}</td>
            <td>${menuName}</td>
            <td>₹${rate.toFixed(2)}</td>
            <td>
                <input type="number" class="form-control form-control-sm qty-input" 
                       value="${qty}" min="1" style="width: 80px;" 
                       onchange="updateEditLineTotal(this)">
            </td>
            <td class="line-total">₹${(rate * qty).toFixed(2)}</td>
            <td>
                <button type="button" class="btn btn-danger btn-sm btn-remove-line">
                    <i class="fa-solid fa-trash"></i>
                </button>
            </td>
        </tr>
    `;
    $('#editBillDetailsTable').append(newRow);
    updateEditGrandTotal();
    // Reset selection back to placeholder and qty to 1
    $('#addItemMenu').val('');
    $('#addItemQty').val('1');
});

function updateEditLineTotal(input) {
    const row = $(input).closest('tr');
    const rate = parseFloat(row.find('td:eq(2)').text().replace('₹', '')) || 0;
    const qty = parseInt($(input).val()) || 1;
    const total = rate * qty;
    row.find('.line-total').text('₹' + total.toFixed(2));
    updateEditGrandTotal();
}

function updateEditGrandTotal() {
    let sum = 0;
    $('#editBillDetailsTable tr').each(function () {
        if (!$(this).hasClass('to-delete')) {
            const line = parseFloat($(this).find('.line-total').text().replace('₹', '') || '0');
            sum += line;
        }
    });
    $('#editGrandTotal').text('₹' + sum.toFixed(2));
}

// Remove line handler
$(document).on('click', '.btn-remove-line', function () {
    const row = $(this).closest('tr');
    if (row.hasClass('to-delete')) {
        row.removeClass('to-delete').show();
    } else {
        row.addClass('to-delete').css('opacity', '0.5');
    }
    updateEditGrandTotal();
});

// Save edited bill
$(document).on('click', '#saveEditBill', function () {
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

    csrfFetch('<?= site_url('home/updateBillDetails') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'bill_no=' + encodeURIComponent(billNo) + 
              '&items=' + encodeURIComponent(JSON.stringify(items)) + 
              '&delete_ids=' + encodeURIComponent(JSON.stringify(deleteIds)) + 
              '&new_items=' + encodeURIComponent(JSON.stringify(newItems))
    })
    .then(response => response.json())
    .then(resp => {
        if (resp.success) {
            $('#editBillModal').modal('hide');
            alert('Bill updated successfully!');
            loadLastBills(); // Reload the bills list
        } else {
            alert(resp.message || 'Failed to update bill');
        }
    })
    .catch(error => {
        console.error('Error saving bill:', error);
        alert('Error while saving bill');
    });
});

// Direct print function - saves bill and prints immediately without preview
function directPrintBill() {
    const tableId = document.getElementById('table_id').value;
    if (!tableId || tableId === '0') {
        alert('Please select a table first');
        return;
    }
    
    const rows = Array.from(document.querySelectorAll('#billTempTableBody tr'));
    if (!rows.length) {
        alert('No items in the bill. Please add items first.');
        return;
    }
    
    // Sync all visible quantity inputs to hidden inputs before collecting data
    rows.forEach(r => {
        const visibleQtyInput = r.querySelector('input[id^="quantity_"]');
        const hiddenQtyInput = r.querySelector('input[name="quantity[]"]');
        if (visibleQtyInput && hiddenQtyInput) {
            const qty = parseInt(visibleQtyInput.value) || 1;
            hiddenQtyInput.value = qty;
        }
    });
    
    // Create FormData from form or table data
    const form = document.querySelector('form[action*="save_bill"]');
    const formData = form ? new FormData(form) : new FormData();
    
    // If no form, build FormData from table rows
    if (!form) {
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
            // Direct print inside a hidden iframe - no preview modal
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
                        window.location.href = '<?= site_url('home/bill_dashboard') ?>';
                    };
                    if ('onafterprint' in cw) {
                        cw.onafterprint = function() {
                            redirectToDashboard();
                        };
                    } else {
                        // Fallback: when print dialog closes, window typically regains focus
                        var onFocus = function() {
                            window.removeEventListener('focus', onFocus);
                            redirectToDashboard();
                        };
                        window.addEventListener('focus', onFocus);
                    }
                    cw.focus();
                    cw.print();
                } catch (e) {}
            };
            frame.src = url;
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

