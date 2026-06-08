<template>
  <div class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-blue-25">
    <!-- Loading Screen -->
    <LoadingScreen
      :show="loading"
      theme="blue"
      title="Memuat Data Kasir"
      message="Mengambil data kasir dan statistik..."
    />
    <!-- Enhanced Header dengan Glass Effect -->
    <header class="bg-white/80 backdrop-blur-xl shadow-sm border-b border-blue-100/50 sticky top-0 z-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <div class="flex items-center space-x-3">
                <div class="w-8 h-8 bg-gradient-to-br from-blue-600 to-blue-700 rounded-xl flex items-center justify-center shadow-lg">
                  <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                  </svg>
                </div>
                <h1 class="text-xl font-bold bg-gradient-to-r from-blue-900 to-blue-700 bg-clip-text text-transparent">KasirPro</h1>
              </div>
            </div>
            <nav class="hidden md:ml-8 md:flex space-x-1">
              <NuxtLink 
                to="/admin/dashboard" 
                class="relative px-4 py-2 rounded-xl text-sm font-medium text-blue-700 hover:text-blue-900 hover:bg-blue-50/80 transition-all duration-300 group"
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
                class="relative px-4 py-2 rounded-xl text-sm font-medium bg-blue-600 text-white shadow-lg shadow-blue-500/25 transition-all duration-300 hover:shadow-blue-500/40 hover:scale-105"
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
            <div class="relative">
              <button 
                @click="showUserMenu = !showUserMenu"
                class="flex items-center space-x-2 text-sm font-medium text-blue-900 hover:text-blue-700 transition-all duration-300 group"
              >
                <div class="relative">
                  <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-blue-600 to-blue-700 flex items-center justify-center shadow-lg group-hover:shadow-blue-500/25 transition-all duration-300 border-2 border-white/80">
                    <img 
                      v-if="currentUser?.photo_url"
                      :src="currentUser.photo_url" 
                      :alt="currentUser?.name"
                      class="w-full h-full rounded-2xl object-cover"
                    />
                    <span v-else class="text-white font-semibold text-sm">
                      {{ getUserInitial(currentUser?.name) }}
                    </span>
                  </div>
                </div>
                <span class="hidden sm:block">{{ currentUser?.name }}</span>
              </button>
            </div>
          </div>
        </div>
      </div>
    </header>
    
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Enhanced Page Header -->
      <div class="mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
          <div class="space-y-2">
            <h1 class="text-3xl font-bold bg-gradient-to-r from-blue-900 to-blue-700 bg-clip-text text-transparent">
              Management Kasir
            </h1>
            <p class="text-blue-600 text-lg">Kelola akses kasir dan persetujuan akun</p>
          </div>
          <div class="flex items-center space-x-3">
            <!-- Enhanced Auto Refresh Toggle -->
            <div class="flex items-center space-x-2 bg-white/80 backdrop-blur-sm rounded-xl px-4 py-2 border border-blue-200/50 shadow-lg shadow-blue-500/5">
              <button
                @click="toggleAutoRefresh"
                :class="[
                  'relative inline-flex h-6 w-11 items-center rounded-full transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2',
                  autoRefresh ? 'bg-blue-600' : 'bg-blue-200'
                ]"
              >
                <span
                  :class="[
                    'inline-block h-4 w-4 transform rounded-full bg-white transition-transform',
                    autoRefresh ? 'translate-x-6' : 'translate-x-1'
                  ]"
                />
              </button>
              <span class="text-sm font-medium text-blue-700">Auto Refresh</span>
              <span class="text-xs text-blue-500">(30s)</span>
            </div>

            <!-- Enhanced Manual Refresh Button -->
            <button
              @click="manualRefresh"
              :disabled="loading"
              class="flex items-center space-x-2 bg-white/80 backdrop-blur-sm rounded-xl px-4 py-2 border border-blue-200/50 hover:bg-white hover:border-blue-300/50 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed shadow-lg shadow-blue-500/5 hover:shadow-blue-500/10"
            >
              <svg 
                :class="[
                  'w-4 h-4 transition-transform duration-200',
                  loading ? 'animate-spin text-blue-500' : 'text-blue-600'
                ]" 
                fill="none" 
                stroke="currentColor" 
                viewBox="0 0 24 24"
              >
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
              </svg>
              <span class="text-sm font-medium text-blue-700">Refresh</span>
            </button>

            <!-- Enhanced Filter Status -->
            <div class="relative">
              <select
                v-model="statusFilter"
                class="appearance-none bg-white/80 backdrop-blur-sm rounded-xl border border-blue-200/50 pl-4 pr-10 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 w-48 shadow-lg shadow-blue-500/5"
              >
                <option value="all">Semua Status</option>
                <option value="pending">Menunggu Persetujuan</option>
                <option value="approved">Disetujui</option>
                <option value="active">Aktif</option>
                <option value="locked">Terkunci</option>
              </select>
              <svg class="w-5 h-5 text-blue-400 absolute right-3 top-2.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
              </svg>
            </div>
            

            <!-- Enhanced Add Cashier Button -->
            <button 
              @click="openAddModal"
              class="group relative bg-gradient-to-r from-blue-600 to-blue-700 text-white px-6 py-3 rounded-xl hover:from-blue-700 hover:to-blue-800 transition-all duration-300 shadow-xl shadow-blue-500/25 hover:shadow-blue-500/40 transform hover:scale-105 flex items-center space-x-3 border border-blue-500/30"
            >
              <div class="w-6 h-6 bg-white/20 rounded-full flex items-center justify-center group-hover:rotate-90 transition-transform">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
              </div>
              <span class="font-semibold">Tambah Kasir</span>
            </button>
          </div>
        </div>

        <!-- Enhanced Last Updated Info -->
        <div class="mt-4 flex items-center space-x-4 text-sm text-blue-500">
          <div class="flex items-center space-x-2 bg-blue-50/80 px-3 py-1.5 rounded-xl backdrop-blur-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <span>Terakhir update: {{ new Date().toLocaleTimeString('id-ID') }}</span>
          </div>
          <div class="flex items-center space-x-2 bg-green-50/80 px-3 py-1.5 rounded-xl backdrop-blur-sm" v-if="autoRefresh">
            <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
            <span>Auto refresh aktif</span>
          </div>
          <div class="flex items-center space-x-2 bg-blue-50/80 px-3 py-1.5 rounded-xl backdrop-blur-sm" v-if="statusFilter !== 'all'">
            <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
            <span>Filter: {{ getStatusFilterText(statusFilter) }}</span>
          </div>
        </div>
      </div>

      <!-- Enhanced Stats Cards -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="group bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl shadow-blue-500/5 border border-blue-100/50 p-6 hover:shadow-2xl hover:shadow-blue-500/10 transition-all duration-500 hover:scale-105 hover:border-blue-200/50">
          <div class="flex items-center">
            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg shadow-blue-500/25 group-hover:shadow-blue-500/40 transition-all duration-300">
              <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
              </svg>
            </div>
            <div class="ml-4">
              <p class="text-sm font-medium text-blue-600">Total Kasir</p>
              <p class="text-2xl font-bold text-blue-900">{{ stats.totalCashiers }}</p>
            </div>
          </div>
        </div>

        <div class="group bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl shadow-blue-500/5 border border-blue-100/50 p-6 hover:shadow-2xl hover:shadow-blue-500/10 transition-all duration-500 hover:scale-105 hover:border-blue-200/50">
          <div class="flex items-center">
            <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center shadow-lg shadow-green-500/25 group-hover:shadow-green-500/40 transition-all duration-300">
              <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </div>
            <div class="ml-4">
              <p class="text-sm font-medium text-green-600">Kasir Aktif</p>
              <p class="text-2xl font-bold text-blue-900">{{ stats.activeCashiers }}</p>
            </div>
          </div>
        </div>

        <div class="group bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl shadow-blue-500/5 border border-blue-100/50 p-6 hover:shadow-2xl hover:shadow-blue-500/10 transition-all duration-500 hover:scale-105 hover:border-blue-200/50">
          <div class="flex items-center">
            <div class="w-12 h-12 bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-2xl flex items-center justify-center shadow-lg shadow-yellow-500/25 group-hover:shadow-yellow-500/40 transition-all duration-300">
              <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </div>
            <div class="ml-4">
              <p class="text-sm font-medium text-yellow-600">Menunggu Persetujuan</p>
              <p class="text-2xl font-bold text-blue-900">{{ stats.pendingCount }}</p>
            </div>
          </div>
        </div>

        <div class="group bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl shadow-blue-500/5 border border-blue-100/50 p-6 hover:shadow-2xl hover:shadow-blue-500/10 transition-all duration-500 hover:scale-105 hover:border-blue-200/50">
          <div class="flex items-center">
            <div class="w-12 h-12 bg-gradient-to-br from-red-500 to-red-600 rounded-2xl flex items-center justify-center shadow-lg shadow-red-500/25 group-hover:shadow-red-500/40 transition-all duration-300">
              <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
              </svg>
            </div>
            <div class="ml-4">
              <p class="text-sm font-medium text-red-600">Terkunci</p>
              <p class="text-2xl font-bold text-blue-900">{{ stats.lockedCount }}</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Enhanced Cashier Table -->
      <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl shadow-blue-500/5 border border-blue-100/50 overflow-hidden">
        <!-- Enhanced Table Header -->
        <div class="px-6 py-4 border-b border-blue-100/50 bg-gradient-to-r from-blue-50/30 to-blue-100/20">
          <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div>
              <h3 class="text-xl font-semibold text-blue-900">Daftar Kasir</h3>
              <p class="text-blue-600 mt-1">Total {{ filteredCashiers.length }} kasir terdaftar</p>
            </div>
            <div class="mt-3 sm:mt-0 flex flex-col sm:flex-row gap-3">
              <div class="relative">
                <input
                  v-model="searchQuery"
                  type="text"
                  placeholder="Cari kasir..."
                  class="pl-10 pr-4 py-2.5 border border-blue-200/50 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent w-full sm:w-64 bg-white/80 backdrop-blur-sm transition-all duration-200 shadow-lg shadow-blue-500/5"
                >
                <svg class="w-5 h-5 text-blue-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Enhanced Table Content -->
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-blue-200/30">
            <thead class="bg-blue-50/30">
              <tr>
                <th class="px-6 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">Kasir</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">Status</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">Login Attempts</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">Terakhir Login</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">Aksi</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-blue-200/20">
              <tr 
                v-for="cashier in paginatedCashiers" 
                :key="cashier.id"
                class="hover:bg-blue-50/20 transition-all duration-200 group"
              >
                <td class="px-6 py-4">
                  <div class="flex items-center space-x-4">
                    <div class="relative">
                      <!-- Enhanced FOTO PROFIL KASIR -->
                      <img 
                        v-if="cashier.photo_url"
                        :src="cashier.photo_url" 
                        :alt="cashier.username"
                        class="w-12 h-12 rounded-2xl object-cover shadow-sm group-hover:shadow-md transition-shadow border border-blue-200/50"
                        @error="handleCashierImageError(cashier.id)"
                      />
                      <div 
                        v-else
                        class="w-12 h-12 rounded-2xl flex items-center justify-center shadow-sm group-hover:shadow-md transition-shadow border border-blue-200/50"
                        :class="getUserAvatarColor(cashier.username)"
                      >
                        <span class="text-white font-bold text-sm">
                          {{ getUserInitial(cashier.username) }}
                        </span>
                      </div>
                      
                      <!-- Enhanced Status Indicator -->
                      <div 
                        class="absolute -bottom-1 -right-1 w-3 h-3 rounded-full border-2 border-white shadow-sm"
                        :class="getStatusColor(cashier)"
                      ></div>
                    </div>
                    <div class="flex-1 min-w-0">
                      <div class="flex items-center space-x-2">
                        <p class="text-sm font-semibold text-blue-900 truncate">{{ cashier.username || 'No Name' }}</p>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                          #{{ cashier.id }}
                        </span>
                      </div>
                      <p class="text-sm text-blue-600 truncate">{{ cashier.email }}</p>
                      <!-- Enhanced info foto -->
                      <div class="flex items-center space-x-1 mt-1">
                        <svg v-if="cashier.photo_url" class="w-3 h-3 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                          <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <svg v-else class="w-3 h-3 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <span class="text-xs" :class="cashier.photo_url ? 'text-green-600' : 'text-blue-500'">
                          {{ cashier.photo_url ? 'Foto tersedia' : 'Tidak ada foto' }}
                        </span>
                      </div>
                    </div>
                  </div>
                </td>
                
                <td class="px-6 py-4">
                  <div class="flex flex-col space-y-2">
                    <!-- Enhanced Status Approval -->
                    <span 
                      v-if="cashier.status && cashier.status !== 'approved'"
                      :class="[
                        'inline-flex items-center px-3 py-1.5 rounded-full text-xs font-semibold border transition-all duration-300 shadow-sm w-fit',
                        cashier.status === 'pending' 
                          ? 'bg-yellow-50 text-yellow-700 border-yellow-200' 
                          : 'bg-green-50 text-green-700 border-green-200'
                      ]"
                    >
                      <svg class="w-3 h-3 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path v-if="cashier.status === 'pending'" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                      </svg>
                      {{ getStatusText(cashier.status) }}
                    </span>

                    <!-- Enhanced Status Lock -->
                    <span 
                      v-if="cashier.is_locked"
                      class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-semibold bg-red-50 text-red-700 border border-red-200 transition-all duration-300 shadow-sm w-fit"
                    >
                      <svg class="w-3 h-3 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                      </svg>
                      Terkunci
                    </span>

                    <!-- Enhanced Status Aktif -->
                    <span 
                      v-if="cashier.status === 'approved' && !cashier.is_locked"
                      class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-semibold bg-green-50 text-green-700 border border-green-200 transition-all duration-300 shadow-sm w-fit"
                    >
                      <svg class="w-3 h-3 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                      </svg>
                      Aktif
                    </span>

                    <!-- Enhanced Action Buttons untuk Status Pending -->
                    <div v-if="cashier.status === 'pending'" class="flex space-x-2">
                      <button 
                        @click="approveUser(cashier)"
                        class="text-xs bg-green-500 text-white px-3 py-1.5 rounded-lg hover:bg-green-600 transition-all duration-200 flex items-center space-x-1 shadow-sm hover:shadow-md"
                      >
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span>Setujui</span>
                      </button>
                      <button 
                        @click="rejectUser(cashier)"
                        class="text-xs bg-red-500 text-white px-3 py-1.5 rounded-lg hover:bg-red-600 transition-all duration-200 flex items-center space-x-1 shadow-sm hover:shadow-md"
                      >
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        <span>Tolak</span>
                      </button>
                    </div>
                  </div>
                </td>
                
                <td class="px-6 py-4">
                  <span 
                    :class="[
                      'inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium transition-all duration-300 shadow-sm',
                      cashier.login_attempts > 2 
                        ? 'bg-red-100 text-red-800 border border-red-200' 
                        : cashier.login_attempts > 0
                        ? 'bg-yellow-100 text-yellow-800 border border-yellow-200'
                        : 'bg-blue-100 text-blue-800 border border-blue-200'
                    ]"
                  >
                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    {{ cashier.login_attempts || 0 }}
                  </span>
                </td>
                <td class="px-6 py-4">
                  <div class="text-sm text-blue-600">
                    {{ formatDate(cashier.last_login) }}
                  </div>
                </td>
                <td class="px-6 py-4">
                  <div class="flex items-center space-x-2">
                    <!-- Enhanced Edit Button -->
                    <button
                      @click="editCashier(cashier)"
                      class="group relative p-2 text-blue-600 hover:text-blue-800 transition-all duration-200"
                      title="Edit Kasir"
                    >
                      <div class="w-8 h-8 bg-blue-50 rounded-lg flex items-center justify-center group-hover:bg-blue-100 border border-blue-200 transition-all group-hover:scale-110">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                      </div>
                    </button>

                    <!-- Enhanced Block/Unblock Button -->
                    <button
                      v-if="cashier.status === 'approved'"
                      @click="toggleBlockUser(cashier)"
                      :class="[
                        'group relative p-2 transition-all duration-200',
                        cashier.is_locked ? 'text-green-600 hover:text-green-800' : 'text-orange-600 hover:text-orange-800'
                      ]"
                      :title="cashier.is_locked ? 'Buka Blokir Kasir' : 'Blokir Kasir'"
                    >
                      <div
                        :class="[
                          'w-8 h-8 rounded-lg flex items-center justify-center border transition-all group-hover:scale-110',
                          cashier.is_locked
                            ? 'bg-green-50 group-hover:bg-green-100 border-green-200'
                            : 'bg-orange-50 group-hover:bg-orange-100 border-orange-200'
                        ]"
                      >
                        <svg v-if="cashier.is_locked" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"></path>
                        </svg>
                        <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                      </div>
                    </button>


                    <!-- Enhanced Delete Button -->
                    <button
                      @click="deleteCashier(cashier)"
                      class="group relative p-2 text-red-600 hover:text-red-800 transition-all duration-200"
                      title="Hapus Kasir"
                    >
                      <div class="w-8 h-8 bg-red-50 rounded-lg flex items-center justify-center group-hover:bg-red-100 border border-red-200 transition-all group-hover:scale-110">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                      </div>
                    </button>
                  </div>
                </td>
              </tr>
              
              <tr v-if="filteredCashiers.length === 0">
                <td colspan="5" class="px-6 py-12 text-center">
                  <div class="text-center">
                    <div class="w-20 h-20 mx-auto bg-blue-100 rounded-2xl flex items-center justify-center mb-4">
                      <svg class="w-10 h-10 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                      </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-blue-900 mb-2">Belum ada kasir</h3>
                    <p class="text-blue-500 mb-4">Mulai dengan menambahkan kasir baru ke sistem</p>
                    <button 
                      @click="openAddModal"
                      class="bg-gradient-to-r from-blue-600 to-blue-700 text-white px-6 py-2.5 rounded-xl hover:from-blue-700 hover:to-blue-800 transition-all duration-300 shadow-lg shadow-blue-500/25 hover:shadow-blue-500/40 transform hover:scale-105 font-semibold"
                    >
                      Tambah Kasir Pertama
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Enhanced Pagination -->
        <div v-if="filteredCashiers.length > 0" class="px-6 py-4 border-t border-blue-100/50 bg-blue-50/30">
          <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="text-sm text-blue-700">
              Menampilkan <span class="font-semibold">{{ startIndex + 1 }}</span> - 
              <span class="font-semibold">{{ endIndex }}</span> dari 
              <span class="font-semibold">{{ filteredCashiers.length }}</span> kasir
            </div>
            <div class="flex items-center space-x-2">
              <button
                @click="prevPage"
                :disabled="currentPage === 1"
                :class="[
                  'px-4 py-2.5 rounded-xl border text-sm font-medium transition-all duration-200 flex items-center space-x-2',
                  currentPage === 1
                    ? 'bg-blue-100 text-blue-400 border-blue-200 cursor-not-allowed'
                    : 'bg-white text-blue-700 border-blue-300 hover:bg-blue-50 hover:border-blue-400 shadow-sm hover:shadow-md'
                ]"
              >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                <span>Sebelumnya</span>
              </button>
              
              <div class="flex items-center space-x-1">
                <button
                  v-for="page in visiblePages"
                  :key="page"
                  @click="goToPage(page)"
                  :class="[
                    'w-10 h-10 rounded-xl text-sm font-medium transition-all duration-200 border',
                    page === currentPage
                      ? 'bg-blue-500 text-white border-blue-500 shadow-lg transform scale-105'
                      : 'bg-white text-blue-700 border-blue-300 hover:bg-blue-50 hover:border-blue-400 shadow-sm'
                  ]"
                >
                  {{ page }}
                </button>
                <span v-if="hasMorePages" class="px-2 text-blue-500">...</span>
              </div>
              
              <button
                @click="nextPage"
                :disabled="currentPage === totalPages"
                :class="[
                  'px-4 py-2.5 rounded-xl border text-sm font-medium transition-all duration-200 flex items-center space-x-2',
                  currentPage === totalPages
                    ? 'bg-blue-100 text-blue-400 border-blue-200 cursor-not-allowed'
                    : 'bg-white text-blue-700 border-blue-300 hover:bg-blue-50 hover:border-blue-400 shadow-sm hover:shadow-md'
                ]"
              >
                <span>Selanjutnya</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
              </button>
            </div>
          </div>
        </div>
      </div>
    </main>

    <!-- Enhanced Add/Edit Cashier Modal -->
    <div v-if="showAddModal || showEditModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm overflow-y-auto h-full w-full z-50 transition-opacity duration-300">
      <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-2xl rounded-3xl bg-white/95 backdrop-blur-xl transform transition-transform duration-300 border-blue-100/50">
        <div class="flex justify-between items-center mb-6">
          <h3 class="text-xl font-bold text-blue-900">
            {{ editingCashier ? 'Edit Kasir' : 'Tambah Kasir Baru' }}
          </h3>
          <button @click="closeModal" class="text-blue-400 hover:text-blue-600 transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
          </button>
        </div>

        <form @submit.prevent="saveCashier" class="space-y-4">
          <!-- Enhanced Foto Profil Section -->
          <div v-if="editingCashier" class="flex flex-col items-center space-y-4">
            <div class="relative">
              <!-- Enhanced Foto Profil Preview -->
              <img 
                v-if="form.photo_preview || editingCashier.photo_url"
                :src="form.photo_preview || editingCashier.photo_url" 
                :alt="form.username"
                class="w-24 h-24 rounded-3xl object-cover shadow-lg border-2 border-blue-200/50"
              />
              <div 
                v-else
                class="w-24 h-24 rounded-3xl flex items-center justify-center shadow-lg border-2 border-blue-200/50"
                :class="getUserAvatarColor(form.username)"
              >
                <span class="text-white font-bold text-xl">
                  {{ getUserInitial(form.username) }}
                </span>
              </div>
              
              <!-- Enhanced Edit Photo Button -->
              <button
                type="button"
                @click="triggerPhotoUpload"
                class="absolute -bottom-2 -right-2 w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center text-white shadow-lg hover:bg-blue-600 transition-all duration-200 border-2 border-white hover:scale-110"
              >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
              </button>
              
              <!-- Enhanced Remove Photo Button -->
              <button
                v-if="form.photo_preview || editingCashier.photo_url"
                type="button"
                @click="removePhoto"
                class="absolute -bottom-2 -left-2 w-10 h-10 bg-red-500 rounded-full flex items-center justify-center text-white shadow-lg hover:bg-red-600 transition-all duration-200 border-2 border-white hover:scale-110"
              >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
              </button>
            </div>
            
            <p class="text-sm text-blue-600 text-center">
              Klik ikon kamera untuk mengubah foto profil
            </p>
            
            <!-- Hidden File Input -->
            <input
              ref="photoInput"
              type="file"
              accept="image/*"
              class="hidden"
              @change="handlePhotoChange"
            />
            
            <!-- Enhanced Upload Progress -->
            <div v-if="uploadProgress > 0" class="w-full bg-blue-200 rounded-full h-2">
              <div 
                class="bg-blue-500 h-2 rounded-full transition-all duration-300"
                :style="{ width: uploadProgress + '%' }"
              ></div>
            </div>
          </div>

          <div class="group">
            <label class="block text-sm font-medium text-blue-700 mb-2">Username</label>
            <input
              v-model="form.username"
              type="text"
              required
              class="w-full px-4 py-3 border border-blue-200/50 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 bg-white/50 backdrop-blur-sm group-hover:border-blue-300/50"
              placeholder="Masukkan username"
            >
          </div>

          <div class="group">
            <label class="block text-sm font-medium text-blue-700 mb-2">Email</label>
            <input
              v-model="form.email"
              type="email"
              required
              class="w-full px-4 py-3 border border-blue-200/50 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 bg-white/50 backdrop-blur-sm group-hover:border-blue-300/50"
              placeholder="Masukkan email"
            >
          </div>

          <!-- Enhanced Additional Fields for Edit -->
          <div v-if="editingCashier" class="grid grid-cols-2 gap-4">
            <div class="group">
              <label class="block text-sm font-medium text-blue-700 mb-2">Phone</label>
              <input
                v-model="form.phone"
                type="text"
                class="w-full px-4 py-3 border border-blue-200/50 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 bg-white/50 backdrop-blur-sm group-hover:border-blue-300/50"
                placeholder="Nomor telepon"
              >
            </div>
            
            <div class="group">
              <label class="block text-sm font-medium text-blue-700 mb-2">Status</label>
              <select
                v-model="form.status"
                class="w-full px-4 py-3 border border-blue-200/50 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 bg-white/50 backdrop-blur-sm group-hover:border-blue-300/50"
              >
                <option value="pending">Menunggu Persetujuan</option>
                <option value="approved">Disetujui</option>
              </select>
            </div>
          </div>

          <div v-if="editingCashier" class="group">
            <label class="block text-sm font-medium text-blue-700 mb-2">Bio</label>
            <textarea
              v-model="form.bio"
              rows="3"
              class="w-full px-4 py-3 border border-blue-200/50 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 bg-white/50 backdrop-blur-sm group-hover:border-blue-300/50"
              placeholder="Deskripsi singkat..."
            ></textarea>
          </div>

          <div v-if="!editingCashier" class="group">
            <label class="block text-sm font-medium text-blue-700 mb-2">Password</label>
            <input
              v-model="form.password"
              type="password"
              required
              class="w-full px-4 py-3 border border-blue-200/50 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 bg-white/50 backdrop-blur-sm group-hover:border-blue-300/50"
              placeholder="Masukkan password"
            >
          </div>

          <div v-if="editingCashier" class="group">
            <label class="block text-sm font-medium text-blue-700 mb-2">Password Baru (Opsional)</label>
            <input
              v-model="form.new_password"
              type="password"
              class="w-full px-4 py-3 border border-blue-200/50 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 bg-white/50 backdrop-blur-sm group-hover:border-blue-300/50"
              placeholder="Kosongkan jika tidak ingin mengubah"
            >
          </div>

          <div class="flex space-x-3 pt-4">
            <button
              type="button"
              @click="closeModal"
              class="flex-1 px-4 py-3 border border-blue-300 text-blue-700 rounded-xl hover:bg-blue-50 transition-all duration-200 font-medium hover:scale-105"
            >
              Batal
            </button>
            <button
              type="submit"
              :disabled="loading || uploading"
              :class="[
                'flex-1 px-4 py-3 bg-blue-500 text-white rounded-xl font-medium transition-all duration-200 hover:scale-105',
                (loading || uploading) ? 'opacity-50 cursor-not-allowed' : 'hover:bg-blue-600'
              ]"
            >
              <span v-if="uploading">Uploading... {{ uploadProgress }}%</span>
              <span v-else-if="loading">Menyimpan...</span>
              <span v-else>{{ editingCashier ? 'Update' : 'Simpan' }}</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
