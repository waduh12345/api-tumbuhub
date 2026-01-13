<?php

namespace App\Http\Controllers\Api\V1\Public;

use App\Http\Controllers\Controller;
use App\Models\Program\ProgramRegistration;
use App\Models\Program\ProgramSales;
use App\Models\User;
use App\Models\User\UserReferral;
use Illuminate\Http\Request;

class ProgramRegisterController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'program_id' => 'required|integer|exists:programs,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|numeric',
            'parameter_value' => 'nullable|string|max:255',
            'referral' => 'nullable|string|max:255|exists:users,referral',
        ]);

        // If referral is provided, get sales_id from the user
        if ($request->filled('referral')) {
            $user = User::where('referral', $request->input('referral'))->first();
            if ($user) {
                $data['sales_id'] = $user->id;
            }
        }

        unset($data['referral']);

        $model = ProgramRegistration::create($data);

        // Store referral if provided
        if (isset($user) && $user) {
            UserReferral::create([
                'referrer_id' => $user->id,
                'referrable_id' => $user->id,
                'context_type' => ProgramRegistration::class,
                'context_id' => $model->id,
            ]);
        }

        return $this->responseWithSuccess($model->load(['sales', 'referral']));
    }

    public function storeAffiliate(Request $request)
    {
        $data = $request->validate([
            'program_id' => 'required|integer|exists:programs,id',
            'email' => 'required|email|max:255',
            'is_corporate' => 'required|boolean',
        ]);

        $model = ProgramSales::create($data);

        return $this->responseWithSuccess($model);
    }
}
