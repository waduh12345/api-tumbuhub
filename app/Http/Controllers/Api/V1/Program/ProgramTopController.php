<?php

namespace App\Http\Controllers\Api\V1\Program;

use App\Http\Controllers\Controller;
use App\Models\Program\ProgramTop;
use App\Traits\WithGetFilterDataApi;
use Illuminate\Http\Request;

class ProgramTopController extends Controller
{
    use WithGetFilterDataApi;

    protected string $model = ProgramTop::class;

    public function index(Request $request)
    {
        $this->authorize('view'.$this->model);

        $model = $this->getDataWithFilter(
            model: ProgramTop::with('program'),
            searchBy: [
                'order',
                'status',
            ],
            orderBy: $request?->orderBy ?? 'order',
            order: $request?->order ?? 'asc',
            paginate: $request?->paginate ?? 10,
            searchBySpecific: $request?->searchBySpecific ?? '',
            s: $request?->search ?? '',
        );

        return $this->responseWithSuccess($model);
    }

    public function show(ProgramTop $model)
    {
        $this->authorize('show'.$this->model);

        return $this->responseWithSuccess($model);
    }

    public function store(Request $request)
    {
        $this->authorize('create'.$this->model);

        $data = $request->validate([
            'program_id' => 'required|exists:programs,id',
            'order' => 'required|integer',
            'status' => 'required|boolean',
        ]);
        $model = ProgramTop::create($data);

        return $this->responseWithCreated($model);
    }

    public function update(Request $request, ProgramTop $model)
    {
        $this->authorize('update'.$this->model);

        $data = $request->validate([
            'program_id' => 'required|exists:programs,id',
            'order' => 'required|integer',
            'status' => 'required|boolean',
        ]);
        $model->update($data);

        return $this->responseWithSuccess($model);
    }

    public function destroy(ProgramTop $model)
    {
        $this->authorize('delete'.$this->model);

        return $this->responseWithSuccess($model->delete());
    }
}
