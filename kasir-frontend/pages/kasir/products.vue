<template>
  <div class="min-h-screen bg-gradient-to-br from-green-50 to-white">
    <!-- Loading Screen -->
    <LoadingScreen
      :show="loading"
      title="Memuat Produk"
      message="Mengambil data produk dari server..."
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
                <h1 class="text-2xl font-bold bg-gradient-to-r from-green-800 to-green-600 bg-clip-text text-transparent">Produk</h1>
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
                class="relative px-4 py-2 rounded-xl text-sm font-medium bg-green-600 text-white shadow-lg shadow-green-500/25 transition-all duration-300 hover:shadow-green-500/40 hover:scale-105"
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
          
          <!-- Keranjang Link -->
          <div class="relative">
            <NuxtLink
              to="/kasir/cart"
              class="relative p-2 text-green-700 hover:text-green-900 hover:bg-green-50 rounded-xl transition-all duration-300"
            >
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
              </svg>
              <span
                v-if="cartStore.totalItems > 0"
                class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center"
              >
                {{ cartStore.totalItems }}
              </span>
            </NuxtLink>
          </div>
        </div>
      </div>
    </header>

    <!-- Barcode Scanner Indicator -->
    <div 
      v-if="isScanning"
      class="fixed top-20 left-1/2 transform -translate-x-1/2 z-50 animate-pulse"
    >
      <div class="bg-green-500 text-white px-6 py-3 rounded-2xl shadow-2xl flex items-center space-x-3">
        <div class="w-3 h-3 bg-white rounded-full animate-ping"></div>
        <span class="font-semibold">📦 Scanning Barcode...</span>
      </div>
    </div>

    <!-- Barcode Scanner Status -->
    <div class="fixed bottom-4 right-4 z-40">
      <div class="bg-white/90 backdrop-blur-xl rounded-2xl shadow-lg border border-green-200 px-4 py-3">
        <div class="flex items-center space-x-3">
          <div class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></div>
          <div class="text-sm">
            <p class="font-semibold text-green-900">Barcode Scanner</p>
            <p class="text-green-600 text-xs">Ready to scan</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Header Section -->
      <div class="mb-8">
        <div class="flex justify-between items-center">
          <div>
            <h1 class="text-3xl font-bold bg-gradient-to-r from-green-900 to-green-700 bg-clip-text text-transparent mb-2">
              Manajemen Produk
            </h1>
            <p class="text-green-600">Kelola semua produk dan inventaris toko</p>
          </div>
          <div class="flex space-x-3">
            <button 
              @click="generateBulkBarcodes"
              :disabled="selectedProducts.length === 0 || loading"
              class="bg-purple-600 text-white px-6 py-3 rounded-xl hover:bg-purple-700 transition-all duration-300 shadow-lg shadow-purple-500/25 hover:shadow-purple-500/40 hover:scale-105 flex items-center space-x-2 disabled:opacity-50 disabled:cursor-not-allowed"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path>
              </svg>
              <span>Generate Barcode</span>
            </button>
            <button 
              @click="showAddModal = true"
              class="bg-[#166534] text-white px-6 py-3 rounded-xl hover:bg-green-700 transition-all duration-300 shadow-lg shadow-[#166534]/25 hover:shadow-[#166534]/40 hover:scale-105 flex items-center space-x-2"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
              </svg>
              <span>Tambah Produk</span>
            </button>
          </div>
        </div>
      </div>

      <!-- Search and Filter Section -->
      <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl shadow-green-500/5 border border-green-100/50 p-6 mb-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
          <div class="md:col-span-2">
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
              </div>
              <input
                v-model="searchQuery"
                type="text"
                class="block w-full pl-10 pr-3 py-3 border border-green-200 rounded-xl focus:ring-2 focus:ring-[#166534] focus:border-transparent bg-white/50 backdrop-blur-sm"
                placeholder="Cari produk..."
              />
            </div>
          </div>
          <div>
            <select
              v-model="selectedCategory"
              class="block w-full px-3 py-3 border border-green-200 rounded-xl focus:ring-2 focus:ring-[#166534] focus:border-transparent bg-white/50 backdrop-blur-sm"
            >
              <option value="">Semua Kategori</option>
              <option v-for="category in categories" :key="category.id" :value="category.id">
                {{ category.name }}
              </option>
            </select>
          </div>
        </div>
      </div>

      <!-- Stats Cards -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <!-- Total Produk -->
        <div class="group bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl shadow-green-500/5 border border-green-100/50 p-6 hover:shadow-2xl hover:shadow-green-500/10 transition-all duration-500 hover:scale-105 hover:border-green-200/50">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <div class="w-14 h-14 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center shadow-lg shadow-green-500/25 group-hover:shadow-green-500/40 transition-all duration-300">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                </svg>
              </div>
            </div>
            <div class="ml-4 flex-1">
              <p class="text-sm font-medium text-green-600">Total Produk</p>
              <p class="text-2xl font-bold text-green-900">{{ stats.totalProducts }}</p>
              <div class="flex items-center space-x-2 mt-1">
                <div class="w-2 h-2 bg-green-400 rounded-full"></div>
                <p class="text-xs text-green-500">Semua produk</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Stok Tersedia -->
        <div class="group bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl shadow-green-500/5 border border-green-100/50 p-6 hover:shadow-2xl hover:shadow-green-500/10 transition-all duration-500 hover:scale-105 hover:border-green-200/50">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <div class="w-14 h-14 bg-gradient-to-br from-cyan-500 to-cyan-600 rounded-2xl flex items-center justify-center shadow-lg shadow-cyan-500/25 group-hover:shadow-cyan-500/40 transition-all duration-300">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
              </div>
            </div>
            <div class="ml-4 flex-1">
              <p class="text-sm font-medium text-cyan-600">Stok Tersedia</p>
              <p class="text-2xl font-bold text-green-900">{{ stats.availableStock }}</p>
              <div class="flex items-center space-x-2 mt-1">
                <div class="w-2 h-2 bg-green-400 rounded-full"></div>
                <p class="text-xs text-cyan-500">Total stok</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Stok Rendah -->
        <div class="group bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl shadow-green-500/5 border border-green-100/50 p-6 hover:shadow-2xl hover:shadow-green-500/10 transition-all duration-500 hover:scale-105 hover:border-green-200/50">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <div class="w-14 h-14 bg-gradient-to-br from-orange-500 to-orange-600 rounded-2xl flex items-center justify-center shadow-lg shadow-orange-500/25 group-hover:shadow-orange-500/40 transition-all duration-300">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.35 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                </svg>
              </div>
            </div>
            <div class="ml-4 flex-1">
              <p class="text-sm font-medium text-orange-600">Stok Rendah</p>
              <p class="text-2xl font-bold text-green-900">{{ stats.lowStock }}</p>
              <div class="flex items-center space-x-2 mt-1">
                <div class="w-2 h-2 bg-green-400 rounded-full"></div>
                <p class="text-xs text-orange-500">≤ 5 stok</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Pre-Order -->
        <div class="group bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl shadow-green-500/5 border border-green-100/50 p-6 hover:shadow-2xl hover:shadow-green-500/10 transition-all duration-500 hover:scale-105 hover:border-green-200/50">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <div class="w-14 h-14 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center shadow-lg shadow-purple-500/25 group-hover:shadow-purple-500/40 transition-all duration-300">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
              </div>
            </div>
            <div class="ml-4 flex-1">
              <p class="text-sm font-medium text-purple-600">Pre-Order</p>
              <p class="text-2xl font-bold text-green-900">{{ stats.preOrder }}</p>
              <div class="flex items-center space-x-2 mt-1">
                <div class="w-2 h-2 bg-green-400 rounded-full"></div>
                <p class="text-xs text-purple-500">Status pre-order</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Products Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-8">
        <div 
          v-for="product in filteredProducts" 
          :key="product.id"
          :data-product-id="product.id"
          class="group bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl shadow-green-500/5 border border-green-100/50 p-6 hover:shadow-2xl hover:shadow-green-500/10 transition-all duration-500 hover:scale-105 hover:border-green-200/50"
        >
          <!-- Product Selection Checkbox -->
          <div class="flex justify-between items-start mb-3">
            <input
              type="checkbox"
              :value="product.id"
              v-model="selectedProducts"
              class="w-4 h-4 text-[#166534] bg-green-100 border-green-300 rounded focus:ring-[#166534] focus:ring-2"
            />
            <div class="flex space-x-1">
              <button 
                @click="editProduct(product)"
                class="text-green-600 hover:text-green-900 p-1 rounded-lg hover:bg-green-50 transition-colors duration-200"
                title="Edit Produk"
              >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
              </button>
              <button 
                @click="deleteProduct(product.id)"
                class="text-red-600 hover:text-red-900 p-1 rounded-lg hover:bg-red-50 transition-colors duration-200"
                title="Hapus Produk"
              >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
              </button>
            </div>
          </div>

          <!-- Product Image -->
          <div class="relative mb-4">
            <div class="w-full h-48 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center shadow-lg shadow-green-500/25 group-hover:shadow-green-500/40 transition-all duration-300 overflow-hidden">
              <img 
                v-if="product.photo_url"
                :src="product.photo_url" 
                :alt="product.name"
                class="w-full h-full object-cover"
              >
              <svg v-else class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
              </svg>
            </div>
            <div class="absolute top-3 right-3">
              <span 
                v-if="product.is_pre_order"
                class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold border shadow-sm bg-purple-100 text-purple-800 border-purple-200"
              >
                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                PRE-ORDER
              </span>
              <span 
                v-else
                :class="[
                  'inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold border shadow-sm',
                  product.stock <= 5 ? 'bg-red-100 text-red-800 border-red-200' :
                  product.stock <= 10 ? 'bg-orange-100 text-orange-800 border-orange-200' :
                  'bg-green-100 text-green-800 border-green-200'
                ]"
              >
                {{ product.stock }} pcs
              </span>
            </div>
          </div>

          <!-- Product Info -->
          <div class="space-y-3">
            <div>
              <h3 class="text-lg font-semibold text-green-900 line-clamp-1">{{ product.name }}</h3>
              <p class="text-sm text-green-600 line-clamp-2">{{ product.description || 'Tidak ada deskripsi' }}</p>
              
              <!-- Barcode Info -->
              <div v-if="product.barcode" class="mt-2">
                <p class="text-xs text-purple-600 font-mono bg-purple-50 px-2 py-1 rounded-lg inline-block">
                  📊 {{ product.barcode }}
                </p>
              </div>

              <!-- Estimasi Info untuk Pre-Order -->
              <div v-if="product.is_pre_order" class="mt-2">
                <p class="text-xs text-purple-600 bg-purple-50 px-2 py-1 rounded-lg inline-block">
                  ⏱️ Estimasi: {{ getEstimateText(product.estimate) }}
                </p>
              </div>
            </div>
            
            <div class="flex justify-between items-center">
              <div>
                <p class="text-2xl font-bold text-green-900">Rp {{ formatCurrency(product.price) }}</p>
                <p class="text-sm text-green-600">{{ product.category_name || 'Tidak Diketahui' }}</p>
              </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex space-x-2">
              <button 
                @click="addToCart(product)"
                :disabled="!canAddToCart(product)"
                :class="[
                  'flex-1 px-4 py-2 rounded-xl font-medium transition-all duration-300',
                  !canAddToCart(product)
                    ? 'bg-gray-300 text-gray-500 cursor-not-allowed' 
                    : product.is_pre_order
                      ? 'bg-purple-600 text-white hover:bg-purple-700 hover:scale-105'
                      : 'bg-[#166534] text-white hover:bg-green-700 hover:scale-105'
                ]"
              >
                <span v-if="product.is_pre_order">Pre-Order</span>
                <span v-else-if="product.stock <= 0">Stok Habis</span>
                <span v-else>Tambah ke Keranjang</span>
              </button>

              <button 
                @click="generateBarcode(product)"
                class="px-3 py-2 bg-purple-600 text-white rounded-xl hover:bg-purple-700 transition-all duration-300 hover:scale-105"
                title="Generate Barcode"
              >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path>
                </svg>
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Empty State -->
      <div v-if="filteredProducts.length === 0" class="text-center py-12 border-2 border-dashed border-green-200 rounded-2xl bg-green-50/50">
        <svg class="w-16 h-16 text-green-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
        </svg>
        <h3 class="text-lg font-semibold text-green-900 mb-2">Tidak Ada Produk</h3>
        <p class="text-green-600 mb-4">Belum ada produk yang terdaftar</p>
        <button 
          @click="showAddModal = true"
          class="bg-[#166534] text-white px-6 py-2 rounded-xl hover:bg-green-700 transition-all duration-300 shadow-lg shadow-[#166534]/25 hover:shadow-[#166534]/40 hover:scale-105"
        >
          Tambah Produk Pertama
        </button>
      </div>
    </main>

    <!-- Barcode Modal -->
    <div v-if="showBarcodeModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
      <div class="bg-white rounded-3xl shadow-2xl w-full max-w-2xl">
        <div class="p-6 border-b border-green-100">
          <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold text-green-900">
              Barcode - {{ currentBarcode?.product_name }}
            </h2>
            <button 
              @click="showBarcodeModal = false"
              class="text-green-600 hover:text-green-900 p-2 rounded-lg hover:bg-green-50 transition-colors duration-200"
            >
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
              </svg>
            </button>
          </div>
        </div>
        
        <div class="p-8">
          <!-- Barcode Display Area -->
          <div class="bg-gradient-to-br from-gray-50 to-white rounded-2xl border-2 border-green-200 p-6 mb-6">
            <div class="flex justify-center">
              <div class="bg-white p-6 rounded-xl shadow-md">
                <canvas ref="barcodeCanvas" class="border-2 border-gray-300 rounded-lg"></canvas>
              </div>
            </div>
          </div>
          
          <!-- Instructions -->
          <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6 rounded-lg">
            <p class="text-green-900 font-semibold mb-1">Instruksi Penggunaan</p>
            <p class="text-green-700 text-sm">Arahkan barcode scanner ke kode di atas untuk memproses transaksi. Barcode ini bisa disimpan dan dicetak untuk label produk.</p>
          </div>
          
          <!-- Product Info -->
          <div class="grid grid-cols-2 gap-4 mb-6">
            <div class="bg-green-50 rounded-xl p-4">
              <p class="text-green-600 text-xs font-semibold mb-1">Nama Produk</p>
              <p class="text-green-900 font-bold">{{ currentBarcode?.product_name }}</p>
            </div>
            <div class="bg-green-50 rounded-xl p-4">
              <p class="text-green-600 text-xs font-semibold mb-1">Harga</p>
              <p class="text-green-900 font-bold">Rp {{ formatCurrency(currentBarcode?.price) }}</p>
            </div>
          </div>
          
          <!-- Action Buttons -->
          <div class="flex justify-end space-x-3">
            <button 
              @click="showBarcodeModal = false"
              class="px-6 py-2 border-2 border-green-200 text-green-700 rounded-xl hover:bg-green-50 transition-colors duration-200 font-semibold"
            >
              Tutup
            </button>
            <button 
              @click="downloadBarcode(currentBarcode)"
              class="px-6 py-2 bg-green-600 text-white rounded-xl hover:bg-green-700 transition-colors duration-200 font-semibold flex items-center space-x-2"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
              </svg>
              <span>Download</span>
            </button>
            <button 
              @click="printBarcode(currentBarcode)"
              class="px-6 py-2 bg-[#166534] text-white rounded-xl hover:bg-green-700 transition-colors duration-200 font-semibold flex items-center space-x-2"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2z"></path>
              </svg>
              <span>Print</span>
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Add/Edit Product Modal -->
    <div v-if="showAddModal || showEditModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
      <div class="bg-white rounded-3xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
        <div class="p-6 border-b border-green-100">
          <h2 class="text-xl font-semibold text-green-900">
            {{ showEditModal ? 'Edit Produk' : 'Tambah Produk Baru' }}
          </h2>
        </div>
        
        <form @submit.prevent="submitProduct" class="p-6 space-y-4">
          <!-- Preview Foto -->
          <div v-if="form.photo_url || imagePreview" class="flex justify-center">
            <div class="relative">
              <div class="w-32 h-32 bg-gray-100 rounded-2xl overflow-hidden border-2 border-dashed border-green-200">
                <img 
                  :src="imagePreview || form.photo_url" 
                  alt="Preview Foto Produk"
                  class="w-full h-full object-cover"
                >
              </div>
              <button 
                v-if="form.photo_url || imagePreview"
                type="button"
                @click="removePhoto"
                class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full p-1 hover:bg-red-600 transition-colors duration-200"
                title="Hapus Foto"
              >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
              </button>
            </div>
          </div>

          <!-- File Validation Message -->
          <div v-if="fileError" class="bg-red-50 border border-red-200 rounded-xl p-4">
            <div class="flex items-center space-x-2">
              <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
              <p class="text-red-700 text-sm">{{ fileError }}</p>
            </div>
          </div>

          <!-- Auto Pre-order Info -->
          <div v-if="showAutoPreOrderInfo" class="bg-purple-50 border border-purple-200 rounded-xl p-4">
            <div class="flex items-center space-x-3">
              <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
              </div>
              <div>
                <p class="text-purple-800 font-semibold">Status Pre-Order Aktif</p>
                <p class="text-purple-600 text-sm">Produk dengan stok > 0 dan ketersediaan "Tidak Tersedia" akan otomatis menjadi Pre-Order dan estimasi menjadi 7 Hari Kerja.</p>
              </div>
            </div>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Input Foto -->
            <div class="md:col-span-2">
              <label class="block text-sm font-medium text-green-900 mb-2">Foto Produk</label>
              <input 
                type="file"
                ref="fileInput"
                @change="handleFileUpload"
                accept="image/*"
                class="w-full px-4 py-2 border border-green-200 rounded-xl focus:ring-2 focus:ring-[#166534] focus:border-transparent file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100"
              >
              <p class="text-xs text-green-600 mt-1">Format: JPG, PNG, GIF (Maks. 2MB)</p>
              
              <!-- File Info -->
              <div v-if="selectedFile" class="mt-2 bg-green-50 rounded-lg p-3">
                <div class="flex items-center justify-between">
                  <div class="flex items-center space-x-3">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <div>
                      <p class="text-sm font-medium text-green-900">{{ selectedFile.name }}</p>
                      <p class="text-xs text-green-600">{{ formatFileSize(selectedFile.size) }}</p>
                    </div>
                  </div>
                  <button 
                    type="button"
                    @click="removePhoto"
                    class="text-red-600 hover:text-red-900 p-1 rounded-lg hover:bg-red-50 transition-colors duration-200"
                  >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                  </button>
                </div>
              </div>
            </div>
            
            <div>
              <label class="block text-sm font-medium text-green-900 mb-2">Nama Produk *</label>
              <input 
                v-model="form.name"
                type="text" 
                required
                class="w-full px-4 py-2 border border-green-200 rounded-xl focus:ring-2 focus:ring-[#166534] focus:border-transparent"
                placeholder="Masukkan nama produk"
              >
            </div>
            
            <div>
              <label class="block text-sm font-medium text-green-900 mb-2">Stok *</label>
              <input 
                v-model="form.stock"
                type="number" 
                required
                min="0"
                class="w-full px-4 py-2 border border-green-200 rounded-xl focus:ring-2 focus:ring-[#166534] focus:border-transparent"
                placeholder="Jumlah stok"
                @input="checkPreOrderStatus"
              >
            </div>
            
            <div>
              <label class="block text-sm font-medium text-green-900 mb-2">Modal (Rp) *</label>
              <input 
                v-model="form.cost_price"
                type="number" 
                required
                min="0"
                step="0.01"
                class="w-full px-4 py-2 border border-green-200 rounded-xl focus:ring-2 focus:ring-[#166534] focus:border-transparent"
                placeholder="Harga modal"
              >
            </div>
            
            <div>
              <label class="block text-sm font-medium text-green-900 mb-2">Harga Jual (Rp) *</label>
              <input 
                v-model="form.price"
                type="number" 
                required
                min="0"
                step="0.01"
                class="w-full px-4 py-2 border border-green-200 rounded-xl focus:ring-2 focus:ring-[#166534] focus:border-transparent"
                placeholder="Harga jual"
              >
            </div>
            
            <div>
              <label class="block text-sm font-medium text-green-900 mb-2">Kategori *</label>
              <select 
                v-model="form.category_id"
                required
                class="w-full px-4 py-2 border border-green-200 rounded-xl focus:ring-2 focus:ring-[#166534] focus:border-transparent"
              >
                <option value="">Pilih Kategori</option>
                <option v-for="category in categories" :key="category.id" :value="category.id">
                  {{ category.name }}
                </option>
              </select>
            </div>
            
            <div>
              <label class="block text-sm font-medium text-green-900 mb-2">Ketersediaan *</label>
              <select 
                v-model="form.availability"
                required
                class="w-full px-4 py-2 border border-green-200 rounded-xl focus:ring-2 focus:ring-[#166534] focus:border-transparent"
                @change="checkPreOrderStatus"
              >
                <option value="tersedia">Tersedia</option>
                <option value="tidaktersedia">Tidak Tersedia</option>
              </select>
              <p v-if="isPreOrderByRule" class="text-purple-600 text-xs mt-1">
                ⚡ Akan menjadi PRE-ORDER (estimasi 7 Hari Kerja) karena stok > 0 dan status Tidak Tersedia
              </p>
            </div>

            <div>
              <label class="block text-sm font-medium text-green-900 mb-2">Estimasi</label>
              <select 
                v-model="form.estimate"
                class="w-full px-4 py-2 border border-green-200 rounded-xl focus:ring-2 focus:ring-[#166534] focus:border-transparent"
                :disabled="isPreOrderByRule"
              >
                <option value="langsung_ambil">Langsung Ambil</option>
                <option value="7_hari_kerja">7 Hari Kerja</option>
              </select>
              <p v-if="isPreOrderByRule" class="text-purple-600 text-xs mt-1">
                ⏱️ Estimasi otomatis menjadi 7 Hari Kerja untuk Pre-Order
              </p>
            </div>
            
            <div class="md:col-span-2">
              <label class="block text-sm font-medium text-green-900 mb-2">Deskripsi</label>
              <textarea 
                v-model="form.description"
                rows="3"
                class="w-full px-4 py-2 border border-green-200 rounded-xl focus:ring-2 focus:ring-[#166534] focus:border-transparent"
                placeholder="Deskripsi produk (opsional)"
              ></textarea>
            </div>
          </div>

          <!-- Status Display -->
          <div class="bg-green-50 rounded-xl p-4">
            <h3 class="text-sm font-medium text-green-900 mb-2">Status Produk</h3>
            <div class="flex items-center space-x-4">
              <div class="flex items-center space-x-2">
                <div :class="['w-3 h-3 rounded-full', getStatusColor]"></div>
                <span class="text-sm font-medium text-green-900">{{ getStatusText }}</span>
              </div>
              <div v-if="isPreOrderByRule" class="text-xs text-purple-600">
                (Pre-Order: Stok > 0 & Tidak Tersedia)
              </div>
            </div>
          </div>

          <!-- Profit Calculation -->
          <div v-if="form.price && form.cost_price" class="bg-green-50 rounded-xl p-4">
            <h3 class="text-sm font-medium text-green-900 mb-2">Perhitungan Keuntungan</h3>
            <div class="grid grid-cols-2 gap-4 text-sm">
              <div>
                <span class="text-green-600">Harga Jual:</span>
                <p class="font-semibold text-green-900">Rp {{ formatCurrency(form.price) }}</p>
              </div>
              <div>
                <span class="text-green-600">Modal:</span>
                <p class="font-semibold text-green-900">Rp {{ formatCurrency(form.cost_price) }}</p>
              </div>
              <div class="col-span-2">
                <span class="text-green-600">Keuntungan per Unit:</span>
                <p class="font-semibold text-green-900">Rp {{ formatCurrency(form.price - form.cost_price) }}</p>
              </div>
            </div>
          </div>
          
          <div class="flex justify-end space-x-3 pt-4">
            <button 
              type="button"
              @click="closeModal"
              class="px-6 py-2 border border-green-200 text-green-700 rounded-xl hover:bg-green-50 transition-colors duration-200"
            >
              Batal
            </button>
            <button 
              type="submit"
              :disabled="loading"
              class="px-6 py-2 bg-[#166534] text-white rounded-xl hover:bg-green-700 transition-colors duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
            >
              <span v-if="loading">Menyimpan...</span>
              <span v-else>{{ showEditModal ? 'Update' : 'Simpan' }}</span>
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div v-if="showDeleteModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
      <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md">
        <div class="p-6 border-b border-green-100">
          <h2 class="text-xl font-semibold text-green-900">
            {{ productHasStock ? 'Konfirmasi Hapus Produk dengan Stok' : 'Konfirmasi Hapus Produk' }}
          </h2>
        </div>
        <div class="p-6">
          <!-- Warning untuk produk dengan stok -->
          <div v-if="productHasStock" class="bg-orange-50 border border-orange-200 rounded-xl p-4 mb-4">
            <div class="flex items-center space-x-3">
              <svg class="w-6 h-6 text-orange-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.35 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
              </svg>
              <div>
                <p class="text-orange-800 font-semibold">Peringatan!</p>
                <p class="text-orange-700 text-sm mt-1">
                  Produk ini masih memiliki <span class="font-bold">{{ productToDeleteStock }} stok</span>. 
                  Menghapus produk akan menghilangkan semua data stok dan tidak dapat dikembalikan.
                </p>
              </div>
            </div>
          </div>

          <p class="text-green-900 mb-4" :class="{'mt-4': productHasStock}">
            {{ 
              productHasStock 
                ? 'Apakah Anda yakin ingin menghapus produk ini? Stok yang tersedia akan hilang permanen.' 
                : 'Apakah Anda yakin ingin menghapus produk ini? Tindakan ini tidak dapat dibatalkan.'
            }}
          </p>

          <!-- Input konfirmasi untuk produk dengan stok -->
          <div v-if="productHasStock" class="mb-4">
            <label class="block text-sm font-medium text-green-900 mb-2">
              Ketik <span class="font-mono bg-red-100 text-red-800 px-2 py-1 rounded">HAPUS STOK</span> untuk konfirmasi:
            </label>
            <input
              v-model="deleteConfirmationText"
              type="text"
              class="w-full px-4 py-2 border border-green-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-transparent"
              placeholder="Ketik HAPUS STOK"
              @input="validateDeleteConfirmation"
            />
            <p v-if="deleteConfirmationError" class="text-red-600 text-sm mt-1">{{ deleteConfirmationError }}</p>
          </div>

          <div class="flex justify-end space-x-3">
            <button 
              @click="showDeleteModal = false"
              class="px-6 py-2 border border-green-200 text-green-700 rounded-xl hover:bg-green-50 transition-colors duration-200"
            >
              Batal
            </button>
            <button 
              @click="confirmDelete"
              :disabled="loading || (productHasStock && !isDeleteConfirmed)"
              :class="[
                'px-6 py-2 rounded-xl transition-colors duration-200 font-semibold',
                productHasStock 
                  ? 'bg-red-600 text-white hover:bg-red-700 disabled:bg-red-300 disabled:cursor-not-allowed'
                  : 'bg-red-600 text-white hover:bg-red-700 disabled:bg-red-300 disabled:cursor-not-allowed'
              ]"
            >
              <span v-if="loading">Menghapus...</span>
              <span v-else>
                {{ productHasStock ? 'Ya, Hapus Stok & Produk' : 'Ya, Hapus' }}
              </span>
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Alternative Delete Modal untuk produk dengan stok tinggi -->
    <div v-if="showAlternativeDeleteModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
      <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md">
        <div class="p-6 border-b border-red-100">
          <h2 class="text-xl font-semibold text-red-900 flex items-center space-x-2">
            <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.35 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
            </svg>
            <span>Stok Tinggi - Hapus Produk?</span>
          </h2>
        </div>
        <div class="p-6">
          <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-4">
            <div class="flex items-center space-x-3">
              <svg class="w-8 h-8 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
              <div>
                <p class="text-red-800 font-bold text-lg">⚠️ PERINGATAN STOK TINGGI</p>
                <p class="text-red-700 text-sm mt-1">
                  Produk <span class="font-bold">{{ productToDeleteName }}</span> memiliki 
                  <span class="font-bold text-red-800">{{ productToDeleteStock }} stok</span> yang akan hilang!
                </p>
              </div>
            </div>
          </div>

          <div class="space-y-3 mb-4">
            <div class="flex justify-between items-center p-3 bg-orange-50 rounded-lg">
              <span class="text-orange-800 font-medium">Nama Produk:</span>
              <span class="text-orange-900 font-semibold">{{ productToDeleteName }}</span>
            </div>
            <div class="flex justify-between items-center p-3 bg-red-50 rounded-lg">
              <span class="text-red-800 font-medium">Stok yang akan hilang:</span>
              <span class="text-red-900 font-bold text-lg">{{ productToDeleteStock }} unit</span>
            </div>
            <div class="flex justify-between items-center p-3 bg-yellow-50 rounded-lg">
              <span class="text-yellow-800 font-medium">Nilai Stok (perkiraan):</span>
              <span class="text-yellow-900 font-semibold">Rp {{ formatCurrency(productToDeleteValue) }}</span>
            </div>
          </div>

          <p class="text-gray-700 mb-4 text-sm">
            <strong>Rekomendasi:</strong> Sebaiknya jual atau pindahkan stok terlebih dahulu sebelum menghapus produk.
          </p>

          <!-- Opsi alternatif -->
          <div class="bg-green-50 border border-green-200 rounded-xl p-4 mb-4">
            <p class="text-green-800 font-semibold mb-2">Alternatif yang disarankan:</p>
            <div class="space-y-2">
              <button 
                @click="showStockManagementModal = true"
                class="w-full text-left p-2 bg-white rounded-lg hover:bg-green-100 transition-colors duration-200"
              >
                <span class="text-green-700 font-medium">📦 Kelola Stok</span>
                <span class="text-green-600 text-sm block">Kurangi stok secara bertahap</span>
              </button>
              <button 
                @click="markProductUnavailable"
                class="w-full text-left p-2 bg-white rounded-lg hover:bg-green-100 transition-colors duration-200"
              >
                <span class="text-green-700 font-medium">🚫 Tandai Tidak Tersedia</span>
                <span class="text-green-600 text-sm block">Sembunyikan produk tanpa menghapus</span>
              </button>
            </div>
          </div>

          <!-- Konfirmasi penghapusan -->
          <div class="border-t border-gray-200 pt-4">
            <label class="block text-sm font-medium text-red-900 mb-2">
              Untuk menghapus, ketik: <span class="font-mono bg-red-100 text-red-800 px-2 py-1 rounded">HAPUS {{ productToDeleteStock }} STOK</span>
            </label>
            <input
              v-model="alternativeDeleteConfirmation"
              type="text"
              class="w-full px-4 py-2 border border-red-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-transparent mb-2"
              :placeholder="`Ketik HAPUS ${productToDeleteStock} STOK`"
            />
            <p class="text-red-600 text-sm mb-4">
              Tindakan ini akan menghapus <strong>{{ productToDeleteStock }} stok</strong> secara permanen.
            </p>

            <div class="flex justify-end space-x-3">
              <button 
                @click="showAlternativeDeleteModal = false"
                class="px-6 py-2 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition-colors duration-200"
              >
                Batalkan
              </button>
              <button 
                @click="forceDeleteProduct"
                :disabled="alternativeDeleteConfirmation !== `HAPUS ${productToDeleteStock} STOK`"
                class="px-6 py-2 bg-red-600 text-white rounded-xl hover:bg-red-700 transition-colors duration-200 disabled:bg-red-300 disabled:cursor-not-allowed font-semibold"
              >
                Hapus Permanen
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Stock Management Modal -->
    <div v-if="showStockManagementModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
      <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md">
        <div class="p-6 border-b border-green-100">
          <h2 class="text-xl font-semibold text-green-900">Kelola Stok Produk</h2>
        </div>
        <div class="p-6">
          <div class="bg-green-50 rounded-xl p-4 mb-4">
            <p class="text-green-800 font-semibold">{{ productToDeleteName }}</p>
            <p class="text-green-600">Stok saat ini: <span class="font-bold">{{ productToDeleteStock }} unit</span></p>
          </div>

          <div class="space-y-4">
            <div>
              <label class="block text-sm font-medium text-green-900 mb-2">Kurangi Stok Menjadi:</label>
              <input
                v-model="newStockAmount"
                type="number"
                :max="productToDeleteStock"
                min="0"
                class="w-full px-4 py-2 border border-green-200 rounded-xl focus:ring-2 focus:ring-[#166534] focus:border-transparent"
                placeholder="Masukkan jumlah stok baru"
              />
              <p class="text-green-600 text-xs mt-1">
                Stok akan dikurangi dari {{ productToDeleteStock }} menjadi {{ newStockAmount || 0 }}
              </p>
            </div>

            <div class="flex justify-between text-sm">
              <span>Stok saat ini:</span>
              <span class="font-semibold">{{ productToDeleteStock }}</span>
            </div>
            <div class="flex justify-between text-sm">
              <span>Stok setelah perubahan:</span>
              <span class="font-semibold" :class="newStockAmount >= 0 ? 'text-green-600' : 'text-red-600'">
                {{ newStockAmount || 0 }}
              </span>
            </div>
            <div class="flex justify-between text-sm font-bold">
              <span>Pengurangan:</span>
              <span class="text-red-600">-{{ (productToDeleteStock - (newStockAmount || 0)) }}</span>
            </div>
          </div>

          <div class="flex justify-end space-x-3 mt-6">
            <button 
              @click="showStockManagementModal = false"
              class="px-6 py-2 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition-colors duration-200"
            >
              Batal
            </button>
            <button 
              @click="updateProductStock"
              :disabled="!newStockAmount || newStockAmount < 0 || newStockAmount > productToDeleteStock"
              class="px-6 py-2 bg-[#166534] text-white rounded-xl hover:bg-green-700 transition-colors duration-200 disabled:bg-green-300 disabled:cursor-not-allowed"
            >
              Update Stok
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Duplicate Product Warning Modal -->
    <div v-if="showDuplicateWarning" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
      <div class="bg-white rounded-3xl shadow-2xl w-full max-w-2xl">
        <div class="p-6 border-b border-orange-100">
          <div class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-orange-100 rounded-xl flex items-center justify-center">
              <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.35 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
              </svg>
            </div>
            <div>
              <h2 class="text-xl font-semibold text-orange-900">Produk Duplikat Ditemukan</h2>
              <p class="text-orange-600 text-sm">Produk dengan nama serupa sudah ada dalam sistem</p>
            </div>
          </div>
        </div>
        
        <div class="p-6">
          <!-- Warning Message -->
          <div class="bg-orange-50 border border-orange-200 rounded-xl p-4 mb-6">
            <div class="flex items-start space-x-3">
              <svg class="w-5 h-5 text-orange-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
              <div>
                <p class="text-orange-800 font-semibold">{{ duplicateWarning }}</p>
                <p class="text-orange-700 text-sm mt-1">
                  Pastikan produk yang akan ditambahkan benar-benar berbeda dari produk yang sudah ada.
                </p>
              </div>
            </div>
          </div>

          <!-- List Produk Duplikat -->
          <div class="mb-6">
            <h3 class="text-lg font-semibold text-green-900 mb-3">Produk dengan Nama Serupa:</h3>
            <div class="space-y-3 max-h-60 overflow-y-auto duplicate-list">
              <div 
                v-for="product in duplicateProducts" 
                :key="product.id"
                class="bg-green-50 rounded-xl p-4 border border-green-200 hover:bg-green-100 transition-colors duration-200 cursor-pointer duplicate-product-item"
                @click="editDuplicateProduct(product)"
              >
                <div class="flex justify-between items-start">
                  <div class="flex-1">
                    <h4 class="font-semibold text-green-900">{{ product.name }}</h4>
                    <div class="grid grid-cols-2 gap-2 mt-2 text-sm">
                      <div>
                        <span class="text-green-600">Kategori:</span>
                        <p class="text-green-900 font-medium">{{ product.category_name || 'Tidak Diketahui' }}</p>
                      </div>
                      <div>
                        <span class="text-green-600">Harga:</span>
                        <p class="text-green-900 font-medium">Rp {{ formatCurrency(product.price) }}</p>
                      </div>
                      <div>
                        <span class="text-green-600">Stok:</span>
                        <p class="text-green-900 font-medium">{{ product.stock }} pcs</p>
                      </div>
                      <div>
                        <span class="text-green-600">Status:</span>
                        <p class="text-green-900 font-medium capitalize">{{ product.availability }}</p>
                      </div>
                    </div>
                  </div>
                  <button 
                    class="text-green-600 hover:text-green-900 p-2 rounded-lg hover:bg-green-200 transition-colors duration-200"
                    title="Edit Produk"
                  >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                  </button>
                </div>
                <p class="text-xs text-green-500 mt-2">Klik untuk mengedit produk ini</p>
              </div>
            </div>
          </div>

          <!-- Comparison Info -->
          <div class="bg-green-50 border border-green-200 rounded-xl p-4 mb-6">
            <h4 class="text-green-900 font-semibold mb-2">Perbandingan Produk:</h4>
            <div class="grid grid-cols-2 gap-4 text-sm">
              <div>
                <p class="text-green-700 font-medium">Produk Baru:</p>
                <p class="text-green-900">{{ form.name }}</p>
                <p class="text-green-600">Kategori: {{ getCategoryName(form.category_id) }}</p>
                <p class="text-green-600">Harga: Rp {{ formatCurrency(form.price) }}</p>
              </div>
              <div>
                <p class="text-green-700 font-medium">Produk Existing:</p>
                <p class="text-green-900">{{ duplicateProducts[0]?.name }}</p>
                <p class="text-green-600">Kategori: {{ duplicateProducts[0]?.category_name }}</p>
                <p class="text-green-600">Harga: Rp {{ formatCurrency(duplicateProducts[0]?.price) }}</p>
              </div>
            </div>
          </div>

          <!-- Action Buttons -->
          <div class="flex justify-between space-x-3">
            <button 
              @click="showDuplicateWarning = false"
              class="px-6 py-2 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition-colors duration-200 font-semibold"
            >
              Batalkan & Edit Nama
            </button>
            <div class="flex space-x-3">
              <button 
                @click="showDuplicateWarning = false"
                class="px-6 py-2 border border-orange-200 text-orange-700 rounded-xl hover:bg-orange-50 transition-colors duration-200 font-semibold"
              >
                Ubah Nama Produk
              </button>
              <button 
                @click="forceSaveProduct"
                class="px-6 py-2 bg-[#166534] text-white rounded-xl hover:bg-green-700 transition-colors duration-200 font-semibold"
              >
                Simpan sebagai Produk Baru
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
// Components
import LoadingScreen from '~/components/LoadingScreen.vue'