// Components
import LoadingScreen from '~/components/LoadingScreen.vue'

const { user: currentUser, resetLoginAttempts } = useAuth()

const cashiers = ref([])
const stats = ref({
  totalCashiers: 0,
  activeCashiers: 0,
  pendingCount: 0,
  lockedCount: 0
})
const showAddModal = ref(false)
const showEditModal = ref(false)
const showUserMenu = ref(false)
const editingCashier = ref(null)
const loading = ref(false)
const uploading = ref(false)
const uploadProgress = ref(0)

// Refs untuk file input
const photoInput = ref(null)

// Auto refresh configuration
const autoRefresh = ref(true)
const refreshInterval = ref(30000) // 30 seconds
let refreshTimer = null

// Tambahkan lastUpdatedTime
const lastUpdatedTime = ref(new Date().toLocaleTimeString('id-ID'))

// Pagination & Search & Filter
const currentPage = ref(1)
const itemsPerPage = 5
const searchQuery = ref('')
const statusFilter = ref('all')

const form = ref({
  username: '',
  email: '',
  password: '',
  new_password: '',
  level: 'kasir',
  status: 'pending',
  phone: '',
  bio: '',
  photo_file: null,
  photo_preview: null
})

// Computed properties untuk pagination dan search
const filteredCashiers = computed(() => {
  // Filter hanya kasir dengan status approved, pending, atau active (tidak termasuk rejected)
  let kasirList = cashiers.value.filter(cashier => 
    cashier.level === 'kasir' && cashier.status !== 'rejected'
  )
  
  // Apply status filter
  if (statusFilter.value !== 'all') {
    kasirList = kasirList.filter(cashier => {
      if (statusFilter.value === 'locked') return cashier.is_locked
      if (statusFilter.value === 'active') return cashier.status === 'approved' && !cashier.is_locked
      if (statusFilter.value === 'pending') return cashier.status === 'pending'
      if (statusFilter.value === 'approved') return cashier.status === 'approved'
      return true
    })
  }
  
  if (!searchQuery.value) return kasirList
  
  const query = searchQuery.value.toLowerCase()
  return kasirList.filter(c => 
    c.username?.toLowerCase().includes(query) ||
    c.email?.toLowerCase().includes(query) ||
    c.status?.toLowerCase().includes(query)
  )
})

