<template>
  <div class="min-h-screen bg-gradient-to-br from-green-50 via-white to-blue-50">
    <!-- Loading Screen -->
    <LoadingScreen
      :show="loading"
      title="Memuat Kategori"
      message="Mengambil data kategori dari server..."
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
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                  </svg>
                  <span>Produk</span>
                </div>
              </NuxtLink>
              <NuxtLink 
                to="/kasir/categories" 
                class="relative px-4 py-2 rounded-xl text-sm font-medium bg-green-600 text-white shadow-lg shadow-green-500/25 transition-all duration-300 hover:shadow-green-500/40 hover:scale-105"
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
        </div>
      </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Header Section dengan Animasi -->
      <div class="mb-8">
        <div class="flex justify-between items-center">
          <div class="animate-fade-in">
            <h1 class="text-4xl font-bold bg-gradient-to-r from-green-800 to-green-600 bg-clip-text text-transparent mb-2">
              🗂️ Manajemen Kategori
            </h1>
            <p class="text-green-600 text-lg">Kelola semua kategori produk toko dengan mudah</p>
          </div>
          <button 
            @click="showAddModal = true"
            class="bg-gradient-to-r from-green-500 to-green-600 text-white px-6 py-3 rounded-xl hover:from-green-600 hover:to-green-700 transition-all duration-300 shadow-lg shadow-green-500/25 hover:shadow-green-500/40 hover:scale-105 flex items-center space-x-2 animate-pulse hover:animate-none"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            <span> Tambah Kategori</span>
          </button>
        </div>
      </div>

      <!-- Stats Cards dengan Animasi -->
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <!-- Total Kategori -->
        <div class="group bg-white/90 backdrop-blur-xl rounded-3xl shadow-2xl shadow-green-500/10 border border-green-200/50 p-6 hover:shadow-2xl hover:shadow-green-500/20 transition-all duration-500 hover:scale-105 hover:border-green-300/50 animate-slide-up">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <div class="w-14 h-14 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center shadow-lg shadow-green-500/25 group-hover:shadow-green-500/40 transition-all duration-300">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                </svg>
              </div>
            </div>
            <div class="ml-4 flex-1">
              <p class="text-sm font-medium text-green-600">Total Kategori</p>
              <p class="text-2xl font-bold text-green-900">{{ stats.totalCategories }}</p>
              <div class="flex items-center space-x-2 mt-1">
                <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                <p class="text-xs text-green-500">Semua kategori aktif</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Kategori Populer -->
        <div class="group bg-white/90 backdrop-blur-xl rounded-3xl shadow-2xl shadow-blue-500/10 border border-blue-200/50 p-6 hover:shadow-2xl hover:shadow-blue-500/20 transition-all duration-500 hover:scale-105 hover:border-blue-300/50 animate-slide-up" style="animation-delay: 0.1s">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg shadow-blue-500/25 group-hover:shadow-blue-500/40 transition-all duration-300">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
                </svg>
              </div>
            </div>
            <div class="ml-4 flex-1">
              <p class="text-sm font-medium text-blue-600">Kategori Populer</p>
              <p class="text-2xl font-bold text-blue-900">{{ stats.popularCategories }}</p>
              <div class="flex items-center space-x-2 mt-1">
                <div class="w-2 h-2 bg-blue-400 rounded-full animate-pulse"></div>
                <p class="text-xs text-blue-500">5+ produk</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Total Produk -->
        <div class="group bg-white/90 backdrop-blur-xl rounded-3xl shadow-2xl shadow-purple-500/10 border border-purple-200/50 p-6 hover:shadow-2xl hover:shadow-purple-500/20 transition-all duration-500 hover:scale-105 hover:border-purple-300/50 animate-slide-up" style="animation-delay: 0.2s">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <div class="w-14 h-14 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center shadow-lg shadow-purple-500/25 group-hover:shadow-purple-500/40 transition-all duration-300">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                </svg>
              </div>
            </div>
            <div class="ml-4 flex-1">
              <p class="text-sm font-medium text-purple-600">Total Produk</p>
              <p class="text-2xl font-bold text-purple-900">{{ stats.totalProducts }}</p>
              <div class="flex items-center space-x-2 mt-1">
                <div class="w-2 h-2 bg-purple-400 rounded-full animate-pulse"></div>
                <p class="text-xs text-purple-500">Semua produk</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Kategori Kosong -->
        <div class="group bg-white/90 backdrop-blur-xl rounded-3xl shadow-2xl shadow-orange-500/10 border border-orange-200/50 p-6 hover:shadow-2xl hover:shadow-orange-500/20 transition-all duration-500 hover:scale-105 hover:border-orange-300/50 animate-slide-up" style="animation-delay: 0.3s">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <div class="w-14 h-14 bg-gradient-to-br from-orange-500 to-orange-600 rounded-2xl flex items-center justify-center shadow-lg shadow-orange-500/25 group-hover:shadow-orange-500/40 transition-all duration-300">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                </svg>
              </div>
            </div>
            <div class="ml-4 flex-1">
              <p class="text-sm font-medium text-orange-600">Kategori Kosong</p>
              <p class="text-2xl font-bold text-orange-900">{{ stats.emptyCategories }}</p>
              <div class="flex items-center space-x-2 mt-1">
                <div class="w-2 h-2 bg-orange-400 rounded-full animate-pulse"></div>
                <p class="text-xs text-orange-500">Belum ada produk</p>
              </div>
            </div>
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
                class="block w-full pl-10 pr-3 py-3 border border-green-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent bg-white/50 backdrop-blur-sm"
                placeholder="Cari kategori..."
              />
            </div>
          </div>
          <div>
            <select
              v-model="filterType"
              class="block w-full px-3 py-3 border border-green-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent bg-white/50 backdrop-blur-sm"
            >
              <option value="all">Semua Kategori</option>
              <option value="popular">Populer</option>
              <option value="empty">Kosong</option>
            </select>
          </div>

          <!-- Bulk Actions -->
          <div class="flex items-end space-x-3" v-if="selectedCategories.length > 0">
            <div class="flex-1">
              <div class="text-sm text-green-700 bg-green-50/80 px-4 py-3 rounded-xl backdrop-blur-sm">
                {{ selectedCategories.length }} kategori dipilih
              </div>
            </div>
            <button
              @click="bulkDelete"
              class="bg-red-600 text-white px-6 py-3 rounded-xl hover:bg-red-700 transition-all duration-300 shadow-lg shadow-red-500/25 hover:shadow-red-500/40 hover:scale-105 flex items-center space-x-2"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
              </svg>
              <span>Hapus Selected</span>
            </button>
          </div>
        </div>
      </div>

      <!-- Enhanced Categories Grid dengan Advanced Animations -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8 mb-12">
        <div
          v-for="(category, index) in filteredCategories"
          :key="category.id"
          :style="{ animationDelay: `${index * 100}ms` }"
          class="group relative bg-white/90 backdrop-blur-2xl rounded-3xl shadow-2xl shadow-green-500/10 border border-green-100/60 p-8 hover:shadow-3xl hover:shadow-green-500/20 transition-all duration-700 hover:scale-105 hover:border-green-200/70 hover:-translate-y-3 overflow-hidden animate-fade-in-up"
        >
          <!-- Animated Background Elements -->
          <div class="absolute inset-0 bg-gradient-to-br from-green-50/30 via-transparent to-emerald-50/20 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
          <div class="absolute top-4 right-4 w-3 h-3 bg-green-400/20 rounded-full animate-ping"></div>
          <div class="absolute bottom-6 left-6 w-2 h-2 bg-emerald-400/30 rounded-full animate-pulse"></div>

          <!-- Category Selection Checkbox -->
          <div class="relative z-10 flex justify-between items-start mb-4">
            <div class="flex items-center space-x-3">
              <input
                type="checkbox"
                :value="category.id"
                v-model="selectedCategories"
                class="w-5 h-5 text-green-600 bg-green-100 border-green-300 rounded-lg focus:ring-green-500 focus:ring-2 transition-all duration-300 hover:scale-110"
              />
              <div class="flex space-x-1">
                <button
                  @click="editCategory(category)"
                  class="p-2 text-green-600 hover:text-green-900 rounded-xl hover:bg-green-50/80 transition-all duration-300 hover:scale-110 hover:rotate-12"
                  title="Edit Kategori"
                >
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                  </svg>
                </button>
                <button
                  @click="deleteCategory(category.id)"
                  class="p-2 text-red-600 hover:text-red-900 rounded-xl hover:bg-red-50/80 transition-all duration-300 hover:scale-110 hover:-rotate-12"
                  title="Hapus Kategori"
                >
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                  </svg>
                </button>
              </div>
            </div>
          </div>

          <!-- Enhanced Category Image -->
          <div class="relative mb-6">
            <div class="w-full h-48 bg-gradient-to-br from-green-500 via-green-600 to-emerald-700 rounded-3xl flex items-center justify-center shadow-2xl shadow-green-500/30 group-hover:shadow-green-500/50 transition-all duration-500 overflow-hidden relative">
              <img
                v-if="category.photo_url"
                :src="category.photo_url"
                :alt="category.name"
                class="w-full h-full object-cover transition-all duration-500 group-hover:scale-110"
              >
              <svg v-else class="w-16 h-16 text-white/90 transition-all duration-300 group-hover:scale-110 group-hover:rotate-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
              </svg>
              <!-- Animated Gradient Overlay -->
              <div class="absolute inset-0 bg-gradient-to-br from-green-400/30 via-transparent to-emerald-600/30 rounded-3xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
              <!-- Animated Border Glow -->
              <div class="absolute inset-0 rounded-3xl border-2 border-green-400/50 animate-pulse opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
            </div>
            <div class="absolute top-4 right-4">
              <span
                :class="[
                  'inline-flex items-center px-3 py-1.5 rounded-2xl text-xs font-bold border-2 shadow-lg backdrop-blur-sm transition-all duration-300',
                  category.product_count === 0 ? 'bg-red-500/90 text-white border-red-400 shadow-red-500/25' :
                  category.product_count >= 5 ? 'bg-yellow-500/90 text-white border-yellow-400 shadow-yellow-500/25' :
                  'bg-green-500/90 text-white border-green-400 shadow-green-500/25'
                ]"
              >
                <div class="w-2 h-2 rounded-full bg-white/80 mr-2 animate-pulse"></div>
                {{ category.product_count }} produk
              </span>
            </div>
            <!-- Popular Category Indicator -->
            <div v-if="category.product_count >= 5" class="absolute top-4 left-4">
              <div class="w-8 h-8 bg-yellow-400 rounded-full flex items-center justify-center shadow-lg animate-bounce">
                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                </svg>
              </div>
            </div>
          </div>

          <!-- Category Info -->
          <div class="relative z-10">
            <div class="flex items-center justify-between mb-3">
              <h3 class="text-lg font-bold text-green-900 group-hover:text-green-800 transition-colors duration-300">{{ category.name }}</h3>
              <span class="text-sm font-medium text-green-600 bg-green-100/80 px-2 py-1 rounded-lg">#{{ category.id }}</span>
            </div>

            <!-- Product Count Progress -->
            <div class="mb-4">
              <div class="flex justify-between items-center mb-2">
                <span class="text-sm text-green-600">Produk</span>
                <span class="text-sm font-semibold text-green-900">{{ category.product_count }}</span>
              </div>
              <div class="w-full bg-green-100 rounded-full h-2">
                <div
                  class="bg-gradient-to-r from-green-500 to-emerald-500 h-2 rounded-full transition-all duration-500"
                  :style="{ width: Math.min((category.product_count / Math.max(...categories.map(c => c.product_count), 1)) * 100, 100) + '%' }"
                ></div>
              </div>
            </div>

            <!-- Status Badge -->
            <div class="flex justify-center">
              <span
                :class="[
                  'inline-flex items-center px-4 py-2 rounded-2xl text-sm font-bold border-2 shadow-lg backdrop-blur-sm transition-all duration-300',
                  category.product_count === 0 ? 'bg-red-500/90 text-white border-red-400 shadow-red-500/25' :
                  category.is_popular ? 'bg-yellow-500/90 text-white border-yellow-400 shadow-yellow-500/25' :
                  'bg-green-500/90 text-white border-green-400 shadow-green-500/25'
                ]"
              >
                {{
                  category.product_count === 0 ? 'Kosong' :
                  category.product_count >= 5 ? 'Populer' : 'Aktif'
                }}
              </span>
            </div>
          </div>

          <!-- Animated Border -->
          <div class="absolute inset-0 rounded-3xl border-2 border-transparent bg-gradient-to-r from-green-500/20 via-emerald-500/20 to-green-500/20 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
        </div>
      </div>

    </main>

    <!-- Add/Edit Category Modal -->
    <div v-if="showAddModal || showEditModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50 animate-fade-in">
      <div class="bg-white rounded-3xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto transform transition-all duration-300 scale-100">
        <div class="p-6 border-b border-green-100 bg-gradient-to-r from-green-50 to-white rounded-t-3xl">
          <h2 class="text-xl font-semibold text-green-900 flex items-center space-x-2">
            <span>{{ showEditModal ? '✏️ Edit Kategori' : '➕ Tambah Kategori Baru' }}</span>
          </h2>
        </div>
        
        <form @submit.prevent="submitCategory" class="p-6 space-y-6">
          <!-- Preview Foto -->
          <div v-if="form.photo_url || imagePreview" class="flex justify-center">
            <div class="relative group">
              <div class="w-32 h-32 bg-gray-100 rounded-2xl overflow-hidden border-2 border-dashed border-green-200 shadow-lg">
                <img 
                  :src="imagePreview || form.photo_url" 
                  alt="Preview Foto Kategori"
                  class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-110"
                >
              </div>
              <button 
                v-if="form.photo_url || imagePreview"
                type="button"
                @click="removePhoto"
                class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full p-1 hover:bg-red-600 transition-all duration-200 transform hover:scale-110 shadow-lg"
                title="Hapus Foto"
              >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
              </button>
            </div>
          </div>

          <div class="grid grid-cols-1 gap-6">
            <!-- Input Foto -->
            <div>
              <label class="block text-sm font-medium text-green-900 mb-3">📷 Foto Kategori</label>
              <div class="border-2 border-dashed border-green-200 rounded-2xl p-6 text-center hover:border-green-300 transition-colors duration-200">
                <input 
                  type="file"
                  ref="fileInput"
                  @change="handleFileUpload"
                  accept="image/*"
                  class="hidden"
                  id="fileInput"
                >
                <label for="fileInput" class="cursor-pointer">
                  <svg class="w-12 h-12 text-green-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                  </svg>
                  <p class="text-green-700 font-medium">Klik untuk upload foto</p>
                  <p class="text-green-500 text-sm mt-1">Format: JPG, PNG, GIF, WebP (Maks. 5MB)</p>
                </label>
              </div>
            </div>
            
            <!-- Nama Kategori -->
            <div>
              <label class="block text-sm font-medium text-green-900 mb-3">🏷️ Nama Kategori</label>
              <input 
                v-model="form.name"
                type="text" 
                required
                class="w-full px-4 py-3 border border-green-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200"
                placeholder="Masukkan nama kategori"
                :class="{ 'border-red-300': form.name && form.name.length < 2 }"
              >
              <p v-if="form.name && form.name.length < 2" class="text-red-500 text-xs mt-1">Nama kategori minimal 2 karakter</p>
            </div>
          </div>
          
          <div class="flex justify-end space-x-3 pt-6 border-t border-green-100">
            <button 
              type="button"
              @click="closeModal"
              class="px-6 py-3 border border-green-200 text-green-700 rounded-xl hover:bg-green-50 transition-all duration-200 hover:scale-105"
            >
              Batal
            </button>
            <button 
              type="submit"
              :disabled="loading || !form.name || form.name.length < 2"
              class="px-6 py-3 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-xl hover:from-green-600 hover:to-green-700 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed hover:scale-105 shadow-lg shadow-green-500/25"
            >
              <span v-if="loading">
                <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Menyimpan...
              </span>
              <span v-else>{{ showEditModal ? '💾 Update' : '💾 Simpan' }}</span>
            </button>
          </div>
        </form>
      </div>
    </div>

 <!-- Delete Confirmation Modal -->
