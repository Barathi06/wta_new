<style>
    /* 1. Glassmorphism Effect & Refined Navbar */
    .dashboard-navbar {
        background-color: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        /* Modern glass effect */
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.03);
        padding: 12px 0;
        position: sticky;
        top: 0;
        z-index: 1000;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    }

    /* 2. Brand/Logo area */
    .navbar-brand {
        font-weight: 800;
        color: var(--primary-color) !important;
        letter-spacing: -0.5px;
    }

    /* 3. Modern Pill-Style Links */
    .nav-item {
        margin: 0 3px;
    }

    .nav-link {
        font-size: 0.95rem;
        font-weight: 600;
        color: #475569 !important;
        /* Professional slate */
        padding: 10px 18px !important;
        border-radius: 14px;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        display: flex;
        flex-direction: column;
        /* Icon on top of text for a "app" feel */
        align-items: center;
        gap: 4px;
        position: relative;
    }

    /* 4. Active & Hover State (The Pill) */
    .nav-link:hover,
    .nav-link.active {
        background-color: #f1f5f9;
        color: var(--primary-color) !important;
    }

    .nav-link.active::after {
        content: '';
        position: absolute;
        bottom: 5px;
        width: 5px;
        height: 5px;
        background: var(--primary-color);
        border-radius: 50%;
    }

    /* 5. Bouncy Icon Animation */
    .nav-link i {
        font-size: 1.2rem;
        transition: all 0.3s ease;
    }

    .nav-link:hover i {
        transform: translateY(-5px) scale(1.1);
        animation: iconBounce 0.5s ease infinite alternate;
    }

    @keyframes iconBounce {
        from {
            transform: translateY(0);
        }

        to {
            transform: translateY(-4px);
        }
    }

    /* 6. Refined User Section */
    .user-profile-nav {
        background: #f8fafc;
        padding: 5px 5px 5px 15px;
        border-radius: 50px;
        display: flex;
        align-items: center;
        gap: 12px;
        border: 1px solid rgba(0, 0, 0, 0.05);
        transition: 0.3s;
        cursor: pointer;
    }

    .user-profile-nav:hover {
        background: #f1f5f9;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .user-avatar-small {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        border: 2px solid white;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        object-fit: cover;
    }

    /* Floating Background Blobs */
    .blob {
        position: absolute;
        border-radius: 50%;
        filter: blur(60px);
        opacity: 0.25;
        z-index: -1;
    }
</style>

<div class="funny-background-wrapper">
    <div class="blob blob-1"
        style="background: var(--primary-color); width: 400px; height: 400px; top: -100px; left: -100px;"></div>
    <div class="blob blob-2"
        style="background: var(--secondary-color); width: 300px; height: 300px; bottom: -50px; right: -50px;"></div>
</div>

<nav class="navbar navbar-expand-lg dashboard-navbar" style="border-bottom:3px solid var(--primary-color);">
    <div class="container-fluid px-lg-5">

        <!-- Mobile Toggle -->
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse"
            data-bs-target="#studentNavbar">
            <span class="fas fa-bars text-primary"></span>
        </button>

        <a class="navbar-brand me-3" href="/">
            <i class="fas fa-globe" style="font-size: 1.5rem; color: var(--primary-color);"></i>
        </a>

        <div class="collapse navbar-collapse" id="studentNavbar">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('student.my-courses') ? 'active' : '' }}"
                        href="{{ route('student.my-courses') }}">
                        <i class="fas fa-book-open" style="color: var(--icon-bg-orange)"></i>
                        <span>Courses</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('classroom.index') ? 'active' : '' }}"
                        href="{{ route('classroom.index') }}">
                        <i class="fas fa-chalkboard-teacher" style="color: var(--icon-bg-teal)"></i>
                        <span>Classroom</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('student.my-reports') ? 'active' : '' }}"
                        href="{{ route('student.my-reports') }}">
                        <i class="fas fa-chart-line" style="color: var(--icon-bg-yellow)"></i>
                        <span>History</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('student-event') ? 'active' : '' }}"
                        href="{{ route('student-event') }}">
                        <i class="fas fa-calendar-check" style="color: var(--icon-bg-blue)"></i>
                        <span>Attendance</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('student.assignments') }}">
                        <i class="fas fa-tasks" style="color: var(--icon-bg-red)"></i>
                        <span>Tasks</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('student.star-contents') }}">
                        <i class="fas fa-star" style="color: var(--icon-bg-purple)"></i>
                        <span>Star Contents</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('student.payments') }}">
                        <i class="fas fa-wallet" style="color: var(--icon-bg-green)"></i>
                        <span>Payments</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('student.write-review.create') }}">
                        <i class="fas fa-heart" style="color: var(--icon-bg-rose)"></i>
                        <span>Write Review</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('student.support.create') }}">
                        <i class="fas fa-life-ring" style="color: var(--icon-bg-black)"></i>
                        <span>Support</span>
                    </a>
                </li>
            </ul>

            <!-- Profile Pill -->
            <div class="user-profile-nav">
                <div class="text-end d-none d-xl-block">
                    <span
                        style="font-weight: 700; color: #1e293b; font-size: 0.9rem; display: block; line-height: 1;">John</span>
                    <small class="text-muted" style="font-size: 0.7rem;">Student Account</small>
                </div>
                <img src="https://ui-avatars.com/api/?name=John+Doe&background=2ED0D4&color=fff" alt="Profile"
                    class="user-avatar-small">
            </div>
        </div>
    </div>
</nav>
