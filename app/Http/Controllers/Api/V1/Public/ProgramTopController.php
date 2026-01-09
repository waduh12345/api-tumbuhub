<?php

namespace App\Http\Controllers\Api\V1\Public;

use App\Http\Controllers\Controller;
use App\Models\Program\ProgramTop;
use App\Traits\WithGetFilterDataApi;
use Illuminate\Http\Request;

class ProgramTopController extends Controller
{
    use WithGetFilterDataApi;

    public function index(Request $request)
    {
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
        return $this->responseWithSuccess($model->load('program'));
    }
}
