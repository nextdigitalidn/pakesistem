<link href="{{ asset('css/tailwind/app.css?v='.$asset_v) }}" rel="stylesheet">

<link rel="stylesheet" href="{{ asset('css/vendor.css?v='.$asset_v) }}">

@if( in_array(session()->get('user.language', config('app.locale')), config('constants.langs_rtl')) )
	<link rel="stylesheet" href="{{ asset('css/rtl.css?v='.$asset_v) }}">
@endif

@yield('css')

<!-- app css -->
<link rel="stylesheet" href="{{ asset('css/app.css?v='.$asset_v) }}">

@if(isset($pos_layout) && $pos_layout)
	<style type="text/css">
		.content{
			padding-bottom: 0px !important;
		}
	</style>
@endif

<!-- MODERN THEME OVERRIDE -->
<style>
    :root {
        --primary-color: #10b981;
        --primary-gradient: linear-gradient(135deg, #10b981 0%, #059669 100%);
        --secondary-color: #3a3a5e;
        --accent-color: #ffd700;
        --bg-light: #f4f7fa;
        --text-dark: #333;
        --text-light: #777;
    }

    body {
        font-family: 'Poppins', sans-serif !important;
        background-color: var(--bg-light) !important;
        color: var(--text-dark);
    }

    /* SIDEBAR & BRAND */
    .main-sidebar,
    aside.side-bar {
        background: #fff !important; /* Clean White Sidebar */
        box-shadow: 0 0 20px rgba(0,0,0,0.05);
        border-right: 1px solid rgba(0,0,0,0.05);
    }
    
    /* Logo Center */
    aside.side-bar > a {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
    }
    
    aside.side-bar > a img {
        display: block !important;
        margin: 0 auto !important;
        max-width: 100%;
    }
    .sidebar-menu > li > a {
        color: #555 !important;
        font-weight: 500;
        border-radius: 0 25px 25px 0;
        margin-right: 10px;
        transition: all 0.3s;
    }
    .sidebar-menu > li:hover > a, .sidebar-menu > li.active > a {
        background: var(--primary-gradient) !important; /* Green Gradient Active */
        color: #fff !important;
        box-shadow: 0 4px 10px rgba(16, 185, 129, 0.3);
    }
    /* SIDEBAR ICONS - FONTAWESOME & SVG */
    .sidebar-menu > li > a > i,
    .sidebar-menu > li > a > svg,
    #side-bar a > i,
    #side-bar a > svg {
        width: 18px !important;
        min-width: 18px !important;
        height: 18px !important;
        line-height: 18px !important;
        text-align: center !important;
        margin-right: 10px !important;
        color: var(--primary-color) !important;
        transition: all 0.3s !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        vertical-align: middle !important;
        font-size: 16px !important;
    }
    .sidebar-menu > li:hover > a > i,
    .sidebar-menu > li.active > a > i,
    .sidebar-menu > li:hover > a > svg,
    .sidebar-menu > li.active > a > svg,
    #side-bar a:hover > i,
    #side-bar a:hover > svg,
    #side-bar .tw-bg-gray-200 a > i,
    #side-bar .tw-bg-gray-200 a > svg {
        color: #fff !important;
    }
    .treeview-menu > li > a > i,
    #side-bar .chiled a > i {
        margin-right: 8px !important;
        font-size: 14px !important;
        width: 16px !important;
        min-width: 16px !important;
        text-align: center !important;
        color: var(--text-light) !important;
    }
    .treeview-menu > li > a:hover > i,
    .treeview-menu > li.active > a > i,
    #side-bar .chiled a:hover > i,
    #side-bar .chiled a.tw-text-primary-700 > i {
        color: var(--primary-color) !important;
    }
    .treeview-menu {
        background: transparent !important;
        padding-left: 10px;
    }
    .treeview-menu > li > a {
        color: var(--text-light) !important;
        font-size: 13px;
    }
    .treeview-menu > li > a:hover, .treeview-menu > li.active > a {
        color: var(--primary-color) !important;
        font-weight: 600;
    }

    /* CONTENT WRAPPER */
    .content-wrapper {
        background-color: var(--bg-light) !important;
    }

    /* BOXES / CARDS */
    .box {
        border-radius: 15px !important;
        border-top: none !important;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05) !important; /* Softer deeper shadow */
        background: #fff;
        border: 1px solid rgba(0,0,0,0.02) !important;
        margin-bottom: 25px !important;
        transition: transform 0.3s;
    }
    .box:hover {
        transform: translateY(-2px);
    }
    .box-header {
        padding: 20px 25px !important;
        border-bottom: 1px solid #f0f0f0 !important;
        background: transparent;
    }
    .box-header .box-title {
        font-weight: 700 !important;
        font-size: 18px !important;
        color: var(--text-dark);
        letter-spacing: -0.5px;
    }

    /* INFO BOXES (DASHBOARD) - VIBRANT COLORS */
    .info-box {
        border-radius: 20px !important;
        box-shadow: 0 10px 25px rgba(0,0,0,0.08) !important;
        border: none !important;
        overflow: hidden;
        position: relative;
        background: #fff !important;
        display: flex;
        align-items: center;
        padding: 15px;
        transition: transform 0.3s;
    }
    .info-box:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.12) !important;
    }
    .info-box-icon {
        border-radius: 15px !important;
        background: rgba(16, 185, 129, 0.1) !important; /* Light green bg */
        color: var(--primary-color) !important;
        width: 60px !important;
        height: 60px !important;
        line-height: 60px !important;
        margin-right: 15px !important;
        font-size: 28px !important;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .info-box-content {
        padding: 0 !important;
        margin-left: 0 !important;
    }
    .info-box-text {
        font-weight: 600;
        color: var(--text-light);
        text-transform: uppercase;
        font-size: 11px;
        letter-spacing: 1px;
    }
    .info-box-number {
        font-size: 24px !important;
        font-weight: 800 !important;
        color: var(--text-dark);
    }
    
    /* Custom Colors for specific info boxes based on context/child index logic if possible, 
       but here we apply general vibrant styles */
    
    /* We can target specific dashboard boxes if they have specific classes, 
       otherwise we make them generally cleaner */
    
    .bg-aqua, .callout-info, .label-info, .modal-info .modal-body { background: linear-gradient(45deg, #00c6ff, #0072ff) !important; color: white !important; border:none !important; }
    .bg-green, .callout-success, .label-success, .modal-success .modal-body { background: linear-gradient(45deg, #11998e, #38ef7d) !important; color: white !important; border:none !important; }
    .bg-yellow, .callout-warning, .label-warning, .modal-warning .modal-body { background: linear-gradient(45deg, #f2994a, #f2c94c) !important; color: white !important; border:none !important; }
    .bg-red, .callout-danger, .label-danger, .modal-danger .modal-body { background: linear-gradient(45deg, #ff416c, #ff4b2b) !important; color: white !important; border:none !important; }
    .bg-purple { background: linear-gradient(45deg, #8e2de2, #4a00e0) !important; color: white !important; }
    .bg-teal { background: linear-gradient(45deg, #1d976c, #93f9b9) !important; color: white !important; }
    .bg-navy { background: linear-gradient(45deg, #2c3e50, #3498db) !important; color: white !important; }

    /* BUTTONS - MODERN & FRESH */
    .btn {
        border-radius: 8px !important; /* Modern rounded corners */
        box-shadow: 0 2px 6px rgba(0,0,0,0.1) !important;
        font-weight: 600 !important;
        padding: 8px 16px !important;
        border: none !important;
        transition: all 0.2s ease !important;
        font-size: 13px !important;
        letter-spacing: 0.3px !important;
        height: auto !important;
        line-height: 1.4 !important;
    }
    .btn:hover {
        transform: translateY(-1px) !important;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15) !important;
    }
    .btn-xs {
        padding: 4px 10px !important;
        font-size: 11px !important;
        border-radius: 6px !important;
    }
    .btn-sm {
        padding: 6px 12px !important;
        font-size: 12px !important;
        border-radius: 6px !important;
    }
    .btn-primary { background: var(--primary-gradient) !important; }
    .btn-success { background: linear-gradient(45deg, #11998e, #38ef7d) !important; }
    .btn-danger { background: linear-gradient(45deg, #ff416c, #ff4b2b) !important; }
    .btn-warning { background: linear-gradient(45deg, #f2994a, #f2c94c) !important; }
    .btn-info { background: linear-gradient(45deg, #00f260, #0575e6) !important; }

    /* FORMS - RAMPIING */
    .form-control {
        border-radius: 8px !important;
        border: 1px solid #e0e0e0 !important;
        padding: 8px 12px !important; /* Compact padding */
        height: 36px !important; /* Fixed height */
        background-color: #fcfcfc !important;
        transition: all 0.3s;
        font-size: 13px !important;
        line-height: 1.4 !important;
    }
    .form-control:focus {
        background-color: #fff !important;
        border-color: var(--primary-color) !important; /* Green accent focus */
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1) !important;
        outline: none !important;
    }
    input[type="date"],
    input[type="datetime-local"],
    input[type="time"] {
        height: 36px !important;
        padding: 6px 12px !important;
        font-size: 13px !important;
    }
    /* RAMPIING SELECT2 DROPDOWN */
    .select2-container--default .select2-selection--single {
        border-radius: 8px !important;
        border: 1px solid #e0e0e0 !important;
        height: 36px !important;
        background-color: #fcfcfc !important;
        min-height: 36px !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 36px !important;
        padding-left: 12px !important;
        padding-right: 20px !important;
        font-size: 13px !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 36px !important;
        right: 8px !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow b {
        border-color: #666 transparent transparent transparent !important;
        border-width: 5px 4px 0 4px !important;
        margin-top: -2px !important;
    }
    .select2-dropdown {
        border-radius: 8px !important;
        border: 1px solid #e0e0e0 !important;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1) !important;
    }
    .select2-results__option {
        padding: 8px 12px !important;
        font-size: 13px !important;
    }
    .select2-results__option--highlighted {
        background-color: var(--primary-color) !important;
        color: #fff !important;
    }

    /* TABLE */
    .table {
        margin-bottom: 0 !important;
        border-collapse: separate;
        border-spacing: 0;
    }
    .table thead th {
        background-color: #fafafa !important;
        color: var(--text-dark) !important;
        border-bottom: 2px solid #eee !important;
        border-top: none !important;
        font-weight: 700 !important;
        text-transform: uppercase;
        font-size: 11px;
        letter-spacing: 1px;
        padding: 15px !important;
    }
    .table tbody td {
        vertical-align: middle !important;
        border-top: 1px solid #f7f7f7 !important;
        color: #555;
        padding: 15px !important;
        font-size: 13px;
    }
    .table-striped tbody tr:nth-of-type(odd) {
        background-color: #fcfcfc !important;
    }
    .table-hover tbody tr:hover {
        background-color: #f0f4f8 !important;
    }

    /* MODALS */
    .modal-content {
        border-radius: 20px !important;
        border: none !important;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3) !important;
    }
    .modal-header {
        background: #fff !important;
        border-bottom: 1px solid #eee !important;
        border-radius: 20px 20px 0 0 !important;
        padding: 25px 30px !important;
    }
    .modal-title {
        font-weight: 800 !important;
        color: var(--text-dark);
        font-size: 20px;
    }
    .modal-footer {
        border-top: 1px solid #eee !important;
        padding: 20px 30px !important;
    }

    /* DROPDOWN BUTTONS - RAMPIING */
    .dropdown-toggle {
        height: 36px !important;
        padding: 6px 12px !important;
        font-size: 13px !important;
        line-height: 1.4 !important;
        border-radius: 8px !important;
    }
    .dropdown-menu {
        border-radius: 8px !important;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1) !important;
        border: 1px solid #e0e0e0 !important;
        padding: 4px 0 !important;
        margin-top: 4px !important;
    }
    .dropdown-menu > li > a {
        padding: 8px 16px !important;
        font-size: 13px !important;
        line-height: 1.4 !important;
    }
    .dropdown-menu > li > a:hover {
        background-color: rgba(16, 185, 129, 0.1) !important;
        color: var(--primary-color) !important;
    }
    .btn-group .btn {
        height: 36px !important;
        padding: 6px 12px !important;
        font-size: 13px !important;
    }
    
    /* DATE PICKER - RAMPIING */
    .daterangepicker {
        border-radius: 12px !important;
        box-shadow: 0 8px 24px rgba(0,0,0,0.15) !important;
        border: 1px solid #e0e0e0 !important;
    }
    .daterangepicker .calendar-table {
        font-size: 13px !important;
    }
    .daterangepicker .calendar-table th,
    .daterangepicker .calendar-table td {
        padding: 6px !important;
        font-size: 13px !important;
    }
    .daterangepicker .drp-buttons {
        padding: 10px !important;
    }
    .daterangepicker .drp-buttons .btn {
        height: 32px !important;
        padding: 4px 12px !important;
        font-size: 12px !important;
    }
    
    /* MOBILE RESPONSIVE FIXES */
    @media (max-width: 767px) {
        .form-control {
            padding: 6px 10px !important;
            height: 34px !important;
            font-size: 12px !important;
        }
        .select2-container--default .select2-selection--single {
            height: 34px !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 34px !important;
            padding-left: 10px !important;
            font-size: 12px !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 34px !important;
        }
        .dropdown-toggle {
            height: 34px !important;
            padding: 5px 10px !important;
            font-size: 12px !important;
        }
        .btn-group .btn {
            height: 34px !important;
            padding: 5px 10px !important;
            font-size: 12px !important;
        }
        /* Make modal fullscreen-ish on mobile for better space */
        .modal-dialog {
            margin: 10px;
        }
    }

    /* HEADER OVERRIDE (Agar menyatu dengan tema baru) */
    .main-header-custom {
        background: var(--primary-gradient) !important; /* Deep Green Gradient */
        box-shadow: 0 4px 20px rgba(16, 185, 129, 0.2);
    }
    
    /* NAVBAR MODERN STYLING */
    .navbar-default {
        border-radius: 12px !important;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08) !important;
        border: 1px solid rgba(0,0,0,0.05) !important;
    }
    .navbar-default .navbar-nav > li > a {
        padding: 10px 16px !important;
        font-size: 13px !important;
        font-weight: 500 !important;
        border-radius: 6px !important;
        margin: 2px 4px !important;
        transition: all 0.2s ease !important;
    }
    .navbar-default .navbar-nav > li > a:hover,
    .navbar-default .navbar-nav > li.active > a {
        background-color: var(--primary-color) !important;
        color: #fff !important;
    }
    .navbar-default .navbar-nav > li > a i {
        margin-right: 6px !important;
        font-size: 14px !important;
    }
    
    /* MODERN TABLE STYLING */
    .table-bordered {
        border: 1px solid #e8e8e8 !important;
        border-radius: 8px !important;
        overflow: hidden !important;
    }
    .table-bordered > thead > tr > th,
    .table-bordered > tbody > tr > td {
        border: 1px solid #f0f0f0 !important;
    }
    
    /* MODERN CARD/BOX STYLING */
    .box-header {
        border-radius: 12px 12px 0 0 !important;
    }
    .box-body {
        border-radius: 0 0 12px 12px !important;
    }
    
    /* MODERN INPUT GROUP */
    .input-group .form-control {
        border-radius: 8px 0 0 8px !important;
    }
    .input-group .input-group-addon {
        border-radius: 0 8px 8px 0 !important;
        padding: 6px 12px !important;
        height: 36px !important;
        line-height: 24px !important;
    }
    .input-group-btn .btn {
        border-radius: 0 8px 8px 0 !important;
    }
    
    /* MODERN PAGINATION */
    .pagination > li > a,
    .pagination > li > span {
        padding: 6px 12px !important;
        font-size: 12px !important;
        border-radius: 6px !important;
        margin: 0 2px !important;
        border: 1px solid #e0e0e0 !important;
    }
    .pagination > li.active > a,
    .pagination > li.active > span {
        background-color: var(--primary-color) !important;
        border-color: var(--primary-color) !important;
        color: #fff !important;
    }
    
    /* MODERN BADGE & LABEL */
    .badge, .label {
        padding: 4px 8px !important;
        font-size: 11px !important;
        font-weight: 600 !important;
        border-radius: 4px !important;
    }
    
    /* MODERN ALERT */
    .alert {
        border-radius: 8px !important;
        border: none !important;
        padding: 12px 16px !important;
        box-shadow: 0 2px 6px rgba(0,0,0,0.08) !important;
    }

    /* DataTables Global Styling - Compact Search and Length */
    div.dataTables_wrapper div.dataTables_length {
        font-size: 12px;
    }
    
    div.dataTables_wrapper div.dataTables_length label {
        font-size: 12px;
        margin-bottom: 0;
        font-weight: normal;
    }
    
    div.dataTables_wrapper div.dataTables_length select {
        width: 60px !important;
        height: 28px !important;
        padding: 2px 20px 2px 6px !important;
        font-size: 12px !important;
        line-height: 1.2 !important;
        margin: 0 5px !important;
        display: inline-block !important;
        border-radius: 4px !important;
    }
    
    div.dataTables_wrapper div.dataTables_filter {
        font-size: 12px;
    }
    
    div.dataTables_wrapper div.dataTables_filter label {
        font-size: 12px;
        margin-bottom: 0;
        font-weight: normal;
    }
    
    div.dataTables_wrapper div.dataTables_filter input {
        width: 180px !important;
        height: 28px !important;
        padding: 4px 8px !important;
        font-size: 12px !important;
        line-height: 1.2 !important;
        margin-left: 8px !important;
        display: inline-block !important;
        border-radius: 4px !important;
        border: 1px solid #ddd !important;
    }
    
    div.dataTables_wrapper div.dataTables_info {
        font-size: 12px;
        padding-top: 6px;
    }
    
    div.dataTables_wrapper div.dataTables_paginate {
        font-size: 12px;
    }
    
    div.dataTables_wrapper div.dataTables_paginate .pagination {
        margin: 0;
        font-size: 12px;
    }
    
    div.dataTables_wrapper div.dataTables_paginate .pagination > li > a {
        padding: 4px 8px;
        font-size: 12px;
        line-height: 1.4;
    }
    
    /* Mobile Responsive for DataTables */
    @media (max-width: 767px) {
        div.dataTables_wrapper div.dataTables_length {
            font-size: 11px;
            margin-bottom: 10px;
        }
        
        div.dataTables_wrapper div.dataTables_length label {
            font-size: 11px;
            display: block;
            margin-bottom: 5px;
        }
        
        div.dataTables_wrapper div.dataTables_length select {
            width: 55px !important;
            height: 26px !important;
            padding: 2px 18px 2px 5px !important;
            font-size: 11px !important;
            margin: 0 3px !important;
        }
        
        div.dataTables_wrapper div.dataTables_filter {
            font-size: 11px;
            margin-bottom: 10px;
        }
        
        div.dataTables_wrapper div.dataTables_filter label {
            font-size: 11px;
            display: block;
            margin-bottom: 5px;
        }
        
        div.dataTables_wrapper div.dataTables_filter input {
            width: 100% !important;
            max-width: 200px !important;
            height: 26px !important;
            padding: 3px 6px !important;
            font-size: 11px !important;
            margin-left: 0 !important;
            margin-top: 5px !important;
        }
        
        div.dataTables_wrapper div.dataTables_info {
            font-size: 11px;
            padding-top: 8px;
            margin-bottom: 5px;
        }
        
        div.dataTables_wrapper div.dataTables_paginate {
            font-size: 11px;
            margin-top: 5px;
        }
        
        div.dataTables_wrapper div.dataTables_paginate .pagination {
            font-size: 11px;
        }
        
        div.dataTables_wrapper div.dataTables_paginate .pagination > li > a {
            padding: 3px 6px;
            font-size: 11px;
            line-height: 1.3;
        }
        
        /* Table responsive on mobile */
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        
        table.dataTable {
            font-size: 11px;
        }
        
        table.dataTable th,
        table.dataTable td {
            padding: 4px 5px !important;
            font-size: 10px;
        }
        
        table.dataTable th {
            font-size: 10px;
            padding: 5px !important;
        }
        
        /* Hide less important columns on mobile */
        .dataTables_wrapper .table-responsive table {
            min-width: 600px;
        }
    }
    
    @media (max-width: 480px) {
        div.dataTables_wrapper div.dataTables_length select {
            width: 50px !important;
            height: 24px !important;
            font-size: 10px !important;
        }
        
        div.dataTables_wrapper div.dataTables_filter input {
            width: 100% !important;
            max-width: 150px !important;
            height: 24px !important;
            font-size: 10px !important;
        }
        
        div.dataTables_wrapper div.dataTables_info {
            font-size: 10px;
        }
        
        div.dataTables_wrapper div.dataTables_paginate .pagination > li > a {
            padding: 2px 5px;
            font-size: 10px;
        }
        
        table.dataTable th,
        table.dataTable td {
            padding: 3px 4px !important;
            font-size: 9px;
        }
        
        table.dataTable th {
            font-size: 9px;
        }
    }
    
    /* MOBILE RESPONSIVE - FORM ELEMENTS */
    @media (max-width: 767px) {
        /* Form Grid - Stack columns on mobile */
        .col-md-3, .col-md-4, .col-md-6, .col-md-8, .col-md-12,
        .col-sm-3, .col-sm-4, .col-sm-6, .col-sm-8, .col-sm-12 {
            width: 100% !important;
            margin-bottom: 10px;
        }
        
        /* Form Controls */
        .form-control, .select2-container--default .select2-selection--single {
            width: 100% !important;
            max-width: 100% !important;
            font-size: 14px !important; /* Larger for mobile touch */
            padding: 10px 12px !important;
            height: auto !important;
            min-height: 44px !important; /* iOS recommended touch target */
        }
        
        /* Input Groups */
        .input-group {
            width: 100% !important;
            display: flex;
            flex-wrap: wrap;
        }
        
        .input-group-addon {
            width: auto !important;
            min-width: 44px;
            padding: 10px 12px !important;
            font-size: 14px !important;
        }
        
        /* Buttons */
        .btn {
            width: 100% !important;
            margin-bottom: 10px;
            padding: 12px 16px !important;
            font-size: 14px !important;
            min-height: 44px !important;
        }
        
        .btn-group .btn {
            width: auto !important;
        }
        
        /* Labels */
        label {
            font-size: 13px !important;
            margin-bottom: 5px !important;
            display: block;
        }
        
        /* Form Groups */
        .form-group {
            margin-bottom: 15px !important;
        }
        
        /* Boxes and Cards */
        .box {
            margin-bottom: 15px !important;
            padding: 15px !important;
        }
        
        .box-header {
            padding: 15px !important;
        }
        
        .box-title {
            font-size: 16px !important;
        }
        
        /* Tables */
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            margin-bottom: 15px;
        }
        
        .table {
            font-size: 12px !important;
            min-width: 600px;
        }
        
        .table th, .table td {
            padding: 8px 6px !important;
            font-size: 12px !important;
        }
        
        /* Modals */
        .modal-dialog {
            margin: 10px !important;
            width: calc(100% - 20px) !important;
            max-width: 100% !important;
        }
        
        .modal-content {
            border-radius: 8px !important;
        }
        
        .modal-header, .modal-footer {
            padding: 12px 15px !important;
        }
        
        /* Navbar */
        .navbar-nav > li > a {
            padding: 10px 15px !important;
            font-size: 14px !important;
        }
        
        /* Sidebar Desktop - Show by default */
        @media (min-width: 1024px) {
            aside.side-bar {
                display: flex !important;
            }
        }
        
        @media (min-width: 768px) and (max-width: 1023px) {
            aside.side-bar {
                display: flex !important;
            }
        }
        
        /* Sidebar Mobile - Override Tailwind classes */
        @media (max-width: 767px) {
            aside.side-bar {
                width: 100% !important;
                max-width: 280px !important;
                position: fixed !important;
                top: 0 !important;
                left: 0 !important;
                height: 100vh !important;
                z-index: 1050 !important;
                transform: translateX(-100%) !important;
                transition: transform 0.3s ease-in-out !important;
                box-shadow: 2px 0 10px rgba(0,0,0,0.1) !important;
                overflow-y: auto !important;
                display: block !important;
            }
            
            aside.side-bar.small-view-side-active,
            body.sidebar-open aside.side-bar {
                transform: translateX(0) !important;
            }
        }
        
        /* Overlay for mobile sidebar */
        .overlay {
            display: none !important;
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1040;
        }
        
        body.sidebar-open .overlay,
        .overlay.active {
            display: block !important;
        }
        
        /* Ensure content doesn't overlap sidebar on mobile */
        @media (max-width: 767px) {
            .content-wrapper,
            #scrollable-container {
                margin-left: 0 !important;
            }
        }
        
        /* Info Boxes */
        .info-box {
            flex-direction: column;
            text-align: center;
            padding: 15px !important;
        }
        
        .info-box-icon {
            margin-right: 0 !important;
            margin-bottom: 10px !important;
        }
        
        /* Pagination */
        .pagination {
            flex-wrap: wrap;
            justify-content: center;
        }
        
        .pagination > li > a {
            padding: 8px 12px !important;
            font-size: 13px !important;
            margin: 2px;
        }
        
        /* Select2 Dropdown */
        .select2-container {
            width: 100% !important;
        }
        
        .select2-dropdown {
            font-size: 14px !important;
        }
        
        /* Date Picker */
        .datepicker {
            font-size: 14px !important;
        }
        
        .datepicker table {
            font-size: 13px !important;
        }
        
        /* Radio and Checkbox */
        input[type="radio"], input[type="checkbox"] {
            width: 20px !important;
            height: 20px !important;
            margin-right: 8px;
        }
        
        /* Textarea */
        textarea.form-control {
            min-height: 100px !important;
            font-size: 14px !important;
        }
        
        /* Action Button with Gear Icon */
        .btn-group .btn-xs.btn-default {
            padding: 4px 8px !important;
            min-width: 30px;
        }
        
        /* DataTables Length Menu Fix */
        .dataTables_length select {
            width: auto !important;
            min-width: 60px;
            padding: 4px 20px 4px 8px !important;
        }
        
        /* Filter Input Fix - Prevent Text Overlap */
        .dataTables_filter input {
            width: 100% !important;
            max-width: 200px !important;
            margin-left: 5px !important;
        }
        
        /* Filter Labels */
        .dataTables_length label,
        .dataTables_filter label {
            white-space: nowrap;
            margin-right: 5px;
        }
    }
    
    @media (max-width: 480px) {
        /* Extra small devices */
        .form-control, .select2-container--default .select2-selection--single {
            font-size: 16px !important; /* Prevent zoom on iOS */
        }
        
        .btn {
            font-size: 14px !important;
            padding: 10px 14px !important;
        }
        
        .box-header {
            padding: 12px !important;
        }
        
        .box-title {
            font-size: 14px !important;
        }
        
        .table th, .table td {
            padding: 6px 4px !important;
            font-size: 11px !important;
        }
        
        .modal-dialog {
            margin: 5px !important;
            width: calc(100% - 10px) !important;
        }
    }

    /* MODULE SIDEBAR COLORS - Warnai semua modul aktif */
    .sidebar-menu > li > a[style*="background-color"] {
        border-left: 4px solid currentColor !important;
        font-weight: 600 !important;
    }
    
    /* WhatsApp Module */
    .sidebar-menu > li > a[href*="whatsapp"]:not(:hover):not(.active),
    .sidebar-menu > li > a[style*="whatsapp"] {
        background: linear-gradient(135deg, #25D366 0%, #128C7E 100%) !important;
        color: #fff !important;
    }
    .sidebar-menu > li > a[href*="whatsapp"] > i,
    .sidebar-menu > li > a[href*="whatsapp"] > svg {
        color: #fff !important;
    }
    
    /* Commissions Module */
    .sidebar-menu > li > a[href*="commissions"]:not(:hover):not(.active),
    .sidebar-menu > li > a[style*="commissions"] {
        background: linear-gradient(135deg, #FF6B6B 0%, #FF8E53 100%) !important;
        color: #fff !important;
    }
    .sidebar-menu > li > a[href*="commissions"] > i,
    .sidebar-menu > li > a[href*="commissions"] > svg {
        color: #fff !important;
    }
    
    /* Project Module */
    .sidebar-menu > li > a[href*="project"]:not(:hover):not(.active),
    .sidebar-menu > li > a[style*="project"] {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
        color: #fff !important;
    }
    .sidebar-menu > li > a[href*="project"] > i,
    .sidebar-menu > li > a[href*="project"] > svg {
        color: #fff !important;
    }
    
    /* Accounting Module */
    .sidebar-menu > li > a[href*="accounting"]:not(:hover):not(.active),
    .sidebar-menu > li > a[style*="accounting"] {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%) !important;
        color: #fff !important;
    }
    .sidebar-menu > li > a[href*="accounting"] > i,
    .sidebar-menu > li > a[href*="accounting"] > svg {
        color: #fff !important;
    }
    
    /* Woocommerce Module */
    .sidebar-menu > li > a[href*="woocommerce"]:not(:hover):not(.active),
    .sidebar-menu > li > a[style*="woocommerce"] {
        background: linear-gradient(135deg, #96588a 0%, #8B4C89 100%) !important;
        color: #fff !important;
    }
    .sidebar-menu > li > a[href*="woocommerce"] > i,
    .sidebar-menu > li > a[href*="woocommerce"] > svg {
        color: #fff !important;
    }
    
    /* Asset Management Module */
    .sidebar-menu > li > a[href*="asset"]:not(:hover):not(.active),
    .sidebar-menu > li > a[style*="asset"] {
        background: linear-gradient(135deg, #fa709a 0%, #fee140 100%) !important;
        color: #333 !important;
    }
    .sidebar-menu > li > a[href*="asset"] > i,
    .sidebar-menu > li > a[href*="asset"] > svg {
        color: #333 !important;
    }
    
    /* Repair Module */
    .sidebar-menu > li > a[href*="repair"]:not(:hover):not(.active),
    .sidebar-menu > li > a[style*="repair"] {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%) !important;
        color: #fff !important;
    }
    .sidebar-menu > li > a[href*="repair"] > i,
    .sidebar-menu > li > a[href*="repair"] > svg {
        color: #fff !important;
    }
    
    /* Essentials Module */
    .sidebar-menu > li > a[href*="essentials"]:not(:hover):not(.active),
    .sidebar-menu > li > a[style*="essentials"] {
        background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%) !important;
        color: #333 !important;
    }
    .sidebar-menu > li > a[href*="essentials"] > i,
    .sidebar-menu > li > a[href*="essentials"] > svg {
        color: #333 !important;
    }
    
    /* HRM Module */
    .sidebar-menu > li > a[href*="hrm"]:not(:hover):not(.active),
    .sidebar-menu > li > a[style*="hrm"] {
        background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%) !important;
        color: #333 !important;
    }
    .sidebar-menu > li > a[href*="hrm"] > i,
    .sidebar-menu > li > a[href*="hrm"] > svg {
        color: #333 !important;
    }
    
    /* Product Catalogue Module */
    .sidebar-menu > li > a[href*="product-catalogue"]:not(:hover):not(.active),
    .sidebar-menu > li > a[style*="product-catalogue"],
    .sidebar-menu > li > a[style*="productcatalogue"] {
        background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%) !important;
        color: #333 !important;
    }
    .sidebar-menu > li > a[href*="product-catalogue"] > i,
    .sidebar-menu > li > a[href*="product-catalogue"] > svg {
        color: #333 !important;
    }
    
    /* Connector Module */
    .sidebar-menu > li > a[href*="connector"]:not(:hover):not(.active),
    .sidebar-menu > li > a[style*="connector"] {
        background: linear-gradient(135deg, #a18cd1 0%, #fbc2eb 100%) !important;
        color: #fff !important;
    }
    .sidebar-menu > li > a[href*="connector"] > i,
    .sidebar-menu > li > a[href*="connector"] > svg {
        color: #fff !important;
    }

</style>

<style type="text/css">
	/*
	* Pattern lock css
	* Pattern direction
	* http://ignitersworld.com/lab/patternLock.html
	*/
	.patt-wrap {
	  z-index: 10;
	}
	.patt-circ.hovered {
	  background-color: #cde2f2;
	  border: none;
	}
	.patt-circ.hovered .patt-dots {
	  display: none;
	}
	.patt-circ.dir {
	  background-image: url("{{asset('/img/pattern-directionicon-arrow.png')}}");
	  background-position: center;
	  background-repeat: no-repeat;
	}
	.patt-circ.e {
	  -webkit-transform: rotate(0);
	  transform: rotate(0);
	}
	.patt-circ.s-e {
	  -webkit-transform: rotate(45deg);
	  transform: rotate(45deg);
	}
	.patt-circ.s {
	  -webkit-transform: rotate(90deg);
	  transform: rotate(90deg);
	}
	.patt-circ.s-w {
	  -webkit-transform: rotate(135deg);
	  transform: rotate(135deg);
	}
	.patt-circ.w {
	  -webkit-transform: rotate(180deg);
	  transform: rotate(180deg);
	}
	.patt-circ.n-w {
	  -webkit-transform: rotate(225deg);
	   transform: rotate(225deg);
	}
	.patt-circ.n {
	  -webkit-transform: rotate(270deg);
	  transform: rotate(270deg);
	}
	.patt-circ.n-e {
	  -webkit-transform: rotate(315deg);
	  transform: rotate(315deg);
	}
</style>
@if(!empty($__system_settings['additional_css']))
    {!! $__system_settings['additional_css'] !!}
@endif

