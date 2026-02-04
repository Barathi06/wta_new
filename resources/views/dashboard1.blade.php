@extends('layouts.app')

@section('title', 'Student Dashboard')

@section('content')
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>

        /* --- FLIP CARD STYLES (Refined) --- */
        .flip-card {
            background-color: transparent;
            width: 100%;
            height: 240px;
            perspective: 1000px;
            cursor: pointer;
        }

        .flip-card-inner {
            position: relative;
            width: 100%;
            height: 100%;
            text-align: center;
            transition: transform 0.8s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            /* Bouncy effect */
            transform-style: preserve-3d;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
            border-radius: 20px;
        }

        .flip-card:hover .flip-card-inner {
            transform: rotateY(180deg);
        }

        .flip-card-front,
        .flip-card-back {
            position: absolute;
            width: 100%;
            height: 100%;
            -webkit-backface-visibility: hidden;
            backface-visibility: hidden;
            border-radius: 20px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 20px;
            border: 2px solid white;
        }

        /* Front Side */
        .flip-card-front {
            background-color: var(--white-color);
            border-bottom: 6px solid var(--border-color);
            /* Colorful borders added via inline style later */
        }

        .icon-circle {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            color: white;
            margin-bottom: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
        }

        .flip-card:hover .icon-circle {
            transform: scale(1.2);
        }

        .card-title {
            font-size: 1.3rem;
            margin-bottom: 5px;
        }

        .card-text {
            font-size: 0.9rem;
            color: var(--text-muted);
            line-height: 1.3;
        }

        /* Back Side */
        .flip-card-back {
            background-color: var(--dark-blue);
            /* Default fallback */
            color: white;
            transform: rotateY(180deg);
        }

        .btn-action {
            background: white;
            color: var(--dark-blue);
            font-family: var(--font-body);
            font-weight: 700;
            padding: 10px 25px;
            border-radius: 50px;
            border: none;
            box-shadow: 0 4px 0 rgba(0, 0, 0, 0.1);
            transition: all 0.2s;
        }

        .btn-action:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 0 rgba(0, 0, 0, 0.15);
        }

        .btn-action:active {
            transform: translateY(2px);
            box-shadow: 0 2px 0 rgba(0, 0, 0, 0.1);
        }

        /* --- Profile Section --- */
        .profile-card {
            background: var(--white-color);
            border-radius: 25px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            height: 100%;
            position: relative;
            overflow: hidden;
        }

        .profile-picture-container img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            border: 6px solid var(--primary-color);
            box-shadow: 0 8px 20px rgba(46, 208, 212, 0.3);
            transition: border-color 0.5s;
        }

        .profile-picture-container img:hover {
            border-color: var(--secondary-color);
            animation: pulse 1s infinite;
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }

            100% {
                transform: scale(1);
            }
        }

        /* Accordion Customization */
        .accordion-item {
            border: 2px solid #f0f0f0;
            border-radius: 15px !important;
            margin-bottom: 10px;
            overflow: hidden;
        }

        .accordion-button {
            font-family: var(--font-headings);
            font-size: 1.1rem;
            color: var(--dark-blue);
            background-color: #fff;
            box-shadow: none !important;
        }

        .accordion-button:not(.collapsed) {
            color: var(--primary-color);
            background-color: #f0fdfe;
        }

        .accordion-button::after {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%232ED0D4'%3e%3cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e");
        }


        /* Modal Styles */
        .modal-content {
            border-radius: 25px;
            border: none;
        }

        .modal-header {
            background-color: var(--primary-color);
            color: white;
            border-top-left-radius: 25px;
            border-top-right-radius: 25px;
        }

        .nav-tabs .nav-link.active {
            color: var(--secondary-color) !important;
            border-bottom: 3px solid var(--secondary-color);
        }

         .icon-blob {
            width: 90px;
            height: 90px;
            border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%; /* Organic shape */
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: white;
            margin: 0 auto 20px auto;
            animation: morph 6s ease-in-out infinite;
            box-shadow: inset 0 -5px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }

        .fun-card:hover .icon-blob {
            transform: scale(1.1) rotate(10deg);
        }
    </style>

    <!-- Background Elements -->
    <div
        style="position: fixed; width: 100%; height: 100vh; top:0; left:0; overflow: hidden; pointer-events: none; z-index: -1;">
        <svg class="bg-shape" style="top: 10%; left: -5%; width: 300px; fill: #e0f7fa;" viewBox="0 0 200 200"
            xmlns="http://www.w3.org/2000/svg">
            <path
                d="M44.7,-76.4C58.9,-69.2,71.8,-59.1,81.6,-46.6C91.4,-34.1,98.1,-19.2,95.8,-4.9C93.5,9.3,82.2,22.9,71.2,34.3C60.2,45.7,49.5,54.9,37.8,62.8C26.1,70.7,13.4,77.3,-0.6,78.3C-14.6,79.4,-27.9,74.8,-40.4,67.3C-52.9,59.8,-64.6,49.4,-73.4,36.9C-82.2,24.4,-88.1,9.8,-86.6,-4.1C-85.1,-18,-76.2,-31.2,-66.1,-42.6C-56,-54,-44.7,-63.6,-32.5,-72.1C-20.3,-80.6,-7.2,-88,3.9,-94.7L15,-101.5Z"
                transform="translate(100 100)" />
        </svg>
        <svg class="bg-shape" style="bottom: 10%; right: -5%; width: 400px; fill: #ffe0b2; animation-delay: -5s;"
            viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
            <path
                d="M41.9,-73.4C54.4,-65.4,64.8,-55.1,73.1,-43.1C81.4,-31.1,87.6,-17.4,87.1,-4.1C86.6,9.2,79.4,22.1,70.6,33.5C61.8,44.9,51.4,54.8,39.9,62.7C28.4,70.6,15.8,76.5,2.4,72.3C-11,68.1,-25.1,53.8,-37.9,43.2C-50.7,32.6,-62.1,25.7,-69.3,15.6C-76.5,5.5,-79.5,-7.8,-75.4,-19.9C-71.3,-32,-60.1,-42.9,-48.3,-51.2C-36.5,-59.5,-24.1,-65.2,-11.5,-65.2C1.1,-65.2,13.7,-59.5,29.4,-81.4L41.9,-73.4Z"
                transform="translate(100 100)" />
        </svg>
    </div>

    <div class="student-dashboard">
        <div class="container-fluid px-4 py-4">
             <!-- Header -->
            <header class="dashboard-header">
                <div class="d-flex justify-content-between align-items-center position-relative">

                    <!-- Left Side: Back Button + Title -->
                    <div class="d-flex align-items-center gap-3">
                        <!-- Go Back Button -->
                        <button onclick="history.back()" class="go-back-btn" aria-label="Go Back">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M19 12H5"></path>
                                <path d="M12 19l-7-7 7-7"></path>
                            </svg>
                        </button>

                        <div class="header-text-content">
                            <h1 class="header-title">Hello,
                                {{ explode(' ', $student->student_name)[0] }}! 👋</h1>
                            <p class="header-subtitle d-none d-md-block">Ready to learn something
                                new today?</p>
                        </div>
                    </div>

                    <!-- Right Side: Profile -->
                    <div class="profile-avatar-wrapper">
                        <img src="{{ $student->profile_picture ? asset('storage/' . $student->profile_picture) : asset('profile/175568807868a5ac8ee292d.png') }}"
                            alt="Profile">
                        <span class="status-badge"></span>
                    </div>
                </div>
            </header>
           

            <!-- Navigation Cards -->
            <section class="navigation-cards-grid mb-5" data-aos="fade-up">
                <div class="row g-4">
                    @php
                        // Assigning your specific icon-bg colors to items
                        $navItems = [
                            [
                                'icon' => 'fas fa-school',
                                'title' => 'Classroom',
                                'text' => 'Enter your virtual class.',
                                'color_var' => 'var(--icon-bg-teal)',
                                'route' => 'classroom.index',
                                'btn_text' => 'Join Class',
                            ],
                            [
                                'icon' => 'fas fa-book-open',
                                'title' => 'My Courses',
                                'text' => 'View subjects & books.',
                                'color_var' => 'var(--icon-bg-orange)',
                                'route' => 'classroom.index',
                                'btn_text' => 'Open Books',
                            ],
                            [
                                'icon' => 'fas fa-tasks',
                                'title' => 'Assignments',
                                'text' => 'Pending homework.',
                                'color_var' => 'var(--icon-bg-red)',
                                'route' => 'classroom.index',
                                'btn_text' => 'Do Homework',
                            ],
                            [
                                'icon' => 'fas fa-graduation-cap',
                                'title' => 'Grades',
                                'text' => 'Check your progress.',
                                'color_var' => 'var(--icon-bg-purple)',
                                'route' => 'classroom.index',
                                'btn_text' => 'See Marks',
                            ],
                            [
                                'icon' => 'fas fa-calendar-alt',
                                'title' => 'Attendance',
                                'text' => 'Your daily record.',
                                'color_var' => 'var(--icon-bg-blue)',
                                'route' => 'classroom.index',
                                'btn_text' => 'Check Record',
                            ],
                            [
                                'icon' => 'fas fa-wallet',
                                'title' => 'Payments',
                                'text' => 'Fee details & history.',
                                'color_var' => 'var(--icon-bg-green)',
                                'route' => 'classroom.index',
                                'btn_text' => 'View Fees',
                            ],
                            [
                                'icon' => 'fas fa-bell',
                                'title' => 'Alerts',
                                'text' => 'Important updates.',
                                'color_var' => 'var(--icon-bg-yellow)',
                                'route' => 'classroom.index',
                                'btn_text' => 'Read News',
                            ],
                            [
                                'icon' => 'fas fa-life-ring',
                                'title' => 'Support',
                                'text' => 'Need help?',
                                'color_var' => 'var(--icon-bg-black)',
                                'route' => 'classroom.index',
                                'btn_text' => 'Ask Help',
                            ],
                        ];
                    @endphp

                    @foreach ($navItems as $index => $item)
                        <div class="col-sm-6 col-md-4 col-lg-3" data-aos="fade-up" data-aos-delay="{{ $index * 50 }}">
                            <div class="flip-card">
                                <div class="flip-card-inner">
                                    <!-- Front -->
                                    <div class="flip-card-front" style="border-bottom-color: {{ $item['color_var'] }}">
                                        <div class="icon-blob" style="background-color: {{ $item['color_var'] }}">
                                            <i class="{{ $item['icon'] }}"></i>
                                        </div>
                                        <h5 class="card-title">{{ $item['title'] }}</h5>
                                        <p class="card-text">{{ $item['text'] }}</p>
                                    </div>
                                    <!-- Back -->
                                    <div class="flip-card-back" style="background-color: {{ $item['color_var'] }}">
                                        <i class="{{ $item['icon'] }} fa-3x mb-3" style="opacity: 0.5"></i>
                                        <h5 class="mb-3 text-white">{{ $item['title'] }}</h5>
                                        <a href="{{ route($item['route']) }}" class="btn btn-action">
                                            {{ $item['btn_text'] }} <i class="fas fa-arrow-right ms-1"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="profile-section" data-aos="fade-up" data-aos-delay="200">
                <h2 class="section-title">My Profile</h2>
                <div class="row">
                    <!-- Profile Picture and Actions -->
                    <div class="col-lg-4 mb-4 mb-lg-0" data-aos="fade-right" data-aos-delay="300">
                        <div class="profile-picture-card">
                            <div class="profile-image-large-wrapper">
                                <img id="profilePicturePreview"
                                    src="{{ $student->profile_picture ? asset('storage/' . $student->profile_picture) : asset('storage/profile_pictures/175568807868a5ac8ee292d.png') }}"
                                    alt="Profile Picture">
                            </div>
                            <h4 class="profile-name">{{ $student->name ?? 'Test Student' }}</h4>
                            <p class="profile-id">Student ID: {{ $student->student_id ?? 'N/A' }}</p>
                            <form id="profilePictureForm" action="{{ route('student.upload.picture', $student->id) }}"
                                method="POST" enctype="multipart/form-data" class="mt-3">
                                @csrf
                                <label for="profilePictureInput" class="profile-upload-label">
                                    <i class="fas fa-cloud-upload-alt"></i> Change Picture
                                </label>
                                <input type="file" id="profilePictureInput" name="profile_picture" class="d-none"
                                    accept="image/png, image/jpeg, image/gif">
                            </form>
                        </div>
                    </div>

                    <!-- Profile Information Accordion -->
                    <div class="col-lg-8" data-aos="fade-left" data-aos-delay="400">
                        <div class="accordion profile-accordion" id="studentProfileAccordion">
                            <!-- Basic Information -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingOne">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                        <i class="fas fa-user-circle accordion-icon"></i> Basic Information
                                    </button>
                                </h2>
                                <div id="collapseOne" class="accordion-collapse collapse show"
                                    aria-labelledby="headingOne" data-bs-parent="#studentProfileAccordion">
                                    <div class="accordion-body">
                                        <ul class="list-group list-group-flush profile-details-list">
                                            <li class="list-group-item"><strong>Name:</strong>
                                                <span>{{ $student->student_name ?? '' }}</span>
                                            </li>
                                            <li class="list-group-item"><strong>Name(in Tamil):</strong>
                                                <span>{{ $student->tamil_name ?? '' }}</span>
                                            </li>
                                            <li class="list-group-item"><strong>Joined Date:</strong>
                                                <span>{{ $student->activated_at ? $student->activated_at->format('d-m-Y') : '' }}</span>
                                            </li>
                                            <li class="list-group-item"><strong>Gender:</strong>
                                                <span>{{ $student->gender ?? 'Not Available' }}</span>
                                            </li>
                                            <li class="list-group-item"><strong>Age:</strong>
                                                <span>{{ $student->student_age ?? 'Not Available' }}</span>
                                            </li>
                                            <li class="list-group-item"><strong>Country:</strong>
                                                <span>{{ $student->country ?? 'Not Available' }}</span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <!-- Parent Details -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                        <i class="fas fa-users accordion-icon"></i> Parent Details
                                    </button>
                                </h2>
                                <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
                                    data-bs-parent="#studentProfileAccordion">
                                    <div class="accordion-body">
                                        <ul class="list-group list-group-flush profile-details-list">
                                            <li class="list-group-item"><strong>Parent's Name:</strong>
                                                <span>{{ $student->parent_name ?? '' }}</span>
                                            </li>
                                            <li class="list-group-item"><strong>Parent's Contact:</strong>
                                                <span>{{ $student->mobile_number ?? 'Not Available' }}</span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <!-- Contact Information -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingThree">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseThree" aria-expanded="false"
                                        aria-controls="collapseThree">
                                        <i class="fas fa-address-book accordion-icon"></i> Contact Information
                                    </button>
                                </h2>
                                <div id="collapseThree" class="accordion-collapse collapse"
                                    aria-labelledby="headingThree" data-bs-parent="#studentProfileAccordion">
                                    <div class="accordion-body">
                                        <ul class="list-group list-group-flush profile-details-list">
                                            <li class="list-group-item"><strong>Email ID:</strong>
                                                <span>{{ $student->email ?? 'TestStudent@example.com' }}</span>
                                            </li>
                                            <li class="list-group-item"><strong>Mobile:</strong>
                                                <span>{{ $student->mobile_number ?? $student->alter_mobile }}</span>
                                            </li>
                                            <li class="list-group-item"><strong>Skype ID:</strong>
                                                <span>{{ $student->skype_id ?? 'test_student_skype' }}</span>
                                            </li>
                                            <li class="list-group-item address-item"><strong>Address:</strong>
                                                <span>{{ $student->addr1 . ',' . $student->city . ',' . $student->state . ',' . $student->zipcode ?? 'Not Available' }}</span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 text-center text-lg-start">
                                <button class="btn btn-primary-custom" data-bs-toggle="modal"
                                    data-bs-target="#studentDetailsModal">
                                    <i class="fas fa-user-circle me-2"></i> View All Details
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Student Details Modal (Kept functionality, updated styling) -->
            @include('layouts.partials.student-details-modal')
            {{-- Note: Ensure the modal inside this partial uses 'modal-content', 'modal-header' classes to inherit new styles --}}

        </div>
    </div>

    <!-- Scripts -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true
        });

        document.addEventListener('DOMContentLoaded', function() {
            // Dynamic Time Greeting with Emojis
            const hour = new Date().getHours();
            const welcomeText = document.getElementById('welcomeText');
            let greeting = "Hello";
            let emoji = "👋";

            if (hour < 12) {
                greeting = "Good Morning";
                emoji = "☀️";
            } else if (hour < 18) {
                greeting = "Good Afternoon";
                emoji = "🌤️";
            } else {
                greeting = "Good Evening";
                emoji = "🌙";
            }

            // Update text but keep the name variable logic from PHP
            // Note: This relies on the PHP rendering the initial state correctly. 
            // If you want JS to fully control it, pass the name as a data attribute.

            // Profile Upload Logic
            const profileInput = document.getElementById('profilePictureInput');
            const profilePreview = document.getElementById('profilePicturePreview');
            const headerAvatar = document.getElementById('headerAvatar');
            const form = document.getElementById('profilePictureForm');
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            profileInput.addEventListener('change', function() {
                if (this.files && this.files[0]) {
                    const file = this.files[0];
                    const reader = new FileReader();

                    reader.onload = function(e) {
                        profilePreview.src = e.target.result;
                        profilePreview.style.opacity = '0.5'; // Loading state
                    };
                    reader.readAsDataURL(file);

                    uploadProfilePicture(file);
                }
            });

            async function uploadProfilePicture(file) {
                const formData = new FormData();
                formData.append('profile_picture', file);

                try {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                        },
                        body: formData,
                    });

                    const result = await response.json();

                    if (response.ok) {
                        // Success Animation
                        profilePreview.style.opacity = '1';
                        profilePreview.src = result.profile_picture_url || URL.createObjectURL(file);
                        if (headerAvatar) headerAvatar.src = profilePreview.src;

                        // Simple "Toast" replacement
                        const btn = document.querySelector('label[for="profilePictureInput"]');
                        const originalHtml = btn.innerHTML;
                        btn.innerHTML = '<i class="fas fa-check text-success"></i>';
                        setTimeout(() => btn.innerHTML = originalHtml, 2000);
                    } else {
                        alert("Upload failed. Please try again.");
                    }
                } catch (error) {
                    console.error('Error:', error);
                    profilePreview.style.opacity = '1';
                }
            }
        });
    </script>
@endsection