// Composables
const { user } = useAuth()

// Reactive state
const showAddModal = ref(false)
const showEditModal = ref(false)
const showDeleteModal = ref(false)
const showBarcodeModal = ref(false)
const searchQuery = ref('')
const selectedCategory = ref('')
const selectedProducts = ref([])
const loading = ref(false)
const imagePreview = ref(null)
const selectedFile = ref(null)
const fileInput = ref(null)
const productToDelete = ref(null)
const currentBarcode = ref(null)
const barcodeCanvas = ref(null)

// Duplicate detection state
const duplicateWarning = ref('')
const showDuplicateWarning = ref(false)
const duplicateProducts = ref([])

// Barcode scanner state
const barcodeBuffer = ref('')
const barcodeTimer = ref(null)
const isScanning = ref(false)
const lastScanTime = ref(0)

// Cart store
const cartStore = useCart()

// Data state
const products = ref([])
const categories = ref([])
const stats = ref({
  totalProducts: 0,
  availableStock: 0,
  lowStock: 0,
  unavailable: 0,
  preOrder: 0
})

// Form state
const form = ref({
  id: null,
  name: '',
  description: '',
  price: 0,
  stock: 0,
  cost_price: 0,
  profit: 0,
  category_id: '',
  availability: 'tersedia',
  estimate: 'langsung_ambil',
  photo_url: null
})