<div v-if="showDeleteModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50 animate-fade-in">
  <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md transform transition-all duration-300 scale-100">
    <div class="p-6 border-b border-red-100 bg-gradient-to-r from-red-50 to-white rounded-t-3xl">
      <h2 class="text-xl font-semibold text-red-900 flex items-center space-x-2">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.35 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
        </svg>
        <span>Konfirmasi Hapus</span>
      </h2>
    </div>
    <div class="p-6">
      <!-- Pesan untuk kategori yang memiliki produk -->
      <div v-if="categoryToDelete?.product_count > 0" class="mb-6">
        <div class="bg-red-50 border border-red-200 rounded-2xl p-4 mb-4">
          <div class="flex items-start space-x-3">
            <div class="flex-shrink-0 w-6 h-6 bg-red-100 rounded-full flex items-center justify-center mt-0.5">
              <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.35 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
              </svg>
            </div>
            <div>
              <h3 class="font-semibold text-red-800 mb-2">Tidak Dapat Dihapus</h3>
              <p class="text-red-700 text-sm">
                Kategori <strong>"{{ categoryToDelete?.name }}"</strong> memiliki 
                <strong>{{ categoryToDelete?.product_count }} produk</strong> dan tidak dapat dihapus.
              </p>
            </div>
          </div>
        </div>
        
        <!-- Solusi alternatif -->
        <div class="bg-yellow-50 border border-yellow-200 rounded-2xl p-4">
          <h4 class="font-medium text-yellow-800 mb-2 flex items-center space-x-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <span>Solusi:</span>
          </h4>
          <ul class="text-yellow-700 text-sm space-y-1">
            <li>• Pindahkan produk ke kategori lain terlebih dahulu</li>
            <li>• Hapus semua produk dalam kategori ini</li>
            <li>• Atau hubungi administrator untuk bantuan</li>
          </ul>
        </div>
      </div>

      <!-- Pesan untuk kategori kosong -->
      <div v-else>
        <p class="text-green-900 mb-4">
          Apakah Anda yakin ingin menghapus kategori <strong>"{{ categoryToDelete?.name }}"</strong>?
        </p>
        <p class="text-sm text-green-600 mb-4 flex items-center space-x-2">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.35 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
          </svg>
          <span>Tindakan ini tidak dapat dibatalkan.</span>
        </p>
      </div>

      <div class="flex justify-end space-x-3 pt-4">
        <button 
          @click="showDeleteModal = false"
          class="px-6 py-2 border border-green-200 text-green-700 rounded-xl hover:bg-green-50 transition-all duration-200 hover:scale-105"
        >
          Tutup
        </button>
        
        <!-- Tombol hapus hanya muncul untuk kategori kosong -->
        <button 
          v-if="categoryToDelete?.product_count === 0"
          @click="confirmDelete"
          :disabled="loading"
          class="px-6 py-2 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-xl hover:from-red-600 hover:to-red-700 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed hover:scale-105 shadow-lg shadow-red-500/25"
        >
          <span v-if="loading">
            <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Menghapus...
          </span>
          <span v-else>🗑️ Hapus</span>
        </button>
      </div>
    </div>
  </div>

    </div>

    <!-- Success Notification -->
    <div v-if="showSuccessNotification" class="fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-xl shadow-lg z-50 animate-slide-in-right">
      <div class="flex items-center space-x-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
        </svg>
        <span>{{ successMessage }}</span>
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
const showSuccessNotification = ref(false)
const searchQuery = ref('')
const filterType = ref('all')
const loading = ref(false)
const imagePreview = ref(null)
const selectedFile = ref(null)
const fileInput = ref(null)
const categoryToDelete = ref(null)
const selectedCategories = ref([])
const selectAll = ref(false)
const successMessage = ref('')

