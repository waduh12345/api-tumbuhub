<?php

namespace App\Http\Controllers\Api\V1\Package;

use App\Http\Controllers\Controller;
use App\Models\Package\Package;
use App\Models\Package\PackagePayment;
use App\Models\Package\PackageRegistration;
use App\Models\User;
use App\Traits\WithSaveFile;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PackageCheckoutController extends Controller
{
    use WithSaveFile;

    /**
     * Checkout: buat/update user, registration, payment.
     * Bisa dipanggil dengan atau tanpa login (user_id opsional).
     * proof_file: bisa dikirim sebagai file (form-data) atau string path (JSON).
     */
    public function __invoke(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:50',
            'office' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:1000',
            'user_id' => 'nullable|integer|exists:users,id',
            'package_id' => 'required|exists:packages,id',
            'billing_period' => 'required|string|in:monthly,yearly',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'nullable|string|max:100',
            'notes' => 'nullable|string|max:1000',
            'paid_at' => 'nullable|date',
        ]);

        $data['proof_file'] = $this->resolveProofFile($request);

        [$user, $generatedPassword] = $this->resolveUser($data);
        $registration = $this->createRegistration($data, $user);
        $payment = $this->createPayment($data, $registration);

        $payload = [
            'email' => $user->email,
            'registration_id' => $registration->id,
            'payment_id' => $payment->id,
        ];

        if ($generatedPassword !== null) {
            $payload['password'] = $generatedPassword;
        }

        $token = $user->createToken('checkout')->plainTextToken;
        $payload['token'] = $token;

        return $this->responseWithCreated($payload, 'Checkout berhasil.');
    }

    private function resolveProofFile(Request $request): ?string
    {
        if ($request->hasFile('proof_file')) {
            $request->validate([
                'proof_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf,webp|max:10240',
            ]);
            return $this->saveFile(
                $request->file('proof_file'),
                'package-payments',
                'proof'
            );
        }

        if ($request->filled('proof_file') && is_string($request->input('proof_file'))) {
            $request->validate([
                'proof_file' => 'nullable|string|max:500',
            ]);
            return $request->input('proof_file');
        }

        return null;
    }

    /**
     * @return array{0: User, 1: string|null} [user, generatedPassword]
     */
    private function resolveUser(array $data): array
    {
        $userId = $data['user_id'] ?? null;

        if ($userId && auth('sanctum')->check() && (int) auth('sanctum')->id() === (int) $userId) {
            $user = User::findOrFail($userId);
            $user->update([
                'name' => $data['name'],
                'phone' => $data['phone'],
                'office' => $data['office'] ?? $user->office,
                'address' => $data['address'] ?? $user->address,
            ]);

            return [$user, null];
        }

        $existing = User::where('email', $data['email'])->first();
        if ($existing) {
            $existing->update([
                'name' => $data['name'],
                'phone' => $data['phone'],
                'office' => $data['office'] ?? $existing->office,
                'address' => $data['address'] ?? $existing->address,
            ]);

            return [$existing, null];
        }

        $password = Str::password(12);
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'office' => $data['office'] ?? null,
            'address' => $data['address'] ?? null,
            'password' => $password,
            'referral' => randomString(12, false),
            'status' => \App\Enums\UserStatusEnum::ACTIVE,
        ]);

        return [$user, $password];
    }

    private function createRegistration(array $data, User $user): PackageRegistration
    {
        Package::findOrFail($data['package_id']);

        return PackageRegistration::create([
            'package_id' => $data['package_id'],
            'user_id' => $user->id,
            'status' => true,
            'billing_period' => $data['billing_period'],
        ]);
    }

    private function createPayment(array $data, PackageRegistration $registration): PackagePayment
    {
        return PackagePayment::create([
            'package_registration_id' => $registration->id,
            'amount' => $data['amount'],
            'payment_method' => $data['payment_method'] ?? null,
            'proof_file' => $data['proof_file'] ?? null,
            'notes' => $data['notes'] ?? null,
            'paid_at' => isset($data['paid_at']) ? $data['paid_at'] : null,
            'status' => PackagePayment::STATUS_PENDING,
        ]);
    }
}
