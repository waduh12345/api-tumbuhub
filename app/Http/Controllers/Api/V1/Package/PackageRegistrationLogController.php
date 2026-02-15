<?php

namespace App\Http\Controllers\Api\V1\Package;

use App\Http\Controllers\Controller;
use App\Models\Package\PackageRegistration;
use App\Models\Package\PackageRegistrationLog;
use App\Traits\WithGetFilterDataApi;
use Illuminate\Http\Request;

class PackageRegistrationLogController extends Controller
{
    use WithGetFilterDataApi;

    protected string $model = PackageRegistrationLog::class;

    public function index(Request $request)
    {
        $this->authorize('view'.$this->model);

        $query = PackageRegistrationLog::query()
            ->with('packageRegistration.package')
            ->when($request->package_registration_id, fn ($q) => $q->where('package_registration_id', $request->package_registration_id));

        $data = $this->getDataWithFilter(
            model: $query,
            searchBy: ['action', 'notes'],
            orderBy: $request?->orderBy ?? 'created_at',
            order: $request?->order ?? 'desc',
            paginate: $request?->paginate ?? 10,
            searchBySpecific: $request?->searchBySpecific ?? '',
            s: $request?->search ?? '',
        );

        return $this->responseWithSuccess($data);
    }

    public function show(PackageRegistrationLog $model)
    {
        $this->authorize('show'.$this->model);

        $model->load('packageRegistration.package');

        return $this->responseWithSuccess($model);
    }

    public function store(Request $request)
    {
        $this->authorize('create'.$this->model);

        $data = $request->validate([
            'package_registration_id' => 'required|exists:package_registrations,id',
            'action' => 'nullable|string|max:64',
            'delta_users' => 'nullable|integer|min:0',
            'delta_campaigns' => 'nullable|integer|min:0',
            'notes' => 'nullable|string|max:500',
        ]);

        $registration = PackageRegistration::with('package')->findOrFail($data['package_registration_id']);
        $package = $registration->package;

        $limitUsers = $package->max_users ?? 0;
        $limitCampaigns = $package->max_campaigns ?? 0;

        $deltaUsers = (int) ($data['delta_users'] ?? 0);
        $deltaCampaigns = (int) ($data['delta_campaigns'] ?? 0);

        $newUsedUsers = max(0, $registration->used_users + $deltaUsers);
        $newUsedCampaigns = max(0, $registration->used_campaigns + $deltaCampaigns);

        $log = PackageRegistrationLog::create([
            'package_registration_id' => $registration->id,
            'limit_users' => $limitUsers,
            'limit_campaigns' => $limitCampaigns,
            'used_users' => $newUsedUsers,
            'used_campaigns' => $newUsedCampaigns,
            'action' => $data['action'] ?? 'manual',
            'notes' => $data['notes'] ?? null,
        ]);

        $registration->update([
            'used_users' => $newUsedUsers,
            'used_campaigns' => $newUsedCampaigns,
        ]);

        $log->load('packageRegistration.package');

        return $this->responseWithCreated($log);
    }

    public function update(Request $request, PackageRegistrationLog $model)
    {
        $this->authorize('update'.$this->model);

        $data = $request->validate([
            'action' => 'nullable|string|max:64',
            'notes' => 'nullable|string|max:500',
        ]);

        $model->update(array_filter($data));
        $model->load('packageRegistration.package');

        return $this->responseWithSuccess($model);
    }

    public function destroy(PackageRegistrationLog $model)
    {
        $this->authorize('delete'.$this->model);

        return $this->responseWithSuccess($model->delete());
    }

    /**
     * Summary usage untuk satu package registration: limit + used + list log terakhir.
     */
    public function usageSummary(PackageRegistration $model)
    {
        $this->authorize('show'.\App\Models\Package\PackageRegistration::class);

        $model->load(['package', 'logs' => fn ($q) => $q->latest('created_at')->limit(20)]);

        $summary = [
            'package_registration_id' => $model->id,
            'limit_users' => $model->package->max_users,
            'limit_campaigns' => $model->package->max_campaigns,
            'used_users' => $model->used_users,
            'used_campaigns' => $model->used_campaigns,
            'logs' => $model->logs,
        ];

        return $this->responseWithSuccess($summary);
    }
}