// File validation state
const fileError = ref('')

// Delete confirmation state
const productToDeleteStock = ref(0)
const productToDeleteName = ref('')
const productToDeleteValue = ref(0)
const deleteConfirmationText = ref('')
const alternativeDeleteConfirmation = ref('')
const deleteConfirmationError = ref('')
const isDeleteConfirmed = ref(false)
const showAlternativeDeleteModal = ref(false)
const showStockManagementModal = ref(false)
const newStockAmount = ref(0)

// Pre-order state
const showAutoPreOrderInfo = ref(false)

// Constants
const API_BASE_URL = 'http://127.0.0.1:8000/api'

// Status constants
const PRODUCT_STATUS = {
  AVAILABLE: 'tersedia',
  UNAVAILABLE: 'tidaktersedia'
}

const ESTIMATE = {
  INSTANT: 'langsung_ambil',
  SEVEN_DAYS: '7_hari_kerja'
}

// Computed properties
const filteredProducts = computed(() => {
  let filtered = products.value

  if (searchQuery.value) {
    filtered = filtered.filter(product => 
      product.name.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
      product.description?.toLowerCase().includes(searchQuery.value.toLowerCase())
    )
  }

  if (selectedCategory.value) {
    filtered = filtered.filter(product => product.category_id == selectedCategory.value)
  }

  return filtered
})

