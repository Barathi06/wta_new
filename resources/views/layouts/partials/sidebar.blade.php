@if (Auth::guard('admin')->user()->role == 'curriculum_admin')
    <div class="sidebar" data-background-color="dark">
        <div class="sidebar-logo">
            <div class="logo-header" data-background-color="dark">
                <a href="" class="logo">
                    <img src="{{ url('admin/img/scintroadmin/scintro_logo.png') }}" alt="navbar brand" class="navbar-brand"
                        height="20" /> <span class="p-2 text-light">Scintro Systems</span>
                </a>
                <div class="nav-toggle">
                    <button class="btn btn-toggle toggle-sidebar">
                        <i class="gg-menu-right"></i>
                    </button>
                    <button class="btn btn-toggle sidenav-toggler">
                        <i class="gg-menu-left"></i>
                    </button>
                </div>
                <button class="topbar-toggler more">
                    <i class="gg-more-vertical-alt"></i>
                </button>
            </div>
        </div>

        <div class="sidebar-wrapper scrollbar scrollbar-inner">
            <div class="sidebar-content">
                <ul class="nav nav-secondary">
                    <li class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <a href="{{ route('admin.dashboard') }}">
                            <i class="fas fa-home"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('admin.profile') ? 'active' : '' }}">
                        <a href="{{ route('admin.profile') }}">
                            <i class="fas fa-user-circle"></i>
                            <p>My Profile</p>
                        </a>
                    </li>
                    <li class="nav-section">
                        <span class="sidebar-mini-icon">
                            <i class="fa fa-ellipsis-h"></i>
                        </span>
                        <h4 class="text-section">Sections</h4>
                    </li>


                    <li class="nav-item {{ request()->routeIs('pagetitles.index') ? 'active' : '' }}">
                        <a href="{{ route('pagetitles.index') }}">
                            <i class="fas fa-file"></i>
                            <p>Page Titles</p>
                        </a>
                    </li>
                    <li
                        class="nav-item {{ request()->routeIs('mainmenus.*', 'submenus.*', 'banners.*', 'liveclassPhotos.*', 'events.*', 'procedureContents.*', 'testimonials.*', 'librarytypes.*', 'librarybanners.*', 'bookcategories.*', 'starcontents.*') ? 'active' : '' }}">
                        <a data-bs-toggle="collapse" href="#sitemenu">
                            <i class="fas fa-home"></i>
                            <p>Site Menu</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse {{ request()->routeIs('mainmenus.*', 'submenus.*', 'banners.*', 'liveclassPhotos.*', 'events.*', 'procedureContents.*', 'testimonials.*', 'librarytypes.*', 'librarybanners.*', 'bookcategories.*', 'starcontents.*') ? 'show' : '' }}"
                            id="sitemenu">
                            <ul class="nav nav-collapse">
                                <li>
                                    <a data-bs-toggle="collapse" href="#header">
                                        <span class="sub-item">Header section</span>
                                        <span class="caret"></span>
                                    </a>
                                    <div class="collapse {{ request()->routeIs('mainmenus.*', 'submenus.*') ? 'show' : '' }}"
                                        id="header">
                                        <ul class="nav nav-collapse subnav">
                                            <li
                                                class="sub-nav {{ request()->routeIs('mainmenus.index') ? 'active' : '' }}">
                                                <a href="{{ route('mainmenus.index') }}">
                                                    <i class="fas fa-ellipsis-v"></i>
                                                    <span>Main Menu</span>
                                                </a>
                                            </li>
                                            <li
                                                class="sub-nav {{ request()->routeIs('submenus.index') ? 'active' : '' }}">
                                                <a href="{{ route('submenus.index') }}">
                                                    <i class="fas fa-ellipsis-v"></i>
                                                    <span>Sub Menu</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                                <li>
                                    <a data-bs-toggle="collapse" href="#main">
                                        <span class="sub-item">Main section</span>
                                        <span class="caret"></span>
                                    </a>
                                    <div class="collapse {{ request()->routeIs('banners.*', 'liveclassPhotos.*', 'events.*', 'procedureContents.*', 'testimonials.*','starcontents.*') ? 'show' : '' }}"
                                        id="main">
                                        <ul class="nav nav-collapse subnav">
                                            <li
                                                class="sub-nav {{ request()->routeIs('banners.index') ? 'active' : '' }}">
                                                <a href="{{ route('banners.index') }}">
                                                    <i class="fas fa-image"></i>
                                                    <span>Banners</span>
                                                </a>
                                            </li>
                                            <li
                                                class="sub-nav {{ request()->routeIs('liveclassPhotos.index') ? 'active' : '' }}">
                                                <a href="{{ route('liveclassPhotos.index') }}">
                                                    <i class="fas fa-upload"></i>
                                                    <span>Live-Class photos</span>
                                                </a>
                                            </li>
                                            <li
                                                class="sub-nav {{ request()->routeIs('events.index') ? 'active' : '' }}">
                                                <a href="{{ route('events.index') }}">
                                                    <i class="fas fa-calendar-alt"></i>
                                                    <span>Events</span>
                                                </a>
                                            </li>
                                            <li
                                                class="sub-nav {{ request()->routeIs('procedureContents.index') ? 'active' : '' }}">
                                                <a href="{{ route('procedureContents.index') }}">
                                                    <i class="fas fa-chalkboard-teacher"></i>
                                                    <span>Procedure Content</span>
                                                </a>
                                            </li>
                                            <li
                                                class="sub-nav {{ request()->routeIs('testimonials.index') ? 'active' : '' }}">
                                                <a href="{{ route('testimonials.index') }}">
                                                    <i class="fas fa-comment"></i>
                                                    <span>Testimonials</span>
                                                </a>
                                            </li>

                                            <li
                                                class="sub-nav {{ request()->routeIs('starcontents.index') ? 'active' : '' }}">
                                                <a href="{{ route('starcontents.index') }}">
                                                    <i class="fas fa-ellipsis-v"></i>
                                                    <span>Star Contents</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                                <li>
                                    <a data-bs-toggle="collapse" href="#library">
                                        <span class="sub-item">Library</span>
                                        <span class="caret"></span>
                                    </a>
                                    <div class="collapse {{ request()->routeIs('librarytypes.*', 'librarybanners.*', 'bookcategories.*') ? 'show' : '' }}"
                                        id="library">
                                        <ul class="nav nav-collapse subnav">
                                            <li
                                                class="sub-nav {{ request()->routeIs('librarytypes.index') ? 'active' : '' }}">
                                                <a href="{{ route('librarytypes.index') }}">
                                                    <i class="fas fa-layer-group"></i>
                                                    <span>Type of Library</span>
                                                </a>
                                            </li>
                                            <li
                                                class="sub-nav {{ request()->routeIs('librarybanners.index') ? 'active' : '' }}">
                                                <a href="{{ route('librarybanners.index') }}">
                                                    <i class="fas fa-image"></i>
                                                    <span>Library Banners</span>
                                                </a>
                                            </li>
                                            <li
                                                class="sub-nav {{ request()->routeIs('bookcategories.index') ? 'active' : '' }}">
                                                <a href="{{ route('bookcategories.index') }}">
                                                    <i class="fas fa-th-list"></i>
                                                    <span>Book Category</span>
                                                </a>
                                            </li>
                                            
                                        </ul>
                                    </div>
                                </li>

                            </ul>
                        </div>
                    </li>
                    <li
                        class="nav-item {{ request()->routeIs('our_syllabuses.*', 'samacheer_classes.*', 'samacheer_subjects.*', 'samacheer_syllabuses.*', 'sobl_stages.*', 'sobl_syllabuses.*') ? 'active' : '' }}">
                        <a data-bs-toggle="collapse" href="#syllabus">
                            <i class="fas fa-book-reader"></i>
                            <p>Learning Category</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse {{ request()->routeIs('our_syllabuses.*', 'samacheer_classes.*', 'samacheer_subjects.*', 'samacheer_syllabuses.*', 'sobl_stages.*', 'sobl_syllabuses.*') ? 'show' : '' }}"
                            id="syllabus">
                            <ul class="nav nav-collapse">
                                <li>
                                    <a data-bs-toggle="collapse" href="#learning_stages">
                                        <span class="sub-item">Our Stages</span>
                                        <span class="caret"></span>
                                    </a>
                                    <div class="collapse {{ request()->routeIs('our_syllabuses.*') ? 'show' : '' }}"
                                        id="learning_stages">
                                        <ul class="nav nav-collapse subnav">
                                            <li
                                                class="sub-nav {{ request()->routeIs('our_syllabuses.index') ? 'active' : '' }}">
                                                <a href="{{ route('our_syllabuses.index') }}">
                                                    <i class="fas fa-plus"></i>
                                                    <span>Our Syllabus</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                                <li>
                                    <a data-bs-toggle="collapse" href="#samacheer">
                                        <span class="sub-item">Samacheer</span>
                                        <span class="caret"></span>
                                    </a>
                                    <div class="collapse {{ request()->routeIs('samacheer_classes.*', 'samacheer_subjects.*', 'samacheer_syllabuses.*') ? 'show' : '' }}"
                                        id="samacheer">
                                        <ul class="nav nav-collapse subnav">
                                            <li
                                                class="sub-nav {{ request()->routeIs('samacheer_classes.index') ? 'active' : '' }}">
                                                <a href="{{ route('samacheer_classes.index') }}">
                                                    <i class="fas fa-plus"></i>
                                                    <span>Classes</span>
                                                </a>
                                            </li>
                                            <li
                                                class="sub-nav {{ request()->routeIs('samacheer_subjects.index') ? 'active' : '' }}">
                                                <a href="{{ route('samacheer_subjects.index') }}">
                                                    <i class="fas fa-plus"></i>
                                                    <span>Subjects</span>
                                                </a>
                                            </li>
                                            <li
                                                class="sub-nav {{ request()->routeIs('samacheer_syllabuses.index') ? 'active' : '' }}">
                                                <a href="{{ route('samacheer_syllabuses.index') }}">
                                                    <i class="fas fa-plus"></i>
                                                    <span>Syllabus</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                                <li>
                                    <a data-bs-toggle="collapse" href="#sobl">
                                        <span class="sub-item">Seal Of Biliteracy</span>
                                        <span class="caret"></span>
                                    </a>
                                    <div class="collapse {{ request()->routeIs('sobl_stages.*', 'sobl_syllabuses.*') ? 'show' : '' }}"
                                        id="sobl">
                                        <ul class="nav nav-collapse subnav">
                                            <li
                                                class="sub-nav {{ request()->routeIs('sobl_stages.index') ? 'active' : '' }}">
                                                <a href="{{ route('sobl_stages.index') }}">
                                                    <i class="fas fa-plus"></i>
                                                    <span>Stages</span>
                                                </a>
                                            </li>
                                            <li
                                                class="sub-nav {{ request()->routeIs('sobl_syllabuses.index') ? 'active' : '' }}">
                                                <a href="{{ route('sobl_syllabuses.index') }}">
                                                    <i class="fas fa-plus"></i>
                                                    <span>Syllabus</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </li>

                </ul>
            </div>
        </div>

    </div>
