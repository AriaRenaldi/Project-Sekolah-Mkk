<template>
  <div class="min-h-screen bg-gradient-to-br from-blue-50 via-indigo-50/30 to-white relative overflow-hidden">
    <!-- Animated Background Elements -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
      <div class="absolute -top-40 -right-40 w-80 h-80 bg-gradient-to-br from-blue-400/10 to-indigo-500/10 rounded-full blur-3xl animate-float-slow"></div>
      <div class="absolute top-1/2 -left-40 w-96 h-96 bg-gradient-to-tr from-cyan-400/8 to-blue-500/8 rounded-full blur-3xl animate-float-reverse"></div>
      <div class="absolute -bottom-32 right-1/4 w-64 h-64 bg-gradient-to-bl from-indigo-400/6 to-purple-500/6 rounded-full blur-3xl animate-float-slow-delay"></div>
    </div>

    <!-- Loading Screen -->
    <LoadingScreen
      :show="loading"
      theme="blue"
      title="Memuat Dashboard Admin"
      message="Mengambil data sistem dan performa..."
    />
    <!-- Enhanced Header dengan Advanced Glass Effect -->
    <header class="bg-white/90 backdrop-blur-2xl shadow-xl shadow-blue-500/5 border-b border-blue-100/60 sticky top-0 z-50 relative">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <div class="flex items-center space-x-3">
                <div class="w-8 h-8 bg-gradient-to-br from-blue-600 to-blue-700 rounded-xl flex items-center justify-center shadow-lg">
                  <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                  </svg>
                </div>
                <h1 class="text-xl font-bold bg-gradient-to-r from-blue-900 to-blue-700 bg-clip-text text-transparent">KasirPro</h1>
              </div>
            </div>
            <nav class="hidden md:ml-8 md:flex space-x-1">
              <NuxtLink 
                to="/admin/dashboard" 
                class="relative px-4 py-2 rounded-xl text-sm font-medium bg-blue-600 text-white shadow-lg shadow-blue-500/25 transition-all duration-300 hover:shadow-blue-500/40 hover:scale-105"
              >
                <div class="flex items-center space-x-2">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                  </svg>
                  <span>Dashboard</span>
                </div>
              </NuxtLink>
              <NuxtLink 
                to="/admin/admin-management" 
                class="relative px-4 py-2 rounded-xl text-sm font-medium text-blue-700 hover:text-blue-900 hover:bg-blue-50/80 transition-all duration-300 group"
              >
                <div class="flex items-center space-x-2">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                  </svg>
                  <span>Admin</span>
                </div>
              </NuxtLink>
              <NuxtLink 
                to="/admin/cashier-management" 
                class="relative px-4 py-2 rounded-xl text-sm font-medium text-blue-700 hover:text-blue-900 hover:bg-blue-50/80 transition-all duration-300 group"
              >
                <div class="flex items-center space-x-2">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                  </svg>
                  <span>Kasir</span>
                </div>
              </NuxtLink>
              <NuxtLink 
                to="/admin/reports" 
                class="relative px-4 py-2 rounded-xl text-sm font-medium text-blue-700 hover:text-blue-900 hover:bg-blue-50/80 transition-all duration-300 group"
              >
                <div class="flex items-center space-x-2">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                  </svg>
                  <span>Laporan</span>
                </div>
              </NuxtLink>
            </nav>
          </div>
          
          <div class="flex items-center space-x-4">
            <!-- Notification Bell dengan Modern Design -->
         
            
            <!-- Enhanced User Profile dengan Glass Effect -->
            <div class="relative">
              <button 
                @click="showUserMenu = !showUserMenu"
                class="flex items-center space-x-3 text-sm font-medium text-blue-900 hover:text-blue-700 transition-all duration-300 group"
              >
                <div class="relative">
                  <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-blue-600 to-blue-700 flex items-center justify-center shadow-lg group-hover:shadow-blue-500/25 transition-all duration-300 border-2 border-white/80">
                    <img 
                      v-if="user?.photo_url"
                      :src="user.photo_url" 
                      :alt="user?.name"
                      class="w-full h-full rounded-2xl object-cover"
                      @error="handleImageError"
                    />
                    <span v-else class="text-white font-semibold text-sm">
                      {{ getUserInitial(user?.name) }}
                    </span>
                  </div>
                  <!-- Online Status Indicator -->
                  <div class="absolute -bottom-1 -right-1 w-3 h-3 bg-green-400 rounded-full border-2 border-white shadow-sm"></div>
                </div>
                <div class="text-left hidden lg:block">
                  <p class="font-semibold text-blue-900">{{ user?.name }}</p>
                  <p class="text-xs text-blue-600 capitalize">{{ user?.level?.replace('_', ' ') }}</p>
                </div>
                <svg class="w-4 h-4 text-blue-600 transition-transform duration-300" :class="{ 'rotate-180': showUserMenu }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
              </button>
              
              <!-- Enhanced User Menu Dropdown -->
              <div 
                v-if="showUserMenu"
                class="absolute right-0 mt-2 w-64 bg-white/95 backdrop-blur-xl rounded-2xl shadow-2xl shadow-blue-500/10 border border-blue-100/50 py-2 z-50 transform transition-all duration-300 origin-top-right"
              >
                <div class="px-4 py-3 border-b border-blue-100/50">
                  <p class="text-sm font-semibold text-blue-900">{{ user?.name }}</p>
                  <p class="text-xs text-blue-600 truncate">{{ user?.email }}</p>
                </div>
                <NuxtLink 
                  to="/admin/profile" 
                  class="flex items-center px-4 py-3 text-sm text-blue-700 hover:bg-blue-50/80 hover:text-blue-900 transition-all duration-300 group"
                >
                  <svg class="w-4 h-4 mr-3 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                  </svg>
                  Profile Settings
                </NuxtLink>
                <button 
                  @click="handleLogout"
                  class="flex items-center w-full text-left px-4 py-3 text-sm text-red-600 hover:bg-red-50/80 hover:text-red-700 transition-all duration-300 group"
                >
                  <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                  </svg>
                  Logout
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Enhanced Welcome Section dengan Advanced Animations -->
      <div class="mb-12 relative">
        <div class="flex items-center space-x-8">
          <div class="relative group">
            <!-- Enhanced Avatar dengan Multiple Layers -->
            <div class="w-24 h-24 rounded-3xl bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-800 flex items-center justify-center shadow-2xl shadow-blue-500/30 border-4 border-white/90 relative overflow-hidden transform transition-all duration-500 hover:scale-110 hover:rotate-3">
              <img
                v-if="user?.photo_url"
                :src="user.photo_url"
                :alt="user?.name"
                class="w-full h-full rounded-3xl object-cover transition-all duration-500 group-hover:scale-110"
                @error="handleImageError"
              />
              <span v-else class="text-white font-bold text-3xl transition-all duration-300 group-hover:scale-110">
                {{ getUserInitial(user?.name) }}
              </span>
              <!-- Animated Gradient Overlay -->
              <div class="absolute inset-0 bg-gradient-to-br from-blue-400/30 via-transparent to-indigo-600/30 rounded-3xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
              <!-- Animated Border Glow -->
              <div class="absolute inset-0 rounded-3xl border-2 border-blue-400/50 animate-pulse"></div>
            </div>
            <!-- Enhanced Floating Status Indicator -->
            <div class="absolute -bottom-3 -right-3 w-8 h-8 bg-gradient-to-br from-green-400 to-emerald-500 rounded-full border-4 border-white shadow-xl flex items-center justify-center animate-bounce">
              <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
              </svg>
            </div>
            <!-- Decorative Elements -->
            <div class="absolute -top-2 -left-2 w-6 h-6 bg-blue-400/20 rounded-full animate-ping"></div>
            <div class="absolute top-1/2 -right-4 w-3 h-3 bg-indigo-400/30 rounded-full animate-pulse"></div>
          </div>
          <div class="flex-1">
            <div class="space-y-3">
              <h1 class="text-5xl font-bold bg-gradient-to-r from-blue-900 via-blue-800 to-indigo-900 bg-clip-text text-transparent mb-3 animate-fade-in-up">
                Selamat datang, {{ user?.name }}! 👋
              </h1>
              <p class="text-blue-700 text-xl mb-6 font-medium animate-fade-in-up animation-delay-200">Berikut ringkasan aktivitas sistem hari ini</p>
              <div class="flex items-center space-x-6 text-sm">
                <div class="flex items-center space-x-3 bg-gradient-to-r from-blue-50/90 to-indigo-50/90 px-5 py-3 rounded-2xl backdrop-blur-sm border border-blue-100/50 shadow-lg shadow-blue-500/5 hover:shadow-blue-500/10 transition-all duration-300 hover:scale-105">
                  <div class="w-3 h-3 bg-blue-500 rounded-full animate-pulse"></div>
                  <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                  </svg>
                  <span class="font-semibold text-blue-900">{{ getCurrentTime() }}</span>
                </div>
                <div class="flex items-center space-x-3 bg-gradient-to-r from-indigo-50/90 to-purple-50/90 px-5 py-3 rounded-2xl backdrop-blur-sm border border-indigo-100/50 shadow-lg shadow-indigo-500/5 hover:shadow-indigo-500/10 transition-all duration-300 hover:scale-105">
                  <div class="w-3 h-3 bg-indigo-500 rounded-full animate-pulse"></div>
                  <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                  </svg>
                  <span class="font-semibold text-indigo-900 capitalize">{{ user?.level?.replace('_', ' ') }}</span>
                </div>
                <div class="flex items-center space-x-3 bg-gradient-to-r from-cyan-50/90 to-blue-50/90 px-5 py-3 rounded-2xl backdrop-blur-sm border border-cyan-100/50 shadow-lg shadow-cyan-500/5 hover:shadow-cyan-500/10 transition-all duration-300 hover:scale-105">
                  <div class="w-3 h-3 bg-cyan-500 rounded-full animate-pulse"></div>
                  <svg class="w-5 h-5 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                  </svg>
                  <span class="font-semibold text-cyan-900">Sistem Aktif</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Enhanced Stats Grid dengan Advanced Glass Morphism & Animations -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
        <!-- Total Pendapatan -->
        <div class="group relative bg-white/90 backdrop-blur-2xl rounded-3xl shadow-2xl shadow-blue-500/10 border border-blue-100/60 p-8 hover:shadow-3xl hover:shadow-blue-500/20 transition-all duration-700 hover:scale-105 hover:border-blue-200/70 hover:-translate-y-2 overflow-hidden animate-fade-in-up">
          <!-- Animated Background Gradient -->
          <div class="absolute inset-0 bg-gradient-to-br from-blue-50/50 via-transparent to-indigo-50/30 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
          <!-- Floating Particles -->
          <div class="absolute top-4 right-4 w-2 h-2 bg-blue-400/30 rounded-full animate-ping"></div>
          <div class="absolute bottom-6 left-6 w-1 h-1 bg-indigo-400/40 rounded-full animate-pulse"></div>

          <div class="relative z-10 flex items-center">
            <div class="flex-shrink-0 relative">
              <div class="w-16 h-16 bg-gradient-to-br from-blue-500 via-blue-600 to-indigo-700 rounded-3xl flex items-center justify-center shadow-xl shadow-blue-500/30 group-hover:shadow-blue-500/50 transition-all duration-500 group-hover:rotate-12 group-hover:scale-110">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                </svg>
              </div>
              <!-- Glow Effect -->
              <div class="absolute inset-0 rounded-3xl bg-blue-400/20 blur-lg opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            </div>
            <div class="ml-6 flex-1">
              <p class="text-sm font-semibold text-blue-700 mb-2 uppercase tracking-wide">Total Pendapatan</p>
              <p class="text-3xl font-bold text-blue-900 mb-3 group-hover:text-blue-800 transition-colors duration-300">Rp {{ formatCurrency(stats.totalRevenue) }}</p>
              <div class="flex items-center space-x-2">
                <div class="w-3 h-3 bg-gradient-to-r from-green-400 to-emerald-500 rounded-full animate-pulse shadow-sm"></div>
                <p class="text-xs font-medium text-blue-600">Hari ini</p>
                <svg class="w-3 h-3 text-green-500 animate-bounce" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
              </div>
            </div>
          </div>
          <!-- Animated Border -->
          <div class="absolute inset-0 rounded-3xl border-2 border-transparent bg-gradient-to-r from-blue-500/20 via-indigo-500/20 to-blue-500/20 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
        </div>

        <!-- Total Transaksi -->
        <div class="group relative bg-white/90 backdrop-blur-2xl rounded-3xl shadow-2xl shadow-cyan-500/10 border border-cyan-100/60 p-8 hover:shadow-3xl hover:shadow-cyan-500/20 transition-all duration-700 hover:scale-105 hover:border-cyan-200/70 hover:-translate-y-2 overflow-hidden animate-fade-in-up animation-delay-100">
          <div class="absolute inset-0 bg-gradient-to-br from-cyan-50/50 via-transparent to-blue-50/30 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
          <div class="absolute top-6 right-6 w-2 h-2 bg-cyan-400/30 rounded-full animate-ping"></div>
          <div class="absolute bottom-8 left-8 w-1 h-1 bg-blue-400/40 rounded-full animate-pulse"></div>

          <div class="relative z-10 flex items-center">
            <div class="flex-shrink-0 relative">
              <div class="w-16 h-16 bg-gradient-to-br from-cyan-500 via-cyan-600 to-blue-700 rounded-3xl flex items-center justify-center shadow-xl shadow-cyan-500/30 group-hover:shadow-cyan-500/50 transition-all duration-500 group-hover:rotate-12 group-hover:scale-110">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                </svg>
              </div>
              <div class="absolute inset-0 rounded-3xl bg-cyan-400/20 blur-lg opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            </div>
            <div class="ml-6 flex-1">
              <p class="text-sm font-semibold text-cyan-700 mb-2 uppercase tracking-wide">Total Transaksi</p>
              <p class="text-3xl font-bold text-blue-900 mb-3 group-hover:text-cyan-800 transition-colors duration-300">{{ stats.totalTransactions }}</p>
              <div class="flex items-center space-x-2">
                <div class="w-3 h-3 bg-gradient-to-r from-green-400 to-emerald-500 rounded-full animate-pulse shadow-sm"></div>
                <p class="text-xs font-medium text-cyan-600">Hari ini</p>
                <svg class="w-3 h-3 text-green-500 animate-bounce" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
              </div>
            </div>
          </div>
          <div class="absolute inset-0 rounded-3xl border-2 border-transparent bg-gradient-to-r from-cyan-500/20 via-blue-500/20 to-cyan-500/20 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
        </div>

        <!-- Total Produk -->
        <div class="group relative bg-white/90 backdrop-blur-2xl rounded-3xl shadow-2xl shadow-indigo-500/10 border border-indigo-100/60 p-8 hover:shadow-3xl hover:shadow-indigo-500/20 transition-all duration-700 hover:scale-105 hover:border-indigo-200/70 hover:-translate-y-2 overflow-hidden animate-fade-in-up animation-delay-200">
          <div class="absolute inset-0 bg-gradient-to-br from-indigo-50/50 via-transparent to-purple-50/30 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
          <div class="absolute top-8 right-8 w-2 h-2 bg-indigo-400/30 rounded-full animate-ping"></div>
          <div class="absolute bottom-10 left-10 w-1 h-1 bg-purple-400/40 rounded-full animate-pulse"></div>

          <div class="relative z-10 flex items-center">
            <div class="flex-shrink-0 relative">
              <div class="w-16 h-16 bg-gradient-to-br from-indigo-500 via-indigo-600 to-purple-700 rounded-3xl flex items-center justify-center shadow-xl shadow-indigo-500/30 group-hover:shadow-indigo-500/50 transition-all duration-500 group-hover:rotate-12 group-hover:scale-110">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                </svg>
              </div>
              <div class="absolute inset-0 rounded-3xl bg-indigo-400/20 blur-lg opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            </div>
            <div class="ml-6 flex-1">
              <p class="text-sm font-semibold text-indigo-700 mb-2 uppercase tracking-wide">Total Produk</p>
              <p class="text-3xl font-bold text-blue-900 mb-3 group-hover:text-indigo-800 transition-colors duration-300">{{ stats.totalProducts }}</p>
              <div class="flex items-center space-x-2">
                <div class="w-3 h-3 bg-gradient-to-r from-green-400 to-emerald-500 rounded-full animate-pulse shadow-sm"></div>
                <p class="text-xs font-medium text-indigo-600">Aktif</p>
                <svg class="w-3 h-3 text-green-500 animate-bounce" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
              </div>
            </div>
          </div>
          <div class="absolute inset-0 rounded-3xl border-2 border-transparent bg-gradient-to-r from-indigo-500/20 via-purple-500/20 to-indigo-500/20 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
        </div>

        <!-- Total User -->
        <div class="group relative bg-white/90 backdrop-blur-2xl rounded-3xl shadow-2xl shadow-violet-500/10 border border-violet-100/60 p-8 hover:shadow-3xl hover:shadow-violet-500/20 transition-all duration-700 hover:scale-105 hover:border-violet-200/70 hover:-translate-y-2 overflow-hidden animate-fade-in-up animation-delay-300">
          <div class="absolute inset-0 bg-gradient-to-br from-violet-50/50 via-transparent to-purple-50/30 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
          <div class="absolute top-10 right-10 w-2 h-2 bg-violet-400/30 rounded-full animate-ping"></div>
          <div class="absolute bottom-12 left-12 w-1 h-1 bg-purple-400/40 rounded-full animate-pulse"></div>

          <div class="relative z-10 flex items-center">
            <div class="flex-shrink-0 relative">
              <div class="w-16 h-16 bg-gradient-to-br from-violet-500 via-violet-600 to-purple-700 rounded-3xl flex items-center justify-center shadow-xl shadow-violet-500/30 group-hover:shadow-violet-500/50 transition-all duration-500 group-hover:rotate-12 group-hover:scale-110">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                </svg>
              </div>
              <div class="absolute inset-0 rounded-3xl bg-violet-400/20 blur-lg opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            </div>
            <div class="ml-6 flex-1">
              <p class="text-sm font-semibold text-violet-700 mb-2 uppercase tracking-wide">Total User</p>
              <p class="text-3xl font-bold text-blue-900 mb-3 group-hover:text-violet-800 transition-colors duration-300">{{ stats.totalAdmins }}</p>
              <div class="flex items-center space-x-2">
                <div class="w-3 h-3 bg-gradient-to-r from-green-400 to-emerald-500 rounded-full animate-pulse shadow-sm"></div>
                <p class="text-xs font-medium text-violet-600">Admin & Kasir</p>
                <svg class="w-3 h-3 text-green-500 animate-bounce" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
              </div>
            </div>
          </div>
          <div class="absolute inset-0 rounded-3xl border-2 border-transparent bg-gradient-to-r from-violet-500/20 via-purple-500/20 to-violet-500/20 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
        </div>
      </div>

      <!-- Charts and Recent Activity dengan Modern Layout -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Revenue Chart dengan Data Harian - SAME AS KASIR -->
        <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl shadow-blue-500/5 border border-blue-100/50 p-6 hover:shadow-2xl hover:shadow-blue-500/10 transition-all duration-500">
          <div class="flex justify-between items-center mb-6">
            <div>
              <h3 class="text-lg font-semibold text-blue-900 mb-1">Pendapatan Anda 7 Hari Terakhir</h3>
              <p class="text-sm text-blue-600 mt-1">
                Update terakhir: {{ new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) }}
              </p>
            </div>
            <div class="flex items-center space-x-3">
              <!-- Date Display -->
              <div class="flex items-center space-x-2 bg-blue-50/80 px-3 py-2 rounded-xl backdrop-blur-sm">
                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                <span class="text-sm font-medium text-blue-700">{{ new Date().toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric', timeZone: 'Asia/Jakarta' }) }}</span>
              </div>

              <!-- Refresh Button -->
              <button
                @click="loadRevenueData"
                :disabled="loadingChart"
                class="flex items-center space-x-2 bg-blue-600 text-white px-4 py-2 rounded-xl hover:bg-blue-700 transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed"
              >
                <svg
                  class="w-4 h-4"
                  :class="{ 'animate-spin': loadingChart }"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
                <span class="text-sm">{{ loadingChart ? 'Memuat...' : 'Refresh' }}</span>
              </button>
            </div>
          </div>

          <!-- Chart Container -->
          <div class="h-64 border border-gray-200 rounded-lg bg-gray-50 p-4">
            <!-- Loading State -->
            <div v-if="loadingChart" class="h-full flex items-center justify-center">
              <div class="text-center">
                <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mx-auto mb-4"></div>
                <p class="text-blue-600">Memuat data chart...</p>
              </div>
            </div>
            
            <!-- Chart Data - SAME AS KASIR DASHBOARD -->
            <div v-else-if="revenueData.length > 0" class="h-full">
              <!-- Chart Header Info -->
              <div class="flex justify-between items-center mb-4 px-2">
                <div class="text-sm text-blue-600">
                  Total 7 hari: <span class="font-semibold text-blue-700">Rp {{ formatCurrency(totalRevenueWeek) }}</span>
                </div>
                <div class="text-sm text-blue-600">
                  Hari ini: <span class="font-semibold text-blue-700">Rp {{ formatCurrency(todayRevenue) }}</span>
                </div>
              </div>

              <!-- Chart Bars -->
              <div class="flex items-end justify-between h-48 space-x-2 px-2">
                <div
                  v-for="(data, index) in revenueData"
                  :key="index"
                  class="flex flex-col items-center flex-1 group relative h-full"
                >
                  <div class="flex flex-col items-center justify-end h-full w-full">
                    <!-- Bar dengan indicator hari ini -->
                    <div
                      :class="[
                        'rounded-t-xl w-12 transition-all duration-500 cursor-pointer shadow-lg relative overflow-hidden',
                        data.isToday
                          ? 'bg-gradient-to-t from-blue-600 to-blue-700 shadow-blue-500/30 ring-2 ring-blue-400 ring-opacity-50'
                          : data.revenue > 0
                            ? 'bg-gradient-to-t from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 shadow-blue-500/25'
                            : 'bg-gradient-to-t from-gray-300 to-gray-400 hover:from-gray-400 hover:to-gray-500'
                      ]"
                      :style="{
                        height: `${getBarHeight(data.revenue)}%`,
                        minHeight: '20px'
                      }"
                    >

                      <!-- Hover Tooltip -->
                      <div class="absolute -top-20 left-1/2 transform -translate-x-1/2 bg-black text-white text-xs py-2 px-3 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity duration-300 whitespace-nowrap z-10 shadow-xl">
                        <div class="font-bold text-sm mb-1">
                          {{ data.revenue > 0 ? `Rp ${formatCurrency(data.revenue)}` : 'Tidak ada pendapatan' }}
                        </div>
                        <div class="text-gray-300 text-xs">
                          {{ data.date }} • {{ data.day }}
                        </div>
                        <div class="text-blue-400 text-xs font-semibold mt-1">
                          💰 Pendapatan Hari Ini
                        </div>
                      </div>

                      <!-- Amount Label -->
                      <div v-if="data.revenue > 0" class="absolute inset-0 flex items-center justify-center">
                        <span class="text-white text-xs font-bold drop-shadow-md">
                          {{ formatCompactNumber(data.revenue) }}
                        </span>
                      </div>
                    </div>

                    <!-- Date Labels -->
                    <div class="mt-3 text-center">
                      <p
                        :class="[
                          'text-sm font-medium transition-all duration-300',
                          data.isToday
                            ? 'text-blue-700 font-bold scale-110'
                            : 'text-gray-700'
                        ]"
                      >
                        {{ data.date }}
                      </p>
                      <p
                        :class="[
                          'text-xs transition-all duration-300',
                          data.isToday
                            ? 'text-blue-600 font-semibold'
                            : 'text-gray-500'
                        ]"
                      >
                        {{ data.day }}
                      </p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            
            <!-- Empty State -->
            <div v-else class="h-full flex items-center justify-center">
              <div class="text-center">
                <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <p class="text-gray-500 font-medium">Tidak ada data pendapatan</p>
                <p class="text-sm text-gray-400">Data akan muncul setelah ada transaksi</p>
              </div>
            </div>
          </div>
          
          <!-- Chart Footer dengan Auto Refresh Info -->
          <div class="flex justify-between items-center mt-4 text-xs text-blue-600">
            <div class="flex items-center space-x-2">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
              <span>Auto refresh setiap 5 menit</span>
            </div>
            <div class="flex items-center space-x-2">
              <div class="w-2 h-2 bg-blue-400 rounded-full animate-pulse"></div>
              <span>Data Sistem</span>
            </div>
          </div>
        </div>

        <!-- Recent Transactions dengan Modern Design -->
        <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl shadow-blue-500/5 border border-blue-100/50 p-6">
          <div class="flex justify-between items-center mb-6">
            <h3 class="text-lg font-semibold text-blue-900">Transaksi Terbaru</h3>
            <button 
              @click="loadRecentTransactions" 
              class="text-sm bg-blue-600 text-white px-4 py-2 rounded-xl hover:bg-blue-700 transition-all duration-300 shadow-lg shadow-blue-500/25 hover:shadow-blue-500/40 flex items-center space-x-2"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
              </svg>
              <span>Refresh</span>
            </button>
          </div>
          
          <div class="space-y-3 max-h-64 overflow-y-auto custom-scrollbar">
            <div 
              v-for="transaction in recentTransactions" 
              :key="transaction.id"
              class="flex items-center justify-between p-4 bg-white/50 rounded-2xl border border-blue-100/50 hover:bg-white hover:border-blue-200/50 transition-all duration-300 group hover:shadow-lg hover:shadow-blue-500/10"
            >
              <div class="flex items-center space-x-4">
                <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg shadow-blue-500/25 group-hover:shadow-blue-500/40 transition-all duration-300">
                  <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                  </svg>
                </div>
                <div class="flex-1">
                  <!-- Nama Produk -->
                  <p class="font-semibold text-blue-900 mb-1">
                    {{ transaction.product_name }}
                  </p>
                  <div class="space-y-1">
                    <!-- Nama Kasir -->
                    <p class="text-sm text-blue-600 flex items-center">
                      <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                      </svg>
                      Kasir: {{ transaction.cashier_name }}
                    </p>
                    <!-- Tanggal Transaksi -->
                    <p class="text-xs text-blue-500">
                      {{ formatDate(transaction.transaction_date) }}
                    </p>
                  </div>
                </div>
              </div>
              <div class="text-right">
                <p class="font-bold text-blue-900 text-lg">Rp {{ formatCurrency(transaction.total_amount) }}</p>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800 border border-green-200 shadow-sm mt-2">
                  <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                  </svg>
                  Berhasil
                </span>
              </div>
            </div>
            
            <!-- Empty State -->
            <div v-if="recentTransactions.length === 0" class="text-center py-8 border-2 border-dashed border-blue-200 rounded-2xl bg-blue-50/50">
              <svg class="w-12 h-12 text-blue-400 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
              </svg>
              <p class="mt-2 text-blue-500 font-medium">Belum ada transaksi</p>
              <p class="text-sm text-blue-400">Transaksi akan muncul di sini</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Enhanced Quick Actions dengan Modern Design -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <NuxtLink 
          to="/admin/admin-management" 
          class="group bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl shadow-blue-500/5 border border-blue-100/50 p-6 hover:shadow-2xl hover:shadow-blue-500/10 transition-all duration-500 hover:scale-105 hover:border-blue-200/50"
        >
          <div class="flex items-center">
            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg shadow-blue-500/25 group-hover:shadow-blue-500/40 transition-all duration-300">
              <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
              </svg>
            </div>
            <div class="ml-4">
              <h3 class="font-semibold text-blue-900">Kelola User</h3>
              <p class="text-sm text-blue-600">Tambah/edit admin & kasir</p>
            </div>
          </div>
        </NuxtLink>

        <NuxtLink 
          to="/admin/reports" 
          class="group bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl shadow-blue-500/5 border border-blue-100/50 p-6 hover:shadow-2xl hover:shadow-blue-500/10 transition-all duration-500 hover:scale-105 hover:border-blue-200/50"
        >
          <div class="flex items-center">
            <div class="w-12 h-12 bg-gradient-to-br from-cyan-500 to-cyan-600 rounded-2xl flex items-center justify-center shadow-lg shadow-cyan-500/25 group-hover:shadow-cyan-500/40 transition-all duration-300">
              <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
              </svg>
            </div>
            <div class="ml-4">
              <h3 class="font-semibold text-blue-900">Laporan</h3>
              <p class="text-sm text-cyan-600">Lihat laporan penjualan</p>
            </div>
          </div>
        </NuxtLink>

        <button 
          @click="exportReport"
          :disabled="exportLoading"
          class="group bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl shadow-blue-500/5 border border-blue-100/50 p-6 hover:shadow-2xl hover:shadow-blue-500/10 transition-all duration-500 hover:scale-105 hover:border-blue-200/50 text-left disabled:opacity-50 disabled:cursor-not-allowed"
        >
          <div class="flex items-center">
            <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-2xl flex items-center justify-center shadow-lg shadow-indigo-500/25 group-hover:shadow-indigo-500/40 transition-all duration-300">
              <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"></path>
              </svg>
            </div>
            <div class="ml-4">
              <h3 class="font-semibold text-blue-900">
                {{ exportLoading ? 'Exporting...' : 'Export Data' }}
              </h3>
              <p class="text-sm text-indigo-600">Download laporan</p>
            </div>
          </div>
        </button>

        <button 
          @click="refreshData"
          :disabled="loading"
          class="group bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl shadow-blue-500/5 border border-blue-100/50 p-6 hover:shadow-2xl hover:shadow-blue-500/10 transition-all duration-500 hover:scale-105 hover:border-blue-200/50 text-left disabled:opacity-50 disabled:cursor-not-allowed"
        >
          <div class="flex items-center">
            <div class="w-12 h-12 bg-gradient-to-br from-violet-500 to-violet-600 rounded-2xl flex items-center justify-center shadow-lg shadow-violet-500/25 group-hover:shadow-violet-500/40 transition-all duration-300">
              <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
              </svg>
            </div>
            <div class="ml-4">
              <h3 class="font-semibold text-blue-900">
                {{ loading ? 'Refreshing...' : 'Refresh' }}
              </h3>
              <p class="text-sm text-violet-600">Perbarui data</p>
            </div>
          </div>
        </button>
      </div>
    </main>
  </div>
