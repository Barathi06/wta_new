@extends('layouts.app')

@section('content')
   
     <div data-aos="fade-down">
        <section class="inner-banner text-center" style="--bg-image: url({{ asset('static-banner/page-header.jpg') }});">
            <div class="container" data-aos="fade-in">
                <h1 class="banner-title">உலகத்தமிழ்க் கல்விக்கழக நூலகம்</h1>
                <nav aria-label="breadcrumb" style="text-align: -webkit-center;">
                    <ol class="breadcrumb justify-content-center mb-0">
                        <li class="breadcrumb-item"><a href="/">முகப்பு</a></li>
                        <li class="breadcrumb-item active" aria-current="page">உலகத்தமிழ்க் கல்விக்கழக நூலகம்
                        </li>
                    </ol>
                </nav>
            </div>
        </section>
    </div>


    <div class="container-fluid container-library py-4" data-aos="fade-up">
        <div class="mx-auto" style="max-width: 1300px; background-color: #ffffff; box-shadow: 0 0 15px rgba(0,0,0,0.05);">

            <!-- Tabs -->
            <ul class="nav nav-tabs d-flex justify-content-center rounded-top tab-nav-custom" role="tablist">
                <li class="nav-item w-50 text-center" role="presentation">
                    <button class="nav-link active text-center w-100  py-3" id="common-tab" data-bs-toggle="tab"
                        data-bs-target="#commonTab" type="button" role="tab">
                        பொது நூலகம்
                    </button>
                </li>
                <li class="nav-item w-50 text-center" role="presentation">
                    <button class="nav-link text-center w-100 py-3" id="student-tab" data-bs-toggle="tab"
                        data-bs-target="#studentTab" type="button" role="tab">
                        மாணவர் நூலகம்
                    </button>
                </li>
            </ul>


            <div class="tab-content">
                <!-- Common Library -->
                <div class="tab-pane fade show active" id="commonTab" role="tabpanel">
                    <div class="row g-0">
                        <div class="col-md-3 border-end library-sidebar" data-aos="fade-right">
                            <div class="p-3 shadow-sm" style="background-color: #E0FBFB;">
                                <!-- Search Input -->
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">தேடு</label>
                                    <input type="text" class="form-control form-control-sm"
                                        placeholder="புத்தகங்களை தேடுங்கள்...">
                                </div>

                                <!-- Keywords -->
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">முக்கிய சொற்கள்</label>
                                    <input type="text" class="form-control form-control-sm"
                                        placeholder="கதை, பாடல், இலக்கியம்...">
                                </div>

                                <!-- Categories -->
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">பிரிவுகள்</label>
                                    <ul class="list-unstyled d-flex flex-column gap-1">
                                        <li><a href="#" class="filter-link">கதைகள் (98)</a></li>
                                        <li><a href="#" class="filter-link">பாடல்கள் (25)</a></li>
                                        <li><a href="#" class="filter-link">பொது அறிவு (6)</a></li>
                                        <li><a href="#" class="filter-link">உரையாடல் களம் (1)</a></li>
                                        <li><a href="#" class="filter-link">கட்டுரைகள் (26)</a></li>
                                        <li><a href="#" class="filter-link">நாடகங்கள் (1)</a></li>
                                        <li><a href="#" class="filter-link">கலைகள் (5)</a></li>
                                        <li><a href="#" class="filter-link">வாழ்வியல் (3)</a></li>
                                        <li><a href="#" class="filter-link">விளையாட்டுக்கள் (2)</a></li>
                                        <li><a href="#" class="filter-link">மற்றவைகள் (8)</a></li>
                                        <li><a href="#" class="filter-link">துணைப்பாடம் (2)</a></li>
                                        <li><a href="#" class="filter-link">இலக்கணம் (1)</a></li>
                                    </ul>
                                </div>

                                <!-- Authors -->
                                <div class="mb-3">
                                    <label for="authorSelect" class="form-label fw-bold small">நூலாசிரியர்கள்</label>
                                    <select id="authorSelect" class="form-select form-select-sm" multiple
                                        style="height: 120px;">
                                        <option>அ. ஜா.</option>
                                        <option>அழ. வள்ளியப்பா</option>
                                        <option>பாரதியார்</option>
                                        <option>திருவள்ளுவர்</option>
                                        <option>ஔவையார்</option>
                                        <option>மணவை முஸ்தபா</option>
                                    </select>
                                </div>

                                <!-- Publishers -->
                                <div class="mb-3">
                                    <label for="publisherSelect" class="form-label fw-bold small">பிரசுரங்கள்</label>
                                    <select id="publisherSelect" class="form-select form-select-sm" multiple
                                        style="height: 120px;">
                                        <option>உலகத்தமிழ்க் கல்விக்கழகம்</option>
                                        <option>நாட்டுடைமையாக்கப்பட்ட நூல்கள் - புதிய பதிப்பு</option>
                                        <option>கந்தகத் திணை</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-9 p-4" data-aos="fade-left">
                            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
                                <!-- Sample Card -->
                                <div class="col">
                                    <div
                                        class="card h-100 border-0 rounded-4 shadow-sm book-card position-relative overflow-hidden">
                                        <div class="m-3 book-image-wrapper position-relative">
                                            <a href="{{ route('book-detail') }}">
                                                <img src="books/thumb_image/1750310797.jpg"
                                                    class="card-img-top rounded-3 book-thumb w-100" alt="Book Thumbnail">
                                                <div
                                                    class="p-3 book-overlay d-flex flex-column justify-content-center align-items-center text-white text-center px-2">
                                                    <a href="{{ route('book-detail') }}"
                                                        class="btn btn-sm btn-info text-dark">More Details</a>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="card-body text-center" data-aos="fade-up">
                                            <h6 class="fw-bold text-dark text-truncate" data-bs-toggle="tooltip"
                                                title="Common Book 1">
                                                Common Book 1
                                            </h6>
                                            <p class="small text-muted text-truncate" data-bs-toggle="tooltip"
                                                title="By A. Author">
                                                By A. Author
                                            </p>
                                            <div class="d-flex justify-content-center gap-2 mt-2">
                                                <a href="#" class="btn btn-sm btn-outline-danger" title="PDF"><i
                                                        class="fas fa-file-pdf"></i></a>
                                                <a href="#" class="btn btn-sm btn-outline-warning"
                                                    title="PPT"><i class="fas fa-file-powerpoint"></i></a>
                                                <a href="#" class="btn btn-sm btn-outline-success"
                                                    title="Flipbook"><i class="fas fa-book-open"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Sample Card with Long Name -->
                                <div class="col">
                                    <div
                                        class="card h-100 border-0 rounded-4 shadow-sm book-card position-relative overflow-hidden">
                                        <div class="p-3 book-image-wrapper position-relative">
                                            <a href="{{ route('book-detail') }}">
                                                <img src="books/thumb_image/1750310797.jpg"
                                                    class="card-img-top rounded-3 book-thumb w-100" alt="Book Thumbnail">
                                                <div
                                                    class="m-3 book-overlay d-flex flex-column justify-content-center align-items-center text-white text-center px-2">
                                                    <a href="{{ route('book-detail') }}"
                                                        class="btn btn-sm btn-info text-dark">More Details</a>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="card-body text-center" data-aos="fade-up">
                                            <h6 class="fw-bold text-dark text-truncate" data-bs-toggle="tooltip"
                                                title="Common Book 1Common Book 1Common Book 1Common Book 1Common Book 1">
                                                Common Book 1Common Book 1Common Book 1Common Book 1Common Book 1
                                            </h6>
                                            <p class="small text-muted text-truncate" data-bs-toggle="tooltip"
                                                title="By A. AuthorBy A. AuthorBy A. AuthorBy A. Author">
                                                By A. AuthorBy A. AuthorBy A. AuthorBy A. Author
                                            </p>
                                            <div class="d-flex justify-content-center gap-2 mt-2">
                                                <a href="#" class="btn btn-sm btn-outline-danger" title="PDF"><i
                                                        class="fas fa-file-pdf"></i></a>
                                                <a href="#" class="btn btn-sm btn-outline-warning"
                                                    title="PPT"><i class="fas fa-file-powerpoint"></i></a>
                                                <a href="#" class="btn btn-sm btn-outline-success"
                                                    title="Flipbook"><i class="fas fa-book-open"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <!-- Pagination -->
                            <div class="d-flex justify-content-center mt-4">
                                <ul class="pagination pagination-sm mb-0"
                                    style="--bs-pagination-bg: #E0FBFB; --bs-pagination-border-color: #2ED0D4; --bs-pagination-color: #2ED0D4;">
                                    <li class="page-item">
                                        <a class="page-link px-3 py-2" href="#"
                                            style="background-color: #E0FBFB; border: 1px solid #2ED0D4; color: #2ED0D4;">«</a>
                                    </li>
                                    <li class="page-item active">
                                        <a class="page-link px-3 py-2" href="#"
                                            style="background-color: #2ED0D4; border: 1px solid #2ED0D4; color: white;">1</a>
                                    </li>
                                    <li class="page-item">
                                        <a class="page-link px-3 py-2" href="#"
                                            style="background-color: #E0FBFB; border: 1px solid #2ED0D4; color: #2ED0D4;">2</a>
                                    </li>
                                    <li class="page-item">
                                        <a class="page-link px-3 py-2" href="#"
                                            style="background-color: #E0FBFB; border: 1px solid #2ED0D4; color: #2ED0D4;">»</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Student Library -->
                <div class="tab-pane fade show" id="studentTab" role="tabpanel">
                    <div class="row g-0">
                        <div class="col-md-3 border-end library-sidebar" data-aos="fade-right">
                            <div class="p-3 shadow-sm" style="background-color: #E0FBFB;">
                                <!-- Search Input -->
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">தேடு</label>
                                    <input type="text" class="form-control form-control-sm"
                                        placeholder="புத்தகங்களை தேடுங்கள்...">
                                </div>

                                <!-- Keywords -->
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">முக்கிய சொற்கள்</label>
                                    <input type="text" class="form-control form-control-sm"
                                        placeholder="கதை, பாடல், இலக்கியம்...">
                                </div>

                                <!-- Categories -->
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">பிரிவுகள்</label>
                                    <ul class="list-unstyled d-flex flex-column gap-1">
                                        <li><a href="#" class="filter-link">கதைகள் (98)</a></li>
                                        <li><a href="#" class="filter-link">பாடல்கள் (25)</a></li>
                                        <li><a href="#" class="filter-link">பொது அறிவு (6)</a></li>
                                        <li><a href="#" class="filter-link">உரையாடல் களம் (1)</a></li>
                                        <li><a href="#" class="filter-link">கட்டுரைகள் (26)</a></li>
                                        <li><a href="#" class="filter-link">நாடகங்கள் (1)</a></li>
                                        <li><a href="#" class="filter-link">கலைகள் (5)</a></li>
                                        <li><a href="#" class="filter-link">வாழ்வியல் (3)</a></li>
                                        <li><a href="#" class="filter-link">விளையாட்டுக்கள் (2)</a></li>
                                        <li><a href="#" class="filter-link">மற்றவைகள் (8)</a></li>
                                        <li><a href="#" class="filter-link">துணைப்பாடம் (2)</a></li>
                                        <li><a href="#" class="filter-link">இலக்கணம் (1)</a></li>
                                    </ul>
                                </div>

                                <!-- Authors -->
                                <div class="mb-3">
                                    <label for="authorSelect" class="form-label fw-bold small">நூலாசிரியர்கள்</label>
                                    <select id="authorSelect" class="form-select form-select-sm" multiple
                                        style="height: 120px;">
                                        <option>அ. ஜா.</option>
                                        <option>அழ. வள்ளியப்பா</option>
                                        <option>பாரதியார்</option>
                                        <option>திருவள்ளுவர்</option>
                                        <option>ஔவையார்</option>
                                        <option>மணவை முஸ்தபா</option>
                                    </select>
                                </div>

                                <!-- Publishers -->
                                <div class="mb-3">
                                    <label for="publisherSelect" class="form-label fw-bold small">பிரசுரங்கள்</label>
                                    <select id="publisherSelect" class="form-select form-select-sm" multiple
                                        style="height: 120px;">
                                        <option>உலகத்தமிழ்க் கல்விக்கழகம்</option>
                                        <option>நாட்டுடைமையாக்கப்பட்ட நூல்கள் - புதிய பதிப்பு</option>
                                        <option>கந்தகத் திணை</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-9 p-4" data-aos="fade-left">
                            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
                                <!-- Sample Card -->
                                <div class="col">
                                    <div
                                        class="card h-100 border-0 rounded-4 shadow-sm book-card position-relative overflow-hidden">
                                        <div class="m-3 book-image-wrapper position-relative">
                                            <a href="{{ route('book-detail') }}">
                                                <img src="books/thumb_image/1750310797.jpg"
                                                    class="card-img-top rounded-3 book-thumb w-100" alt="Book Thumbnail">
                                                <div
                                                    class="p-3 book-overlay d-flex flex-column justify-content-center align-items-center text-white text-center px-2">
                                                    <a href="{{ route('book-detail') }}"
                                                        class="btn btn-sm btn-info text-dark">More Details</a>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="card-body text-center" data-aos="fade-up">
                                            <h6 class="fw-bold text-dark text-truncate" data-bs-toggle="tooltip"
                                                title="Student Book">
                                                Student Book
                                            </h6>
                                            <p class="small text-muted text-truncate" data-bs-toggle="tooltip"
                                                title="By A. Author">
                                                By A. Author
                                            </p>
                                            <div class="d-flex justify-content-center gap-2 mt-2">
                                                <a href="#" class="btn btn-sm btn-outline-danger" title="PDF"><i
                                                        class="fas fa-file-pdf"></i></a>
                                                <a href="#" class="btn btn-sm btn-outline-warning" title="PPT"><i
                                                        class="fas fa-file-powerpoint"></i></a>
                                                <a href="#" class="btn btn-sm btn-outline-success" title="Flipbook"><i
                                                        class="fas fa-book-open"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Sample Card with Long Name -->
                                <div class="col">
                                    <div
                                        class="card h-100 border-0 rounded-4 shadow-sm book-card position-relative overflow-hidden">
                                        <div class="p-3 book-image-wrapper position-relative">
                                            <a href="{{ route('book-detail') }}">
                                                <img src="books/thumb_image/1750310797.jpg"
                                                    class="card-img-top rounded-3 book-thumb w-100" alt="Book Thumbnail">
                                                <div
                                                    class="m-3 book-overlay d-flex flex-column justify-content-center align-items-center text-white text-center px-2">
                                                    <a href="{{ route('book-detail') }}"
                                                        class="btn btn-sm btn-info text-dark">More Details</a>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="card-body text-center" data-aos="fade-up">
                                            <h6 class="fw-bold text-dark text-truncate" data-bs-toggle="tooltip"
                                                title="Student Book">
                                                Student Book
                                            </h6>
                                            <p class="small text-muted text-truncate" data-bs-toggle="tooltip"
                                                title="By A. Author">
                                                By A. Author
                                            </p>
                                            <div class="d-flex justify-content-center gap-2 mt-2">
                                                <a href="#" class="btn btn-sm btn-outline-danger" title="PDF"><i
                                                        class="fas fa-file-pdf"></i></a>
                                                <a href="#" class="btn btn-sm btn-outline-warning" title="PPT"><i
                                                        class="fas fa-file-powerpoint"></i></a>
                                                <a href="#" class="btn btn-sm btn-outline-success" title="Flipbook"><i
                                                        class="fas fa-book-open"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Pagination -->
                            <div class="d-flex justify-content-center mt-4">
                                <ul class="pagination pagination-sm mb-0"
                                    style="--bs-pagination-bg: #E0FBFB; --bs-pagination-border-color: #2ED0D4; --bs-pagination-color: #2ED0D4;">
                                    <li class="page-item">
                                        <a class="page-link px-3 py-2" href="#"
                                            style="background-color: #E0FBFB; border: 1px solid #2ED0D4; color: #2ED0D4;">«</a>
                                    </li>
                                    <li class="page-item active">
                                        <a class="page-link px-3 py-2" href="#"
                                            style="background-color: #2ED0D4; border: 1px solid #2ED0D4; color: white;">1</a>
                                    </li>
                                    <li class="page-item">
                                        <a class="page-link px-3 py-2" href="#"
                                            style="background-color: #E0FBFB; border: 1px solid #2ED0D4; color: #2ED0D4;">2</a>
                                    </li>
                                    <li class="page-item">
                                        <a class="page-link px-3 py-2" href="#"
                                            style="background-color: #E0FBFB; border: 1px solid #2ED0D4; color: #2ED0D4;">»</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
    </script>
@endsection
