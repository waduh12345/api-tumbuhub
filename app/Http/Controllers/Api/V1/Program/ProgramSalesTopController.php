<?php

namespace App\Http\Controllers\Api\V1\Program;

use App\Http\Controllers\Controller;
use App\Models\Program\ProgramSalesTop;
use App\Traits\WithGetFilterDataApi;
use Illuminate\Http\Request;

class ProgramSalesTopController extends Controller
{
    use WithGetFilterDataApi;

    protected string $model = ProgramSalesTop::class;

    public function index(Request $request)
    {
        $this->authorize('view'.$this->model);

        $model = $this->getDataWithFilter(
            model: ProgramSalesTop::with('user'),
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

    public function show(ProgramSalesTop $model)
    {
        $this->authorize('show'.$this->model);

        return $this->responseWithSuccess($model);
    }

    public function store(Request $request)
    {
        $this->authorize('create'.$this->model);

        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'order' => 'required|integer',
            'status' => 'required|boolean',
        ]);
        $model = ProgramSalesTop::create($data);

        return $this->responseWithCreated($model);
    }

    public function update(Request $request, ProgramSalesTop $model)
    {
        $this->authorize('update'.$this->model);

        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'order' => 'required|integer',
            'status' => 'required|boolean',
        ]);
        $model->update($data);

        return $this->responseWithSuccess($model);
    }

    public function destroy(ProgramSalesTop $model)
    {
        $this->authorize('delete'.$this->model);

        return $this->responseWithSuccess($model->delete());
    }
}
