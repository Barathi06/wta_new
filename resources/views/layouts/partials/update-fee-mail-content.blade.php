@php
    $currencyString = $student->currency_format ?? '';
    preg_match('/^[^\w\s]/u', $currencyString, $matches);
    $currency = $matches[0] ?? '';
@endphp

<style>
    table {
        width: 100% !important;
        font-family: Arial, sans-serif !important;
        font-size: 16px !important;
        border-collapse: collapse !important;
        margin: 0 auto !important;
    }

    th,
    td {
        border: 1px solid #ccc !important;
        padding: 15px !important;
        text-align: center !important;
    }

    h2,
    h3 {
        margin: 5px 0 !important;
    }

    .primary-bg {
        background-color: #00c0c0;
        !important;
    }

    .highlight-bg {
        background-color: #e0ffff !important;
    }

    .cta-button {
        background-color: #00cccc !important;
        color: #ffffff !important;
        font-weight: bold !important;
        padding: 12px 20px !important;
        text-decoration: none !important;
        border-radius: 6px !important;
        display: inline-block !important;
    }

    .cta-button:hover {
        background-color: #009999 !important;
    }

    .link {
        text-decoration: none !important;
        color: #007b8a !important;
    }

    .link:hover {
        text-decoration: underline !important;
    }

    .note {
        font-size: 15px !important;
        line-height: 1.6 !important;
        color: #333 !important;
    }

    .footer-link {
        color: white !important;
        text-decoration: none !important;
    }

    .footer-link:hover {
        text-decoration: underline !important;
    }

    td {
        border: 1px solid green;
    }
</style>

<table width="100%" cellpadding="0" cellspacing="0"
    style="font-family: Arial, sans-serif; font-size: 15px; border-collapse: collapse; max-width: 1500px; margin: auto; border: 1px solid #ddd; box-shadow: 0 0 10px #ccc;">

    <!-- Header -->
    <tr style="background-color: #00c0c0; color: #ffffff;">
        <td colspan="5" style="padding: 20px; text-align: center;">
            <img src="{{ asset('logo.png') }}" alt="Logo" style="height: 60px; vertical-align: middle;">
            <span style="font-size: 24px; font-weight: bold; margin: 15px; vertical-align: middle;"><a class="link"
                    style="color: white !important" href="https://worldtamilacademy.com">World Tamil
                    Academy</a></span>
            <img src="{{ asset('logo2.png') }}" alt="Iru moli kalvi" style="height: 60px; vertical-align: middle;">
        </td>
    </tr>

    <!-- Welcome -->
    <tr>
        <td colspan="5" style="padding: 20px; text-align: center; background-color: #f8ffff;">
            <h2 style="margin: 0; font-size: 22px;">Hi Student(s) -
                <span style="color: #e67e22;">{{ $allStudentNames }}</span>
            </h2>
            <p style="margin: 5px 0 0;">Here is your updated fee information for
                <strong>{{ $fee->fee_for_month }}
                    {{ \Carbon\Carbon::parse($fee->notification_dt)->format('Y') }}</strong>
            </p>
        </td>
    </tr>



    <!-- Amount Summary -->
    <tr>
        <td colspan="2" rowspan="2" style="padding: 25px; background-color: #e8f9f9; text-align: left;">
            <div style="font-size: 18px; font-weight: bold;">Total Amount Payable:</div>
            <div style="color: #006400; font-size: 36px; font-weight: bold; margin-top: 10px;">
                {{ $currency }} {{ $totalPendingAmt ?? '--' }}
            </div>
        </td>
        <td colspan="3" style="background-color: #e8f9f9; text-align: center;">
            <a href="https://worldtamilacademy.com/fees.php" target="_blank"
                style="background-color: #00a6a6; color: #fff; font-size: 16px; font-weight: bold; padding: 12px 24px; text-decoration: none; border-radius: 8px; display: inline-block; margin-top: 20px;">
                💳 Pay Now
            </a>
        </td>
    </tr>

    <!-- Quick Links -->
    <tr style="background-color: #d9f3f3;">
        <td colspan="2" class="link" style="text-align: center; padding: 10px;">
            <a href="https://worldtamilacademy.com/fees.php" target="_blank"
                style="color: #007b8a; text-decoration: none;">👉 One Month Fee</a>
        </td>
        <td colspan="3" class="link" style="text-align: center; padding: 10px;">
            <a href="https://worldtamilacademy.com/fees.php" target="_blank"
                style="color: #007b8a; text-decoration: none;">👉 Customized Fee</a>
        </td>
    </tr>

    <!-- Section Title -->
    <tr style="background-color: #007b8a;">
        <td colspan="5" style="color: #fff; text-align: center; padding: 10px; font-weight: bold;">
            Payment History
        </td>
    </tr>

    <!-- Table Headers -->
    <tr style="background-color: #f0f0f0; font-weight: bold;">
        <td style="padding: 10px;">Payment</td>
        <td style="padding: 10px;">Paid Date</td>
        <td style="padding: 10px;">Transaction ID</td>
        <td colspan="2" style="padding: 10px;">Paid Fee Adjusted For</td>
    </tr>

    @foreach ($paymentHistory as $payment)
        <tr>
            <td>{{ $currency }} {{ number_format($payment->paid_amt, 2) }}</td>
            <td>{{ \Carbon\Carbon::parse($payment->paid_dt)->format('d-m-Y') }}</td>
            <td>{{ $payment->paid_account ?? '--' }}</td>
            <td colspan="2">
                {{ \Carbon\Carbon::parse($payment->notification_dt)->format('F Y') }}
            </td>
        </tr>
    @endforeach




    <!-- History Link -->
    <tr style="background-color: #e6ffff;">
        <td colspan="5" style="padding: 10px;">
            🔐 <a href="https://worldtamilacademy.com/login.php" target="_blank"
                style="color: #007b8a; text-decoration: none;">
                Login to view your complete payment history
            </a>
        </td>
    </tr>

    <!-- Notes -->
    <tr>
        <td colspan="5"
            style="padding: 15px; background-color: #fff8e1; color: #444; font-size: 14px; text-align: justify;">
            <b>Note:</b> If you're a <span style="color: #d9534f;">new user</span> or used a <span
                style="color: #d9534f;">different payment method</span>,
            please reply to this email with your <b>Email ID</b> and <b>Payer Name</b> for proper account update and
            confirmation.
        </td>
    </tr>

    <!-- Footer -->

    <tr style="background-color: #003366; color: white;">
        <td colspan="2">
            <a href="https://worldtamilacademy.com/terms_conditions.php" class="footer-link" target="_blank">📜 Terms &
                Conditions</a>
        </td>
        <td colspan="3">
            <a href="https://worldtamilacademy.com/contact-us.php" class="footer-link" target="_blank">📞 Contact Us</a>
        </td>
    </tr>
</table>