@elseif(Auth::guard('admin')->user()->role == 'site_admin')
    <div class="sidebar" data-background-color="dark">
        <div class="sidebar-logo">
            <div class="logo-header" data-background-color="dark">
                <a href="" class="logo">
                    <img src="{{ url('admin/img/scintroadmin/scintro_logo.png') }}" alt="navbar brand"
                        class="navbar-brand" height="20" /> <span class="p-2 text-light">Scintro Systems</span>
                </a>
                <div class="nav-toggle">
                    <button class="btn btn-toggle toggle-sidebar">
                        <i class="gg-menu-right"></i>
                    </button>
                    <button class="btn btn-toggle sidenav-toggler">
                        <i class="gg-menu-left"></i>
                    </button>
                </div>
                <button class="topbar-toggler more">
                    <i class="gg-more-vertical-alt"></i>
                </button>
            </div>
        </div>

        <div class="sidebar-wrapper scrollbar scrollbar-inner">
            <div class="sidebar-content">
                <ul class="nav nav-secondary">
                    <li class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <a href="{{ route('admin.dashboard') }}">
                            <i class="fas fa-home"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('admin.profile') ? 'active' : '' }}">
                        <a href="{{ route('admin.profile') }}">
                            <i class="fas fa-user-circle"></i>
                            <p>My Profile</p>
                        </a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('schools.index') ? 'active' : '' }}">
                        <a href="{{ route('schools.index') }}">
                            <i class="fas fa-desktop"></i>
                            <p>School Details</p>
                        </a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('users.index') ? 'active' : '' }}">
                        <a href="{{ route('users.index') }}">
                            <i class="fas fa-users"></i>
                            <p>Users</p>
                        </a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('pagetitles.approve') ? 'active' : '' }}">
                        <a href="{{ route('pagetitles.approve') }}">
                            <i class="fas fa-file"></i>
                            <p>Page Titles</p>
                        </a>
                    </li>
                    <li class="nav-section">
                        <span class="sidebar-mini-icon">
                            <i class="fa fa-ellipsis-h"></i>
                        </span>
                        <h4 class="text-section">Approval Pages</h4>
                    </li>

                    <li
                        class="nav-item {{ request()->routeIs('mainmenus.*', 'submenus.*', 'banners.*', 'liveclassPhotos.*', 'events.*', 'procedureContents.*', 'testimonials.*', 'librarytypes.*', 'librarybanners.*', 'bookcategories.*', 'starcontents.*') ? 'active' : '' }}">
                        <a data-bs-toggle="collapse" href="#sitemenu">
                            <i class="fas fa-home"></i>
                            <p>Site Menu</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse {{ request()->routeIs('mainmenus.*', 'submenus.*', 'banners.*', 'liveclassPhotos.*', 'events.*', 'procedureContents.*', 'testimonials.*', 'librarytypes.*', 'librarybanners.*', 'bookcategories.*', 'starcontents.*') ? 'show' : '' }}"
                            id="sitemenu">
                            <ul class="nav nav-collapse">
                                <li>
                                    <a data-bs-toggle="collapse" href="#header">
                                        <span class="sub-item">Header section</span>
                                        <span class="caret"></span>
                                    </a>
                                    <div class="collapse {{ request()->routeIs('mainmenus.*', 'submenus.*') ? 'show' : '' }}"
                                        id="header">
                                        <ul class="nav nav-collapse subnav">
                                            <li
                                                class="sub-nav {{ request()->routeIs('mainmenus.approve') ? 'active' : '' }}">
                                                <a href="{{ route('mainmenus.approve') }}">
                                                    <i class="fas fa-ellipsis-v"></i>
                                                    <span>Main Menu</span>
                                                </a>
                                            </li>
                                            <li
                                                class="sub-nav {{ request()->routeIs('submenus.approve') ? 'active' : '' }}">
                                                <a href="{{ route('submenus.approve') }}">
                                                    <i class="fas fa-ellipsis-v"></i>
                                                    <span>Sub Menu</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                                <li>
                                    <a data-bs-toggle="collapse" href="#main">
                                        <span class="sub-item">Main section</span>
                                        <span class="caret"></span>
                                    </a>
                                    <div class="collapse {{ request()->routeIs('banners.*', 'liveclassPhotos.*', 'events.*', 'procedureContents.*', 'testimonials.*','starcontents.*') ? 'show' : '' }}"
                                        id="main">
                                        <ul class="nav nav-collapse subnav">
                                            <li
                                                class="sub-nav {{ request()->routeIs('banners.approve') ? 'active' : '' }}">
                                                <a href="{{ route('banners.approve') }}">
                                                    <i class="fas fa-image"></i>
                                                    <span>Banners</span>
                                                </a>
                                            </li>
                                            <li
                                                class="sub-nav {{ request()->routeIs('liveclassPhotos.approve') ? 'active' : '' }}">
                                                <a href="{{ route('liveclassPhotos.approve') }}">
                                                    <i class="fas fa-upload"></i>
                                                    <span>Live-Class photos</span>
                                                </a>
                                            </li>
                                            <li
                                                class="sub-nav {{ request()->routeIs('events.approve') ? 'active' : '' }}">
                                                <a href="{{ route('events.approve') }}">
                                                    <i class="fas fa-calendar-alt"></i>
                                                    <span>Events</span>
                                                </a>
                                            </li>
                                            <li
                                                class="sub-nav {{ request()->routeIs('procedureContents.approve') ? 'active' : '' }}">
                                                <a href="{{ route('procedureContents.approve') }}">
                                                    <i class="fas fa-chalkboard-teacher"></i>
                                                    <span>Procedure Content</span>
                                                </a>
                                            </li>
                                            <li
                                                class="sub-nav {{ request()->routeIs('testimonials.approve') ? 'active' : '' }}">
                                                <a href="{{ route('testimonials.approve') }}">
                                                    <i class="fas fa-comment"></i>
                                                    <span>Testimonials</span>
                                                </a>
                                            </li>
                                            <li
                                                class="sub-nav {{ request()->routeIs('starcontents.approve') ? 'active' : '' }}">
                                                <a href="{{ route('starcontents.approve') }}">
                                                    <i class="fas fa-ellipsis-v"></i>
                                                    <span>Star Contents</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                                <li>
                                    <a data-bs-toggle="collapse" href="#library">
                                        <span class="sub-item">Library</span>
                                        <span class="caret"></span>
                                    </a>
                                    <div class="collapse {{ request()->routeIs('librarytypes.*', 'librarybanners.*', 'bookcategories.*') ? 'show' : '' }}"
                                        id="library">
                                        <ul class="nav nav-collapse subnav">
                                            <li
                                                class="sub-nav {{ request()->routeIs('librarytypes.approve') ? 'active' : '' }}">
                                                <a href="{{ route('librarytypes.approve') }}">
                                                    <i class="fas fa-layer-group"></i>
                                                    <span>Type of Library</span>
                                                </a>
                                            </li>
                                            <li
                                                class="sub-nav {{ request()->routeIs('librarybanners.approve') ? 'active' : '' }}">
                                                <a href="{{ route('librarybanners.approve') }}">
                                                    <i class="fas fa-image"></i>
                                                    <span>Library Banners</span>
                                                </a>
                                            </li>
                                            <li
                                                class="sub-nav {{ request()->routeIs('bookcategories.approve') ? 'active' : '' }}">
                                                <a href="{{ route('bookcategories.approve') }}">
                                                    <i class="fas fa-th-list"></i>
                                                    <span>Book Category</span>
                                                </a>
                                            </li>
                                            
                                        </ul>
                                    </div>
                                </li>

                            </ul>
                        </div>
                    </li>
                    <li
                        class="nav-item {{ request()->routeIs('our_syllabuses.*', 'samacheer_classes.*', 'samacheer_subjects.*', 'samacheer_syllabuses.*', 'sobl_stages.*', 'sobl_syllabuses.*') ? 'active' : '' }}">
                        <a data-bs-toggle="collapse" href="#syllabus">
                            <i class="fas fa-book-reader"></i>
                            <p>Learning Category</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse {{ request()->routeIs('our_syllabuses.*', 'samacheer_classes.*', 'samacheer_subjects.*', 'samacheer_syllabuses.*', 'sobl_stages.*', 'sobl_syllabuses.*') ? 'show' : '' }}"
                            id="syllabus">
                            <ul class="nav nav-collapse">
                                <li>
                                    <a data-bs-toggle="collapse" href="#learning_stages">
                                        <span class="sub-item">Our Stages</span>
                                        <span class="caret"></span>
                                    </a>
                                    <div class="collapse {{ request()->routeIs('our_syllabuses.*') ? 'show' : '' }}"
                                        id="learning_stages">
                                        <ul class="nav nav-collapse subnav">
                                            <li
                                                class="sub-nav {{ request()->routeIs('our_syllabuses.approve') ? 'active' : '' }}">
                                                <a href="{{ route('our_syllabuses.approve') }}">
                                                    <i class="fas fa-plus"></i>
                                                    <span>Our Syllabus</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                                <li>
                                    <a data-bs-toggle="collapse" href="#samacheer">
                                        <span class="sub-item">Samacheer</span>
                                        <span class="caret"></span>
                                    </a>
                                    <div class="collapse {{ request()->routeIs('samacheer_classes.*', 'samacheer_subjects.*', 'samacheer_syllabuses.*') ? 'show' : '' }}"
                                        id="samacheer">
                                        <ul class="nav nav-collapse subnav">
                                            <li
                                                class="sub-nav {{ request()->routeIs('samacheer_classes.approve') ? 'active' : '' }}">
                                                <a href="{{ route('samacheer_classes.approve') }}">
                                                    <i class="fas fa-plus"></i>
                                                    <span>Classes</span>
                                                </a>
                                            </li>
                                            <li
                                                class="sub-nav {{ request()->routeIs('samacheer_subjects.approve') ? 'active' : '' }}">
                                                <a href="{{ route('samacheer_subjects.approve') }}">
                                                    <i class="fas fa-plus"></i>
                                                    <span>Subjects</span>
                                                </a>
                                            </li>
                                            <li
                                                class="sub-nav {{ request()->routeIs('samacheer_syllabuses.approve') ? 'active' : '' }}">
                                                <a href="{{ route('samacheer_syllabuses.approve') }}">
                                                    <i class="fas fa-plus"></i>
                                                    <span>Syllabus</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                                <li>
                                    <a data-bs-toggle="collapse" href="#sobl">
                                        <span class="sub-item">Seal Of Biliteracy</span>
                                        <span class="caret"></span>
                                    </a>
                                    <div class="collapse {{ request()->routeIs('sobl_stages.*', 'sobl_syllabuses.*') ? 'show' : '' }}"
                                        id="sobl">
                                        <ul class="nav nav-collapse subnav">
                                            <li
                                                class="sub-nav {{ request()->routeIs('sobl_stages.approve') ? 'active' : '' }}">
                                                <a href="{{ route('sobl_stages.approve') }}">
                                                    <i class="fas fa-plus"></i>
                                                    <span>Stages</span>
                                                </a>
                                            </li>
                                            <li
                                                class="sub-nav {{ request()->routeIs('sobl_syllabuses.approve') ? 'active' : '' }}">
                                                <a href="{{ route('sobl_syllabuses.approve') }}">
                                                    <i class="fas fa-plus"></i>
                                                    <span>Syllabus</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </li>

                </ul>
            </div>
        </div>



    </div>
