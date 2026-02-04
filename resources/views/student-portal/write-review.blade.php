@extends('layouts.app')

@section('title', 'Share Your Story')

@section('content')

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Fredoka+One&display=swap');

        :root {
            --primary-pink: #FF9AA2;
            --soft-pink: #FFB7B2;
            --header-main-title: #5D4037;
            --header-sub-title: #888;
            --cream-bg: #FFF9F9;
            --glass-white: rgba(255, 255, 255, 0.95);
            --accent-green: #B5EAD7;
            --bright-yellow: #FFD700;
            --glow-yellow: #FFFFE0;
            --primary-gradient: linear-gradient(135deg, var(--icon-bg-rose) 0%, #FFB7B2 100%);
        }

        body {
            background-color: var(--cream-bg);
            overflow-x: hidden;
        }

        .assignment-main-icon {
            color: var(--icon-bg-rose);
        }

        .main-container {
            max-width: 1200px;
            margin-top: -7rem !important;
            margin: 0 auto;
            padding: 0 20px;
            position: relative;
            z-index: 10;
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
        }

        .left-section {
            flex: 1.5;
            min-width: 350px;
        }

        .right-section {
            flex: 1;
            min-width: 300px;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .form-card {
            background: var(--glass-white);
            border-radius: 30px;
            padding: 40px;
            box-shadow: 0 15px 35px rgba(93, 64, 55, 0.08);
            border: 2px solid #fff;
            margin-bottom: 3rem;
        }

        .input-label {
            font-weight: 800;
            color: var(--header-main-title);
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            font-size: 0.95rem;
        }

        .input-label i {
            color: var(--primary-pink);
            margin-right: 8px;
            font-size: 1.1rem;
        }

        .custom-input {
            width: 100%;
            background: #FFF0F1;
            border: 2px solid transparent;
            padding: 15px;
            border-radius: 15px;
            font-size: 1rem;
            color: var(--header-main-title);
            font-weight: 600;
            transition: 0.3s;
        }

        .custom-input:focus {
            background: #fff;
            border-color: var(--primary-pink);
            box-shadow: 0 0 0 4px rgba(255, 154, 162, 0.2);
            outline: none;
        }

        input[type="date"].custom-input {
            position: relative;
            cursor: pointer;
        }

        input[type="date"]::-webkit-calendar-picker-indicator {
            cursor: pointer;
            filter: invert(0.6) sepia(1) saturate(3) hue-rotate(315deg);
        }

        .photo-upload-box {
            border: 2px dashed #FFB7B2;
            background: #FFF5F5;
            border-radius: 20px;
            text-align: center;
            padding: 20px;
            cursor: pointer;
            transition: 0.3s;
            position: relative;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .photo-upload-box:hover {
            background: #fff;
            border-color: var(--primary-pink);
            transform: scale(1.02);
        }

        .preview-circle {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid white;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            display: none;
            margin-bottom: 10px;
        }

        .preview-rect {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 10px;
            display: none;
            margin-top: 10px;
            border: 3px solid white;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .review-rating {
            display: flex;
            flex-direction: row-reverse;
            justify-content: center;
            gap: 15px;
            background: #FFF0F1;
            padding: 15px;
            border-radius: 50px;
            width: fit-content;
            margin: 0 auto;
        }

        .review-rating input {
            display: none;
        }

        .review-rating label {
            font-size: 2.2rem;
            color: #FFDAC1 !important;
            cursor: pointer;
            transition: 0.2s;
            text-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        .review-rating label:hover,
        .review-rating label:hover~label,
        .review-rating input:checked~label {
            color: var(--bright-yellow) !important;
            text-shadow: 0 0 15px var(--glow-yellow), 0 0 5px #FDD835;
            transform: scale(1.3) rotate(-10deg);
        }

        .submit-btn {
            width: 100%;
            background: var(--header-main-title);
            color: #fff;
            border: none;
            padding: 18px;
            border-radius: 50px;
            font-size: 1.2rem;
            font-weight: 800;
            cursor: pointer;
            margin-top: 25px;
            box-shadow: 0 10px 20px rgba(93, 64, 55, 0.3);
            transition: 0.3s;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            background: #3E2723;
            box-shadow: 0 15px 25px rgba(93, 64, 55, 0.4);
        }

        .mascot-image {
            max-width: 100%;
            filter: drop-shadow(5px 5px 15px rgba(0, 0, 0, 0.1));
            animation: peek 3s ease-in-out infinite alternate;
            margin-top: 20px;
        }

        @keyframes peek {
            from { transform: rotate(0deg) translateY(0); }
            to { transform: rotate(2deg) translateY(-10px); }
        }

        .quote-bubble {
            background: white;
            padding: 15px 25px;
            border-radius: 20px;
            font-family: 'Fredoka One', cursive;
            color: var(--header-main-title);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
            position: absolute;
            width: max-content;
            max-width: 200px;
            text-align: center;
            z-index: 20;
            animation: float-bubble 4s ease-in-out infinite;
        }

        .quote-1 { top: 10%; right: 10%; transform: rotate(5deg); background: #FFDAC1; }
        .quote-2 { top: 35%; left: 0%; transform: rotate(-5deg); background: #B5EAD7; animation-delay: 1s; }
        .quote-3 { bottom: 20%; right: 5%; transform: rotate(3deg); background: #C7CEEA; animation-delay: 2s; }
        .quote-4 { top: 45%; right: -5%; transform: rotate(-3deg); background: #E0BBE4; animation-delay: 1.5s; }

        @keyframes float-bubble {
            0%, 100% { transform: translateY(0) rotate(var(--rot)); }
            50% { transform: translateY(-15px) rotate(var(--rot)); }
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 20px;
            position: relative;
        }

        .title-wrapper {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .assignment-main-icon i {
            font-size: 2.5rem;
        }
        .mascot-area {
            position: relative;
            display: flex;
            align-items: flex-end;
        }

        .chat-bubble {
            background: white;
            padding: 15px;
            border-radius: 15px 15px 0 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            margin-bottom: 20px;
            margin-right: 10px;
            max-width: 250px;
            position: relative;
        }

        .alert-success-custom {
            background-color: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 15px;
            margin-bottom: 20px;
            border: 2px solid #c3e6cb;
            text-align: center;
            font-weight: 700;
        }

        .alert-error-custom {
            background-color: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 15px;
            margin-bottom: 20px;
            border: 2px solid #f5c6cb;
        }

        @media (max-width: 992px) {
            .main-container {
                flex-direction: column-reverse;
                gap: 10px;
            }

            .left-section, .right-section {
                width: 100%;
                min-width: auto;
                flex: none;
            }

            .right-section {
                min-height: 250px;
                margin-bottom: 20px;
            }

            .quote-bubble {
                position: relative;
                top: auto !important;
                right: auto !important;
                left: auto !important;
                bottom: auto !important;
                margin: 5px;
                display: inline-block;
                transform: rotate(0deg) !important;
                animation: none;
            }
            
            .mascot-image {
                position: relative !important;
                top: auto !important;
                left: auto !important;
                margin: 0 auto;
                display: block;
            }

            .header-content {
                flex-direction: column;
                text-align: center;
            }

            .title-wrapper {
                justify-content: center;
            }
            
            .mascot-area {
                display: none; 
            }
            
            .form-card {
                padding: 25px 20px;
            }
        }

        @media (max-width: 576px) {
            .input-label {
                font-size: 0.9rem;
            }
            
            .review-rating label {
                font-size: 1.8rem;
                gap: 10px;
            }

            .main-title {
                font-size: 1.6rem;
            }
        }
    </style>

    <div class="hero-header" style="position: relative; overflow: hidden;">
        <i class="fas fa-star floating-shape" style="top: 15%; left: 8%; font-size: 60px;"></i>
        <i class="fas fa-heart floating-shape" style="bottom: 20%; right: 15%; font-size: 70px;"></i>
        <i class="fas fa-comment-dots floating-shape" style="top: 20%; right: 40%; font-size: 50px;"></i>

        <div class="header-content">
            <div class="header-text-box">
                <a href="{{ route('dashboard') }}" class="back-btn">
                    <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
                </a>
                <div class="title-wrapper">
                    <div class="assignment-main-icon">
                        <i class="fas fa-pen-fancy"></i>
                    </div>
                    <div>
                        <h5 class="main-title">Share Your Story</h5>
                        <p class="sub-title">Tell us about your happy learning journey!</p>
                    </div>
                </div>
            </div>

            <div class="mascot-area">
                <div class="chat-bubble">
                    <h6 style="color:#23a6d5; font-weight:800; margin-bottom:5px;">Feedback Time! ✍️</h6>
                    <p style="margin:0; font-size:0.9rem; color:#555;">
                        Hello <b>{{ Auth::user()->student_name }}</b>! We can't wait to read your wonderful review.
                    </p>
                </div>
                <img src="{{ asset('student-portal/demo.png') }}" alt="Mascot" style="height: 120px;">
            </div>
        </div>
    </div>

    <div class="main-container">

        <div class="left-section">
            <div class="form-card">
                @if(session('success'))
                    <div class="alert-success-custom">
                        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert-error-custom">
                        <ul style="margin-bottom: 0; padding-left: 20px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <h3 style="color: var(--header-main-title); font-weight:800; margin-bottom:25px; text-align:center;">
                    ✨ Fill Your Story ✨
                </h3>

                <form action="{{ route('student.write-review.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="input-label"><i class="far fa-calendar-alt"></i> Date</label>
                            <input type="date" name="date" class="custom-input" required value="{{ old('date') }}">
                        </div>

                        <div class="col-md-6">
                            <label class="input-label"><i class="fas fa-user-graduate"></i> Student Name</label>
                            <input type="text" name="student_name" class="custom-input"
                                value="{{ Auth::user()->student_name ?? old('student_name') }}" placeholder="Your Full Name" required>
                        </div>

                        <div class="col-12">
                            <label class="input-label"><i class="fas fa-users"></i> Display Name (Parent or Guide)</label>
                            <input type="text" name="name" class="custom-input" value="{{ old('name') }}" placeholder="e.g. Mrs. Smith / Super Mom" required>
                        </div>

                        <div class="col-12">
                            <div class="row g-3">
                                <div class="col-md-8">
                                    <label class="input-label"><i class="fas fa-pencil-alt"></i> Your Experience</label>
                                    <textarea name="contents" class="custom-input" rows="5" placeholder="Type your super cool story here..."
                                        style="resize: none; height: 160px;" required>{{ old('contents') }}</textarea>
                                </div>
                                <div class="col-md-4">
                                    <label class="input-label justify-content-center">Profile Photo</label>
                                    <div class="photo-upload-box" onclick="document.getElementById('profileInput').click()">
                                        <input type="file" name="profile" id="profileInput" hidden accept="image/*"
                                            onchange="previewFile(this, 'profilePrev')">
                                        <img id="profilePrev" class="preview-circle">
                                        <div id="cameraIconProfile">
                                            <i class="fas fa-camera" style="font-size: 2rem; color: #FF9AA2; margin-bottom: 5px;"></i>
                                            <p class="small text-muted mb-0">Upload</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 text-center mt-4">
                            <label class="input-label justify-content-center" style="font-size: 1.2rem;">Rate your Fun! 🎈</label>
                            <div class="review-rating">
                                <input type="radio" name="rating" id="s5" value="5" {{ old('rating') == 5 ? 'checked' : '' }} required><label for="s5"><i class="fas fa-star"></i></label>
                                <input type="radio" name="rating" id="s4" value="4" {{ old('rating') == 4 ? 'checked' : '' }}><label for="s4"><i class="fas fa-star"></i></label>
                                <input type="radio" name="rating" id="s3" value="3" {{ old('rating') == 3 ? 'checked' : '' }}><label for="s3"><i class="fas fa-star"></i></label>
                                <input type="radio" name="rating" id="s2" value="2" {{ old('rating') == 2 ? 'checked' : '' }}><label for="s2"><i class="fas fa-star"></i></label>
                                <input type="radio" name="rating" id="s1" value="1" {{ old('rating') == 1 ? 'checked' : '' }}><label for="s1"><i class="fas fa-star"></i></label>
                            </div>
                        </div>

                        <div class="col-12 mt-3">
                            <label class="input-label"><i class="far fa-image"></i> Activity Photo (Optional)</label>
                            <div class="photo-upload-box" style="padding: 15px;" onclick="document.getElementById('contentInput').click()">
                                <input type="file" name="image_content" id="contentInput" hidden accept="image/*"
                                    onchange="previewFile(this, 'contentPrev')">
                                <div id="uploadTextContent">
                                    <i class="fas fa-cloud-upload-alt" style="font-size: 2rem; color: #B5EAD7;"></i>
                                    <span class="ms-2" style="font-weight: 700; color: #888;">Click to show your work!</span>
                                </div>
                                <img id="contentPrev" class="preview-rect">
                            </div>
                        </div>

                        <div class="col-12">
                            <button type="submit" class="submit-btn">
                                SEND MY STORY <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="right-section">
            <div class="quote-bubble quote-1" style="--rot: 5deg;">
                "Learning is<br>Easy Peasy<br>Lemon Squeezy! 🍋"
            </div>
            <div class="quote-bubble quote-2" style="--rot: -5deg;">
                "My Teacher is<br>a Super Hero! 🦸‍♀️"
            </div>
            <div class="quote-bubble quote-3" style="--rot: 3deg;">
                "Homework? Done!<br>Playtime? Won! 🎮"
            </div>
            <div class="quote-bubble quote-4" style="--rot: -3deg;">
                "Every Day<br>is a New<br>Adventure! 🚀"
            </div>

            <img src="{{ asset('student-portal/peeking-girl.png') }}" onerror="this.style.display='none'" alt="Happy Kid"
                class="mascot-image" style="position: absolute; top: -50px; left: -55px; width: 250px;">
        </div>

    </div>

    <script>
        function previewFile(input, previewId) {
            var file = input.files[0];
            if (file) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    var preview = document.getElementById(previewId);
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                    
                    if(previewId === 'profilePrev') {
                        document.getElementById('cameraIconProfile').style.display = 'none';
                    }
                    if(previewId === 'contentPrev') {
                        document.getElementById('uploadTextContent').style.display = 'none';
                    }
                }
                reader.readAsDataURL(file);
            }
        }
    </script>

@endsection