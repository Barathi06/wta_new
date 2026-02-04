@extends('layouts.app')

@section('content')
    <div data-aos="fade-down">
        <section class="inner-banner text-center" style="--bg-image: url({{ asset('static-banner/page-header.jpg') }});">
            <div class="container" data-aos="fade-in">
                <h1 class="banner-title">கல்விக்கழக நிகழ்வுகள்</h1>
                <nav aria-label="breadcrumb" style="text-align: -webkit-center;">
                    <ol class="breadcrumb justify-content-center mb-0">
                        <li class="breadcrumb-item"><a href="/">முகப்பு</a></li>
                        <li class="breadcrumb-item active" aria-current="page">கல்விக்கழக நிகழ்வுகள்</li>
                    </ol>
                </nav>
            </div>
        </section>
    </div>

      
   <div class="container py-5">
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
        <div class="col-12 col-md-6 col-lg-4 d-flex" data-aos="flip-left" >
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
@endsection
