<?php

namespace App\Http\Controllers\Api\V1\Program;

use App\Http\Controllers\Controller;
use App\Models\Program\Program;
use App\Models\Program\ProgramShare;
use App\Traits\WithGetFilterDataApi;
use Illuminate\Http\Request;

class ProgramShareController extends Controller
{
    use WithGetFilterDataApi;

    protected string $model = Program::class;

    public function index(Request $request)
    {
        $this->authorize('view'.$this->model);

        $model = ProgramShare::query()
            ->with('program', 'sharedBy');

        // Filter by program_id
        if ($request->has('program_id')) {
            $model->where('program_id', $request->program_id);
        }

        if ($request->has('shared_by')) {
            $model->where('shared_by', $request->shared_by);
        }

        $model = $this->getDataWithFilter(
            model: $model,
            searchBy: [
                'shared_by',
                'shared_to',
                'share_count',
                'ip',
                'user_agent',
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