const totalPages = computed(() => Math.ceil(filteredCashiers.value.length / itemsPerPage))
const paginatedCashiers = computed(() => {
  const start = (currentPage.value - 1) * itemsPerPage
  const end = start + itemsPerPage
  return filteredCashiers.value.slice(start, end)
})

const startIndex = computed(() => (currentPage.value - 1) * itemsPerPage)
const endIndex = computed(() => Math.min(currentPage.value * itemsPerPage, filteredCashiers.value.length))

const visiblePages = computed(() => {
  const pages = []
  const maxVisible = 5
  let start = Math.max(1, currentPage.value - Math.floor(maxVisible / 2))
  let end = Math.min(totalPages.value, start + maxVisible - 1)
  
  if (end - start + 1 < maxVisible) {
    start = Math.max(1, end - maxVisible + 1)
  }
  
  for (let i = start; i <= end; i++) {
    pages.push(i)
  }
  return pages
})

const hasMorePages = computed(() => visiblePages.value[visiblePages.value.length - 1] < totalPages.value)

// Get user initial for avatar
const getUserInitial = (name) => {
  if (!name) return 'U'
  return name.charAt(0).toUpperCase()
}

// Get avatar color based on username
const getUserAvatarColor = (username) => {
  if (!username) return 'bg-gradient-to-br from-blue-500 to-blue-600'
  
  const colors = [
    'bg-gradient-to-br from-blue-500 to-blue-600',
    'bg-gradient-to-br from-cyan-500 to-cyan-600',
    'bg-gradient-to-br from-indigo-500 to-indigo-600',
    'bg-gradient-to-br from-violet-500 to-violet-600',
    'bg-gradient-to-br from-purple-500 to-purple-600',
    'bg-gradient-to-br from-fuchsia-500 to-fuchsia-600',
    'bg-gradient-to-br from-pink-500 to-pink-600',
    'bg-gradient-to-br from-rose-500 to-rose-600'
  ]
  
  const index = username.charCodeAt(0) % colors.length
  return colors[index]
}

