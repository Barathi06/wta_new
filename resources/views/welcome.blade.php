@extends('layouts.app')

@section('content')
    <style>
        /* --- வடிவமைப்பு 2: அடர்த்தியான மற்றும் நேர்த்தியான CTA --- */

        .theme-cta-dark {
            /* உங்கள் தீமின் அடர் நீல நிறத்தை பின்னணியாகப் பயன்படுத்துகிறோம் */
            background: var(--dark-blue, #2c3e50);
            border-radius: 12px;

            /* மேலே உங்கள் பிரைமரி நிறத்தில் ஒரு அழகான பார்டர் */
            border-top: 5px solid var(--primary-color, #2ED0D4);

            /* பிரைமரி நிறத்தில் ஒரு மெல்லிய நிழல் */
            box-shadow: 0 10px 25px rgba(46, 208, 212, 0.15);
            transition: all 0.3s ease-in-out;
        }

        .theme-cta-dark:hover {
            transform: translateY(-5px);
        }

        .cta-title-dark-tamil {
            color: rgba(255, 255, 255, 0.8);
            /* அடர் பின்னணியில் மென்மையான வெள்ளை */
            font-family: 'Coiny', cursive;
            font-size: 1.1rem;
            font-weight: 400;
            margin-bottom: 0.5rem;
        }

        .cta-title-dark-english {
            /* முக்கிய தலைப்புக்கு உங்கள் பிரைமரி நிறம் */
            color: var(--primary-color, #2ED0D4);
            font-family: 'Yeseva One', cursive;
            font-size: 1.5rem;
            word-spacing: 5px;
            font-weight: 600;
            margin-bottom: 0;
        }

        /* துள்ளும் அனிமேஷனுக்கான கீஃப்ரேம்கள் */
        @keyframes jumpAnimation {

            0%,
            100% {
                transform: translateY(0);
                /* ஆரம்ப மற்றும் இறுதி நிலையில் சாதாரணமாக இருக்கும் */
                box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
                /* சாதாரண நிழல் */
            }

            50% {
                transform: translateY(-8px);
                /* நடுவில் 8 பிக்சல்கள் மேல்நோக்கித் துள்ளும் */
                box-shadow: 0 12px 24px rgba(0, 0, 0, 0.25);
                /* துள்ளும்போது நிழல் பெரிதாகும் */
            }
        }

        .cta-button-dark {
            /* பொத்தானுக்கு உங்கள் செகண்டரி நிறம், இது அடர் பின்னணியில் nổi bật-ஆக தெரியும் */
            background: var(--secondary-color, #FF8552);
            color: white !important;
            font-size: 1.1rem;
            font-weight: bold;
            padding: 0.8rem 2.5rem;
            border-radius: 50px;
            border: none;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(255, 133, 82, 0.3);

            animation: jumpAnimation 3s infinite ease-in-out;
        }

        .cta-button-dark:hover {
            background: #e67e22;
            /* செகண்டரி நிறத்தின் அடர்த்தியான ஷேடு */
            box-shadow: 0 8px 20px rgba(255, 133, 82, 0.4);
        }
    </style>
    <!--1. Banner Section -->

    <div id="bannerCarousel" class="carousel slide" data-bs-ride="carousel" data-aos="fade-down">

        <!-- Slides -->
        <div class="carousel-inner">
            <!-- Slide 1 -->
            <div class="carousel-item active">
                <img src="banners/1.jpg" class="d-block w-100" alt="Slide 1">
                <div class="carousel-caption bottom-0 d-none d-md-block bg-info fw-semibold p-4 pb-0 rounded d-flex justify-content-center"
                    style="border-radius: 50px 50px 0 0 !important;">
                    <h5 class="text-white fs-5 fw-semibold mb-3">உலகத்தமிழ்க் கல்விக்கழகத்திற்கு நல்வரவு</h5>
                    <p class="text-dark fw-semibold" style="font-size:13px;">'யாதும் ஊரே யாவரும் கேளீர்', 'இனிய உளவாக இன்னாத
                        கூறல்', 'அறம் செய
                        விரும்பு' போன்ற மனித வாழ்வை மேம்படையச் செய்யும் அரிய கருத்துக்களைக் கொண்டது நம் தமிழ்மொழி.
                        இம்மொழியை வளரும் தலைமுறையினருக்குக் கொண்டு செல்வோம். வாரீர்!</p>
                </div>
            </div>

            <div class="carousel-item">
                <img src="banners/1.jpg" class="d-block w-100" alt="Slide 1">
                <div class="carousel-caption bottom-0 d-none d-md-block bg-info fw-semibold p-4 pb-0 rounded d-flex justify-content-center"
                    style="border-radius: 50px 50px 0 0 !important;">
                    <h5 class="text-white fs-5 fw-semibold mb-3">உலகத்தமிழ்க் கல்விக்கழகத்திற்கு நல்வரவு</h5>
                    <p class="text-dark fw-semibold" style="font-size:13px;">'யாதும் ஊரே யாவரும் கேளீர்', 'இனிய உளவாக இன்னாத
                        கூறல்', 'அறம் செய
                        விரும்பு' போன்ற மனித வாழ்வை மேம்படையச் செய்யும் அரிய கருத்துக்களைக் கொண்டது நம் தமிழ்மொழி.
                        இம்மொழியை வளரும் தலைமுறையினருக்குக் கொண்டு செல்வோம். வாரீர்!</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="banners/1.jpg" class="d-block w-100" alt="Slide 1">
                <div class="carousel-caption bottom-0 d-none d-md-block bg-info fw-semibold p-4 pb-0 rounded d-flex justify-content-center"
                    style="border-radius: 50px 50px 0 0 !important;">
                    <h5 class="text-white fs-5 fw-semibold mb-3">உலகத்தமிழ்க் கல்விக்கழகத்திற்கு நல்வரவு</h5>
                    <p class="text-dark fw-semibold" style="font-size:13px;">'யாதும் ஊரே யாவரும் கேளீர்', 'இனிய உளவாக இன்னாத
                        கூறல்', 'அறம் செய
                        விரும்பு' போன்ற மனித வாழ்வை மேம்படையச் செய்யும் அரிய கருத்துக்களைக் கொண்டது நம் தமிழ்மொழி.
                        இம்மொழியை வளரும் தலைமுறையினருக்குக் கொண்டு செல்வோம். வாரீர்!</p>
                </div>
            </div>
        </div>

        <!-- Controls -->
        <button class="carousel-control-prev" type="button" data-bs-target="#bannerCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#bannerCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    <div class="container my-5" data-aos="fade-right">
        <!-- புதிய கிளாஸ் பெயர்: theme-cta-dark -->
        <div class="mx-auto theme-cta-dark shadow-lg px-4 py-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div class="text-start">
                    <h2 class="cta-title-dark-tamil">
                        தமிழ் வகுப்பில் இணைய இங்கு பதிவிடவும்
                    </h2>
                    <h2 class="cta-title-dark-english">
                        For Online Tamil Classes Please Register Here
                    </h2>
                </div>
                <div class="text-end mt-3 mt-md-0">
                    <a href="{{ route('student.register') }}" class="btn cta-button-dark">
                        <span>Register Now <i class="fas fa-arrow-right ms-2"></i></span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!--2. Register Section -->

    {{-- <div class="container my-5" data-aos="fade-right">
        <div class="mx-auto animated-gradient-bg shadow px-4 py-3" style="max-width: 900px;">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div class="text-start">
                    <h2 class="mb-2 text-danger fw-semibold" style="font-family: 'Coiny', cursive; font-size: 1.2rem;">
                        தமிழ் வகுப்பில் இணைய இங்கு பதிவிடவும்
                    </h2>
                    <h2 class="mb-0 text-danger fw-semibold"
                        style="font-family: 'Yeseva One', cursive; font-size: 1.3rem; word-spacing: 6px;">
                        For Online Tamil Classes Please Register Here
                    </h2>
                </div>
                <div class="text-end mt-3 mt-md-0">
                    <a href="#register" class="btn jump-button text-white">
                        Register Now <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div> --}}

    <!--3. About Quick Links contact -->
    <div class="container my-5" style="font-size: 13px">
        <div class="row g-4 text-center">
            <!-- About Card -->
            <div class="col-md-4" data-aos="fade-right">
                <div class="card h-100 border-2 border-danger shadow-sm position-relative">
                    <div class="position-absolute top-0 start-50 translate-middle bg-danger text-white rounded-circle d-flex align-items-center justify-content-center shadow"
                        style="width: 60px; height: 60px;font-size: 1.2rem;">
                        <i class="fas fa-pen"></i>
                    </div>
                    <div class="card-body pt-5 mt-3 mb-5 d-flex flex-column align-items-center">
                        <h5 class="card-title mb-5 fw-bold text-danger">உலகத்தமிழ்க் கல்விக்கழகம்</h5>
                        <div class="dropcap-block mb-5 text-align-center">
                            இனிய தமிழ் கற்போம்.!<br> ணையம் வழி..! <br> ல்லத்தில் இருந்தே...!
                        </div>

                        <a href="#" class="btn btn-outline-dark btn-sm w-100 py-2 m-3">உலகத்தமிழ்க்
                            கல்விக்கழகத்தைப்
                            பற்றி</a>
                        <a href="#" class="btn btn-outline-dark btn-sm w-100 py-2 m-3">உலகத்தமிழ்க் கல்விக்கழக
                            வகுப்பைப் பற்றி</a>
                    </div>
                </div>
            </div>

            <!-- Quick Links Card -->
            <div class="col-md-4" data-aos="fade-up">
                <div class="card h-100 border-2 border-success shadow-sm position-relative ">
                    <div class="position-absolute top-0 start-50 translate-middle bg-success text-white rounded-circle d-flex align-items-center justify-content-center shadow"
                        style="width: 60px; height: 60px;font-size: 1.5rem;">
                        <i class="fas fa-sign-in-alt"></i>
                    </div>
                    <div class="card-body pt-5 mt-3 d-flex flex-column">
                        <h5 class="card-title fw-bold text-success text-center mb-3">விரைவு இணைப்புகள்</h5>
                        <ul class="list-unstyled text-start mx-auto" style="max-width: 300px;">
                            <li class="mb-3 d-flex align-items-center">
                                <img src="ico/ico_stages.png" height="30" class="me-2" alt="கற்றல் நிலைகள்">
                                <a href="" class="custom-link" style="color: rgb(79, 201, 246);">கற்றல் நிலைகள்<br>(
                                    Learning Stages
                                    )</a>
                            </li>
                            <li class="mb-3 d-flex align-items-center">
                                <img src="ico/ico_trial.png" height="30" class="me-2" alt="அறிமுக வகுப்பு">
                                <a href="" class="custom-link" style="color: rgb(245, 111, 24);">கட்டணமில்லா அறிமுக
                                    வகுப்பு<br>(
                                    Free Trial Class )</a>
                            </li>
                            <li class="mb-3 d-flex align-items-center">
                                <img src="ico/ico_student.png" height="30" class="me-2" alt="புதிய பதிவு">
                                <a href="" class="custom-link" style="color: rgb(245, 55, 148);">புதிதாக இணைய<br>(
                                    Class
                                    Registration - Sign Up )</a>
                            </li>
                            <li class="mb-3 d-flex align-items-center">
                                <img src="ico/ico_login.png" height="30" class="me-2" alt="உள்நுழைய">
                                <a href="" class="custom-link" style="color: rgb(83, 123, 196);">உள்நுழைய<br>(
                                    Login )</a>
                            </li>
                            <li class="d-flex align-items-center">
                                <img src="ico/ico_bilingual.png" height="30" class="me-2"
                                    alt="இருமொழிக் கல்வி முத்திரை">
                                <a href="" class="custom-link" style="color: #a43800;">இருமொழிக் கல்வி
                                    முத்திரை<br>( Seal Of
                                    Bi-literacy )</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>


            <!-- Contact Card -->
            <div class="col-md-4" data-aos="fade-left">
                <div class="card h-100 border-2 border-primary shadow-sm position-relative mb-3">
                    <!-- Icon Badge -->
                    <div class="position-absolute top-0 start-50 translate-middle bg-primary text-white rounded-circle d-flex align-items-center justify-content-center shadow"
                        style="width: 60px; height: 60px;font-size: 1rem;">
                        <i class="fas fa-lock fa-lg"></i>
                    </div>

                    <!-- Card Content -->
                    <div class="card-body pt-5 mt-4 d-flex flex-column align-items-center text-center">
                        <h5 class="card-title fw-bold text-primary mb-5">தொடர்பு கொள்ள</h5>

                        <!-- Contact Button -->
                        <button class="btn btn-outline-primary btn-sm w-75 mb-5" data-bs-toggle="modal"
                            data-bs-target="#contactModal">
                            Contact Form
                        </button>

                        <!-- Contact Details -->
                        <div class="small text-center w-100 px-3" style="max-width: 280px;">
                            <p class="mb-2"><i class="fas fa-phone text-success me-2"></i>+91 967-750-7797</p>
                            <p class="mb-2"><i class="fas fa-phone text-secondary me-2"></i>+91 4562-250-182</p>
                            <p class="mb-2"><i class="fas fa-envelope text-danger me-2"></i>kidsnoolagam@gmail.com
                            </p>
                            <p class="mb-5"><i class="fas fa-envelope text-primary me-2"></i>info@noolagam.com</p>

                            <!-- Social Icons -->
                            <div class="d-flex justify-content-center gap-3 mt-3">
                                <i class="fab fa-facebook text-primary fs-5"></i>
                                <i class="fab fa-twitter text-info fs-5"></i>
                                <i class="fab fa-skype text-primary fs-5"></i>
                                <i class="fab fa-youtube text-danger fs-5"></i>
                                <i class="fab fa-instagram text-warning fs-5"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="contactModal" tabindex="-1" aria-labelledby="contactModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="contactModalLabel">தொடர்பு கொள்ள</h5>
                    <button type="button" class="btn-close bg-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2">
                        <input type="text" class="form-control" placeholder="Name">
                    </div>
                    <div class="mb-2">
                        <input type="email" class="form-control" placeholder="Email">
                    </div>
                    <div class="mb-2">
                        <textarea class="form-control" rows="3" placeholder="Comments"></textarea>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="robotCheck">
                        <label class="form-check-label" for="robotCheck">I'm not a robot</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-dark btn-sm">Submit</button>
                </div>
            </form>
        </div>
    </div>

    <!--4. Liveclass Photos -->
    <div data-aos="fade-right">
        <h2 class="unique-heading">உலகத்தமிழ் கல்விக்கழக நேரடி வகுப்புகள்</h2>
    </div>



    <div class="position-relative" style="height: 75vh; overflow: hidden;" data-aos="fade-left">
        <!-- Background Carousel -->
        <div id="backgroundCarousel" class="carousel slide position-absolute top-0 start-0 w-100 h-100 z-n1"
            data-bs-ride="carousel" data-bs-interval="5000" data-bs-pause="false">
            <div class="carousel-inner h-100">
                <div class="carousel-item active h-100">
                    <img src="liveclass_photos/1743494771.jpg" class="d-block w-100 h-100" style="object-fit: cover;"
                        alt="Background 1">
                </div>
                <div class="carousel-item h-100">
                    <img src="liveclass_photos/1743494771.jpg" class="d-block w-100 h-100" style="object-fit: cover;"
                        alt="Background 2">
                </div>
            </div>
            <div class="bg-dark position-absolute top-0 start-0 w-100 h-100 opacity-75"></div>
        </div>

        <!-- Top Center Heading -->

        <!-- Foreground Content -->
        <div class="container py-5 text-dark h-100 d-flex flex-column justify-content-center">
            <div class="row g-4 align-items-center">
                <!-- Left Text -->
                <div class="col-md-6 d-flex align-items-center">
                    <div class="bg-light opacity-75 text-dark p-4 rounded shadow-sm w-100">
                        <p class="mb-0 fw-bold" style="text-align: justify; font-size:13px;">
                            இணையவழி தமிழ் வகுப்பு ஸ்கைப் (SKYPE) என்ற மென்பொருள் வழியாக நடத்தப்படுகின்றது. இது இலவச
                            மென்பொருளாகும்.
                            ஆசிரியர்கள் தமிழ் வகுப்பிற்குரிய நேரத்தில் மாணவனை ஸ்கைப் (SKYPE) வழியாக அழைப்பார்கள். மாணவன்
                            அழைப்பினை ஏற்காத போது தொலைபேசி, கைபேசி வழியிலும் தொடர்பு கொண்டு வகுப்பு நடைபெறும்.
                        </p>
                        <a href="#" class="btn btn-info opacity-75 mt-3">மேலும்..!</a>
                    </div>
                </div>

                <!-- Right Inner Carousel -->
                <div class="col-md-6 position-relative">
                    <div id="imageCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000"
                        data-bs-pause="false">
                        <div class="carousel-inner rounded shadow overflow-hidden position-relative"
                            style="height: 300px;">
                            <div class="carousel-item active h-100">
                                <img src="liveclass_photos/1743494771.jpg" class="d-block w-100 h-100"
                                    style="object-fit: cover;" alt="Slide 1">
                            </div>
                            <div class="carousel-item h-100">
                                <img src="liveclass_photos/1743494771.jpg" class="d-block w-100 h-100"
                                    style="object-fit: cover;" alt="Slide 2">
                            </div>

                            <!-- Bottom-Right Button -->
                            <a href="#"
                                class="btn btn-info position-absolute bottom-0 end-0 m-2 opacity-75">மேலும்..!</a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!--5. Book carousel !-->

    <div data-aos="fade-right">
        <h2 class="unique-heading">புதிய புத்தகங்கள்</h2>
    </div>

    <div class="book-section" data-aos="fade-left">
        <div class="owl-carousel owl-theme">
            <div class="owl-item">
                <div class="card">
                    <div class="img-card">
                        <img src="books/thumb_image/1750310797.jpg" alt="">
                    </div>
                </div>
            </div>
            <div class="owl-item">
                <div class="card">
                    <div class="img-card">
                        <img src="books/thumb_image/1750310797.jpg" alt="">
                    </div>
                </div>
            </div>
            <div class="owl-item">
                <div class="card">
                    <div class="img-card">
                        <img src="books/thumb_image/1750310797.jpg" alt="">
                    </div>
                </div>
            </div>
            <div class="owl-item">
                <div class="card">
                    <div class="img-card">
                        <img src="books/thumb_image/1750310797.jpg" alt="">
                    </div>
                </div>
            </div>
            <div class="owl-item">
                <div class="card">
                    <div class="img-card">
                        <img src="books/thumb_image/1750310797.jpg" alt="">
                    </div>
                </div>
            </div>
            <div class="owl-item">
                <div class="card">
                    <div class="img-card">
                        <img src="books/thumb_image/1750310797.jpg" alt="">
                    </div>
                </div>
            </div>
            <div class="owl-item">
                <div class="card">
                    <div class="img-card">
                        <img src="books/thumb_image/1750310797.jpg" alt="">
                    </div>
                </div>
            </div>
            <div class="owl-item">
                <div class="card">
                    <div class="img-card">
                        <img src="books/thumb_image/1750310797.jpg" alt="">
                    </div>
                </div>
            </div>
            <div class="owl-item">
                <div class="card">
                    <div class="img-card">
                        <img src="books/thumb_image/1750310797.jpg" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--6. Events !-->

    <div data-aos="fade-right">
        <h2 class="unique-heading">நிகழ்வுகள்</h2>
    </div>
   
   <div class="container pb-5">

    <!-- Section Header -->
    <div class="row mb-4 align-items-center">
        <div class="col-md-12 text-md-end">
            <a href="{{ route('events') }}" class="btn btn-info fw-bold">
                மேலும் நிகழ்வுகள் →
            </a>
        </div>
    </div>

    <!-- Event Cards -->
    <div class="row g-4">
        
        <!-- முதல் நிகழ்வு கார்டு -->
        <div class="col-12 col-md-6 col-lg-4 d-flex" data-aos="flip-left">
            <div class="solution_card w-100 position-relative overflow-hidden">
                <div class="hover_color_bubble"></div>
                <div class="p-3">
                    <div class="opacity-75"
                        style="position: absolute; top: 15px; left: 15px; background-color: black; color: white; padding: 5px 10px; border-radius: 10px; text-align: center; line-height: 1.2; z-index: 10;">
                        <div style="font-size: 14px;">March</div>
                        <div style="font-size: 22px; font-weight: bold;">8</div>
                        <div style="font-size: 13px;">2025</div>
                    </div>
                    <div class="text-center mb-3">
                        <img src="events/174445541167fa46f33242b.png" alt="Event Image"
                            class="img-fluid rounded-3" style="width: 100%; max-height: 250px; object-fit: cover;">
                    </div>
                    <div class="solu_description text-center">
                        <p class="fw-medium" style="font-size: 14px; min-height: 60px;">
                            சர்வதேச பெண்கள் தினம் கொண்டாட்டம் - 2025 | International Women's Day Celebration - 2025
                        </p>
                        <button type="button" class="read_more_btn"><a href="{{route('event-details')}}">» மேலும்</a></button>
                    </div>
                </div>
            </div>
        </div>

        <!-- இரண்டாவது நிகழ்வு கார்டு -->
        <div class="col-12 col-md-6 col-lg-4 d-flex" data-aos="flip-left">
             <div class="solution_card w-100 position-relative overflow-hidden">
                <div class="hover_color_bubble"></div>
                <div class="p-3">
                    <div class="opacity-75"
                        style="position: absolute; top: 15px; left: 15px; background-color: black; color: white; padding: 5px 10px; border-radius: 10px; text-align: center; line-height: 1.2; z-index: 10;">
                        <div style="font-size: 14px;">March</div>
                        <div style="font-size: 22px; font-weight: bold;">8</div>
                        <div style="font-size: 13px;">2025</div>
                    </div>
                    <div class="text-center mb-3">
                        <img src="events/174445541167fa46f33242b.png" alt="Event Image"
                            class="img-fluid rounded-3" style="width: 100%; max-height: 250px; object-fit: cover;">
                    </div>
                    <div class="solu_description text-center">
                        <p class="fw-medium" style="font-size: 14px; min-height: 60px;">
                             சர்வதேச பெண்கள் தினம் கொண்டாட்டம் - 2025 | International Women's Day Celebration - 2025
                        </p>
                        <button type="button" class="read_more_btn"><a href="{{route('event-details')}}">» மேலும்</a></button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- மூன்றாவது நிகழ்வு கார்டு -->
        <div class="col-12 col-md-6 col-lg-4 d-flex" data-aos="flip-left">
             <div class="solution_card w-100 position-relative overflow-hidden">
                <div class="hover_color_bubble"></div>
                <div class="p-3">
                    <div class="opacity-75"
                        style="position: absolute; top: 15px; left: 15px; background-color: black; color: white; padding: 5px 10px; border-radius: 10px; text-align: center; line-height: 1.2; z-index: 10;">
                        <div style="font-size: 14px;">March</div>
                        <div style="font-size: 22px; font-weight: bold;">8</div>
                        <div style="font-size: 13px;">2025</div>
                    </div>
                    <div class="text-center mb-3">
                        <img src="events/174445541167fa46f33242b.png" alt="Event Image"
                            class="img-fluid rounded-3" style="width: 100%; max-height: 250px; object-fit: cover;">
                    </div>
                    <div class="solu_description text-center">
                        <p class="fw-medium" style="font-size: 14px; min-height: 60px;">
                           சர்வதேச பெண்கள் தினம் கொண்டாட்டம் - 2025 | International Women's Day Celebration - 2025
                        </p>
                        <button type="button" class="read_more_btn"><a href="{{route('event-details')}}">» மேலும்</a></button>
                    </div>
                </div>
            </div>
        </div>

    </div> <!-- .row -->
</div> <!-- .container -->

    <!--7. Testimonials !-->

    <div data-aos="fade-right">
        <h2 class="unique-heading">நற்சான்றுகள்</h2>
    </div>

    <section class="text-white mb-5" data-aos="fade-left">
        <div class="container text-center">
            <div id="testimonialCarousel" class="carousel slide position-relative" data-bs-ride="carousel"
                data-bs-interval="4000">
                <div class="carousel-inner">

                    <!-- Slide 1 -->
                    <div class="carousel-item active">
                        <div class="row justify-content-center">
                            <!-- Testimonial 1 -->
                            <div class="col-md-5 mx-2 border border-info p-4 rounded mb-4">
                                <div class="fs-1 text-info"><i class="fas fa-quote-right"></i></div>
                                <p class="mt-3 mb-4 text-dark">வணக்கம்..எனது மகன் ஆத்விக் கடந்த அக்டோபரில் இருந்து உலகத்
                                    தமிழ் அகாடமியில் படித்து வருகிறான். இங்குள்ள பாடத்திட்டம் குழந்தையின் மொழிப் புலமைக்கு
                                    ஏற்ப மிக சிறப்பாக உள்ளது...</p>
                                <div class="d-flex align-items-center">
                                    <img src={{ asset('testimonials/profile/174357835867ece4f687101.png') }}
                                        class="rounded-circle border border-info me-3" width="60" height="60"
                                        style="width: 15%">
                                    <h5 class="mb-0 fw-bold">Parent Name</h5>
                                </div>
                            </div>

                            <!-- Testimonial 2 -->
                            <div class="col-md-5 mx-2 border border-info p-4 rounded mb-4">
                                <div class="fs-1 text-info"><i class="fas fa-quote-right"></i></div>
                                <p class="mt-3 mb-4 text-dark">Hi all, My daughters Avanthika and Aarthika started taking
                                    Tamil classes online about six months ago and their Tamil teacher is Ms.Mariammal. My
                                    husband and I are really...</p>
                                <div class="d-flex align-items-center">
                                    <img src={{ asset('testimonials/profile/174357835867ece4f687101.png') }}
                                        class="rounded-circle border border-info me-3" width="60" height="60"
                                        style="width: 15%">
                                    <h5 class="mb-0 fw-bold">Parent Name</h5>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Slide 2 -->
                    <div class="carousel-item">
                        <div class="row justify-content-center">
                            <!-- Testimonial 3 -->
                            <div class="col-md-5 mx-2 border border-info p-4 rounded mb-4">
                                <div class="fs-1 text-info"><i class="fas fa-quote-right"></i></div>
                                <p class="mt-3 mb-4 text-dark">Hi all, My daughters Avanthika and Aarthika started taking
                                    Tamil classes online about six months ago and their Tamil teacher is Ms.Mariammal. My
                                    husband and I are really...</p>
                                <div class="d-flex align-items-center">
                                    <img src={{ asset('testimonials/profile/174357835867ece4f687101.png') }}
                                        class="rounded-circle border border-info me-3 " width="60" height="60"
                                        style="width: 15%">
                                    <h5 class="mb-0 fw-bold">Parent Name</h5>
                                </div>
                            </div>

                            <!-- Testimonial 4 -->
                            <div class="col-md-5 mx-2 border border-info p-4 rounded mb-4">
                                <div class="fs-1 text-info"><i class="fas fa-quote-right"></i></div>
                                <p class="mt-3 mb-4 text-dark">Hi all, My daughters Avanthika and Aarthika started taking
                                    Tamil classes online about six months ago and their Tamil teacher is Ms.Mariammal. My
                                    husband and I are really...</p>
                                <div class="d-flex align-items-center">
                                    <img src="{{ asset('testimonials/profile/174357835867ece4f687101.png') }}"
                                        class="rounded-circle border border-info me-3" width="60" height="60"
                                        style="width: 15%">
                                    <h5 class="mb-0 fw-bold">Parent Name</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Custom Font Awesome Controls -->
                <button class="carousel-control-prev custom-carousel-control position-absolute" type="button"
                    data-bs-target="#testimonialCarousel" data-bs-slide="prev">
                    <span aria-hidden="true"><i class="fas fa-arrow-left"></i></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next custom-carousel-control position-absolute" type="button"
                    data-bs-target="#testimonialCarousel" data-bs-slide="next">
                    <span aria-hidden="true"><i class="fas fa-arrow-right"></i></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
    </section>



    <script>
        const carouselInner = document.getElementById('carouselInner');
        const items = document.querySelectorAll('#carouselInner .carousel-item');
        let currentIndex = 0;

        document.getElementById('nextBtn').addEventListener('click', () => {
            if (currentIndex < items.length - 5) {
                currentIndex++;
                carouselInner.style.transform = `translateX(-${currentIndex * 20}%)`;
            }
        });

        document.getElementById('prevBtn').addEventListener('click', () => {
            if (currentIndex > 0) {
                currentIndex--;
                carouselInner.style.transform = `translateX(-${currentIndex * 20}%)`;
            }
        });
    </script>
    <script>
        $(document).ready(function() {
            var silder = $(".owl-carousel");
            silder.owlCarousel({
                autoplay: true,
                autoplayTimeout: 3000,
                autoplayHoverPause: false,
                items: 1,
                stagePadding: 20,
                center: true,
                nav: false,
                margin: 10,
                dots: true,
                loop: true,
                responsive: {
                    0: {
                        items: 1
                    },
                    480: {
                        items: 2
                    },
                    575: {
                        items: 2
                    },
                    768: {
                        items: 2
                    },
                    991: {
                        items: 3
                    },
                    1200: {
                        items: 6
                    }
                }
            });
        });
    </script>
@endsection
