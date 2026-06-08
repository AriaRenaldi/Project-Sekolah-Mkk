<template>
  <div class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-blue-25">
    <!-- Loading Screen -->
    <LoadingScreen
      :show="loading"
      theme="blue"
      title="Memuat Laporan"
      message="Mengambil data transaksi dan statistik..."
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
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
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
                class="relative px-4 py-2 rounded-xl text-sm font-medium bg-blue-600 text-white shadow-lg shadow-blue-500/25 transition-all duration-300 hover:shadow-blue-500/40 hover:scale-105"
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
            <button class="p-2 text-blue-600 hover:text-blue-800 hover:bg-blue-50/80 rounded-xl transition-all duration-300">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
              </svg>
            </button>
            
            <div class="relative">
              <button 
                @click="showUserMenu = !showUserMenu"
                class="flex items-center space-x-2 text-sm font-medium text-blue-900 hover:text-blue-700 transition-all duration-300 group"
              >
                <!-- Enhanced FOTO PROFIL -->
                <div class="relative">
                  <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-blue-600 to-blue-700 flex items-center justify-center shadow-lg group-hover:shadow-blue-500/25 transition-all duration-300 border-2 border-white/80">
                    <img 
                      v-if="user?.photo_url"
                      :src="user.photo_url" 
                      :alt="user?.name"
                      class="w-full h-full rounded-2xl object-cover"
                    />
                    <span v-else class="text-white font-semibold text-sm">
                      {{ getInitials(user?.name) }}
                    </span>
                  </div>
                </div>
                <span class="hidden sm:block">{{ user?.name }}</span>
              </button>
            </div>
          </div>
        </div>
      </div>
    </header>
    
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Enhanced Filter Section -->
      <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl shadow-blue-500/5 border border-blue-100/50 p-8 mb-8 hover:shadow-2xl hover:shadow-blue-500/10 transition-all duration-500">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
          <!-- Enhanced Date Range -->
          <div class="group">
            <label class="block text-sm font-semibold text-blue-700 mb-3">Periode</label>
            <select v-model="filters.period" @change="handlePeriodChange" class="w-full bg-white/50 border border-blue-200/50 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 backdrop-blur-sm group-hover:border-blue-300/50">
              <option value="today">Hari Ini</option>
              <option value="yesterday">Kemarin</option>
              <option value="week">Minggu Ini</option>
              <option value="month">Bulan Ini</option>
              <option value="custom">Custom</option>
            </select>
          </div>

          <!-- Enhanced Start Date -->
          <div v-if="filters.period === 'custom'" class="group">
            <label class="block text-sm font-semibold text-blue-700 mb-3">Dari Tanggal</label>
            <input 
              v-model="filters.startDate"
              type="date" 
              class="w-full bg-white/50 border border-blue-200/50 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 backdrop-blur-sm group-hover:border-blue-300/50"
            >
          </div>

          <!-- Enhanced End Date -->
          <div v-if="filters.period === 'custom'" class="group">
            <label class="block text-sm font-semibold text-blue-700 mb-3">Sampai Tanggal</label>
            <input 
              v-model="filters.endDate"
              type="date" 
              class="w-full bg-white/50 border border-blue-200/50 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 backdrop-blur-sm group-hover:border-blue-300/50"
            >
          </div>

          <!-- Enhanced Cashier Filter -->
          <div class="group">
            <label class="block text-sm font-semibold text-blue-700 mb-3">Kasir</label>
            <select v-model="filters.cashier_id" class="w-full bg-white/50 border border-blue-200/50 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-300 backdrop-blur-sm group-hover:border-blue-300/50">
              <option value="all">Semua Kasir</option>
              <option v-for="cashier in cashiers" :key="cashier.id" :value="cashier.id">
                {{ cashier.username }}
              </option>
            </select>
          </div>

          <!-- Enhanced Action Buttons -->
          <div class="flex items-end space-x-3">
            <button 
              @click="applyFilters"
              :disabled="loading"
              class="flex-1 bg-gradient-to-r from-blue-600 to-blue-700 text-white px-6 py-3 rounded-xl hover:from-blue-700 hover:to-blue-800 transition-all duration-300 disabled:opacity-50 flex items-center justify-center space-x-2 shadow-lg shadow-blue-500/25 hover:shadow-blue-500/40 hover:scale-105 font-semibold"
            >
              <svg v-if="loading" class="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
              <span>{{ loading ? 'Loading...' : 'Terapkan' }}</span>
            </button>
            <button 
              @click="resetFilters"
              class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-6 py-3 rounded-xl hover:from-blue-600 hover:to-blue-700 transition-all duration-300 flex items-center justify-center space-x-2 shadow-lg shadow-blue-500/25 hover:shadow-blue-500/40 hover:scale-105 font-semibold"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
              </svg>
              <span>Reset</span>
            </button>
          </div>
        </div>
      </div>

      <!-- Enhanced Loading State -->
      <div v-if="loading" class="flex justify-center items-center py-16">
        <div class="text-center">
          <div class="animate-spin rounded-full h-16 w-16 border-b-2 border-blue-500 mx-auto mb-4"></div>
          <p class="text-blue-600 font-semibold">Memuat data laporan...</p>
        </div>
      </div>

      <!-- Enhanced Stats Overview -->
      <div v-else class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="group bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl shadow-blue-500/5 border border-blue-100/50 p-6 hover:shadow-2xl hover:shadow-blue-500/10 transition-all duration-500 hover:scale-105 hover:border-blue-200/50">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <div class="w-14 h-14 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center shadow-lg shadow-green-500/25 group-hover:shadow-green-500/40 transition-all duration-300">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                </svg>
              </div>
            </div>
            <div class="ml-4">
              <p class="text-sm font-medium text-green-600">Total Pendapatan</p>
              <p class="text-2xl font-bold text-blue-900">Rp {{ formatCurrency(stats.totalRevenue) }}</p>
            </div>
          </div>
        </div>

        <div class="group bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl shadow-blue-500/5 border border-blue-100/50 p-6 hover:shadow-2xl hover:shadow-blue-500/10 transition-all duration-500 hover:scale-105 hover:border-blue-200/50">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg shadow-blue-500/25 group-hover:shadow-blue-500/40 transition-all duration-300">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                </svg>
              </div>
            </div>
            <div class="ml-4">
              <p class="text-sm font-medium text-blue-600">Total Transaksi</p>
              <p class="text-2xl font-bold text-blue-900">{{ stats.totalTransactions }}</p>
            </div>
          </div>
        </div>

        <div class="group bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl shadow-blue-500/5 border border-blue-100/50 p-6 hover:shadow-2xl hover:shadow-blue-500/10 transition-all duration-500 hover:scale-105 hover:border-blue-200/50">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <div class="w-14 h-14 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center shadow-lg shadow-purple-500/25 group-hover:shadow-purple-500/40 transition-all duration-300">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
              </div>
            </div>
            <div class="ml-4">
              <p class="text-sm font-medium text-purple-600">Total Keuntungan</p>
              <p class="text-2xl font-bold text-blue-900">Rp {{ formatCurrency(stats.totalProfit) }}</p>
            </div>
          </div>
        </div>

        <div class="group bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl shadow-blue-500/5 border border-blue-100/50 p-6 hover:shadow-2xl hover:shadow-blue-500/10 transition-all duration-500 hover:scale-105 hover:border-blue-200/50">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <div class="w-14 h-14 bg-gradient-to-br from-orange-500 to-orange-600 rounded-2xl flex items-center justify-center shadow-lg shadow-orange-500/25 group-hover:shadow-orange-500/40 transition-all duration-300">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                </svg>
              </div>
            </div>
            <div class="ml-4">
              <p class="text-sm font-medium text-orange-600">Rata-rata Transaksi</p>
              <p class="text-2xl font-bold text-blue-900">Rp {{ formatCurrency(stats.averageTransaction) }}</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Enhanced Transactions Table -->
      <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl shadow-blue-500/5 border border-blue-100/50 overflow-hidden">
        <div class="px-6 py-4 border-b border-blue-100/50 bg-gradient-to-r from-blue-50/30 to-blue-100/20">
          <div class="flex items-center justify-between">
            <h3 class="text-xl font-semibold text-blue-900">Detail Transaksi</h3>
            <button 
              @click="exportReport"
              :disabled="exportLoading"
              class="bg-gradient-to-r from-blue-600 to-blue-700 text-white px-6 py-2.5 rounded-xl hover:from-blue-700 hover:to-blue-800 transition-all duration-300 disabled:opacity-50 flex items-center space-x-2 shadow-lg shadow-blue-500/25 hover:shadow-blue-500/40 hover:scale-105 font-semibold"
            >
              <svg v-if="exportLoading" class="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
              </svg>
              <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"></path>
              </svg>
              <span>{{ exportLoading ? 'Exporting...' : 'Export CSV' }}</span>
            </button>
          </div>
        </div>
        
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-blue-200/30">
            <thead class="bg-blue-50/30">
              <tr>
                <th class="px-6 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">ID Transaksi</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">Tanggal</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">Produk</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">Total Harga</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">Keuntungan</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">Kasir</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-blue-700 uppercase tracking-wider">Detail</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-blue-200/20">
              <tr 
                v-for="transaction in paginatedTransactions" 
                :key="transaction.id"
                class="hover:bg-blue-50/20 transition-all duration-300 group"
              >
                <td class="px-6 py-4 whitespace-nowrap">
                  <span class="text-sm font-semibold text-blue-900">#{{ transaction.id }}</span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-blue-900">{{ formatDate(transaction.transaction_date) }}</div>
                </td>
                <td class="px-6 py-4">
                  <div class="text-sm text-blue-900">{{ transaction.product_name}}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm font-semibold text-blue-900">Rp {{ formatCurrency(transaction.total_amount) }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-green-600 font-semibold">Rp {{ formatCurrency(transaction.total_profit) }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="flex items-center space-x-3">
                    <!-- Enhanced Photo Profile Kasir -->
                    <div class="flex-shrink-0">
                      <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center shadow-lg border border-blue-200/50 overflow-hidden">
                        <img 
                          v-if="getCashierPhoto(transaction.cashier_name)"
                          :src="getCashierPhoto(transaction.cashier_name)" 
                          :alt="transaction.cashier_name"
                          class="w-full h-full rounded-xl object-cover"
                        >
                        <div 
                          v-else
                          class="w-full h-full rounded-xl bg-blue-500 flex items-center justify-center text-white text-xs font-semibold"
                        >
                          {{ getInitials(transaction.cashier_name) }}
                        </div>
                      </div>
                    </div>
                    <div class="text-sm text-blue-900">{{ transaction.cashier_name || '-' }}</div>
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-blue-600 max-w-xs truncate">{{ transaction.description || '-' }}</div>
                </td>
              </tr>
              
              <tr v-if="transactions.length === 0 && !loading">
                <td colspan="7" class="px-6 py-12 text-center">
                  <div class="text-center">
                    <div class="w-20 h-20 mx-auto bg-blue-100 rounded-2xl flex items-center justify-center mb-4">
                      <svg class="w-10 h-10 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                      </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-blue-900 mb-2">Tidak ada transaksi</h3>
                    <p class="text-blue-500">Tidak ada data transaksi untuk periode yang dipilih</p>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Enhanced Pagination -->
        <div v-if="transactions.length > 0" class="px-6 py-4 border-t border-blue-100/50 bg-blue-50/30">
          <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="text-sm text-blue-700">
              Menampilkan {{ startIndex + 1 }} - {{ endIndex }} dari {{ transactions.length }} transaksi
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
              <span class="text-sm text-blue-700 px-4 py-2 bg-white border border-blue-300 rounded-xl">
                Halaman {{ currentPage }} dari {{ totalPages }}
              </span>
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

      <!-- Enhanced Cashier Photos Section -->
      <div v-if="cashiers.length > 0" class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl shadow-blue-500/5 border border-blue-100/50 p-8 mt-8 hover:shadow-2xl hover:shadow-blue-500/10 transition-all duration-500">
        <h3 class="text-xl font-semibold text-blue-900 mb-6">Foto Profil Kasir</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-6">
          <div 
            v-for="cashier in cashiers" 
            :key="cashier.id"
            class="flex flex-col items-center p-6 border border-blue-200/50 rounded-2xl hover:bg-blue-50/50 transition-all duration-500 hover:scale-105 hover:shadow-lg hover:shadow-blue-500/10 group"
          >
            <div class="mb-4">
              <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center shadow-lg border-2 border-white/80 overflow-hidden">
                <img 
                  v-if="cashier.photo_url"
                  :src="cashier.photo_url" 
                  :alt="cashier.username"
                  class="w-full h-full rounded-2xl object-cover"
                >
                <div 
                  v-else
                  class="w-full h-full rounded-2xl bg-blue-500 flex items-center justify-center text-white text-xl font-bold"
                >
                  {{ getInitials(cashier.username) }}
                </div>
              </div>
            </div>
            <div class="text-center">
              <p class="text-sm font-semibold text-blue-900 group-hover:text-blue-700 transition-colors duration-300">{{ cashier.username }}</p>
              <p class="text-xs text-blue-600 truncate">{{ cashier.email }}</p>
              <div class="mt-2">
                <span :class="[
                  'inline-flex items-center px-2 py-1 rounded-full text-xs font-medium',
                  cashier.status === 'approved' ? 'bg-green-100 text-green-800 border border-green-200' :
                  cashier.status === 'pending' ? 'bg-yellow-100 text-yellow-800 border border-yellow-200' :
                  'bg-red-100 text-red-800 border border-red-200'
                ]">
                  {{ cashier.status === 'approved' ? 'Aktif' : cashier.status === 'pending' ? 'Pending' : 'Ditolak' }}
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>
</template>