// Get status color for indicator
const getStatusColor = (cashier) => {
  if (cashier.is_locked) return 'bg-red-500'
  if (cashier.status === 'pending') return 'bg-yellow-500'
  if (cashier.status === 'approved') return 'bg-green-500'
  return 'bg-blue-400'
}

// Get status text
const getStatusText = (status) => {
  const statusMap = {
    'pending': 'Menunggu Persetujuan',
    'approved': 'Disetujui',
    'active': 'Aktif',
    'inactive': 'Nonaktif'
  }
  return statusMap[status] || status
}

// Get status filter text
const getStatusFilterText = (filter) => {
  const filterMap = {
    'all': 'Semua Status',
    'pending': 'Menunggu Persetujuan',
    'approved': 'Disetujui',
    'active': 'Aktif',
    'locked': 'Terkunci'
  }
  return filterMap[filter] || filter
}

// Handle image error
const handleImageError = (event) => {
  console.log('🖼️ Image failed to load, using fallback')
  event.target.style.display = 'none'
}

// Handle cashier image error
const handleCashierImageError = (cashierId) => {
  console.log(`🖼️ Image failed to load for cashier ${cashierId}`)
  const cashier = cashiers.value.find(c => c.id === cashierId)
  if (cashier) {
    cashier.photo_url = null
  }
}

