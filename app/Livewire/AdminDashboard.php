<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Http;

class AdminDashboard extends Component
{
    public array $me = [];

    public function mount()
    {
        if ($token = session('api_token')) {
            $res = Http::withToken($token)->get(url('/api/me'));
            $this->me = $res->ok() ? $res->json() : [];
        }
    }

    public function render()
    {
        return view('livewire.admin-dashboard');
    }
}
