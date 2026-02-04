<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\DB;

class StudentTimeSlotIsAvailable implements Rule
{
    protected $studentId;
    protected $startTime;
    protected $ignoreId;

    /**
     * Create a new rule instance.
     *
     * @param int $studentId The ID of the student to check for.
     * @param string $startTime The start time of the class (e.g., '14:30').
     * @param int|null $ignoreId The ID of the timetable entry to ignore (used when updating).
     * @return void
     */
    public function __construct($studentId, $startTime, $ignoreId = null)
    {
        $this->studentId = $studentId;
        $this->startTime = $startTime;
        $this->ignoreId  = $ignoreId;
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute The name of the field being validated (e.g., 't_date' or 'rescheduled_date').
     * @param  mixed  $value The value of the field (the date).
     * @return bool
     */
    public function passes($attribute, $value)
    {
        // If studentId or startTime is missing, we can't validate. Let other rules handle it.
        if (!$this->studentId || !$this->startTime) {
            return true;
        }

        $query = DB::table('stude_timetable')
                    ->where('student_id', $this->studentId)
                    ->where('t_date', $value) // Check the submitted date against the t_date column
                    ->where('t_start_time', $this->startTime);

        // If we are updating a record, we need to ignore it from the check.
        if ($this->ignoreId) {
            $query->where('id', '!=', $this->ignoreId);
        }

        // The rule passes if no record exists with this combination.
        return $query->doesntExist();
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'A class is already scheduled for this student at the selected date and time. Please choose a different slot.';
    }
}