// Photo Upload Functions
const triggerPhotoUpload = () => {
  photoInput.value?.click()
}

const handlePhotoChange = (event) => {
  const file = event.target.files[0]
  if (file) {
    // Validasi file
    if (!file.type.startsWith('image/')) {
      alert('Silakan pilih file gambar yang valid')
      return
    }
    
    if (file.size > 2 * 1024 * 1024) { // 2MB
      alert('Ukuran file maksimal 2MB')
      return
    }
    
    form.value.photo_file = file
    
    // Create preview
    const reader = new FileReader()
    reader.onload = (e) => {
      form.value.photo_preview = e.target.result
    }
    reader.readAsDataURL(file)
  }
}

const removePhoto = () => {
  form.value.photo_file = null
  form.value.photo_preview = null
  
  // Reset file input
  if (photoInput.value) {
    photoInput.value.value = ''
  }
}

const uploadPhoto = async (email) => {
  if (!form.value.photo_file) return null
  
  uploading.value = true
  uploadProgress.value = 0
  
  try {
    const formData = new FormData()
    formData.append('photo', form.value.photo_file)
    formData.append('email', email)
    
    const response = await $fetch('http://127.0.0.1:8000/api/profile/photo', {
      method: 'POST',
      body: formData,
      onUploadProgress: (progressEvent) => {
        if (progressEvent.total) {
          uploadProgress.value = Math.round((progressEvent.loaded * 100) / progressEvent.total)
        }
      }
    })
    
    if (response.success) {
      return response.data.photo_url
    } else {
      throw new Error(response.message || 'Upload foto gagal')
    }
  } catch (error) {
    console.error('🚨 Error uploading photo:', error)
    throw error
  } finally {
    uploading.value = false
    uploadProgress.value = 0
  }
}

const deletePhoto = async (email) => {
  try {
    const response = await $fetch(`http://127.0.0.1:8000/api/profile/photo?email=${email}`, {
      method: 'DELETE'
    })
    
    return response.success
  } catch (error) {
    console.error('🚨 Error deleting photo:', error)
    throw error
  }
}

