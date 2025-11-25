<?php

namespace App\Actions\Fortify;

use Illuminate\Auth\Events\Failed;
use Illuminate\Contracts\Auth\StatefulGuard;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Fortify;
use Laravel\Fortify\LoginRateLimiter;

class AttemptToAuthenticate
{
    /**
     * The guard implementation.
     *
     * @var \Illuminate\Contracts\Auth\StatefulGuard
     */
    protected $guard;

    /**
     * The login rate limiter instance.
     *
     * @var \Laravel\Fortify\LoginRateLimiter
     */
    protected $limiter;

    /**
     * Create a new controller instance.
     *
     * @param  \Illuminate\Contracts\Auth\StatefulGuard  $guard
     * @param  \Laravel\Fortify\LoginRateLimiter  $limiter
     * @return void
     */
    public function __construct(StatefulGuard $guard, LoginRateLimiter $limiter)
    {
        $this->guard = $guard;
        $this->limiter = $limiter;
    }

    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  callable  $next
     * @return mixed
     */
    public function handle($request, $next)
    {
        if ($this->guard->attempt(
            $request->only(Fortify::username(), 'password'),
            $request->boolean('remember')
        )) {
            $user = $this->guard->user();

            // Check account status
            if ($user->status_akun === 'suspended') {
                $this->guard->logout();
                throw ValidationException::withMessages([
                    Fortify::username() => ['Your account has been suspended. Please contact support for assistance.'],
                ]);
            }

            if ($user->status_akun === 'pending') {
                // Check if seller has pending verification
                if ($user->isSeller()) {
                    $penjual = $user->penjual;

                    if ($penjual && $penjual->verification_status === 'rejected') {
                        $this->guard->logout();
                        $message = 'Your seller verification has been rejected';
                        if ($penjual->verification_notes) {
                            $message .= ': ' . $penjual->verification_notes;
                        }
                        throw ValidationException::withMessages([
                            Fortify::username() => [$message],
                        ]);
                    }

                    $this->guard->logout();
                    throw ValidationException::withMessages([
                        Fortify::username() => ['Your seller account is pending verification. You will receive an email once approved.'],
                    ]);
                }
            }

            // Authentication successful, continue
            return $next($request);
        }

        $this->fireFailedEvent($request);

        return $this->throwFailedAuthenticationException($request);
    }

    /**
     * Fire the failed authentication attempt event.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return void
     */
    protected function fireFailedEvent($request)
    {
        event(new Failed(config('fortify.guard'), null, [
            Fortify::username() => $request->{Fortify::username()},
            'password' => $request->password,
        ]));
    }

    /**
     * Throw a failed authentication validation exception.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return void
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function throwFailedAuthenticationException($request)
    {
        $this->limiter->increment($request);

        throw ValidationException::withMessages([
            Fortify::username() => [trans('auth.failed')],
        ]);
    }
}
