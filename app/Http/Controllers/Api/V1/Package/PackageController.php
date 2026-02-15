<?php

namespace App\Http\Controllers\Api\V1\Package;

use App\Http\Controllers\Controller;
use App\Models\Package\Package;
use App\Traits\WithGetFilterDataApi;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    use WithGetFilterDataApi;

    protected string $model = Package::class;

    public function index(Request $request)
    {
        $model = Package::query()->with('features');

        $model = $this->getDataWithFilter(
            model: $model,
            searchBy: ['name', 'description'],
            orderBy: $request?->orderBy ?? 'number',
            order: $request?->order ?? 'asc',
            paginate: $request?->paginate ?? 10,
            searchBySpecific: $request?->searchBySpecific ?? '',
            s: $request?->search ?? '',
        );

        return $this->responseWithSuccess($model);
    }

    public function show(Package $model)
    {
        $model->load('features');

        return $this->responseWithSuccess($model);
    }

    public function store(Request $request)
    {
        $this->authorize('create'.$this->model);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'number' => 'nullable|integer|min:0',
            'price_month' => 'required|numeric|min:0',
            'price_year' => 'required|numeric|min:0',
            'price_discount_month' => 'nullable|numeric|min:0',
            'price_discount_year' => 'nullable|numeric|min:0',
            'status' => 'required|boolean',
            'max_users' => 'nullable|integer|min:0',
            'max_campaigns' => 'nullable|integer|min:0',
            'features' => 'nullable|array',
            'features.*.label' => 'required|string|max:255',
            'features.*.value' => 'nullable|string|max:500',
            'features.*.nomor' => 'nullable|integer|min:0',
        ]);

        $features = $data['features'] ?? [];
        unset($data['features']);

        $data['number'] = $data['number'] ?? Package::max('number') + 1;

        $model = Package::create($data);

        foreach ($features as $index => $feature) {
            $model->features()->create([
                'label' => $feature['label'],
                'value' => $feature['value'] ?? null,
                'nomor' => $feature['nomor'] ?? $index + 1,
            ]);
        }

        $model->load('features');

        return $this->responseWithCreated($model);
    }

    public function update(Request $request, Package $model)
    {
        $this->authorize('update'.$this->model);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'number' => 'nullable|integer|min:0',
            'price_month' => 'required|numeric|min:0',
            'price_year' => 'required|numeric|min:0',
            'price_discount_month' => 'nullable|numeric|min:0',
            'price_discount_year' => 'nullable|numeric|min:0',
            'status' => 'required|boolean',
            'max_users' => 'nullable|integer|min:0',
            'max_campaigns' => 'nullable|integer|min:0',
            'features' => 'nullable|array',
            'features.*.label' => 'required|string|max:255',
            'features.*.value' => 'nullable|string|max:500',
            'features.*.nomor' => 'nullable|integer|min:0',
        ]);

        $features = $data['features'] ?? null;
        unset($data['features']);

        $model->update($data);

        if ($features !== null) {
            $model->features()->delete();
            foreach ($features as $index => $feature) {
                $model->features()->create([
                    'label' => $feature['label'],
                    'value' => $feature['value'] ?? null,
                    'nomor' => $feature['nomor'] ?? $index + 1,
                ]);
            }
            $model->load('features');
        }

        return $this->responseWithSuccess($model);
    }

    public function destroy(Package $model)
    {
        $this->authorize('delete'.$this->model);

        return $this->responseWithSuccess($model->delete());
    }
}
