<template>
  <div class="min-h-screen bg-gradient-to-br from-green-50 to-white">
    <!-- Loading Screen -->
    <LoadingScreen
      :show="loading"
      title="Memuat Transaksi"
      message="Mengambil data transaksi dari server..."
    />
    <!-- Header Kasir -->
    <header class="bg-white/90 backdrop-blur-xl shadow-lg border-b border-green-200/60 sticky top-0 z-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center shadow-lg ring-2 ring-white/80">
                  <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                  </svg>
                </div>
                <h1 class="text-2xl font-bold bg-gradient-to-r from-green-800 to-green-600 bg-clip-text text-transparent">KasirPro</h1>
              </div>
            </div>
            <nav class="hidden md:ml-8 md:flex space-x-2">
              <NuxtLink 
                to="/kasir/dashboard" 
                class="relative px-4 py-2 rounded-xl text-sm font-medium text-green-700 hover:text-green-900 hover:bg-green-50/80 transition-all duration-300 group"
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
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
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
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                  </svg>
                  <span>Kategori</span>
                </div>
              </NuxtLink>
              <NuxtLink 
                to="/kasir/transactions" 
                class="relative px-4 py-2 rounded-xl text-sm font-medium bg-green-600 text-white shadow-lg shadow-green-500/25 transition-all duration-300 hover:shadow-green-500/40 hover:scale-105"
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
          
        </div>
      </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Header Section -->
      <div class="mb-8">
        <div class="flex justify-between items-center">
          <div>
            <h1 class="text-3xl font-bold bg-gradient-to-r from-green-900 to-green-700 bg-clip-text text-transparent mb-2">
              Riwayat Transaksi Saya
            </h1>
            <p class="text-green-600">Transaksi yang Anda layani sebagai kasir</p>
          </div>
          <div class="flex space-x-3">
            <button 
              @click="exportToExcel"
              class="bg-blue-600 text-white px-6 py-3 rounded-xl hover:bg-blue-700 transition-all duration-300 shadow-lg shadow-blue-500/25 hover:shadow-blue-500/40 hover:scale-105 flex items-center space-x-2"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
              </svg>
              <span>Export Excel</span>
            </button>
          </div>
        </div>
      </div>

      <!-- Stats Cards - Hanya transaksi kasir ini -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <!-- Total Transaksi Hari Ini -->
        <div class="group bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl shadow-green-500/5 border border-green-100/50 p-6 hover:shadow-2xl hover:shadow-green-500/10 transition-all duration-500 hover:scale-105 hover:border-green-200/50">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <div class="w-14 h-14 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center shadow-lg shadow-green-500/25 group-hover:shadow-green-500/40 transition-all duration-300">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                </svg>
              </div>
            </div>
            <div class="ml-4 flex-1">
              <p class="text-sm font-medium text-green-600">Transaksi Hari Ini</p>
              <p class="text-2xl font-bold text-green-900">{{ stats.todayTransactions }}</p>
              <div class="flex items-center space-x-2 mt-1">
                <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                <p class="text-xs text-green-500">Yang Anda layani</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Pendapatan Hari Ini -->
        <div class="group bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl shadow-green-500/5 border border-green-100/50 p-6 hover:shadow-2xl hover:shadow-green-500/10 transition-all duration-500 hover:scale-105 hover:border-green-200/50">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <div class="w-14 h-14 bg-gradient-to-br from-cyan-500 to-cyan-600 rounded-2xl flex items-center justify-center shadow-lg shadow-cyan-500/25 group-hover:shadow-cyan-500/40 transition-all duration-300">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                </svg>
              </div>
            </div>
            <div class="ml-4 flex-1">
              <p class="text-sm font-medium text-cyan-600">Pendapatan Hari Ini</p>
              <p class="text-2xl font-bold text-green-900">Rp {{ formatCurrency(stats.todayRevenue) }}</p>
              <div class="flex items-center space-x-2 mt-1">
                <div class="w-2 h-2 bg-cyan-400 rounded-full animate-pulse"></div>
                <p class="text-xs text-cyan-500">Dari transaksi Anda</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Total Transaksi -->
        <div class="group bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl shadow-green-500/5 border border-green-100/50 p-6 hover:shadow-2xl hover:shadow-green-500/10 transition-all duration-500 hover:scale-105 hover:border-green-200/50">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <div class="w-14 h-14 bg-gradient-to-br from-orange-500 to-orange-600 rounded-2xl flex items-center justify-center shadow-lg shadow-orange-500/25 group-hover:shadow-orange-500/40 transition-all duration-300">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
              </div>
            </div>
            <div class="ml-4 flex-1">
              <p class="text-sm font-medium text-orange-600">Total Transaksi</p>
              <p class="text-2xl font-bold text-green-900">{{ stats.totalTransactions }}</p>
              <div class="flex items-center space-x-2 mt-1">
                <div class="w-2 h-2 bg-orange-400 rounded-full animate-pulse"></div>
                <p class="text-xs text-orange-500">Yang Anda layani</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Total Pendapatan -->
        <div class="group bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl shadow-green-500/5 border border-green-100/50 p-6 hover:shadow-2xl hover:shadow-green-500/10 transition-all duration-500 hover:scale-105 hover:border-green-200/50">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <div class="w-14 h-14 bg-gradient-to-br from-red-500 to-red-600 rounded-2xl flex items-center justify-center shadow-lg shadow-red-500/25 group-hover:shadow-red-500/40 transition-all duration-300">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
              </div>
            </div>
            <div class="ml-4 flex-1">
              <p class="text-sm font-medium text-red-600">Total Pendapatan</p>
              <p class="text-2xl font-bold text-green-900">Rp {{ formatCurrency(stats.totalRevenue) }}</p>
              <div class="flex items-center space-x-2 mt-1">
                <div class="w-2 h-2 bg-red-400 rounded-full animate-pulse"></div>
                <p class="text-xs text-red-500">Dari transaksi Anda</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Info Kasir -->
      <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-3xl shadow-xl shadow-green-500/25 p-6 mb-8 text-white">
        <div class="flex items-center justify-between">
          <div class="flex items-center space-x-4">
            <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center backdrop-blur-sm">
              <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
              </svg>
            </div>
            <div>
              <h3 class="text-xl font-bold">Halo, {{ currentCashier?.username }}! 👋</h3>
              <p class="text-green-100">Ini adalah riwayat transaksi yang Anda layani sebagai kasir</p>
            </div>
          </div>
          <div class="text-right">
            <p class="text-sm text-green-100">Status</p>
            <p class="text-lg font-bold">Aktif</p>
          </div>
        </div>
      </div>

      <!-- Transactions Table - Langsung tampilkan tanpa filter -->
      <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl shadow-green-500/5 border border-green-100/50 overflow-hidden">
        <div class="px-6 py-4 border-b border-green-100 bg-green-50/50">
          <div class="flex justify-between items-center">
            <h3 class="text-lg font-semibold text-green-900">Daftar Transaksi Saya</h3>
            <div class="text-sm text-green-600">
              Total: <span class="font-bold">{{ transactions.length }}</span> transaksi
            </div>
          </div>
        </div>
        
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead>
              <tr class="bg-green-50/80 border-b border-green-100">
                <th class="px-6 py-4 text-left text-xs font-semibold text-green-900 uppercase tracking-wider">ID Transaksi</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-green-900 uppercase tracking-wider">Tanggal & Waktu</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-green-900 uppercase tracking-wider">Produk</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-green-900 uppercase tracking-wider">Jumlah</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-green-900 uppercase tracking-wider">Total</th>
                <th class="px-6 py-4 text-left text-xs font-semibold text-green-900 uppercase tracking-wider">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-green-100">
              <tr 
                v-for="transaction in transactions" 
                :key="transaction.id"
                class="hover:bg-green-50/50 transition-colors duration-200 group"
              >
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="flex items-center space-x-2">
                    <div class="w-2 h-2 bg-green-400 rounded-full"></div>
                    <div class="text-sm font-medium text-green-900">#{{ transaction.id || transaction.id_transaksi }}</div>
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-green-900">{{ formatDate(transaction.transaction_date || transaction.created_at) }}</div>
                </td>
                <td class="px-6 py-4">
                  <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center overflow-hidden">
                      <img
                        v-if="transaction.product_photo_url || transaction.photo_url"
                        :src="transaction.product_photo_url || transaction.photo_url"
                        alt="Product"
                        class="w-full h-full object-cover"
                        @error="handleImageError"
                      />
                      <div v-else class="w-full h-full flex items-center justify-center fallback-icon">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                      </div>
                    </div>
                    <div>
                      <div class="text-sm font-medium text-green-900">{{ transaction.product_name || transaction.name }}</div>
                      <div class="text-xs text-green-600 line-clamp-1">
                        {{ transaction.description || 'Tidak ada deskripsi' }}
                      </div>
                    </div>
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-green-900 text-center">
                    <span class="inline-flex items-center justify-center w-8 h-8 bg-green-100 text-green-800 rounded-full text-xs font-medium">
                      {{ transaction.quantity || 1 }}
                    </span>
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm font-semibold text-green-900">Rp {{ formatCurrency(transaction.total_amount || transaction.total_harga || transaction.total) }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                  <div class="flex items-center space-x-2">
                    <button
                      @click="viewTransaction(transaction)"
                      class="text-blue-600 hover:text-blue-900 bg-blue-50 hover:bg-blue-100 px-3 py-1 rounded-lg transition-all duration-200 flex items-center space-x-1"
                    >
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                      </svg>
                      <span>Detail</span>
                    </button>
                    <button
                      @click="printReceipt(transaction)"
                      class="text-green-600 hover:text-green-900 bg-green-50 hover:bg-green-100 px-3 py-1 rounded-lg transition-all duration-200 flex items-center space-x-1"
                    >
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                      </svg>
                      <span>Cetak</span>
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Loading State -->
        <div v-if="loading" class="text-center py-12">
          <div class="flex justify-center items-center space-x-3">
            <div class="w-8 h-8 border-4 border-green-200 border-t-green-600 rounded-full animate-spin"></div>
            <p class="text-green-600">Memuat transaksi...</p>
          </div>
        </div>

        <!-- Empty State -->
        <div v-else-if="transactions.length === 0" class="text-center py-16">
          <div class="max-w-md mx-auto">
            <div class="w-24 h-24 bg-green-100 rounded-3xl flex items-center justify-center mx-auto mb-6">
              <svg class="w-12 h-12 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
              </svg>
            </div>
            <h3 class="text-xl font-semibold text-green-900 mb-3">Belum Ada Transaksi</h3>
            <p class="text-green-600 mb-4">Anda belum melakukan transaksi apapun sebagai kasir</p>
            <p class="text-sm text-green-500 mb-6">Jika Anda sudah melakukan checkout, coba refresh halaman ini</p>
            <div class="flex justify-center space-x-3">
              <button
                @click="loadTransactions"
                class="bg-green-600 text-white px-6 py-3 rounded-xl hover:bg-green-700 transition-all duration-300 inline-flex items-center space-x-2 font-semibold"
              >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
                <span>Muat Ulang Data</span>
              </button>
              <NuxtLink
                to="/kasir/products"
                class="bg-blue-600 text-white px-6 py-3 rounded-xl hover:bg-blue-700 transition-all duration-300 inline-flex items-center space-x-2 font-semibold"
              >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                </svg>
                <span>Mulai Transaksi</span>
              </NuxtLink>
            </div>
          </div>
        </div>

        <!-- Summary Footer -->
        <div v-if="transactions.length > 0" class="px-6 py-4 border-t border-green-100 bg-green-50/30">
          <div class="flex justify-between items-center text-sm">
            <div class="text-green-600">
              Menampilkan <span class="font-semibold text-green-900">{{ transactions.length }}</span> transaksi yang Anda layani
            </div>
            <div class="text-green-700 font-medium">
              Total Pendapatan: <span class="text-green-900">Rp {{ formatCurrency(stats.totalRevenue) }}</span>
            </div>
          </div>
        </div>
      </div>
    </main>

    <!-- Transaction Detail Modal -->
    <div v-if="showDetailModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
      <div class="bg-white rounded-3xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
        <div class="p-6 border-b border-green-100 bg-gradient-to-r from-green-50 to-white">
          <div class="flex justify-between items-center">
            <h2 class="text-xl font-semibold text-green-900">Detail Transaksi</h2>
            <button 
              @click="showDetailModal = false"
              class="text-green-400 hover:text-green-600 transition-colors duration-200"
            >
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
              </svg>
            </button>
          </div>
        </div>
        
        <div class="p-6">
          <!-- Transaction Info -->
          <div class="grid grid-cols-2 gap-6 mb-6">
            <div class="bg-green-50 p-4 rounded-xl">
              <p class="text-sm text-green-600 mb-1">ID Transaksi</p>
              <p class="font-semibold text-green-900 text-lg">#{{ selectedTransaction?.id }}</p>
            </div>
            <div class="bg-green-50 p-4 rounded-xl">
              <p class="text-sm text-green-600 mb-1">Tanggal</p>
              <p class="font-semibold text-green-900">{{ formatDateTime(selectedTransaction?.transaction_date) }}</p>
            </div>
            <div class="bg-green-50 p-4 rounded-xl">
              <p class="text-sm text-green-600 mb-1">Kasir</p>
              <p class="font-semibold text-green-900">{{ selectedTransaction?.cashier_name || currentCashier?.username }}</p>
            </div>
            <div class="bg-green-50 p-4 rounded-xl">
              <p class="text-sm text-green-600 mb-1">Status</p>
              <p class="font-semibold text-green-900">
                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                  Selesai
                </span>
              </p>
            </div>
          </div>

          <!-- Product Info -->
          <div class="mb-6">
            <h3 class="text-lg font-semibold text-green-900 mb-4 border-b border-green-100 pb-2">Informasi Produk</h3>
            <div class="flex items-center space-x-4 p-4 bg-green-50 rounded-xl">
              <div class="w-20 h-20 bg-green-200 rounded-xl flex items-center justify-center overflow-hidden flex-shrink-0">
                <img
                  v-if="selectedTransaction?.product_photo_url"
                  :src="selectedTransaction.product_photo_url"
                  alt="Product"
                  class="w-full h-full object-cover"
                  @error="handleImageError"
                />
                <div v-else class="w-full h-full flex items-center justify-center">
                  <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                  </svg>
                </div>
              </div>
              <div class="flex-1">
                <p class="font-bold text-lg text-green-900 mb-1">{{ selectedTransaction?.product_name }}</p>
                <div class="grid grid-cols-2 gap-4 text-sm">
                  <div>
                    <p class="text-green-600">Harga Jual</p>
                    <p class="font-semibold text-green-900">Rp {{ formatCurrency(selectedTransaction?.product_price) }}</p>
                  </div>
                  <div>
                    <p class="text-green-600">Jumlah</p>
                    <p class="font-semibold text-green-900">{{ selectedTransaction?.quantity || 1 }} item</p>
                  </div>
                  <div>
                    <p class="text-green-600">Subtotal</p>
                    <p class="font-semibold text-green-900">Rp {{ formatCurrency((selectedTransaction?.product_price || 0) * (selectedTransaction?.quantity || 1)) }}</p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Description -->
          <div class="mb-6" v-if="selectedTransaction?.description">
            <h3 class="text-lg font-semibold text-green-900 mb-2">Deskripsi Produk</h3>
            <p class="text-green-700 bg-green-50 p-4 rounded-xl">{{ selectedTransaction?.description }}</p>
          </div>

          <!-- Summary -->
          <div class="border-t border-green-100 pt-4">
            <h3 class="text-lg font-semibold text-green-900 mb-4">Ringkasan Pembayaran</h3>
            <div class="space-y-3">
              <div class="flex justify-between items-center">
                <p class="text-green-600">Total Pembayaran</p>
                <p class="text-green-900 font-bold text-lg">Rp {{ formatCurrency(selectedTransaction?.total_amount) }}</p>
              </div>
            </div>
          </div>

          <div class="flex justify-end space-x-3 mt-8 pt-4 border-t border-green-100">
            <button 
              @click="showDetailModal = false"
              class="px-6 py-3 border border-green-200 text-green-700 rounded-xl hover:bg-green-50 transition-colors duration-200 font-medium"
            >
              Tutup
            </button>
            <button 
              @click="printReceipt(selectedTransaction)"
              class="px-6 py-3 bg-green-600 text-white rounded-xl hover:bg-green-700 transition-colors duration-200 font-medium flex items-center space-x-2"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
              </svg>
              <span>Cetak Struk</span>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