@elseif(Auth::guard('admin')->user()->role == 'principal')
    <div class="sidebar" data-background-color="dark">
        <div class="sidebar-logo">
            <div class="logo-header" data-background-color="dark">
                <a href="" class="logo">
                    <img src="{{ url('admin/img/scintroadmin/scintro_logo.png') }}" alt="navbar brand"
                        class="navbar-brand" height="20" /> <span class="p-2 text-light">Scintro Systems</span>
                </a>
                <div class="nav-toggle">
                    <button class="btn btn-toggle toggle-sidebar">
                        <i class="gg-menu-right"></i>
                    </button>
                    <button class="btn btn-toggle sidenav-toggler">
                        <i class="gg-menu-left"></i>
                    </button>
                </div>
                <button class="topbar-toggler more">
                    <i class="gg-more-vertical-alt"></i>
                </button>
            </div>
        </div>

        <div class="sidebar-wrapper scrollbar scrollbar-inner">
            <div class="sidebar-content">
                <ul class="nav nav-secondary">
                    <li class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <a href="{{ route('admin.dashboard') }}">
                            <i class="fas fa-home"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('admin.profile') ? 'active' : '' }}">
                        <a href="{{ route('admin.profile') }}">
                            <i class="fas fa-user-circle"></i>
                            <p>My Profile</p>
                        </a>
                    </li>
                    <li class="nav-section">
                        <span class="sidebar-mini-icon">
                            <i class="fa fa-ellipsis-h"></i>
                        </span>
                        <h4 class="text-section">Section</h4>
                    </li>
                    <li class="nav-item {{ request()->routeIs('students.*') ? 'active' : '' }}">
                        <a data-bs-toggle="collapse" href="#students">
                            <i class="fas fa-users"></i>
                            <p>Students</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse {{ request()->routeIs('students.*') ? 'show' : '' }}" id="students">
                            <ul class="nav nav-collapse">
                                <li class="sub-nav {{ request()->routeIs('students.registered') ? 'active' : '' }}">
                                    <a href="{{ route('students.registered') }}">
                                        <i class="fas fa-user-clock"></i>
                                        <span>Registered Students</span>
                                    </a>
                                </li>
                                <li class="sub-nav {{ request()->routeIs('students.activated') ? 'active' : '' }}">
                                    <a href="{{ route('students.activated') }}">
                                        <i class="fas fa-user"></i>
                                        <span>Activated Students</span>
                                    </a>
                                </li>
                                <li
                                    class="sub-nav {{ request()->routeIs('students.longLeaveList') ? 'active' : '' }}">
                                    <a href="{{ route('students.longLeaveList') }}">
                                        <i class="fas fa-user-minus"></i><span>Long Leave Students</span>
                                    </a>
                                </li>
                                <li class="sub-nav {{ request()->routeIs('students.deactivated') ? 'active' : '' }}">
                                    <a href="{{ route('students.deactivated') }}">
                                        <i class="fas fa-user-slash"></i>
                                        <span>Deactivated Students</span>
                                    </a>
                                </li>
                                <li
                                    class="sub-nav {{ request()->routeIs('students.showAssignTeacher') ? 'active' : '' }}">
                                    <a href="{{ route('students.showAssignTeacher') }}">
                                        <i class="fas fa-address-card"></i>
                                        <span>Assign Teacher</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    <li
                        class="nav-item {{ request()->routeIs('fees-structure.*', 'fees-entry.*', 'fees-mail.*') ? 'active' : '' }}">
                        <a data-bs-toggle="collapse" href="#fees">
                            <i class="fas fa-rupee-sign"></i>
                            <p>Fees</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse {{ request()->routeIs('fees-structure.*', 'fees-entry.*', 'fees-mail.*') ? 'show' : '' }}"
                            id="fees">
                            <ul class="nav nav-collapse">
                                <li class="sub-nav {{ request()->routeIs('fees-structure.index') ? 'active' : '' }}">
                                    <a href="{{ route('fees-structure.index') }}">
                                        <i class="fas fa-dot-circle"></i>
                                        <span>Fees Structure</span>
                                    </a>
                                </li>
                                <li class="sub-nav {{ request()->routeIs('fees-entry.index') ? 'active' : '' }}">
                                    <a href="{{ route('fees-entry.index') }}">
                                        <i class="fas fa-dot-circle"></i>
                                        <span>Fees Entry</span>
                                    </a>
                                </li>
                                <li class="sub-nav {{ request()->routeIs('fees-mail.options') ? 'active' : '' }}">
                                    <a href="{{ route('fees-mail.options') }}">
                                        <i class="fas fa-dot-circle"></i>
                                        <span>Send Fee Mail</span>
                                    </a>
                                </li>

                            </ul>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