</template>

<script setup>
// Components
import LoadingScreen from '~/components/LoadingScreen.vue'

// Composables
const { user, logout } = useAuth()

// Reactive state
const showUserMenu = ref(false)
const loading = ref(true)
const loadingChart = ref(false)
const exportLoading = ref(false)

// Data state
const stats = ref({
  totalRevenue: 0,
  totalTransactions: 0,
  totalProducts: 0,
  totalAdmins: 0
})

const revenueData = ref([])
const recentTransactions = ref([])

// Computed properties untuk chart summary harian - SAME AS KASIR
const totalRevenueWeek = computed(() => {
  if (!revenueData.value.length) return 0
  return revenueData.value.reduce((total, item) => {
    return total + (parseFloat(item.revenue) || 0)
  }, 0)
})

const todayRevenue = computed(() => {
  const today = new Date().toISOString().split('T')[0]
  const todayData = revenueData.value.find(item => item.original_date === today)
  return todayData ? todayData.revenue : 0
})


// Constants
const API_BASE_URL = 'http://127.0.0.1:8000/api'

// Utility functions
const getUserInitial = (name) => {
  if (!name) return 'U'
  return name.charAt(0).toUpperCase()
}

const getCurrentTime = () => {
  return new Date().toLocaleTimeString('id-ID', {
    hour: '2-digit',
    minute: '2-digit'
  })
}

