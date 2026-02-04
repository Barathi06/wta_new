<?php

namespace App\Traits;

use App\Models\Admin\ClassEntry\StudeTimetable;
use App\Models\Admin\ClassEntry\TimetableBook;
use App\Models\Admin\ClassEntry\TimetableSamacheer;
use App\Models\Admin\ClassEntry\TimetableSobl;
use App\Models\Admin\ClassEntry\TimetableStage;
use App\Models\Admin\Student\Student;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Exception;

trait SchedulesClasses
{

    public function autoScheduleNextTwoClasses(Student $student): void
    {

        $existingAssignCount = StudeTimetable::where('student_id', $student->student_id)
            ->where('status', 'assign', 'rescheduled')
            ->count();

        $classesToSchedule = 2 - $existingAssignCount;


        if ($classesToSchedule <= 0) {

            return;
        }

        $lastClass = StudeTimetable::where('student_id', $student->student_id)
            ->orderBy('date', 'desc')
            ->first();

        $startDate = $lastClass
            ? Carbon::parse($lastClass->date, $student->time_zone)->addDay()
            : Carbon::now($student->time_zone);

        $this->scheduleClassesForStudent($student, $startDate, $classesToSchedule);
    }
    public function rescheduleStudentClasses(Student $student): void
    {

        $timetableIdsToDelete = StudeTimetable::where('student_id', $student->student_id)
            ->where('status', 'assign')
            ->pluck('id');

        if ($timetableIdsToDelete->isNotEmpty()) {
            TimetableStage::whereIn('timetable_id', $timetableIdsToDelete)->delete();
            TimetableSamacheer::whereIn('timetable_id', $timetableIdsToDelete)->delete();
            TimetableSobl::whereIn('timetable_id', $timetableIdsToDelete)->delete();
            TimetableBook::whereIn('timetable_id', $timetableIdsToDelete)->delete();
            StudeTimetable::whereIn('id', $timetableIdsToDelete)->delete();
        }
        $lastClass = StudeTimetable::where('student_id', $student->student_id)
            ->orderBy('date', 'desc')
            ->orderBy('start_time', 'desc') 
            ->first();
           

        $startDate = null;
        if ($lastClass && $lastClass->class_type!=='அறிமுக வகுப்பு') {
           $startDate = Carbon::parse($lastClass->date, $student->time_zone)->endOfWeek()->addDay();
        } else {
            $startDate = Carbon::now($student->time_zone);
        }

        $this->scheduleClassesForStudent($student, $startDate, 2);
    }

    public function scheduleClassesForStudent(Student $student, Carbon $startDate, int $maxClassesToSchedule): void
    {  
        // dd($startDate);
        $classDays = $student->class_day;
        if (empty($classDays)) return;

        $totalWeeklyDuration = (int) $student->duration;
        $numberOfClassesPerWeek = count($classDays);

        if ($numberOfClassesPerWeek === 0) return;

        $scheduleDuration = $totalWeeklyDuration / $numberOfClassesPerWeek;
        $allowedDurations = [30, 60];
        if (!in_array($scheduleDuration, $allowedDurations)) {
            $errorMsg = "Schedule could not be updated. The total duration ({$totalWeeklyDuration} mins) is incompatible with the {$numberOfClassesPerWeek} selected day(s).";
            throw new Exception($errorMsg);
        }

        $endDate = $startDate->copy()->addWeeks(4);
        $period = CarbonPeriod::create($startDate, $endDate);


        $scheduledCount = 0;
        foreach ($period as $date) {
            if ($scheduledCount >= $maxClassesToSchedule) break;
            $dayName = $date->format('l');
            if (in_array($dayName, $classDays)) {
                $studentStartTime = Carbon::createFromFormat('Y-m-d h:i A', $date->format('Y-m-d') . ' ' . trim($student->class_time), $student->time_zone);
                // if ($studentStartTime->isPast()) continue;
                $studentEndTime = $studentStartTime->copy()->addMinutes($scheduleDuration);
                $istStartTime = $studentStartTime->copy()->setTimezone('Asia/Kolkata');
                $istEndTime = $studentEndTime->copy()->setTimezone('Asia/Kolkata');

                // dd($studentStartTime);

                StudeTimetable::create([
                    'student_id' => $student->student_id,
                    'date' => $studentStartTime->format('Y-m-d'),
                    'start_time' => $studentStartTime->format('h:i A'),
                    'end_time' => $studentEndTime->format('h:i A'),
                    't_date' => $istStartTime->format('Y-m-d'),
                    't_start_time' => $istStartTime->format('h:i A'),
                    't_end_time' => $istEndTime->format('h:i A'),
                    'teacher_name' => $student->preferred_teacher,
                    'status' => 'assign',
                    'class_type' => null
                ]);
                $scheduledCount++;
            }
        }
    }
}
