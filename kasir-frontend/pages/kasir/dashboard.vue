<template>
  <div class="min-h-screen bg-gradient-to-br from-green-50 via-emerald-50/30 to-white relative overflow-hidden">
    <!-- Animated Background Elements -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
      <div class="absolute -top-40 -right-40 w-80 h-80 bg-gradient-to-br from-green-400/10 to-emerald-500/10 rounded-full blur-3xl animate-float-slow"></div>
      <div class="absolute top-1/2 -left-40 w-96 h-96 bg-gradient-to-tr from-lime-400/8 to-green-500/8 rounded-full blur-3xl animate-float-reverse"></div>
      <div class="absolute -bottom-32 right-1/4 w-64 h-64 bg-gradient-to-bl from-emerald-400/6 to-teal-500/6 rounded-full blur-3xl animate-float-slow-delay"></div>
    </div>

    <!-- Loading Screen -->
    <LoadingScreen
      :show="loading"
      title="Memuat Dashboard"
      message="Mengambil data performa kasir Anda..."
    />
    <!-- Enhanced Header Kasir dengan Advanced Glass Effect -->
    <header class="bg-white/90 backdrop-blur-2xl shadow-xl shadow-green-500/5 border-b border-green-100/60 sticky top-0 z-50 relative">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <div class="flex items-center space-x-3">
                <div class="w-8 h-8 bg-gradient-to-br from-green-600 to-green-700 rounded-xl flex items-center justify-center shadow-lg">
                  <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                  </svg>
                </div>
                <h1 class="text-xl font-bold bg-gradient-to-r from-green-900 to-green-700 bg-clip-text text-transparent">KasirPro</h1>
              </div>
            </div>
            <nav class="hidden md:ml-8 md:flex space-x-1">
              <NuxtLink 
                to="/kasir/dashboard" 
                class="relative px-4 py-2 rounded-xl text-sm font-medium bg-green-600 text-white shadow-lg shadow-green-500/25 transition-all duration-300 hover:shadow-green-500/40 hover:scale-105"
              >
                <div class="flex items-center space-x-2">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                  </svg>
                  <span>Dashboard</span>
                </div>
              </NuxtLink>
              <NuxtLink 
                to="/kasir/products" 
                class="relative px-4 py-2 rounded-xl text-sm font-medium text-green-700 hover:text-green-900 hover:bg-green-50/80 transition-all duration-300 group"
              >
                <div class="flex items-center space-x-2">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                  </svg>
                  <span>Produk</span>
                </div>
              </NuxtLink>
              <NuxtLink 
                to="/kasir/categories" 
                class="relative px-4 py-2 rounded-xl text-sm font-medium text-green-700 hover:text-green-900 hover:bg-green-50/80 transition-all duration-300 group"
              >
                <div class="flex items-center space-x-2">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                  </svg>
                  <span>Kategori</span>
                </div>
              </NuxtLink>
              <NuxtLink 
                to="/kasir/transactions" 
                class="relative px-4 py-2 rounded-xl text-sm font-medium text-green-700 hover:text-green-900 hover:bg-green-50/80 transition-all duration-300 group"
              >
                <div class="flex items-center space-x-2">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                  </svg>
                  <span>Laporan</span>
                </div>
              </NuxtLink>
            </nav>
          </div>
          
          <div class="flex items-center space-x-4">
            <!-- User Profile -->
            <div class="relative">
              <button 
                @click="showUserMenu = !showUserMenu"
                class="flex items-center space-x-3 text-sm font-medium text-green-900 hover:text-green-700 transition-all duration-300 group"
              >
                <div class="relative">
                  <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-green-600 to-green-700 flex items-center justify-center shadow-lg group-hover:shadow-green-500/25 transition-all duration-300 border-2 border-white/80">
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
                  <div class="absolute -bottom-1 -right-1 w-3 h-3 bg-green-400 rounded-full border-2 border-white shadow-sm"></div>
                </div>
                <div class="text-left hidden lg:block">
                  <p class="font-semibold text-green-900">{{ user?.name }}</p>
                  <p class="text-xs text-green-600 capitalize">Kasir</p>
                </div>
              </button>
              
              <!-- User Menu Dropdown -->
              <div 
                v-if="showUserMenu"
                class="absolute right-0 mt-2 w-64 bg-white/95 backdrop-blur-xl rounded-2xl shadow-2xl shadow-green-500/10 border border-green-100/50 py-2 z-50"
              >
                <div class="px-4 py-3 border-b border-green-100/50">
                  <p class="text-sm font-semibold text-green-900">{{ user?.name }}</p>
                  <p class="text-xs text-green-600 truncate">{{ user?.email }}</p>
                </div>
                
                <NuxtLink 
                  to="/kasir/profile" 
                  @click="showUserMenu = false"
                  class="flex items-center w-full text-left px-4 py-3 text-sm text-green-700 hover:bg-green-50/80 hover:text-green-900 transition-all duration-300 group"
                >
                  <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                  </svg>
                  Profil Saya
                </NuxtLink>
                
                <div class="border-t border-green-100/50 my-1"></div>
                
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
            <div class="w-24 h-24 rounded-3xl bg-gradient-to-br from-green-600 via-green-700 to-emerald-800 flex items-center justify-center shadow-2xl shadow-green-500/30 border-4 border-white/90 relative overflow-hidden transform transition-all duration-500 hover:scale-110 hover:rotate-3">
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
              <div class="absolute inset-0 bg-gradient-to-br from-green-400/30 via-transparent to-emerald-600/30 rounded-3xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
              <!-- Animated Border Glow -->
              <div class="absolute inset-0 rounded-3xl border-2 border-green-400/50 animate-pulse"></div>
            </div>
            <!-- Enhanced Floating Status Indicator -->
            <div class="absolute -bottom-3 -right-3 w-8 h-8 bg-gradient-to-br from-emerald-400 to-green-500 rounded-full border-4 border-white shadow-xl flex items-center justify-center animate-bounce">
              <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
              </svg>
            </div>
            <!-- Decorative Elements -->
            <div class="absolute -top-2 -left-2 w-6 h-6 bg-green-400/20 rounded-full animate-ping"></div>
            <div class="absolute top-1/2 -right-4 w-3 h-3 bg-emerald-400/30 rounded-full animate-pulse"></div>
          </div>
          <div class="flex-1">
            <div class="space-y-3">
              <h1 class="text-5xl font-bold bg-gradient-to-r from-green-900 via-green-800 to-emerald-900 bg-clip-text text-transparent mb-3 animate-fade-in-up">
                Selamat datang, {{ user?.name }}! 👋
              </h1>
              <p class="text-green-700 text-xl mb-6 font-medium animate-fade-in-up animation-delay-200">Ringkasan performa kasir Anda hari ini</p>
              <div class="flex items-center space-x-6 text-sm">
                <div class="flex items-center space-x-3 bg-gradient-to-r from-emerald-50/90 to-lime-50/90 px-5 py-3 rounded-2xl backdrop-blur-sm border border-emerald-100/50 shadow-lg shadow-emerald-500/5 hover:shadow-emerald-500/10 transition-all duration-300 hover:scale-105">
                  <div class="w-3 h-3 bg-emerald-500 rounded-full animate-pulse"></div>
                  <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                  </svg>
                  <span class="font-semibold text-emerald-900">Kasir Aktif</span>
                </div>
                <div class="flex items-center space-x-3 bg-gradient-to-r from-lime-50/90 to-green-50/90 px-5 py-3 rounded-2xl backdrop-blur-sm border border-lime-100/50 shadow-lg shadow-lime-500/5 hover:shadow-lime-500/10 transition-all duration-300 hover:scale-105">
                  <div class="w-3 h-3 bg-lime-500 rounded-full animate-pulse"></div>
                  <svg class="w-5 h-5 text-lime-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                  </svg>
                  <span class="font-semibold text-lime-900">Sistem Ready</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Enhanced Stats Grid dengan Advanced Glass Morphism & Animations -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
        <!-- Pendapatan Hari Ini -->
        <div class="group relative bg-white/90 backdrop-blur-2xl rounded-3xl shadow-2xl shadow-green-500/10 border border-green-100/60 p-8 hover:shadow-3xl hover:shadow-green-500/20 transition-all duration-700 hover:scale-105 hover:border-green-200/70 hover:-translate-y-2 overflow-hidden animate-fade-in-up">
          <!-- Animated Background Gradient -->
          <div class="absolute inset-0 bg-gradient-to-br from-green-50/50 via-transparent to-emerald-50/30 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
          <!-- Floating Particles -->
          <div class="absolute top-4 right-4 w-2 h-2 bg-green-400/30 rounded-full animate-ping"></div>
          <div class="absolute bottom-6 left-6 w-1 h-1 bg-emerald-400/40 rounded-full animate-pulse"></div>

          <div class="relative z-10 flex items-center">
            <div class="flex-shrink-0 relative">
              <div class="w-16 h-16 bg-gradient-to-br from-green-500 via-green-600 to-emerald-700 rounded-3xl flex items-center justify-center shadow-xl shadow-green-500/30 group-hover:shadow-green-500/50 transition-all duration-500 group-hover:rotate-12 group-hover:scale-110">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                </svg>
              </div>
              <!-- Glow Effect -->
              <div class="absolute inset-0 rounded-3xl bg-green-400/20 blur-lg opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            </div>
            <div class="ml-6 flex-1">
              <p class="text-sm font-semibold text-green-700 mb-2 uppercase tracking-wide">Pendapatan Hari Ini</p>
              <p class="text-3xl font-bold text-green-900 mb-3 group-hover:text-green-800 transition-colors duration-300">Rp {{ formatCurrency(stats.revenueToday) }}</p>
              <div class="flex items-center space-x-2">
                <div class="w-3 h-3 bg-gradient-to-r from-emerald-400 to-green-500 rounded-full animate-pulse shadow-sm"></div>
                <p class="text-xs font-medium text-green-600">Total pendapatan Anda</p>
                <svg class="w-3 h-3 text-green-500 animate-bounce" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
              </div>
            </div>
          </div>
          <!-- Animated Border -->
          <div class="absolute inset-0 rounded-3xl border-2 border-transparent bg-gradient-to-r from-green-500/20 via-emerald-500/20 to-green-500/20 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
        </div>

        <!-- Total Transaksi -->
        <div class="group relative bg-white/90 backdrop-blur-2xl rounded-3xl shadow-2xl shadow-emerald-500/10 border border-emerald-100/60 p-8 hover:shadow-3xl hover:shadow-emerald-500/20 transition-all duration-700 hover:scale-105 hover:border-emerald-200/70 hover:-translate-y-2 overflow-hidden animate-fade-in-up animation-delay-100">
          <div class="absolute inset-0 bg-gradient-to-br from-emerald-50/50 via-transparent to-green-50/30 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
          <div class="absolute top-6 right-6 w-2 h-2 bg-emerald-400/30 rounded-full animate-ping"></div>
          <div class="absolute bottom-8 left-8 w-1 h-1 bg-green-400/40 rounded-full animate-pulse"></div>

          <div class="relative z-10 flex items-center">
            <div class="flex-shrink-0 relative">
              <div class="w-16 h-16 bg-gradient-to-br from-emerald-500 via-emerald-600 to-green-700 rounded-3xl flex items-center justify-center shadow-xl shadow-emerald-500/30 group-hover:shadow-emerald-500/50 transition-all duration-500 group-hover:rotate-12 group-hover:scale-110">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                </svg>
              </div>
              <div class="absolute inset-0 rounded-3xl bg-emerald-400/20 blur-lg opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            </div>
            <div class="ml-6 flex-1">
              <p class="text-sm font-semibold text-emerald-700 mb-2 uppercase tracking-wide">Total Transaksi</p>
              <p class="text-3xl font-bold text-green-900 mb-3 group-hover:text-emerald-800 transition-colors duration-300">{{ stats.totalTransactionsToday }}</p>
              <div class="flex items-center space-x-2">
                <div class="w-3 h-3 bg-gradient-to-r from-emerald-400 to-green-500 rounded-full animate-pulse shadow-sm"></div>
                <p class="text-xs font-medium text-emerald-600">Transaksi Anda hari ini</p>
                <svg class="w-3 h-3 text-green-500 animate-bounce" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
              </div>
            </div>
          </div>
          <div class="absolute inset-0 rounded-3xl border-2 border-transparent bg-gradient-to-r from-emerald-500/20 via-green-500/20 to-emerald-500/20 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
        </div>

        <!-- Produk Terjual -->
        <div class="group relative bg-white/90 backdrop-blur-2xl rounded-3xl shadow-2xl shadow-lime-500/10 border border-lime-100/60 p-8 hover:shadow-3xl hover:shadow-lime-500/20 transition-all duration-700 hover:scale-105 hover:border-lime-200/70 hover:-translate-y-2 overflow-hidden animate-fade-in-up animation-delay-200">
          <div class="absolute inset-0 bg-gradient-to-br from-lime-50/50 via-transparent to-emerald-50/30 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
          <div class="absolute top-8 right-8 w-2 h-2 bg-lime-400/30 rounded-full animate-ping"></div>
          <div class="absolute bottom-10 left-10 w-1 h-1 bg-emerald-400/40 rounded-full animate-pulse"></div>

          <div class="relative z-10 flex items-center">
            <div class="flex-shrink-0 relative">
              <div class="w-16 h-16 bg-gradient-to-br from-lime-500 via-lime-600 to-emerald-700 rounded-3xl flex items-center justify-center shadow-xl shadow-lime-500/30 group-hover:shadow-lime-500/50 transition-all duration-500 group-hover:rotate-12 group-hover:scale-110">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                </svg>
              </div>
              <div class="absolute inset-0 rounded-3xl bg-lime-400/20 blur-lg opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            </div>
            <div class="ml-6 flex-1">
              <p class="text-sm font-semibold text-lime-700 mb-2 uppercase tracking-wide">Produk Terjual</p>
              <p class="text-3xl font-bold text-green-900 mb-3 group-hover:text-lime-800 transition-colors duration-300">{{ stats.productsSold }}</p>
              <div class="flex items-center space-x-2">
                <div class="w-3 h-3 bg-gradient-to-r from-lime-400 to-emerald-500 rounded-full animate-pulse shadow-sm"></div>
                <p class="text-xs font-medium text-lime-600">Produk dari transaksi Anda</p>
                <svg class="w-3 h-3 text-green-500 animate-bounce" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
              </div>
            </div>
          </div>
          <div class="absolute inset-0 rounded-3xl border-2 border-transparent bg-gradient-to-r from-lime-500/20 via-emerald-500/20 to-lime-500/20 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
        </div>

        <!-- Rata-rata Transaksi -->
        <div class="group relative bg-white/90 backdrop-blur-2xl rounded-3xl shadow-2xl shadow-teal-500/10 border border-teal-100/60 p-8 hover:shadow-3xl hover:shadow-teal-500/20 transition-all duration-700 hover:scale-105 hover:border-teal-200/70 hover:-translate-y-2 overflow-hidden animate-fade-in-up animation-delay-300">
          <div class="absolute inset-0 bg-gradient-to-br from-teal-50/50 via-transparent to-green-50/30 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
          <div class="absolute top-10 right-10 w-2 h-2 bg-teal-400/30 rounded-full animate-ping"></div>
          <div class="absolute bottom-12 left-12 w-1 h-1 bg-green-400/40 rounded-full animate-pulse"></div>

          <div class="relative z-10 flex items-center">
            <div class="flex-shrink-0 relative">
              <div class="w-16 h-16 bg-gradient-to-br from-teal-500 via-teal-600 to-green-700 rounded-3xl flex items-center justify-center shadow-xl shadow-teal-500/30 group-hover:shadow-teal-500/50 transition-all duration-500 group-hover:rotate-12 group-hover:scale-110">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
              </div>
              <div class="absolute inset-0 rounded-3xl bg-teal-400/20 blur-lg opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            </div>
            <div class="ml-6 flex-1">
              <p class="text-sm font-semibold text-teal-700 mb-2 uppercase tracking-wide">Rata-rata Transaksi</p>
              <p class="text-3xl font-bold text-green-900 mb-3 group-hover:text-teal-800 transition-colors duration-300">Rp {{ formatCurrency(stats.averageTransaction) }}</p>
              <div class="flex items-center space-x-2">
                <div class="w-3 h-3 bg-gradient-to-r from-teal-400 to-green-500 rounded-full animate-pulse shadow-sm"></div>
                <p class="text-xs font-medium text-teal-600">Per transaksi Anda</p>
                <svg class="w-3 h-3 text-green-500 animate-bounce" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
              </div>
            </div>
          </div>
          <div class="absolute inset-0 rounded-3xl border-2 border-transparent bg-gradient-to-r from-teal-500/20 via-green-500/20 to-teal-500/20 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
        </div>
      </div>

      <!-- Charts and Recent Activity -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Revenue Chart - HANYA UNTUK KASIR INI -->
        <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl shadow-green-500/5 border border-green-100/50 p-6">
          <div class="flex justify-between items-center mb-6">
            <div>
              <h3 class="text-lg font-semibold text-green-900">Pendapatan Anda 7 Hari Terakhir</h3>
              <p class="text-sm text-green-600 mt-1">
                {{ currentDateDisplay }}
              </p>
            </div>
            <div class="flex items-center space-x-3">
              <!-- Date Display -->
              <div class="flex items-center space-x-2 bg-green-50/80 px-3 py-2 rounded-xl">
                <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                <span class="text-sm font-medium text-green-700">{{ currentDateDisplay }}</span>
              </div>
              
              <!-- Refresh Button -->
              <button 
                @click="loadRevenueData"
                :disabled="loadingChart"
                class="flex items-center space-x-2 bg-green-600 text-white px-4 py-2 rounded-xl hover:bg-green-700 transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed"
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
                <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-green-600 mx-auto mb-4"></div>
                <p class="text-green-600">Memuat data pendapatan Anda...</p>
              </div>
            </div>
            
            <!-- Chart Data -->
            <div v-else-if="revenueData.length > 0" class="h-full">
              <!-- Chart Header Info -->
              <div class="flex justify-between items-center mb-4 px-2">
                <div class="text-sm text-green-600">
                  Total 7 hari: <span class="font-semibold text-green-700">Rp {{ formatCurrency(totalRevenueWeek) }}</span>
                </div>
                <div class="text-sm text-green-600">
                  Hari ini: <span class="font-semibold text-green-700">Rp {{ formatCurrency(todayRevenue) }}</span>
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
                          ? 'bg-gradient-to-t from-green-600 to-green-700 shadow-green-500/30 ring-2 ring-green-400 ring-opacity-50' 
                          : data.revenue > 0 
                            ? 'bg-gradient-to-t from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 shadow-green-500/25'
                            : 'bg-gradient-to-t from-gray-300 to-gray-400 hover:from-gray-400 hover:to-gray-500'
                      ]"
                      :style="{ 
                        height: `${getBarHeight(data.revenue)}%`,
                        minHeight: '20px'
                      }"
                    >
                      <!-- Today Indicator -->
                      <div 
                        v-if="data.isToday"
                        class="absolute -top-6 left-1/2 transform -translate-x-1/2 bg-green-600 text-white text-xs py-1 px-2 rounded-full font-semibold shadow-lg"
                      >
                       
                      </div>

                      <!-- Hover Tooltip -->
                      <div class="absolute -top-20 left-1/2 transform -translate-x-1/2 bg-black text-white text-xs py-2 px-3 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity duration-300 whitespace-nowrap z-10 shadow-xl">
                        <div class="font-bold text-sm mb-1">
                          {{ data.revenue > 0 ? `Rp ${formatCurrency(data.revenue)}` : 'Tidak ada pendapatan' }}
                        </div>
                        <div class="text-gray-300 text-xs">
                          {{ data.date }} • {{ data.day }}
                        </div>
                        <div class="text-green-400 text-xs font-semibold mt-1">
                          💰 Pendapatan Anda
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
                            ? 'text-green-700 font-bold scale-110' 
                            : 'text-gray-700'
                        ]"
                      >
                        {{ data.date }}
                      </p>
                      <p 
                        :class="[
                          'text-xs transition-all duration-300',
                          data.isToday 
                            ? 'text-green-600 font-semibold' 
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
                <p class="text-gray-500 font-medium mb-2">Belum ada data pendapatan</p>
                <p class="text-sm text-gray-400 mb-4">Data akan muncul setelah Anda melakukan transaksi</p>
                <NuxtLink 
                  to="/kasir/transactions"
                  class="inline-flex items-center space-x-2 bg-green-600 text-white px-4 py-2 rounded-xl hover:bg-green-700 transition-all duration-300"
                >
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                  </svg>
                  <span>Buat Transaksi</span>
                </NuxtLink>
              </div>
            </div>
          </div>

          <!-- Chart Footer dengan Auto Refresh Info -->
          <div class="flex justify-between items-center mt-4 text-xs text-green-600">
            <div class="flex items-center space-x-2">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
              <span>Auto refresh setiap 5 menit</span>
            </div>
            <div class="flex items-center space-x-2">
              <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
              <span>Data Pribadi Anda</span>
            </div>
          </div>
        </div>

     <!-- Recent Transactions (kanan) - DIBUAT SCROLLABLE -->
    <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl shadow-green-500/5 border border-green-100/50 p-6">
      <div class="flex justify-between items-center mb-6">
        <div>
          <h3 class="text-lg font-semibold text-green-900">Transaksi Terbaru Anda</h3>
          <p class="text-sm text-green-600 mt-1">
            {{ recentTransactions.length }} transaksi ditemukan
          </p>
        </div>
        <button 
          @click="loadRecentTransactions"
          :disabled="loading"
          class="flex items-center space-x-2 bg-green-600 text-white px-4 py-2 rounded-xl hover:bg-green-700 transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed"
        >
          <svg 
            class="w-4 h-4" 
            :class="{ 'animate-spin': loading }" 
            fill="none" 
            stroke="currentColor" 
            viewBox="0 0 24 24"
          >
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
          </svg>
          <span class="text-sm">{{ loading ? 'Memuat...' : 'Refresh' }}</span>
        </button>
      </div>

      <!-- Scrollable Transactions Container -->
      <div class="h-96 overflow-y-auto custom-scrollbar pr-2">
        <!-- Loading State -->
        <div v-if="loading && recentTransactions.length === 0" class="h-full flex items-center justify-center">
          <div class="text-center">
            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-green-600 mx-auto mb-4"></div>
            <p class="text-green-600">Memuat transaksi Anda...</p>
          </div>
        </div>

        <!-- Transactions List -->
        <div v-else-if="recentTransactions.length > 0" class="space-y-4">
          <div 
            v-for="transaction in recentTransactions" 
            :key="transaction.id"
            class="group relative overflow-hidden"
          >
            <!-- Main Transaction Card -->
            <div class="flex items-center justify-between p-5 bg-gradient-to-r from-white to-green-50/80 rounded-2xl border border-green-200/60 hover:border-green-300/80 transition-all duration-500 group-hover:shadow-2xl group-hover:shadow-green-500/15 hover:scale-[1.02] backdrop-blur-sm">
              
              <!-- Left Section - Product & Info -->
              <div class="flex items-center space-x-4 flex-1 min-w-0">
                <!-- Icon Container dengan Animasi -->
                <div class="relative">
                  <div class="w-14 h-14 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center shadow-lg shadow-green-500/30 group-hover:shadow-green-500/50 transition-all duration-500 group-hover:scale-110">
                    <svg class="w-7 h-7 text-white transform group-hover:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                  </div>
                  <!-- Ping Animation -->
                  <div class="absolute -top-1 -right-1 w-4 h-4 bg-green-400 rounded-full border-2 border-white animate-ping opacity-75"></div>
                  <div class="absolute -top-1 -right-1 w-4 h-4 bg-green-500 rounded-full border-2 border-white"></div>
                </div>

                <!-- Product Info -->
                <div class="flex-1 min-w-0 space-y-2">
                  <!-- Product Name -->
                  <div class="flex items-start space-x-2">
                    <p class="font-bold text-green-900 text-lg leading-tight truncate">
                      {{ transaction.product_name }}
                    </p>
                    <!-- New Badge untuk transaksi sangat baru -->
                    <span 
                      v-if="isNewTransaction(transaction.transaction_date)"
                      class="inline-flex items-center px-2 py-1 rounded-full text-xs font-bold bg-red-500 text-white border border-red-600 shadow-sm"
                    >
                      NEW
                    </span>
                  </div>

                  <!-- Transaction Details -->
                  <div class="flex flex-col sm:flex-row sm:items-center space-y-1 sm:space-y-0 sm:space-x-4 text-sm">
                    <!-- Transaction Code -->
                    <div class="flex items-center space-x-1 text-green-700">
                      <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                      </svg>
                      <span class="font-medium">Kode:</span>
                      <span class="text-green-800 font-semibold">{{ transaction.transaction_code || `TRX-${transaction.id}` }}</span>
                    </div>

                    <!-- Date -->
                    <div class="flex items-center space-x-1 text-green-500">
                      <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                      </svg>
                      <span>{{ formatDate(transaction.transaction_date) }}</span>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Right Section - Amount & Status -->
              <div class="flex flex-col items-end space-y-3 ml-4">
                <!-- Amount -->
                <div class="text-right">
                  <p class="text-xs font-semibold text-green-600 uppercase tracking-wide mb-1">Total</p>
                  <p class="text-2xl font-bold text-green-900 bg-gradient-to-r from-green-600 to-green-700 bg-clip-text text-transparent">
                    Rp {{ formatCurrency(transaction.total_amount) }}
                  </p>
                </div>

                <!-- Status Badge -->
                <div class="relative">
                  <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-bold bg-gradient-to-r from-green-500 to-green-600 text-white border border-green-600 shadow-lg shadow-green-500/25 hover:shadow-green-500/40 transition-all duration-300 group-hover:scale-105">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    Berhasil
                  </span>
                  <!-- Glow Effect -->
                  <div class="absolute inset-0 rounded-full bg-green-400 blur-sm group-hover:blur-md transition-all duration-500 opacity-0 group-hover:opacity-50 -z-10"></div>
                </div>
              </div>
            </div>

            <!-- Background Glow Effect -->
            <div class="absolute inset-0 bg-gradient-to-r from-green-500/5 to-emerald-500/5 rounded-2xl blur-xl group-hover:blur-2xl transition-all duration-500 opacity-0 group-hover:opacity-100 -z-10"></div>
          </div>
        </div>

        <!-- Empty State -->
        <div 
          v-else-if="!loading && recentTransactions.length === 0" 
          class="h-full flex items-center justify-center"
        >
          <div class="text-center py-8">
            <div class="w-20 h-20 bg-gradient-to-br from-green-400 to-green-600 rounded-3xl flex items-center justify-center shadow-lg shadow-green-500/25 mx-auto mb-4">
              <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
              </svg>
            </div>
            <h3 class="text-lg font-bold text-green-900 mb-2">Belum Ada Transaksi</h3>
            <p class="text-green-600 mb-4">Transaksi yang Anda proses akan muncul di sini</p>
            <NuxtLink 
              to="/kasir/transactions"
              class="inline-flex items-center space-x-2 bg-green-600 text-white px-6 py-3 rounded-xl hover:bg-green-700 transition-all duration-300 shadow-lg shadow-green-500/25 hover:shadow-green-500/40 hover:scale-105"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
              </svg>
              <span>Buat Transaksi</span>
            </NuxtLink>
          </div>
        </div>
      </div>
    </div>
      </div>

      <!-- Quick Actions -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <NuxtLink 
          to="/kasir/products" 
          class="group bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl shadow-green-500/5 border border-green-100/50 p-6 hover:shadow-2xl hover:shadow-green-500/10 transition-all duration-500 hover:scale-105 hover:border-green-200/50"
        >
          <div class="flex items-center">
            <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center shadow-lg shadow-green-500/25 group-hover:shadow-green-500/40 transition-all duration-300">
              <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
              </svg>
            </div>
            <div class="ml-4">
              <h3 class="font-semibold text-green-900">Kelola Produk</h3>
              <p class="text-sm text-green-600">Lihat & kelola produk</p>
            </div>
          </div>
        </NuxtLink>

        <NuxtLink 
          to="/kasir/transactions" 
          class="group bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl shadow-green-500/5 border border-green-100/50 p-6 hover:shadow-2xl hover:shadow-green-500/10 transition-all duration-500 hover:scale-105 hover:border-green-200/50"
        >
          <div class="flex items-center">
            <div class="w-12 h-12 bg-gradient-to-br from-cyan-500 to-cyan-600 rounded-2xl flex items-center justify-center shadow-lg shadow-cyan-500/25 group-hover:shadow-cyan-500/40 transition-all duration-300">
              <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
              </svg>
            </div>
            <div class="ml-4">
              <h3 class="font-semibold text-green-900">Transaksi</h3>
              <p class="text-sm text-cyan-600">Buat transaksi baru</p>
            </div>
          </div>
        </NuxtLink>

        <NuxtLink 
          to="/kasir/categories" 
          class="group bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl shadow-green-500/5 border border-green-100/50 p-6 hover:shadow-2xl hover:shadow-green-500/10 transition-all duration-500 hover:scale-105 hover:border-green-200/50"
        >
          <div class="flex items-center">
            <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-2xl flex items-center justify-center shadow-lg shadow-indigo-500/25 group-hover:shadow-indigo-500/40 transition-all duration-300">
              <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
              </svg>
            </div>
            <div class="ml-4">
              <h3 class="font-semibold text-green-900">Kategori</h3>
              <p class="text-sm text-indigo-600">Kelola kategori</p>
            </div>
          </div>
        </NuxtLink>

        <button 
          @click="refreshData"
          :disabled="loading"
          class="group bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl shadow-green-500/5 border border-green-100/50 p-6 hover:shadow-2xl hover:shadow-green-500/10 transition-all duration-500 hover:scale-105 hover:border-green-200/50 text-left disabled:opacity-50 disabled:cursor-not-allowed"
        >
          <div class="flex items-center">
            <div class="w-12 h-12 bg-gradient-to-br from-violet-500 to-violet-600 rounded-2xl flex items-center justify-center shadow-lg shadow-violet-500/25 group-hover:shadow-violet-500/40 transition-all duration-300">
              <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
              </svg>
            </div>
            <div class="ml-4">
              <h3 class="font-semibold text-green-900">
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