const handleImageError = (event) => {
  console.log('🖼️ Image failed to load, using fallback')
  event.target.style.display = 'none'
}

// Format currency function
const formatCurrency = (amount) => {
  if (!amount) return '0'
  return new Intl.NumberFormat('id-ID').format(amount)
}

// Format date function
const formatDate = (dateString) => {
  if (!dateString) return '-'
  try {
    const date = new Date(dateString)
    if (isNaN(date.getTime())) return '-'
    
    return date.toLocaleDateString('id-ID', {
      day: '2-digit',
      month: 'short',
      year: 'numeric'
    })
  } catch {
    return '-'
  }
}

// Format compact number untuk chart
const formatCompactNumber = (num) => {
  if (!num && num !== 0) return '0'
  const number = parseFloat(num)
  if (number >= 1000000) {
    return (number / 1000000).toFixed(1) + 'jt'
  } else if (number >= 1000) {
    return (number / 1000).toFixed(0) + 'rb'
  }
  return new Intl.NumberFormat('id-ID').format(number)
}


// ✅ FUNCTION: Generate daily data for last 7 days - FOR ADMIN (ALL TRANSACTIONS)
const generateDailyChartData = async () => {
  try {
    console.log('🔄 Generating daily chart data for admin...')

    // Ambil data transaksi - ADMIN MELIHAT SEMUA TRANSAKSI
    const response = await $fetch(`${API_BASE_URL}/transactions`, {
      method: 'GET',
      headers: {
        'Content-Type': 'application/json'
      }
    })

    console.log('📊 Transactions response for daily admin data:', response)

    if (response?.success) {
      const transactions = response.data || []
      console.log('📋 Total transactions found:', transactions.length)

      // Generate data untuk 7 hari terakhir - SEMUA TRANSAKSI DARI SEMUA KASIR
      const today = new Date()
      const chartData = []

      // Untuk setiap hari dalam 7 hari terakhir
      for (let i = 6; i >= 0; i--) {
        const date = new Date(today)
        date.setDate(date.getDate() - i)
        const dateString = date.toISOString().split('T')[0]

        let dailyRevenue = 0

        // Hitung revenue untuk hari ini dari SEMUA transaksi (tidak filter kasir)
        transactions.forEach(transaction => {
          if (transaction.transaction_date) {
            const transactionDate = new Date(transaction.transaction_date).toISOString().split('T')[0]
            if (transactionDate === dateString) {
              dailyRevenue += parseFloat(transaction.total_amount) || 0
            }
          }
        })

        const isToday = dateString === today.toISOString().split('T')[0]

        chartData.push({
          date: `${date.getDate()} ${date.toLocaleDateString('id-ID', { month: 'short', timeZone: 'Asia/Jakarta' })}`,
          day: date.toLocaleDateString('id-ID', { weekday: 'short', timeZone: 'Asia/Jakarta' }),
          revenue: dailyRevenue,
          original_date: dateString,
          isToday: isToday
        })
      }

      revenueData.value = chartData
      console.log('✅ Daily chart data generated for admin:', revenueData.value)

      // Debug info
      console.log('📈 Admin Daily Chart Debug Info:', {
        dataPoints: revenueData.value.length,
        data: revenueData.value.map(item => `${item.date}: Rp${item.revenue}`),
        maxRevenue: Math.max(...revenueData.value.map(item => item.revenue)),
        hasData: revenueData.value.some(item => item.revenue > 0)
      })

    } else {
      console.error('❌ Failed to get transactions data')
      revenueData.value = []
    }

  } catch (error) {
    console.error('🚨 Error generating daily chart data:', error)
    revenueData.value = []
  }
}

