<?php

namespace App\Http\Controllers\Api\V1\Program;

use App\Http\Controllers\Controller;
use App\Models\Program\ProgramLearning;
use App\Models\Program\ProgramLearningQuiz;
use App\Models\Program\ProgramLearningQuizSale;
use App\Traits\WithGetFilterDataApi;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ProgramLearningQuizSaleController extends Controller
{
    use WithGetFilterDataApi;

    protected string $model = ProgramLearningQuizSale::class;

    public function index(Request $request)
    {
        $this->authorize('view'.$this->model);

        $model = ProgramLearningQuizSale::query()
            ->with(['programLearning', 'sales'])
            ->when($request->program_learning_id, fn ($q) => $q->where('program_learning_id', $request->program_learning_id))
            ->when($request->sales_id, fn ($q) => $q->where('sales_id', $request->sales_id));

        $model = $this->getDataWithFilter(
            model: $model,
            searchBy: [],
            orderBy: $request?->orderBy ?? 'completed_at',
            order: $request?->order ?? 'desc',
            paginate: $request?->paginate ?? 10,
            searchBySpecific: $request?->searchBySpecific ?? '',
            s: $request?->search ?? '',
        );

        return $this->responseWithSuccess($model);
    }

    public function show(ProgramLearningQuizSale $model)
    {
        $this->authorize('show'.$this->model);

        $model->load(['programLearning', 'sales']);

        return $this->responseWithSuccess($model);
    }

    /**
     * Submit quiz answers and calculate score
     */
    public function store(Request $request)
    {
        $this->authorize('create'.$this->model);

        $data = $request->validate([
            'program_learning_id' => 'required|exists:program_learnings,id',
            'sales_id' => 'nullable|integer|exists:users,id',
            'started_at' => 'nullable|date',
            'answers' => 'required|array',
            'answers.*.quiz_id' => 'required|exists:program_learning_quizzes,id',
            'answers.*.selected_option' => 'required|string|in:A,B,C,D',
        ]);

        $data['sales_id'] = $data['sales_id'] ?? auth()->id();

        $programLearning = ProgramLearning::find($data['program_learning_id']);
        $existing = ProgramLearningQuizSale::where('program_learning_id', $data['program_learning_id'])
            ->where('sales_id', $data['sales_id'])
            ->first();
        $startedAt = isset($data['started_at'])
            ? Carbon::parse($data['started_at'])
            : ($existing?->started_at ? Carbon::parse($existing->started_at) : null);

        if ($programLearning?->quiz_time_limit_minutes && $startedAt) {
            $minutesElapsed = Carbon::now()->diffInMinutes($startedAt);
            if ($minutesElapsed > $programLearning->quiz_time_limit_minutes) {
                return $this->responseWithError(
                    'Waktu pengerjaan quiz telah habis. Batas waktu: '.$programLearning->quiz_time_limit_minutes.' menit.',
                    422
                );
            }
        }

        $quizzes = ProgramLearningQuiz::where('program_learning_id', $data['program_learning_id'])
            ->where('status', true)
            ->get()
            ->keyBy('id');

        $totalQuestions = $quizzes->count();
        $score = 0;
        $answersFormatted = [];

        foreach ($data['answers'] as $answer) {
            $quiz = $quizzes->get($answer['quiz_id']);
            if (! $quiz) {
                continue;
            }
            $isCorrect = strtoupper($quiz->correct_option) === strtoupper($answer['selected_option']);
            if ($isCorrect) {
                $score++;
            }
            $answersFormatted[] = [
                'quiz_id' => $quiz->id,
                'selected_option' => $answer['selected_option'],
                'is_correct' => $isCorrect,
            ];
        }

        $minimumPercent = $programLearning?->quiz_minimum_score_percent ?? 60;
        $minPassScore = $totalQuestions > 0
            ? (int) ceil($totalQuestions * ($minimumPercent / 100))
            : 0;
        $passed = $totalQuestions > 0 && $score >= $minPassScore;

        $model = ProgramLearningQuizSale::updateOrCreate(
            [
                'program_learning_id' => $data['program_learning_id'],
                'sales_id' => $data['sales_id'],
            ],
            [
                'started_at' => $startedAt ?? now(),
                'score' => $score,
                'total_questions' => $totalQuestions,
                'passed' => $passed,
                'completed_at' => now(),
                'answers' => $answersFormatted,
            ]
        );

        $model->load(['programLearning', 'sales']);

        return $this->responseWithCreated($model);
    }

    public function update(Request $request, ProgramLearningQuizSale $model)
    {
        $this->authorize('update'.$this->model);

        $data = $request->validate([
            'score' => 'nullable|integer|min:0',
            'total_questions' => 'nullable|integer|min:0',
            'passed' => 'nullable|boolean',
            'completed_at' => 'nullable|date',
        ]);

        $model->update($data);

        $model->load(['programLearning', 'sales']);

        return $this->responseWithSuccess($model);
    }

    public function destroy(ProgramLearningQuizSale $model)
    {
        $this->authorize('delete'.$this->model);

        return $this->responseWithSuccess($model->delete());
    }
}