// Components
import LoadingScreen from '~/components/LoadingScreen.vue'

// Constants
const API_BASE_URL = 'http://127.0.0.1:8000/api'

// Reactive state
const transactions = ref([])
const currentCashier = ref(null)
const selectedTransaction = ref(null)
const showDetailModal = ref(false)
const loading = ref(false)

// Transaction data management - don't clear existing data
console.log('📦 Transactions page initialized')

// Hapus semua data transaksi dari localStorage (hanya di client)
if (process.client) {
  localStorage.removeItem('transactions')
  localStorage.removeItem('transactions_pending')
  localStorage.removeItem('lastTransaction')

  // Untuk membersihkan semua data cart dan transaksi
  const keysToRemove = []
  for (let i = 0; i < localStorage.length; i++) {
    const key = localStorage.key(i)
    if (key.includes('transaction') || key.includes('cart') || key.includes('checkout')) {
      keysToRemove.push(key)
    }
  }

  keysToRemove.forEach(key => {
    console.log('Removing:', key)
    localStorage.removeItem(key)
  })

  console.log('✅ All transaction data cleared from localStorage')
}

// Stats
const stats = ref({
  todayTransactions: 0,
  todayRevenue: 0,
  totalTransactions: 0,
  totalRevenue: 0
})

// Utility functions
const formatCurrency = (amount) => {
  if (!amount && amount !== 0) return '0'
  const num = parseFloat(amount)
  if (isNaN(num)) return '0'
  return new Intl.NumberFormat('id-ID').format(num)
}