// ✅ FUNCTION: Format date range untuk tooltip
const formatDateRange = (startDate, endDate) => {
  const formatOptions = { day: 'numeric', month: 'short' }
  const startStr = startDate.toLocaleDateString('id-ID', formatOptions)
  const endStr = endDate.toLocaleDateString('id-ID', formatOptions)
  return `${startStr} - ${endStr}`
}

// ✅ FUNCTION: Generate chart data per minggu
const generateWeeklyChartData = async () => {
  try {
    console.log('🔄 Generating weekly chart data...')
    
    // Ambil data transaksi
    const response = await $fetch(`${API_BASE_URL}/transactions`, {
      method: 'GET',
      headers: {
        'Content-Type': 'application/json'
      }
    })

    console.log('📊 Transactions response for weekly data:', response)

    if (response?.success) {
      const transactions = response.data || []
      console.log('📋 Total transactions found:', transactions.length)
      
      // Generate available months dari data transaksi
      generateAvailableMonths(transactions)
      
      if (!selectedMonth.value) {
        console.log('❌ No month selected')
        revenueData.value = []
        return
      }
      
      const [year, month] = selectedMonth.value.split('-')
      const weeks = getWeeksInMonth(parseInt(year), parseInt(month))
      
      console.log(`📅 Processing ${weeks.length} weeks for ${year}-${month}`)
      
      const chartData = []
      
      // Untuk setiap minggu, hitung total revenue
      weeks.forEach(week => {
        let weeklyRevenue = 0
        
        transactions.forEach(transaction => {
          if (transaction.transaction_date) {
            const transactionDate = new Date(transaction.transaction_date)
            
            // Cek apakah transaksi berada dalam minggu ini
            if (transactionDate >= week.startDate && transactionDate <= week.endDate) {
              weeklyRevenue += parseFloat(transaction.total_amount) || 0
            }
          }
        })
        
        const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 
                           'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des']
        
        chartData.push({
          weekNumber: `M${week.weekNumber}`,
          weekLabel: week.label,
          monthName: monthNames[parseInt(month) - 1],
          revenue: weeklyRevenue,
          dateRange: formatDateRange(week.startDate, week.endDate),
          original_week: week.weekNumber
        })
      })
      
      revenueData.value = chartData
      console.log('✅ Weekly chart data generated:', revenueData.value)
      
      // Debug info
      console.log('📈 Weekly Chart Debug Info:', {
        month: selectedMonth.value,
        totalWeeks: revenueData.value.length,
        data: revenueData.value.map(item => `${item.weekLabel}: Rp${item.revenue}`),
        maxRevenue: Math.max(...revenueData.value.map(item => item.revenue)),
        hasData: revenueData.value.some(item => item.revenue > 0)
      })
      
    } else {
      console.error('❌ Failed to get transactions data')
      revenueData.value = []
    }
    
  } catch (error) {
    console.error('🚨 Error generating weekly chart data:', error)
    revenueData.value = []
  }
}

