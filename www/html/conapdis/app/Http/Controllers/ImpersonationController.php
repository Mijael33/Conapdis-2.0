<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\AuditLog;

class ImpersonationController extends Controller
{
    public function stop(Request $request)
    {
        if (session()->has('impersonate_original_user')) {
            $originalUserId = session('impersonate_original_user');
            $targetUserId = session('impersonating_user_id');
            $returnTo = session('impersonate_return_to');

            // Audit log
            try {
                AuditLog::create([
                    'description' => 'impersonation_stopped',
                    'subject_id' => $targetUserId,
                    'subject_type' => 'user',
                    'user_id' => $originalUserId,
                    'properties' => [
                        'original_user_id' => $originalUserId,
                        'target_user_id' => $targetUserId,
                    ],
                    'host' => $request->ip(),
                ]);
            } catch (\Throwable $t) {
                // noop
            }

            Auth::loginUsingId($originalUserId);
            session()->forget(['impersonate_original_user', 'impersonating_user_id', 'impersonate_original_name', 'impersonate_return_to']);
            if ($returnTo) {
                return redirect($returnTo)->with('status', 'Has vuelto a tu sesión.');
            }
        }
        return redirect()->route('admin.home')->with('status', 'Has vuelto a tu sesión.');
    }
}
