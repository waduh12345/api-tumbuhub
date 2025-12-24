<?php

namespace App\Http\Controllers\Api\V1\Program;

use App\Http\Controllers\Controller;
use App\Models\Program\ProgramCategory;
use App\Traits\WithGetFilterDataApi;
use Illuminate\Http\Request;

class ProgramCategoryController extends Controller
{
    use WithGetFilterDataApi;

    protected string $model = ProgramCategory::class;

    public function index(Request $request)
    {
        $this->authorize('view'.$this->model);

        $model = $this->getDataWithFilter(
            model: new ProgramCategory,
            searchBy: [
                'name',
                'description',
                'status',
            ],
            orderBy: $request?->orderBy ?? 'updated_at',
            order: $request?->order ?? 'desc',
            paginate: $request?->paginate ?? 10,
            searchBySpecific: $request?->searchBySpecific ?? '',
            s: $request?->search ?? '',
        );

        return $this->responseWithSuccess($model);
    }

    public function show(ProgramCategory $model)
    {
        $this->authorize('show'.$this->model);

        return $this->responseWithSuccess($model);
    }

    public function store(Request $request)
    {
        $this->authorize('create'.$this->model);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|boolean',
        ]);
        $model = ProgramCategory::create($data);

        return $this->responseWithCreated($model);
    }

    public function update(Request $request, ProgramCategory $model)
    {
        $this->authorize('update'.$this->model);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|boolean',
        ]);
        $model->update($data);

        return $this->responseWithSuccess($model);
    }

    public function destroy(ProgramCategory $model)
    {
        $this->authorize('delete'.$this->model);

        return $this->responseWithSuccess($model->delete());
    }
}
