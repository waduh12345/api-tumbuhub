<?php

namespace App\Http\Controllers\Api\V1\Program;

use App\Http\Controllers\Controller;
use App\Models\Program\ProgramLearning;
use App\Models\Program\ProgramLearningQuiz;
use App\Traits\WithGetFilterDataApi;
use Illuminate\Http\Request;

class ProgramLearningQuizController extends Controller
{
    use WithGetFilterDataApi;

    protected string $model = ProgramLearningQuiz::class;

    public function index(Request $request)
    {
        $this->authorize('view'.$this->model);

        $model = ProgramLearningQuiz::query()
            ->with('programLearning')
            ->when($request->program_learning_id, fn ($q) => $q->where('program_learning_id', $request->program_learning_id));

        $model = $this->getDataWithFilter(
            model: $model,
            searchBy: ['question'],
            orderBy: $request?->orderBy ?? 'nomor',
            order: $request?->order ?? 'asc',
            paginate: $request?->paginate ?? 10,
            searchBySpecific: $request?->searchBySpecific ?? '',
            s: $request?->search ?? '',
        );

        $data = $model->toArray();
        if ($request->filled('program_learning_id')) {
            $programLearning = ProgramLearning::find($request->program_learning_id);
            if ($programLearning) {
                $data['quiz_time_limit_minutes'] = $programLearning->quiz_time_limit_minutes;
                $data['quiz_minimum_score_percent'] = $programLearning->quiz_minimum_score_percent ?? 60;
            }
        }

        return $this->responseWithSuccess($data);
    }

    public function show(ProgramLearningQuiz $model)
    {
        $this->authorize('show'.$this->model);

        $model->load('programLearning');

        $data = $model->toArray();
        $data['quiz_time_limit_minutes'] = $model->programLearning?->quiz_time_limit_minutes;
        $data['quiz_minimum_score_percent'] = $model->programLearning?->quiz_minimum_score_percent ?? 60;

        return $this->responseWithSuccess($data);
    }

    public function store(Request $request)
    {
        $this->authorize('create'.$this->model);

        $data = $request->validate([
            'program_learning_id' => 'required|exists:program_learnings,id',
            'nomor' => 'nullable|integer|min:0',
            'question' => 'required|string',
            'option_a' => 'nullable|string|max:500',
            'option_b' => 'nullable|string|max:500',
            'option_c' => 'nullable|string|max:500',
            'option_d' => 'nullable|string|max:500',
            'correct_option' => 'required|string|in:A,B,C,D',
            'status' => 'required|boolean',
        ]);

        $data['nomor'] = $data['nomor'] ?? ProgramLearningQuiz::where('program_learning_id', $data['program_learning_id'])->max('nomor') + 1;

        $model = ProgramLearningQuiz::create($data);

        return $this->responseWithCreated($model);
    }

    public function update(Request $request, ProgramLearningQuiz $model)
    {
        $this->authorize('update'.$this->model);

        $data = $request->validate([
            'program_learning_id' => 'required|exists:program_learnings,id',
            'nomor' => 'nullable|integer|min:0',
            'question' => 'required|string',
            'option_a' => 'nullable|string|max:500',
            'option_b' => 'nullable|string|max:500',
            'option_c' => 'nullable|string|max:500',
            'option_d' => 'nullable|string|max:500',
            'correct_option' => 'required|string|in:A,B,C,D',
            'status' => 'required|boolean',
        ]);

        $model->update($data);

        return $this->responseWithSuccess($model);
    }

    public function destroy(ProgramLearningQuiz $model)
    {
        $this->authorize('delete'.$this->model);

        return $this->responseWithSuccess($model->delete());
    }
}