// ✅ UPDATE FUNCTION loadRevenueData untuk harian - SAME AS KASIR
const loadRevenueData = async () => {
  try {
    loadingChart.value = true
    console.log('📊 Loading daily revenue data for admin...')

    await generateDailyChartData()

  } catch (error) {
    console.error('🚨 Error in loadRevenueData:', error)
    revenueData.value = []
  } finally {
    loadingChart.value = false
  }
}

// ✅ PERBAIKI getBarHeight untuk weekly data
const getBarHeight = (value) => {
  if (!revenueData.value.length) return 20
  
  const maxRevenue = Math.max(...revenueData.value.map(item => item.revenue))
  
  if (maxRevenue === 0) return 20
  
  // Minimum height 20%, maximum 90%
  const minHeight = 20
  const maxHeight = 90
  
  const percentage = (value / maxRevenue) * 100
  const height = minHeight + (percentage * (maxHeight - minHeight) / 100)
  
  return Math.max(minHeight, Math.min(maxHeight, height))
}

// ✅ FUNCTION UNTUK LOAD STATS DASHBOARD - ADMIN VERSION
const loadDashboardStats = async () => {
  try {
    console.log('🔄 Loading dashboard stats for admin...')

    // Admin dashboard calculates everything manually from available data
    // Skip API calls that don't exist and just calculate from transactions/products
    await calculateStatsManually()

  } catch (error) {
    console.error('🚨 Error loading dashboard stats:', error)
    stats.value = {
      totalRevenue: 0,
      totalTransactions: 0,
      totalProducts: 0,
      totalAdmins: 0
    }
  }
}

