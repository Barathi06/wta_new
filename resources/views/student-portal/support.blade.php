@extends('layouts.app')

@section('title', 'Student Support')

@section('content')

    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, var(--icon-bg-black) 0%, #3aaeb2 100%);
        }

        .assignment-main-icon {
            color: var(--icon-bg-black);
        }

        .page-wrapper {
            min-height: 85vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            margin-bottom: 5rem;
        }

        .glass-card {
            width: 100%;
            max-width: 1500px;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            border: 2px solid var(--white-color);
            border-radius: 40px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
            display: flex;
            overflow: hidden;
            position: relative;
        }

        .left-form-area {
            flex: 1.2;
            padding: 50px;
            z-index: 2;
        }

        .right-visual-area {
            flex: 1;
            background: linear-gradient(135deg, #e0f7fa 0%, #e8f5e9 100%);
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .right-visual-area::before {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            background: linear-gradient(45deg, var(--color-teal), var(--color-blue));
            border-radius: 50%;
            top: -50px;
            right: -50px;
            opacity: 0.1;
        }

        .page-title {
            font-family: 'Fredoka One', cursive;
            color: var(--dark-blue);
            font-size: 2.2rem;
            margin-bottom: 10px;
            letter-spacing: 1px;
        }

        .page-subtitle {
            color: #7f8c8d;
            font-weight: 600;
            margin-bottom: 30px;
            font-size: 1rem;
        }

        .input-wrapper {
            margin-bottom: 25px;
            position: relative;
        }

        .field-label {
            font-weight: 800;
            color: var(--dark-blue);
            margin-bottom: 10px;
            display: block;
            font-size: 0.95rem;
            margin-left: 5px;
        }

        .styled-input {
            width: 100%;
            background: #F5F7FA;
            border: 2px solid transparent;
            padding: 18px 20px;
            border-radius: 20px;
            font-size: 1rem;
            color: var(--dark-blue);
            font-weight: 700;
            transition: all 0.3s ease;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.02);
        }

        .styled-input:focus {
            background: var(--white-color);
            border-color: var(--color-teal);
            box-shadow: 0 10px 20px rgba(46, 208, 212, 0.15);
            outline: none;
            transform: translateY(-2px);
        }

        .action-btn {
            width: 100%;
            padding: 18px;
            border: none;
            border-radius: 25px;
            background: linear-gradient(90deg, var(--color-teal) 0%, var(--color-blue) 100%);
            color: white;
            font-size: 1.2rem;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 10px 20px rgba(46, 208, 212, 0.3);
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            margin-top: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .action-btn:hover {
            transform: scale(1.02) translateY(-3px);
            box-shadow: 0 15px 30px rgba(46, 208, 212, 0.4);
        }

        .back-nav {
            position: absolute;
            top: 20px;
            left: 20px;
            text-decoration: none;
            color: var(--dark-blue);
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: 8px;
            background: white;
            padding: 10px 20px;
            border-radius: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            z-index: 10;
            transition: 0.3s;
        }

        .back-nav:hover {
            transform: translateX(-5px);
            color: var(--color-teal);
        }

        .mascot-3d {
            max-width: 120%;
            filter: drop-shadow(0 20px 40px rgba(0, 0, 0, 0.15));
            transition: 0.5s;
        }

        .floating-badge {
            position: absolute;
            background: white;
            padding: 12px 20px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            font-weight: 800;
            color: var(--dark-blue);
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 8px;
            animation: float 3s ease-in-out infinite;
        }

        .badge-1 {
            top: 15%;
            left: 10%;
            transform: rotate(-5deg);
            animation-delay: 0s;
        }

        .badge-2 {
            bottom: 5%;
            right: 10%;
            transform: rotate(5deg);
            animation-delay: 1.5s;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0) rotate(var(--r));
            }

            50% {
                transform: translateY(-15px) rotate(var(--r));
            }
        }

        .alert-box {
            background: #d1e7dd;
            color: #0f5132;
            padding: 15px;
            border-radius: 15px;
            margin-bottom: 20px;
            border-left: 5px solid #0f5132;
            font-weight: 600;
        }

        @media (max-width: 992px) {
            .glass-card {
                flex-direction: column-reverse;
                max-width: 500px;
            }

            .right-visual-area {
                height: 250px;
            }

            .mascot-3d {
                max-width: 180px;
            }

            .left-form-area {
                padding: 30px;
            }

            .page-title {
                font-size: 1.8rem;
            }
        }
    </style>

    <div class="hero-header">
        <i class="fas fa-star floating-shape" style="top: 15%; left: 8%; font-size: 80px;"></i>
        <i class="fas fa-circle floating-shape" style="bottom: 20%; right: 15%; font-size: 40px; animation-delay: 1s;"></i>
        <i class="fas fa-square floating-shape" style="top: 20%; right: 40%; font-size: 50px; animation-delay: 2s;"></i>

        <div class="header-content">
            <div class="header-text-box">
                <a href="{{ route('dashboard') }}" class="back-btn">
                    <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
                </a>
                <div class="title-wrapper">
                    <div class="assignment-main-icon">
                        <i class="fas fa-life-ring"></i>
                    </div>
                    <div>
                        <h5 class="main-title">Ask Teacher</h5>
                        <p class="sub-title">Have a doubt? Send us a message!</p>
                    </div>
                </div>
            </div>

            <div class="mascot-area">
                <div class="chat-bubble">
                    <h6 style="color:#23a6d5; font-weight:800; margin-bottom:5px;">Super Star! 🌟</h6>
                    <p style="margin:0; font-size:0.9rem; color:#555;">
                        Wow <b>{{ Auth::user()->student_name ?? 'Friend' }}</b>! Check out these amazing performances!
                    </p>
                </div>
                <img src="{{ asset('student-portal/demo.png') }}" alt="Mascot" class="mascot-image">
            </div>
        </div>
    </div>

    <div class="page-wrapper px-5">
    <div class="glass-card">
        <div class="left-form-area">
            <h1 class="page-title">Hello, {{ Auth::user()->student_name ?? 'Student' }}! 👋</h1>
            <p class="page-subtitle">Got a question? Ask your teacher below!</p>

            @if (session('success'))
                <div class="alert-box">
                    <i class="fas fa-check-circle" style="font-size: 1.2rem;"></i> {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('student.support.store') }}" method="POST">
                @csrf

                <div class="input-wrapper">
                    <label class="field-label">
                        <i class="fas fa-shapes me-2" style="color: #3aaeb2;"></i> Choose Topic
                    </label>
                    <div style="position: relative;">
                        <select name="category" class="styled-input" required style="cursor: pointer; appearance: none;">
                            <option value="" disabled selected>Select a category...</option>
                            <option value="Homework">Homework Help 📚</option>
                            <option value="Exam">Exam Preparation 📝</option>
                            <option value="Technical">Technical Issue 💻</option>
                            <option value="General">General Question 🗣️</option>
                        </select>
                        <i class="fas fa-chevron-down" style="position: absolute; right: 25px; top: 50%; transform: translateY(-50%); color: #94a3b8; pointer-events: none;"></i>
                    </div>
                </div>

                <div class="input-wrapper">
                    <label class="field-label">
                        <i class="fas fa-pencil-alt me-2" style="color: #f59e0b;"></i> Your Message
                    </label>
                    <textarea name="message" class="styled-input" rows="5" placeholder="Hi Teacher! I wanted to ask you about... 🙋"
                        style="resize: none; height: 180px;" required></textarea>
                </div>

                <button type="submit" class="action-btn">
                    Send Message <i class="fas fa-paper-plane"></i>
                </button>
            </form>
        </div>

        <div class="right-visual-area">
            <img src="{{ asset('student-portal/ask-teacher1.png') }}" alt="Mascot" class="mascot-3d" onerror="this.style.display='none'">
        </div>
    </div>
</div>

@endsection