<script setup>
// Components
import LoadingScreen from '~/components/LoadingScreen.vue'

definePageMeta({
  middleware: 'auth'
})

const { user } = useAuth()
const loading = ref(false)
const exportLoading = ref(false)
const cashiers = ref([])

// Filters
const filters = ref({
  period: 'today',
  startDate: new Date().toISOString().split('T')[0],
  endDate: new Date().toISOString().split('T')[0],
  cashier_id: 'all'
})

// Stats
const stats = ref({
  totalRevenue: 0,
  totalTransactions: 0,
  totalProfit: 0,
  averageTransaction: 0
})

// Transactions
const transactions = ref([])

// Pagination
const currentPage = ref(1)
const itemsPerPage = 10

// Computed properties
const totalPages = computed(() => Math.ceil(transactions.value.length / itemsPerPage))
const paginatedTransactions = computed(() => {
  const start = (currentPage.value - 1) * itemsPerPage
  const end = start + itemsPerPage
  return transactions.value.slice(start, end)
})

const startIndex = computed(() => (currentPage.value - 1) * itemsPerPage)
const endIndex = computed(() => Math.min(currentPage.value * itemsPerPage, transactions.value.length))

// Format currency
const formatCurrency = (amount) => {
  return new Intl.NumberFormat('id-ID').format(amount || 0)
}