@elseif(Auth::guard('admin')->user()->role == 'teacher')
    <div class="sidebar" data-background-color="dark">
        <div class="sidebar-logo">
            <div class="logo-header" data-background-color="dark">
                <a href="" class="logo">
                    <img src="{{ url('admin/img/scintroadmin/scintro_logo.png') }}" alt="navbar brand"
                        class="navbar-brand" height="20" /> <span class="p-2 text-light">Scintro Systems</span>
                </a>
                <div class="nav-toggle">
                    <button class="btn btn-toggle toggle-sidebar">
                        <i class="gg-menu-right"></i>
                    </button>
                    <button class="btn btn-toggle sidenav-toggler">
                        <i class="gg-menu-left"></i>
                    </button>
                </div>
                <button class="topbar-toggler more">
                    <i class="gg-more-vertical-alt"></i>
                </button>
            </div>
        </div>

        <div class="sidebar-wrapper scrollbar scrollbar-inner">
            <div class="sidebar-content">
                <ul class="nav nav-secondary">
                    <li class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <a href="{{ route('admin.dashboard') }}">
                            <i class="fas fa-home"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('admin.profile') ? 'active' : '' }}">
                        <a href="{{ route('admin.profile') }}">
                            <i class="fas fa-user-circle"></i>
                            <p>My Profile</p>
                        </a>
                    </li>
                    <li class="nav-section">
                        <span class="sidebar-mini-icon">
                            <i class="fa fa-ellipsis-h"></i>
                        </span>
                        <h4 class="text-section">Section</h4>
                    </li>

                    <li
                        class="nav-item {{ request()->routeIs('upcomingClasses.*', 'timetable.view', 'homeworks.*', 'quiz-assignments.*') ? 'active' : '' }}">
                        <a data-bs-toggle="collapse" href="#class_logs">
                            <i class="fas fa-chalkboard-teacher"></i>
                            <p>Daily Class Logs</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse {{ request()->routeIs('upcomingClasses.*', 'timetable.view', 'homeworks.*', 'quiz-assignments.*') ? 'show' : '' }}"
                            id="class_logs">
                            <ul class="nav nav-collapse">
                                <li class="sub-nav {{ request()->routeIs('upcomingClasses.view') ? 'active' : '' }}">
                                    <a href="{{ route('upcomingClasses.view') }}">
                                        <i class="fas fa-calendar-minus"></i>
                                        <span>Upcoming Classes</span>
                                    </a>
                                </li>
                                <li class="sub-nav {{ request()->routeIs('timetable.view') ? 'active' : '' }}">
                                    <a href="{{ route('timetable.view') }}">
                                        <i class="fas fa-calendar"></i>
                                        <span>Class Management</span>
                                    </a>
                                </li>

                                <li class="sub-nav {{ request()->routeIs('homeworks.index') ? 'active' : '' }}">
                                    <a href="{{ route('homeworks.index') }}">
                                        <i class="fas fa-book-open"></i>
                                        <span>Homework</span>
                                    </a>
                                </li>
                                <li
                                    class="sub-nav {{ request()->routeIs('quiz-assignments.index') ? 'active' : '' }}">
                                    <a href="{{ route('quiz-assignments.index') }}">
                                        <i class="fas fa-question"></i>
                                        <span>Quiz</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <li class="nav-item {{ request()->routeIs('timetable.exam_logs') ? 'active' : '' }}">
                        <a href="{{ route('timetable.exam_logs') }}">
                            <i class="fas fa-paste"></i>
                            <p>Exam Logs</p>
                        </a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('timetable.reschedule.create') ? 'active' : '' }}">
                        <a href="{{ route('timetable.reschedule.create') }}">
                            <i class="fas fa-sync-alt"></i>
                            <p>Reschedule Classes</p>
                        </a>
                    </li>
                    <li
                        class="nav-item {{ request()->routeIs('books.*', 'stage-contents.*', 'samacheer-materials.*', 'sobl-materials.*') ? 'active' : '' }}">
                        <a data-bs-toggle="collapse" href="#materials">
                            <i class="fas fa-upload"></i>
                            <p>Upload Materials</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse {{ request()->routeIs('books.*', 'stage-contents.*', 'samacheer-materials.*', 'sobl-materials.*') ? 'show' : '' }}"
                            id="materials">
                            <ul class="nav nav-collapse">
                                <li class="sub-nav {{ request()->routeIs('books.index') ? 'active' : '' }}">
                                    <a href="{{ route('books.index') }}">
                                        <i class="fas fa-file-upload"></i>
                                        <span>Books</span>
                                    </a>
                                </li>
                                <li class="sub-nav {{ request()->routeIs('stage-contents.index') ? 'active' : '' }}">
                                    <a href="{{ route('stage-contents.index') }}">
                                        <i class="fas fa-file-upload"></i>
                                        <span>Our Stages</span>
                                    </a>
                                </li>
                                <li
                                    class="sub-nav {{ request()->routeIs('samacheer-materials.index') ? 'active' : '' }}">
                                    <a href="{{ route('samacheer-materials.index') }}">
                                        <i class="fas fa-file-upload"></i>
                                        <span>Samacheer</span>
                                    </a>
                                </li>
                                <li class="sub-nav {{ request()->routeIs('sobl-materials.index') ? 'active' : '' }}">
                                    <a href="{{ route('sobl-materials.index') }}">
                                        <i class="fas fa-file-upload"></i>
                                        <span>Seal of Biliteracy</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <li class="nav-item {{ request()->routeIs('quizzes.index') ? 'active' : '' }}">
                        <a href="{{ route('quizzes.index') }}">
                            <i class="fas fa-question"></i>
                            <p>Upload Quiz</p>
                        </a>
                    </li>

                </ul>
            </div>
        </div>



    </div>