// Pagination methods
const nextPage = () => {
  if (currentPage.value < totalPages.value) {
    currentPage.value++
  }
}

const prevPage = () => {
  if (currentPage.value > 1) {
    currentPage.value--
  }
}

const goToPage = (page) => {
  currentPage.value = page
}

// Reset to page 1 when search or filter changes
watch([searchQuery, statusFilter], () => {
  currentPage.value = 1
})

// Format date
const formatDate = (dateString) => {
  if (!dateString) return '-'
  const date = new Date(dateString)
  return date.toLocaleDateString('id-ID', {
    day: '2-digit',
    month: '2-digit',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}

// Load cashiers from API
const loadCashiers = async () => {
  if (loading.value) {
    console.log('⏳ Skip loadCashiers: already loading')
    return
  }
  
  try {
    loading.value = true
    console.log('🔄 Loading cashiers data...')
    
    const response = await $fetch('http://127.0.0.1:8000/api/admin', {
      method: 'GET',
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json'
      }
    })

    console.log('📦 API Response:', response)
    
    if (response?.success) {
      cashiers.value = response.data || []
      console.log('✅ Cashiers loaded:', cashiers.value.length, 'items')
      
      calculateStats()
      lastUpdatedTime.value = new Date().toLocaleTimeString('id-ID')
    } else {
      console.warn('❌ API returned unsuccessful:', response)
      cashiers.value = []
    }
  } catch (error) {
    console.error('🚨 Error loading cashiers:', error)
  } finally {
    loading.value = false
    console.log('🏁 loadCashiers completed')
  }
}

// Calculate statistics khusus kasir
const calculateStats = () => {
  const kasirList = cashiers.value.filter(c => c.level === 'kasir' && c.status !== 'rejected')
  
  stats.value.totalCashiers = kasirList.length
  stats.value.activeCashiers = kasirList.filter(c => 
    c.status === 'approved' && !c.is_locked
  ).length
  stats.value.pendingCount = kasirList.filter(c => c.status === 'pending').length
  stats.value.lockedCount = kasirList.filter(c => c.is_locked).length
  
  console.log('📊 Cashier Stats calculated:', stats.value)
}

// Setup auto refresh
const setupAutoRefresh = () => {
  if (autoRefresh.value && process.client) {
    stopAutoRefresh()
    
    console.log('🔄 Setting up auto-refresh...')
    refreshTimer = setInterval(() => {
      if (!loading.value) {
        console.log('🔄 Auto-refreshing cashier data...')
        loadCashiers()
      } else {
        console.log('⏳ Auto-refresh skipped: still loading')
      }
    }, refreshInterval.value)
  }
}

// Stop auto refresh
const stopAutoRefresh = () => {
  if (refreshTimer) {
    clearInterval(refreshTimer)
    refreshTimer = null
    console.log('⏹️ Auto-refresh stopped')
  }
}

// Toggle auto refresh
const toggleAutoRefresh = () => {
  autoRefresh.value = !autoRefresh.value
  if (autoRefresh.value) {
    setupAutoRefresh()
    console.log('🔄 Auto-refresh enabled')
  } else {
    stopAutoRefresh()
    console.log('⏹️ Auto-refresh disabled')
  }
}

// Manual refresh
const manualRefresh = async () => {
  loading.value = true
  try {
    await loadCashiers()
    console.log('✅ Manual refresh completed')
  } catch (error) {
    console.error('❌ Manual refresh failed:', error)
  } finally {
    loading.value = false
  }
}

// Open add modal
const openAddModal = () => {
  editingCashier.value = null
  form.value = {
    username: '',
    email: '',
    password: '',
    new_password: '',
    level: 'kasir',
    status: 'pending',
    phone: '',
    bio: '',
    photo_file: null,
    photo_preview: null
  }
  showAddModal.value = true
}

// Edit cashier
const editCashier = (cashier) => {
  editingCashier.value = { ...cashier }
  form.value = { 
    username: cashier.username,
    email: cashier.email,
    password: '',
    new_password: '',
    level: cashier.level,
    status: cashier.status,
    phone: cashier.phone || '',
    bio: cashier.bio || '',
    photo_file: null,
    photo_preview: null
  }
  showEditModal.value = true
  console.log('📝 Editing cashier:', cashier)
}

// Delete cashier
const deleteCashier = async (cashier) => {
  if (confirm(`Apakah Anda yakin ingin menghapus kasir ${cashier.username}?`)) {
    try {
      const { data: response } = await useFetch(`http://127.0.0.1:8000/api/admin/${cashier.id}`, {
        method: 'DELETE'
      })

      if (response.value?.success) {
        await loadCashiers()
        alert('Kasir berhasil dihapus')
      } else {
        alert(response.value?.message || 'Gagal menghapus')
      }
    } catch (error) {
      console.error('Error deleting cashier:', error)
      alert('Gagal menghapus')
    }
  }
}

// Toggle block user
const toggleBlockUser = async (cashier) => {
  const willUnblock = cashier.is_locked
  const action = willUnblock ? 'membuka blokir' : 'memblokir'

  if (!confirm(`Apakah Anda yakin ingin ${action} kasir ${cashier.username}?`)) return

  try {
    const url = willUnblock
      ? `http://127.0.0.1:8000/api/admin/${cashier.id}/activate`
      : `http://127.0.0.1:8000/api/admin/${cashier.id}/deactivate`

    const { data: response } = await useFetch(url, { method: 'PUT' })

    if (response.value?.success) {
      await loadCashiers()
      alert(`Kasir berhasil ${action}`)
    } else {
      alert(response.value?.message || `Gagal ${action} kasir`)
    }
  } catch (error) {
    console.error(`Error ${action} cashier:`, error)
    alert(`Gagal ${action} kasir`)
  }
}


// Approve user
const approveUser = async (cashier) => {
  if (confirm(`Setujui akun kasir ${cashier.username}?`)) {
    try {
      const { data: response } = await useFetch(`http://127.0.0.1:8000/api/admin/${cashier.id}/approve`, {
        method: 'PUT'
      })

      if (response.value?.success) {
        await loadCashiers()
        alert('Akun kasir berhasil disetujui')
      } else {
        alert(response.value?.message || 'Gagal menyetujui akun kasir')
      }
    } catch (error) {
      console.error('Error approving cashier:', error)
      alert('Gagal menyetujui akun kasir')
    }
  }
}

// Reject user - blokir akun, tidak dihapus
const rejectUser = async (cashier) => {
  const reason = prompt(`Alasan penolakan untuk kasir ${cashier.username}:`, 'Tidak memenuhi kriteria')
  if (reason !== null && reason.trim() !== '') {
    try {
      const { data: response } = await useFetch(`http://127.0.0.1:8000/api/admin/${cashier.id}/reject`, {
        method: 'PUT',
        body: { reason }
      })

      if (response.value?.success) {
        // Reload data untuk update status
        await loadCashiers()

        alert('Akun kasir berhasil ditolak dan diblokir')
      } else {
        alert(response.value?.message || 'Gagal menolak akun kasir')
      }
    } catch (error) {
      console.error('Error rejecting cashier:', error)
      alert('Gagal menolak akun kasir')
    }
  }
}

// Save cashier
const saveCashier = async () => {
  loading.value = true
  
  try {
    const url = editingCashier.value 
      ? `http://127.0.0.1:8000/api/admin/${editingCashier.value.id}`
      : 'http://127.0.0.1:8000/api/admin'
    
    const method = editingCashier.value ? 'PUT' : 'POST'
    
    // Prepare data for API
    const requestData = {
      username: form.value.username,
      email: form.value.email,
      level: form.value.level,
      status: form.value.status,
      phone: form.value.phone,
      bio: form.value.bio
    }

    // Add password only if provided
    if (form.value.password) {
      requestData.password = form.value.password
    }

    // For edit, use new_password if provided
    if (editingCashier.value && form.value.new_password) {
      requestData.password = form.value.new_password
    }

    // First, update cashier data
    const { data: response } = await useFetch(url, {
      method,
      body: requestData
    })

    if (response.value?.success) {
      // If there's a new photo to upload, do it now
      if (editingCashier.value && form.value.photo_file) {
        try {
          await uploadPhoto(form.value.email)
        } catch (uploadError) {
          console.warn('⚠️ Photo upload failed, but cashier data saved:', uploadError)
          // Continue even if photo upload fails
        }
      }
      
      // If photo was removed (preview null and no file)
      if (editingCashier.value && !form.value.photo_preview && !form.value.photo_file && editingCashier.value.photo_url) {
        try {
          await deletePhoto(form.value.email)
        } catch (deleteError) {
          console.warn('⚠️ Photo delete failed, but cashier data saved:', deleteError)
          // Continue even if photo delete fails
        }
      }
      
      await loadCashiers()
      closeModal()
      alert(editingCashier.value ? 'Kasir berhasil diupdate' : 'Kasir berhasil dibuat')
    } else {
      alert(response.value?.message || 'Gagal menyimpan kasir')
    }
  } catch (error) {
    console.error('Error saving cashier:', error)
    alert('Terjadi kesalahan saat menyimpan kasir')
  } finally {
    loading.value = false
  }
}

// Close modal
const closeModal = () => {
  showAddModal.value = false
  showEditModal.value = false
  editingCashier.value = null
  form.value = {
    username: '',
    email: '',
    password: '',
    new_password: '',
    level: 'kasir',
    status: 'pending',
    phone: '',
    bio: '',
    photo_file: null,
    photo_preview: null
  }
  
  // Reset upload progress
  uploading.value = false
  uploadProgress.value = 0
}

// Lifecycle hooks
onMounted(async () => {
  console.log('🔧 Cashier Management mounted')
  
  await loadCashiers()
  
  if (process.client) {
    setupAutoRefresh()
  }
})

onUnmounted(() => {
  stopAutoRefresh()
  console.log('🧹 Cleanup auto-refresh')
})

// Reset auto refresh ketika komponen di-activate kembali
onActivated(() => {
  if (autoRefresh.value && process.client) {
    console.log('🔄 Reactivating auto-refresh')
    setupAutoRefresh()
  }
})

onDeactivated(() => {
  console.log('⏸️ Pausing auto-refresh')
  stopAutoRefresh()
})

// Watch untuk auto refresh setting
watch(autoRefresh, (newVal) => {
  if (process.client) {
    if (newVal) {
      console.log('👀 Auto-refresh enabled via watch')
      setupAutoRefresh()
    } else {
      console.log('👀 Auto-refresh disabled via watch')
      stopAutoRefresh()
    }
  }
})

// Watch for page visibility changes - hanya di client side
if (process.client) {
  document.addEventListener('visibilitychange', () => {
    console.log('📄 Page visibility changed:', document.hidden ? 'hidden' : 'visible')
    
    if (document.hidden) {
      stopAutoRefresh()
    } else {
      if (autoRefresh.value) {
        console.log('🔁 Restarting auto-refresh due to page visibility')
        setupAutoRefresh()
        
        setTimeout(() => {
          loadCashiers()
        }, 1000)
      }
    }
  })
}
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

/* Enhanced table row animations */
tbody tr {
  transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

tbody tr:hover {
  transform: translateX(4px);
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
}

/* Advanced filter animations */
.filter-enter-active, .filter-leave-active {
  transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

.filter-enter-from {
  opacity: 0;
  transform: translateY(-20px) scale(0.95);
}

.filter-leave-to {
  opacity: 0;
  transform: translateY(-20px) scale(0.95);
}

/* Enhanced focus states */
input:focus, select:focus, textarea:focus {
  outline: 2px solid #3b82f6;
  outline-offset: 2px;
  box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
  transform: translateY(-1px);
}

/* Performance optimizations */
@media (prefers-reduced-motion: reduce) {
  *, *::before, *::after {
    animation-duration: 0.01ms !important;
    animation-iteration-count: 1 !important;
    transition-duration: 0.01ms !important;
  }
}

/* Enhanced micro-interactions */
.group {
  will-change: transform;
}

.group:hover {
  will-change: transform, box-shadow, filter;
}

/* Advanced glow effects */
.glow-blue {
  box-shadow: 0 0 20px rgba(59, 130, 246, 0.3);
}

.glow-blue:hover {
  box-shadow: 0 0 30px rgba(59, 130, 246, 0.5);
}

.glow-green {
  box-shadow: 0 0 20px rgba(34, 197, 94, 0.3);
}

.glow-green:hover {
  box-shadow: 0 0 30px rgba(34, 197, 94, 0.5);
}

.glow-yellow {
  box-shadow: 0 0 20px rgba(245, 158, 11, 0.3);
}

.glow-yellow:hover {
  box-shadow: 0 0 30px rgba(245, 158, 11, 0.5);
}

.glow-red {
  box-shadow: 0 0 20px rgba(239, 68, 68, 0.3);
}

.glow-red:hover {
  box-shadow: 0 0 30px rgba(239, 68, 68, 0.5);
}

/* Enhanced table row hover effects */
.table-row {
  transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

.table-row:hover {
  transform: translateY(-2px) scale(1.01);
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
  border-color: rgba(59, 130, 246, 0.3);
}

/* Advanced button interactions */
button:hover:not(:disabled) {
  transform: translateY(-2px);
}

button:active:not(:disabled) {
  transform: scale(0.96);
  transition-duration: 100ms;
}

/* Enhanced disabled states */
button:disabled {
  opacity: 0.6;
  cursor: not-allowed;
  filter: grayscale(50%);
  transform: none !important;
}

/* Advanced loading states */
.loading {
  opacity: 0.7;
  pointer-events: none;
  filter: blur(1px);
}

/* Enhanced responsive design */
@media (max-width: 768px) {
  .grid-cols-1 {
    grid-template-columns: 1fr;
  }

  .grid-cols-2 {
    grid-template-columns: repeat(2, 1fr);
  }

  .grid-cols-3 {
    grid-template-columns: repeat(2, 1fr);
  }

  .grid-cols-4 {
    grid-template-columns: 1fr;
  }

  .md\:grid-cols-4 {
    grid-template-columns: repeat(2, 1fr);
  }
}

/* Advanced shadow effects */
.shadow-3xl {
  box-shadow: 0 35px 60px -12px rgba(0, 0, 0, 0.25);
}

/* Enhanced notification animations */
.notification-enter-active, .notification-leave-active {
  transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

.notification-enter-from {
  opacity: 0;
  transform: translateY(-20px) scale(0.9);
}

.notification-leave-to {
  opacity: 0;
  transform: translateY(-20px) scale(0.9);
}

/* Advanced modal animations */
.modal-enter-active, .modal-leave-active {
  transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

.modal-enter-from {
  opacity: 0;
  transform: scale(0.9) translateY(-20px);
}

.modal-leave-to {
  opacity: 0;
  transform: scale(0.9) translateY(-20px);
}

/* Enhanced progress step animations */
.progress-step {
  transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

.progress-step.active {
  transform: scale(1.1);
  box-shadow: 0 0 20px rgba(59, 130, 246, 0.4);
}

.progress-step.completed {
  transform: scale(1.05);
  box-shadow: 0 0 15px rgba(59, 130, 246, 0.3);
}

/* Advanced pagination animations */
.pagination-enter-active, .pagination-leave-active {
  transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

.pagination-enter-from {
  opacity: 0;
  transform: translateY(10px);
}

.pagination-leave-to {
  opacity: 0;
  transform: translateY(10px);
}

/* Enhanced tooltip styles */
.tooltip-enhanced {
  backdrop-filter: blur(8px);
  border: 1px solid rgba(255, 255, 255, 0.2);
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
}

/* Enhanced form controls */
.form-control-enhanced {
  transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

.form-control-enhanced:focus {
  transform: translateY(-2px);
  box-shadow: 0 10px 25px -5px rgba(59, 130, 246, 0.1), 0 10px 10px -5px rgba(59, 130, 246, 0.04);
}

/* Advanced icon animations */
.icon-bounce {
  animation: icon-bounce 2s ease-in-out infinite;
}

@keyframes icon-bounce {
  0%, 20%, 50%, 80%, 100% {
    transform: translateY(0);
  }
  40% {
    transform: translateY(-10px);
  }
  60% {
    transform: translateY(-5px);
  }
}

/* Advanced badge animations */
.badge-pulse {
  animation: badge-pulse 2s ease-in-out infinite;
}

@keyframes badge-pulse {
  0%, 100% {
    opacity: 1;
    transform: scale(1);
  }
  50% {
    opacity: 0.8;
    transform: scale(1.05);
  }
}

/* Enhanced print styles */
@media print {
  .no-print {
    display: none !important;
  }

  .print-break {
    page-break-before: always;
  }
}

/* Advanced focus ring for accessibility */
.focus-ring:focus {
  outline: 2px solid #3b82f6;
  outline-offset: 2px;
  box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
}

/* Enhanced micro-interactions for table rows */
.table-row-remove:hover {
  transform: scale(1.2) rotate(90deg);
  transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

/* Advanced cashier photo animations */
.cashier-photo-enter-active, .cashier-photo-leave-active {
  transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

.cashier-photo-enter-from {
  opacity: 0;
  transform: scale(0.8) rotate(-10deg);
}

.cashier-photo-leave-to {
  opacity: 0;
  transform: scale(0.8) rotate(-10deg);
}

/* Enhanced empty state styling */
.empty-state {
  background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
  border: 2px dashed rgba(59, 130, 246, 0.3);
  animation: gentle-pulse 3s ease-in-out infinite;
}

@keyframes gentle-pulse {
  0%, 100% {
    opacity: 0.6;
    transform: scale(1);
  }
  50% {
    opacity: 1;
    transform: scale(1.05);
  }
}

/* Advanced card hover effects */
.card-hover {
  transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

.card-hover:hover {
  transform: translateY(-8px) scale(1.02);
  box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
}

/* Enhanced gradient animations */
@keyframes gradient {
  0% {
    background-position: 0% 50%;
  }
  50% {
    background-position: 100% 50%;
  }
  100% {
    background-position: 0% 50%;
  }
}

.gradient-text {
  background: linear-gradient(135deg, #1e40af, #3b82f6, #60a5fa, #93c5fd);
  background-size: 200% 200%;
  animation: gradient 4s ease infinite;
}

/* Enhanced shadow effects */
.shadow-glow {
  box-shadow: 0 0 20px rgba(59, 130, 246, 0.15);
}

.shadow-glow:hover {
  box-shadow: 0 0 30px rgba(59, 130, 246, 0.25);
}

.shadow-glow-strong {
  box-shadow: 0 0 40px rgba(59, 130, 246, 0.3);
}

.shadow-glow-strong:hover {
  box-shadow: 0 0 60px rgba(59, 130, 246, 0.4);
}

/* Enhanced scrollbar styling */
::-webkit-scrollbar {
  width: 8px;
}

::-webkit-scrollbar-track {
  background: rgba(59, 130, 246, 0.1);
  border-radius: 12px;
}

::-webkit-scrollbar-thumb {
  background: linear-gradient(135deg, rgba(59, 130, 246, 0.4), rgba(37, 99, 235, 0.4));
  border-radius: 12px;
  border: 2px solid rgba(255, 255, 255, 0.8);
}

::-webkit-scrollbar-thumb:hover {
  background: linear-gradient(135deg, rgba(59, 130, 246, 0.6), rgba(37, 99, 235, 0.6));
}

/* Enhanced backdrop blur effects */
.backdrop-blur-xl {
  backdrop-filter: blur(20px);
}

/* Floating animation for profile photo */
@keyframes float {
  0%, 100% {
    transform: translateY(0px);
  }
  50% {
    transform: translateY(-10px);
  }
}

.floating {
  animation: float 3s ease-in-out infinite;
}

/* Enhanced focus states for form fields */
input:focus, textarea:focus {
  transform: translateY(-1px);
  box-shadow: 0 10px 25px -5px rgba(59, 130, 246, 0.1), 0 10px 10px -5px rgba(59, 130, 246, 0.04);
}

/* Enhanced hover effects for groups */
.group:hover .group-hover\:scale-105 {
  transform: scale(1.05);
}

/* Enhanced custom scrollbar */
.custom-scrollbar::-webkit-scrollbar {
  width: 8px;
}

.custom-scrollbar::-webkit-scrollbar-track {
  background: rgba(59, 130, 246, 0.1);
  border-radius: 12px;
}

.custom-scrollbar::-webkit-scrollbar-thumb {
  background: linear-gradient(135deg, rgba(59, 130, 246, 0.4), rgba(37, 99, 235, 0.4));
  border-radius: 12px;
  border: 2px solid rgba(255, 255, 255, 0.8);
}

.custom-scrollbar::-webkit-scrollbar-thumb:hover {
  background: linear-gradient(135deg, rgba(59, 130, 246, 0.6), rgba(37, 99, 235, 0.6));
}
</style>