// Toast notification
const showToast = (message, type = 'info') => {
  // Cek jika di environment server (SSR)
  if (process.server) return

  const existingToasts = document.querySelectorAll('.custom-toast')
  existingToasts.forEach(toast => toast.remove())

  const toast = document.createElement('div')
  toast.className = `custom-toast fixed top-4 right-4 px-6 py-3 rounded-xl shadow-lg z-50 transition-all duration-300 ${
    type === 'success' ? 'bg-green-500 text-white' :
    type === 'error' ? 'bg-red-500 text-white' :
    type === 'warning' ? 'bg-orange-500 text-white' :
    'bg-blue-500 text-white'
  }`
  toast.textContent = message
  toast.style.transform = 'translateX(100%)'

  document.body.appendChild(toast)

  setTimeout(() => {
    toast.style.transform = 'translateX(0)'
  }, 100)

  setTimeout(() => {
    toast.style.transform = 'translateX(100%)'
    setTimeout(() => {
      if (toast.parentNode) {
        toast.remove()
      }
    }, 300)
  }, 3000)
}

const formatDate = (dateString) => {
  if (!dateString) return ''
  return new Date(dateString).toLocaleDateString('id-ID', {
    weekday: 'long',
    year: 'numeric',
    month: 'long',
    day: 'numeric',
    timeZone: 'Asia/Jakarta'
  })
}

