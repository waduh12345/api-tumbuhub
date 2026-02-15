<?php

namespace App\Http\Controllers\Api\V1\Package;

use App\Http\Controllers\Controller;
use App\Models\Package\PackageRegistration;
use App\Traits\WithGetFilterDataApi;
use Illuminate\Http\Request;

class PackageRegistrationController extends Controller
{
    use WithGetFilterDataApi;

    protected string $model = PackageRegistration::class;

    public function index(Request $request)
    {
        $this->authorize('view'.$this->model);

        $model = PackageRegistration::query()
            ->with(['package', 'user'])
            ->when($request->package_id, fn ($q) => $q->where('package_id', $request->package_id))
            ->when($request->user_id !== null, fn ($q) => $q->where('user_id', $request->user_id));

        $model = $this->getDataWithFilter(
            model: $model,
            searchBy: [],
            orderBy: $request?->orderBy ?? 'created_at',
            order: $request?->order ?? 'desc',
            paginate: $request?->paginate ?? 10,
            searchBySpecific: $request?->searchBySpecific ?? '',
            s: $request?->search ?? '',
        );

        return $this->responseWithSuccess($model);
    }

    public function show(PackageRegistration $model)
    {
        $this->authorize('show'.$this->model);

        $model->load(['package', 'user']);

        return $this->responseWithSuccess($model);
    }

    public function store(Request $request)
    {
        $this->authorize('create'.$this->model);

        $data = $request->validate([
            'package_id' => 'required|exists:packages,id',
            'user_id' => 'nullable|exists:users,id',
            'status' => 'nullable|boolean',
        ]);

        $data['status'] = $data['status'] ?? true;

        $model = PackageRegistration::create($data);
        $model->load(['package', 'user']);

        return $this->responseWithCreated($model);
    }

    public function update(Request $request, PackageRegistration $model)
    {
        $this->authorize('update'.$this->model);

        $data = $request->validate([
            'package_id' => 'required|exists:packages,id',
            'user_id' => 'nullable|exists:users,id',
            'status' => 'nullable|boolean',
        ]);

        $model->update($data);
        $model->load(['package', 'user']);

        return $this->responseWithSuccess($model);
    }

    public function destroy(PackageRegistration $model)
    {
        $this->authorize('delete'.$this->model);

        return $this->responseWithSuccess($model->delete());
    }
}
