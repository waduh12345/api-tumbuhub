<?php

namespace App\Http\Controllers\Api\V1\Program;

use App\Http\Controllers\Controller;
use App\Models\Program\ProgramLearningCategory;
use App\Traits\WithGetFilterDataApi;
use Illuminate\Http\Request;

class ProgramLearningCategoryController extends Controller
{
    use WithGetFilterDataApi;

    protected string $model = ProgramLearningCategory::class;

    public function index(Request $request)
    {
        $this->authorize('view'.$this->model);

        $model = ProgramLearningCategory::query()
            ->with('program')
            ->when($request->program_id, fn ($q) => $q->where('program_id', $request->program_id));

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

    public function show(ProgramLearningCategory $model)
    {
        $this->authorize('show'.$this->model);

        $model->load(['program', 'programLearnings']);

        return $this->responseWithSuccess($model);
    }

    public function store(Request $request)
    {
        $this->authorize('create'.$this->model);

        $data = $request->validate([
            'program_id' => 'nullable|exists:programs,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'nomor' => 'nullable|integer|min:0',
            'status' => 'required|boolean',
        ]);

        $data['nomor'] = $data['nomor'] ?? ProgramLearningCategory::where('program_id', $data['program_id'] ?? null)->max('nomor') + 1;

        $model = ProgramLearningCategory::create($data);

        return $this->responseWithCreated($model);
    }

    public function update(Request $request, ProgramLearningCategory $model)
    {
        $this->authorize('update'.$this->model);

        $data = $request->validate([
            'program_id' => 'nullable|exists:programs,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'nomor' => 'nullable|integer|min:0',
            'status' => 'required|boolean',
        ]);

        $model->update($data);

        return $this->responseWithSuccess($model);
    }

    public function destroy(ProgramLearningCategory $model)
    {
        $this->authorize('delete'.$this->model);

        return $this->responseWithSuccess($model->delete());
    }
}