// ✅ FUNCTION: Hitung stats manual dari data - FOR ADMIN (ALL TRANSACTIONS)
const calculateStatsManually = async () => {
  try {
    console.log('🔄 Calculating admin stats manually...')

    const today = new Date().toISOString().split('T')[0]

    // Hitung total revenue hari ini dari SEMUA transaksi (admin melihat semua)
    const transactionsResponse = await $fetch(`${API_BASE_URL}/transactions`, {
      method: 'GET',
      headers: {
        'Content-Type': 'application/json'
      }
    })

    let totalRevenueToday = 0
    let totalTransactionsToday = 0

    if (transactionsResponse?.success) {
      const transactions = transactionsResponse.data || []

      transactions.forEach(transaction => {
        try {
          if (!transaction.transaction_date) return

          const transactionDate = new Date(transaction.transaction_date).toISOString().split('T')[0]
          const amount = parseFloat(transaction.total_amount) || 0

          if (transactionDate === today) {
            totalRevenueToday += amount
            totalTransactionsToday++
          }
        } catch (error) {
          console.warn('⚠️ Error processing transaction for stats:', transaction, error)
        }
      })
    }

    // Hitung total products
    const productsResponse = await $fetch(`${API_BASE_URL}/products`, {
      method: 'GET',
      headers: {
        'Content-Type': 'application/json'
      }
    })

    let totalProducts = 0
    if (productsResponse?.success) {
      totalProducts = productsResponse.data?.length || 0
    }

    // Hitung total users (admin + kasir) - menggunakan endpoint admin
    const usersResponse = await $fetch(`${API_BASE_URL}/admin`, {
      method: 'GET',
      headers: {
        'Content-Type': 'application/json'
      }
    })

    let totalAdmins = 0
    if (usersResponse?.success) {
      const users = usersResponse.data || []
      totalAdmins = users.filter(user =>
        user.level === 'admin' || user.level === 'super_admin' ||
        user.level === 'kasir'
      ).length
    }

    // Update stats
    stats.value = {
      totalRevenue: totalRevenueToday,
      totalTransactions: totalTransactionsToday,
      totalProducts: totalProducts,
      totalAdmins: totalAdmins
    }

    console.log('✅ Admin stats calculated manually:', stats.value)

  } catch (error) {
    console.error('❌ Error calculating admin stats manually:', error)
    throw error
  }
}