// Format date
const formatDate = (dateString) => {
  if (!dateString) return '-'
  const date = new Date(dateString)
  return date.toLocaleDateString('id-ID', {
    day: '2-digit',
    month: '2-digit',
    year: 'numeric'
  })
}

// Get initials for avatar fallback
const getInitials = (name) => {
  if (!name) return '?'
  return name
    .split(' ')
    .map(part => part.charAt(0))
    .join('')
    .toUpperCase()
    .substring(0, 2)
}

// Get cashier photo by name
const getCashierPhoto = (cashierName) => {
  if (!cashierName) return null
  
  const cashier = cashiers.value.find(c => c.username === cashierName)
  return cashier?.photo_url || null
}

// Handle period change
const handlePeriodChange = () => {
  const today = new Date()
  
  switch (filters.value.period) {
    case 'today':
      filters.value.startDate = today.toISOString().split('T')[0]
      filters.value.endDate = today.toISOString().split('T')[0]
      break
    case 'yesterday':
      const yesterday = new Date(today)
      yesterday.setDate(yesterday.getDate() - 1)
      filters.value.startDate = yesterday.toISOString().split('T')[0]
      filters.value.endDate = yesterday.toISOString().split('T')[0]
      break
    case 'week':
      const weekAgo = new Date(today)
      weekAgo.setDate(weekAgo.getDate() - 7)
      filters.value.startDate = weekAgo.toISOString().split('T')[0]
      filters.value.endDate = today.toISOString().split('T')[0]
      break
    case 'month':
      const monthAgo = new Date(today)
      monthAgo.setDate(1) // First day of current month
      filters.value.startDate = monthAgo.toISOString().split('T')[0]
      filters.value.endDate = today.toISOString().split('T')[0]
      break
  }
}

