<?php

namespace App\Http\Controllers\Api\V1\Public;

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
        return $this->responseWithSuccess($model);
    }
}
