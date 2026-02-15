<?php

namespace App\Http\Controllers\Api\V1\Package;

use App\Http\Controllers\Controller;
use App\Models\Package\PackageFeature;
use App\Traits\WithGetFilterDataApi;
use Illuminate\Http\Request;

class PackageFeatureController extends Controller
{
    use WithGetFilterDataApi;

    protected string $model = PackageFeature::class;

    public function index(Request $request)
    {
        $request->validate(['package_id' => 'required|exists:packages,id']);

        $model = PackageFeature::query()
            ->where('package_id', $request->package_id)
            ->orderBy('nomor');

        $model = $this->getDataWithFilter(
            model: $model,
            searchBy: ['label', 'value'],
            orderBy: $request?->orderBy ?? 'nomor',
            order: $request?->order ?? 'asc',
            paginate: $request?->paginate ?? 50,
            searchBySpecific: $request?->searchBySpecific ?? '',
            s: $request?->search ?? '',
        );

        return $this->responseWithSuccess($model);
    }

    public function show(PackageFeature $model)
    {
        $model->load('package');

        return $this->responseWithSuccess($model);
    }

    public function store(Request $request)
    {
        $this->authorize('create'.$this->model);

        $data = $request->validate([
            'package_id' => 'required|exists:packages,id',
            'label' => 'required|string|max:255',
            'value' => 'nullable|string|max:500',
            'nomor' => 'nullable|integer|min:0',
        ]);

        $data['nomor'] = $data['nomor'] ?? PackageFeature::where('package_id', $data['package_id'])->max('nomor') + 1;

        $model = PackageFeature::create($data);
        $model->load('package');

        return $this->responseWithCreated($model);
    }

    public function update(Request $request, PackageFeature $model)
    {
        $this->authorize('update'.$this->model);

        $data = $request->validate([
            'package_id' => 'required|exists:packages,id',
            'label' => 'required|string|max:255',
            'value' => 'nullable|string|max:500',
            'nomor' => 'nullable|integer|min:0',
        ]);

        $model->update($data);
        $model->load('package');

        return $this->responseWithSuccess($model);
    }

    public function destroy(PackageFeature $model)
    {
        $this->authorize('delete'.$this->model);

        return $this->responseWithSuccess($model->delete());
    }
}
