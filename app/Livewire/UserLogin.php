<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Http;

class UserLogin extends Component
{
    public string $email = '';
    public string $password = '';

    public function login()
    {
        $this->validate([
            'email'    => ['required','email'],
            'password' => ['required'],
        ]);

        $res = Http::post(url('/api/login'), [
            'email'    => $this->email,
            'password' => $this->password,
        ]);

        if (! $res->successful()) {
            session()->flash('error', 'Invalid credentials');
            return;
        }

        $data = $res->json();

        session([
            'api_token'  => $data['token'],
            'user_role'  => $data['user']['role'] ?? 'user',
            'user_name'  => $data['user']['name'] ?? '',
            'user_email' => $data['user']['email'] ?? '',
        ]);

        return redirect()->route('user.dashboard');
    }

    public function render()
    {
        return view('livewire.user-login');
    }
}
