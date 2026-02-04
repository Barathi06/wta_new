<?php

namespace App\Imports;

use App\Models\Admin\Quiz;
use App\Models\Admin\LearningCategory\OurSyllabus;
use App\Models\Admin\LearningCategory\SamacheerSyllabus;
use App\Models\Admin\LearningCategory\SoblSyllabus;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows; // வெற்று வரிகளைத் தானாகத் தவிர்க்க இதைச் சேர்க்கவும்

class QuizzesImport implements ToModel, WithHeadingRow, WithValidation, SkipsEmptyRows
{
    // தற்காலிக சேமிப்பகம் (Cache)
    private static $quizzes = [];
    private $mediaTempPath;

    public function __construct($mediaTempPath = null)
    {
        $this->mediaTempPath = $mediaTempPath;
        // ஒவ்வொரு புதிய இறக்குமதியின் போதும் தற்காலிக சேமிப்பை அழிக்கவும்
        self::$quizzes = [];
        Log::info('======== NEW QUIZ IMPORT STARTED ========');
    }

    public function model(array $row)
    {
        // ======================= தீர்வு 2: வெற்று செல்களைச் சரிபார்த்தல் =======================
        // quiz_title காலியாக அல்லது வெள்ளை இடைவெளியாக இருந்தால், இந்த வரிசையைத் தவிர்க்கவும்.
        if (empty(trim($row['quiz_title']))) {
            Log::warning('SKIPPING ROW: quiz_title is empty.');
            return null; // இந்த வரிசையை செயலாக்குவதை நிறுத்து
        }

        Log::info('Processing row data: ' . json_encode($row));

        $quizTitle = trim($row['quiz_title']);
        $category = trim($row['category']);
        $syllabusName = trim($row['syllabus_name']);

        // ======================= தீர்வு 1: தனித்துவமான தற்காலிக சேமிப்பு விசை =======================
        // வகை, பாடத்திட்டம் மற்றும் தலைப்பு ஆகியவற்றைப் பயன்படுத்தி ஒரு தனித்துவமான விசையை உருவாக்கவும்
        $cacheKey = "{$category}-{$syllabusName}-{$quizTitle}";

        try {
            // தற்காலிக சேமிப்பில் வினாடி வினா இல்லை என்றால் மட்டும் அதைத் தேடவும் அல்லது உருவாக்கவும்
            if (!isset(self::$quizzes[$cacheKey])) {
                $quizzable = $this->findQuizzable($category, $syllabusName);
                if (!$quizzable) {
                    Log::warning("SKIPPING ROW: Could not find syllabus '{$syllabusName}' for category '{$category}'.");
                    return null;
                }
                Log::info("Found quizzable item. ID: {$quizzable->id}, Type: {$category}");

                $thumbImagePath = $this->handleMediaUpload($row['thumb_image'], 'quiz_thumbnails');

                // firstOrCreate ஐப் பயன்படுத்தி வினாடி வினாவைத் தேடவும் அல்லது உருவாக்கவும்
                $quiz = $quizzable->quizzes()->firstOrCreate(
                    ['quiz_title' => $quizTitle],
                    [
                        'thumb_image' => $thumbImagePath,
                        'status' => $row['status'] ?? 'pending',
                    ]
                );

                Log::info("Quiz processed (found or created): '{$quiz->quiz_title}' with ID: {$quiz->id}");
                // எதிர்கால பயன்பாட்டிற்காக தற்காலிக சேமிப்பில் வைக்கவும்
                self::$quizzes[$cacheKey] = $quiz;
            }

            // தற்காலிக சேமிப்பிலிருந்து வினாடி வினாவை எடுக்கவும்
            $quiz = self::$quizzes[$cacheKey];

            $questionMediaPath = $this->handleMediaUpload($row['question_media_path'], "quizzes/{$quiz->id}/questions");

            // கேள்வியை உருவாக்கவும் (ஏற்கனவே இருந்தால் உருவாக்காது)
            $question = $quiz->questions()->firstOrCreate(
                [
                    'question_text' => $row['question_text'],
                    'question_media_path' => $questionMediaPath,
                    'q_type' => $row['question_type'],
                ],
                [
                    'level' => strtolower($row['question_level']),
                ]
            );

            // கேள்வி புதியதாக உருவாக்கப்பட்டால் மட்டுமே விருப்பங்களைச் சேர்க்கவும்
            if ($question->wasRecentlyCreated) {
                Log::info("New question created for quiz '{$quiz->quiz_title}' with ID: {$question->id}");

                $isInputType = str_contains($row['question_type'], 'input');
                if ($isInputType) {
                    $question->options()->create(['option_text' => $row['correct_answer_input'], 'is_correct' => true]);
                } else {
                    $options = [];
                    for ($i = 1; $i <= 4; $i++) {
                        $optionTextKey = 'option_' . $i . '_text';
                        $optionMediaKey = 'option_' . $i . '_media_path';

                        if (!empty($row[$optionTextKey]) || !empty($row[$optionMediaKey])) {
                            $options[] = [
                                'option_text' => $row[$optionTextKey] ?? null,
                                'option_media_path' => $this->handleMediaUpload($row[$optionMediaKey] ?? null, "quizzes/{$quiz->id}/options"),
                                'is_correct' => (isset($row['correct_answer_index']) && $row['correct_answer_index'] == $i),
                            ];
                        }
                    }
                    if (!empty($options)) {
                        $question->options()->createMany($options);
                    }
                }
                Log::info("Options created for question ID: {$question->id}");
            } else {
                Log::warning("SKIPPING ROW: Duplicate question found for quiz '{$quiz->quiz_title}'. Question Text: '{$row['question_text']}'");
            }
        } catch (\Exception $e) {
            Log::critical("!!! TRANSACTION-KILLING ERROR !!!");
            Log::critical("Failed while processing row data: " . json_encode($row));
            Log::critical("Error Message: " . $e->getMessage());
            Log::critical("Error Trace: " . $e->getFile() . " on line " . $e->getLine());
            throw $e;
        }

        return null;
    }

