@extends('layouts.app')

@section('content')
    <style>
        :root {
            --light-bg: #FFF9F4;
            --wood-light: #e6cca9;
            --wood-dark: #cdaa7d;
            --wood-border: #8B5A2B;
        }

        /* Background Pattern */
        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url("{{ asset('frontend/cubes.png') }}");
            opacity: 0.08;
            z-index: -1;
            pointer-events: none;
        }

        /* --- 2. LAYOUT & SIDEBAR --- */
        .main-container {
            max-width: 1400px;
            margin: 8rem auto 50px auto;
            padding: 0 20px;
            display: flex;
            gap: 30px;
        }

        .sidebar-wrapper {
            width: 320px;
            flex-shrink: 0;
        }

        .sidebar-sticky {
            position: sticky;
            top: 110px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(44, 62, 80, 0.08);
            overflow: hidden;
            border: 2px solid rgba(46, 208, 212, 0.2);
        }

        .sidebar-header {
            background: var(--dark-blue);
            padding: 20px;
            color: white;
            border-bottom: 5px solid var(--secondary-color);
        }

        .sidebar-title {
            font-size: 1.4rem;
            font-weight: 700;
            font-family: 'Baloo Thambi 2', cursive;
        }

        .sidebar-list {
            height: calc(100vh - 300px);
            min-height: 300px;
            overflow-y: auto;
            padding: 10px 0;
        }

        .sidebar-list::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar-list::-webkit-scrollbar-thumb {
            background: var(--primary-color);
            border-radius: 10px;
        }

        .nav-item-custom {
            display: flex;
            align-items: center;
            padding: 14px 20px;
            color: var(--dark-blue);
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.2s ease;
            border-left: 5px solid transparent;
            font-family: 'Baloo Thambi 2', cursive;
        }

        .nav-item-custom:hover {
            background-color: #f0fbfc;
            color: var(--primary-dark);
            padding-left: 25px;
        }

        .nav-item-custom.active {
            background-color: #eafcfc;
            color: var(--primary-dark);
            border-left-color: var(--secondary-color);
            font-weight: 800;
        }

        .sidebar-footer {
            padding: 15px;
            background: #fff;
            border-top: 1px solid #eee;
            text-align: center;
        }

        .btn-back {
            color: var(--secondary-color);
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: 0.3s;
        }

        .btn-back:hover {
            transform: translateX(-5px);
        }

        /* --- 3. CONTENT AREA --- */
        .content-wrapper {
            flex-grow: 1;
            min-width: 0;
        }

        .page-header-title {
            color: var(--dark-blue);
            font-weight: 800;
            font-size: 2rem;
            margin-bottom: 25px;
            text-shadow: 2px 2px 0px rgba(46, 208, 212, 0.2);
            font-family: 'Baloo Thambi 2', cursive;
        }

        /* --- TABS --- */
        .tabs-wrapper {
            position: relative;
            background: white;
            padding: 15px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            border: 2px solid #eee;
        }

        .tabs-container {
            display: flex;
            gap: 12px;
            overflow-x: auto;
            padding-bottom: 5px;
            scrollbar-width: none;
            width: 100%;
        }

        .tabs-container::-webkit-scrollbar {
            display: none;
        }

        .tab-item {
            flex: 0 0 auto;
            padding: 10px 24px;
            border-radius: 50px;
            font-size: 0.75rem;
            /* Slightly larger for readability */
            font-weight: 700;
            color: #777;
            background: #f8f9fa;
            border: 2px solid #eee;
            cursor: pointer;
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .tab-item:hover,
        .tab-item.active {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
            box-shadow: 0 4px 10px rgba(46, 208, 212, 0.4);
            transform: translateY(-2px);
        }

        .scroll-btn {
            background: white;
            border: 2px solid #eee;
            min-width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: var(--dark-blue);
            transition: 0.2s;
        }

        .scroll-btn:hover {
            background: #eee;
        }

        /* --- 4. NEW BOOKSHELF DESIGN (Fixed Alignment) --- */
        .bookshelf-container {
            background-color: #6d4c41;
            background-image: url("{{ asset('frontend/wood-pattern.png') }}");
            border-radius: 15px;
            box-shadow: inset 0 0 50px rgba(0, 0, 0, 0.5), 0 20px 40px rgba(0, 0, 0, 0.2);
            padding: 40px 30px;
            min-height: 500px;
            position: relative;
            z-index: 1;
        }

        /* The inner light wood wall */
        .bookshelf-container::before {
            content: '';
            position: absolute;
            top: 15px;
            left: 15px;
            right: 15px;
            bottom: 15px;
            background-color: #f3e5d0;
            background-image: url("{{ asset('frontend/purty-wood.png') }}");
            border-radius: 10px;
            z-index: -1;
            box-shadow: inset 0 0 20px rgba(0, 0, 0, 0.2);
        }

        /* --- SUB CATEGORY DROPDOWN (Wood Style) --- */
        .shelf-filter-area {
            position: absolute;
            top: 25px;
            right: 30px;
            z-index: 50;
        }

        .wood-dropdown {
            background-color: #5D4037;
            color: #fff;
            font-family: 'Baloo Thambi 2', cursive;
            font-size: 0.9rem;
            font-weight: 600;
            border: 2px solid #8D6E63;
            border-radius: 8px;
            padding: 8px 30px 8px 15px;
            cursor: pointer;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
            appearance: none;
            -webkit-appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='white'%3e%3cpath d='M7 10l5 5 5-5z'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 10px center;
            background-size: 20px;
            min-width: 200px;
        }

        .wood-dropdown:focus {
            outline: none;
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 3px rgba(255, 133, 82, 0.3);
        }

        .wood-dropdown option {
            background-color: #fff;
            color: #333;
            padding: 10px;
        }

        .bookshelf-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            margin-top: 60px;
        }

        /* --- BOOK STAND (The Shelf Unit) --- */
        .book-wrapper {
            position: relative;
            width: 180px;
            margin-bottom: 50px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
            z-index: 10;
        }

        /* The Wood Plank Line */
        .shelf-plank {
            position: absolute;
            bottom: 0;
            width: 110%;
            height: 14px;
            background: #dbb284;
            border-top: 4px solid #a67c52;
            border-bottom: 4px solid #8e653d;
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.2);
            border-radius: 2px;
            z-index: 1;
        }

        /* The Label on the Shelf */
        .shelf-label {
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: max-content;
            max-width: 160px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            background: #fff;
            border: 2px solid var(--wood-border);
            padding: 3px 10px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--wood-border);
            text-transform: uppercase;
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.15);
            z-index: 20;
            text-align: center;
        }

        /* The Book Item */
        .book-card-container {
            position: relative;
            z-index: 5;
            margin-bottom: 12px;
            perspective: 1000px;
            transition: transform 0.3s;
        }

        .book-wrapper:hover .book-card-container {
            transform: translateY(-10px);
            z-index: 20;
        }

        .book-wrapper:hover .shelf-label {
            max-width: 250px;
            z-index: 105;
            transition: max-width 0.3s ease;
        }

        .book-card {
            width: 100%;
            height: 100%;
            background: #fff;
            border-radius: 4px 8px 8px 4px;
            box-shadow: -2px 0 0 rgba(0, 0, 0, 0.1) inset, 5px 5px 15px rgba(0, 0, 0, 0.3);
            transform-style: preserve-3d;
            transition: all 0.3s ease;
        }

        .book-cover {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 4px 8px 8px 4px;
        }

        .book-card::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 6px;
            background: linear-gradient(to right, rgba(255, 255, 255, 0.4), rgba(0, 0, 0, 0.1));
            z-index: 2;
            border-radius: 4px 0 0 4px;
        }

        /* --- BADGE --- */
        .badge-new {
            position: absolute;
            top: -10px;
            right: -10px;
            background: #ff4757;
            color: white;
            font-size: 0.7rem;
            font-weight: 800;
            padding: 5px 10px;
            border-radius: 50px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            z-index: 5;
            transform: rotate(10deg);
            animation: wobble 2s infinite;
        }

        @keyframes wobble {

            0%,
            100% {
                transform: rotate(10deg);
            }

            50% {
                transform: rotate(20deg) scale(1.1);
            }
        }

        /* --- TOOLTIP --- */
        .book-tooltip {
            position: absolute;
            bottom: 85%;
            left: 50%;
            transform: translateX(-50%) scale(0.8);
            width: 200px;
            background: white;
            border-radius: 12px;
            padding: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            opacity: 0;
            visibility: hidden;
            transition: 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            pointer-events: none;
            z-index: 100;
            border: 2px solid var(--primary-color);
            text-align: center;
        }

        .book-wrapper:hover .book-tooltip {
            opacity: 1;
            visibility: visible;
            transform: translateX(-50%) scale(1);
            pointer-events: auto;
            bottom: 105%;
        }

        .book-tooltip::after {
            content: '';
            position: absolute;
            top: 100%;
            left: 50%;
            margin-left: -8px;
            border-width: 8px;
            border-style: solid;
            border-color: var(--primary-color) transparent transparent transparent;
        }

        .tooltip-title {
            font-family: 'Baloo Thambi 2', cursive;
            font-size: 1rem;
            line-height: 1.2;
            color: var(--dark-blue);
            margin-bottom: 10px;
            font-weight: 700;
        }

        .tooltip-actions {
            display: flex;
            gap: 5px;
            justify-content: center;
        }

        .btn-tool {
            flex: 1;
            padding: 6px;
            font-size: 0.8rem;
            border-radius: 6px;
            border: none;
            background: #f0f2f5;
            color: #555;
            cursor: pointer;
            transition: 0.2s;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 3px;
            text-decoration: none;
            /* Added for <a> tags */
        }

        .btn-tool i {
            font-size: 1rem;
        }

        .btn-tool:hover {
            background: var(--primary-color);
            color: white;
            transform: translateY(-2px);
        }

        /* Quiz Button Style */
        .btn-tool.quiz-btn {
            background: #FFF0F0;
            color: #ff4757;
            border: 1px solid #ff4757;
        }

        .btn-tool.quiz-btn:hover {
            background: #ff4757;
            color: white;
            box-shadow: 0 5px 15px rgba(255, 71, 87, 0.3);
        }

        .btn-tool.ans:hover {
            background: #20c997;
            color: white;
        }

        /* --- RESPONSIVE --- */
        @media (max-width: 991px) {
            .main-container {
                flex-direction: column;
            }

            .sidebar-wrapper {
                width: 100%;
            }

            .sidebar-sticky {
                position: relative;
                top: 0;
                z-index: 5;
            }

            .sidebar-list {
                max-height: 200px;
            }

            .scroll-btn {
                display: none;
            }

            .shelf-filter-area {
                position: relative;
                top: 0;
                right: 0;
                text-align: center;
                margin-bottom: 20px;
            }

            .wood-dropdown {
                width: 100%;
            }
        }

        .modal-content-custom {
            border-radius: 15px;
            overflow: hidden;
            border: none;
        }

        .viewer-header {
            background: var(--dark-blue);
            color: white;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .page-item .page-link {
            border-radius: 50% !important;
            margin: 0 3px;
            color: var(--dark-blue);
            border: 1px solid #ddd;
            width: 40px;
            height: 40px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: bold;
        }

        .page-item.active .page-link {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: white;
        }
    </style>

    <div class="main-container">

        <!-- 1. SIDEBAR -->
        <aside class="sidebar-wrapper">
            <div class="sidebar-sticky">
                <div class="sidebar-header">
                    <div style="font-size: 0.75rem; opacity: 0.8; letter-spacing: 1px;">CURRENT STAGE</div>
                    <div class="sidebar-title">{{ $syllabus->stage_name }}</div>
                </div>

                <form id="syllabus-form" action="{{ route('materials.show') }}" method="POST">
                    @csrf
                    <input type="hidden" name="stage_name" value="{{ $syllabus->stage_name }}">
                    <input type="hidden" name="syllabus_name" id="input_syllabus">
                    <input type="hidden" name="category" value="{{ $selected_category }}">
                </form>

                <div class="sidebar-list">
                    @foreach ($relatedSyllabus as $relSyllabus)
                        @php $isActive = $syllabus->syllabus_name == $relSyllabus; @endphp
                        <div class="nav-item-custom {{ $isActive ? 'active' : '' }}"
                            onclick="switchSyllabus('{{ $relSyllabus }}')">
                            <i class="{{ $isActive ? 'fas fa-book-open' : 'fas fa-book' }} me-3" style="width:20px;"></i>
                            {{ $relSyllabus }}
                        </div>
                    @endforeach
                </div>

                <div class="sidebar-footer">
                    <a href="{{ route('stages') }}" class="btn-back">
                        <i class="fas fa-arrow-left"></i> Back to Stages
                    </a>
                </div>
            </div>
        </aside>

        <!-- 2. CONTENT AREA -->
        <main class="content-wrapper">

            <h2 class="page-header-title">
                <i class="fas fa-graduation-cap me-2" style="color:var(--secondary-color);"></i>
                {{ $syllabus->syllabus_name }}
            </h2>

            <!-- Filter Form -->
            <form id="category-form" action="{{ route('materials.show') }}" method="POST">
                @csrf
                <input type="hidden" name="stage_name" value="{{ $syllabus->stage_name }}">
                <input type="hidden" name="syllabus_name" value="{{ $syllabus->syllabus_name }}">
                <input type="hidden" name="category" id="input_category" value="{{ $selected_category }}">
                <input type="hidden" name="sub_category" id="input_sub_category"
                    value="{{ $selected_sub_category ?? '' }}">
            </form>

            <!-- TABS AREA -->
            <div class="tabs-wrapper">
                <div class="scroll-btn me-2" onclick="scrollTabs('left')"><i class="fas fa-chevron-left"></i></div>
                <div class="tabs-container" id="tabsBox">

                    <!-- Dynamic Categories (Videos, PDFs, etc.) -->
                    @foreach ($allCategories as $cat)
                        <div class="tab-item {{ $selected_category == $cat ? 'active' : '' }}"
                            onclick="switchCategory('{{ $cat }}')">
                            @if (str_contains(strtolower($cat), 'அச்சிட'))
                                <i class="fas fa-print"></i>
                            @elseif(str_contains(strtolower($cat), 'பாடங்கள்'))
                                <i class="fas fa-book-open"></i>
                            @elseif(str_contains(strtolower($cat), 'பணித்தாள்கள்'))
                                <i class="fas fa-file-alt"></i>
                            @elseif(str_contains(strtolower($cat), 'கற்பித்தல் தளவாடங்கள்'))
                                <i class="fas fa-chalkboard-teacher"></i>
                            @elseif(str_contains(strtolower($cat), 'திறன் அறியும் தளவாடங்கள்'))
                                <i class="fas fa-play-circle"></i>
                            @else
                                <i class="fas fa-star"></i>
                            @endif
                            {{ $cat }}
                        </div>
                    @endforeach

                    <!-- STATIC VINAAKKAL (QUIZ) TAB -->
                    <div class="tab-item {{ $selected_category == 'வினாக்கள்' ? 'active' : '' }}"
                        onclick="switchCategory('வினாக்கள்')">
                        <i class="fas fa-question-circle"></i> வினாக்கள்
                    </div>

                </div>
                <div class="scroll-btn ms-2" onclick="scrollTabs('right')"><i class="fas fa-chevron-right"></i></div>
            </div>

            <!-- 3. BOOKSHELF -->
            <div class="bookshelf-container">

                <!-- Sub Category Dropdown -->
                <div class="shelf-filter-area">
                    <select class="wood-dropdown" onchange="filterSubCategory(this.value)">
                        <option value="">All Sub Categories</option>
                        @foreach ($subCategories as $sc)
                            <option value="{{ $sc }}"
                                {{ isset($selected_sub_category) && $selected_sub_category == $sc ? 'selected' : '' }}>
                                {{ $sc }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="bookshelf-grid">

                    @forelse($materials as $material)
                        <div class="book-wrapper">

                            <!-- The Book -->
                            <div class="book-card-container">
                                <!-- Badge -->
                                @if ($material->created_at >= \Carbon\Carbon::now()->subMonths(3))
                                    <span class="badge-new">NEW</span>
                                @endif

                                <div class="book-card">
                                    @php
                                        $finalImage = asset('frontend/img/default-book.png');

                                        if (!empty($material->thumb_image)) {
                                            if (file_exists(public_path($material->thumb_image))) {
                                                $finalImage = asset($material->thumb_image);
                                            } elseif (file_exists(public_path('storage/' . $material->thumb_image))) {
                                                $finalImage = asset('storage/' . $material->thumb_image);
                                            } else {
                                                $finalImage = asset('storage/' . $material->thumb_image);
                                            }
                                        }
                                    @endphp
                                    <img src="{{ $finalImage }}" class="book-cover" alt="Cover"
                                        onerror="this.onerror=null;this.src='{{ asset('frontend/img/default-book.png') }}';">
                                </div>
                            </div>

                            <!-- The Shelf Plank -->
                            <div class="shelf-plank"></div>

                            <!-- Label -->
                            <div class="shelf-label">
                                {{ $material->quiz_title ?? ($material->heading_ta ?? $material->heading_en) }}
                            </div>

                            <!-- Tooltip (Pop-up with Actions) -->
                            <div class="book-tooltip">
                                <!-- Sub Category Display on Hover -->
                                <div class="tooltip-title">
                                    {{ $material->sub_category ?? 'General' }}
                                </div>

                                <div class="tooltip-actions">

                                    @if (isset($selected_category) && $selected_category == 'வினாக்கள்')
                                        <a href="{{ route('quiz.check', $material->id) }}" class="btn-tool quiz-btn">
                                            <i class="fas fa-clipboard-check mb-1"></i> Quiz Test
                                        </a>
                                    @else
                                        {{-- STANDARD MATERIAL BUTTONS (PDF, VIDEO) --}}
                                        @if (!empty($material->pdf))
                                            <button class="btn-tool"
                                                onclick="openViewer('{{ $material->heading_ta }}', '{{ $syllabus->syllabus_name }}', 'pdf', '{{ asset($material->pdf) }}')">
                                                <i class="fas fa-book-open"></i> Read
                                            </button>
                                        @endif

                                        @if ($material->audio_ppt_option == 'yes' && !empty($material->audio_ppt))
                                            @php
                                                $ext = pathinfo($material->audio_ppt, PATHINFO_EXTENSION);
                                                $isVideo = in_array(strtolower($ext), ['mp4', 'mov', 'avi']);
                                            @endphp
                                            <button class="btn-tool"
                                                onclick="openViewer('{{ $material->heading_ta }}', '{{ $syllabus->syllabus_name }}', '{{ $isVideo ? 'video' : 'ppt' }}', '{{ asset($material->audio_ppt) }}')">
                                                <i class="fas {{ $isVideo ? 'fa-play' : 'fa-desktop' }}"></i>
                                                {{ $isVideo ? 'Watch' : 'PPT' }}
                                            </button>
                                        @endif

                                        @if (!empty($material->answersheet_pdf))
                                            <button class="btn-tool ans"
                                                onclick="openViewer('{{ $material->heading_ta }}', 'Answers', 'pdf', '{{ asset($material->answersheet_pdf) }}')">
                                                <i class="fas fa-check-circle"></i> Ans
                                            </button>
                                        @endif
                                    @endif

                                </div>
                            </div>

                        </div>
                    @empty
                        <div class="text-center py-5 w-100">
                            <i class="fas fa-box-open fa-3x mb-3" style="color: #a67c52; opacity:0.5;"></i>
                            <h4 style="color: #8B5A2B; opacity: 0.8; font-family:'Baloo Thambi 2';">Shelf is empty...</h4>
                        </div>
                    @endforelse

                </div>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-5">
                {{ $materials->links('pagination::bootstrap-5') }}
            </div>

        </main>
    </div>

    <!-- Modal Logic -->
    <div class="modal fade" id="viewModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content modal-content-custom">
                <div class="viewer-header">
                    <h5 class="viewer-title mb-0" id="mTitle" style="color: white !important"></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-0 bg-dark d-flex align-items-center justify-content-center"
                    style="height: 85vh;">
                    <div id="mBody" class="w-100 h-100"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Form Submission Logic
        function switchSyllabus(name) {
            document.getElementById('input_syllabus').value = name;
            document.getElementById('syllabus-form').submit();
        }

        function switchCategory(catName) {
            document.getElementById('input_category').value = catName;
            // Reset sub category when changing main category
            document.getElementById('input_sub_category').value = '';
            document.getElementById('category-form').submit();
        }

        function filterSubCategory(subCatName) {
            document.getElementById('input_sub_category').value = subCatName;
            document.getElementById('category-form').submit();
        }

        // Horizontal Tabs Scrolling
        const tabsBox = document.getElementById('tabsBox');
        if (tabsBox) {
            function scrollTabs(direction) {
                const amount = 200;
                tabsBox.scrollBy({
                    left: direction === 'left' ? -amount : amount,
                    behavior: 'smooth'
                });
            }
        }

        // Viewer Modal Logic
        var viewerModalInstance = null;

        function openViewer(title, context, type, url) {
            document.getElementById('mTitle').innerText = title;
            var bodyEl = document.getElementById('mBody');
            let html = '';

            if (type === 'video') {
                html =
                    `<video controls autoplay class="w-100 h-100" style="object-fit: contain;"><source src="${url}" type="video/mp4"></video>`;
            } else if (type === 'pdf') {
                html = `<iframe src="${url}" class="w-100 h-100" style="border:none; background:white;"></iframe>`;
            } else if (type === 'ppt') {
                html =
                    `<iframe src="https://view.officeapps.live.com/op/embed.aspx?src=${encodeURIComponent(url)}" class="w-100 h-100" style="border:none; background:white;"></iframe>`;
            }

            bodyEl.innerHTML = html;
            var modalEl = document.getElementById('viewModal');
            if (!viewerModalInstance) viewerModalInstance = new bootstrap.Modal(modalEl, {
                backdrop: 'static',
                keyboard: false
            });
            viewerModalInstance.show();
        }
        document.getElementById('viewModal').addEventListener('hidden.bs.modal', function() {
            document.getElementById('mBody').innerHTML = '';
        });
    </script>
@endsection