const formatTime = (dateString) => {
  if (!dateString) return ''
  return new Date(dateString).toLocaleTimeString('id-ID', {
    hour: '2-digit',
    minute: '2-digit',
    second: '2-digit',
    timeZone: 'Asia/Jakarta'
  })
}

const formatDateTime = (dateString) => {
  if (!dateString) return ''
  const date = new Date(dateString)
  return date.toLocaleDateString('id-ID', {
    day: '2-digit',
    month: 'short',
    year: 'numeric',
    timeZone: 'Asia/Jakarta'
  })
}

// Image error handler
const handleImageError = (event) => {
  if (event.target) {
    event.target.style.display = 'none'
    // Show fallback icon
    const parent = event.target.parentElement
    if (parent) {
      const fallback = parent.querySelector('.fallback-icon')
      if (fallback) fallback.style.display = 'flex'
    }
  }
}

// Get current logged in kasir
const getCurrentCashier = () => {
  // Only run on client side
  if (process.server) {
    return {
      id: 1,
      username: 'Guest',
      email: 'guest@example.com',
      level: 'kasir',
      name: 'Guest User'
    }
  }
  
  try {
    // Try multiple localStorage keys that might contain user data
    const possibleKeys = ['user', 'currentUser', 'auth_user', 'kasir_user']
    let user = null

    for (const key of possibleKeys) {
      const userData = localStorage.getItem(key)
      if (userData) {
        try {
          const parsedUser = JSON.parse(userData)
          if (parsedUser && (parsedUser.level === 'kasir' || parsedUser.level === 'super_admin')) {
            user = parsedUser
            console.log('👤 Found user in localStorage key:', key, user)
            break
          }
        } catch (parseError) {
          console.log('⚠️ Error parsing user data from key:', key)
        }
      }
    }

    if (user) {
      return {
        id: user.id || user.user_id || 1,
        username: user.username || user.name || user.email?.split('@')[0] || 'Kasir',
        email: user.email || 'kasir@example.com',
        level: user.level || 'kasir',
        name: user.name || user.username || 'Kasir'
      }
    }

    // Fallback untuk development - ganti dengan data kasir yang login
    console.log('⚠️ No valid user found in localStorage, using fallback')
    return {
      id: 1,
      username: 'Kasir Aktif',
      email: 'kasir@example.com',
      level: 'kasir',
      name: 'Kasir Utama'
    }
  } catch (error) {
    console.error('Error getting current cashier:', error)
    return {
      id: 1,
      username: 'Kasir Aktif',
      email: 'kasir@example.com',
      level: 'kasir',
      name: 'Kasir Utama'
    }
  }
}