// Data state
const categories = ref([])
const stats = ref({
  totalCategories: 0,
  popularCategories: 0,
  totalProducts: 0,
  emptyCategories: 0
})

// Form state
const form = ref({
  id: null,
  name: '',
  photo_url: null
})

// Constants
const API_BASE_URL = 'http://127.0.0.1:8000/api'

// Computed properties
const filteredCategories = computed(() => {
  let filtered = categories.value

  // Filter by search query
  if (searchQuery.value) {
    filtered = filtered.filter(category => 
      category.name.toLowerCase().includes(searchQuery.value.toLowerCase())
    )
  }

  // Filter by type
  if (filterType.value === 'popular') {
    filtered = filtered.filter(category => category.product_count >= 5)
  } else if (filterType.value === 'empty') {
    filtered = filtered.filter(category => category.product_count === 0)
  }

  return filtered
})

// Watch for select all
watch(selectAll, (newVal) => {
  if (newVal) {
    selectedCategories.value = filteredCategories.value.map(cat => cat.id)
  } else {
    selectedCategories.value = []
  }
})

// Watch for filtered categories changes
watch(filteredCategories, () => {
  selectAll.value = false
})

// Utility functions
const showSuccess = (message) => {
  successMessage.value = message
  showSuccessNotification.value = true
  setTimeout(() => {
    showSuccessNotification.value = false
  }, 3000)
}

