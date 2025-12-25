<?php

namespace App\Http\Controllers\Api\V1\Program;

use App\Http\Controllers\Controller;
use App\Models\Program\Program;
use App\Traits\WithGetFilterDataApi;
use App\Traits\WithMediaCollection;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    use WithGetFilterDataApi, WithMediaCollection;

    protected string $model = Program::class;

    public function index(Request $request)
    {
        $this->authorize('view'.$this->model);

        $model = Program::query()
            ->with('media')
            ->join('program_categories', 'programs.program_category_id', '=', 'program_categories.id')
            ->join('users as owner', 'programs.owner_id', '=', 'owner.id')
            ->select(
                'programs.*',
                'program_categories.name as program_category_name',
                'owner.name as owner_name',
            )
            ->withCount('visits');

        // Apply filters
        if ($request->has('program_category_id')) {
            $model->where('programs.program_category_id', $request->program_category_id);
        }

        if ($request->has('owner_id')) {
            $model->where('programs.owner_id', $request->owner_id);
        }

        $model = $this->getDataWithFilter(
            model: $model,
            searchBy: [
                'program_categories.name',
                'owner.name',
                'programs.title',
                'programs.sub_title',
                'programs.slug',
                'programs.description',
                'programs.parameter',
                'programs.status',
            ],
            orderBy: $request?->orderBy ?? 'programs.updated_at',
            order: $request?->order ?? 'desc',
            paginate: $request?->paginate ?? 10,
            searchBySpecific: $request?->searchBySpecific ?? '',
            s: $request?->search ?? '',
        );

        // Load media URLs for each category
        $model->each(function ($item) {
            $original = $item->getFirstMedia('original');

            $item->original = $original?->getUrl();
            $item->avif = $original?->getUrl('avif');
        });

        return $this->responseWithSuccess($model);
    }

    public function show(Program $model)
    {
        $this->authorize('show'.$this->model);

        // Original image
        $original = $model->getFirstMedia('original');

        $model->original = $original?->getUrl();
        $model->avif = $original?->getUrl('avif');

        // Visits count
        $model->visits_count = $model->visits()->count();

        return $this->responseWithSuccess($model);
    }

    public function store(Request $request)
    {
        $this->authorize('create'.$this->model);

        $data = $request->validate([
            'program_category_id' => 'required|exists:program_categories,id',
            'owner_id' => 'required|exists:users,id',
            'title' => 'required|string|max:255',
            'sub_title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'parameter' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:10240', // max 10MB
            'status' => 'required|boolean',
        ]);
        $model = Program::create($data);

        // Handle Media Upload
        if ($request->hasFile('image')) {
            $this->saveFile(
                model: $model,
                file: $request->file('image'),
                collection: 'original',
            );
        }

        return $this->responseWithCreated($model);
    }

    public function update(Request $request, Program $model)
    {
        $this->authorize('update'.$this->model);

        $data = $request->validate([
            'program_category_id' => 'required|exists:program_categories,id',
            'owner_id' => 'required|exists:users,id',
            'title' => 'required|string|max:255',
            'sub_title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'parameter' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:10240', // max 10MB
            'status' => 'required|boolean',
        ]);
        $model->update($data);

        return $this->responseWithSuccess($model);
    }

    public function destroy(Program $model)
    {
        $this->authorize('delete'.$this->model);

        return $this->responseWithSuccess($model->delete());
    }
}
