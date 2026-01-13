<?php

namespace App\Http\Controllers\Api\V1\Program;

use App\Http\Controllers\Controller;
use App\Models\Program\ProgramRegistration;
use App\Traits\WithGetFilterDataApi;
use Illuminate\Http\Request;

class ProgramRegistrationController extends Controller
{
    use WithGetFilterDataApi;

    protected string $model = ProgramRegistration::class;

    public function index(Request $request)
    {
        $this->authorize('view'.$this->model);

        $model = ProgramRegistration::query()
            ->with(['referral', 'program.media'])
            ->join('programs', 'program_registrations.program_id', '=', 'programs.id')
            ->join('users as sales', 'program_registrations.sales_id', '=', 'sales.id')
            ->select(
                'program_registrations.*',
                'programs.title as program_name',
                'programs.sub_title as program_sub_title',
                'sales.name as sales_name',
                'sales.email as sales_email',
            );

        // Apply filters
        if ($request->has('program_id')) {
            $model->where('program_registrations.program_id', $request->program_id);
        }

        // Filter by owner_id if provided
        if ($request->has('owner_id')) {
            $model->where('programs.owner_id', $request->owner_id);
        }

        // Filter by sales_id if provided
        if ($request->has('sales_id')) {
            $model->where('program_registrations.sales_id', $request->sales_id);
        }

        // Filter by date range if provided
        if ($request->has('from')) {
            $model->whereDate('program_registrations.created_at', '>=', $request->from);
        }
        if ($request->has('to')) {
            $model->whereDate('program_registrations.created_at', '<=', $request->to);
        }

        // Filter by email if provided
        if ($request->has('email')) {
            $model->where('program_registrations.email', $request->email);
        }

        $model = $this->getDataWithFilter(
            model: $model,
            searchBy: [
                'programs.title',
                'programs.sub_title',
                'sales.name',
                'sales.email',
                'program_registrations.name',
                'program_registrations.email',
                'program_registrations.phone',
                'program_registrations.parameter_value',
                'program_registrations.status',
            ],
            orderBy: $request?->orderBy ?? 'program_registrations.updated_at',
            order: $request?->order ?? 'desc',
            paginate: $request?->paginate ?? 10,
            searchBySpecific: $request?->searchBySpecific ?? '',
            s: $request?->search ?? '',
        );

        // Transform data to include media URLs from program
        $model->getCollection()->transform(function ($item) {
            $program = $item->program;
            $original = $program?->getFirstMedia('original');
            $marketingTools = $program?->getFirstMedia('marketing_tools');

            $item->original = $original?->getUrl();
            $item->avif = $original?->getUrl('avif');

            $item->marketing_tools_original = $marketingTools?->getUrl();
            $item->marketing_tools_avif = $marketingTools?->getUrl('avif');

            $item->makeHidden('program');

            return $item;
        });

        return $this->responseWithSuccess($model);
    }

    public function show(ProgramRegistration $model)
    {
        $this->authorize('show'.$this->model);

        return $this->responseWithSuccess($model->load('context'));
    }

    public function store(Request $request)
    {
        $this->authorize('create'.$this->model);

        $data = $request->validate([
            'program_id' => 'required|exists:programs,id',
            'sales_id' => 'nullable|exists:users,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:20',
            'parameter_value' => 'nullable|string|max:255',
            'status' => 'required|boolean',
        ]);
        $model = ProgramRegistration::create($data);

        return $this->responseWithCreated($model);
    }

    public function update(Request $request, ProgramRegistration $model)
    {
        $this->authorize('update'.$this->model);

        $data = $request->validate([
            'program_id' => 'required|exists:programs,id',
            'sales_id' => 'nullable|exists:users,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:20',
            'parameter_value' => 'nullable|string|max:255',
            'status' => 'required|boolean',
        ]);
        $model->update($data);

        return $this->responseWithSuccess($model);
    }

    public function destroy(ProgramRegistration $model)
    {
        $this->authorize('delete'.$this->model);

        return $this->responseWithSuccess($model->delete());
    }
}