// Load transactions hanya untuk kasir yang login
const loadTransactions = async () => {
  try {
    loading.value = true
    console.log('🔄 Loading transactions for current cashier...')

    // Dapatkan kasir yang sedang login
    currentCashier.value = getCurrentCashier()
    console.log('👤 Current cashier:', currentCashier.value)

    let allTransactions = []

    // First, try to load from API
    try {
      const response = await $fetch(`${API_BASE_URL}/transactions`, {
        method: 'GET',
        headers: {
          'Content-Type': 'application/json'
        }
      })

      console.log('📦 API transactions response:', response)

      if (response?.success) {
        allTransactions = response.data || []
      }
    } catch (apiError) {
      console.warn('⚠️ API not available, loading from localStorage only')
    }

    // Also load from localStorage as fallback/supplement
    try {
      const localTransactions = JSON.parse(localStorage.getItem('transactions') || '[]')
      const pendingTransactions = JSON.parse(localStorage.getItem('transactions_pending') || '[]')

      console.log('💾 Local transactions:', localTransactions.length, localTransactions)
      console.log('⏳ Pending transactions:', pendingTransactions.length, pendingTransactions)

      // Debug: Show all localStorage keys
      if (process.client) {
        console.log('🔍 All localStorage keys:', Object.keys(localStorage))
        for (let key of Object.keys(localStorage)) {
          if (key.includes('transaction') || key.includes('cart') || key.includes('user')) {
            console.log(`📦 ${key}:`, localStorage.getItem(key))
          }
        }
      }

      // Combine API and local transactions
      allTransactions = [...allTransactions, ...localTransactions, ...pendingTransactions]
    } catch (localError) {
      console.warn('⚠️ Error loading local transactions:', localError)
    }

    console.log('📊 Total transactions found:', allTransactions.length)

    // Filter hanya transaksi yang dilayani oleh kasir yang login
    let cashierTransactions = []

    // Always filter by cashier, but be more lenient with matching
    cashierTransactions = allTransactions.filter(transaction => {
      const transactionCashier = transaction.cashier_name || transaction.cashier || ''
      const currentUsername = currentCashier.value?.username || 'Guest'
      
      // Also check cashier_id
      const transactionCashierId = transaction.cashier_id || transaction.fid_admin || transaction.user_id || ''

      // More flexible matching
      const normalizedTransactionCashier = transactionCashier.toLowerCase().trim()
      const normalizedCurrentUsername = currentUsername.toLowerCase().trim()

      return normalizedTransactionCashier === normalizedCurrentUsername ||
             normalizedTransactionCashier.includes(normalizedCurrentUsername) ||
             normalizedCurrentUsername.includes(normalizedTransactionCashier) ||
             transactionCashierId == currentCashier.value?.id ||
             transactionCashierId == currentCashier.value?.user_id ||
             !transactionCashier // Include transactions without cashier info
    })

    console.log('👤 STRICT Filtered transactions for cashier:', currentCashier.value?.username, '(ID:', currentCashier.value?.id, ') - found:', cashierTransactions.length)
    console.log('🔍 Current cashier details:', currentCashier.value)

    // Debug: Show what cashier names exist in transactions
    const uniqueCashiers = [...new Set(allTransactions.map(t => t.cashier_name || t.cashier || 'No Cashier'))]
    console.log('📊 All cashier names in transactions:', uniqueCashiers)

    console.log('📊 Total transactions before filtering:', allTransactions.length)
    console.log(' Filtered cashier transactions:', cashierTransactions.length)

    // Expand transactions to individual product entries
    const expandedTransactions = []

    cashierTransactions.forEach(transaction => {
      // Check if transaction has cart_items (from checkout localStorage)
      if (transaction.cart_items && Array.isArray(transaction.cart_items)) {
        // Expand each cart item into separate transaction entries
        transaction.cart_items.forEach((item, index) => {
          expandedTransactions.push({
            id: `${transaction.id_transaksi || transaction.id}_${index}`,
            id_transaksi: transaction.id_transaksi || transaction.id,
            transaction_date: transaction.transaction_date || transaction.created_at || transaction.tanggal_pembelian,
            created_at: transaction.created_at || transaction.transaction_date,
            product_name: item.name,
            name: item.name,
            product_price: item.price,
            price: item.price,
            quantity: item.quantity,
            total_amount: item.price * item.quantity,
            total_harga: (item.price * item.quantity).toString(),
            total: item.price * item.quantity,
            total_profit: transaction.total_profit || transaction.total_keuntungan || 0,
            total_keuntungan: transaction.total_profit || transaction.total_keuntungan || 0,
            cashier_name: transaction.cashier_name || transaction.cashier || currentCashier.value?.username || 'Guest',
            cashier: transaction.cashier_name || transaction.cashier || currentCashier.value?.username || 'Guest',
            photo_url: item.photo_url,
            category_name: item.category_name || item.category,
            description: item.description || '',
            fid_admin: transaction.fid_admin,
            fid_produk: item.id,
            detail: transaction.detail,
            api_response: transaction.api_response,
            payment_method: transaction.payment_method,
            cash_amount: transaction.cash_amount,
            change_amount: transaction.change_amount,
            status: transaction.status
          })
        })
      } else {
        // Handle API format or other formats
        expandedTransactions.push({
          id: transaction.id || transaction.id_transaksi,
          id_transaksi: transaction.id_transaksi || transaction.id,
          transaction_date: transaction.transaction_date || transaction.created_at || transaction.tanggal_pembelian,
          created_at: transaction.created_at || transaction.transaction_date,
          product_name: transaction.product_name || transaction.name || 'Unknown Product',
          name: transaction.product_name || transaction.name || 'Unknown Product',
          product_price: transaction.product_price || transaction.price || 0,
          price: transaction.product_price || transaction.price || 0,
          quantity: transaction.quantity || 1,
          total_amount: transaction.total_amount || transaction.total_harga || transaction.total || 0,
          total_harga: transaction.total_amount || transaction.total_harga || transaction.total || 0,
          total: transaction.total_amount || transaction.total_harga || transaction.total || 0,
          total_profit: transaction.total_profit || transaction.total_keuntungan || 0,
          total_keuntungan: transaction.total_profit || transaction.total_keuntungan || 0,
          cashier_name: transaction.cashier_name || transaction.cashier || currentCashier.value?.username || 'Guest',
          cashier: transaction.cashier_name || transaction.cashier || currentCashier.value?.username || 'Guest',
          photo_url: transaction.product_photo_url || transaction.photo_url,
          category_name: transaction.category_name || transaction.category,
          description: transaction.description || '',
          fid_admin: transaction.fid_admin,
          fid_produk: transaction.fid_produk,
          detail: transaction.detail,
          api_response: transaction.api_response,
          payment_method: transaction.payment_method,
          cash_amount: transaction.cash_amount,
          change_amount: transaction.change_amount,
          status: transaction.status
        })
      }
    })

    console.log('📦 Expanded transactions:', expandedTransactions.length)

    // Group transactions by product and date to show quantities
    const groupedTransactions = []
    const transactionGroups = new Map()

    expandedTransactions.forEach(transaction => {
      const productName = transaction.product_name || transaction.name || 'Unknown Product'
      const transactionDate = transaction.transaction_date || transaction.created_at || new Date().toISOString()
      const totalAmount = transaction.total_amount || transaction.total_harga || transaction.total || 0

      const key = `${productName}_${transactionDate.split(' ')[0]}_${totalAmount}`

      if (transactionGroups.has(key)) {
        transactionGroups.get(key).quantity += transaction.quantity || 1
        transactionGroups.get(key).ids.push(transaction.id || transaction.id_transaksi)
      } else {
        transactionGroups.set(key, {
          ...transaction,
          product_name: productName,
          transaction_date: transactionDate,
          total_amount: totalAmount,
          quantity: transaction.quantity || 1,
          ids: [transaction.id || transaction.id_transaksi]
        })
      }
    })

    // Convert map to array
    transactions.value = Array.from(transactionGroups.values())

    calculateStats()
    console.log('✅ My transactions loaded:', transactions.value.length)
  } catch (error) {
    console.error('🚨 Error loading transactions:', error)
    transactions.value = []
  } finally {
    loading.value = false
  }
}

// Calculate stats berdasarkan transaksi kasir ini saja
const calculateStats = () => {
  const today = new Date().toDateString()

  const todayData = transactions.value.filter(transaction => {
    const transactionDate = new Date(transaction.transaction_date || transaction.created_at).toDateString()
    return transactionDate === today
  })

  // For today stats, sum up all transaction amounts
  stats.value.todayTransactions = todayData.length
  stats.value.todayRevenue = todayData.reduce((sum, transaction) => {
    const totalAmount = parseFloat(transaction.total_amount || transaction.total_harga || transaction.total || 0)
    return sum + (isNaN(totalAmount) ? 0 : totalAmount)
  }, 0)

  // For total stats, sum up all transactions
  stats.value.totalTransactions = transactions.value.length
  stats.value.totalRevenue = transactions.value.reduce((sum, transaction) => {
    const totalAmount = parseFloat(transaction.total_amount || transaction.total_harga || transaction.total || 0)
    return sum + (isNaN(totalAmount) ? 0 : totalAmount)
  }, 0)
}

