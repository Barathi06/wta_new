@extends('layouts.app')

@section('title', 'My Learning Adventure')

@section('content')

    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, var(--icon-bg-orange) 0%, #e39b4f 100%);
              --header-main-title: #3E2723; /* Dark Chocolate Brown */
              --header-sub-title:  #FFFFFF; /* Pure White */
        }

        .assignment-main-icon {
            color: var(--icon-bg-orange);
        }

        @keyframes bounce {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-12px);
            }
        }

        @keyframes pulse-glow {
            0% {
                box-shadow: 0 0 0 0 rgba(46, 208, 212, 0.4);
            }

            70% {
                box-shadow: 0 0 0 15px rgba(46, 208, 212, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(46, 208, 212, 0);
            }
        }

        .zigzag-container {
            position: relative;
            max-width: 1100px;
            margin: 40px auto;
            padding: 20px;
            overflow: hidden;
        }

        .zigzag-item {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            margin-bottom: 150px;
            position: relative;
        }

        .zigzag-node-box {
            position: relative;
            z-index: 10;
            width: 140px;
            height: 140px;
        }

        .zigzag-node {
            width: 100%;
            height: 100%;
            background: white;
            border: 6px solid #333;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            animation: bounce 4s infinite ease-in-out;
            cursor: pointer;
            transition: 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            z-index: 2;
        }

        .zigzag-node:hover {
            transform: scale(1.1) translateY(-10px);
        }

        .zigzag-node img {
            width: 70%;
            height: 70%;
            object-fit: contain;
        }

        .zigzag-connector {
            position: absolute;
            top: 50%;
            width: 150%;
            height: 2px;
            border-top: 4px dashed #333;
            z-index: 1;
            pointer-events: none;
        }

        .zigzag-item:nth-child(odd) .zigzag-node-box {
            margin-right: 30%;
        }

        .zigzag-item:nth-child(even) .zigzag-node-box {
            margin-left: 30%;
        }

        .zigzag-item:nth-child(odd) .zigzag-connector {
            left: 60%;
            transform: rotate(45deg);
            transform-origin: left top;
            width: 270%;
        }

        .zigzag-item:nth-child(even) .zigzag-connector {
            right: 60%;
            transform: rotate(-45deg);
            transform-origin: right top;
            width: 270%;
        }

        .zigzag-item:last-child .zigzag-connector {
            display: none;
        }

        .zigzag-content {
            position: absolute;
            width: 320px;
            z-index: 5;
        }

        .zigzag-item:nth-child(odd) .zigzag-content {
            left: 55%;
            text-align: left;
        }

        .zigzag-item:nth-child(even) .zigzag-content {
            right: 55%;
            text-align: right;
        }

        .level-label {
            font-size: 1.3rem;
            font-weight: 800;
            color: var(--color-teal);
            display: block;
            margin-bottom: 5px;
        }

        .level-sub {
            font-size: 1rem;
            color: #777;
            font-weight: 600;
            text-transform: uppercase;
        }

        .level-desc {
            font-size: 0.95rem;
            color: #888;
            line-height: 1.4;
        }

        .taken-count-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--color-dark-blue);
            color: white;
            font-size: 14px;
            font-weight: 800;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 3px solid white;
            z-index: 15;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .badge-count {
            background: #eef2f7;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 700;
            margin-top: 15px;
            display: inline-block;
            box-shadow: 0 3px 0 #cbd5e0;
        }

        .border-completed {
            border-color: var(--color-teal) !important;
            animation: bounce 4s infinite ease-in-out, pulse-glow 2s infinite !important;
        }

        .border-in_progress {
            border-color: var(--color-orange) !important;
        }

        .game-nav-container {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 50px;
            padding: 8px;
            box-shadow: 0 10px 0 #ddd, 0 15px 30px rgba(0, 0, 0, 0.1);
            display: inline-block;
            backdrop-filter: blur(10px);
            margin-bottom: 80px;
        }

        .nav-pills .nav-link {
            font-size: 0.9rem;
            font-weight: 700;
            border-radius: 40px;
            padding: 12px 25px;
            color: #555;
            transition: 0.3s;
            border: none;
        }

        .nav-pills .nav-link.active {
            background: linear-gradient(135deg, var(--color-teal), var(--color-blue)) !important;
            color: white !important;
            box-shadow: 0 5px 0 #1a8a8d, 0 8px 15px rgba(46, 208, 212, 0.4);
            transform: translateY(-4px);
        }

        .fun-modal {
            border-radius: 35px;
            border: 10px solid rgba(255, 255, 255, 0.15);
            overflow: hidden;
        }

        .fun-modal-header {
            background: linear-gradient(135deg, var(--color-teal), var(--color-blue));
            color: white;
            border: none;
            padding: 25px;
        }

        .syll-item {
            background: white;
            border-radius: 25px;
            padding: 20px;
            margin-bottom: 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 2px solid #f0f4f8;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
            transition: 0.3s;
        }

        .syll-item:hover {
            transform: scale(1.02);
            border-color: var(--color-teal);
        }

        @media (max-width: 992px) {
            .zigzag-item:nth-child(odd) .zigzag-node-box {
                margin-right: 15%;
            }

            .zigzag-item:nth-child(even) .zigzag-node-box {
                margin-left: 15%;
            }

            .zigzag-content {
                width: 280px;
            }

            /* .zigzag-connector {
                                width: 80% !important;
                            } */

            .zigzag-item:nth-child(odd) .zigzag-connector {
                left: 52%;
                transform: rotate(67deg);
                transform-origin: left top;
                width: 170%;
            }

            .zigzag-item:nth-child(even) .zigzag-connector {
                right: 52%;
                transform: rotate(-67deg);
                transform-origin: right top;
                width: 170%;
            }
        }

        @media (max-width: 768px) {
            .zigzag-container {
                padding-left: 40px;
            }

            .zigzag-item {
                justify-content: flex-start !important;
                margin-bottom: 100px;
                padding: 0 !important;
            }

            .zigzag-node-box {
                margin: 0 !important;
                width: 100px;
                height: 100px;
            }

            .zigzag-content {
                position: relative !important;
                left: 25px !important;
                text-align: left !important;
                width: calc(100% - 130px);
            }

            .zigzag-connector {
                left: 50px !important;
                right: auto !important;
                width: 4px !important;
                height: 120px !important;
                border-left: 4px dashed #333;
                border-top: none;
                transform: none !important;
                top: 100% !important;
            }

            .level-label {
                font-size: 1.0rem;
            }
        }
    </style>

    <div class="hero-header mb-5">
        <!-- Floating icons updated to fit the Assignment theme (Book, Clock, Pencil) -->
        <i class="fas fa-compass floating-shape" style="top: 15%; left: 8%; font-size: 80px;"></i>
        <i class="fas fa-map-marked-alt floating-shape"
            style="bottom: 20%; right: 15%; font-size: 40px; animation-delay: 1s;"></i>
        <i class="fas fa-layer-group floating-shape" style="top: 20%; right: 40%; font-size: 50px; animation-delay: 2s;"></i>

        <div class="header-content">
            <div class="header-text-box">
                <a href="{{ route('dashboard') }}" class="back-btn">
                    <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
                </a>
                <div class="title-wrapper">
                    <div class="assignment-main-icon">
                        <!-- Icon updated to Clipboard List -->
                        <i class="fas fa-book-open"></i>
                    </div>
                    <div>
                        <!-- Title and Subtitle updated -->
                        <h5 class="main-title">My Learning Adventure</h5>
                        <p class="sub-title">Explore new levels, subjects, and knowledge libraries.</p>
                    </div>
                </div>
            </div>

            <div class="mascot-area">
                <div class="chat-bubble">
                    <!-- Mascot Message updated -->
                    <h6 style="color:#23a6d5; font-weight:800; margin-bottom:5px;">Let's Explore! 🚀</h6>
                    <p style="margin:0; font-size:0.9rem; color:#555;">
                        Ready to go, <b>{{ Auth::user()->student_name }}</b>? Pick a path below to start your journey!
                    </p>
                </div>
                <img src="{{ asset('student-portal/demo.png') }}" alt="Mascot" class="mascot-image">
            </div>
        </div>
    </div>

    <div class="text-center">
        <div class="game-nav-container">
            <ul class="nav nav-pills" id="pills-tab">
                <li class="nav-item"><button class="nav-link active" data-bs-toggle="pill" data-bs-target="#katral">கற்றல்
                        நிலைகள்</button></li>
                <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#samacheer">சமச்சீர்
                        கல்வி</button></li>
                <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#sobl">இருமொழி
                        முத்திரை</button></li>
                <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#noolagam">தமிழ்
                        நூலகம்</button></li>
            </ul>
        </div>
    </div>

    <div class="tab-content">
        <div class="tab-pane fade show active" id="katral">
            <div class="zigzag-container">
                @foreach ($katralStages as $index => $stage)
                    <div class="zigzag-item">
                        <div class="zigzag-node-box">
                            <div class="taken-count-badge">{{ $stage->taken_count }}</div>
                            <div class="zigzag-node border-{{ $stage->overall_status }}"
                                onclick='openSyllabusModal("{{ $stage->name }}", @json($stage->syllabus_list))'>
                                <img src="{{ asset($stage->image) }}"
                                    onerror="this.src='https://cdn-icons-png.flaticon.com/512/3074/3074058.png'">
                            </div>
                            <div class="zigzag-connector"></div>
                        </div>
                        <div class="zigzag-content">
                            <span class="level-sub">Level {{ $index + 1 }}</span>
                            <span class="level-label">{{ $stage->name }}</span>
                            <p class="level-desc">இந்த நிலையை முடிப்பதன் மூலம் புதிய திறன்களைப் பெறுவீர்கள்.</p>
                            <span class="badge-count">Badges: {{ $stage->badge_count }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="tab-pane fade" id="samacheer">
            <div class="zigzag-container">
                @foreach ($samacheerClasses as $index => $class)
                    <div class="zigzag-item">
                        <div class="zigzag-node-box">
                            <div class="taken-count-badge">{{ $class->taken_count }}</div>
                            <div class="zigzag-node border-{{ $class->overall_status }}"
                                onclick='openSubjectModal("{{ $class->class_name }}", @json($class->subjects_data))'>
                                <img src="{{ asset($class->thumb_image) }}"
                                    onerror="this.src='https://cdn-icons-png.flaticon.com/512/167/167707.png'">
                            </div>
                            <div class="zigzag-connector"></div>
                        </div>
                        <div class="zigzag-content">
                            <span class="level-sub">Grade {{ $index + 1 }}</span>
                            <span class="level-label">{{ $class->class_name }}</span>
                            <span class="badge-count">Lessons Completed: {{ $class->badge_count }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="tab-pane fade" id="sobl">
            <div class="zigzag-container">
                @foreach ($soblStages as $index => $stage)
                    <div class="zigzag-item">
                        <div class="zigzag-node-box">
                            <div class="taken-count-badge">{{ $stage->taken_count }}</div>
                            <div class="zigzag-node border-{{ $stage->overall_status }}"
                                onclick='openSyllabusModal("{{ $stage->stage_name }}", @json($stage->syllabus_list))'>
                                <img src="{{ asset($stage->thumb_image) }}"
                                    onerror="this.src='https://cdn-icons-png.flaticon.com/512/2490/2490354.png'">
                            </div>
                            <div class="zigzag-connector"></div>
                        </div>
                        <div class="zigzag-content">
                            <span class="level-sub">Stage {{ $index + 1 }}</span>
                            <span class="level-label">{{ $stage->stage_name }}</span>
                            <span class="badge-count">Global Rating: {{ $stage->overall_rating }}/5</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="tab-pane fade" id="noolagam">
            <div class="zigzag-container">
                @foreach ($noolagamBooks as $type => $categories)
                    @php
                        $totalBooks = 0;
                        $totalTaken = 0;
                        foreach ($categories as $cat) {
                            $totalBooks += $cat->count();
                            $totalTaken += $cat->sum('taken_count');
                        }
                    @endphp
                    <div class="zigzag-item">
                        <div class="zigzag-node-box">
                            <div class="taken-count-badge">{{ $totalTaken }}</div>
                            <div class="zigzag-node border-completed"
                                onclick='openNoolagamCategoryModal("{{ $type }}", @json($categories))'>
                                <img src="https://cdn-icons-png.flaticon.com/512/2232/2232688.png">
                            </div>
                            <div class="zigzag-connector"></div>
                        </div>
                        <div class="zigzag-content">
                            <span class="level-sub">Library Category</span>
                            <span class="level-label">{{ $type }}</span>
                            <span class="badge-count">Books Available: {{ $totalBooks }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="modal fade" id="subjectModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content fun-modal">
                <div class="modal-header fun-modal-header">
                    <h6>பாடங்கள்</h6><button type="button" class="btn-close btn-close-white"
                        data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body bg-light p-4">
                    <div class="row g-4 justify-content-center" id="subjectModalBody"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="categoryModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content fun-modal">
                <div class="modal-header fun-modal-header">
                    <h6>பிரிவுகள்</h6><button type="button" class="btn-close btn-close-white"
                        data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body bg-light p-4">
                    <div class="row g-4 justify-content-center" id="categoryModalBody"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="contentModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content fun-modal">
                <div class="modal-header fun-modal-header"><button type="button" class="btn btn-sm btn-light me-2"
                        id="backBtn" style="display:none;"><i class="fas fa-arrow-left"></i></button>
                    <h6>விவரங்கள்</h6><button type="button" class="btn-close btn-close-white"
                        data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body bg-light p-4" id="contentModalBody"></div>
            </div>
        </div>
    </div>

    <script>
        function openSyllabusModal(title, syllabus, isBook = false, parentModalId = null) {
            const backBtn = document.getElementById('backBtn');
            if (parentModalId) {
                backBtn.style.display = 'inline-block';
                backBtn.onclick = () => {
                    bootstrap.Modal.getOrCreateInstance(document.getElementById('contentModal')).hide();
                    bootstrap.Modal.getOrCreateInstance(document.getElementById(parentModalId)).show();
                };
            } else {
                backBtn.style.display = 'none';
            }
            const body = document.getElementById('contentModalBody');
            body.innerHTML = '';
            syllabus.forEach(item => {
                let status = isBook ? (item.user_status || 'started') : (item.status || 'started');
                let color = status === 'completed' ? 'success' : (status.includes('progress') ? 'warning' : 'info');
                body.innerHTML +=
                    `<div class="syll-item border-start border-5 border-${color}"><div><span class="fw-bold d-block fs-5">${item.name || item.book_name}</span><small class="text-muted">எடுக்கப்பட்டது: ${item.taken_count || 0} முறை</small></div><span class="badge rounded-pill bg-${color} px-3 py-2">${status.toUpperCase()}</span></div>`;
            });
            if (parentModalId) bootstrap.Modal.getOrCreateInstance(document.getElementById(parentModalId)).hide();
            new bootstrap.Modal(document.getElementById('contentModal')).show();
        }

        function openSubjectModal(className, subjects) {
            const body = document.getElementById('subjectModalBody');
            body.innerHTML = '';
            subjects.forEach(sub => {
                body.innerHTML +=
                    `<div class="col-6 col-md-4 text-center" onclick='openSyllabusModal("${sub.subject_name}", ${JSON.stringify(sub.syllabus_list)}, false, "subjectModal")'><div class="zigzag-node mx-auto mb-3" style="width:110px; height:110px;"><img src="{{ asset('') }}${sub.thumb_image}"></div><span class="fw-bold d-block text-dark fs-6">${sub.subject_name}</span></div>`;
            });
            new bootstrap.Modal(document.getElementById('subjectModal')).show();
        }

        function openNoolagamCategoryModal(typeName, categories) {
            const body = document.getElementById('categoryModalBody');
            body.innerHTML = '';
            Object.keys(categories).forEach(catName => {
                const books = categories[catName];
                body.innerHTML +=
                    `<div class="col-6 col-md-4 text-center" onclick='openSyllabusModal("${catName}", ${JSON.stringify(books)}, true, "categoryModal")'><div class="zigzag-node mx-auto mb-3" style="width:110px; height:110px;"><img src="https://cdn-icons-png.flaticon.com/512/3771/3771417.png"></div><span class="fw-bold d-block text-dark fs-6">${catName}</span></div>`;
            });
            new bootstrap.Modal(document.getElementById('categoryModal')).show();
        }
    </script>
@endsection
