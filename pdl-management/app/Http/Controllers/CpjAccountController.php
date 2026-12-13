<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CpjAccountController extends Controller
{
    public function index(Request $request)
    {
        $this->authorizeParalegal($request);

        $users = User::query()
            ->latest()
            ->paginate(15);

        return view('cpj.accounts.index', compact('users'));
    }

    public function approve(Request $request, User $user)
    {
        $this->authorizeParalegal($request);

        abort_if(
            $request->user()->id === $user->id,
            403
        );

        abort_unless(
            in_array($user->role, [
                'paralegal',
                'rehabilitation',
                'records'
            ], true),
            422
        );

        $updated = User::whereKey($user->id)
            ->where('status', 'pending')
            ->update([
                'status' => 'approved',
                'approved_by' => $request->user()->id,
                'approved_at' => now(),
            ]);

        abort_unless($updated === 1, 409);

        Log::info('CPJ account approved', [
            'actor_id' => $request->user()->id,
            'target_id' => $user->id,
        ]);

        return back()->with(
            'success',
            'Account approved successfully.'
        );
    }

    public function reject(Request $request, User $user)
    {
        $this->authorizeParalegal($request);

        abort_if(
            $request->user()->id === $user->id,
            403
        );

        $updated = User::whereKey($user->id)
            ->where('status', 'pending')
            ->update([
                'status' => 'rejected',
            ]);

        abort_unless($updated === 1, 409);

        Log::info('CPJ account rejected', [
            'actor_id' => $request->user()->id,
            'target_id' => $user->id,
        ]);

        return back()->with(
            'success',
            'Account rejected.'
        );
    }

    public function suspend(Request $request, User $user)
    {
        $this->authorizeParalegal($request);

        abort_if(
            $request->user()->id === $user->id,
            403,
            'You cannot suspend your own account.'
        );

        // Paralegal suspension requires a separate
        // authorized administrative procedure.
        abort_if(
            $user->role === 'paralegal',
            403,
            'Paralegal accounts cannot be suspended here.'
        );

        $updated = User::whereKey($user->id)
            ->where('status', 'approved')
            ->update([
                'status' => 'suspended',
            ]);

        abort_unless($updated === 1, 409);

        Log::info('CPJ account suspended', [
            'actor_id' => $request->user()->id,
            'target_id' => $user->id,
        ]);

        return back()->with(
            'success',
            'Account suspended.'
        );
    }

    private function authorizeParalegal(Request $request): void
    {
        abort_unless(
            $request->user() &&
            $request->user()->role === 'paralegal' &&
            $request->user()->status === 'approved',
            403
        );
    }
}