// View transaction detail
const viewTransaction = async (transaction) => {
  try {
    console.log('🔍 Viewing transaction:', transaction.id || transaction.id_transaksi)

    // Try to get detailed data from API first
    try {
      const response = await $fetch(`${API_BASE_URL}/transactions/${transaction.id || transaction.id_transaksi}`, {
        method: 'GET',
        headers: {
          'Content-Type': 'application/json'
        }
      })

      if (response?.success) {
        selectedTransaction.value = response.data
        showDetailModal.value = true
        return
      }
    } catch (apiError) {
      console.log('📍 API detail not available, using local data')
    }

    // Fallback to transaction data (from localStorage or grouped data)
    // Normalize the data structure for the modal
    selectedTransaction.value = {
      id: transaction.id || transaction.id_transaksi,
      transaction_date: transaction.transaction_date || transaction.created_at,
      product_name: transaction.product_name || transaction.name,
      product_price: transaction.product_price || transaction.price,
      product_cost: transaction.product_cost || transaction.cost_price || 0,
      quantity: transaction.quantity || 1,
      total_amount: transaction.total_amount || transaction.total_harga || transaction.total,
      total_cost: transaction.total_cost || (transaction.cost_price * (transaction.quantity || 1)) || 0,
      total_profit: transaction.total_profit || transaction.total_keuntungan || 0,
      product_profit: transaction.product_profit || ((transaction.price || 0) - (transaction.cost_price || 0)) || 0,
      description: transaction.description || '',
      cashier_name: transaction.cashier_name || transaction.cashier || currentCashier.value?.username || 'Guest',
      product_photo_url: transaction.product_photo_url || transaction.photo_url
    }

    showDetailModal.value = true
  } catch (error) {
    console.error('🚨 Error viewing transaction:', error)
    selectedTransaction.value = transaction
    showDetailModal.value = true
  }
}

// Print receipt
const printReceipt = (transaction) => {
  // Pastikan ini hanya berjalan di client side
  if (process.client) {
    const transactionId = transaction.id || transaction.id_transaksi
    const transactionDate = transaction.transaction_date || transaction.created_at
    const cashierName = transaction.cashier_name || currentCashier.value?.username || 'System'
    
    // Get transaction details - handle both single product and multiple items formats
    let items = []
    if (transaction.items && Array.isArray(transaction.items) && transaction.items.length > 0) {
      items = transaction.items
    } else if (transaction.product_name) {
      // Single product transaction - convert to items array format
      items = [{
        product_name: transaction.product_name,
        quantity: transaction.quantity || 1,
        subtotal: transaction.total_amount || transaction.total_harga || transaction.total,
        is_preorder: transaction.is_preorder || false,
        availability: transaction.availability,
        stock: transaction.stock
      }]
    }
    
    const subtotal = transaction.subtotal || transaction.total_before_tax || items.reduce((sum, item) => sum + (item.subtotal || 0), 0)
    const taxAmount = transaction.tax_amount || 0
    const taxPercentage = transaction.tax_percentage || 0
    const discountAmount = transaction.discount_amount || 0
    const totalAmount = transaction.total_amount || transaction.total_harga || transaction.total || 0
    const paidAmount = transaction.paid_amount || transaction.bayar || totalAmount
    const changeAmount = transaction.change_amount || transaction.kembali || (paidAmount - totalAmount)
    
    // Check if this is a preorder transaction - check multiple indicators
    const hasPreOrder = transaction.is_preorder || items.some(item => 
      item.is_preorder || 
      item.availability === 'tidaktersedia' || 
      (item.stock !== undefined && item.stock <= 0) ||
      (item.product_name && item.product_name.toLowerCase().includes('preorder'))
    )
    const preOrderItems = items.filter(item => 
      item.is_preorder || 
      item.availability === 'tidaktersedia' || 
      (item.stock !== undefined && item.stock <= 0) ||
      (item.product_name && item.product_name.toLowerCase().includes('preorder'))
    )
    
    // Generate items HTML
    const itemsHtml = items.map(item => {
      const isItemPreorder = item.is_preorder || item.availability === 'tidaktersedia' || (item.stock !== undefined && item.stock <= 0) || (item.product_name && item.product_name.toLowerCase().includes('preorder'))
      const preorderTag = isItemPreorder ? '<br><span style="color: #d97706; font-size: 10px; font-weight: bold;">[PRE-ORDER]</span>' : ''
      return `
        <div style="display: flex; justify-content: space-between; padding: 5px 0; border-bottom: 1px solid #eee;">
          <div style="flex: 2;">
            <span>${item.product_name}</span>
            ${preorderTag}
          </div>
          <div style="flex: 1; text-align: center;">${item.quantity}</div>
          <div style="flex: 1; text-align: right;">Rp ${formatCurrency(item.subtotal)}</div>
        </div>
      `
    }).join('')
    
    // Generate pre-order warning HTML
    const preorderWarningHtml = hasPreOrder ? `
      <div style="background: #fef3c7; border: 1px solid #f59e0b; border-radius: 4px; padding: 10px; margin: 10px 0; font-size: 12px;">
        <p style="font-weight: bold; color: #92400e; margin: 0 0 5px 0;">📦 PRE-ORDER</p>
        <p style="color: #b45309; margin: 0;">Ada item pre-order dalam transaksi ini!</p>
        <p style="color: #a16207; margin: 5px 0 0 0;">Silakan ambil pada tanggal yang tertera</p>
      </div>
    ` : ''
    
    // Generate pre-order pickup details HTML
    const preorderPickupHtml = hasPreOrder ? `
      <div style="background: #fefce8; border: 1px solid #eab308; border-radius: 4px; padding: 10px; margin: 10px 0; font-size: 12px;">
        <p style="font-weight: bold; color: #854d0e; margin: 0 0 10px 0;">📅 Jadwal Pengambilan Pre-Order:</p>
        ${preOrderItems.map(item => `
          <div style="padding-bottom: 8px; margin-bottom: 8px; border-bottom: 1px solid #fde047;">
            <p style="font-weight: bold; color: #713f12; margin: 0 0 5px 0;">${item.product_name}</p>
            <p style="color: #a16207; margin: 0;">Estimasi: 7 Hari Kerja / 7 Hari Dapat Diambil</p>
          </div>
        `).join('')}
      </div>
    ` : ''
    
    const printWindow = window.open('', '_blank')
    const receiptContent = `
      <html>
        <head>
          <title>Struk #${transactionId}</title>
          <style>
            body {
              font-family: 'Courier New', monospace;
              margin: 20px;
              font-size: 14px;
              max-width: 300px;
            }
            .header {
              text-align: center;
              margin-bottom: 15px;
              border-bottom: 1px dashed #000;
              padding-bottom: 10px;
            }
            .transaction-info {
              margin-bottom: 15px;
              font-size: 13px;
            }
            .items-header {
              display: flex;
              font-weight: bold;
              border-bottom: 1px solid #000;
              padding-bottom: 5px;
              margin-bottom: 10px;
              font-size: 12px;
            }
            .footer {
              margin-top: 20px;
              text-align: center;
              font-size: 12px;
              border-top: 1px dashed #000;
              padding-top: 10px;
            }
            .summary {
              margin-top: 15px;
              border-top: 1px solid #000;
              padding-top: 10px;
            }
            .summary-row {
              display: flex;
              justify-content: space-between;
              padding: 3px 0;
            }
            .summary-total {
              font-weight: bold;
              font-size: 16px;
              border-top: 1px solid #000;
              padding-top: 10px;
              margin-top: 5px;
            }
          </style>
        </head>
        <body>
          <div class="header">
            <h2 style="margin: 0;">KASIR PRO</h2>
            <p style="margin: 5px 0; font-size: 12px;">Struk Pembayaran</p>
          </div>

          <div class="transaction-info">
            <div style="display: flex; justify-content: space-between;">
              <span>No. Transaksi:</span>
              <span style="font-family: monospace;">#${transactionId}</span>
            </div>
            <div style="display: flex; justify-content: space-between;">
              <span>Tanggal:</span>
              <span>${formatDate(transactionDate)}</span>
            </div>
            <div style="display: flex; justify-content: space-between;">
              <span>Kasir:</span>
              <span>${cashierName}</span>
            </div>
          </div>

          ${preorderWarningHtml}

          <div class="items-header">
            <div style="flex: 2;">Item</div>
            <div style="flex: 1; text-align: center;">Qty</div>
            <div style="flex: 1; text-align: right;">Subtotal</div>
          </div>

          <div class="items">
            ${itemsHtml}
          </div>

          ${preorderPickupHtml}

          <div class="summary">
            <div class="summary-row">
              <span>Subtotal:</span>
              <span>Rp ${formatCurrency(subtotal)}</span>
            </div>
            <div class="summary-row">
              <span>Pajak (${taxPercentage}%):</span>
              <span>Rp ${formatCurrency(taxAmount)}</span>
            </div>
            <div class="summary-row">
              <span>Diskon:</span>
              <span>- Rp ${formatCurrency(discountAmount)}</span>
            </div>
            <div class="summary-row summary-total">
              <span>Total:</span>
              <span>Rp ${formatCurrency(totalAmount)}</span>
            </div>
            <div class="summary-row">
              <span>Bayar:</span>
              <span>Rp ${formatCurrency(paidAmount)}</span>
            </div>
            <div class="summary-row">
              <span>Kembali:</span>
              <span>Rp ${formatCurrency(changeAmount)}</span>
            </div>
          </div>

          <div class="footer">
            <p style="margin: 5px 0;">Terima kasih atas kunjungan Anda</p>
            <p style="margin: 5px 0; font-size: 11px;">Barang yang sudah dibeli tidak dapat ditukar/dikembalikan</p>
          </div>
        </body>
      </html>
    `

    printWindow.document.write(receiptContent)
    printWindow.document.close()
    printWindow.print()
  }
}