// Load cashiers with photo data
const loadCashiers = async () => {
  try {
    console.log('👥 Loading cashiers data...')
    
    const response = await $fetch('http://127.0.0.1:8000/api/admin', {
      method: 'GET'
    })
    
    if (response.success) {
      cashiers.value = response.data
        .filter(admin => admin.level === 'kasir' && admin.status === 'approved')
        .map(cashier => ({
          ...cashier,
          photo_url: cashier.photo_url || null
        }))
      
      console.log('✅ Cashiers loaded:', cashiers.value.map(c => ({
        username: c.username,
        photo_url: c.photo_url
      })))
    }
  } catch (error) {
    console.error('🚨 Error loading cashiers:', error)
  }
}

// Calculate statistics from API data
const calculateStats = (transactionsData) => {
  const totalRevenue = transactionsData.reduce((sum, t) => sum + (parseFloat(t.total_amount) || 0), 0)
  const totalTransactions = transactionsData.length
  const totalProfit = transactionsData.reduce((sum, t) => sum + (parseFloat(t.total_profit) || 0), 0)
  const averageTransaction = totalTransactions > 0 ? totalRevenue / totalTransactions : 0

  return {
    totalRevenue,
    totalTransactions,
    totalProfit,
    averageTransaction
  }
}

// Load reports data from API
const loadReportsData = async () => {
  try {
    loading.value = true
    console.log('📊 Loading reports data from API...')

    // Prepare API parameters
    const params = {
      start_date: filters.value.startDate,
      end_date: filters.value.endDate
    }

    // Add cashier filter if selected
    if (filters.value.cashier_id !== 'all') {
      params.cashier_id = filters.value.cashier_id
    }

    console.log('API Params:', params)

    // Fetch transactions from API
    const response = await $fetch('http://127.0.0.1:8000/api/transactions', {
      method: 'GET',
      params: params
    })

    console.log('API Response:', response)

    if (response.success) {
      transactions.value = response.data
      stats.value = calculateStats(response.data)
      
      console.log('✅ Reports data loaded from API:', {
        totalTransactions: response.data.length,
        totalRevenue: stats.value.totalRevenue,
        totalProfit: stats.value.totalProfit
      })
    } else {
      console.error('API returned error:', response.message)
      transactions.value = []
      stats.value = {
        totalRevenue: 0,
        totalTransactions: 0,
        totalProfit: 0,
        averageTransaction: 0
      }
    }
    
  } catch (error) {
    console.error('🚨 Error loading reports data from API:', error)
    
    // Fallback to sample data for development
    const sampleData = generateSampleData()
    transactions.value = sampleData
    stats.value = calculateStats(sampleData)
    
    console.log('📝 Using sample data for development')
  } finally {
    loading.value = false
  }
}

