<?php

namespace App\Http\Controllers\Api\V1\Program;

use App\Http\Controllers\Controller;
use App\Models\Program\ProgramLearning;
use App\Traits\WithGetFilterDataApi;
use Illuminate\Http\Request;

class ProgramLearningController extends Controller
{
    use WithGetFilterDataApi;

    protected string $model = ProgramLearning::class;

    public function index(Request $request)
    {
        $this->authorize('view'.$this->model);

        $model = ProgramLearning::query()
            ->with(['program', 'programLearningCategory'])
            ->when($request->program_id, fn ($q) => $q->where('program_id', $request->program_id))
            ->when($request->program_learning_category_id, fn ($q) => $q->where('program_learning_category_id', $request->program_learning_category_id));

        $model = $this->getDataWithFilter(
            model: $model,
            searchBy: ['title', 'description'],
            orderBy: $request?->orderBy ?? 'nomor',
            order: $request?->order ?? 'asc',
            paginate: $request?->paginate ?? 10,
            searchBySpecific: $request?->searchBySpecific ?? '',
            s: $request?->search ?? '',
        );

        return $this->responseWithSuccess($model);
    }

    public function show(ProgramLearning $model)
    {
        $this->authorize('show'.$this->model);

        $model->load(['program', 'programLearningCategory', 'programLearningQuizzes']);

        return $this->responseWithSuccess($model);
    }

    public function store(Request $request)
    {
        $this->authorize('create'.$this->model);

        $data = $request->validate([
            'program_id' => 'nullable|exists:programs,id',
            'program_learning_category_id' => 'required|exists:program_learning_categories,id',
            'nomor' => 'nullable|integer|min:0',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file_pdf' => 'nullable|string|max:500',
            'link_youtube' => 'nullable|url|max:500',
            'file_video' => 'nullable|string|max:500',
            'status' => 'required|boolean',
            'quiz_time_limit_minutes' => 'nullable|integer|min:1|max:480',
            'quiz_minimum_score_percent' => 'nullable|integer|min:0|max:100',
        ]);

        $data['nomor'] = $data['nomor'] ?? ProgramLearning::where('program_learning_category_id', $data['program_learning_category_id'])->max('nomor') + 1;

        $model = ProgramLearning::create($data);

        return $this->responseWithCreated($model);
    }

    public function update(Request $request, ProgramLearning $model)
    {
        $this->authorize('update'.$this->model);

        $data = $request->validate([
            'program_id' => 'nullable|exists:programs,id',
            'program_learning_category_id' => 'required|exists:program_learning_categories,id',
            'nomor' => 'nullable|integer|min:0',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file_pdf' => 'nullable|string|max:500',
            'link_youtube' => 'nullable|url|max:500',
            'file_video' => 'nullable|string|max:500',
            'status' => 'required|boolean',
            'quiz_time_limit_minutes' => 'nullable|integer|min:1|max:480',
            'quiz_minimum_score_percent' => 'nullable|integer|min:0|max:100',
        ]);

        $model->update($data);

        return $this->responseWithSuccess($model);
    }

    public function destroy(ProgramLearning $model)
    {
        $this->authorize('delete'.$this->model);

        return $this->responseWithSuccess($model->delete());
    }
}
