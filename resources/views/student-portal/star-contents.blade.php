@extends('layouts.app')

@section('title', 'Star Contents')

@section('content')

    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, var(--icon-bg-purple) 0%, #f084f2 100%);
            --glass-bg: rgba(255, 255, 255, 0.15);
            --glass-border: rgba(255, 255, 255, 0.3);
            --card-hover-shadow: 0 15px 35px rgba(47, 184, 234, 0.25);
            --text-main: #2c3e50;
            --dark-blue: #1a202c;
            --header-main-title: #FFFFFF; /* White */
            --header-sub-title:  #FFD54F; /* Gold/Yellow */
        }

        .content-grid {
            max-width: 1200px;
            margin: 0px 0px 5rem 10rem;
            padding: 0 20px;
            position: relative;
            z-index: 10;
        }

        .media-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            height: 100%;
            transition: all 0.4s ease;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(0, 0, 0, 0.03);
            cursor: pointer;
        }

        .media-card:hover {
            transform: translateY(-15px);
            box-shadow: var(--card-hover-shadow);
        }

        .thumb-wrapper {
            position: relative;
            padding-top: 60%;
            overflow: hidden;
        }

        .thumb-wrapper img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.5s;
        }

        .media-card:hover .thumb-wrapper img {
            transform: scale(1.1);
        }

        .play-btn {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) scale(0.8);
            width: 55px;
            height: 55px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #23a6d5;
            font-size: 1.2rem;
            opacity: 0;
            transition: 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            box-shadow: 0 0 0 5px rgba(255, 255, 255, 0.3);
        }

        .media-card:hover .play-btn {
            opacity: 1;
            transform: translate(-50%, -50%) scale(1);
        }

        .card-info {
            padding: 22px;
        }

        .type-badge {
            background: #e6f7ff;
            color: #0088cc;
            font-size: 0.7rem;
            font-weight: 800;
            padding: 6px 14px;
            border-radius: 30px;
            display: inline-block;
            margin-bottom: 12px;
            letter-spacing: 0.5px;
        }

        .card-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--text-main);
            line-height: 1.5;
            margin: 0;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        @media (max-width: 992px) {
            .header-content {
                flex-direction: column;
                text-align: center;
            }

            .title-wrapper {
                flex-direction: column;
                gap: 15px;
            }

            .mascot-area {
                display: flex;
                margin-top: 25px;
                align-self: flex-end;
                transform: scale(0.9);
                transform-origin: right bottom;
                margin-right: 10px;
            }

            .chat-bubble {
                max-width: 220px;
                padding: 15px;
                font-size: 0.85rem;
                margin-bottom: 20px;
            }

            .back-btn {
                align-self: center;
            }

            .hero-header {
                border-radius: 0 0 40px 40px;
                padding-bottom: 100px;
            }
        }
    </style>

    <div class="hero-header">
        <i class="fas fa-star floating-shape" style="top: 15%; left: 8%; font-size: 80px;"></i>
        <i class="fas fa-circle floating-shape" style="bottom: 20%; right: 15%; font-size: 40px; animation-delay: 1s;"></i>
        <i class="fas fa-play floating-shape" style="top: 20%; right: 40%; font-size: 50px; animation-delay: 2s;"></i>

        <div class="header-content">
            <div class="header-text-box">
                <a href="{{ route('dashboard') }}" class="back-btn">
                    <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
                </a>
                <div class="title-wrapper">
                    <div class="assignment-main-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <div>
                        <h5 class="main-title">Star Contents</h5>
                        <p class="sub-title">Celebrating our little stars and their amazing talents!</p>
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

    <div class="container-fluid content-grid">
        <div class="row g-4">
            @if(count($starContents) > 0)
                @foreach ($starContents as $content)
                    <div class="col-sm-6 col-md-4 col-lg-3">
                        <div class="media-card" onclick="window.open('{{ $content->youtube_link }}', '_blank')">
                            <div class="thumb-wrapper">
                                <img src="{{ $content->thumbnail }}" alt="{{ $content->name }}">
                                <div class="play-btn">
                                    <i class="fas fa-play"></i>
                                </div>
                            </div>
                            <div class="card-info">
                                <span class="type-badge">VIDEO</span>
                                <h3 class="card-title">{{ $content->name }}</h3>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="col-12 text-center mt-5">
                    <h3>No Star Contents Available Yet! 🌟</h3>
                </div>
            @endif
        </div>
    </div>
@endsection