const productHasStock = computed(() => {
  return productToDeleteStock.value > 0
})

// Pre-order computed properties
const isPreOrderByRule = computed(() => {
  const stock = parseInt(form.value.stock) || 0
  const availability = form.value.availability
  return stock > 0 && availability === PRODUCT_STATUS.UNAVAILABLE
})

const getStatusColor = computed(() => {
  if (isPreOrderByRule.value) return 'bg-purple-500'
  if (form.value.availability === PRODUCT_STATUS.UNAVAILABLE) return 'bg-red-500'
  if (parseInt(form.value.stock) <= 0) return 'bg-gray-500'
  return 'bg-green-500'
})

const getStatusText = computed(() => {
  if (isPreOrderByRule.value) return 'Pre-Order'
  if (form.value.availability === PRODUCT_STATUS.UNAVAILABLE) return 'Tidak Tersedia'
  if (parseInt(form.value.stock) <= 0) return 'Stok Habis'
  return 'Tersedia'
})

// ==================== CART FUNCTIONS ====================

// Check if product can be added to cart
const canAddToCart = (product) => {
  // Pre-order products can always be added to cart (they have stock > 0 but marked as unavailable)
  if (product.is_pre_order) return true
  
  // Regular products need stock > 0 and availability = 'tersedia'
  return product.stock > 0 && product.availability === PRODUCT_STATUS.AVAILABLE
}

// Add product to cart
const addToCart = (product) => {
  try {
    if (!canAddToCart(product)) {
      if (product.is_pre_order) {
        showToast(`${product.name} - Pre-order (estimasi 7 hari)`, 'info')
      } else if (product.stock <= 0) {
        showToast(`${product.name} - Stok habis!`, 'error')
      } else if (product.availability !== PRODUCT_STATUS.AVAILABLE) {
        showToast(`${product.name} - Tidak tersedia!`, 'error')
      }
      return
    }

    // Add pre-order flag to product
    const cartProduct = {
      ...product,
      is_pre_order: product.is_pre_order || false
    }

    cartStore.addItem(cartProduct)
    
    if (product.is_pre_order) {
      showToast(`✓ ${product.name} (Pre-order) ditambahkan ke keranjang`, 'success')
    } else {
      showToast(`✓ ${product.name} ditambahkan ke keranjang`, 'success')
    }
    
    highlightProduct(product.id)
  } catch (error) {
    console.error('❌ Error adding product to cart:', error)
    showToast(error.message || 'Gagal menambahkan produk ke keranjang', 'error')
  }
}

// ==================== UTILITY FUNCTIONS ====================

const formatCurrency = (amount) => {
  if (!amount && amount !== 0) return '0'
  return new Intl.NumberFormat('id-ID').format(amount)
}

const formatFileSize = (bytes) => {
  if (bytes === 0) return '0 Bytes'
  const k = 1024
  const sizes = ['Bytes', 'KB', 'MB', 'GB']
  const i = Math.floor(Math.log(bytes) / Math.log(k))
  return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i]
}

