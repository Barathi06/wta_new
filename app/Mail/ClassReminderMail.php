<?php namespace App\Mail;

    use App\Models\Admin\ClassEntry\StudeTimetable;
    use App\Models\Admin\Student\Student;
    use Illuminate\Bus\Queueable;
    use Illuminate\Mail\Mailable;
    use Illuminate\Mail\Mailables\Content;
    use Illuminate\Mail\Mailables\Envelope;
    use Illuminate\Queue\SerializesModels;

    class ClassReminderMail extends Mailable
    {
        use Queueable, SerializesModels;

        public $timetable;
        public $student;

        /**
         * Create a new message instance.
         *
         * @return void
         */
        public function __construct(StudeTimetable $timetable, Student $student)
        {
            $this->timetable = $timetable;
            $this->student = $student;
        }

        /**
         * Get the message envelope.
         *
         * @return \Illuminate\Mail\Mailables\Envelope
         */
        public function envelope()
        {
            return new Envelope(
                subject: 'Class Reminder', // மின்னஞ்சலின் தலைப்பு
            );
        }

        /**
         * Get the message content definition.
         *
         * @return \Illuminate\Mail\Mailables\Content
         */
        public function content()
        {
            return new Content(
                view: 'emails.class-reminder-mail', // நாம் உருவாக்கும் view
            );
        }
    }