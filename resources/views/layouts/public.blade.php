<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Zenith & Co</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-gray-50 min-h-screen text-essence antialiased flex flex-col">
  <header class="bg-white border-b border-gray-200 shadow-sm sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4">
      <div class="h-16 flex items-center justify-between">
        <!-- Logo -->
        <a href="{{ route('home') }}" class="flex items-center gap-2 group">
          <div class="w-8 h-8 bg-navy rounded-lg flex items-center justify-center">
            <span class="text-ivory font-bold text-sm">Z</span>
          </div>
          <span class="text-xl font-serif text-navy group-hover:text-opacity-80 transition">Zenith & Co</span>
        </a>

        <!-- Desktop Navigation -->
        <nav class="hidden md:flex items-center gap-8">
          <a href="#" class="text-sm font-medium text-gray-700 hover:text-navy transition-colors relative group">
            Shop
            <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-navy group-hover:w-full transition-all"></span>
          </a>
          <a href="#" class="text-sm font-medium text-gray-700 hover:text-navy transition-colors relative group">
            About
            <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-navy group-hover:w-full transition-all"></span>
          </a>
          <a href="#" class="text-sm font-medium text-gray-700 hover:text-navy transition-colors relative group">
            Contact
            <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-navy group-hover:w-full transition-all"></span>
          </a>
        </nav>

        <!-- User Actions -->
        <div class="flex items-center gap-3">
          @auth
            <!-- User Menu -->
            <div class="hidden sm:flex items-center gap-3">
              @if (auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 text-sm font-medium text-gray-700 hover:text-navy transition-colors">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                  </svg>
                  <span>Admin</span>
                </a>
              @else
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 text-sm font-medium text-gray-700 hover:text-navy transition-colors">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                  </svg>
                  <span>Dashboard</span>
                </a>
              @endif
              <span class="text-gray-300">|</span>
            </div>
            
            <form action="{{ route('user.logout') }}" method="POST" class="inline">
              @csrf
              <button class="flex items-center gap-2 text-sm font-medium text-gray-700 hover:text-red-600 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                <span class="hidden sm:inline">Logout</span>
              </button>
            </form>
          @endauth

          @guest
            <a href="{{ route('user.login') }}" class="flex items-center gap-2 text-sm font-medium text-gray-700 hover:text-navy transition-colors">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
              </svg>
              <span>Login</span>
            </a>
            <a href="{{ route('register') ?? '#' }}" class="flex items-center gap-2 text-sm font-medium px-4 py-2 rounded-lg bg-navy text-ivory hover:bg-opacity-90 transition-all shadow-sm hover:shadow-md">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
              </svg>
              <span>Register</span>
            </a>
          @endguest

          <!-- Mobile Menu Button -->
          <button class="md:hidden p-2 text-gray-700 hover:text-navy transition-colors" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
          </button>
        </div>
      </div>

      <!-- Mobile Navigation -->
      <div id="mobile-menu" class="hidden md:hidden border-t border-gray-200 py-4">
        <nav class="flex flex-col space-y-3">
          <a href="#" class="text-sm font-medium text-gray-700 hover:text-navy transition-colors px-2 py-1">Shop</a>
          <a href="#" class="text-sm font-medium text-gray-700 hover:text-navy transition-colors px-2 py-1">About</a>
          <a href="#" class="text-sm font-medium text-gray-700 hover:text-navy transition-colors px-2 py-1">Contact</a>
          @auth
            @if (auth()->user()->isAdmin())
              <a href="{{ route('admin.dashboard') }}" class="text-sm font-medium text-gray-700 hover:text-navy transition-colors px-2 py-1 sm:hidden">Admin Dashboard</a>
            @else
              <a href="{{ route('dashboard') }}" class="text-sm font-medium text-gray-700 hover:text-navy transition-colors px-2 py-1 sm:hidden">My Dashboard</a>
            @endif
          @endauth
        </nav>
      </div>
    </div>
  </header>

  <main class="flex-1 py-10">
    @yield('content')
  </main>

  <footer class="bg-white border-t border-gray-200 mt-auto">
    <div class="max-w-7xl mx-auto px-4 py-8">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
        <!-- Brand -->
        <div class="col-span-1 md:col-span-2">
          <div class="flex items-center gap-2 mb-4">
            <div class="w-8 h-8 bg-navy rounded-lg flex items-center justify-center">
              <span class="text-ivory font-bold text-sm">Z</span>
            </div>
            <span class="text-xl font-serif text-navy">Zenith & Co</span>
          </div>
          <p class="text-sm text-gray-600 mb-4 max-w-md">
            Curating premium products and exceptional experiences for the modern lifestyle.
          </p>
          <div class="flex items-center gap-4">
            <a href="#" class="text-gray-400 hover:text-navy transition-colors">
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
              </svg>
            </a>
            <a href="#" class="text-gray-400 hover:text-navy transition-colors">
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
              </svg>
            </a>
            <a href="#" class="text-gray-400 hover:text-navy transition-colors">
              <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 0C8.74 0 8.333.015 7.053.072 5.775.132 4.905.333 4.14.63c-.789.306-1.459.717-2.126 1.384S.935 3.35.63 4.14C.333 4.905.131 5.775.072 7.053.012 8.333 0 8.74 0 12s.015 3.667.072 4.947c.06 1.277.261 2.148.558 2.913.306.788.717 1.459 1.384 2.126.667.666 1.336 1.079 2.126 1.384.766.296 1.636.499 2.913.558C8.333 23.988 8.74 24 12 24s3.667-.015 4.947-.072c1.277-.06 2.148-.262 2.913-.558.788-.306 1.459-.718 2.126-1.384.666-.667 1.079-1.335 1.384-2.126.296-.765.499-1.636.558-2.913.06-1.28.072-1.687.072-4.947s-.015-3.667-.072-4.947c-.06-1.277-.262-2.149-.558-2.913-.306-.789-.718-1.459-1.384-2.126C21.319 1.347 20.651.935 19.86.63c-.765-.297-1.636-.499-2.913-.558C15.667.012 15.26 0 12 0zm0 2.16c3.203 0 3.585.016 4.85.071 1.17.055 1.805.249 2.227.415.562.217.96.477 1.382.896.419.42.679.819.896 1.381.164.422.36 1.057.413 2.227.057 1.266.07 1.646.07 4.85s-.015 3.585-.074 4.85c-.061 1.17-.256 1.805-.421 2.227-.224.562-.479.96-.899 1.382-.419.419-.824.679-1.38.896-.42.164-1.065.36-2.235.413-1.274.057-1.649.07-4.859.07-3.211 0-3.586-.015-4.859-.074-1.171-.061-1.816-.256-2.236-.421-.569-.224-.96-.479-1.379-.899-.421-.419-.69-.824-.9-1.38-.165-.42-.359-1.065-.42-2.235-.045-1.26-.061-1.649-.061-4.844 0-3.196.016-3.586.061-4.861.061-1.17.255-1.814.42-2.234.21-.57.479-.96.9-1.381.419-.419.81-.689 1.379-.898.42-.166 1.051-.361 2.221-.421 1.275-.045 1.65-.06 4.859-.06l.045.03zm0 3.678c-3.405 0-6.162 2.76-6.162 6.162 0 3.405 2.76 6.162 6.162 6.162 3.405 0 6.162-2.76 6.162-6.162 0-3.405-2.76-6.162-6.162-6.162zM12 16c-2.21 0-4-1.79-4-4s1.79-4 4-4 4 1.79 4 4-1.79 4-4 4zm7.846-10.405c0 .795-.646 1.44-1.44 1.44-.795 0-1.44-.646-1.44-1.44 0-.794.646-1.439 1.44-1.439.793-.001 1.44.645 1.44 1.439z"/>
              </svg>
            </a>
          </div>
        </div>

        <!-- Quick Links -->
        <div>
          <h3 class="text-sm font-semibold text-navy mb-4">Quick Links</h3>
          <ul class="space-y-2 text-sm">
            <li><a href="#" class="text-gray-600 hover:text-navy transition-colors">Shop</a></li>
            <li><a href="#" class="text-gray-600 hover:text-navy transition-colors">About Us</a></li>
            <li><a href="#" class="text-gray-600 hover:text-navy transition-colors">Contact</a></li>
            <li><a href="#" class="text-gray-600 hover:text-navy transition-colors">FAQs</a></li>
          </ul>
        </div>

        <!-- Support -->
        <div>
          <h3 class="text-sm font-semibold text-navy mb-4">Support</h3>
          <ul class="space-y-2 text-sm">
            <li><a href="#" class="text-gray-600 hover:text-navy transition-colors">Shipping Info</a></li>
            <li><a href="#" class="text-gray-600 hover:text-navy transition-colors">Returns</a></li>
            <li><a href="#" class="text-gray-600 hover:text-navy transition-colors">Privacy Policy</a></li>
            <li><a href="#" class="text-gray-600 hover:text-navy transition-colors">Terms of Service</a></li>
          </ul>
        </div>
      </div>

      <!-- Copyright -->
      <div class="border-t border-gray-200 pt-6 text-center">
        <p class="text-xs text-gray-500">
          © {{ date('Y') }} Zenith & Co. All rights reserved.
        </p>
      </div>
    </div>
  </footer>
</body>
</html>