const getEstimateText = (estimate) => {
  if (estimate === ESTIMATE.SEVEN_DAYS) return '7 Hari Kerja'
  return 'Langsung Ambil'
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
    'bg-green-500 text-white'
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

// Helper function untuk mendapatkan nama kategori
const getCategoryName = (categoryId) => {
  const category = categories.value.find(cat => cat.id == categoryId)
  return category ? category.name : 'Tidak Diketahui'
}

// ==================== PRE-ORDER FUNCTIONS ====================

// Check and update pre-order status
const checkPreOrderStatus = () => {
  const stock = parseInt(form.value.stock) || 0
  const availability = form.value.availability
  
  // Show auto pre-order info
  showAutoPreOrderInfo.value = stock > 0 && availability === PRODUCT_STATUS.UNAVAILABLE
  
  // Auto-set estimate to 7 days for pre-order
  if (showAutoPreOrderInfo.value) {
    form.value.estimate = ESTIMATE.SEVEN_DAYS
  }
}

// ==================== DUPLICATE DETECTION FUNCTIONS ====================

// Fungsi untuk cek duplikasi nama produk
const checkDuplicateProductName = async () => {
  const productName = form.value.name.trim().toLowerCase()
  
  // Cari produk dengan nama yang sama (case insensitive)
  const duplicates = products.value.filter(product => {
    // Skip produk yang sedang diedit
    if (showEditModal.value && product.id === form.value.id) {
      return false
    }
    
    const existingName = product.name.trim().toLowerCase()
    return existingName === productName
  })

  if (duplicates.length > 0) {
    const duplicateNames = duplicates.map(p => p.name).join(', ')
    
    return {
      hasDuplicates: true,
      duplicates: duplicates,
      message: `Produk dengan nama "${form.value.name}" sudah ada dalam database.`
    }
  }

  return {
    hasDuplicates: false,
    duplicates: [],
    message: ''
  }
}

// Fungsi untuk memaksa penyimpanan meskipun ada duplikasi
const forceSaveProduct = async () => {
  showDuplicateWarning.value = false
  duplicateWarning.value = ''
  await proceedWithProductSubmission()
}

// Fungsi untuk mengedit produk yang duplikat
const editDuplicateProduct = (product) => {
  showDuplicateWarning.value = false
  duplicateWarning.value = ''
  editProduct(product)
}

// ==================== FILE VALIDATION FUNCTIONS ====================

// Enhanced file upload handler dengan validasi duplikat
const handleFileUpload = (event) => {
  const file = event.target.files[0]
  fileError.value = '' // Reset error
  
  if (!file) {
    resetFileInput()
    return
  }

  // Validasi tipe file
  if (!file.type.startsWith('image/')) {
    fileError.value = 'File harus berupa gambar (JPG, PNG, GIF)'
    resetFileInput()
    return
  }

  // Validasi ukuran file (max 2MB)
  if (file.size > 2 * 1024 * 1024) {
    fileError.value = 'Ukuran file maksimal 2MB'
    resetFileInput()
    return
  }

  // Validasi ekstensi file
  const allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp']
  const fileExtension = file.name.split('.').pop().toLowerCase()
  if (!allowedExtensions.includes(fileExtension)) {
    fileError.value = 'Format file tidak didukung. Gunakan JPG, PNG, atau GIF'
    resetFileInput()
    return
  }

  // Validasi duplikat file - cek berdasarkan nama dan size
  const isDuplicate = checkDuplicateFile(file)
  if (isDuplicate) {
    fileError.value = 'File dengan nama dan ukuran yang sama sudah digunakan oleh produk lain'
    resetFileInput()
    return
  }

  // Jika semua validasi passed
  selectedFile.value = file
  
  const reader = new FileReader()
  reader.onload = (e) => {
    imagePreview.value = e.target.result
  }
  reader.onerror = () => {
    fileError.value = 'Gagal membaca file'
    resetFileInput()
  }
  reader.readAsDataURL(file)
}

// Fungsi untuk cek duplikat file
const checkDuplicateFile = (file) => {
  // Cek di produk yang sudah ada (untuk edit mode)
  if (showEditModal.value && form.value.id) {
    const currentProduct = products.value.find(p => p.id === form.value.id)
    if (currentProduct && currentProduct.image) {
      // Jika file yang diupload sama dengan yang sudah ada, anggap bukan duplikat
      const existingFileName = currentProduct.image.split('/').pop()
      if (file.name === existingFileName) {
        return false
      }
    }
  }

  // Cek di semua produk untuk nama file yang sama
  const duplicateProduct = products.value.find(product => {
    if (!product.image) return false
    
    const productFileName = product.image.split('/').pop()
    return productFileName === file.name
  })

  return !!duplicateProduct
}

// Enhanced submit product dengan validasi duplikasi nama
const submitProduct = async () => {
  try {
    loading.value = true
    fileError.value = ''
    duplicateWarning.value = ''
    showDuplicateWarning.value = false
    
    // Validasi form dasar
    if (!form.value.name || !form.value.category_id) {
      showToast('Nama produk dan kategori harus diisi', 'error')
      loading.value = false
      return
    }

    // Cek pre-order status dan set estimate
    checkPreOrderStatus()

    // Cek duplikasi nama produk
    const duplicateCheck = await checkDuplicateProductName()
    
    if (duplicateCheck.hasDuplicates) {
      // Tampilkan warning duplikasi
      duplicateProducts.value = duplicateCheck.duplicates
      duplicateWarning.value = duplicateCheck.message
      showDuplicateWarning.value = true
      loading.value = false
      return
    }

    // Validasi file jika ada file baru
    if (selectedFile.value) {
      const isDuplicate = checkDuplicateFile(selectedFile.value)
      if (isDuplicate) {
        fileError.value = 'File dengan nama dan ukuran yang sama sudah digunakan oleh produk lain'
        loading.value = false
        return
      }
    }

    // Lanjutkan dengan proses penyimpanan...
    await proceedWithProductSubmission()

  } catch (error) {
    console.error('🚨 Error submitting product:', error)
    showToast('Terjadi kesalahan saat menyimpan produk', 'error')
    loading.value = false
  }
}

// Fungsi untuk melanjutkan penyimpanan setelah konfirmasi
const proceedWithProductSubmission = async () => {
  const profit = parseFloat(form.value.price) - parseFloat(form.value.cost_price)
  const formData = new FormData()
  
  // Tambah field dasar
  formData.append('name', form.value.name)
  formData.append('description', form.value.description || '')
  formData.append('price', form.value.price)
  formData.append('stock', form.value.stock)
  formData.append('cost_price', form.value.cost_price)
  formData.append('profit', profit)
  formData.append('category_id', form.value.category_id)
  formData.append('availability', form.value.availability)
  formData.append('estimate', form.value.estimate)

  // Tambah file jika ada
  if (selectedFile.value) {
    formData.append('image', selectedFile.value)
  }

  let response

  try {
    if (showEditModal.value) {
      // Untuk edit, gunakan PUT
      response = await $fetch(`${API_BASE_URL}/products/${form.value.id}`, {
        method: 'POST',
        body: formData,
        params: {
          _method: 'PUT'
        },
        headers: {
          'Accept': 'application/json'
        }
      })
    } else {
      // Untuk tambah, gunakan POST
      response = await $fetch(`${API_BASE_URL}/products`, {
        method: 'POST',
        body: formData,
        headers: {
          'Accept': 'application/json'
        }
      })
    }

    if (response?.success) {
      await loadProducts()
      closeModal()
      showToast(showEditModal.value ? 'Produk berhasil diupdate' : 'Produk berhasil dibuat', 'success')
    } else {
      if (response?.errors?.image) {
        fileError.value = response.errors.image[0]
      } else {
        showToast(response?.message || `Gagal ${showEditModal.value ? 'mengupdate' : 'membuat'} produk`, 'error')
      }
    }
  } catch (error) {
    console.error('🚨 Error in product submission:', error)
    
    if (error.status === 422) {
      const errors = error.data?.errors
      if (errors?.image) {
        fileError.value = errors.image[0]
      } else {
        showToast('Data yang dimasukkan tidak valid', 'error')
      }
    } else if (error.status === 413) {
      fileError.value = 'File terlalu besar. Maksimal 2MB'
    } else {
      showToast('Terjadi kesalahan saat menyimpan produk', 'error')
    }
  } finally {
    loading.value = false
  }
}

// Enhanced edit product function
const editProduct = (product) => {
  form.value = { 
    id: product.id,
    name: product.name,
    description: product.description,
    price: product.price,
    stock: product.stock,
    cost_price: product.cost_price,
    profit: product.profit,
    category_id: product.category_id ? product.category_id.toString() : '',
    availability: product.availability,
    estimate: product.estimate,
    photo_url: product.photo_url
  }
  
  selectedFile.value = null
  imagePreview.value = null
  fileError.value = ''
  showEditModal.value = true
  
  // Check pre-order status
  checkPreOrderStatus()
  
  // Reset file input
  resetFileInput()
}

// Enhanced close modal
const closeModal = () => {
  showAddModal.value = false
  showEditModal.value = false
  showDeleteModal.value = false
  showAlternativeDeleteModal.value = false
  showStockManagementModal.value = false
  showBarcodeModal.value = false
  showDuplicateWarning.value = false // Reset duplikasi warning
  showAutoPreOrderInfo.value = false // Reset pre-order info
  productToDelete.value = null
  fileError.value = ''
  duplicateWarning.value = '' // Reset pesan duplikasi
  duplicateProducts.value = [] // Reset list duplikasi
  resetForm()
  
  // Reset delete confirmation fields
  deleteConfirmationText.value = ''
  alternativeDeleteConfirmation.value = ''
  deleteConfirmationError.value = ''
  isDeleteConfirmed.value = false
  newStockAmount.value = 0
}

// Enhanced reset form
const resetForm = () => {
  form.value = {
    id: null,
    name: '',
    description: '',
    price: 0,
    stock: 0,
    cost_price: 0,
    profit: 0,
    category_id: '',
    availability: 'tersedia',
    estimate: 'langsung_ambil',
    photo_url: null
  }
  selectedFile.value = null
  imagePreview.value = null
  fileError.value = ''
  resetFileInput()
}

// Enhanced remove photo
const removePhoto = () => {
  selectedFile.value = null
  imagePreview.value = null
  form.value.photo_url = null
  fileError.value = ''
  resetFileInput()
}

// Enhanced reset file input
const resetFileInput = () => {
  if (fileInput.value) {
    fileInput.value.value = ''
  }
}

// ==================== DELETE PRODUCT FUNCTIONS ====================

// Enhanced delete product function
const deleteProduct = (productId) => {
  const product = products.value.find(p => p.id === productId)
  if (!product) return

  productToDelete.value = productId
  productToDeleteStock.value = product.stock || 0
  productToDeleteName.value = product.name
  productToDeleteValue.value = (product.price || 0) * (product.stock || 0)
  
  // Reset confirmation fields
  deleteConfirmationText.value = ''
  alternativeDeleteConfirmation.value = ''
  deleteConfirmationError.value = ''
  isDeleteConfirmed.value = false
  newStockAmount.value = 0

  // Tampilkan modal yang berbeda berdasarkan jumlah stok
  if (productToDeleteStock.value > 10) {
    // Untuk stok tinggi, tampilkan modal khusus
    showAlternativeDeleteModal.value = true
  } else if (productToDeleteStock.value > 0) {
    // Untuk stok rendah-moderate, tampilkan modal dengan warning
    showDeleteModal.value = true
  } else {
    // Untuk produk tanpa stok, langsung tampilkan modal biasa
    showDeleteModal.value = true
  }
}

// Validasi konfirmasi penghapusan
const validateDeleteConfirmation = () => {
  if (productHasStock.value) {
    if (deleteConfirmationText.value === 'HAPUS STOK') {
      isDeleteConfirmed.value = true
      deleteConfirmationError.value = ''
    } else {
      isDeleteConfirmed.value = false
      if (deleteConfirmationText.value) {
        deleteConfirmationError.value = 'Teks konfirmasi tidak sesuai'
      } else {
        deleteConfirmationError.value = ''
      }
    }
  }
}

// Enhanced confirm delete function dengan error handling yang lebih baik
const confirmDelete = async () => {
  if (!productToDelete.value) return

  // Validasi tambahan untuk produk dengan stok
  if (productHasStock.value && !isDeleteConfirmed.value) {
    deleteConfirmationError.value = 'Harap konfirmasi dengan mengetik HAPUS STOK'
    return
  }

  try {
    loading.value = true
    console.log('🗑️ Attempting to delete product:', productToDelete.value)

    let response
    try {
      response = await $fetch(`${API_BASE_URL}/products/${productToDelete.value}`, {
        method: 'DELETE',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json'
        },
        // Tambahkan timeout
        timeout: 10000
      })

      console.log('✅ Delete response:', response)

      if (response?.success) {
        await loadProducts()
        showDeleteModal.value = false
        showAlternativeDeleteModal.value = false
        productToDelete.value = null

        // Tampilkan pesan yang berbeda berdasarkan stok
        if (productHasStock.value) {
          showToast(`Produk "${productToDeleteName.value}" dengan ${productToDeleteStock.value} stok berhasil dihapus`, 'success')
        } else {
          showToast('Produk berhasil dihapus', 'success')
        }
      } else {
        // Handle error response dari API
        const errorMessage = response?.message || 'Gagal menghapus produk'
        console.error('❌ Delete failed:', errorMessage)
        showToast(errorMessage, 'error')
      }
    } catch (error) {
      console.error('🚨 Fetch error:', error)

      // Handle 422 errors (business logic errors) differently
      if (error.status === 422 && error.data?.message) {
        showToast(error.data.message, 'warning')
        return
      }

      // Handle other errors
      let errorMessage = 'Terjadi kesalahan saat menghapus produk'

      if (error.status === 404) {
        errorMessage = 'Produk tidak ditemukan'
      } else if (error.status === 500) {
        errorMessage = 'Terjadi kesalahan server. Silakan coba lagi.'
      } else if (error.name === 'FetchError') {
        errorMessage = 'Gagal terhubung ke server. Periksa koneksi internet Anda.'
      } else if (error.data?.message) {
        errorMessage = error.data.message
      }

      showToast(errorMessage, 'error')
    }
  } catch (error) {
    console.error('🚨 Error deleting product:', error)
    
    // Handle different types of errors
    let errorMessage = 'Terjadi kesalahan saat menghapus produk'
    
    if (error.status === 404) {
      errorMessage = 'Produk tidak ditemukan'
    } else if (error.status === 500) {
      errorMessage = 'Terjadi kesalahan server. Silakan coba lagi.'
    } else if (error.name === 'FetchError') {
      errorMessage = 'Gagal terhubung ke server. Periksa koneksi internet Anda.'
    } else if (error.data?.message) {
      errorMessage = error.data.message
    }
    
    showToast(errorMessage, 'error')
  } finally {
    loading.value = false
  }
}

