<?php

namespace App\Http\Controllers\Api\V1\Program;

use App\Http\Controllers\Controller;
use App\Models\Program\ProgramSales;
use App\Traits\WithGetFilterDataApi;
use Illuminate\Http\Request;

class ProgramSalesController extends Controller
{
    use WithGetFilterDataApi;

    protected string $model = ProgramSales::class;

    public function index(Request $request)
    {
        $this->authorize('view'.$this->model);

        $model = ProgramSales::query()
            ->join('programs', 'program_sales.program_id', '=', 'programs.id')
            ->select(
                'program_sales.*',
                'programs.title as program_name',
                'programs.sub_title as program_sub_title',
            );

        // Apply filters
        if ($request->has('program_id')) {
            $model->where('program_sales.program_id', $request->program_id);
        }

        // Filter by owner_id if provided
        if ($request->has('owner_id')) {
            $model->where('programs.owner_id', $request->owner_id);
        }

        // Filter by email if provided
        if ($request->has('email')) {
            $model->where('program_sales.email', $request->email);
        }

        $model = $this->getDataWithFilter(
            model: $model,
            searchBy: [
                'programs.title',
                'programs.sub_title',
                'program_sales.email',
                'program_sales.is_corporate',
                'program_sales.status',
            ],
            orderBy: $request?->orderBy ?? 'program_sales.updated_at',
            order: $request?->order ?? 'desc',
            paginate: $request?->paginate ?? 10,
            searchBySpecific: $request?->searchBySpecific ?? '',
            s: $request?->search ?? '',
        );

        return $this->responseWithSuccess($model);
    }

    public function show(ProgramSales $model)
    {
        $this->authorize('show'.$this->model);

        return $this->responseWithSuccess($model);
    }

    public function store(Request $request)
    {
        $this->authorize('create'.$this->model);

        $data = $request->validate([
            'program_id' => 'required|exists:programs,id',
            'email' => 'required|email',
            'is_corporate' => 'required|boolean',
            'status' => 'required|boolean',
        ]);
        $model = ProgramSales::create($data);

        return $this->responseWithCreated($model);
    }

    public function update(Request $request, ProgramSales $model)
    {
        $this->authorize('update'.$this->model);

        $data = $request->validate([
            'program_id' => 'required|exists:programs,id',
            'email' => 'required|email',
            'is_corporate' => 'required|boolean',
            'status' => 'required|boolean',
        ]);
        $model->update($data);

        return $this->responseWithSuccess($model);
    }

    public function destroy(ProgramSales $model)
    {
        $this->authorize('delete'.$this->model);

        return $this->responseWithSuccess($model->delete());
    }
}