// Data state untuk revenue real-time
const revenueData = ref([])
const lastUpdateTime = ref('')
const currentDateDisplay = ref('')
const totalRevenueWeek = ref(0)
const todayRevenue = ref(0)

// Data state lainnya
const stats = ref({
  revenueToday: 0,
  totalTransactionsToday: 0,
  productsSold: 0,
  averageTransaction: 0
})

const recentTransactions = ref([])

// Constants
const API_BASE_URL = 'http://127.0.0.1:8000/api'

// Utility functions
const getUserInitial = (name) => {
  if (!name) return 'K'
  return name.charAt(0).toUpperCase()
}


const handleImageError = (event) => {
  console.log('🖼️ Image failed to load, using fallback')
  event.target.style.display = 'none'
}

const formatCurrency = (amount) => {
  if (!amount) return '0'
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0,
    maximumFractionDigits: 0
  }).format(amount).replace('Rp', '').trim()
}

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

const getBarHeight = (value) => {
  if (!revenueData.value.length) return 20
  
  const maxRevenue = Math.max(...revenueData.value.map(item => item.revenue))
  if (maxRevenue === 0) return 20
  
  const height = (value / maxRevenue) * 80
  return Math.max(height, 20)
}

const getCurrentDateDisplay = () => {
  return new Date().toLocaleDateString('id-ID', {
    weekday: 'long',
    year: 'numeric',
    month: 'long',
    day: 'numeric',
    timeZone: 'Asia/Jakarta'
  })
}