// Force delete untuk produk dengan stok tinggi
const forceDeleteProduct = async () => {
  if (!productToDelete.value) return

  try {
    loading.value = true
    console.log('💥 Force deleting product:', productToDelete.value)

    let response
    try {
      response = await $fetch(`${API_BASE_URL}/products/${productToDelete.value}`, {
        method: 'DELETE',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json'
        },
        timeout: 10000
      })

      if (response?.success) {
        await loadProducts()
        showAlternativeDeleteModal.value = false
        productToDelete.value = null
        showToast(`Produk "${productToDeleteName.value}" dengan ${productToDeleteStock.value} stok berhasil dihapus permanen`, 'success')
      } else {
        const errorMessage = response?.message || 'Gagal menghapus produk'
        showToast(errorMessage, 'error')
      }
    } catch (error) {
      console.error('🚨 Error force deleting product:', error)

      // Handle 422 errors (business logic errors) differently
      if (error.status === 422 && error.data?.message) {
        showToast(error.data.message, 'warning')
        return
      }

      let errorMessage = 'Terjadi kesalahan saat menghapus produk'
      if (error.status === 500) {
        errorMessage = 'Terjadi kesalahan server. Silakan periksa log server.'
      } else if (error.data?.message) {
        errorMessage = error.data.message
      }

      showToast(errorMessage, 'error')
    }
  } catch (error) {
    console.error('🚨 Error force deleting product:', error)
    
    let errorMessage = 'Terjadi kesalahan saat menghapus produk'
    if (error.status === 500) {
      errorMessage = 'Terjadi kesalahan server. Silakan periksa log server.'
    } else if (error.data?.message) {
      errorMessage = error.data.message
    }
    
    showToast(errorMessage, 'error')
  } finally {
    loading.value = false
  }
}

// Mark product as unavailable instead of deleting
const markProductUnavailable = async () => {
  if (!productToDelete.value) return

  try {
    loading.value = true
    
    const formData = new FormData()
    formData.append('name', productToDeleteName.value)
    formData.append('availability', 'tidaktersedia')
    formData.append('_method', 'PUT')

    const response = await $fetch(`${API_BASE_URL}/products/${productToDelete.value}`, {
      method: 'POST',
      body: formData,
      headers: {
        'Accept': 'application/json'
      }
    })

    if (response?.success) {
      await loadProducts()
      showAlternativeDeleteModal.value = false
      productToDelete.value = null
      showToast(`Produk "${productToDeleteName.value}" ditandai sebagai tidak tersedia`, 'success')
    } else {
      showToast('Gagal mengupdate status produk', 'error')
    }
  } catch (error) {
    console.error('🚨 Error marking product unavailable:', error)
    showToast('Terjadi kesalahan saat mengupdate produk', 'error')
  } finally {
    loading.value = false
  }
}

// Update product stock
const updateProductStock = async () => {
  if (!productToDelete.value || newStockAmount.value === null) return

  try {
    loading.value = true

    const response = await $fetch(`${API_BASE_URL}/products/${productToDelete.value}/stock`, {
      method: 'PUT',
      body: {
        stock: parseInt(newStockAmount.value)
      },
      headers: {
        'Content-Type': 'application/json'
      }
    })

    if (response?.success) {
      await loadProducts()
      showStockManagementModal.value = false
      
      // Update local state
      productToDeleteStock.value = newStockAmount.value
      
      showToast(`Stok produk berhasil diupdate menjadi ${newStockAmount.value}`, 'success')
      
      // Jika stok sudah 0, tawarkan untuk menghapus
      if (newStockAmount.value === 0) {
        setTimeout(() => {
          if (confirm('Stok sudah 0. Apakah Anda ingin menghapus produk sekarang?')) {
            confirmDelete()
          }
        }, 1000)
      }
    } else {
      showToast('Gagal mengupdate stok produk', 'error')
    }
  } catch (error) {
    console.error('🚨 Error updating product stock:', error)
    showToast('Terjadi kesalahan saat mengupdate stok', 'error')
  } finally {
    loading.value = false
  }
}

// ==================== BARCODE SCANNER FUNCTIONS ====================

// Enhanced Barcode Scanner Function
const handleBarcodeScan = (event) => {
  // Skip jika sedang di input field
  const activeElement = document.activeElement
  const isInput = activeElement && (
    activeElement.tagName === 'INPUT' ||
    activeElement.tagName === 'TEXTAREA' ||
    activeElement.tagName === 'SELECT'
  )

  if (isInput) {
    return
  }

  const key = event.key

  // Handle only numeric keys
  if (key.length === 1 && /[0-9]/.test(key)) {
    event.preventDefault()

    barcodeBuffer.value += key

    // Reset timer
    if (barcodeTimer.value) clearTimeout(barcodeTimer.value)
    barcodeTimer.value = setTimeout(() => {
      if (barcodeBuffer.value.length >= 8) { // Minimal 8 digit untuk barcode
        processBarcodeScan(barcodeBuffer.value)
      } else {
        console.log('❌ Barcode terlalu pendek:', barcodeBuffer.value)
      }
      barcodeBuffer.value = ''
    }, 100)
  }
  // Handle Enter key
  else if (key === 'Enter' && barcodeBuffer.value.length > 0) {
    event.preventDefault()
    if (barcodeBuffer.value.length >= 8) {
      processBarcodeScan(barcodeBuffer.value)
    }
    barcodeBuffer.value = ''
    if (barcodeTimer.value) clearTimeout(barcodeTimer.value)
  }
}

// Process Barcode Scan
const processBarcodeScan = async (barcode) => {
  try {
    isScanning.value = true
    console.log('🔍 Processing barcode:', barcode)

    // 1. Cari produk lokal terlebih dahulu
    const localProduct = findProductByBarcode(barcode)

    if (localProduct) {
      console.log('✅ Product found locally:', localProduct.name)
      await handleScannedProduct(localProduct, barcode)
      return
    }

    // 2. Fallback search
    const fallbackProduct = tryFallbackSearch(barcode)
    if (fallbackProduct) {
      console.log('✅ Product found via fallback:', fallbackProduct.name)
      await handleScannedProduct(fallbackProduct, barcode)
      return
    }

    // 3. Coba API search
    await searchProductByBarcodeAPI(barcode)

  } catch (error) {
    console.error('🚨 Error in barcode scan:', error)
    showToast('Gagal memindai barcode', 'error')
  } finally {
    isScanning.value = false
  }
}

// Find product in local data by barcode
const findProductByBarcode = (barcode) => {
  const cleanBarcode = barcode.replace(/[^0-9]/g, '')

  return products.value.find(product => {
    // 1. Primary: Exact match with product's barcode field
    if (product.barcode) {
      const productBarcode = product.barcode.toString().replace(/[^0-9]/g, '')
      console.log('🔍 Comparing barcode:', productBarcode, 'with', cleanBarcode)
      if (productBarcode === cleanBarcode) {
        console.log('✅ Exact barcode match found for:', product.name)
        return true
      }
    }

    // 2. Secondary: Check if this product's generated EAN-13 matches
    const expectedBarcode = generateEAN13(product.id)
    if (expectedBarcode === cleanBarcode) {
      console.log('✅ Generated EAN-13 match found for:', product.name, 'ID:', product.id)
      return true
    }

    return false
  })
}

// Fungsi fallback search
const tryFallbackSearch = (barcode) => {
  const cleanBarcode = barcode.replace(/[^0-9]/g, '')

  return products.value.find(product => {
    // Check if this product's generated EAN-13 matches
    const expectedBarcode = generateEAN13(product.id)
    if (expectedBarcode === cleanBarcode) {
      console.log('✅ Fallback EAN-13 match found for:', product.name, 'ID:', product.id)
      return true
    }

    return false
  })
}

// Handle scanned product (add to cart and navigate)
const handleScannedProduct = async (product, barcode) => {
  console.log('🎯 Handling scanned product:', product.name, 'Barcode:', barcode)

  // Check if product can be added (including pre-order)
  if (!canAddToCart(product)) {
    if (product.is_pre_order) {
      showToast(`${product.name} - Pre-order tersedia`, 'info')
    } else if (product.stock <= 0) {
      showToast(`${product.name} - Stok habis!`, 'error')
      return
    } else if (product.availability !== PRODUCT_STATUS.AVAILABLE) {
      showToast(`${product.name} - Tidak tersedia!`, 'error')
      return
    }
  }

  try {
    console.log('➕ Adding product to cart:', product.name)
    
    // Add pre-order flag to product
    const cartProduct = {
      ...product,
      is_pre_order: product.is_pre_order || false
    }
    
    cartStore.addItem(cartProduct)
    
    if (product.is_pre_order) {
      showToast(`✓ ${product.name} (Pre-order) ditambahkan via barcode`, 'success')
    } else {
      showToast(`✓ ${product.name} ditambahkan via barcode`, 'success')
    }
    
    highlightProduct(product.id)
    playScanSound()

    console.log('🛒 Navigating to cart...')
    // Navigate to cart after adding
    setTimeout(() => {
      navigateTo('/kasir/cart')
    }, 500)
  } catch (error) {
    console.error('❌ Error adding product to cart:', error)
    showToast(error.message || 'Gagal menambahkan produk ke keranjang', 'error')
  }
}