// File handling functions
const handleFileUpload = (event) => {
  const file = event.target.files[0]
  if (file) {
    // Validasi ukuran file (max 5MB)
    if (file.size > 5 * 1024 * 1024) {
      showToast('Ukuran file maksimal 5MB', 'error')
      resetFileInput()
      return
    }

    // Validasi tipe file
    if (!file.type.startsWith('image/')) {
      showToast('File harus berupa gambar', 'error')
      resetFileInput()
      return
    }

    selectedFile.value = file
    
    // Create preview
    const reader = new FileReader()
    reader.onload = (e) => {
      imagePreview.value = e.target.result
    }
    reader.readAsDataURL(file)
  }
}

const removePhoto = () => {
  selectedFile.value = null
  imagePreview.value = null
  form.value.photo_url = null
  resetFileInput()
}

const resetFileInput = () => {
  if (fileInput.value) {
    fileInput.value.value = ''
  }
}

// API functions
const loadCategories = async () => {
  try {
    loading.value = true
    console.log('🔄 Loading categories...')

    const response = await $fetch(`${API_BASE_URL}/categories`, {
      method: 'GET',
      headers: {
        'Content-Type': 'application/json'
      }
    })

    console.log('📦 Categories response:', response)

    if (response?.success) {
      categories.value = response.data || []
      calculateStats()
      console.log('✅ Categories loaded:', categories.value.length)
    } else {
      console.error('❌ Categories response not successful')
      categories.value = []
      calculateStats()
    }
  } catch (error) {
    console.error('🚨 Error loading categories:', error)
    categories.value = []
    calculateStats()
  } finally {
    loading.value = false
  }
}