// Generate sample data for development
const generateSampleData = () => {
  const sampleTransactions = []
  const cashierNames = cashiers.value.map(c => c.username) || ['Kasir 1', 'Kasir 2', 'Kasir 3']
  
  // Generate transactions for the last 30 days
  for (let i = 0; i < 25; i++) {
    const daysAgo = Math.floor(Math.random() * 30)
    const transactionDate = new Date()
    transactionDate.setDate(transactionDate.getDate() - daysAgo)
    
    const totalAmount = Math.floor(Math.random() * 500000) + 50000
    const profit = Math.floor(totalAmount * 0.3) // 30% profit
    
    sampleTransactions.push({
      id: i + 1,
      transaction_date: transactionDate.toISOString().split('T')[0],
      total_amount: totalAmount,
      total_profit: profit,
      product_name: `Produk ${Math.floor(Math.random() * 10) + 1}`,
      cashier_name: cashierNames[Math.floor(Math.random() * cashierNames.length)],
      description: `Transaksi sample ${i + 1}`
    })
  }
  
  return sampleTransactions
}

// Apply filters
const applyFilters = () => {
  currentPage.value = 1
  loadReportsData()
}

// Reset filters
const resetFilters = () => {
  filters.value = {
    period: 'today',
    startDate: new Date().toISOString().split('T')[0],
    endDate: new Date().toISOString().split('T')[0],
    cashier_id: 'all'
  }
  currentPage.value = 1
  loadReportsData()
}

