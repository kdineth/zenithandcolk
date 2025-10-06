@extends('layouts.admin')
@section('content')
  <div class="mb-8">
    <h2 class="text-3xl font-display text-navy mb-2">Admin Dashboard</h2>
    <p class="text-gray-600">Manage your store, products, and customers</p>
  </div>

  <!-- Stats Overview -->
  <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 hover:shadow-md transition-shadow">
      <div class="flex items-center justify-between mb-4">
        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
          <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
          </svg>
        </div>
        <span class="text-xs font-medium text-green-600 bg-green-50 px-2 py-1 rounded">+12%</span>
      </div>
      <h3 class="text-2xl font-bold text-navy mb-1">248</h3>
      <p class="text-sm text-gray-600">Total Products</p>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 hover:shadow-md transition-shadow">
      <div class="flex items-center justify-between mb-4">
        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
          <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
          </svg>
        </div>
        <span class="text-xs font-medium text-green-600 bg-green-50 px-2 py-1 rounded">+8%</span>
      </div>
      <h3 class="text-2xl font-bold text-navy mb-1">142</h3>
      <p class="text-sm text-gray-600">Active Orders</p>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 hover:shadow-md transition-shadow">
      <div class="flex items-center justify-between mb-4">
        <div class="w-12 h-12 bg-amber-100 rounded-lg flex items-center justify-center">
          <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
          </svg>
        </div>
        <span class="text-xs font-medium text-green-600 bg-green-50 px-2 py-1 rounded">+24%</span>
      </div>
      <h3 class="text-2xl font-bold text-navy mb-1">1,847</h3>
      <p class="text-sm text-gray-600">Total Users</p>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-6 hover:shadow-md transition-shadow">
      <div class="flex items-center justify-between mb-4">
        <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
          <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
          </svg>
        </div>
        <span class="text-xs font-medium text-green-600 bg-green-50 px-2 py-1 rounded">+5%</span>
      </div>
      <h3 class="text-2xl font-bold text-navy mb-1">324</h3>
      <p class="text-sm text-gray-600">Wishlist Items</p>
    </div>
  </div>

  <!-- Management Cards -->
  <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Product Management -->
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden hover:shadow-lg transition-shadow">
      <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-6 border-b border-blue-200">
        <div class="flex items-center gap-3 mb-2">
          <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
            </svg>
          </div>
          <h3 class="text-xl font-semibold text-navy">Product Management</h3>
        </div>
        <p class="text-sm text-gray-700">Add, view, update or delete product listings</p>
      </div>
      <div class="p-6 space-y-3">
        <a href="#" class="flex items-center justify-between w-full bg-gray-50 hover:bg-navy text-gray-800 hover:text-ivory rounded-lg px-4 py-3 transition-all group">
          <span class="font-medium">Add Product</span>
          <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
          </svg>
        </a>
        <a href="#" class="flex items-center justify-between w-full bg-gray-50 hover:bg-navy text-gray-800 hover:text-ivory rounded-lg px-4 py-3 transition-all group">
          <span class="font-medium">View Products</span>
          <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
          </svg>
        </a>
        <a href="#" class="flex items-center justify-between w-full bg-gray-50 hover:bg-navy text-gray-800 hover:text-ivory rounded-lg px-4 py-3 transition-all group">
          <span class="font-medium">Update Product</span>
          <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
          </svg>
        </a>
        <a href="#" class="flex items-center justify-between w-full bg-gray-50 hover:bg-red-600 text-gray-800 hover:text-ivory rounded-lg px-4 py-3 transition-all group">
          <span class="font-medium">Delete Product</span>
          <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
          </svg>
        </a>
      </div>
    </div>

    <!-- User Management -->
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden hover:shadow-lg transition-shadow">
      <div class="bg-gradient-to-br from-amber-50 to-amber-100 p-6 border-b border-amber-200">
        <div class="flex items-center gap-3 mb-2">
          <div class="w-10 h-10 bg-amber-600 rounded-lg flex items-center justify-center">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
            </svg>
          </div>
          <h3 class="text-xl font-semibold text-navy">User Management</h3>
        </div>
        <p class="text-sm text-gray-700">Access user accounts and manage permissions</p>
      </div>
      <div class="p-6">
        <a href="#" class="flex items-center justify-between w-full bg-gray-50 hover:bg-navy text-gray-800 hover:text-ivory rounded-lg px-4 py-3 transition-all group">
          <span class="font-medium">View All Users</span>
          <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
          </svg>
        </a>
        <div class="mt-6 p-4 bg-amber-50 rounded-lg border border-amber-200">
          <p class="text-sm text-gray-700 mb-2">Quick Stats</p>
          <div class="space-y-2 text-sm">
            <div class="flex justify-between">
              <span class="text-gray-600">Active Users</span>
              <span class="font-semibold text-navy">1,647</span>
            </div>
            <div class="flex justify-between">
              <span class="text-gray-600">New Today</span>
              <span class="font-semibold text-green-600">+24</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Order Management -->
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden hover:shadow-lg transition-shadow">
      <div class="bg-gradient-to-br from-purple-50 to-purple-100 p-6 border-b border-purple-200">
        <div class="flex items-center gap-3 mb-2">
          <div class="w-10 h-10 bg-purple-600 rounded-lg flex items-center justify-center">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
            </svg>
          </div>
          <h3 class="text-xl font-semibold text-navy">Order Management</h3>
        </div>
        <p class="text-sm text-gray-700">Monitor and process customer orders</p>
      </div>
      <div class="p-6 space-y-3">
        <a href="#" class="flex items-center justify-between w-full bg-gray-50 hover:bg-purple-600 text-gray-800 hover:text-ivory rounded-lg px-4 py-3 transition-all group">
          <span class="font-medium">Manage Orders</span>
          <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
          </svg>
        </a>
        <a href="#" class="flex items-center justify-between w-full bg-gray-50 hover:bg-navy text-gray-800 hover:text-ivory rounded-lg px-4 py-3 transition-all group">
          <span class="font-medium">View Wishlist Items</span>
          <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
          </svg>
        </a>
        <div class="mt-4 p-4 bg-purple-50 rounded-lg border border-purple-200">
          <p class="text-sm text-gray-700 mb-2">Recent Activity</p>
          <div class="space-y-2 text-sm">
            <div class="flex justify-between">
              <span class="text-gray-600">Pending Orders</span>
              <span class="font-semibold text-orange-600">23</span>
            </div>
            <div class="flex justify-between">
              <span class="text-gray-600">Completed Today</span>
              <span class="font-semibold text-green-600">47</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection