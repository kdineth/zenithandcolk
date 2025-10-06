@extends('layouts.public')
@section('content')
<div class="min-h-screen flex items-center justify-center px-4 py-12">
  <div class="max-w-md w-full">
    <div class="bg-white border border-ether rounded-lg shadow-lg p-8">
      <div class="text-center mb-8">
        <h2 class="text-3xl font-display text-navy mb-2">Admin Login</h2>
        <p class="text-sm text-gray-600">Enter your credentials to access the dashboard</p>
      </div>
      
      @if ($errors->any())
        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
          <p class="text-sm text-red-600">{{ $errors->first() }}</p>
        </div>
      @endif
      
      <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-5">
        @csrf
        
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
          <input 
            name="email" 
            type="email" 
            value="{{ old('email') }}" 
            required 
            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-navy focus:border-transparent transition"
            placeholder="admin@example.com"
          >
        </div>
        
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
          <input 
            name="password" 
            type="password" 
            required 
            class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-navy focus:border-transparent transition"
            placeholder="••••••••"
          >
        </div>
        
        <div class="flex items-center">
          <label class="inline-flex items-center gap-2 text-sm text-gray-700 cursor-pointer">
            <input 
              type="checkbox" 
              name="remember" 
              class="w-4 h-4 border-gray-300 rounded text-navy focus:ring-2 focus:ring-navy"
            >
            <span>Remember me for 30 days</span>
          </label>
        </div>
        
        <button 
          type="submit"
          class="w-full bg-navy text-ivory rounded-lg py-3 font-medium hover:bg-opacity-90 transition-all shadow-sm hover:shadow-md"
        >
          Sign In
        </button>
      </form>
      
      <div class="mt-6 text-center">
        <p class="text-xs text-gray-500">Protected by secure authentication</p>
      </div>
    </div>
  </div>
</div>
@endsection