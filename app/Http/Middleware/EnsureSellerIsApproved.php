<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureSellerIsApproved
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        // If user is a seller, check their status
        if ($user && $user->isSeller()) {
            // Check if seller is pending or suspended
            if ($user->status_akun !== 'active') {
                Auth::logout();

                $message = 'Your seller account is pending verification. You will receive an email once approved.';

                if ($user->status_akun === 'suspended') {
                    // Check if it's due to rejection
                    $penjual = $user->penjual;
                    if ($penjual && $penjual->verification_status === 'rejected') {
                        $message = 'Your seller verification has been rejected';
                        if ($penjual->verification_notes) {
                            $message .= ': ' . $penjual->verification_notes;
                        }
                    } else {
                        $message = 'Your account has been suspended. Please contact support for assistance.';
                    }
                }

                return redirect()->route('login')->withErrors(['email' => $message]);
            }
        }

        return $next($request);
    }
}