// Pagination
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

// Export report
const exportReport = async () => {
  try {
    exportLoading.value = true
    console.log('📤 Exporting report...')

    // Create CSV content based on actual API data structure
    const headers = ['ID Transaksi', 'Tanggal', 'Produk', 'Total Harga', 'Keuntungan', 'Kasir', 'Detail']
    const csvContent = [
      headers.join(','),
      ...transactions.value.map(transaction => [
        transaction.id,
        formatDate(transaction.transaction_date),
        `"${(transaction.product_name || '-').replace(/"/g, '""')}"`,
        transaction.total_amount || 0,
        transaction.total_profit || 0,
        `"${(transaction.cashier_name || '-').replace(/"/g, '""')}"`,
        `"${(transaction.description || '-').replace(/"/g, '""')}"`
      ].join(','))
    ].join('\n')

    // Create download link
    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' })
    const link = document.createElement('a')
    const url = URL.createObjectURL(blob)
    
    link.setAttribute('href', url)
    link.setAttribute('download', `laporan-penjualan-${filters.value.startDate}-${filters.value.endDate}.csv`)
    link.style.visibility = 'hidden'
    
    document.body.appendChild(link)
    link.click()
    document.body.removeChild(link)
    
    alert('Laporan berhasil diexport!')
    
  } catch (error) {
    console.error('🚨 Error exporting report:', error)
    alert('Terjadi kesalahan saat mengexport laporan')
  } finally {
    exportLoading.value = false
  }
}

// Initialize
onMounted(async () => {
  await loadCashiers()
  await loadReportsData()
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

.glow-purple {
  box-shadow: 0 0 20px rgba(147, 51, 234, 0.3);
}

.glow-purple:hover {
  box-shadow: 0 0 30px rgba(147, 51, 234, 0.5);
}

.glow-orange {
  box-shadow: 0 0 20px rgba(249, 115, 22, 0.3);
}

.glow-orange:hover {
  box-shadow: 0 0 30px rgba(249, 115, 22, 0.5);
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
</style>