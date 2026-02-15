<?php

namespace App\Http\Controllers\Api\V1\Package;

use App\Http\Controllers\Controller;
use App\Models\Package\PackagePayment;
use App\Models\Package\PackageRegistration;
use App\Traits\WithGetFilterDataApi;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PackagePaymentController extends Controller
{
    use WithGetFilterDataApi;

    protected string $model = PackagePayment::class;

    public function index(Request $request)
    {
        $this->authorize('view'.$this->model);

        $model = PackagePayment::query()
            ->with(['packageRegistration.package', 'packageRegistration.user', 'approvedByUser'])
            ->when($request->package_registration_id, fn ($q) => $q->where('package_registration_id', $request->package_registration_id))
            ->when($request->status, fn ($q) => $q->where('status', $request->status));

        $model = $this->getDataWithFilter(
            model: $model,
            searchBy: ['status', 'payment_method'],
            orderBy: $request?->orderBy ?? 'created_at',
            order: $request?->order ?? 'desc',
            paginate: $request?->paginate ?? 10,
            searchBySpecific: $request?->searchBySpecific ?? '',
            s: $request?->search ?? '',
        );

        return $this->responseWithSuccess($model);
    }

    public function show(PackagePayment $model)
    {
        $this->authorize('show'.$this->model);

        $model->load(['packageRegistration.package', 'packageRegistration.user', 'approvedByUser']);

        return $this->responseWithSuccess($model);
    }

    public function store(Request $request)
    {
        $this->authorize('create'.$this->model);

        $data = $request->validate([
            'package_registration_id' => 'required|exists:package_registrations,id',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'nullable|string|max:100',
            'proof_file' => 'nullable|string|max:500',
            'notes' => 'nullable|string',
            'paid_at' => 'nullable|date',
        ]);

        $data['status'] = PackagePayment::STATUS_PENDING;

        $model = PackagePayment::create($data);
        $model->load(['packageRegistration.package', 'packageRegistration.user']);

        return $this->responseWithCreated($model);
    }

    public function update(Request $request, PackagePayment $model)
    {
        $this->authorize('update'.$this->model);

        $data = $request->validate([
            'package_registration_id' => 'required|exists:package_registrations,id',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'nullable|string|max:100',
            'proof_file' => 'nullable|string|max:500',
            'notes' => 'nullable|string',
            'paid_at' => 'nullable|date',
        ]);

        $model->update($data);
        $model->load(['packageRegistration.package', 'packageRegistration.user', 'approvedByUser']);

        return $this->responseWithSuccess($model);
    }

    public function destroy(PackagePayment $model)
    {
        $this->authorize('delete'.$this->model);

        return $this->responseWithSuccess($model->delete());
    }

    /**
     * Manual approval: set status to approved or rejected
     */
    public function approve(Request $request, PackagePayment $model)
    {
        $this->authorize('update'.$this->model);

        if (! $model->isPending()) {
            return $this->responseWithError('Payment already processed.', 422);
        }

        $data = $request->validate([
            'status' => 'required|string|in:approved,rejected',
            'notes' => 'nullable|string',
        ]);

        $model->update([
            'status' => $data['status'],
            'notes' => array_key_exists('notes', $data) ? $data['notes'] : $model->notes,
            'approved_at' => now(),
            'approved_by' => auth()->id(),
        ]);

        if ($data['status'] === PackagePayment::STATUS_APPROVED) {
            $registration = PackageRegistration::find($model->package_registration_id);
            if ($registration) {
                $activeFrom = now()->toDateString();
                $period = $registration->billing_period ?? 'monthly';
                $activeUntil = $period === 'yearly'
                    ? Carbon::parse($activeFrom)->addYear()->toDateString()
                    : Carbon::parse($activeFrom)->addMonth()->toDateString();
                $registration->update([
                    'active_from' => $activeFrom,
                    'active_until' => $activeUntil,
                ]);
            }
        }

        $model->load(['packageRegistration.package', 'packageRegistration.user', 'approvedByUser']);

        return $this->responseWithSuccess($model);
    }
}