const submitCategory = async () => {
  try {
    loading.value = true
    
    // Validasi form dengan detail
    console.log('📝 Form validation starting:', {
      name: form.value.name,
      nameLength: form.value.name?.length || 0,
      id: form.value.id,
      hasImage: !!selectedFile.value,
      mode: showEditModal.value ? 'edit' : 'create'
    })
    
    if (!form.value.name || form.value.name.trim().length < 2) {
      showToast('Nama kategori harus diisi (minimal 2 karakter)', 'error')
      loading.value = false
      return
    }

    // Create FormData untuk support file upload
    const formData = new FormData()
    const trimmedName = form.value.name.trim()
    
    // Tambahkan field form ke FormData
    formData.append('name', trimmedName)
    console.log('✅ Appended name:', trimmedName)

    // Tambahkan file jika ada
    if (selectedFile.value) {
      console.log('📸 File details:', {
        name: selectedFile.value.name,
        size: selectedFile.value.size,
        type: selectedFile.value.type
      })
      formData.append('image', selectedFile.value)
    } else {
      console.log('⚠️ No image file selected')
    }

    // Debug FormData entries
    const formDataEntries = {}
    for (let [key, value] of formData.entries()) {
      if (value instanceof File) {
        formDataEntries[key] = `File: ${value.name} (${value.size} bytes, ${value.type})`
      } else {
        formDataEntries[key] = value
      }
    }
    console.log('📋 FormData entries:', formDataEntries)

    if (showEditModal.value) {
      // Update category dengan FormData
      console.log(`🔄 Updating category ${form.value.id}`)
      
      try {
        const updateUrl = `${API_BASE_URL}/categories/${form.value.id}?_method=PUT`
        console.log('📡 Update URL:', updateUrl)
        
        const response = await $fetch(updateUrl, {
          method: 'POST',
          body: formData
        })

        console.log('✅ Update response:', response)

        if (response?.success) {
          console.log('✅ Category updated')
          await loadCategories()
          closeModal()
          showSuccess('Kategori berhasil diupdate!')
        } else {
          showToast(response?.message || 'Gagal mengupdate kategori', 'error')
        }
      } catch (error) {
        console.error('❌ UPDATE API Error Details:', {
          status: error.status,
          statusCode: error.statusCode,
          message: error.message,
          data: error.data
        })
        showToast('Gagal memperbarui kategori: ' + (error.data?.message || error.message), 'error')
      }
    } else {
      // Create new category dengan FormData
      console.log('🆕 Creating new category')
      
      try {
        const createUrl = `${API_BASE_URL}/categories`
        console.log('📡 Create URL:', createUrl)
        console.log('📊 Request method: POST')
        
        const response = await $fetch(createUrl, {
          method: 'POST',
          body: formData
        })

        console.log('✅ Create response:', response)

        if (response?.success) {
          console.log('✅ Category created')
          await loadCategories()
          closeModal()
          showSuccess('Kategori berhasil dibuat!')
        } else {
          showToast(response?.message || 'Gagal membuat kategori', 'error')
        }
      } catch (apiError) {
        console.error('❌ CREATE API Error Details:', {
          status: apiError.status,
          statusCode: apiError.statusCode,
          message: apiError.message,
          data: apiError.data,
          cause: apiError.cause
        })
        
        if (apiError.statusCode === 422) {
          console.log('⚠️ Validation Error - Check form data against backend schema')
          console.log('📋 Response data:', apiError.data)
          showToast('Data kategori tidak valid. Periksa kembali input Anda.', 'error')
        } else if (apiError.statusCode === 500) {
          console.log('⚠️ Server Error - Check backend logs untuk detail error')
          console.log('📋 Response:', apiError.data)
          showToast('Terjadi kesalahan di server. Silakan coba lagi atau hubungi admin.', 'error')
        } else if (apiError.statusCode === 413) {
          console.log('⚠️ File too large')
          showToast('File terlalu besar. Gunakan file maksimal 5MB.', 'error')
        } else {
          showToast(apiError.data?.message || `Gagal membuat kategori (Error ${apiError.statusCode})`, 'error')
        }
        
        throw apiError
      }
    }
  } catch (error) {
    console.error('🚨 Error submitting category:', error)
    if (!showToast.called) {
      showToast('Terjadi kesalahan saat menyimpan kategori', 'error')
    }
  } finally {
    loading.value = false
  }
}

