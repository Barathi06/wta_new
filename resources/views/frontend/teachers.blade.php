@extends('layouts.app')

@section('content')
<style>

/* ### புதிய Modal UI ஸ்டைல்கள் ### */
.teacher-modal-content {
    border-radius: 15px;
    border: none;
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
}

.modal-header {
    position: absolute;
    top: 10px;
    right: 10px;
    z-index: 10;
}

.btn-close-white {
    background-color: rgba(0, 0, 0, 0.3);
    border-radius: 50%;
}

.teacher-modal-img {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    border: 5px solid #fff;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    margin-top: -75px; /* modal-body-க்கு பாதி மேலே இருக்க */
    background-color: #fff;
}

.modal-title {
    color: #343a40;
}

.teacher-details {
    background-color: #fff;
    border-radius: 10px;
    padding: 1.5rem;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.teacher-details hr {
    margin: 1rem 0;
}

.teacher-details strong {
    color: #46bdc6; /* உங்கள் பிராண்ட் நிறம் */
}

</style>
 
    <div data-aos="fade-down">
        <section class="inner-banner text-center" style="--bg-image: url({{ asset('static-banner/page-header.jpg') }});">
            <div class="container" data-aos="fade-in">
                <h1 class="banner-title">ஆசிரியர்களைப் பற்றி</h1>
                <nav aria-label="breadcrumb" style="text-align: -webkit-center;">
                    <ol class="breadcrumb justify-content-center mb-0">
                        <li class="breadcrumb-item"><a href="/">முகப்பு</a></li>
                        <li class="breadcrumb-item active" aria-current="page">ஆசிரியர்களைப் பற்றி
                        </li>
                    </ol>
                </nav>
            </div>
        </section>
    </div>
    
    <div data-aos="fade-right">
        <h2 class="text-center fw-bold unique-heading">உலகத்தமிழ் கல்விக்கழக ஆசிரியர்களைப் பற்றிய அறிமுகம்</h2>
    </div>

    <div class="container py-5">
        <div class="row g-4 justify-content-center">
            <!-- Instructor Card -->
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="card-wrapper" style="background-color: #f8ffff;" data-aos="fade-up"
                    data-aos-anchor-placement="top-bottom">

                    <div class="overlay-container" data-bs-toggle="modal" data-bs-target="#estherModal">
                        <img src="{{ asset('profile/1745643943680c69a775d96.png') }}" alt="Esther Howard"
                            class="instructor-img">
                        <div class="overlay">
                            <i class="fas fa-eye text-white"></i>
                        </div>
                    </div>


                    <div class="card-body text-white bg-theme">
                        <h5 data-bs-toggle="modal" data-bs-target="#estherModal">Esther Howard</h5>
                        <p>Instructors</p>
                    </div>

                </div>
            </div>
            <!-- Instructor Card -->
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="card-wrapper" style="background-color: #f8ffff;" data-aos="fade-up"
                    data-aos-anchor-placement="top-bottom">
                    <div class="overlay-container" data-bs-toggle="modal" data-bs-target="#estherModal">
                        <img src="{{ asset('profile/1745643943680c69a775d96.png') }}" alt="Esther Howard"
                            class="instructor-img">
                        <div class="overlay">
                            <i class="fas fa-eye text-white"></i>
                        </div>
                    </div>


                    <div class="card-body text-white bg-theme">
                        <h5 data-bs-toggle="modal" data-bs-target="#estherModal">Esther Howard</h5>
                        <p>Instructors</p>
                    </div>

                </div>
            </div>
            <!-- Instructor Card -->
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="card-wrapper" style="background-color: #f8ffff;" data-aos="fade-up"
                    data-aos-anchor-placement="top-bottom">
                    <div class="overlay-container" data-bs-toggle="modal" data-bs-target="#estherModal">
                        <img src="{{ asset('profile/1745643943680c69a775d96.png') }}" alt="Esther Howard"
                            class="instructor-img">
                        <div class="overlay">
                            <i class="fas fa-eye text-white"></i>
                        </div>
                    </div>


                    <div class="card-body text-white bg-theme">
                        <h5 data-bs-toggle="modal" data-bs-target="#estherModal">Esther Howard</h5>
                        <p>Instructors</p>
                    </div>

                </div>
            </div>
            <!-- Instructor Card -->
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="card-wrapper" style="background-color: #f8ffff;" data-aos="fade-up"
                    data-aos-anchor-placement="top-bottom">
                    <div class="overlay-container" data-bs-toggle="modal" data-bs-target="#estherModal">
                        <img src="{{ asset('profile/1745643943680c69a775d96.png') }}" alt="Esther Howard"
                            class="instructor-img">
                        <div class="overlay">
                            <i class="fas fa-eye text-white"></i>
                        </div>
                    </div>


                    <div class="card-body text-white bg-theme">
                        <h5 data-bs-toggle="modal" data-bs-target="#estherModal">Esther Howard</h5>
                        <p>Instructors</p>
                    </div>

                </div>
            </div>
            <!-- Instructor Card -->
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="card-wrapper" style="background-color: #f8ffff;" data-aos="fade-up"
                    data-aos-anchor-placement="top-bottom">

                    <div class="overlay-container" data-bs-toggle="modal" data-bs-target="#estherModal">
                        <img src="{{ asset('profile/1745643943680c69a775d96.png') }}" alt="Esther Howard"
                            class="instructor-img">
                        <div class="overlay">
                            <i class="fas fa-eye text-white"></i>
                        </div>
                    </div>


                    <div class="card-body text-white bg-theme">
                        <h5 data-bs-toggle="modal" data-bs-target="#estherModal">Esther Howard</h5>
                        <p>Instructors</p>
                    </div>

                </div>
            </div>
            <!-- Instructor Card -->
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="card-wrapper" style="background-color: #f8ffff;" data-aos="fade-up"
                    data-aos-anchor-placement="top-bottom">
                    <div class="overlay-container" data-bs-toggle="modal" data-bs-target="#estherModal">
                        <img src="{{ asset('profile/1745643943680c69a775d96.png') }}" alt="Esther Howard"
                            class="instructor-img">
                        <div class="overlay">
                            <i class="fas fa-eye text-white"></i>
                        </div>
                    </div>


                    <div class="card-body text-white bg-theme">
                        <h5 data-bs-toggle="modal" data-bs-target="#estherModal">Esther Howard</h5>
                        <p>Instructors</p>
                    </div>

                </div>
            </div>
        </div>
    </div>

     <!-- ஆசிரியர் 3 Modal -->
    <div class="modal fade" id="estherModal" tabindex="-1" aria-labelledby="estherModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
             <div class="modal-content teacher-modal-content">
                <div class="modal-header border-0">
                    <button type="button" class="btn-close btn-close-dark" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img src="{{ asset('profile/1745643943680c69a775d96.png') }}" class="teacher-modal-img mb-4" alt="Robert Fox">
                    <h3 class="modal-title fw-bold" id="estherModalLabel">Esther Howard</h3>
                    <p class="text-muted mb-4">Instructors</p>
                    <div class="teacher-details text-start">
                        <p><strong>Bio:</strong> Esther is a master storyteller who transports children to different worlds with his enchanting tales and vivid imagination.</p>
                        <hr>
                        <div class="d-flex justify-content-around">
                             <div class="text-center">
                                <strong>Experience</strong>
                                <p>10+ years</p>
                             </div>
                             <div class="text-center">
                                <strong>Expertise</strong>
                                <p>Creative Writing, Folklore</p>
                             </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
