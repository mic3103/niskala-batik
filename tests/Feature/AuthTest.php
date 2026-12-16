<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('login page offers login and registration in one page', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('Masuk')
        ->assertSee('Daftar')
        ->assertSee('name="username"', false)
        ->assertSee('name="phoneNumber"', false)
        ->assertDontSee('name="address"', false)
        ->assertSee(route('register'));
});

test('users can register, log out, and log in', function () {
    $this->post(route('register'), [
        'username' => 'batik-user',
        'phoneNumber' => '081234567890',
        'password' => 'secret-password',
        'password_confirmation' => 'secret-password',
    ])->assertRedirect(route('dashboard.index'));

    $user = User::where('username', 'batik-user')->firstOrFail();
    $this->assertSame('081234567890', $user->phoneNumber);
    $this->assertNull($user->address);
    $this->assertSame('user', $user->role);
    $this->assertNotSame('secret-password', $user->password);
    $this->assertAuthenticatedAs($user);
    $this->get(route('home'))->assertSee('img/blankPP.png');
    $this->get(route('dashboard.index'))->assertOk()->assertSee('Dashboard Saya');

    $this->post(route('logout'))
        ->assertRedirect(route('home'));
    $this->assertGuest();

    $this->post(route('login.store'), [
        'username' => 'batik-user',
        'password' => 'secret-password',
    ])->assertRedirect(route('dashboard.index'));

    $this->assertAuthenticatedAs($user);
});

test('registration requires a phone number', function () {
    $this->from(route('login'))->post(route('register'), [
        'username' => 'batik-user',
        'password' => 'secret-password',
        'password_confirmation' => 'secret-password',
    ])->assertRedirect(route('login'))
        ->assertSessionHasErrorsIn('register', ['phoneNumber']);

    $this->assertDatabaseCount('acc', 0);
});

test('registration rejects a phone number already used by another account', function () {
    User::create([
        'username' => 'existing-user',
        'phoneNumber' => '081234567890',
        'password' => 'secret-password',
        'role' => 'user',
    ]);

    $this->from(route('login'))->post(route('register'), [
        'username' => 'new-user',
        'phoneNumber' => '081234567890',
        'password' => 'secret-password',
        'password_confirmation' => 'secret-password',
    ])->assertRedirect(route('login'))
        ->assertSessionHasErrorsIn('register', ['phoneNumber']);

    $this->assertDatabaseCount('acc', 1);
});
