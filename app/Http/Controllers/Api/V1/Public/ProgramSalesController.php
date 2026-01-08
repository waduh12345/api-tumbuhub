<?php

namespace App\Http\Controllers\Api\V1\Public;

use App\Http\Controllers\Controller;
use App\Models\Program\Program;
use App\Models\Program\ProgramSales;
use App\Traits\WithGetFilterDataApi;
use Illuminate\Http\Request;

class ProgramSalesController extends Controller
{
    use WithGetFilterDataApi;

    public function index(Request $request, Program $program)
    {
        $model = ProgramSales::query()
            ->where('program_id', $program->id);

        // Filter by email if provided
        if ($request->has('email')) {
            $model->where('email', $request->email);
        }

        $model = $this->getDataWithFilter(
            model: $model,
            searchBy: [
                'email',
                'is_corporate',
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
}