// Fungsi untuk mengecek apakah kategori bisa dihapus
const canDeleteCategory = (category) => {
  return category.product_count === 0
}

const deleteCategory = (categoryId) => {
  const category = categories.value.find(cat => cat.id === categoryId)
  categoryToDelete.value = category
  
  // Cek apakah kategori memiliki produk
  if (!canDeleteCategory(category)) {
    console.log(`❌ Cannot delete category "${category.name}" - has ${category.product_count} products`)
    showDeleteModal.value = true
    return
  }
  
  // Jika kategori kosong, langsung tampilkan konfirmasi hapus
  showDeleteModal.value = true
}

const confirmDelete = async () => {
  if (!categoryToDelete.value) return

  // Validasi ulang sebelum menghapus
  if (!canDeleteCategory(categoryToDelete.value)) {
    showToast('Kategori tidak dapat dihapus karena masih memiliki produk', 'error')
    showDeleteModal.value = false
    return
  }

  try {
    loading.value = true
    const response = await $fetch(`${API_BASE_URL}/categories/${categoryToDelete.value.id}`, {
      method: 'DELETE',
      headers: {
        'Content-Type': 'application/json'
      }
    })

    if (response?.success) {
      console.log('✅ Category deleted')
      await loadCategories()
      showDeleteModal.value = false
      categoryToDelete.value = null
      showSuccess('Kategori berhasil dihapus!')
    } else {
      showToast(response?.message || 'Gagal menghapus kategori', 'error')
    }
  } catch (error) {
    console.error('🚨 Error deleting category:', error)
    showToast('Terjadi kesalahan saat menghapus kategori', 'error')
  } finally {
    loading.value = false
  }
}

