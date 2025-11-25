<?php

namespace App\Http\Responses;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Laravel\Fortify\Contracts\RegisterResponse as RegisterResponseContract;

class RegisterResponse implements RegisterResponseContract
{
    /**
     * Create an HTTP response that represents the object.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function toResponse($request): RedirectResponse|JsonResponse
    {
        $user = Auth::user();

        if ($user instanceof User) {
            // Redirect sellers to verification page to upload certificates
            if ($user->isSeller()) {
                return redirect()->route('seller.verification.show');
            }

            // Redirect buyers to registration success page
            return redirect()->route('registration.success');
        }

        return redirect()->route('home');
    }
}