const getLastUpdateTime = () => {
  return new Date().toLocaleDateString('id-ID', {
    day: '2-digit',
    month: 'short',
    year: 'numeric',
    timeZone: 'Asia/Jakarta'
  })
}

const formatDate = (dateString) => {
  if (!dateString) return '-'
  try {
    let date
    if (dateString.includes('T') && !dateString.includes('+') && !dateString.includes('Z')) {
      date = new Date(dateString + 'Z')
    } else {
      date = new Date(dateString)
    }
    
    if (isNaN(date.getTime())) return '-'
    
    // Convert to Jakarta time
    const jakartaTime = new Date(date.getTime() + (7 * 60 * 60 * 1000))
    
    return jakartaTime.toLocaleDateString('id-ID', {
      day: '2-digit',
      month: 'short',
      year: 'numeric',
      timeZone: 'Asia/Jakarta'
    })
  } catch {
    return '-'
  }
}

const isNewTransaction = (dateString) => {
  if (!dateString) return false
  try {
    const transactionDate = new Date(dateString)
    const now = new Date()
    const fiveMinutesAgo = new Date(now.getTime() - 5 * 60000) // 5 menit yang lalu
    
    return transactionDate > fiveMinutesAgo
  } catch {
    return false
  }
}

// ✅ LOAD REVENUE DATA - HANYA UNTUK KASIR INI
const loadRevenueData = async () => {
  try {
    loadingChart.value = true
    console.log('🔄 Loading revenue data for current cashier...')

    // Update waktu terakhir
    lastUpdateTime.value = getLastUpdateTime()
    currentDateDisplay.value = getCurrentDateDisplay()

    // Ambil semua transaksi untuk menghitung revenue kasir ini
    const response = await $fetch(`${API_BASE_URL}/transactions`, {
      method: 'GET',
      headers: {
        'Content-Type': 'application/json'
      }
    })

    console.log('💰 Revenue Transactions Response:', response)

    if (response?.success) {
      const allTransactions = response.data || []
      
      // Filter hanya transaksi dari kasir yang sedang login
      const myName = user.value?.name
      const myUserId = user.value?.id
      
      const myTransactions = allTransactions.filter(transaction => {
        const isMyTransactionByName = transaction.cashier_name === myName
        const isMyTransactionById = myUserId && transaction.cashier_id === myUserId
        const isMyTransactionByCreated = myUserId && transaction.created_by === myUserId
        
        return isMyTransactionByName || isMyTransactionById || isMyTransactionByCreated
      })
      
      console.log('✅ My transactions for revenue:', myTransactions.length)
      
      // Generate revenue data 7 hari terakhir dari transaksi kasir ini
      const today = new Date()
      const revenueByDate = {}
      
      // Inisialisasi 7 hari terakhir
      for (let i = 6; i >= 0; i--) {
        const date = new Date(today)
        date.setDate(date.getDate() - i)
        const dateString = date.toISOString().split('T')[0]
        revenueByDate[dateString] = 0
      }
      
      // Hitung revenue per hari dari transaksi kasir ini
      myTransactions.forEach(transaction => {
        const transactionDate = transaction.transaction_date?.split('T')[0]
        if (transactionDate && revenueByDate.hasOwnProperty(transactionDate)) {
          revenueByDate[transactionDate] += parseFloat(transaction.total_amount) || 0
        }
      })
      
      // Format data untuk chart
      const chartData = []
      for (let i = 6; i >= 0; i--) {
        const date = new Date(today)
        date.setDate(date.getDate() - i)
        const dateString = date.toISOString().split('T')[0]
        const isToday = dateString === today.toISOString().split('T')[0]
        
        chartData.push({
          date: `${date.getDate()} ${date.toLocaleDateString('id-ID', { month: 'short', timeZone: 'Asia/Jakarta' })}`,
          day: date.toLocaleDateString('id-ID', { weekday: 'short', timeZone: 'Asia/Jakarta' }),
          revenue: revenueByDate[dateString] || 0,
          original_date: dateString,
          isToday: isToday
        })
      }
      
      revenueData.value = chartData
      totalRevenueWeek.value = chartData.reduce((sum, item) => sum + item.revenue, 0)
      todayRevenue.value = revenueByDate[today.toISOString().split('T')[0]] || 0

      console.log('✅ Revenue data for current cashier loaded:', {
        totalRevenueWeek: totalRevenueWeek.value,
        todayRevenue: todayRevenue.value,
        dataPoints: chartData.length
      })

    } else {
      console.error('❌ Revenue response not successful')
      setDemoRevenueData()
    }
  } catch (error) {
    console.error('🚨 Error loading revenue:', error)
    setDemoRevenueData()
  } finally {
    loadingChart.value = false
  }
}

