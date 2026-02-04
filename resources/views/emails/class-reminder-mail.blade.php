<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Class Reminder</title>
    <style>
        /* --- (Your existing CSS styles remain unchanged) --- */
        body {
            font-family: sans-serif;
            color: #333;
            line-height: 1.5;
        }

        .wrapper {
            width: 100%;
            background-color: #f2f4f6;
            padding: 20px;
        }

        .content {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
        }

        .header {
            background-color: #22c55e;
            /* Green background */
            color: #ffffff;
            padding: 20px;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
        }

        .body-content {
            padding: 30px;
        }

        .footer {
            text-align: center;
            padding: 20px;
            font-size: 12px;
            color: #888;
        }

        .panel {
            background-color: #edf2f7;
            border-left: 4px solid #4a5568;
            padding: 15px;
            margin-bottom: 20px;
        }

        hr {
            border: none;
            border-top: 1px solid #e2e8f0;
            margin: 20px 0;
        }

        strong {
            font-weight: bold;
        }
    </style>
</head>

<body>
    @php
    // Define the list of exam-related class types
    $examTypes = ['தேர்வு', 'ஆண்டுத் தேர்வு', 'மாற்றுத் தேர்வு', 'மாற்று ஆண்டுத் தேர்வு'];
    @endphp

    <div class="wrapper">
        <div class="content">
            <!-- Header -->
            <div class="header">
                World Tamil Academy
            </div>

            <!-- Main Body -->
            <div class="body-content">
                {{-- Conditional Header and Intro Text --}}
                @if (in_array($timetable->class_type, $examTypes))
                <h1>Get Ready for Your Exam!</h1>
                <p>Hi {{ $student->student_name }},</p>
                <p>This is a friendly reminder for your upcoming Tamil exam. Please see the details below.</p>
                @else
                <h1>Your Next Learning Adventure Awaits!</h1>
                <p>Hi {{ $student->student_name }},</p>
                <p>Get ready! This is a reminder for your upcoming Tamil class. Your session details are listed below.</p>
                @endif

                <!-- Class Details Table (Common for both) -->
                <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="margin: 20px 0;">
                    <tr>
                        <td style="padding-bottom: 12px;">
                            <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
                                <tr>
                                    <td style="width: 150px; vertical-align: top;"><strong>🗓️ Class Date:</strong></td>
                                    <td style="vertical-align: top;">
                                        {{ \Carbon\Carbon::parse($timetable->date)->format('l, F j, Y') }}
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding-bottom: 12px;">
                            <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
                                <tr>
                                    <td style="width: 150px; vertical-align: top;"><strong>⏰ Class Time:</strong></td>
                                    <td style="vertical-align: top;">
                                        {{ $timetable->start_time }} - {{ $timetable->end_time }} ({{ $student->timezone_abbr ?? 'Your Timezone' }})
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding-bottom: 12px;">
                            <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
                                <tr>
                                    <td style="width: 150px; vertical-align: top;"><strong>🧑‍🏫 Your Teacher:</strong></td>
                                    <td style="vertical-align: top;">{{ $timetable->teacher_name ?? 'N/A' }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
                                <tr>
                                    <td style="width: 150px; vertical-align: top;"><strong>✨ Class Type:</strong></td>
                                    <td style="vertical-align: top;">{{ $timetable->class_type }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>

                <hr>

                {{-- Conditional Content Section --}}
                @if (in_array($timetable->class_type, $examTypes))
                {{-- Content for EXAM classes --}}
                <h2>Exam Syllabus</h2>
                <p>This exam will cover the following topics. Please review them carefully:</p>

                {{-- Syllabus details for exams --}}
                @if ($timetable->stage->isNotEmpty())
                <div class="panel">
                    <strong>Stages Syllabus</strong><br>
                    @foreach ($timetable->stage as $item)
                    - <strong>Stage:</strong> {{ $item->stage_name }} | <strong>Syllabus:</strong> {{ $item->syllabus_name }}<br>
                    @endforeach
                </div>
                @endif
                @if ($timetable->samacheer->isNotEmpty())
                <div class="panel">
                    <strong>Samacheer Syllabus</strong><br>
                    @foreach ($timetable->samacheer as $item)
                    - <strong>Class:</strong> {{ $item->class_name }} | <strong>Subject:</strong> {{ $item->subject_name }} | <strong>Topic:</strong> {{ $item->syllabus_name }}<br>
                    @endforeach
                </div>
                @endif
                @if ($timetable->sobl->isNotEmpty())
                <div class="panel">
                    <strong>SOBL Syllabus</strong><br>
                    @foreach ($timetable->sobl as $item)
                    - <strong>Stage:</strong> {{ $item->stage_name }} | <strong>Syllabus:</strong> {{ $item->syllabus_name }}<br>
                    @endforeach
                </div>
                @endif
                @if ($timetable->book->isNotEmpty())
                <div class="panel">
                    <strong>Library Books</strong><br>
                    @foreach ($timetable->book as $item)
                    - <strong>Type:</strong> {{ $item->type }} | <strong>Book:</strong> {{ $item->book_name }}<br>
                    @endforeach
                </div>
                @endif

                <h2>Tips for Your Exam</h2>
                <p>Here are a few tips to help you prepare:</p>
                <div class="panel">
                    <ul>
                        <li>Review all the topics covered in your recent classes.</li>
                        <li>Make sure you have a quiet place for the exam.</li>
                        <li>Join the class a few minutes early to ensure your connection is stable.</li>
                    </ul>
                </div>

                <p>We believe in you and your hard work. Do your best!</p>
                <p>நல்வாழ்த்துக்கள்! (Good Luck!)<br>
                    The {{ config('app.name') }} Team</p>

                @else
                {{-- Content for REGULAR classes (Original Content) --}}
                <h2>What We'll Be Exploring</h2>
                <p>Here are the exciting topics for this session, shown in full detail:</p>

                {{-- Syllabus details for regular classes --}}
                @if ($timetable->stage->isNotEmpty())
                <div class="panel">
                    <strong>Stages Syllabus</strong><br>
                    @foreach ($timetable->stage as $item)
                    - <strong>Stage:</strong> {{ $item->stage_name }} | <strong>Syllabus:</strong> {{ $item->syllabus_name }}<br>
                    @endforeach
                </div>
                @endif
                @if ($timetable->samacheer->isNotEmpty())
                <div class="panel">
                    <strong>Samacheer Syllabus</strong><br>
                    @foreach ($timetable->samacheer as $item)
                    - <strong>Class:</strong> {{ $item->class_name }} | <strong>Subject:</strong> {{ $item->subject_name }} | <strong>Topic:</strong> {{ $item->syllabus_name }}<br>
                    @endforeach
                </div>
                @endif
                @if ($timetable->sobl->isNotEmpty())
                <div class="panel">
                    <strong>SOBL Syllabus</strong><br>
                    @foreach ($timetable->sobl as $item)
                    - <strong>Stage:</strong> {{ $item->stage_name }} | <strong>Syllabus:</strong> {{ $item->syllabus_name }}<br>
                    @endforeach
                </div>
                @endif
                @if ($timetable->book->isNotEmpty())
                <div class="panel">
                    <strong>Library Books</strong><br>
                    @foreach ($timetable->book as $item)
                    - <strong>Type:</strong> {{ $item->type }} | <strong>Book:</strong> {{ $item->book_name }}<br>
                    @endforeach
                </div>
                @endif

                <p>We're excited to see you there!</p>
                <p>If you have any questions, please ask your parents to contact our support team.</p>
                <p>Happy Learning,<br>
                    The {{ config('app.name') }} Team</p>
                @endif
            </div>

            <!-- Footer -->
            <div class="footer">
                © {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
            </div>
        </div>
    </div>
</body>

</html>