// ✅ FUNCTION UNTUK LOAD RECENT TRANSACTIONS - FOR ADMIN (ALL TRANSACTIONS)
const loadRecentTransactions = async () => {
  try {
    console.log('🔄 Loading recent transactions for admin dashboard...')

    // Admin sees ALL transactions from all cashiers
    const response = await $fetch(`${API_BASE_URL}/transactions`, {
      method: 'GET',
      headers: {
        'Content-Type': 'application/json'
      }
    })

    console.log('💳 All Transactions Response for admin:', response)

    if (response?.success) {
      const allTransactions = response.data || []
      console.log('📝 Number of all transactions:', allTransactions.length)

      if (allTransactions.length > 0) {
        // Sort by date (newest first) and take top 5
        const sortedTransactions = allTransactions
          .sort((a, b) => new Date(b.transaction_date || b.created_at) - new Date(a.transaction_date || a.created_at))
          .slice(0, 5)

        recentTransactions.value = sortedTransactions.map(transaction => {
          const transactionDate = transaction.created_at || transaction.transaction_date

          return {
            id: transaction.id,
            product_name: transaction.product_name || 'Produk',
            total_amount: parseFloat(transaction.total_amount) || 0,
            transaction_date: transactionDate,
            cashier_name: transaction.cashier_name || transaction.cashier?.name || 'Kasir',
            status: 'completed'
          }
        })

        console.log('✅ Recent transactions loaded for admin:', recentTransactions.value)
      } else {
        console.log('📝 No transactions found, using demo data')
        setDemoTransactions()
      }
    } else {
      console.error('❌ Transactions API not successful')
      setDemoTransactions()
    }
  } catch (error) {
    console.error('🚨 Error loading transactions:', error)
    setDemoTransactions()
  }
}



// Action functions
const exportReport = async () => {
  try {
    exportLoading.value = true
    console.log('📤 Exporting report...')

    const exportData = {
      stats: stats.value,
      revenueData: revenueData.value,
      recentTransactions: recentTransactions.value,
      exportDate: new Date().toISOString()
    }

    const dataStr = "data:text/json;charset=utf-8," + encodeURIComponent(JSON.stringify(exportData, null, 2))
    const link = document.createElement('a')
    link.href = dataStr
    link.download = `laporan-dashboard-${new Date().toISOString().split('T')[0]}.json`
    document.body.appendChild(link)
    link.click()
    document.body.removeChild(link)
    
    console.log('✅ Report exported successfully')
    
  } catch (error) {
    console.error('🚨 Error exporting report:', error)
    alert('Terjadi kesalahan saat mengexport laporan')
  } finally {
    exportLoading.value = false
  }
}

const refreshData = async () => {
  loading.value = true
  try {
    console.log('🔄 Starting data refresh...')
    
    // Load data secara sequential untuk menghindari race condition
    await loadDashboardStats()
    console.log('✅ Stats loaded')
    
    await loadRevenueData()
    console.log('✅ Revenue data loaded')
    
    await loadRecentTransactions()
    console.log('✅ Recent transactions loaded')
    
    console.log('✅ All data refreshed successfully')

  } catch (error) {
    console.error('🚨 Error refreshing data:', error)
  } finally {
    loading.value = false
  }
}

const handleLogout = async () => {
  try {
    await logout()
  } catch (error) {
    console.error('🚨 Error during logout:', error)
  }
}

const initializeDashboard = async () => {
  console.log('🚀 Initializing dashboard...')
  await refreshData()
}

// Event handlers
const handleClickOutside = (event) => {
  if (!event.target.closest('.relative')) {
    showUserMenu.value = false
  }
}

// Lifecycle
onMounted(() => {
  console.log('📊 Dashboard mounted')
  document.addEventListener('click', handleClickOutside)
  initializeDashboard()
})

