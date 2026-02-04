@extends('layouts.app')

@section('title', 'Student Dashboard')

@section('content')
    <style>

        .dashboard-header {
            background: linear-gradient(rgba(122, 187, 217, 0.6), rgba(82, 188, 202, 0.6)), url('{{ asset("student-portal/dashboard-bg.png") }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            border-radius: 0px;
            padding: 30px 20px;
            box-shadow: 0 15px 25px -5px rgba(46, 208, 212, 0.6);
            position: relative;
            overflow: hidden;
            width: 100%;
        }

        .header-title {
            color: #2c3e50;
            font-weight: 800;
            font-size: 2.2rem;
            text-shadow: 2px 2px 0px rgba(255,255,255,1);
        }

        .header-subtitle {
            color: #555;
            font-weight: 600;
            font-size: 1.1rem;
        }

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
            transform-style: preserve-3d;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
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
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            overflow: hidden;
        }

        .flip-card-front::before,
        .flip-card-back::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            z-index: 1;
        }

        .icon-blob,
        .card-title,
        .card-text,
        .btn-action,
        .flip-card-back i,
        .flip-card-back h5 {
            position: relative;
            z-index: 2;
        }

        .flip-card-front {
            border-bottom: 6px solid var(--border-color);
            color: white;
        }

        .card-title {
            font-size: 1.3rem;
            margin-bottom: 5px;
            font-weight: bold;
            color: #ffffff;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }

        .card-text {
            font-size: 0.9rem;
            color: #f0f0f0;
            line-height: 1.3;
        }

        .flip-card-back {
            color: white;
            transform: rotateY(180deg);
        }

        .btn-action {
            background: white;
            color: var(--dark-blue);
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

        .icon-blob {
            width: 90px;
            height: 90px;
            border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: white;
            margin: 0 auto 20px auto;
            animation: morph 6s ease-in-out infinite;
            box-shadow: inset 0 -5px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
        }

        @keyframes morph {

            0%,
            100% {
                border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%;
            }

            34% {
                border-radius: 70% 30% 50% 50% / 30% 30% 70% 70%;
            }

            67% {
                border-radius: 100% 60% 60% 100% / 100% 100% 60% 60%;
            }
        }

        .funny-background-wrapper {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
            background: #f8fbff;
            pointer-events: none;
        }

        .blob {
            position: absolute;
            filter: blur(40px);
            opacity: 0.4;
            z-index: -1;
            animation: float 20s infinite alternate;
        }

        .blob-1 {
            width: 400px;
            height: 400px;
            background: #ffecd2;
            top: -10%;
            left: -10%;
        }

        .blob-2 {
            width: 500px;
            height: 500px;
            background: #fcb69f;
            bottom: -10%;
            right: -10%;
        }

        .blob-3 {
            width: 300px;
            height: 300px;
            background: #a1c4fd;
            top: 40%;
            left: 40%;
        }

        @keyframes float {
            0% {
                transform: translate(0, 0) rotate(0deg);
            }

            100% {
                transform: translate(50px, 100px) rotate(30deg);
            }
        }


    </style>

    <div class="funny-background-wrapper">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>
        
        <div class="floating-item items-1">
            <img src="{{ asset('frontend/pencil.png') }}" alt="Pencil">
        </div>
        <div class="floating-item items-2">
            <img src="{{ asset('frontend/brain.png') }}" alt="Brain">
        </div>
        <div class="floating-item items-3">
            <img src="{{ asset('frontend/pig.png') }}" alt="Pig">
        </div>
        <div class="floating-item items-4">
            <img src="{{ asset('frontend/bell.png') }}" alt="Bell">
        </div>
        <div class="floating-item items-5">
            <img src="{{ asset('frontend/folder.png') }}" alt="Folder">
        </div>
    </div>

    <header class="dashboard-header">
        <div class="d-flex justify-content-between align-items-center position-relative">
            <div class="d-flex align-items-center gap-3">
                <button onclick="history.back()" class="go-back-btn" aria-label="Go Back">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 12H5"></path>
                        <path d="M12 19l-7-7 7-7"></path>
                    </svg>
                </button>
                <div class="header-text-content">
                    <h1 class="header-title">Hello, {{ $student->student_name }}! 👋</h1>
                    <p class="header-subtitle d-none d-md-block">Ready to learn something new today?</p>
                </div>
            </div>
            <div class="profile-avatar-wrapper">
                <img src="{{ $student->profile_picture ? asset('storage/' . $student->profile_picture) : asset('profile/175568807868a5ac8ee292d.png') }}"
                    alt="Profile">
                <span class="header-status-badge"></span>
            </div>
        </div>
    </header>

    <section class="navigation-cards-grid mb-0" style="border-radius: 0px;">
        <div class="row g-4">
            @php
                $navItems = [
                    [
                        'icon' => 'fas fa-book-open',
                        'title' => 'Courses',
                        'text' => 'View subjects & books.',
                        'color_var' => 'var(--icon-bg-orange)',
                        'route' => 'student.my-courses',
                        'btn_text' => 'Open Courses',
                        'bg_img' =>
                            'https://images.unsplash.com/photo-1497633762265-9d179a990aa6?auto=format&fit=crop&q=80&w=400',
                    ],
                    [
                        'icon' => 'fas fa-school',
                        'title' => 'Classroom',
                        'text' => 'Enter your virtual class.',
                        'color_var' => 'var(--icon-bg-teal)',
                        'route' => 'classroom.index',
                        'btn_text' => 'Join Class',
                        'bg_img' =>
                            'https://images.unsplash.com/photo-1580582932707-520aed937b7b?auto=format&fit=crop&q=80&w=400',
                    ],
                    [
                        'icon' => 'fas fa-history',
                        'title' => 'Class History',
                        'text' => 'Previous classes.',
                        'color_var' => 'var(--icon-bg-yellow)',
                        'route' => 'student.my-reports',
                        'btn_text' => 'View History',
                        'bg_img' =>
                            'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&q=80&w=400',
                    ],
                    [
                        'icon' => 'fas fa-calendar-alt',
                        'title' => 'Attendance',
                        'text' => 'Your daily record.',
                        'color_var' => 'var(--icon-bg-blue)',
                        'route' => 'student-event',
                        'btn_text' => 'Check Record',
                        'bg_img' =>
                            'https://images.unsplash.com/photo-1506784983877-45594efa4cbe?auto=format&fit=crop&q=80&w=400',
                    ],
                    [
                        'icon' => 'fas fa-tasks',
                        'title' => 'Assignments',
                        'text' => 'Pending homework.',
                        'color_var' => 'var(--icon-bg-red)',
                        'route' => 'student.assignments',
                        'btn_text' => 'Do Homework',
                        'bg_img' =>
                            'https://images.unsplash.com/photo-1484480974693-6ca0a78fb36b?auto=format&fit=crop&q=80&w=400',
                    ],
                    [
                        'icon' => 'fas fa-star',
                        'title' => 'Star Contents',
                        'text' => 'See our little stars.',
                        'color_var' => 'var(--icon-bg-purple)',
                        'route' => 'student.star-contents',
                        'btn_text' => 'View Stars',
                        'bg_img' =>
                            'https://images.unsplash.com/photo-1514306191717-452ec28c7814?auto=format&fit=crop&q=80&w=400',
                    ],
                    [
                        'icon' => 'fas fa-wallet',
                        'title' => 'Payments',
                        'text' => 'Fee details & history.',
                        'color_var' => 'var(--icon-bg-green)',
                        'route' => 'student.payments',
                        'btn_text' => 'View Fees',
                        'bg_img' =>
                            'https://images.unsplash.com/photo-1554224155-6726b3ff858f?auto=format&fit=crop&q=80&w=400',
                    ],
                    [
                        'icon' => 'fas fa-heart',
                        'title' => 'Write Review',
                        'text' => 'Share your experience! Your feedback helps us shine brighter.',
                        'color_var' => 'var(--icon-bg-rose)',
                        'route' => 'student.write-review.create',
                        'btn_text' => 'Enjoying your classes?',
                        'bg_img' =>
                            'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&q=80&w=400',
                    ],
                    [
                        'icon' => 'fas fa-life-ring',
                        'title' => 'Support',
                        'text' => 'Need help?',
                        'color_var' => 'var(--icon-bg-black)',
                        'route' => 'student.support.create',
                        'btn_text' => 'Ask Help',
                        'bg_img' =>
                            'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&q=80&w=400',
                    ],
                ];
            @endphp

            @foreach ($navItems as $index => $item)
                <div class="col-sm-6 col-md-4 col-lg-3" data-aos="fade-up" data-aos-delay="{{ $index * 50 }}">
                    <div class="flip-card" onclick="window.location='{{ route($item['route']) }}'">
                        <div class="flip-card-inner">
                            <div class="flip-card-front"
                                style="border-bottom-color: {{ $item['color_var'] }}; background-image: url('{{ $item['bg_img'] }}');">
                                <div class="icon-blob" style="background-color: {{ $item['color_var'] }}">
                                    <i class="{{ $item['icon'] }}"></i>
                                </div>
                                <h5 class="card-title">{{ $item['title'] }}</h5>
                                <p class="card-text">{{ $item['text'] }}</p>
                            </div>
                            <div class="flip-card-back"
                                style="background-color: {{ $item['color_var'] }}; background-image: url('{{ $item['bg_img'] }}');">
                                <i class="{{ $item['icon'] }} fa-3x mb-3" style="opacity: 0.5"></i>
                                <h5 class="mb-3 text-white">{{ $item['title'] }}</h5>
                                <div class="btn btn-action">
                                    {{ $item['btn_text'] }} <i class="fas fa-arrow-right ms-1"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <section class="profile-section" style="border-radius: 0px;">
        <h2 class="section-title">My Profile</h2>
        <div class="row">
            <div class="col-lg-4 mb-4 mb-lg-0" data-aos="fade-right" data-aos-delay="300">
                <div class="profile-picture-card">
                    <div class="profile-image-large-wrapper">
                        <img id="profilePicturePreview"
                            src="{{ $student->profile_picture ? asset('storage/' . $student->profile_picture) : asset('storage/profile_pictures/175568807868a5ac8ee292d.png') }}"
                            alt="Profile Picture">
                    </div>
                    <h4 class="profile-name">{{ $student->student_name ?? 'Test Student' }}</h4>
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

            <div class="col-lg-8" data-aos="fade-left" data-aos-delay="400">
                <div class="accordion profile-accordion" id="studentProfileAccordion">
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

    @include('layouts.partials.student-details-modal')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const profileInput = document.getElementById('profilePictureInput');
            const profilePreview = document.getElementById('profilePicturePreview');
            const form = document.getElementById('profilePictureForm');
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            profileInput.addEventListener('change', function() {
                if (this.files && this.files[0]) {
                    const file = this.files[0];
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        profilePreview.src = e.target.result;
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
                    if (response.ok) {
                        const result = await response.json();
                        profilePreview.src = result.profile_picture_url;
                    }
                } catch (error) {
                    console.error('Error:', error);
                }
            }
        });
    </script>
@endsection