// Search product by barcode via API
const searchProductByBarcodeAPI = async (barcode) => {
  try {
    console.log('🔍 Searching product by barcode:', barcode)

    // Bersihkan barcode
    const cleanBarcode = barcode.replace(/[^0-9]/g, '')

    if (cleanBarcode.length < 2) {
      showToast('Barcode terlalu pendek', 'error')
      return
    }

    // Coba endpoint yang tersedia (jika ada)
    try {
      const response = await $fetch(`${API_BASE_URL}/barcode/${cleanBarcode}`, {
        method: 'GET',
        headers: {
          'Content-Type': 'application/json'
        }
      })

      if (response?.success && response.data) {
        const product = response.data
        console.log('✅ Product found via API:', product.name)
        await handleScannedProduct(product, barcode)
        return
      }
    } catch (apiError) {
      console.log('⚠️ API endpoint not available, using local search only')
    }

    // Jika API tidak tersedia, gunakan local search saja
    const localProduct = findProductByBarcode(barcode)
    if (localProduct) {
      console.log('✅ Product found locally:', localProduct.name)
      await handleScannedProduct(localProduct, barcode)
    } else {
      console.log('❌ Product not found for barcode:', cleanBarcode)
      showToast(`Produk dengan barcode ${cleanBarcode} tidak ditemukan di data lokal`, 'error')
    }

  } catch (error) {
    console.error('🚨 Error in barcode search:', error)
    showToast('Error mencari produk', 'error')
  }
}

// Try direct barcode scan
const tryDirectBarcodeScan = async (barcode) => {
  try {
    const response = await $fetch(`${API_BASE_URL}/barcode/scan/${barcode}`, {
      method: 'GET',
      headers: {
        'Content-Type': 'application/json'
      }
    })

    if (response?.success && response.data?.product) {
      const product = response.data.product
      console.log('✅ Product found via direct scan:', product.name)
      
      await updateProductsList(product)
      await handleScannedProduct(product, barcode)
    } else {
      showToast(`Produk dengan barcode ${barcode} tidak ditemukan`, 'error')
    }
  } catch (error) {
    console.error('🚨 Error in direct barcode scan:', error)
    showToast('Barcode tidak valid atau produk tidak ditemukan', 'error')
  }
}

// Update products list
const updateProductsList = async (product) => {
  const existingIndex = products.value.findIndex(p => p.id === product.id)
  if (existingIndex >= 0) {
    products.value[existingIndex] = {
      ...products.value[existingIndex],
      ...product
    }
  } else {
    products.value.push(product)
  }
}

// Play scan sound effect
const playScanSound = () => {
  try {
    const audioContext = new (window.AudioContext || window.webkitAudioContext)()
    const oscillator = audioContext.createOscillator()
    const gainNode = audioContext.createGain()
    
    oscillator.connect(gainNode)
    gainNode.connect(audioContext.destination)
    
    oscillator.frequency.value = 800
    oscillator.type = 'sine'
    
    gainNode.gain.setValueAtTime(0.3, audioContext.currentTime)
    gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.2)
    
    oscillator.start(audioContext.currentTime)
    oscillator.stop(audioContext.currentTime + 0.2)
  } catch (error) {
    console.log('🔇 Sound not supported')
  }
}

// Highlight product
const highlightProduct = (productId) => {
  const productElement = document.querySelector(`[data-product-id="${productId}"]`)
  if (productElement) {
    productElement.classList.add('barcode-scan-highlight')
    setTimeout(() => {
      productElement.classList.remove('barcode-scan-highlight')
    }, 2000)
  }
}

// ==================== BARCODE GENERATION FUNCTIONS ====================

// Generate EAN-13 barcode based on product ID
const generateEAN13 = (productId) => {
  // Format: 899 + 9-digit product ID + checksum
  const paddedId = productId.toString().padStart(9, '0')
  const baseBarcode = `899${paddedId}` // 12 digits

  // Calculate EAN-13 checksum
  const checksum = calculateEAN13Checksum(baseBarcode)
  return `${baseBarcode}${checksum}` // 13 digits
}

// Calculate EAN-13 checksum digit
const calculateEAN13Checksum = (ean12) => {
  let sum = 0
  for (let i = 0; i < 12; i++) {
    const digit = parseInt(ean12[i])
    sum += i % 2 === 0 ? digit : digit * 3
  }
  const remainder = sum % 10
  return remainder === 0 ? 0 : 10 - remainder
}

// Generate barcode dengan JsBarcode
const generateBarcode = async (product) => {
  try {
    loading.value = true
    console.log('📊 Generating barcode for product:', product.name)

    // 1. Cek dulu apakah sudah punya barcode
    if (product.barcode) {
      // Tampilkan barcode yang sudah ada
      currentBarcode.value = {
        product_name: product.name,
        price: product.price,
        barcode_number: product.barcode
      }
      showBarcodeModal.value = true

      await nextTick()
      await generateProperBarcodeVisual(currentBarcode.value)
      loading.value = false
      return
    }

    // 2. Generate barcode baru secara lokal (fallback jika API tidak tersedia)
    const barcodeNumber = generateEAN13(product.id)
    console.log('📊 Generated EAN-13 barcode:', barcodeNumber)

    // 3. Coba simpan ke backend jika tersedia
    try {
      const requestData = {
        product_id: product.id,
        barcode_data: barcodeNumber,
        barcode_type: 'EAN13',
      }

      const response = await $fetch(`${API_BASE_URL}/products/${product.id}/barcode`, {
        method: 'POST',
        body: requestData,
        headers: {
          'Content-Type': 'application/json'
        }
      })

      console.log('✅ Barcode saved to backend:', response)
    } catch (apiError) {
      console.log('⚠️ Backend not available for barcode saving, using local generation only')
    }

    // 4. Tampilkan barcode
    currentBarcode.value = {
      product_name: product.name,
      price: product.price,
      barcode_number: barcodeNumber
    }
    showBarcodeModal.value = true

    await nextTick()
    await generateProperBarcodeVisual(currentBarcode.value)

    showToast('Barcode berhasil digenerate', 'success')
  } catch (error) {
    console.error('🚨 Error generating barcode:', error)
    showToast('Error: ' + error.message, 'error')
  } finally {
    loading.value = false
  }
}

// Generate proper barcode menggunakan JsBarcode
const generateProperBarcodeVisual = async (barcodeData) => {
  if (!barcodeCanvas.value) {
    console.error('❌ Barcode canvas not found')
    return
  }

  try {
    // Tunggu sampai JsBarcode tersedia
    if (typeof JsBarcode === 'undefined') {
      console.log('⏳ Loading JsBarcode library...')
      await loadJsBarcodeLibrary()
    }

    const barcodeNumber = barcodeData.barcode_number || '8901234567890'
    
    // Clear canvas terlebih dahulu
    const ctx = barcodeCanvas.value.getContext('2d')
    ctx.clearRect(0, 0, barcodeCanvas.value.width, barcodeCanvas.value.height)
    
    // Generate barcode menggunakan JsBarcode
    JsBarcode(barcodeCanvas.value, barcodeNumber, {
      format: "EAN13",
      width: 2,
      height: 100,
      displayValue: true,
      fontOptions: "bold",
      fontSize: 16,
      textMargin: 10,
      margin: 10,
      background: "#ffffff",
      lineColor: "#000000"
    });
    
    console.log('✅ Proper barcode generated with JsBarcode:', barcodeNumber)
    
  } catch (error) {
    console.error('🚨 Error generating proper barcode:', error)
    // Fallback ke method lama
    generateFallbackBarcodeVisual(barcodeData)
  }
}

// Fallback method jika JsBarcode gagal
const generateFallbackBarcodeVisual = (barcodeData) => {
  if (!barcodeCanvas.value) return

  const canvas = barcodeCanvas.value
  const ctx = canvas.getContext('2d')
  
  // Set canvas size
  canvas.width = 400
  canvas.height = 200
  
  // Clear canvas
  ctx.clearRect(0, 0, canvas.width, canvas.height)
  
  // Draw background
  ctx.fillStyle = '#ffffff'
  ctx.fillRect(0, 0, canvas.width, canvas.height)
  
  const barcodeText = barcodeData.barcode_number || '8901234567890'
  
  // Draw product name
  ctx.fillStyle = '#166534'
  ctx.font = 'bold 16px Arial'
  ctx.textAlign = 'center'
  ctx.fillText(barcodeData.product_name, canvas.width / 2, 20)
  
  // Draw price
  ctx.fillStyle = '#166534'
  ctx.font = '14px Arial'
  ctx.fillText(`Rp ${formatCurrency(barcodeData.price)}`, canvas.width / 2, 40)
  
  // Draw simple barcode representation
  ctx.fillStyle = '#000000'
  const barStartY = 60
  const barHeight = 80
  
  // Generate simple barcode pattern
  let x = 50
  for (let i = 0; i < barcodeText.length; i++) {
    const digit = parseInt(barcodeText[i])
    const barWidth = 2 + (digit % 3)
    const shouldDraw = true // Always draw for simple representation
    
    if (shouldDraw) {
      ctx.fillRect(x, barStartY, barWidth, barHeight)
    }
    x += barWidth + 1
  }
  
  // Draw barcode number
  ctx.fillStyle = '#000000'
  ctx.font = '12px monospace'
  ctx.textAlign = 'center'
  ctx.fillText(barcodeText, canvas.width / 2, barStartY + barHeight + 20)
  
  console.log('⚠️ Using fallback barcode visualization')
}

// Load JsBarcode library dynamically
const loadJsBarcodeLibrary = () => {
  return new Promise((resolve, reject) => {
    if (typeof JsBarcode !== 'undefined') {
      resolve()
      return
    }

    const script = document.createElement('script')
    script.src = 'https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js'
    script.onload = () => {
      console.log('✅ JsBarcode library loaded')
      resolve()
    }
    script.onerror = () => {
      console.error('❌ Failed to load JsBarcode library')
      reject(new Error('Failed to load JsBarcode'))
    }
    document.head.appendChild(script)
  })
}

// Bulk generate barcodes
const generateBulkBarcodes = async () => {
  if (selectedProducts.value.length === 0) {
    showToast('Pilih produk terlebih dahulu', 'error')
    return
  }

  try {
    loading.value = true
    let successCount = 0
    let failedProducts = []

    // Generate barcodes for each selected product
    for (const productId of selectedProducts.value) {
      try {
        const product = products.value.find(p => p.id == productId)
        if (!product) continue

        const barcodeNumber = generateEAN13(product.id)

        // Try to save to backend
        try {
          const requestData = {
            barcode_data: barcodeNumber,
            barcode_type: 'EAN13',
          }

          await $fetch(`${API_BASE_URL}/products/${product.id}/barcode`, {
            method: 'POST',
            body: requestData,
            headers: {
              'Content-Type': 'application/json'
            }
          })
        } catch (apiError) {
          console.log(`⚠️ Backend not available for product ${product.id}, using local generation only`)
        }

        successCount++
        console.log(`✅ Generated barcode for product ${product.name}: ${barcodeNumber}`)

      } catch (error) {
        console.error(`❌ Failed to generate barcode for product ${productId}:`, error)
        failedProducts.push({ product_id: productId, error: error.message })
      }
    }

    // Show results
    if (successCount > 0) {
      showToast(`Berhasil generate ${successCount} barcode EAN13`, 'success')
    }

    if (failedProducts.length > 0) {
      const failedMessages = failedProducts.map(f =>
        `Produk ${f.product_id}: ${f.error}`
      ).join(', ')
      showToast(`${failedProducts.length} produk gagal: ${failedMessages}`, 'warning')
    }

    selectedProducts.value = []
    await loadProducts()

  } catch (error) {
    console.error('🚨 Error generating bulk barcodes:', error)
    showToast('Error generate barcode massal: ' + error.message, 'error')
  } finally {
    loading.value = false
  }
}