// ✅ LOAD RECENT TRANSACTIONS - HANYA UNTUK KASIR YANG LOGIN
const loadRecentTransactions = async () => {
  try {
    console.log('🔄 Loading recent transactions for current cashier...')

    const response = await $fetch(`${API_BASE_URL}/transactions`, {
      method: 'GET',
      headers: {
        'Content-Type': 'application/json'
      }
    })

    console.log('💳 All Transactions Response:', response)

    if (response?.success) {
      const allTransactions = response.data || []
      console.log('📝 Number of all transactions:', allTransactions.length)
      
      // Filter hanya transaksi dari kasir yang sedang login
      const myName = user.value?.name
      const myUserId = user.value?.id
      
      console.log('👤 Current user:', { name: myName, id: myUserId })
      
      const myTransactions = allTransactions.filter(transaction => {
        // Cek berdasarkan nama kasir
        const isMyTransactionByName = transaction.cashier_name === myName
        
        // Cek berdasarkan user ID (jika ada)
        const isMyTransactionById = myUserId && transaction.cashier_id === myUserId
        
        // Cek berdasarkan created_by (jika ada)
        const isMyTransactionByCreated = myUserId && transaction.created_by === myUserId
        
        return isMyTransactionByName || isMyTransactionById || isMyTransactionByCreated
      })
      
      console.log('✅ My transactions after filter:', myTransactions.length)
      
      if (myTransactions.length > 0) {
        // Ambil 5 transaksi terbaru
        const sortedTransactions = myTransactions
          .sort((a, b) => new Date(b.transaction_date) - new Date(a.transaction_date))
          .slice(0, 5)
        
        recentTransactions.value = sortedTransactions.map(transaction => {
          const transactionDate = transaction.created_at || transaction.transaction_date
          
          return {
            id: transaction.id,
            transaction_code: transaction.transaction_code,
            product_name: transaction.product_name || 'Produk',
            total_amount: parseFloat(transaction.total_amount) || 0,
            transaction_date: transactionDate,
            cashier_name: transaction.cashier_name || user.value?.name || 'Kasir'
          }
        })
      } else {
        console.log('📝 No transactions found for current cashier')
        setDemoTransactions()
      }
    } else {
      console.error('❌ API not successful')
      setDemoTransactions()
    }
  } catch (error) {
    console.error('🚨 Error:', error)
    setDemoTransactions()
  }
}