    private function findQuizzable(string $category, string $syllabusName)
    {
        $syllabusName = trim($syllabusName);
        switch ($category) {
            case 'OurSyllabus':
                return OurSyllabus::where('syllabus_name', $syllabusName)->first();
            case 'SamacheerSyllabus':
                return SamacheerSyllabus::where('syllabus_name', $syllabusName)->first();
            case 'SoblSyllabus':
                return SoblSyllabus::where('syllabus_name', $syllabusName)->first();
            default:
                return null;
        }
    }

    private function handleMediaUpload($fileName, $destinationPath)
    {
        if (empty($fileName) || is_null($this->mediaTempPath)) return null;
        $sourcePath = $this->mediaTempPath . DIRECTORY_SEPARATOR . $fileName;
        if (File::exists($sourcePath)) {
            $newPath = Storage::disk('public')->putFile($destinationPath, new \Illuminate\Http\File($sourcePath));
            Log::info("Media file '{$fileName}' moved to '{$newPath}'");
            return $newPath;
        } else {
            Log::warning("Media file not found in zip: {$fileName}");
            return null;
        }
    }

    public function rules(): array
    {
        return [
            'quiz_title' => 'required|string|max:255',
            'thumb_image' => 'nullable|string',
            'status' => ['nullable', Rule::in(['pending', 'approved'])],
            'category' => ['required', Rule::in(['OurSyllabus', 'SamacheerSyllabus', 'SoblSyllabus'])],
            'syllabus_name' => 'required|string',
            'question_type' => ['required', Rule::in(['txt', 'img', 'imgtxt', 'txtimg', 'audtxt', 'audimg', 'txtinput', 'imginput', 'audinput'])],
            'question_level' => ['required', Rule::in(['Easy', 'Medium', 'Hard', 'easy', 'medium', 'hard'])],
            'question_text' => 'nullable|string',
            'question_media_path' => 'nullable|string',

            'option_1_text' => 'nullable|string',
            'option_2_text' => 'nullable|string',
            'option_3_text' => 'nullable|string', 
            'option_4_text' => 'nullable|string', 

            'option_1_media_path' => 'nullable|string',
            'correct_answer_index' => 'required_unless:question_type,txtinput,imginput,audinput|nullable|integer|between:1,4',

            'correct_answer_input' => 'required_if:question_type,txtinput,imginput,audinput|nullable|string',
        ];
    }
}