// Update bulk delete untuk hanya menghapus kategori kosong
const bulkDelete = async () => {
  if (selectedCategories.value.length === 0) return

  // Filter hanya kategori yang bisa dihapus (kosong)
  const deletableCategories = selectedCategories.value.filter(categoryId => {
    const category = categories.value.find(cat => cat.id === categoryId)
    return category && category.product_count === 0
  })

  const nonDeletableCategories = selectedCategories.value.filter(categoryId => {
    const category = categories.value.find(cat => cat.id === categoryId)
    return category && category.product_count > 0
  })

  // Tampilkan warning untuk kategori yang tidak bisa dihapus
  if (nonDeletableCategories.length > 0) {
    const nonDeletableNames = nonDeletableCategories.map(categoryId => {
      const category = categories.value.find(cat => cat.id === categoryId)
      return category?.name
    }).filter(Boolean)
    
    showToast(
      `${nonDeletableCategories.length} kategori tidak dapat dihapus karena masih memiliki produk: ${nonDeletableNames.join(', ')}`,
      'warning'
    )
  }

  // Jika tidak ada kategori yang bisa dihapus, berhenti
  if (deletableCategories.length === 0) {
    selectedCategories.value = []
    return
  }

  // Konfirmasi untuk kategori yang bisa dihapus
  if (!confirm(`Apakah Anda yakin ingin menghapus ${deletableCategories.length} kategori?`)) {
    return
  }

  try {
    loading.value = true
    const response = await $fetch(`${API_BASE_URL}/categories/bulk-delete`, {
      method: 'POST',
      body: {
        category_ids: deletableCategories
      }
    })

    if (response?.success) {
      console.log('✅ Categories bulk deleted')
      await loadCategories()
      selectedCategories.value = []
      showSuccess(`Berhasil menghapus ${response.data.deleted_count} kategori!`)
    } else {
      showToast(response?.message || 'Gagal menghapus kategori', 'error')
    }
  } catch (error) {
    console.error('🚨 Error bulk deleting categories:', error)
    showToast('Terjadi kesalahan saat menghapus kategori', 'error')
  } finally {
    loading.value = false
  }
}

const editCategory = (category) => {
  console.log('✏️ Editing category:', category)
  
  form.value = { 
    id: category.id,
    name: category.name,
    photo_url: category.photo_url
  }
  
  selectedFile.value = null
  imagePreview.value = null
  showEditModal.value = true
  
  console.log('📝 Form data set:', form.value)
}

const viewCategory = (category) => {
  // Implement view category details
  console.log('👁️ Viewing category:', category)
  showToast(`Melihat detail kategori: ${category.name}`, 'info')
}

const closeModal = () => {
  showAddModal.value = false
  showEditModal.value = false
  showDeleteModal.value = false
  categoryToDelete.value = null
  resetForm()
}