@elseif(Auth::guard('admin')->user()->role == 'hod')
    <div class="sidebar" data-background-color="dark">
        <div class="sidebar-logo">
            <div class="logo-header" data-background-color="dark">
                <a href="" class="logo">
                    <img src="{{ url('admin/img/scintroadmin/scintro_logo.png') }}" alt="navbar brand"
                        class="navbar-brand" height="20" /> <span class="p-2 text-light">Scintro Systems</span>
                </a>
                <div class="nav-toggle">
                    <button class="btn btn-toggle toggle-sidebar">
                        <i class="gg-menu-right"></i>
                    </button>
                    <button class="btn btn-toggle sidenav-toggler">
                        <i class="gg-menu-left"></i>
                    </button>
                </div>
                <button class="topbar-toggler more">
                    <i class="gg-more-vertical-alt"></i>
                </button>
            </div>
        </div>

        <div class="sidebar-wrapper scrollbar scrollbar-inner">
            <div class="sidebar-content">
                <ul class="nav nav-secondary">
                    <li class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <a href="{{ route('admin.dashboard') }}">
                            <i class="fas fa-home"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('admin.profile') ? 'active' : '' }}">
                        <a href="{{ route('admin.profile') }}">
                            <i class="fas fa-user-circle"></i>
                            <p>My Profile</p>
                        </a>
                    </li>
                    <li class="nav-section">
                        <span class="sidebar-mini-icon">
                            <i class="fa fa-ellipsis-h"></i>
                        </span>
                        <h4 class="text-section">Section</h4>
                    </li>

                    <li
                        class="nav-item {{ request()->routeIs('uploadBooks.approve', 'uploadStageContents.approve', 'uploadSamacheer.approve', 'uploadSobl.approve', 'uploadQuiz.approve') ? 'active' : '' }}">
                        <a data-bs-toggle="collapse" href="#approve">
                            <i class="fas fa-home"></i>
                            <p>Approve Section</p>
                            <span class="caret"></span>
                        </a>
                        <div class="collapse {{ request()->routeIs('uploadBooks.approve', 'uploadStageContents.approve', 'uploadSamacheer.approve', 'uploadSobl.approve', 'uploadQuiz.approve') ? 'show' : '' }}"
                            id="approve">
                            <ul class="nav nav-collapse">
                                <li>
                                <li class="sub-nav {{ request()->routeIs('uploadBooks.approve') ? 'active' : '' }}">
                                    <a href="{{ route('uploadBooks.approve') }}">
                                        <i class="fas fa-image"></i>
                                        <span>Books</span>
                                    </a>
                                </li>
                                <li
                                    class="sub-nav {{ request()->routeIs('uploadStageContents.approve') ? 'active' : '' }}">
                                    <a href="{{ route('uploadStageContents.approve') }}">
                                        <i class="fas fa-image"></i>
                                        <span>Our Stages</span>
                                    </a>
                                </li>
                                <li
                                    class="sub-nav {{ request()->routeIs('uploadSamacheer.approve') ? 'active' : '' }}">
                                    <a href="{{ route('uploadSamacheer.approve') }}">
                                        <i class="fas fa-image"></i>
                                        <span>Samacheer</span>
                                    </a>
                                </li>
                                <li class="sub-nav {{ request()->routeIs('uploadSobl.approve') ? 'active' : '' }}">
                                    <a href="{{ route('uploadSobl.approve') }}">
                                        <i class="fas fa-image"></i>
                                        <span>Seal of Biliteracy</span>
                                    </a>
                                </li>
                                <li class="sub-nav {{ request()->routeIs('uploadQuiz.approve') ? 'active' : '' }}">
                                    <a href="{{ route('uploadQuiz.approve') }}">
                                        <i class="fas fa-image"></i>
                                        <span>Quizzes</span>
                                    </a>
                                </li>
                    </li>
                </ul>
            </div>
            </li>
            </ul>
        </div>
    </div>
    </div>
@endif