// Delete transaction from localStorage
const deleteTransaction = async (transaction) => {
  if (!confirm('Apakah Anda yakin ingin menghapus transaksi ini? Tindakan ini tidak dapat dibatalkan.')) {
    return
  }

  try {
    const transactionId = transaction.id || transaction.id_transaksi
    console.log('🗑️ Deleting transaction:', transactionId)
    console.log('📋 Full transaction object:', transaction)

    // For expanded transactions (with _index suffix), find the base transaction
    let baseTransactionId = transactionId
    if (transactionId && String(transactionId).includes('_')) {
      baseTransactionId = String(transactionId).split('_')[0] // Remove the _index part
      console.log('🔍 Base transaction ID:', baseTransactionId)
    }

    // Debug: Show current localStorage content
    console.log('📦 Current localStorage transactions:', JSON.parse(localStorage.getItem('transactions') || '[]'))
    console.log('⏳ Current localStorage pending:', JSON.parse(localStorage.getItem('transactions_pending') || '[]'))

    // Remove from localStorage transactions
    const existingTransactions = JSON.parse(localStorage.getItem('transactions') || '[]')
    console.log('🔍 Looking for transaction in', existingTransactions.length, 'transactions')

    // Find transactions that match either the full ID or the base ID
    const filteredTransactions = existingTransactions.filter(t => {
      const tId = String(t.id || t.id_transaksi || '')
      const shouldKeep = tId !== String(transactionId) && tId !== String(baseTransactionId) && !tId.startsWith(String(baseTransactionId) + '_')
      if (!shouldKeep) {
        console.log('🗑️ Removing transaction:', tId, t)
      }
      return shouldKeep
    })

    console.log('📊 Filtered from', existingTransactions.length, 'to', filteredTransactions.length, 'transactions')

    if (filteredTransactions.length !== existingTransactions.length) {
      localStorage.setItem('transactions', JSON.stringify(filteredTransactions))
      console.log('✅ Transaction(s) deleted from localStorage')
    }

    // Also remove from pending transactions if it exists there
    const pendingTransactions = JSON.parse(localStorage.getItem('transactions_pending') || '[]')
    const filteredPending = pendingTransactions.filter(t => {
      const tId = String(t.id || t.id_transaksi || '')
      const shouldKeep = tId !== String(transactionId) && tId !== String(baseTransactionId) && !tId.startsWith(String(baseTransactionId) + '_')
      if (!shouldKeep) {
        console.log('🗑️ Removing pending transaction:', tId, t)
      }
      return shouldKeep
    })

    if (filteredPending.length !== pendingTransactions.length) {
      localStorage.setItem('transactions_pending', JSON.stringify(filteredPending))
      console.log('✅ Transaction(s) deleted from pending transactions')
    }

    // Try to delete from API if it's not a local-only transaction
    if (baseTransactionId && !baseTransactionId.toString().includes('.') && !isNaN(baseTransactionId)) {
      try {
        await $fetch(`${API_BASE_URL}/transactions/${baseTransactionId}`, {
          method: 'DELETE',
          headers: {
            'Content-Type': 'application/json'
          }
        })
        console.log('✅ Transaction deleted from API')
      } catch (apiError) {
        console.log('⚠️ Could not delete from API (might not exist or API unavailable)')
      }
    }

    // Reload transactions
    await loadTransactions()

    showToast('Transaksi berhasil dihapus', 'success')

  } catch (error) {
    console.error('🚨 Error deleting transaction:', error)
    showToast('Gagal menghapus transaksi', 'error')
  }
}

