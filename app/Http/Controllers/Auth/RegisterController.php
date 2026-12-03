<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function __construct(private readonly CartService $carts) {}

    public function create(): View
    {
        return view('auth.register');
    }

    public function store(RegisterRequest $request): RedirectResponse
    {
        $guestSessionId = $request->session()->getId();

        $user = User::query()->create($request->validated());

        Auth::guard('web')->login($user);
        $request->session()->regenerate();

        $this->carts->mergeGuestCart($user, $guestSessionId);

        return redirect()
            ->route('home')
            ->with('status', 'Аккаунт создан. Добро пожаловать!');
    }
}