// ✅ LOAD DASHBOARD STATS - HANYA UNTUK KASIR YANG LOGIN
const loadDashboardStats = async () => {
  try {
    console.log('🔄 Loading dashboard stats for current cashier...')
    
    // Pertama, ambil semua transaksi untuk menghitung stats kasir ini
    const response = await $fetch(`${API_BASE_URL}/transactions`, {
      method: 'GET',
      headers: {
        'Content-Type': 'application/json'
      }
    })

    console.log('📊 Stats Transactions Response:', response)

    if (response?.success) {
      const allTransactions = response.data || []
      
      // Filter hanya transaksi dari kasir yang sedang login
      const myName = user.value?.name
      const myUserId = user.value?.id
      
      const myTransactions = allTransactions.filter(transaction => {
        const isMyTransactionByName = transaction.cashier_name === myName
        const isMyTransactionById = myUserId && transaction.cashier_id === myUserId
        const isMyTransactionByCreated = myUserId && transaction.created_by === myUserId
        
        return isMyTransactionByName || isMyTransactionById || isMyTransactionByCreated
      })
      
      // Hitung stats hanya dari transaksi kasir ini
      const today = new Date().toISOString().split('T')[0]
      const todayTransactions = myTransactions.filter(t => {
        const transactionDate = new Date(t.transaction_date).toISOString().split('T')[0]
        return transactionDate === today
      })
      
      const revenueToday = todayTransactions.reduce((sum, t) => sum + (parseFloat(t.total_amount) || 0), 0)
      const totalTransactionsToday = todayTransactions.length
      const productsSold = todayTransactions.reduce((sum, t) => sum + (t.quantity || 1), 0)
      const averageTransaction = totalTransactionsToday > 0 ? revenueToday / totalTransactionsToday : 0
      
      stats.value = {
        revenueToday: revenueToday,
        totalTransactionsToday: totalTransactionsToday,
        productsSold: productsSold,
        averageTransaction: averageTransaction
      }
      
      console.log('✅ My stats loaded:', stats.value)
    } else {
      console.error('❌ Stats response not successful')
      setDemoData()
    }
  } catch (error) {
    console.error('🚨 Error loading stats:', error)
    setDemoData()
  }
}

