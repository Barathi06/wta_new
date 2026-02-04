{{-- @php
    $currencyString = $student->currency_format ?? '';
    $cleaned = ltrim($currencyString, '-_');
    preg_match('/^[^\w\s]/', $cleaned, $matches);
    $currency = $matches[0] ?? '';
@endphp --}}
@php
    $currencyString = $student->currency_format ?? '';
    preg_match('/^[^\w\s]/u', $currencyString, $matches);
    $currency = $matches[0] ?? '';
@endphp

@include('layouts.partials.add-fee-mail-style') {{-- Optional: put CSS here --}}

<table>
    <tr class="primary-bg">
        <th>
            <img src="{{ asset('logo.png') }}" alt="World Tamil Academy" height="100">
        </th>
        <th colspan="3">
            <a href="https://worldtamilacademy.com" class="link" target="_blank"
                style="color:#003366; text-decoration: none;">
                <h2>
                    Hi Student(s) -
                    <span
                        style="color: #e67e22; font-weight: 700; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
                        {{ $allStudentNames }}
                    </span>
                </h2>
                <h3>Your Tamil Class Fee Reminder</h3>
                <h3>{{ $fee->fee_for_month }} -
                    {{ \Carbon\Carbon::parse($fee->notification_dt)->format('Y') }}</h3>
            </a>
        </th>

        <th>
            <img src="{{ asset('logo2.png') }}" alt="Iru moli kalvi" height="100">

        </th>
    </tr>

    <tr class="highlight-bg">
        <td colspan="2" rowspan="2">
            <div style="font-size: 18px; font-weight: bold;">Total Amount Payable</div>
            <div style="color: #006400; font-size: 36px; font-weight: bold; margin-top: 10px;">
                {{ $currency }}
                {{ $totalPendingAmt ?? '--' }}</div>
        </td>
        <td colspan="3">
            <a href="https://worldtamilacademy.com/fees.php" class="cta-button" target="_blank">Pay
                Now</a>
        </td>
    </tr>

    <tr class="highlight-bg">
        <td><a href="https://worldtamilacademy.com/fees.php" class="link">👉 One Month Fee</a>
        </td>
        <td colspan="2"><a href="https://worldtamilacademy.com/fees.php" class="link">👉
                Customized Fee</a>
        </td>
    </tr>

    <tr style="background-color: #e6faff; font-weight: bold;">
        <td colspan="5"><a href="#" class="link">Billed Details</a></td>
    </tr>

    <tr style="background-color: #f0ffff; font-weight: bold;">
        <td><a href="#" class="link">Month</a></td>
        <td><a href="#" class="link">Due Amount ({{ $currency }})</a></td>
        <td><a href="#" class="link">Details</a></td>
        <td><a href="#" class="link">Status</a></td>
        <td><a href="#" class="link">Paid Amount ({{ $currency }})</a></td>
    </tr>

    @foreach ($filteredFees as $item)
        @php
            $due = ($item->this_month ?? 0) - ($item->paid_amt ?? 0);
            if ($due <= 0) {
                continue;
            }

            $comments = ['Base Fee: ' . $currency . number_format($item->actual_amt, 2)];

            if ($item->extra_fee_amt > 0) {
                $comments[] =
                    'Extra Fee: ' .
                    $currency .
                    number_format($item->extra_fee_amt, 2) .
                    " ({$item->extra_fee_type} - {$item->extra_fee_reason})";
            }

            if ($item->discount_amt > 0) {
                $comments[] =
                    'Discount: ' .
                    $currency .
                    number_format($item->discount_amt, 2) .
                    " ({$item->discount_type} - {$item->discount_reason})";
            }

            $status = ucfirst($item->status);
            $statusColor = $item->status === 'pending' ? '#e74c3c' : '#f39c12'; // red for pending, orange for partially paid
        @endphp

        <tr>
            <td>{{ $item->fee_for_month }}</td>

            <td style="color: #006400; font-weight: bold;">
                {{ $currency }} {{ number_format($due, 2) }}
            </td>

            <td>
                <ul
                    style="list-style-type: disclosure-closed; padding-left: 18px; margin: 0; font-size: 1rem; color: #444; text-align: justify">
                    @foreach ($comments as $line)
                        @php
                            // Extract label, amount and details in parentheses
                            $pattern = '/^(.*?):\s(.*?)\s*(\((.*)\))?$/';
                            preg_match($pattern, $line, $matches);

                            $label = $matches[1] ?? $line;
                            $amount = $matches[2] ?? '';
                            $details = $matches[4] ?? '';
                        @endphp
                        <li>
                            <strong style="padding-left: 5px;">{{ $label }}:</strong> <span
                                style="font-weight: bold;padding-left: 5px;">{{ $amount }}</span>
                            @if ($details)
                                <em style="color: #666;padding-left: 5px;">
                                    ({{ $details }})
                                </em>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </td>

            <td style="color: {{ $statusColor }}; font-weight: bold;">
                {{ $status }}
            </td>

            <td style="font-weight: bold;">
                @if ($item->status === 'partially paid')
                    {{ $currency }} {{ number_format($item->paid_amt ?? 0, 2) }}
                @else
                    --
                @endif
            </td>
        </tr>
    @endforeach




    <!-- You can loop over billed months here dynamically -->

    <tr style="background-color: #ccffff;">
        <td colspan="5">
            <a href="https://worldtamilacademy.com/login.php" class="link" target="_blank">
                🔐 Login to your portal for complete class and payment history
            </a>
        </td>
    </tr>

    <tr>
        <td colspan="5" class="note" style="background-color: #fffbea;">
            <b>Important:</b> After payment, especially if you are a <span
                style="color: #d9534f; font-weight: bold;">new user</span> or using a <span
                style="color: #d9534f; font-weight: bold;">different payment method</span>, please
            reply to this email with your <b>Email ID</b> and <b>Payer Name</b> so we can update
            your account and send confirmation.
        </td>
    </tr>

    <tr style="background-color: #003366; color: white;">
        <td colspan="2">
            <a href="https://worldtamilacademy.com/terms_conditions.php" class="footer-link" target="_blank">Terms &
                Conditions</a>
        </td>
        <td colspan="3">
            <a href="https://worldtamilacademy.com/contact-us.php" class="footer-link" target="_blank">Contact Us</a>
        </td>
    </tr>
</table>
