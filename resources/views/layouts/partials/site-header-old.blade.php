<style>
    :root {
        --primary-color: #17a2b8;
        --secondary-color: #fd7e14;
        --dark-text: #0d2642;
        --light-bg: #f8f9fa;
        --card-bg: #ffffff;
    }

    .header-wrapper {
        position: relative;
        z-index: 1000;
        background-color: #ffffff;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
    }

    .top-navbar {
        padding: 10px 0;
        border-bottom: 1px solid rgba(0,0,0,0.05);
    }

    .main-navbar {
        padding: 0;
        position: relative;
    }

    .nav-item {
        position: static;
    }

    .nav-link {
        color: var(--dark-text) !important;
        font-weight: 600;
        padding: 15px 20px !important;
        font-size: 15px;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: color 0.3s;
    }

    .nav-link:hover {
        color: var(--primary-color) !important;
    }

    .mega-menu-container {
        position: absolute;
        top: 100%;
        left: 0;
        width: 100%;
        background: #fff;
        visibility: hidden;
        opacity: 0;
        transform: translateY(10px);
        transition: all 0.3s ease;
        box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        border-top: 3px solid var(--primary-color);
        z-index: 999;
        display: flex;
        justify-content: center;
    }

    .nav-item:hover .mega-menu-container {
        visibility: visible;
        opacity: 1;
        transform: translateY(0);
    }

    .mega-menu-inner {
        width: 100%;
        max-width: 1200px;
        display: flex;
        min-height: 400px;
    }

    .menu-left-panel {
        width: 60%;
        background-color: #ffffff;
        padding: 30px;
        border-right: 1px solid #eee;
        display: flex;
        flex-direction: column;
    }

    .menu-header-title {
        font-size: 13px;
        text-transform: uppercase;
        color: #888;
        margin-bottom: 20px;
        font-weight: 700;
        letter-spacing: 1px;
        border-bottom: 1px solid #eee;
        padding-bottom: 10px;
    }

    .submenu-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
    }

    .submenu-item {
        display: block;
    }

    .submenu-link {
        display: flex;
        align-items: center;
        padding: 10px 15px;
        text-decoration: none;
        color: var(--dark-text);
        font-weight: 600;
        font-size: 14px;
        border-radius: 8px;
        transition: all 0.2s;
        background-color: #f8f9fa;
        border: 1px solid transparent;
    }

    .submenu-link img {
        margin-right: 10px;
        width: 20px;
        height: 20px;
        object-fit: contain;
    }

    .submenu-link:hover {
        background-color: #e0f7fa;
        color: var(--primary-color);
        border-color: var(--primary-color);
        transform: translateX(5px);
    }

    .menu-right-panel {
        width: 40%;
        padding: 20px;
        background-color: #fcfcfc;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .feature-card {
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, var(--dark-text) 0%, #1a3c5e 100%);
        border-radius: 15px;
        overflow: hidden;
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        padding: 30px;
        color: white;
        box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    }

    .feature-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: url('https://img.freepik.com/free-photo/kids-learning-online_23-2148894987.jpg') no-repeat center center/cover;
        opacity: 0.4;
        transition: transform 0.5s;
    }

    .nav-item:hover .feature-card::before {
        transform: scale(1.1);
    }

    .feature-content {
        position: relative;
        z-index: 2;
    }

    .feature-tag {
        background-color: var(--secondary-color);
        color: white;
        padding: 5px 12px;
        border-radius: 5px;
        font-size: 11px;
        font-weight: bold;
        text-transform: uppercase;
        display: inline-block;
        margin-bottom: 15px;
    }

    .feature-title {
        font-size: 22px;
        font-weight: 700;
        margin-bottom: 10px;
        line-height: 1.3;
        color: #fff;
    }

    .feature-desc {
        font-size: 13px;
        opacity: 0.9;
        margin-bottom: 0;
        color: #ddd;
    }

    @media (max-width: 991px) {
        .mega-menu-container {
            position: static;
            visibility: visible;
            opacity: 1;
            transform: none;
            display: none;
            box-shadow: none;
            border-top: none;
        }
        
        .dropdown-active .mega-menu-container {
            display: block;
        }

        .mega-menu-inner {
            flex-direction: column;
            min-height: auto;
        }

        .menu-left-panel, .menu-right-panel {
            width: 100%;
            border: none;
            padding: 15px;
        }

        .submenu-list {
            grid-template-columns: 1fr;
        }

        .menu-right-panel {
            display: none; 
        }
    }
</style>

<div class="header-wrapper">
    <div class="container">
        <div class="top-navbar d-flex justify-content-between align-items-center">
            <a href="{{ url('/') }}">
                <img src="{{ isset($schoolDtl) && $schoolDtl->logo ? asset($schoolDtl->logo) : asset('logo/logo.png') }}" alt="Logo" height="50">
            </a>
            
            <div class="d-flex gap-2">
                 @if (Auth::guard('student')->check() || Auth::guard('parent')->check())
                    <a href="{{ url('student/dashboard') }}" class="btn btn-info text-white fw-bold rounded-pill px-4">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-info fw-bold rounded-pill px-4">Login</a>
                    <a href="{{ route('student.register') }}" class="btn btn-info text-white fw-bold rounded-pill px-4">Register</a>
                @endif
            </div>
        </div>

        <nav class="navbar navbar-expand-lg main-navbar">
            <button class="navbar-toggler" type="button" onclick="toggleMobileMenu()">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-center" id="navbarContent">
                <ul class="navbar-nav">
                    @foreach ($navigationMenu as $menuItem)
                        @php $hasSubmenu = !empty($menuItem['submenu']); @endphp
                        
                        <li class="nav-item {{ $hasSubmenu ? 'dropdown-trigger' : '' }}">
                            <a class="nav-link" href="{{ $menuItem['link'] }}">
                                <img src="{{ $menuItem['icon'] }}" width="20" height="20" alt="icon">
                                {{ $menuItem['title'] }}
                                @if ($hasSubmenu) <i class="fas fa-chevron-down" style="font-size: 10px;"></i> @endif
                            </a>

                            @if ($hasSubmenu)
                                <div class="mega-menu-container">
                                    <div class="mega-menu-inner">
                                        
                                        <div class="menu-left-panel">
                                            <div class="menu-header-title">{{ $menuItem['title'] }} Categories</div>
                                            <ul class="submenu-list">
                                                @foreach ($menuItem['submenu'] as $subMenuItem)
                                                    <li class="submenu-item">
                                                        <a href="{{ $subMenuItem['link'] }}" class="submenu-link">
                                                            <img src="{{ $subMenuItem['icon'] }}" alt="icon">
                                                            {{ $subMenuItem['title'] }}
                                                        </a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>

                                        <div class="menu-right-panel">
                                            <div class="feature-card">
                                                <div class="feature-content">
                                                    <span class="feature-tag">Featured</span>
                                                    <h3 class="feature-title">Explore Tamil<br>Online Learning</h3>
                                                    <p class="feature-desc">Interactive classes designed for all ages.</p>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </nav>
    </div>
</div>

<script>
    function toggleMobileMenu() {
        var menu = document.getElementById('navbarContent');
        menu.classList.toggle('show');
    }

    document.querySelectorAll('.dropdown-trigger').forEach(item => {
        item.addEventListener('click', function() {
            if (window.innerWidth < 992) {
                this.classList.toggle('dropdown-active');
            }
        });
    });
</script>