// Export to Excel - hanya transaksi kasir ini
const exportToExcel = () => {
  // Pastikan ini hanya berjalan di client side
  if (process.client) {
    const headers = ['ID Transaksi', 'Tanggal', 'Waktu', 'Produk', 'Jumlah', 'Harga Satuan', 'Total', 'Deskripsi']
    const csvData = []

    // Expand grouped transactions for export
    transactions.value.forEach(transaction => {
      const transactionId = transaction.id || transaction.id_transaksi
      const productName = transaction.product_name || transaction.name
      const productPrice = transaction.product_price || transaction.price
      const totalAmount = transaction.total_amount || transaction.total_harga || transaction.total
      const totalProfit = transaction.total_profit || transaction.total_keuntungan
      const transactionDate = transaction.transaction_date || transaction.created_at
      const quantity = transaction.quantity || 1

      for (let i = 0; i < quantity; i++) {
        csvData.push([
          transaction.ids && transaction.ids[i] ? transaction.ids[i] : transactionId, // Use individual IDs if available
          formatDate(transactionDate),
          productName,
          1, // Each row represents 1 unit
          productPrice,
          totalAmount / quantity, // Divide total by quantity for per-unit amount
          transaction.description || ''
        ])
      }
    })

    const csvContent = [headers, ...csvData]
      .map(row => row.map(field => `"${field}"`).join(','))
      .join('\n')

    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' })
    const url = URL.createObjectURL(blob)
    const link = document.createElement('a')
    link.href = url
    link.setAttribute('download', `transaksi-${currentCashier.value?.username}-${new Date().toISOString().split('T')[0]}.csv`)
    document.body.appendChild(link)
    link.click()
    document.body.removeChild(link)
    URL.revokeObjectURL(url)
  }
}

// Lifecycle
onMounted(async () => {
  console.log('📦 Transactions page mounted - My transactions only')

  // Register cleanup before any await
  if (process.client) {
    const refreshInterval = setInterval(() => {
      loadTransactions()
    }, 30000)

    // Cleanup interval on unmount
    onUnmounted(() => {
      clearInterval(refreshInterval)
    })
  }

  // Load transactions after registering lifecycle hooks
  await loadTransactions()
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

/* Line clamping utilities */
.line-clamp-1 {
  overflow: hidden;
  display: -webkit-box;
  -webkit-box-orient: vertical;
  -webkit-line-clamp: 1;
}

.line-clamp-2 {
  overflow: hidden;
  display: -webkit-box;
  -webkit-box-orient: vertical;
  -webkit-line-clamp: 2;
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

/* Premium custom scrollbar untuk modern design */
::-webkit-scrollbar {
  width: 8px;
}

::-webkit-scrollbar-track {
  background: rgba(34, 197, 94, 0.1);
  border-radius: 12px;
}

::-webkit-scrollbar-thumb {
  background: linear-gradient(135deg, rgba(34, 197, 94, 0.4), rgba(16, 185, 129, 0.4));
  border-radius: 12px;
  border: 2px solid rgba(255, 255, 255, 0.8);
}

::-webkit-scrollbar-thumb:hover {
  background: linear-gradient(135deg, rgba(34, 197, 94, 0.6), rgba(16, 185, 129, 0.6));
}

/* Enhanced smooth transitions for all interactive elements */
button, a {
  transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

/* Advanced hover effects with micro-animations */
button:hover:not(:disabled) {
  transform: translateY(-2px);
}

a:hover {
  transform: translateY(-2px);
}

/* Enhanced focus states */
input:focus, select:focus, textarea:focus {
  outline: 2px solid #10b981;
  outline-offset: 2px;
  box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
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
.glow-green {
  box-shadow: 0 0 20px rgba(34, 197, 94, 0.3);
}

.glow-green:hover {
  box-shadow: 0 0 30px rgba(34, 197, 94, 0.5);
}

.glow-red {
  box-shadow: 0 0 20px rgba(239, 68, 68, 0.3);
}

.glow-red:hover {
  box-shadow: 0 0 30px rgba(239, 68, 68, 0.5);
}

.glow-blue {
  box-shadow: 0 0 20px rgba(59, 130, 246, 0.3);
}

.glow-blue:hover {
  box-shadow: 0 0 30px rgba(59, 130, 246, 0.5);
}

/* Enhanced table row animations */
tbody tr {
  transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

tbody tr:hover {
  transform: translateX(4px);
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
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

/* Enhanced button interactions with advanced animations */
button:active {
  transform: scale(0.96);
  transition-duration: 100ms;
}

/* Advanced progress bar animations */
@keyframes progress-fill {
  from {
    width: 0%;
  }
  to {
    width: var(--progress-width);
  }
}

.progress-bar-fill {
  animation: progress-fill 1s ease-out;
}

/* Enhanced empty state styling */
.empty-state {
  background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 100%);
  border: 2px dashed rgba(34, 197, 94, 0.3);
  animation: gentle-pulse 3s ease-in-out infinite;
}

@keyframes gentle-pulse {
  0%, 100% {
    opacity: 0.8;
    transform: scale(1);
  }
  50% {
    opacity: 1;
    transform: scale(1.02);
  }
}

/* Enhanced card hover effects */
.card-hover {
  transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

.card-hover:hover {
  transform: translateY(-8px) scale(1.02);
  box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
}

/* Advanced shadow effects */
.shadow-3xl {
  box-shadow: 0 35px 60px -12px rgba(0, 0, 0, 0.25);
}

/* Enhanced loading animations */
@keyframes spin-enhanced {
  from {
    transform: rotate(0deg);
  }
  to {
    transform: rotate(360deg);
  }
}

.animate-spin-enhanced {
  animation: spin-enhanced 1s linear infinite;
}

/* Advanced toast animations */
.toast-enter-active, .toast-leave-active {
  transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

.toast-enter-from {
  opacity: 0;
  transform: translateX(100%) scale(0.9);
}

.toast-leave-to {
  opacity: 0;
  transform: translateX(100%) scale(0.9);
}

/* Enhanced focus ring for accessibility */
.focus-ring:focus {
  outline: 2px solid #10b981;
  outline-offset: 2px;
  box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
}

/* Advanced responsive design */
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

/* Enhanced print styles */
@media print {
  .no-print {
    display: none !important;
  }

  .print-break {
    page-break-before: always;
  }
}

/* Advanced loading states */
.loading {
  opacity: 0.7;
  pointer-events: none;
  filter: blur(1px);
}

/* Enhanced disabled states */
button:disabled {
  opacity: 0.6;
  cursor: not-allowed;
  filter: grayscale(50%);
  transform: none !important;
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

/* Enhanced badge animations */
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

/* Advanced tooltip styles */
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
  box-shadow: 0 10px 25px -5px rgba(16, 185, 129, 0.1), 0 10px 10px -5px rgba(16, 185, 129, 0.04);
}

/* Advanced notification styles */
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
</style>