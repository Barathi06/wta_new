@extends('layouts.app')

@section('content')
    <style>
        .highlight-txt {
            color: #FF8552;
            font-weight: 600;
        }

        .btn-outline-custom {
            border: 1px solid #000;
            padding: 6px 14px;
            transition: all 0.3s ease;
        }

        .btn-outline-custom:hover {
            background-color: #2ED0D4;
            color: #fff;
            border-color: #2ED0D4;
        }

        .custom-box {
            background-color: #F8FAFC;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .fee-image-box {
            position: relative;
            overflow: hidden;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .fee-image-box img {
            width: 100%;
            height: auto;
            display: block;
        }

        .fee-image-box .overlay-text {
            position: absolute;
            bottom: 20px;
            left: 20px;
            color: white;
            font-weight: 600;
            background-color: rgba(0, 0, 0, 0.5);
            padding: 10px 14px;
            border-radius: 6px;
        }

        /* --- Fee Calculator Styles --- */
        /* --- New Fee Calculator Styles --- */
.fee-calculator-box {
    background-color: var(--light-gray-bg, #F8FAFC);
    border-radius: 16px;
    padding: 2.5rem;
    margin-top: 3rem;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
    border-top: 4px solid var(--primary-color, #2ED0D4);
    overflow: hidden;
}

.fee-calculator-box .form-label {
    font-weight: 600;
    color: var(--dark-blue, #2c3e50);
    margin-bottom: 0.5rem;
}

.fee-calculator-box .form-control,
.fee-calculator-box .form-select {
    border-radius: 8px;
    border: 1px solid #ddd;
    padding: 0.75rem 1rem;
    font-size: 1rem;
}

.fee-calculator-box .form-control:focus,
.fee-calculator-box .form-select:focus {
    border-color: var(--primary-color, #2ED0D4);
    box-shadow: 0 0 0 3px rgba(46, 208, 212, 0.2);
}

.fee-result-panel {
    background: linear-gradient(135deg, var(--primary-color, #2ED0D4), #2AB0B4);
    color: white;
    border-radius: 12px;
    padding: 2rem;
    text-align: center;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.fee-result-panel .result-label {
    font-size: 1rem;
    font-weight: 400;
    opacity: 0.9;
    letter-spacing: 0.5px;
}

#calculatedAmount {
    font-size: 3rem;
    font-weight: 700;
    line-height: 1.2;
    margin: 0.5rem 0;
}

#currencyName {
    font-size: 1.1rem;
    font-weight: 500;
    opacity: 0.95;
}

#exchangeRateNote {
    font-size: 0.75rem;
    opacity: 0.8;
    margin-top: 1rem;
}
    </style>
    <div data-aos="fade-down">
        <section class="inner-banner text-center" style="--bg-image: url({{ asset('static-banner/page-header.jpg') }});">
            <div class="container" data-aos="fade-in">
                <h1 class="banner-title">இணைய வழி தமிழ் வகுப்பிற்கான கட்டண விபரங்கள்</h1>
                <nav aria-label="breadcrumb" style="text-align: -webkit-center;">
                    <ol class="breadcrumb justify-content-center mb-0">
                        <li class="breadcrumb-item"><a href="/">முகப்பு</a></li>
                        <li class="breadcrumb-item active" aria-current="page">இணைய வழி தமிழ் வகுப்பிற்கான கட்டண விபரங்கள்
                        </li>
                    </ol>
                </nav>
            </div>
        </section>
    </div>

    <div class="container py-5">

        
        <!-- Monthly Fee Section -->
        <div class="text-center mb-3">
            <h4 class="fw-bold" style="color: #2ED0D4;">ஒரு மாதக்கட்டணம் - விபரங்கள்</h4>
            <p class="mt-3 text-muted">
                நேரடி இணையவழி தமிழ் வகுப்பில் பங்கேற்க ஒரு குழந்தையின் <span class="highlight-txt">ஒரு மாதக்கட்டணம் - USD($)
                    50</span> மட்டுமே.
                <br>இந்த தொகையை <a href="#" class="text-decoration-none text-primary fw-semibold">இங்கு
                    செலுத்தவும்</a>.
            </p>
            <div class="p-0 m-0" data-aos="fade-up">
                <a href="#"><img src="{{ asset('images/one-month-fee-button.png') }}" alt="மாதக் கட்டணம்"
                        class="img-fluid" style="max-width: 180px;"></a>
            </div>
        </div>

        <!-- Other Values -->
        <div class="text-center mb-4">
            <h5 class="fw-bold" style="color: #2ED0D4;">பிற கட்டணங்கள் (Other Values)</h5>
            <div class="d-flex flex-wrap justify-content-center gap-2 mt-3">
                @foreach ([10, 20, 30, 60, 90, 100] as $amount)
                    <button class="btn btn-outline-custom">USD($) - {{ $amount }}</button>
                @endforeach
            </div>
        </div>

        <!-- Custom Fee Boxes -->
        <div class="row mt-4 d-flex justify-content-center g-4">
            <div class="col-md-3 col-sm-6" data-aos="fade-right">
                <div class="fee-image-box">
                    <img src="{{ asset('images/usa.jpg') }}" alt="USD Fee">
                    <div class="overlay-text">Fee Customization [In - USD($)]</div>
                </div>
                <div class="text-center mt-2">
                    <a href="#" class="btn btn-dark btn-sm px-4">Click Here to Customize Fee (USD - United States
                        Dollar)</a>
                    </a>
                </div>
            </div>
            <div class="col-md-3 col-sm-6" data-aos="fade-left">
                <div class="fee-image-box">
                    <img src="{{ asset('images/singapore.jpg') }}" alt="SGD Fee">
                    <div class="overlay-text">Fee Customization [In - SGD($)]</div>
                </div>
                <div class="text-center mt-2">
                    <a href="#" class="btn btn-dark btn-sm px-4">Click Here to Customize Fee (SGD - Singapore
                        Dollar)</a>
                    </a>
                </div>
            </div>
        </div>
        <!-- Fee Calculator Section -->
        <!-- Fee Calculator Section (New UI) -->
<div class="fee-calculator-box mb-3" data-aos="fade-up">
    <div class="row g-4 align-items-center">
        <!-- Left Side: Inputs -->
        <div class="col-md-6">
            <h4 class="fw-bold mb-4" style="color: var(--dark-blue, #2c3e50);">கட்டணத்தை கணக்கிடுங்கள்</h4>
            <div class="mb-4">
                <label for="numClasses" class="form-label">வகுப்புகளின் எண்ணிக்கை (1 வகுப்பு/வாரம்):</label>
                <input type="number" class="form-control" id="numClasses" value="1" min="1">
            </div>
            <div>
                <label for="currencySelect" class="form-label">நாணயத்தைத் தேர்ந்தெடுக்கவும்:</label>
                <select class="form-select" id="currencySelect">
                    <option value="USD" selected>USD ($) - United States Dollar</option>
                    <option value="INR">INR (₹) - Indian Rupee</option>
                    <option value="SGD">SGD (S$) - Singapore Dollar</option>
                </select>
            </div>
        </div>

        <!-- Right Side: Result Panel -->
        <div class="col-md-6">
            <div class="fee-result-panel">
                <div class="result-label">மதிப்பிடப்பட்ட கட்டணம்</div>
                <div id="calculatedAmount">$50.00</div>
                <div id="currencyName">United States Dollar</div>
                <small id="exchangeRateNote">(1 USD ≈ 82.5 INR | 1 USD ≈ 1.35 SGD)</small>
            </div>
        </div>
    </div>
</div>

        <!-- Fee Benefits List -->
        <div class="custom-box mt-5" data-aos="fade-right">
            <h5 class="fw-bold text-center mb-3" style="color: #2ED0D4;">இணைய வழி தமிழ் வகுப்பிற்கான கட்டண விவரங்கள்</h5>
            <ul class="list-unstyled">
                <li class="mb-2"><i class="fas fa-check-double me-2 text-info"></i> வாரம் ஒரு வகுப்பு வீடியோ மாதத்திற்கு
                    நான்கு நாள் அல்லது ஐந்து வகுப்புகள் நடை பெறும்.</li>
                <li class="mb-2"><i class="fas fa-check-double me-2 text-info"></i> ஒரு மாணவனுக்கு மாதத்திற்கு <span
                        class="badge bg-info text-white">$50 USD</span> கட்டணம்.</li>
                <li class="mb-2"><i class="fas fa-check-double me-2 text-info"></i> கட்டணவிவரங்கள் அடங்கிய மின்னஞ்சல்
                    மாதத்தின் முதல் வாரத்தில் அனுப்பப்படும்.</li>
            </ul>
        </div>

        <!-- Fee Discount Notes -->
        <div class="mt-4" data-aos="fade-left">
            <h5 class="text-warning fw-bold">கட்டண சலுகை</h5>
            <p class="text-muted mb-1">ஒரே வீட்டில் இரண்டு குழந்தைகள் பங்கேற்பின் அவர்களுக்கு கட்டணத்தில் இருந்து 10% சலுகை
                வழங்கப்படும்.</p>
            <p class="text-muted mb-1">மாணவர்கள் பிற மாணவர்களை அறிமுகப்படுத்தினால் இரண்டு மாதத்திற்கு $10 USD சலுகை
                வழங்கப்படும்.</p>
            <p class="text-muted">Student Referral Discount: $10 USD per Month for 2 Months to both New Student and Existing
                Student.</p>
        </div>

        <!-- Fee Table -->
        <div class="table-responsive mt-5" data-aos="fade-right">
            <table class="table table-bordered text-center align-middle">
                <thead class="table-info">
                    <tr>
                        <th>வ. எண்</th>
                        <th>வகுப்பு வகைகள்</th>
                        <th>மாணவர் வகைகள்</th>
                        <th>மற்ற நாடுகள் (USD)</th>
                        <th>இந்தியா (INR)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>1 வகுப்பு / வாரம்</td>
                        <td>1 மாணவர் / வீடு</td>
                        <td>$50</td>
                        <td>₹2000</td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>1 வகுப்பு / வாரம்</td>
                        <td>2 மாணவர்கள் / வீடு</td>
                        <td>$90</td>
                        <td>₹3600</td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>2 வகுப்புகள் / வாரம்</td>
                        <td>1 மாணவர் / வீடு</td>
                        <td>$90</td>
                        <td>₹3600</td>
                    </tr>
                    <tr>
                        <td>4</td>
                        <td>2 வகுப்புகள் / வாரம்</td>
                        <td>2 மாணவர்கள் / வீடு</td>
                        <td>$180</td>
                        <td>₹7200</td>
                    </tr>
                    <tr>
                        <td>5</td>
                        <td>1 வகுப்புகள் / வாரம்</td>
                        <td>3 மாணவர்கள் / வீடு</td>
                        <td>$135</td>
                        <td>₹5400</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Payment Methods -->
        <div class="custom-box" data-aos="fade-left">
            <h5 class="fw-bold text-center mb-3" style="color: #2ED0D4;">Available Payment Methods</h5>
            <ul class="list-unstyled">
                <li><i class="fas fa-check-double me-2 text-info"></i> PayPal, Credit Card & Online Banking.</li>
                <li><i class="fas fa-check-double me-2 text-info"></i> You can pay the fees in other currencies also.</li>
                <li><i class="fas fa-check-double me-2 text-info"></i> Other currency fees should match the USD amount.</li>
                <li><i class="fas fa-check-double me-2 text-info"></i> For currency rates, check this <a href="#"
                        class="text-decoration-underline">Exchange Calculator</a>.</li>
            </ul>
        </div>
    </div>

    @push('scripts')
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // --- Element References ---
        const numClassesInput = document.getElementById('numClasses');
        const currencySelect = document.getElementById('currencySelect');
        const amountDiv = document.getElementById('calculatedAmount');
        const currencyNameDiv = document.getElementById('currencyName');
        const exchangeNoteDiv = document.getElementById('exchangeRateNote');

        // --- Configuration ---
        // Note: The problem description says "1 வகுப்பு / வாரம்" costs $50/month.
        // So, the base rate is per month, not per class count in a month.
        // If "வகுப்புகளின் எண்ணிக்கை" means number of months, then the logic is correct.
        // Assuming 1 unit of "வகுப்புகளின் எண்ணிக்கை" = 1 month of classes.
        const BASE_RATE_USD = 12.5; // $50 per month (for 1 class/week)

        const EXCHANGE_RATES = {
            USD: 1,
            INR: 82.5,
            SGD: 1.35
        };

        const CURRENCY_DETAILS = {
            USD: { symbol: '$', name: 'United States Dollar' },
            INR: { symbol: '₹', name: 'Indian Rupee' },
            SGD: { symbol: 'S$', name: 'Singapore Dollar' }
        };

        // --- Calculation Function ---
        function calculateAndDisplayFee() {
            const numUnits = parseInt(numClassesInput.value, 10) || 1; // Default to 1 if input is invalid
            const selectedCurrency = currencySelect.value;

            if (numUnits < 1) {
                numClassesInput.value = 1; // Reset to minimum if invalid number
                return;
            }

            // 1. Calculate total in base currency (USD)
            const totalUSD = numUnits * BASE_RATE_USD;

            // 2. Convert to selected currency
            const exchangeRate = EXCHANGE_RATES[selectedCurrency];
            const totalAmount = totalUSD * exchangeRate;

            // 3. Get currency details for display
            const { symbol, name } = CURRENCY_DETAILS[selectedCurrency];

            // 4. Format and display the result
            const formattedAmount = totalAmount.toLocaleString('en-IN', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });

            amountDiv.textContent = `${symbol}${formattedAmount}`;
            currencyNameDiv.textContent = name;
            exchangeNoteDiv.textContent = `(1 USD ≈ ${EXCHANGE_RATES.INR} INR | 1 USD ≈ ${EXCHANGE_RATES.SGD} SGD) மாறக்கூடும்`;
        }

        // --- Event Listeners for Live Calculation ---
        numClassesInput.addEventListener('input', calculateAndDisplayFee);
        currencySelect.addEventListener('change', calculateAndDisplayFee);

        // --- Initial Calculation on Page Load ---
        calculateAndDisplayFee();
    });
</script>
@endpush
@endpush
@endsection
