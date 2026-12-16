<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function edit(): View
    {
        return view('dashboard.profile');
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validate([
            'username' => [
                'required',
                'string',
                'max:15',
                Rule::unique('acc', 'username')->ignore($user->userID, 'userID'),
            ],
            'address' => ['required', 'string', 'max:10000'],
            'password' => ['nullable', 'confirmed', Password::min(8)],
        ]);

        $user->username = $validated['username'];
        $user->address = $validated['address'];
        if (! empty($validated['password'])) {
            $user->password = $validated['password'];
        }
        $user->save();

        return redirect()->route('dashboard.profile.edit')->with('status', 'Profil berhasil diperbarui.');
    }
}
