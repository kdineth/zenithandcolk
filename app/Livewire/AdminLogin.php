<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Http;

class AdminLogin extends Component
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
        $role = $data['user']['role'] ?? 'user';

        if ($role !== 'admin') {
            session()->flash('error', 'Admin account required');
            return;
        }

        session([
            'api_token'  => $data['token'],
            'user_role'  => $role,
            'user_name'  => $data['user']['name'] ?? '',
            'user_email' => $data['user']['email'] ?? '',
        ]);

        return redirect()->route('admin.dashboard');
    }

    public function render()
    {
        return view('livewire.admin-login');
    }
}