// Download barcode
const downloadBarcode = async (barcodeData) => {
  try {
    if (!barcodeCanvas.value) return

    const link = document.createElement('a')
    const fileName = `barcode-${barcodeData.product_name.replace(/\s+/g, '-')}-${barcodeData.barcode_number}.png`
    link.download = fileName.toLowerCase()
    link.href = barcodeCanvas.value.toDataURL('image/png')
    link.click()
    
    showToast('Barcode berhasil diunduh', 'success')
  } catch (error) {
    console.error('🚨 Error downloading barcode:', error)
    showToast('Error download barcode', 'error')
  }
}

// Print barcode
const printBarcode = (barcodeData) => {
  const printWindow = window.open('', '_blank')
  const barcodeText = barcodeData.barcode_number || '8901234567890'
  
  printWindow.document.write(`
    <!DOCTYPE html>
    <html>
    <head>
      <title>Print Barcode - ${barcodeData.product_name}</title>
      <style>
        body { font-family: Arial, sans-serif; text-align: center; padding: 20px; }
        .barcode-container { margin: 20px auto; max-width: 400px; }
        .product-name { font-weight: bold; font-size: 18px; margin-bottom: 10px; }
        .product-price { font-size: 16px; margin-bottom: 20px; color: #333; }
        .barcode-number { font-family: monospace; font-size: 14px; margin-top: 10px; }
        @media print { body { padding: 0; } }
      </style>
      <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"><\/script>
    </head>
    <body>
      <div class="barcode-container">
        <div class="product-name">${barcodeData.product_name}</div>
        <div class="product-price">Rp ${formatCurrency(barcodeData.price)}</div>
        <svg id="barcode"><\/svg>
        <div class="barcode-number">${barcodeText}</div>
      </div>
      <script>
        JsBarcode("#barcode", "${barcodeText}", {
          format: "EAN13",
          width: 2,
          height: 100,
          displayValue: true
        });
        setTimeout(() => {
          window.print();
          setTimeout(() => window.close(), 1000);
        }, 500);
      <\/script>
    </body>
    </html>
  `)
  printWindow.document.close()
}


// ==================== PRODUCT CRUD FUNCTIONS ====================

const loadProducts = async () => {
  try {
    loading.value = true

    const response = await $fetch(`${API_BASE_URL}/products`, {
      method: 'GET',
      headers: {
        'Content-Type': 'application/json'
      },
      params: {
        with_barcode: true, // Request agar menyertakan data barcode dari product_barcodes table
        include: 'barcodes' // Sertakan relasi barcode
      }
    })

    console.log('📦 Products loaded:', response)

    if (response?.success) {
      // Transform data ke format yang konsisten
      products.value = (response.data || []).map(product => {
        const stock = parseInt(product.stok || product.stock || 0)
        const availability = product.ketersediaan || product.availability || 'tersedia'
        
        // Determine if product is pre-order
        const isPreOrder = stock > 0 && availability === PRODUCT_STATUS.UNAVAILABLE
        
        return {
          id: product.id_produk || product.id,
          name: product.nama_produk || product.name,
          description: product.deskripsi || product.description,
          price: parseFloat(product.price || product.harga_jual || 0),
          cost_price: parseFloat(product.cost_price || product.modal || 0),
          profit: parseFloat(product.profit || product.keuntungan || 0),
          stock: stock,
          category_id: product.fid_kategori || product.category_id,
          category_name: product.category_name || product.category?.name,
          availability: availability,
          estimate: product.estimasi || product.estimate || (isPreOrder ? ESTIMATE.SEVEN_DAYS : ESTIMATE.INSTANT),
          photo_url: product.photo_url ||
                     (product.gambar ? `${API_BASE_URL}/storage/${product.gambar}` : null),
          barcode: product.barcodes?.[0]?.barcode_data ||
                   product.barcodes?.[0]?.barcode_number ||
                   product.barcode ||
                   product.barcode_number,
          is_pre_order: isPreOrder // Add pre-order flag
        }
      })

      calculateStats()
    } else {
      products.value = []
      calculateStats()
      showToast('Gagal memuat produk', 'error')
    }
  } catch (error) {
    console.error('🚨 Error loading products:', error)
    products.value = []
    calculateStats()
    showToast('Error memuat produk: ' + error.message, 'error')
  } finally {
    loading.value = false
  }
}

const loadCategories = async () => {
  try {
    const response = await $fetch(`${API_BASE_URL}/categories`, {
      method: 'GET',
      headers: {
        'Content-Type': 'application/json'
      }
    })

    if (response?.success) {
      categories.value = response.data || []
    } else {
      categories.value = []
    }
  } catch (error) {
    console.error('🚨 Error loading categories:', error)
    categories.value = []
  }
}

const calculateStats = () => {
  const totalProducts = products.value.length
  const availableStock = products.value.reduce((sum, product) => sum + (parseInt(product.stock) || 0), 0)
  const lowStock = products.value.filter(product => (parseInt(product.stock) || 0) <= 5 && !product.is_pre_order).length
  const unavailable = products.value.filter(product => 
    product.availability === 'tidaktersedia' && !product.is_pre_order
  ).length
  const preOrder = products.value.filter(product => product.is_pre_order).length

  stats.value = {
    totalProducts,
    availableStock,
    lowStock,
    unavailable,
    preOrder
  }
}

// Lifecycle
onMounted(() => {
  console.log('📦 Products page mounted')
  loadProducts()
  loadCategories()

  // Add barcode scanner event listener
  document.addEventListener('keydown', handleBarcodeScan)

  console.log('🔫 Barcode scanner activated - ready to scan!')
})

onUnmounted(() => {
  document.removeEventListener('keydown', handleBarcodeScan)
  if (barcodeTimer.value) {
    clearTimeout(barcodeTimer.value)
  }
})

watch([() => form.value.price, () => form.value.cost_price], ([price, costPrice]) => {
  if (price && costPrice) {
    form.value.profit = parseFloat(price) - parseFloat(costPrice)
  }
})

// Watch for pre-order status changes
watch([() => form.value.stock, () => form.value.availability], () => {
  checkPreOrderStatus()
}, { deep: true })
</script>

<style scoped>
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

.custom-scrollbar::-webkit-scrollbar {
  width: 6px;
}

.custom-scrollbar::-webkit-scrollbar-track {
  background: rgba(22, 163, 74, 0.1);
  border-radius: 10px;
}

.custom-scrollbar::-webkit-scrollbar-thumb {
  background: rgba(22, 163, 74, 0.3);
  border-radius: 10px;
}

.custom-scrollbar::-webkit-scrollbar-thumb:hover {
  background: rgba(22, 163, 74, 0.5);
}

/* File input styling */
input[type="file"]::file-selector-button {
  border: none;
  background: #dcfce7;
  color: #166534;
  padding: 8px 16px;
  border-radius: 8px;
  cursor: pointer;
  font-weight: 600;
  font-size: 0.875rem;
  margin-right: 1rem;
}

input[type="file"]::file-selector-button:hover {
  background: #bbf7d0;
}

/* Toast styles */
.custom-toast {
  transition: transform 0.3s ease-in-out;
}

/* Barcode canvas styling */
canvas {
  image-rendering: -webkit-optimize-contrast;
  image-rendering: crisp-edges;
}

/* Enhanced hover effects for product cards */
.group:hover .group-hover\:scale-105 {
  transform: scale(1.05);
}

/* Smooth transitions */
.transition-all {
  transition-property: all;
  transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
  transition-duration: 300ms;
}

/* Barcode scan highlight animation */
.barcode-scan-highlight {
  animation: barcodeScanHighlight 2s ease-in-out;
  border-color: #22c55e !important;
  box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.3) !important;
}

@keyframes barcodeScanHighlight {
  0% {
    border-color: #22c55e;
    box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7);
  }
  50% {
    border-color: #22c55e;
    box-shadow: 0 0 0 10px rgba(34, 197, 94, 0.3);
  }
  100% {
    border-color: #86efac;
    box-shadow: 0 0 0 0 rgba(34, 197, 94, 0);
  }
}

/* Scanner indicator animation */
@keyframes scannerBeam {
  0% {
    transform: translateY(-100%);
    opacity: 0;
  }
  50% {
    opacity: 1;
  }
  100% {
    transform: translateY(100%);
    opacity: 0;
  }
}

.scanner-beam {
  animation: scannerBeam 1.5s ease-in-out infinite;
}

/* Improved focus for accessibility */
.barcode-scanner-active {
  outline: 3px solid #22c55e;
  outline-offset: 2px;
}

/* Custom animations */
@keyframes slideIn {
  from {
    opacity: 0;
    transform: translateY(-10px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.animate-slide-in {
  animation: slideIn 0.3s ease-out;
}

/* Improved button interactions */
button:active {
  transform: scale(0.98);
}

/* Enhanced focus states */
input:focus, select:focus, textarea:focus {
  outline: 2px solid #166534;
  outline-offset: 2px;
}

/* Better responsive design */
@media (max-width: 768px) {
  .grid-cols-1 {
    grid-template-columns: 1fr;
  }
  
  .grid-cols-2 {
    grid-template-columns: repeat(2, 1fr);
  }
}

/* Loading states */
.loading {
  opacity: 0.7;
  pointer-events: none;
}

/* Improved empty state styling */
.empty-state {
  background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
}

/* Barcode scanner CSS */
.barcode-scanner-active {
  position: relative;
  overflow: hidden;
}

.barcode-scanner-active::after {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 3px;
  background: linear-gradient(90deg, transparent, #22c55e, transparent);
  animation: scanAnimation 2s linear infinite;
}

@keyframes scanAnimation {
  0% {
    transform: translateX(-100%);
  }
  100% {
    transform: translateX(100%);
  }
}

.scanner-indicator {
  animation: pulse 1.5s ease-in-out infinite;
}

@keyframes pulse {
  0%, 100% {
    opacity: 0.5;
  }
  50% {
    opacity: 1;
  }
}

/* Duplicate warning modal styles */
.duplicate-product-item {
  transition: all 0.3s ease;
}

.duplicate-product-item:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

/* Smooth scroll for duplicate list */
.duplicate-list {
  scrollbar-width: thin;
  scrollbar-color: rgba(22, 163, 74, 0.3) transparent;
}

.duplicate-list::-webkit-scrollbar {
  width: 6px;
}

.duplicate-list::-webkit-scrollbar-track {
  background: rgba(22, 163, 74, 0.1);
  border-radius: 10px;
}

.duplicate-list::-webkit-scrollbar-thumb {
  background: rgba(22, 163, 74, 0.3);
  border-radius: 10px;
}

.duplicate-list::-webkit-scrollbar-thumb:hover {
  background: rgba(22, 163, 74, 0.5);
}
</style>