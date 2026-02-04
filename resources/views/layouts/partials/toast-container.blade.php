<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index:1055;">
    <style>
        :root {
            --toast-duration: 1s;
            --toast-bg: rgb(49, 206, 54);
            --toast-text: #ffffff;
            --toast-text-sub: rgba(255,255,255,0.9);
        }
        .toast-premium {
            background-color: var(--toast-bg) !important;
            color: var(--toast-text) !important;
            border: none !important;
            border-radius: 12px !important;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15) !important;
            min-width: 320px;
            overflow: hidden;
            font-family: system-ui, -apple-system, "Segoe UI", sans-serif;
            position: relative;
            transition: background-color 0.1s ease;
        }
        .toast-success {
            --toast-bg: rgb(49, 206, 54) !important;
        }
        .toast-danger {
            --toast-bg: rgb(242, 89, 97) !important;
        }
        .toast-warning {
            --toast-bg: rgb(255, 173, 70) !important;
        }
        .toast.show { animation: slideInRight .1s cubic-bezier(0.215, 0.610, 0.355, 1.000) forwards; }
        .toast.hide { animation: slideOutRight .1s ease forwards; }
        .toast-header-clean {
            background: transparent !important;
            border-bottom: none !important;
            padding: 15px 15px 5px 15px;
            display: flex;
            align-items: center;
            justify-content: flex-start;
        }
        .icon-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            color: #fff;
        }
        .toast-title {
            font-weight: 700;
            font-size: 1.05rem;
            color: #fff;
            letter-spacing: 0.3px;
        }
        .toast-body-clean {
            padding: 0px 15px 15px 52px;
            color: var(--toast-text-sub);
            font-size: 0.9rem;
            line-height: 1.4;
        }
        .checkmark__circle {
            stroke-dasharray: 166;
            stroke-dashoffset: 166;
            stroke-width: 2;
            stroke-miterlimit: 10;
            stroke: #fff;
            fill: none;
            animation: stroke 0.10s cubic-bezier(0.65, 0, 0.45, 1) forwards;
        }
        .checkmark__check {
            transform-origin: 50% 50%;
            stroke-dasharray: 48;
            stroke-dashoffset: 48;
            stroke: #fff;
            stroke-width: 3;
            fill: none;
            animation: stroke 0.1s cubic-bezier(0.65, 0, 0.45, 1) 0.4s forwards;
        }
        .icon-pulse {
            animation: iconPop 0.5s ease-out forwards;
        }
        @keyframes stroke { 100% { stroke-dashoffset: 0; } }
        @keyframes iconPop {
            0% { transform: scale(0.5); opacity: 0; }
            80% { transform: scale(1.15); }
            100% { transform: scale(1); opacity: 1;}
        }
        .toast-progress-track {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: rgba(0,0,0,0.1);
        }
        .toast-progress-fill {
            height: 100%;
            width: 100%;
            background: rgba(255,255,255, 0.7);
            transform-origin: left;
        }
        .toast.show .toast-progress-fill {
            animation: toastTimer var(--toast-duration) linear forwards;
        }
        @keyframes toastTimer {
            from { transform: scaleX(1); }
            to   { transform: scaleX(0); }
        }
        .btn-close-white-custom {
            margin-left: auto;
            background: transparent url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23ffffff'%3e%3cpath d='M.293.293a1 1 0 0 1 1.414 0L8 6.586 14.293.293a1 1 0 1 1 1.414 1.414L9.414 8l6.293 6.293a1 1 0 0 1-1.414 1.414L8 9.414l-6.293 6.293a1 1 0 0 1-1.414-1.414L6.586 8 .293 1.707a1 1 0 0 1 0-1.414z'/%3e%3c/svg%3e") center/1em auto no-repeat;
            border: 0;
            opacity: 0.6;
            width: 1em;
            height: 1em;
            transition: opacity 0.1s;
            cursor: pointer;
        }
        .btn-close-white-custom:hover { opacity: 1; }
        @keyframes slideInRight {
            from { transform: translateX(110%); opacity: 0; }
            to   { transform: translateX(0); opacity: 1; }
        }
        @keyframes slideOutRight {
            from { transform: translateX(0); opacity: 1; }
            to   { transform: translateX(110%); opacity: 0; }
        }
    </style>

    <div id="liveToast" class="toast toast-premium" role="alert" aria-live="assertive" aria-atomic="true" 
         data-success="{{ session('success') }}" 
         data-error="{{ session('error') }}">
        <div class="toast-header toast-header-clean">
            <div class="icon-wrapper" id="toastIconWrapper"></div>
            <strong class="toast-title" id="toastTitle">Notification</strong>
            <button type="button" class="btn-close-white-custom" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body toast-body-clean" id="toastBody"></div>
        <div class="toast-progress-track">
            <div class="toast-progress-fill"></div>
        </div>
    </div>
</div>