const resetForm = () => {
  form.value = {
    id: null,
    name: '',
    photo_url: null
  }
  selectedFile.value = null
  imagePreview.value = null
  resetFileInput()
}

const calculateStats = () => {
  const totalCategories = categories.value.length
  const popularCategories = categories.value.filter(cat => cat.product_count >= 5).length
  const totalProducts = categories.value.reduce((sum, cat) => sum + cat.product_count, 0)
  const emptyCategories = categories.value.filter(cat => cat.product_count === 0).length

  stats.value = {
    totalCategories,
    popularCategories,
    totalProducts,
    emptyCategories
  }
}

// Toast notification function dengan support untuk warning
const showToast = (message, type = 'info') => {
  // Hapus toast sebelumnya jika ada
  const existingToasts = document.querySelectorAll('.custom-toast')
  existingToasts.forEach(toast => toast.remove())
  
  const toast = document.createElement('div')
  toast.className = `custom-toast fixed top-4 right-4 px-6 py-3 rounded-xl shadow-lg z-50 transition-all duration-300 ${
    type === 'success' ? 'bg-green-500 text-white' :
    type === 'error' ? 'bg-red-500 text-white' :
    type === 'warning' ? 'bg-yellow-500 text-white' :
    type === 'info' ? 'bg-blue-500 text-white' :
    'bg-gray-500 text-white'
  }`
  toast.textContent = message
  toast.style.transform = 'translateX(100%)'
  
  document.body.appendChild(toast)
  
  // Animasi masuk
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
  }, 5000) // Toast lebih lama untuk warning
}

// Lifecycle
onMounted(() => {
  console.log('📦 Categories page mounted')
  loadCategories()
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

/* Enhanced slide animations */
@keyframes slide-up {
  from {
    opacity: 0;
    transform: translateY(30px) scale(0.95);
  }
  to {
    opacity: 1;
    transform: translateY(0) scale(1);
  }
}

@keyframes slide-in-right {
  from {
    opacity: 0;
    transform: translateX(50px) scale(0.95);
  }
  to {
    opacity: 1;
    transform: translateX(0) scale(1);
  }
}

.animate-fade-in {
  animation: fade-in-up 0.6s ease-out;
}

.animate-slide-up {
  animation: slide-up 0.7s ease-out;
}

.animate-slide-in-right {
  animation: slide-in-right 0.4s ease-out;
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

/* Enhanced file input styling */
input[type="file"]::file-selector-button {
  border: none;
  background: linear-gradient(135deg, #dcfce7, #bbf7d0);
  color: #15803d;
  padding: 10px 18px;
  border-radius: 12px;
  cursor: pointer;
  font-weight: 600;
  font-size: 0.875rem;
  transition: all 0.3s ease;
  box-shadow: 0 2px 8px rgba(34, 197, 94, 0.2);
  margin-right: 1rem;
}

input[type="file"]::file-selector-button:hover {
  background: linear-gradient(135deg, #bbf7d0, #a7f3d0);
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(34, 197, 94, 0.3);
}

/* Premium toast styles */
.custom-toast {
  transition: transform 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
  backdrop-filter: blur(8px);
  border: 1px solid rgba(255, 255, 255, 0.2);
  max-width: 400px;
  word-wrap: break-word;
}

/* Enhanced disabled state untuk tombol hapus */
button:disabled {
  opacity: 0.6;
  cursor: not-allowed;
  filter: grayscale(50%);
  transform: none !important;
}

/* Advanced hover effects with micro-animations */
button:hover:not(:disabled) {
  transform: translateY(-2px);
}

/* Enhanced warning styles with glass effect */
.bg-yellow-50 {
  background: rgba(254, 252, 232, 0.8);
  backdrop-filter: blur(8px);
}

.border-yellow-200 {
  border-color: rgba(254, 240, 138, 0.6);
}

.text-yellow-800 {
  color: #92400e;
}

.text-yellow-700 {
  color: #a16207;
}

/* Advanced focus states */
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

.glow-yellow {
  box-shadow: 0 0 20px rgba(245, 158, 11, 0.3);
}

.glow-yellow:hover {
  box-shadow: 0 0 30px rgba(245, 158, 11, 0.5);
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

/* Enhanced checkbox animations */
input[type="checkbox"] {
  transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

input[type="checkbox"]:checked {
  transform: scale(1.1);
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

/* Enhanced star animation for popular categories */
@keyframes star-twinkle {
  0%, 100% {
    opacity: 1;
    transform: scale(1);
  }
  50% {
    opacity: 0.7;
    transform: scale(1.2);
  }
}

.star-popular {
  animation: star-twinkle 2s ease-in-out infinite;
}

/* Advanced empty state styling */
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
</style>