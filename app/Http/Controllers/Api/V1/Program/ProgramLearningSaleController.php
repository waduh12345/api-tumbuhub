<?php

namespace App\Http\Controllers\Api\V1\Program;

use App\Http\Controllers\Controller;
use App\Models\Program\ProgramLearningSale;
use App\Traits\WithGetFilterDataApi;
use Illuminate\Http\Request;

class ProgramLearningSaleController extends Controller
{
    use WithGetFilterDataApi;

    protected string $model = ProgramLearningSale::class;

    public function index(Request $request)
    {
        $this->authorize('view'.$this->model);

        $model = ProgramLearningSale::query()
            ->with(['programLearning', 'sales'])
            ->when($request->program_learning_id, fn ($q) => $q->where('program_learning_id', $request->program_learning_id))
            ->when($request->sales_id, fn ($q) => $q->where('sales_id', $request->sales_id));

        $model = $this->getDataWithFilter(
            model: $model,
            searchBy: [],
            orderBy: $request?->orderBy ?? 'created_at',
            order: $request?->order ?? 'desc',
            paginate: $request?->paginate ?? 10,
            searchBySpecific: $request?->searchBySpecific ?? '',
            s: $request?->search ?? '',
        );

        return $this->responseWithSuccess($model);
    }

    public function show(ProgramLearningSale $model)
    {
        $this->authorize('show'.$this->model);

        $model->load(['programLearning', 'sales']);

        return $this->responseWithSuccess($model);
    }

    /**
     * Start or update progress reading program learning
     */
    public function store(Request $request)
    {
        $this->authorize('create'.$this->model);

        $data = $request->validate([
            'program_learning_id' => 'required|exists:program_learnings,id',
            'sales_id' => 'nullable|integer|exists:users,id',
            'started_at' => 'nullable|date',
            'completed_at' => 'nullable|date|after_or_equal:started_at',
        ]);

        $data['sales_id'] = $data['sales_id'] ?? auth()->id();

        $model = ProgramLearningSale::firstOrCreate(
            [
                'program_learning_id' => $data['program_learning_id'],
                'sales_id' => $data['sales_id'],
            ],
            [
                'started_at' => $data['started_at'] ?? now(),
                'completed_at' => $data['completed_at'] ?? null,
                'status' => true,
            ]
        );

        if (array_key_exists('started_at', $data) && $data['started_at'] && ! $model->started_at) {
            $model->update(['started_at' => $data['started_at']]);
        }
        if (array_key_exists('completed_at', $data)) {
            $model->update(['completed_at' => $data['completed_at']]);
        }

        $model->load(['programLearning', 'sales']);

        return $this->responseWithCreated($model);
    }

    public function update(Request $request, ProgramLearningSale $model)
    {
        $this->authorize('update'.$this->model);

        $data = $request->validate([
            'started_at' => 'nullable|date',
            'completed_at' => 'nullable|date',
            'status' => 'nullable|boolean',
        ]);

        $model->update($data);

        $model->load(['programLearning', 'sales']);

        return $this->responseWithSuccess($model);
    }

    public function destroy(ProgramLearningSale $model)
    {
        $this->authorize('delete'.$this->model);

        return $this->responseWithSuccess($model->delete());
    }
}
