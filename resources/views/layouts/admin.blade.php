<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Zenith & Co — Admin</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-gray-50 min-h-screen text-essence antialiased">
  @php
    // Tiny helper to style the active nav item
    function navClass($pattern) {
      return request()->routeIs($pattern)
        ? 'flex items-center gap-3 px-4 py-3 rounded-lg bg-navy text-ivory font-medium transition-all'
        : 'flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-gray-100 transition-all';
    }
  @endphp
  
  <div class="flex min-h-screen">
    <!-- Sidebar -->
    <aside class="w-72 bg-white border-r border-gray-200 shadow-sm hidden md:flex md:flex-col">
      <div class="px-6 py-8 border-b border-gray-200">
        <a href="{{ route('admin.dashboard') }}" class="inline-block">
          <h1 class="text-3xl font-serif text-navy tracking-tight">Zenith & Co</h1>
          <p class="text-xs text-gray-500 mt-1">Admin Dashboard</p>
        </a>
      </div>
      
      <nav class="flex-1 px-4 py-6 space-y-1">
        <a href="{{ route('admin.dashboard') }}" class="{{ navClass('admin.dashboard') }}">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
          </svg>
          <span>Dashboard</span>
        </a>
        <a href="{{ route('admin.products.index') }}" class="{{ navClass('admin.products.*') }}">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
          </svg>
          <span>Products</span>
        </a>
        <a href="{{ route('admin.orders.index') }}" class="{{ navClass('admin.orders.*') }}">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
          </svg>
          <span>Orders</span>
        </a>
        <a href="{{ route('admin.users.index') }}" class="{{ navClass('admin.users.*') }}">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
          </svg>
          <span>Users</span>
        </a>
        <a href="{{ route('admin.reviews.index') }}" class="{{ navClass('admin.reviews.*') }}">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
          </svg>
          <span>Reviews</span>
        </a>
        <a href="{{ route('admin.wishlist.index') }}" class="{{ navClass('admin.wishlist.*') }}">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
          </svg>
          <span>Wishlist</span>
        </a>
      </nav>
      
      <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
        <p class="text-xs text-gray-500">© 2025 Zenith & Co</p>
      </div>
    </aside>
    
    <!-- Main -->
    <main class="flex-1 flex flex-col">
      <!-- Topbar -->
      <header class="h-16 bg-white border-b border-gray-200 shadow-sm flex items-center justify-between px-6">
        <div class="flex items-center gap-4">
          <button class="md:hidden border border-gray-300 rounded-lg px-4 py-2 hover:bg-gray-50 transition-colors" onclick="document.getElementById('mobile-drawer').classList.remove('hidden')">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
          </button>
          <div>
            <h2 class="font-display text-lg text-navy">Admin Panel</h2>
            <p class="text-xs text-gray-500">Manage your store</p>
          </div>
        </div>
        
        <div class="flex items-center gap-4">
          <div class="hidden sm:flex items-center gap-3 px-4 py-2 bg-gray-50 rounded-lg border border-gray-200">
            <div class="w-8 h-8 rounded-full bg-navy text-ivory flex items-center justify-center text-sm font-medium">
              {{ strtoupper(substr(auth()->user()->name ?? 'Admin', 0, 1)) }}
            </div>
            <div class="text-right">
              <p class="text-sm font-medium text-gray-900">{{ auth()->user()->name ?? 'Admin' }}</p>
              <p class="text-xs text-gray-500">Administrator</p>
            </div>
          </div>
          <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button class="flex items-center gap-2 text-sm text-gray-700 hover:text-navy transition-colors">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
              </svg>
              <span class="hidden sm:inline">Logout</span>
            </button>
          </form>
        </div>
      </header>
      
      <!-- Page Content -->
      <section class="p-6 flex-1 overflow-auto">
        @yield('content')
      </section>
    </main>
  </div>
  
  <!-- Mobile Drawer -->
  <div id="mobile-drawer" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" onclick="this.parentElement.classList.add('hidden')"></div>
    <div class="absolute left-0 top-0 h-full w-80 bg-white shadow-2xl flex flex-col">
      <div class="flex items-center justify-between px-6 py-6 border-b border-gray-200">
        <div>
          <h2 class="text-2xl font-serif text-navy">Zenith & Co</h2>
          <p class="text-xs text-gray-500 mt-1">Admin Dashboard</p>
        </div>
        <button class="border border-gray-300 rounded-lg p-2 hover:bg-gray-50 transition-colors" onclick="document.getElementById('mobile-drawer').classList.add('hidden')">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
          </svg>
        </button>
      </div>
      
      <nav class="flex-1 px-4 py-6 space-y-1 overflow-auto">
        <a href="{{ route('admin.dashboard') }}" class="{{ navClass('admin.dashboard') }}">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
          </svg>
          <span>Dashboard</span>
        </a>
        <a href="{{ route('admin.products.index') }}" class="{{ navClass('admin.products.*') }}">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
          </svg>
          <span>Products</span>
        </a>
        <a href="{{ route('admin.orders.index') }}" class="{{ navClass('admin.orders.*') }}">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
          </svg>
          <span>Orders</span>
        </a>
        <a href="{{ route('admin.users.index') }}" class="{{ navClass('admin.users.*') }}">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
          </svg>
          <span>Users</span>
        </a>
        <a href="{{ route('admin.reviews.index') }}" class="{{ navClass('admin.reviews.*') }}">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
          </svg>
          <span>Reviews</span>
        </a>
        <a href="{{ route('admin.wishlist.index') }}" class="{{ navClass('admin.wishlist.*') }}">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
          </svg>
          <span>Wishlist</span>
        </a>
      </nav>
      
      <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
        <p class="text-xs text-gray-500">© 2025 Zenith & Co</p>
      </div>
    </div>
  </div>
</body>
</html>