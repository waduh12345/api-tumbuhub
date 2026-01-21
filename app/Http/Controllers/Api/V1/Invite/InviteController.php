<?php

namespace App\Http\Controllers\Api\V1\Invite;

use App\Http\Controllers\Controller;
use App\Models\Program\Program;
use App\Models\Program\ProgramSales;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class InviteController extends Controller
{
    public function invite(Request $request, Program $program)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        Notification::route('mail', $request->email)
            ->notify(new \App\Notifications\InviteNotification(
                program: $program,
                email: $request->email,
                subject: 'You are invited to join a program',
            ));

        return $this->responseWithSuccess();
    }

    public function acceptInvite(Request $request, Program $program, $email)
    {
        // Check if the signature is valid
        if (! $request->hasValidSignature()) {
            abort(401);
        }

        // Check if email already registered
        $sales = ProgramSales::query()
            ->where('program_id', $program->id)
            ->where('email', $email)
            ->first();

        if (! $sales) {
            ProgramSales::create([
                'program_id' => $program->id,
                'email' => $email,
                'status' => true,
            ]);
        }

        // Check user already registered
        $user = User::where('email', $email)->first();
        if (! $user) {
            // Create user
            $user = User::create([
                'name' => explode('@', $email)[0],
                'email' => $email,
                'password' => 'secretpassword', // User should change password later
            ]);
        }

        // Add role sales
        $user->syncRoles(['sales']);

        return view('invite.accept', [
            'program' => $program,
            'user' => $user,
        ]);
    }
}
