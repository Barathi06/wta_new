@extends('layouts.app')

@section('content')
    <div data-aos="fade-down">
        <section class="inner-banner text-center" style="--bg-image: url({{ asset('static-banner/page-header.jpg') }});">
            <div class="container" data-aos="fade-in">
                <h1 class="banner-title">புதிய இணையவழி தமிழ் வகுப்பிற்கான பதிவு</h1>
                <nav aria-label="breadcrumb" style="text-align: -webkit-center;">
                    <ol class="breadcrumb justify-content-center mb-0">
                        <li class="breadcrumb-item"><a href="/">முகப்பு</a></li>
                        <li class="breadcrumb-item active" aria-current="page">புதிய இணையவழி தமிழ் வகுப்பிற்கான பதிவு
                        </li>
                    </ol>
                </nav>
            </div>
        </section>
    </div>

    <div class="container py-5">

        <div class="row">
            <!-- Tamil -->
            <div class="col-md-6 mb-4 d-flex align-items-stretch" data-aos="fade-right">
                <div class="intro-box w-100 p-4 shadow rounded-4 tamil-text">
                    <p><i class="fas fa-broadcast-tower me-2"></i> இணையத்தில் இணைந்து!</p>
                    <p><i class="fas fa-book me-2"></i> இனிய தமிழ் கற்போம்.!</p>
                    <p><i class="fas fa-home me-2"></i> இணையம் வழி..! இல்லத்தில் இருந்தே...!</p>
                    <p><i class="fas fa-globe me-2"></i> இணையம் வழியாக...! உலகம் முழுவதிலும் உள்ள தமிழ் குழந்தைகளுக்கும்
                        ஆர்வலர்களுக்கும் தமிழ் மொழியைத்
                        திறம்பட கொண்டு செல்வதே உலகத்தமிழ்க் கல்விக்கழகத்தின் நோக்கமாகும்.</p>
                    <button type="button" class="btn btn-outline-info text-dark fw-bold" data-bs-toggle="modal"
                        data-bs-target="#tamilModal">
                        <i class="fas fa-book-open me-1"></i> மேலும் அறிய
                    </button>
                </div>
            </div>

            <!-- English -->
            <div class="col-md-6 mb-4 d-flex align-items-stretch" data-aos="fade-left">
                <div class="intro-box w-100 p-4 shadow rounded-4 english-text">
                    <p><i class="fas fa-broadcast-tower me-2"></i> Connect Online!</p>
                    <p><i class="fas fa-book me-2"></i> Let’s Learn Tamil!</p>
                    <p><i class="fas fa-home me-2"></i> Let’s Learn from Home!</p>
                    <p><i class="fas fa-globe me-2"></i> Through the internet...! The goal of the World Tamil Education
                        Academy is to effectively bring the
                        Tamil language to Tamil children and enthusiasts all around the world.</p>
                    <button type="button" class="btn btn-outline-info text-dark fw-bold" data-bs-toggle="modal"
                        data-bs-target="#englishModal">
                        <i class="fas fa-book-open me-1"></i> Learn More
                    </button>
                </div>
            </div>
        </div>
        <div class="form-card" data-aos="fade-up">
            <h4 class="text-center mb-5 text-info"><i class="fas fa-child me-2"></i> குழந்தை பதிவு படிவம்</h4>

            @if (session('success'))
                <div class="alert alert-success text-center">{{ session('success') }}</div>
            @endif

            <form action="{{ url('/student-register') }}" method="POST">
                @csrf

                {{-- Student Name --}}
                <div class="mb-3">

                    <label class="form-label"><i class="fas fa-user me-2 text-info"></i> குழந்தையின் பெயர் (Student's Name)
                        *</label>
                    <input type="text" name="student_name"
                        class="form-control @error('student_name') is-invalid @enderror" value="{{ old('student_name') }}">
                    @error('student_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Student Age --}}
                <div class="mb-3">
                    <label class="form-label"><i class="fas fa-birthday-cake me-2 text-info"></i> குழந்தையின் வயது
                        (Student's Age) *</label>
                    <input type="number" name="student_age" class="form-control @error('student_age') is-invalid @enderror"
                        value="{{ old('student_age') }}">
                    @error('student_age')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Parent Name --}}
                <div class="mb-3">
                    <label class="form-label"><i class="fas fa-user-tie me-2 text-info"></i> பெற்றோர் பெயர் (Parent's Name)
                        *</label>
                    <input type="text" name="parent_name" class="form-control @error('parent_name') is-invalid @enderror"
                        value="{{ old('parent_name') }}">
                    @error('parent_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Email --}}
                <div class="mb-3">
                    <label class="form-label"><i class="fas fa-envelope me-2 text-info"></i> மின்னஞ்சல் முகவரி (E-Mail ID)
                        *</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email') }}">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- MS Teams Account --}}
                <div class="mb-3">
                    <label class="form-label"><i class="fas fa-check-circle me-2 text-info"></i> Do You Have MS Teams
                        Account? *</label>
                    <select name="has_ms_teams_account" id="hasMsTeamsAccount"
                        class="form-select @error('has_ms_teams_account') is-invalid @enderror">
                        <option value="">Select</option>
                        <option value="1" {{ old('has_ms_teams_account') == '1' ? 'selected' : '' }}>Yes</option>
                        <option value="0" {{ old('has_ms_teams_account') == '0' ? 'selected' : '' }}>No</option>
                    </select>
                    @error('has_ms_teams_account')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- MS Teams Email --}}
                <div class="mb-3" id="teamsEmailBox" style="display: none;">
                    <label class="form-label"><i class="fas fa-at me-2 text-info"></i> Enter Your MS Teams Email</label>
                    <input type="email" name="ms_teams_email"
                        class="form-control @error('ms_teams_email') is-invalid @enderror" placeholder="example@domain.com"
                        value="{{ old('ms_teams_email') }}">
                    @error('ms_teams_email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- WhatsApp Number --}}
                <div class="mb-3">
                    <label class="form-label"><i class="fas fa-comment-dots me-2 text-info"></i> Whatsapp Number (Without
                        Country Code) *</label>
                    <input type="text" name="whatsapp_number"
                        class="form-control @error('whatsapp_number') is-invalid @enderror"
                        value="{{ old('whatsapp_number') }}">
                    @error('whatsapp_number')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Mobile Number --}}
                <div class="mb-3">
                    <label class="form-label"><i class="fas fa-phone me-2 text-info"></i> தொலைபேசி எண் (Mobile Number
                        without Country Code) *</label>
                    <input type="text" name="mobile_number"
                        class="form-control @error('mobile_number') is-invalid @enderror"
                        value="{{ old('mobile_number') }}">
                    @error('mobile_number')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Country and Timezone --}}
                <div class="row">
                    <div class="col-md-4 col-sm-4 mb-3">
                        <label class="form-label"><i class="fas fa-flag me-2 text-info"></i> Country <span
                                class="text-danger">*</span></label>
                        @php
                            $selectedCountry = old('country');
                        @endphp
                        <select id="countryDropdown" class="form-select @error('country') is-invalid @enderror"
                            name="country">
                            <option value="">Select Country</option>
                            @foreach ($countryWithCode as $country => $callingCode)
                                @php
                                    $optionValue = "$country ($callingCode)";
                                @endphp
                                <option value="{{ $optionValue }}"
                                    data-timezones="{{ json_encode($countryTimezones[$country] ?? []) }}"
                                    {{ $selectedCountry == $optionValue ? 'selected' : '' }}>
                                    {{ $optionValue }}
                                </option>
                            @endforeach
                        </select>
                        @error('country')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4 col-sm-4 mb-3">
                        <label class="form-label"><i class="fas fa-clock me-2 text-info"></i> Time Zone <span
                                class="text-danger">*</span></label>
                        <select id="timezoneDropdown" name="time_zone"
                            class="form-select @error('time_zone') is-invalid @enderror">
                            <option value="">Select Timezone</option>
                            {{-- JavaScript மூலம் நிரப்பப்படும் --}}
                        </select>
                        @error('time_zone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- **விடுபட்ட மற்றும் இப்போது சேர்க்கப்பட்ட பகுதி இதுதான்** --}}
                    <div class="col-md-4 col-sm-4 mb-3">
                        <label class="form-label"><i class="fas fa-tag me-2 text-info"></i> Time Zone Abbreviation</label>
                        <input type="text" id="timezoneAbbr" class="form-control" name="timezone_abbr"
                            value="{{ old('timezone_abbr', '') }}" readonly>
                    </div>
                </div>

                {{-- Class Day and Time --}}
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label"><i class="fas fa-calendar-alt me-2 text-info"></i> Class Day</label>
                        <select id="classDay" name="class_day"
                            class="form-select @error('class_day') is-invalid @enderror">
                            <option value="">Select Day</option>
                            @foreach (['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $day)
                                <option value="{{ $day }}" {{ old('class_day') == $day ? 'selected' : '' }}>
                                    {{ $day }}</option>
                            @endforeach
                        </select>
                        @error('class_day')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                   <div class="col-md-6 mb-3">
    <label class="form-label"><i class="fas fa-clock me-2 text-info"></i> Class Time</label>
    {{-- ஒரு சாதாரண text input ஆக மாற்றவும் --}}
    <input type="text" id="classTimePicker" name="class_time"
           class="form-control @error('class_time') is-invalid @enderror" 
           value="{{ old('class_time') }}"
           placeholder="Select Class Time" readonly>
    @error('class_time')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-info px-5 py-2 mt-3">Register</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tamil Modal -->
    <div class="modal fade" id="tamilModal" tabindex="-1" aria-labelledby="tamilModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title text-white" id="tamilModalLabel"> <i class="fas fa-book-open me-1"></i> மேலும்
                        அறிய</h5>
                    <button type="button" class="btn-close bg-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body" style="line-height: 1.8; ">
                    <p>உலகத்தமிழ்க் கல்விக்கழகம் MS Teams மென்பொருளை பயன்படுத்தி உலகம் முழுவதிலும் உள்ள மாணவர்களுக்கு ஒரே
                        மாணவருக்கான தமிழ் வகுப்புகளை நடத்துகிறது.</p>

                    <p>வகுப்புகள் பேசுதல், எழுதுதல், வாசித்தல் ஆகிய மொழியின் அடிப்படைத் திறன்களில் கவனம் செலுத்துகின்றன.
                        குழந்தைகளின் பன்மொழி சூழலை மதித்து, அவர்களுக்கு ஏற்றவாறு வகுப்புகள் அமைக்கப்படுகின்றன.</p>

                    <h6 class="mt-3">கற்பித்தல் முறை:</h6>
                    <ul>
                        <li>வாரம் ஒரு வகுப்பு, பெற்றோர் தேர்வு செய்த நாளில்</li>
                        <li>ஒவ்வொரு வகுப்பும் 50 நிமிடங்கள், மூன்று பகுதிகளாக:
                            <ul>
                                <li>10 நிமிடங்கள் – உற்சாகப்படுத்தல், வீட்டுப்பாடங்களைச் சரிபார்த்தல், முந்தைய பாடத்தை
                                    மீள்பார்வை</li>
                                <li>30 நிமிடங்கள் – புதிய பாடம், வாசித்தல், எழுதுதல், கேள்வி-பதில்</li>
                                <li>10 நிமிடங்கள் – கதைகள், பாடல்கள், பழமொழிகள், விடுகதைகள், வாழ்வியல் கற்றல்</li>
                            </ul>
                        </li>
                    </ul>

                    <h6 class="mt-3">பாடத்திட்டம்:</h6>
                    <p>மழலைக் கல்வி முதல் ஏழாம் நிலை வரை எளிய எட்டு நிலைகளாக வகுக்கப்பட்டுள்ளது. தமிழ்நாட்டின் சமச்சீர்
                        மற்றும் அயலகத் தமிழ் பாடத்திட்டங்கள் வழங்கப்படும். பயன்பாட்டு கருவிகள்:</p>
                    <ul>
                        <li>காணொளிப் பாடங்கள்</li>
                        <li>படக்காட்சி கற்பிப்பு கருவிகள்</li>
                        <li>பணித்தாள்கள்</li>
                        <li>அச்சுப்பிரதிகள்</li>
                        <li>இணையவழி தேர்வுகள்</li>
                    </ul>

                    <h6 class="mt-3">சிறப்பு நிகழ்வுகள்:</h6>
                    <p>கல்லூரிப் பேராசிரியர்கள் வழியிலான சிறப்பு வகுப்புகள், மாத/ஆண்டு தேர்வுகள், சான்றிதழ்கள் வழங்கப்படும்.
                    </p>

                    <h6 class="mt-3">கட்டண விபரங்கள்:</h6>
                    <p>மாதத்திற்கு $50 USD. ஒரே வீட்டில் 2 குழந்தைகள் சேரும் போது அல்லது வாரத்திற்கு 2 வகுப்புகள் எடுத்தால்
                        16% விலக்கு. பரிந்துரை செய்யும் மாணவருக்கும் புதிய மாணவருக்கும் 2 மாதங்களுக்கு $10 USD சலுகை
                        வழங்கப்படும்.</p>
                </div>

            </div>
        </div>
    </div>


    <!-- English Modal -->
    <div class="modal fade" id="englishModal" tabindex="-1" aria-labelledby="englishModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title text-white" id="englishModalLabel"> <i class="fas fa-book-open me-1"></i>
                        Learn More </h5>
                    <button type="button" class="btn-close bg-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body" style="line-height: 1.8;">
                    <p>The World Tamil Education Academy uses MS Teams to conduct one-on-one Tamil classes for students
                        around the globe.</p>
                    <p>Classes focus on basic language skills—speaking, writing, and reading—tailored to young learners,
                        respecting their multilingual backgrounds.</p>

                    <h6 class="mt-3">Teaching Methodology:</h6>
                    <ul>
                        <li>One class per week, chosen day</li>
                        <li>50 minutes per session split into 3 phases:
                            <ul>
                                <li>10 mins – Motivation, homework review, revision</li>
                                <li>30 mins – New lesson, reading, writing, Q&A</li>
                                <li>10 mins – Stories, songs, riddles, proverbs, values</li>
                            </ul>
                        </li>
                    </ul>

                    <h6 class="mt-3">Curriculum:</h6>
                    <p>8 simple levels from Mazhalai (Pre-K) to 7th grade. Samacheer (Tamil Nadu) and Foreign Tamil
                        curriculums are supported. Supporting tools include:</p>
                    <ul>
                        <li>Video Lessons</li>
                        <li>Teaching Tools</li>
                        <li>Worksheets</li>
                        <li>Printables</li>
                        <li>Online Quizzes</li>
                    </ul>

                    <h6 class="mt-3">Special Events:</h6>
                    <p>Classes are enhanced with special guest lectures, monthly/annual exams, and certificate distribution.
                    </p>

                    <h6 class="mt-3">Fees:</h6>
                    <p>$50 USD/month. 16% discount for 2 kids in same home or 2 sessions/week. Referrals get $10 USD/month
                        off for 2 months for both students.</p>
                </div>
            </div>
        </div>
    </div>



    {{-- JS to show/hide Teams Email --}}
    <script>
        function toggleMSTeamsEmailField() {
            const selected = document.getElementById('hasMsTeamsAccount').value;
            document.getElementById('teamsEmailBox').style.display = selected === "1" ? "block" : "none";
        }
        document.getElementById('hasMsTeamsAccount').addEventListener('change', toggleMSTeamsEmailField);
        window.addEventListener('DOMContentLoaded', toggleMSTeamsEmailField);
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const countryDropdown = document.getElementById('countryDropdown');
            const timezoneDropdown = document.getElementById('timezoneDropdown');
            const timezoneAbbrField = document.getElementById('timezoneAbbr');

            const oldOrStudentTimezone = @json(old('time_zone'));

            function updateTimezoneAbbreviation(tz) {
                if (tz) {
                    try {
                        const now = new Date();
                        const formatter = new Intl.DateTimeFormat('en-US', {
                            timeZone: tz,
                            timeZoneName: 'short'
                        });
                        const parts = formatter.formatToParts(now);
                        const abbr = parts.find(part => part.type === 'timeZoneName')?.value || '';
                        timezoneAbbrField.value = abbr;
                    } catch (e) {
                        console.error('Invalid timezone selected:', tz);
                        timezoneAbbrField.value = '';
                    }
                } else {
                    timezoneAbbrField.value = '';
                }
            }

            function populateTimezoneDropdown() {
                const selectedOption = countryDropdown.options[countryDropdown.selectedIndex];
                const timezonesData = selectedOption.getAttribute('data-timezones');
                timezoneDropdown.innerHTML = '<option value="">Select Timezone</option>';

                if (timezonesData) {
                    const timezones = JSON.parse(timezonesData);

                    if (Array.isArray(timezones)) {
                        timezones.forEach(function(timezone) {
                            const option = document.createElement('option');
                            option.value = timezone['zone'];
                            option.textContent = timezone['label'] + ' (' + timezone['offset'] + ')';
                            timezoneDropdown.appendChild(option);
                        });
                    } else {
                        for (const key in timezones) {
                            if (timezones.hasOwnProperty(key)) {
                                const timezone = timezones[key];
                                if (timezone && timezone['zone'] && timezone['label']) {
                                    const option = document.createElement('option');
                                    option.value = timezone['zone'];
                                    option.textContent = timezone['label'] + ' (' + timezone['offset'] + ')';
                                    timezoneDropdown.appendChild(option);
                                }
                            }
                        }
                    }

                    if (oldOrStudentTimezone) {
                        timezoneDropdown.value = oldOrStudentTimezone;
                        updateTimezoneAbbreviation(oldOrStudentTimezone);
                    } else {
                        timezoneAbbrField.value = '';
                    }
                }
            }

            timezoneDropdown.addEventListener('change', function() {
                updateTimezoneAbbreviation(this.value);
            });

            countryDropdown.addEventListener('change', populateTimezoneDropdown);

            // Auto-populate on page load
            if (countryDropdown.value) {
                populateTimezoneDropdown();
            }
        });
    </script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        flatpickr("#classTimePicker", {
            enableTime: true,       
            noCalendar: true,       
            dateFormat: "h:i K",    
            time_24hr: false,       
            minuteIncrement: 30   
        });
    });
</script>
@endsection
