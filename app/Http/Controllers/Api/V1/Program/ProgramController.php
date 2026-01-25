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
            ->withCount('views', 'shares', 'registrations');

        // Apply filters
        if ($request->has('program_category_id')) {
            $model->where('programs.program_category_id', $request->program_category_id);
        }

        if ($request->has('owner_id')) {
            $model->where('programs.owner_id', $request->owner_id);
        }

        if ($request->has('status')) {
            $model->where('programs.status', $request->status);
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
            $marketingTools = $item->getFirstMedia('marketing_tools');

            $item->original = $original?->getUrl();
            $item->avif = $original?->getUrl('avif');

            $item->marketing_tools_original = $marketingTools?->getUrl();
            $item->marketing_tools_avif = $marketingTools?->getUrl('avif');

            $item->makeHidden('media');
        });

        return $this->responseWithSuccess($model);
    }

    public function show(Program $model)
    {
        $this->authorize('show'.$this->model);

        // Eager load owner relation
        $model->load('owner');

        // Original image
        $original = $model->getFirstMedia('original');
        $marketingTools = $model->getFirstMedia('marketing_tools');

        $model->original = $original?->getUrl();
        $model->avif = $original?->getUrl('avif');

        $model->marketing_tools_original = $marketingTools?->getUrl();
        $model->marketing_tools_avif = $marketingTools?->getUrl('avif');

        $model->makeHidden('media');

        // Visits count
        $model->visits_count = $model->views()->count();
        $model->shares_count = $model->shares()->count();
        $model->registrations_count = $model->registrations()->count();

        // Add owner_name and owner_email
        $model->owner_name = $model->owner?->name;
        $model->owner_email = $model->owner?->email;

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
            'value' => 'nullable|string',
            'value_description' => 'nullable|string',
            'promotion' => 'nullable|string',
            'benefit' => 'nullable|string',
            'benefit_description' => 'nullable|string',
            'guide_description' => 'nullable|string',
            'parameter' => 'nullable|string|max:255',
            'commission' => 'nullable|numeric',
            'nominal' => 'nullable|integer',
            'image' => 'nullable|image|max:10240', // max 10MB
            'marketing_tools' => 'nullable|file|mimes:pdf,jpg,jpeg,png,webp|max:10240', // max 10MB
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

        // Handle Marketing Tools Upload
        if ($request->hasFile('marketing_tools')) {
            $this->saveFile(
                model: $model,
                file: $request->file('marketing_tools'),
                collection: 'marketing_tools',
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
            'value' => 'nullable|string',
            'value_description' => 'nullable|string',
            'promotion' => 'nullable|string',
            'benefit' => 'nullable|string',
            'benefit_description' => 'nullable|string',
            'guide_description' => 'nullable|string',
            'parameter' => 'nullable|string|max:255',
            'commission' => 'nullable|numeric',
            'nominal' => 'nullable|integer',
            'image' => 'nullable|image|max:10240', // max 10MB
            'marketing_tools' => 'nullable|file|mimes:pdf,jpg,jpeg,png,webp|max:10240', // max 10MB
            'status' => 'required|boolean',
        ]);

        // Handle Media Upload
        if ($request->hasFile('image')) {
            $this->saveFile(
                model: $model,
                file: $request->file('image'),
                collection: 'original',
            );
        }

        // Handle Marketing Tools Upload
        if ($request->hasFile('marketing_tools')) {
            $this->saveFile(
                model: $model,
                file: $request->file('marketing_tools'),
                collection: 'marketing_tools',
            );
        }

        $model->update($data);

        return $this->responseWithSuccess($model);
    }

    public function destroy(Program $model)
    {
        $this->authorize('delete'.$this->model);

        return $this->responseWithSuccess($model->delete());
    }

    public function share(Request $request, Program $model)
    {
        $request->validate([
            'shared_to' => 'required|string|max:255',
        ]);

        $share = $model->shares()
            ->where('shared_to', $request->shared_to)
            ->where('shared_by', auth()->id())
            ->where('ip', $request->ip())
            ->where('user_agent', $request->userAgent())
            ->whereDate('created_at', now())
            ->first();

        // Allow only one share per 30 minutes
        if ($share) {
            if ($share->created_at->diffInMinutes(now()) < 30) {
                return $this->responseWithError('You have already shared this program recently.', 429);
            } else {
                $share->increment('shares');
            }
        } else {
            $model->shares()->create([
                'shared_by' => auth()->id(),
                'shared_to' => $request->shared_to,
                'share_count' => 1,
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        }

        return $this->responseWithSuccess(message: 'Program shared successfully.');
    }
}
