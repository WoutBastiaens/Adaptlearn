<?php

namespace App\Http\Controllers;

use App\Models\StudySession;
use Illuminate\Http\Request;
use App\Models\QuizAttempt;
use App\Services\StudyMaterialGenerator;

class StudySessionController extends Controller
{
    public function create()
    {
        return view('study-sessions.create');
    }

    public function store(Request $request, StudyMaterialGenerator $generator)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'source_text' => ['required', 'string', 'min:50'],
            'explanation_level' => ['required', 'in:simple,normal,detailed'],
        ]);

        try {
            $generated = $generator->generate(
                $validated['source_text'],
                $validated['explanation_level']
            );
        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->withErrors([
                    'source_text' => 'AI generation failed: ' . $e->getMessage(),
                ]);
        }

        $studySession = StudySession::create([
            'user_id' => 1, // keep this temporary if you're still skipping auth
            'title' => $validated['title'],
            'source_text' => $validated['source_text'],
            'explanation_level' => $validated['explanation_level'],
            'summary' => $generated['summary'],
            'key_concepts' => $generated['key_concepts'],
            'practice_questions' => $generated['practice_questions'],
            'multiple_choice_questions' => $generated['multiple_choice_questions'],
            'study_plan' => $generated['study_plan'],
            'status' => 'generated',
        ]);

        return redirect()->route('study-sessions.show', $studySession);
    }
    public function submit(Request $request, StudySession $studySession)
    {
        $questions = $studySession->multiple_choice_questions ?? [];

        $userAnswers = $request->input('answers', []);
        $correctAnswers = [];
        $score = 0;
        $feedbackItems = [];
        $weakTopics = [];

        foreach ($questions as $index => $question) {
            $correctAnswer = $question['correct_answer'] ?? null;
            $userAnswer = $userAnswers[$index] ?? null;

            $correctAnswers[$index] = $correctAnswer;

            if ($userAnswer === $correctAnswer) {
                $score++;
                $feedbackItems[] = [
                    'question' => $question['question'] ?? 'Question',
                    'result' => 'correct',
                    'message' => 'Correct answer. Good job.',
                ];
            } else {
                $message = match ($studySession->explanation_level) {
                    'simple' => 'Incorrect. The correct answer is: ' . $correctAnswer . '. Review the basic idea again.',
                    'detailed' => 'Incorrect. The correct answer is: ' . $correctAnswer . '. This topic may need more detailed review because your selected answer did not match the intended concept.',
                    default => 'Your answer was incorrect. The correct answer is: ' . $correctAnswer,
                };

                $feedbackItems[] = [
                    'question' => $question['question'] ?? 'Question',
                    'result' => 'incorrect',
                    'message' => $message,
                ];

                $weakTopics[] = $question['question'] ?? 'Unknown topic';
            }
        }

        $feedbackText = collect($feedbackItems)
            ->map(function ($item) {
                return $item['question'] . ' — ' . $item['message'];
            })
            ->implode("\n");

        $quizAttempt = QuizAttempt::create([
            'study_session_id' => $studySession->id,
            'user_answers' => $userAnswers,
            'correct_answers' => $correctAnswers,
            'score' => $score,
            'feedback' => $feedbackText,
            'weak_topics' => $weakTopics,
        ]);

        $studySession->update([
            'status' => 'completed',
        ]);

        return view('study-sessions.feedback', [
            'studySession' => $studySession,
            'quizAttempt' => $quizAttempt,
            'feedbackItems' => $feedbackItems,
            'totalQuestions' => count($questions),
        ]);
    }
    public function show(StudySession $studySession)
    {

        return view('study-sessions.show', [
            'studySession' => $studySession,
        ]);
    }
}
