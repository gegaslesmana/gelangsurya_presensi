 <!-- Core CSS -->
 <link rel="stylesheet" href="{{ asset('assets/vendor/css/rtl/core.css') }}" />
 <link rel="stylesheet" href="{{ asset('assets/vendor/css/rtl/theme-semi-dark.css') }}" />
 <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}" />

 <!-- Vendors CSS -->
 <link rel="stylesheet" href="{{ asset('assets/vendor/libs/flatpickr/flatpickr.css') }}" />
 <link rel="stylesheet" href="{{ asset('assets/vendor/libs/bootstrap-datepicker/bootstrap-datepicker.css') }}" />
 <link rel="stylesheet" href="{{ asset('assets/vendor/libs/bootstrap-daterangepicker/bootstrap-daterangepicker.css') }}" />
 <link rel="stylesheet" href="{{ asset('assets/vendor/libs/jquery-timepicker/jquery-timepicker.css') }}" />
 <link rel="stylesheet" href="{{ asset('assets/vendor/libs/pickr/pickr-themes.css') }}" />
 <link rel="stylesheet" href="{{ asset('assets/vendor/libs/node-waves/node-waves.css') }}" />
 <link rel="stylesheet" href="{{ asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />
 <link rel="stylesheet" href="{{ asset('assets/vendor/libs/typeahead-js/typeahead.css') }}" />
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />
 <link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}" />
 <link rel="stylesheet" href="{{ asset('assets/vendor/libs/bootstrap-select/bootstrap-select.css') }}" />
 <link rel="stylesheet" href="{{ asset('assets/vendor/libs/typeahead-js/typeahead.css') }}" />
 <link rel="stylesheet" href="{{ asset('assets/vendor/libs/spinkit/spinkit.css') }}" />
 <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css" integrity="sha256-kLaT2GOSpHechhsozzB+flnD+zUyjE2LlfWPgU04xyI="
     crossorigin="" />

 <!-- Page CSS -->
<style>
    :root {
    --bs-primary: #00254a;
    --bs-primary-rgb: 0, 37, 74;
}

    .form-group {
        margin-bottom: 5px !important;
    }

    .swal2-container {
        z-index: 9999 !important;
    }

    .swal2-confirm {
        background-color: #1a6bd1 !important;
    }

    .noborder-form {
        width: 100%;
        border: 0px;
    }

    .noborder-form:focus {
        outline: none;
    }

    /* Custom Sidebar Color */
    #layout-menu {
        background: #00254a !important;
        color: #fff !important;
    }

    #layout-menu .app-brand-link,
    #layout-menu .app-brand-text,
    #layout-menu .menu-link,
    #layout-menu .menu-link .menu-icon,
    #layout-menu .menu-header,
    #layout-menu .menu-sub .menu-link {
        color: #fff !important;
    }

    #layout-menu .menu-inner>.menu-item.active>.menu-link,
    #layout-menu .menu-inner>.menu-item.open>.menu-link,
    #layout-menu .menu-sub>.menu-item.active>.menu-link {
       background: linear-gradient(135deg, #001a33, #00254a) !important;
        color: #fff !important;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    #layout-menu .menu-inner>.menu-item.active>.menu-link .menu-icon,
    #layout-menu .menu-inner>.menu-item.open>.menu-link .menu-icon,
    #layout-menu .menu-sub>.menu-item.active>.menu-link .menu-icon {
        color: #fff !important;
    }

    #layout-menu .menu-link .badge {
        color: #fff !important;
    }
    
    .menu-inner-shadow {
        box-shadow: none !important;
    }

    .btn-primary {
        background-color: #00254a !important;
        border-color: #00254a !important;
    }

    .btn-primary:hover,
    .btn-primary:focus,
    .btn-primary:active {
        background-color: #00254a !important;
        border-color: #00254a !important;
    }

    .bg-primary,
    .badge-primary,
    .alert-primary,
    .progress-bar {
        background-color: #00254a !important;
        border-color: #00254a !important;
    }

    .text-primary {
        color: #00254a !important;
    }

    .border-primary {
        border-color: #00254a !important;
    }

    .table thead.thead-dark th,
    .table-dark thead th {
        background-color: #00254a !important;
        color: #fff !important;
    }

    .table-dark,
    .table-dark > :not(caption) > * > * {
        background-color: #00254a !important;
        color: #fff !important;
        border-color: rgba(255, 255, 255, 0.15) !important;
    }

    .table-dark.table-striped > tbody > tr:nth-of-type(odd) > * {
        background-color: rgba(255, 255, 255, 0.05) !important;
    }

    .table-dark.table-hover > tbody > tr:hover > * {
        background-color: rgba(255, 255, 255, 0.08) !important;
    }

    /* ===== FIX SIDEBAR SCROLL & WARNA ===== */

#layout-menu {
    display: flex;
    flex-direction: column;
    background: #00254a !important;
}

/* Header sidebar (logo + user) */
#layout-menu .app-brand {
    position: sticky;
    top: 0;
    z-index: 20;
    background: #00254a !important;
}

/* Area menu yang bisa di-scroll */
#layout-menu .menu-inner {
    flex: 1;
    overflow-y: auto;
    background: #00254a !important;
    padding-top: 8px;
}

/* Hilangkan overlay hijau bawaan theme */
.menu-inner-shadow {
    display: none !important;
}
</style>