// ✅ DEMO DATA FALLBACKS
const setDemoData = () => {
  console.log('🎮 Setting demo data for stats...')
  stats.value = {
    revenueToday: 1250000,
    totalTransactionsToday: 8,
    productsSold: 15,
    averageTransaction: 156250
  }
}


const setDemoRevenueData = () => {
  console.log('🎮 Setting demo revenue data for current cashier...')
  
  const today = new Date()
  const todayFormatted = today.toISOString().split('T')[0]
  const demoData = []
  
  for (let i = 6; i >= 0; i--) {
    const date = new Date(today)
    date.setDate(date.getDate() - i)
    const dateString = date.toISOString().split('T')[0]
    const isToday = dateString === todayFormatted
    
    // Generate revenue yang lebih realistis
    let revenue
    if (isToday) {
      const currentHour = today.getHours()
      revenue = Math.min(currentHour * 150000, 2000000)
    } else {
      revenue = Math.random() * 1800000 + 200000
    }
    
    demoData.push({
      date: `${date.getDate()} ${date.toLocaleDateString('id-ID', { month: 'short', timeZone: 'Asia/Jakarta' })}`,
      day: date.toLocaleDateString('id-ID', { weekday: 'short', timeZone: 'Asia/Jakarta' }),
      revenue: Math.round(revenue),
      original_date: dateString,
      isToday: isToday
    })
  }
  
  revenueData.value = demoData
  totalRevenueWeek.value = demoData.reduce((sum, item) => sum + item.revenue, 0)
  todayRevenue.value = demoData.find(item => item.isToday)?.revenue || 0
  
  lastUpdateTime.value = getLastUpdateTime()
  currentDateDisplay.value = getCurrentDateDisplay()
}