onUnmounted(() => {
  console.log('📊 Dashboard unmounted')
  document.removeEventListener('click', handleClickOutside)
})

</script>

<style scoped>
/* Advanced Background Animations */
@keyframes float-slow {
  0%, 100% {
    transform: translateY(0px) rotate(0deg);
  }
  50% {
    transform: translateY(-20px) rotate(5deg);
  }
}

@keyframes float-reverse {
  0%, 100% {
    transform: translateY(0px) rotate(0deg);
  }
  50% {
    transform: translateY(15px) rotate(-3deg);
  }
}

@keyframes float-slow-delay {
  0%, 100% {
    transform: translateY(0px) rotate(0deg);
  }
  50% {
    transform: translateY(-10px) rotate(2deg);
  }
}

.animate-float-slow {
  animation: float-slow 8s ease-in-out infinite;
}

.animate-float-reverse {
  animation: float-reverse 10s ease-in-out infinite reverse;
}

.animate-float-slow-delay {
  animation: float-slow-delay 12s ease-in-out infinite 2s;
}

/* Enhanced Fade-in Animation with Delays */
@keyframes fade-in-up {
  from {
    opacity: 0;
    transform: translateY(30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.animate-fade-in-up {
  animation: fade-in-up 0.8s ease-out forwards;
}

.animation-delay-100 {
  animation-delay: 0.1s;
}

.animation-delay-200 {
  animation-delay: 0.2s;
}

.animation-delay-300 {
  animation-delay: 0.3s;
}

/* Custom scrollbar untuk modern design */
.custom-scrollbar::-webkit-scrollbar {
  width: 8px;
}

.custom-scrollbar::-webkit-scrollbar-track {
  background: rgba(59, 130, 246, 0.1);
  border-radius: 12px;
}

.custom-scrollbar::-webkit-scrollbar-thumb {
  background: linear-gradient(135deg, rgba(59, 130, 246, 0.4), rgba(147, 197, 253, 0.4));
  border-radius: 12px;
  border: 2px solid rgba(255, 255, 255, 0.8);
}

.custom-scrollbar::-webkit-scrollbar-thumb:hover {
  background: linear-gradient(135deg, rgba(59, 130, 246, 0.6), rgba(147, 197, 253, 0.6));
}

/* Ultra-smooth transitions untuk semua elemen */
* {
  transition-property: color, background-color, border-color, transform, box-shadow, opacity;
  transition-duration: 400ms;
  transition-timing-function: cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

/* Enhanced hover effects with advanced transforms */
.hover-lift:hover {
  transform: translateY(-4px) scale(1.02);
  box-shadow: 0 20px 40px -12px rgba(0, 0, 0, 0.15);
}

/* Advanced Glass morphism effect */
.glass {
  background: rgba(255, 255, 255, 0.3);
  backdrop-filter: blur(20px);
  border: 1px solid rgba(255, 255, 255, 0.25);
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
}

/* Enhanced gradient text animation */
.gradient-text {
  background: linear-gradient(135deg, #1e40af, #3b82f6, #60a5fa, #93c5fd);
  background-size: 300% 300%;
  animation: gradient-flow 4s ease infinite;
}

@keyframes gradient-flow {
  0%, 100% {
    background-position: 0% 50%;
  }
  50% {
    background-position: 100% 50%;
  }
}

.chart-container {
  min-height: 200px;
  height: 256px;
}

.chart-bar {
  min-height: 8px;
}

/* Enhanced chart bars visibility */
.min-h-\[4px\] {
  min-height: 8px !important;
}

/* Advanced floating animation with multiple properties */
@keyframes float-advanced {
  0%, 100% {
    transform: translateY(0px) rotate(0deg) scale(1);
  }
  33% {
    transform: translateY(-12px) rotate(2deg) scale(1.02);
  }
  66% {
    transform: translateY(-6px) rotate(-1deg) scale(0.98);
  }
}

.floating {
  animation: float-advanced 4s ease-in-out infinite;
}

/* Enhanced chart bar styles with glow effects */
.min-h-\[4px\] {
  min-height: 4px;
  position: relative;
}

.min-h-\[4px\]::before {
  content: '';
  position: absolute;
  inset: 0;
  border-radius: inherit;
  background: inherit;
  filter: blur(8px);
  opacity: 0;
  transition: opacity 0.3s ease;
}

.min-h-\[4px\]:hover::before {
  opacity: 0.3;
}

/* Advanced loading spinner */
.animate-spin {
  animation: spin-smooth 1.5s linear infinite;
}

@keyframes spin-smooth {
  from {
    transform: rotate(0deg);
  }
  to {
    transform: rotate(360deg);
  }
}

/* Enhanced chart animations with stagger */
.animate-fade-in-up {
  animation: fade-in-up-enhanced 0.8s ease-out forwards;
}

@keyframes fade-in-up-enhanced {
  from {
    opacity: 0;
    transform: translateY(40px) scale(0.95);
  }
  to {
    opacity: 1;
    transform: translateY(0) scale(1);
  }
}

/* Advanced chart bar hover effects */
.chart-bar:hover {
  filter: brightness(1.15) saturate(1.2);
  transform: scale(1.08) translateY(-2px);
  box-shadow: 0 8px 25px rgba(59, 130, 246, 0.3);
}

/* Premium tooltip styles */
.tooltip-enhanced {
  backdrop-filter: blur(12px);
  border: 1px solid rgba(255, 255, 255, 0.3);
  box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
}

/* Advanced chart grid animation */
@keyframes grid-fade-in {
  from {
    opacity: 0;
    transform: scale(0.95);
  }
  to {
    opacity: 0.15;
    transform: scale(1);
  }
}

.chart-grid {
  animation: grid-fade-in 1.2s ease-out forwards;
}

/* Enhanced pulse animation for indicators */
@keyframes gentle-pulse {
  0%, 100% {
    opacity: 0.7;
    transform: scale(1);
  }
  50% {
    opacity: 1;
    transform: scale(1.1);
  }
}

.live-indicator {
  animation: gentle-pulse 2.5s ease-in-out infinite;
}

/* Advanced shadow effects */
.shadow-3xl {
  box-shadow: 0 35px 60px -12px rgba(0, 0, 0, 0.25);
}

/* Smooth micro-interactions */
button, .group {
  will-change: transform;
}

button:hover, .group:hover {
  will-change: transform, box-shadow;
}

/* Performance optimizations */
@media (prefers-reduced-motion: reduce) {
  *, *::before, *::after {
    animation-duration: 0.01ms !important;
    animation-iteration-count: 1 !important;
    transition-duration: 0.01ms !important;
  }
}
</style>