// ✅ REFRESH ALL DATA
const refreshData = async () => {
  loading.value = true
  try {
    console.log('🔄 Starting COMPLETE data refresh for current cashier...')
    
    await Promise.all([
      loadDashboardStats(),
      loadRecentTransactions(),
      loadRevenueData()
    ])

    console.log('✅ All data refreshed successfully for current cashier')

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

// Lifecycle
onMounted(() => {
  console.log('📊 Kasir Dashboard mounted')
  console.log('👤 User:', user.value)
  
  // Load data pertama kali
  refreshData()
  
  // Auto refresh untuk revenue data setiap 5 menit
  setInterval(() => {
    if (!loadingChart.value) {
      loadRevenueData()
    }
  }, 5 * 60 * 1000)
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
  background: rgba(34, 197, 94, 0.1);
  border-radius: 12px;
}

.custom-scrollbar::-webkit-scrollbar-thumb {
  background: linear-gradient(135deg, rgba(34, 197, 94, 0.4), rgba(16, 185, 129, 0.4));
  border-radius: 12px;
  border: 2px solid rgba(255, 255, 255, 0.8);
}

.custom-scrollbar::-webkit-scrollbar-thumb:hover {
  background: linear-gradient(135deg, rgba(34, 197, 94, 0.6), rgba(16, 185, 129, 0.6));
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
  background: linear-gradient(135deg, #166534, #16a34a, #22c55e, #4ade80);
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
  box-shadow: 0 8px 25px rgba(34, 197, 94, 0.3);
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

/* Animation untuk highlight perubahan data */
@keyframes highlightChange {
  0% { background-color: rgba(34, 197, 94, 0.1); }
  50% { background-color: rgba(34, 197, 94, 0.3); }
  100% { background-color: transparent; }
}

.highlight-update {
  animation: highlightChange 1s ease-in-out;
}
</style>