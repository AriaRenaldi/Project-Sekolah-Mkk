<template>
  <div class="min-h-screen bg-gradient-to-br from-gray-50 to-green-50">
    <!-- Loading Screen -->
    <LoadingScreen
      :show="loading"
      title="Memproses Pembayaran"
      message="Mohon tunggu sebentar, transaksi sedang diproses..."
    />
    <!-- Header -->
    <header class="bg-white/90 backdrop-blur-lg shadow-md border-b border-green-200 sticky top-0 z-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
          <div class="flex items-center">
            <NuxtLink to="/kasir/products" class="flex items-center space-x-3 group">
              <div class="w-10 h-10 bg-green-600 rounded-2xl flex items-center justify-center shadow-md ring-2 ring-white group-hover:scale-105 transition-transform duration-200">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                </svg>
              </div>
              <h1 class="text-2xl font-bold text-green-600 group-hover:scale-105 transition-transform duration-200">Pembayaran</h1>
            </NuxtLink>
          </div>
          <div class="text-lg font-semibold text-gray-800 bg-green-100 px-4 py-2 rounded-xl">Checkout</div>
        </div>
      </div>
    </header>

    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Progress Steps -->
      <div class="mb-8">
        <div class="flex items-center justify-center space-x-4">
          <div class="flex items-center">
            <div class="w-10 h-10 bg-green-600 text-white rounded-full flex items-center justify-center font-semibold shadow-md transition-all duration-200">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
              </svg>
            </div>
            <div class="ml-3 text-sm font-medium text-gray-800">Keranjang</div>
          </div>
          <div class="w-16 h-1 bg-gradient-to-r from-green-500 to-green-400 rounded-full"></div>
          <div class="flex items-center">
            <div class="w-10 h-10 bg-green-600 text-white rounded-full flex items-center justify-center font-semibold shadow-md transition-all duration-200">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
              </svg>
            </div>
            <div class="ml-3 text-sm font-medium text-gray-800">Checkout</div>
          </div>
          <div class="w-16 h-1 bg-gradient-to-r from-green-300 to-green-200 rounded-full"></div>
          <div class="flex items-center">
            <div class="w-10 h-10 bg-green-200 text-green-800 rounded-full flex items-center justify-center font-semibold shadow-md transition-all duration-200">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </div>
            <div class="ml-3 text-sm font-medium text-gray-600">Selesai</div>
          </div>
        </div>
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Order Summary -->
        <div class="lg:col-span-2">
          <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6 hover:shadow-xl transition-all duration-200">
            <div class="flex items-center justify-between mb-6">
              <h2 class="text-2xl font-bold text-gray-800">Ringkasan Pesanan</h2>
              <div class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-medium">
                {{ cartItems.length }} item
              </div>
            </div>
            
            <div v-if="cartItems.length === 0" class="text-center py-12">
              <div class="w-24 h-24 bg-green-100 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-md">
                <svg class="w-12 h-12 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
              </div>
              <h3 class="text-xl font-semibold text-gray-800 mb-3">Keranjang Kosong</h3>
              <p class="text-gray-600 mb-6 max-w-sm mx-auto">Belum ada produk dalam keranjang belanja Anda</p>
              <NuxtLink 
                to="/kasir/products"
                class="inline-flex items-center bg-green-600 text-white px-8 py-3 rounded-xl hover:bg-green-700 transition-all duration-200 shadow-md hover:shadow-lg font-semibold"
              >
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Mulai Belanja
              </NuxtLink>
            </div>

            <div v-else class="space-y-4">
              <div 
                v-for="item in cartItems" 
                :key="item.id"
                class="group bg-gray-50 rounded-2xl border border-gray-200 hover:shadow-md hover:border-green-200 transition-all duration-200 p-4"
              >
                <div class="flex items-center space-x-4">
                  <!-- Product Image -->
                  <div class="flex-shrink-0 relative">
                    <div class="w-20 h-20 bg-green-600 rounded-xl overflow-hidden shadow-md ring-2 ring-green-200/50 group-hover:ring-green-300/50 transition-all duration-200">
                      <img 
                        v-if="item.photo_url"
                        :src="item.photo_url" 
                        :alt="item.name"
                        class="w-full h-full object-cover"
                      >
                      <div v-else class="w-full h-full flex items-center justify-center bg-green-300">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                      </div>
                    </div>
                    <div class="absolute -top-2 -right-2 bg-green-600 text-white text-xs font-bold rounded-full w-6 h-6 flex items-center justify-center shadow-md">
                      {{ item.quantity }}
                    </div>
                    
                    <!-- Pre-order Badge -->
                    <div v-if="item.is_pre_order" class="absolute -bottom-2 -left-2">
                      <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold bg-purple-100 text-purple-800 border border-purple-200 shadow-sm">
                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        PRE-ORDER
                      </span>
                    </div>
                  </div>
                  
                  <!-- Product Info -->
                  <div class="flex-1 min-w-0">
                    <div class="flex justify-between items-start">
                      <div>
                        <h3 class="text-lg font-semibold text-gray-800 truncate">{{ item.name }}</h3>
                        <p class="text-gray-600 text-sm mt-1">{{ item.category_name || 'Tidak Diketahui' }}</p>
                        
                        <!-- Estimasi Info - PERBAIKAN -->
                        <div class="mt-2">
                          <span 
                            v-if="item.is_pre_order || item.availability === 'tidaktersedia' || item.stock <= 0"
                            class="inline-flex items-center text-xs text-purple-600 bg-purple-50 px-2 py-1 rounded-lg"
                          >
                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Estimasi: 7 Hari Kerja / 7 Hari Dapat Diambil
                          </span>
                          <span 
                            v-else
                            class="inline-flex items-center text-xs text-green-600 bg-green-50 px-2 py-1 rounded-lg"
                          >
                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Langsung Ambil
                          </span>
                        </div>
                      </div>
                      <div class="text-right">
                        <p class="text-xl font-bold text-gray-800">Rp {{ formatCurrency(item.price * item.quantity) }}</p>
                        <p class="text-gray-600 text-sm">@ Rp {{ formatCurrency(item.price) }}</p>
                      </div>
                    </div>
                    
                    <!-- Stock Info -->
                    <div class="flex items-center justify-between mt-3">
                      <div class="flex items-center space-x-2">
                        <div :class="[
                          'w-2 h-2 rounded-full',
                          item.stock <= 5 ? 'bg-red-400' :
                          item.stock <= 10 ? 'bg-orange-400' :
                          'bg-green-400'
                        ]"></div>
                        <span class="text-xs text-gray-600">
                          Stok: {{ item.stock }} tersisa
                        </span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Payment Summary -->
        <div class="lg:col-span-1">
          <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6 sticky top-24 hover:shadow-xl transition-all duration-200">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Total Pembayaran</h2>
            
            <!-- Price Breakdown -->
            <div class="space-y-4 mb-6">
              <div class="flex justify-between items-center py-2">
                <span class="text-gray-700 font-medium">Subtotal:</span>
                <span class="text-gray-800 font-semibold">Rp {{ formatCurrency(cartTotal) }}</span>
              </div>
              <div class="flex justify-between items-center py-2">
                <span class="text-gray-700 font-medium">Pajak (10%):</span>
                <span class="text-gray-800 font-semibold">Rp {{ formatCurrency(taxAmount) }}</span>
              </div>
              <div class="border-t border-gray-200 pt-4">
                <div class="flex justify-between items-center text-lg">
                  <span class="font-bold text-gray-800">Total:</span>
                  <span class="font-bold text-2xl text-green-600">Rp {{ formatCurrency(grandTotal) }}</span>
                </div>
              </div>
            </div>

            <!-- Payment Method -->
            <div class="mb-6">
              <label class="block text-sm font-medium text-gray-800 mb-4">Metode Pembayaran</label>
              <div class="space-y-3">
                <label class="flex items-center space-x-4 p-4 border-2 border-gray-300 rounded-2xl cursor-pointer hover:bg-blue-50 hover:border-green-300 transition-all duration-200 group"
                  :class="{ 'border-[#264598] bg-blue-50': paymentMethod === 'cash' }">
                  <input
                    v-model="paymentMethod"
                    type="radio"
                    value="cash"
                    class="text-[#264598] focus:ring-[#264598] transform scale-125"
                  >
                  <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-200">
                    <svg class="w-6 h-6 text-[#264598]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                    </svg>
                  </div>
                  <div>
                    <span class="text-gray-800 font-medium block">Tunai</span>
                    <span class="text-gray-600 text-sm">Bayar dengan uang tunai</span>
                  </div>
                </label>
              </div>
            </div>

            <!-- Cash Payment -->
            <div v-if="paymentMethod === 'cash'" class="mb-6">
              <label class="block text-sm font-medium text-gray-800 mb-3">Jumlah Uang</label>
              <div class="relative">
                <span class="absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-600 font-medium">Rp</span>
                <input 
                  v-model="cashAmount"
                  type="number"
                  min="0"
                  class="w-full pl-12 pr-4 py-4 border-2 border-gray-300 rounded-2xl focus:ring-2 focus:ring-[#264598] focus:border-[#166534] bg-white text-lg font-semibold text-gray-800 transition-all duration-200"
                  placeholder="0"
                >
              </div>
              <div v-if="cashAmount > 0" class="mt-3 p-3 bg-blue-50 rounded-xl border border-blue-200">
                <div class="flex justify-between items-center">
                  <span class="text-blue-700 font-medium">Kembalian:</span>
                  <span class="text-lg font-bold text-blue-900">Rp {{ formatCurrency(changeAmount) }}</span>
                </div>
                <div v-if="changeAmount < 0" class="mt-2 text-sm text-red-600 font-medium">
                  ❌ Uang tidak cukup
                </div>
                <div v-else class="mt-2 text-sm text-green-600">
                  ✅ Pembayaran mencukupi
                </div>
              </div>
            </div>

            <!-- Action Buttons -->
            <div class="space-y-3">
              <button 
                @click="processPayment"
                :disabled="!canProcessPayment"
                :class="[
                  'w-full py-4 px-6 rounded-2xl font-bold text-lg transition-all duration-200 transform',
                  canProcessPayment 
                    ? 'bg-[#264598] text-white hover:bg-blue-700 hover:scale-105 shadow-md hover:shadow-lg' 
                    : 'bg-gray-300 text-gray-500 cursor-not-allowed'
                ]"
              >
                <span v-if="loading" class="flex items-center justify-center">
                  <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                  </svg>
                  Memproses...
                </span>
                <span v-else>
                  💳 Proses Pembayaran
                </span>
              </button>

              <NuxtLink 
                to="/kasir/products"
                class="block w-full text-center py-3 border-2 border-gray-300 text-gray-700 rounded-2xl hover:bg-gray-50 hover:border-gray-400 hover:scale-105 transition-all duration-200 font-semibold"
              >
                ← Kembali ke Produk
              </NuxtLink>
            </div>
          </div>
        </div>
      </div>
    </main>

    <!-- Success Modal - PERBAIKAN DENGAN MENYIMPAN DATA SEMENTARA -->
    <div v-if="showSuccessModal" class="fixed inset-0 z-50 flex items-center justify-center p-4">
      <!-- Backdrop -->
      <div class="absolute inset-0 bg-gradient-to-br from-blue-600/20 to-blue-700/20 backdrop-blur-sm" @click="showSuccessModal = false"></div>

      <div class="relative bg-white backdrop-blur-lg rounded-2xl shadow-xl border-2 border-gray-200 w-full max-w-md max-h-[90vh] overflow-y-auto">
        <!-- Header -->
        <div class="p-6 border-b border-gray-200 sticky top-0 bg-white z-10">
          <div class="flex items-center justify-center space-x-3">
            <div class="w-12 h-12 bg-[#264598] rounded-2xl flex items-center justify-center shadow-md">
              <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
              </svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-800">Pembayaran Berhasil!</h2>
          </div>
        </div>
        
        <!-- Content - Gunakan data dari transactionResult -->
        <div v-if="transactionResult" class="p-6">
          <div class="text-center mb-6">
            <p class="text-gray-600 text-lg font-medium">Transaksi telah berhasil diproses</p>
          </div>

          <!-- Transaction Details -->
          <div class="space-y-4 mb-6 p-4 bg-blue-50 rounded-2xl border border-blue-200">
            <div class="flex justify-between items-center">
              <span class="text-gray-700 font-medium">Subtotal:</span>
              <span class="font-semibold text-gray-800">Rp {{ formatCurrency(transactionResult.cartTotal) }}</span>
            </div>
            <div class="flex justify-between items-center">
              <span class="text-gray-700 font-medium">Pajak (10%):</span>
              <span class="font-semibold text-gray-800">Rp {{ formatCurrency(transactionResult.taxAmount) }}</span>
            </div>
            <div class="flex justify-between items-center border-t border-gray-300 pt-2">
              <span class="text-gray-700 font-medium">Total Pembayaran:</span>
              <span class="font-bold text-gray-800 text-lg">Rp {{ formatCurrency(transactionResult.grandTotal) }}</span>
            </div>
            <div class="flex justify-between items-center">
              <span class="text-gray-700 font-medium">Metode:</span>
              <span class="font-semibold text-gray-800">{{ transactionResult.paymentMethod === 'cash' ? 'Tunai' : 'Transfer' }}</span>
            </div>
            <div v-if="transactionResult.paymentMethod === 'cash'" class="flex justify-between items-center">
              <span class="text-gray-700 font-medium">Uang Tunai:</span>
              <span class="font-semibold text-gray-800">Rp {{ formatCurrency(transactionResult.cashAmount) }}</span>
            </div>
            <div v-if="transactionResult.paymentMethod === 'cash'" class="flex justify-between items-center">
              <span class="text-gray-700 font-medium">Kembalian:</span>
              <span class="font-bold text-green-600">Rp {{ formatCurrency(transactionResult.changeAmount) }}</span>
            </div>
          </div>

          <!-- Items List with Status -->
          <div class="mb-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-3">Detail Produk:</h3>
            <div class="space-y-3 max-h-60 overflow-y-auto pr-2 custom-scrollbar">
              <div 
                v-for="item in transactionResult.cartItems" 
                :key="item.id"
                class="bg-gray-50 rounded-xl p-3 border border-gray-200"
              >
                <div class="flex justify-between items-start mb-2">
                  <div class="flex-1">
                    <p class="font-semibold text-gray-800">{{ item.name }}</p>
                    <p class="text-sm text-gray-600">{{ item.quantity }} x Rp {{ formatCurrency(item.price) }}</p>
                  </div>
                  <div class="text-right">
                    <p class="font-bold text-gray-800">Rp {{ formatCurrency(item.price * item.quantity) }}</p>
                  </div>
                </div>
                
                <!-- Status Badge -->
                <div class="mt-2">
                  <span 
                    v-if="item.is_pre_order || item.availability === 'tidaktersedia' || item.stock <= 0"
                    class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold bg-purple-100 text-purple-800 border border-purple-200"
                  >
                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    PRE-ORDER - 7 Hari Kerja / 7 Hari Dapat Diambil
                  </span>
                  <span 
                    v-else
                    class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-800 border border-green-200"
                  >
                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    LANGSUNG DIAMBIL
                  </span>
                </div>
              </div>
            </div>
          </div>

          <!-- Pickup Summary -->
          <div class="mb-6 p-4 bg-green-50 rounded-2xl border border-green-200">
            <div class="flex items-center space-x-2 mb-2">
              <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
              <h4 class="font-semibold text-green-800">Informasi Pengambilan</h4>
            </div>
            <div class="space-y-2">
              <p v-if="transactionResult.hasPreOrderItems" class="text-sm text-purple-700">
                • {{ transactionResult.preOrderCount }} produk PRE-ORDER dapat diambil dalam 7 Hari Kerja / 7 Hari Dapat Diambil
              </p>
              <p v-if="transactionResult.hasInstantItems" class="text-sm text-green-700">
                • {{ transactionResult.instantCount }} produk bisa langsung diambil
              </p>
              <p v-if="!transactionResult.hasPreOrderItems && !transactionResult.hasInstantItems" class="text-sm text-gray-600">
                • Semua produk bisa langsung diambil
              </p>
            </div>
          </div>

          <!-- Total Ringkasan -->
          <div class="mb-6 p-4 bg-gray-50 rounded-2xl border border-gray-200">
            <div class="flex justify-between items-center font-bold text-lg">
              <span class="text-gray-800">TOTAL BAYAR:</span>
              <span class="text-green-600">Rp {{ formatCurrency(transactionResult.grandTotal) }}</span>
            </div>
          </div>

          <!-- Action Buttons -->
          <div class="flex space-x-3">
            <button 
              @click="printReceipt"
              class="flex-1 px-4 py-3 border-2 border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 hover:border-gray-400 hover:scale-105 transition-all duration-200 font-semibold flex items-center justify-center space-x-2"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
              </svg>
              <span>Cetak Struk</span>
            </button>
            <button 
              @click="finishTransaction"
              class="flex-1 px-4 py-3 bg-green-600 text-white rounded-xl hover:bg-green-700 hover:scale-105 transition-all duration-200 font-semibold flex items-center justify-center space-x-2"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
              </svg>
              <span>Selesai</span>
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

// Composables
const { user } = useAuth()

// Reactive state
const cartItems = ref([])
const paymentMethod = ref('cash')
const cashAmount = ref(0)
const showSuccessModal = ref(false)
const loading = ref(false)
const transactionResult = ref(null) // Untuk menyimpan data transaksi yang berhasil

// Constants
const API_BASE_URL = 'http://127.0.0.1:8000/api'
const ESTIMATE = {
  INSTANT: 'langsung_ambil',
  SEVEN_DAYS: '7_hari_kerja'
}

// Computed properties
const cartTotal = computed(() => {
  return cartItems.value.reduce((total, item) => total + (item.price * item.quantity), 0)
})

const taxAmount = computed(() => {
  return cartTotal.value * 0.1 // 10% pajak
})

const grandTotal = computed(() => {
  return cartTotal.value + taxAmount.value
})

const changeAmount = computed(() => {
  if (paymentMethod.value !== 'cash' || cashAmount.value <= 0) return 0
  return cashAmount.value - grandTotal.value
})

const canProcessPayment = computed(() => {
  if (cartItems.value.length === 0) return false
  if (paymentMethod.value === 'cash') {
    return cashAmount.value >= grandTotal.value
  }
  return true
})

// Pre-order computed properties
// Item is considered pre-order if: is_pre_order=true OR availability=tidaktersedia OR stock<=0
const hasPreOrderItems = computed(() => {
  return cartItems.value.some(item => item.is_pre_order === true || item.availability === 'tidaktersedia' || item.stock <= 0)
})

const hasInstantItems = computed(() => {
  return cartItems.value.some(item => item.is_pre_order !== true && item.availability !== 'tidaktersedia' && item.stock > 0)
})

const preOrderCount = computed(() => {
  return cartItems.value.filter(item => item.is_pre_order === true || item.availability === 'tidaktersedia' || item.stock <= 0).length
})

const instantCount = computed(() => {
  return cartItems.value.filter(item => item.is_pre_order !== true && item.availability !== 'tidaktersedia' && item.stock > 0).length
})

// Utility functions
const formatCurrency = (amount) => {
  if (!amount && amount !== 0) return '0'
  return new Intl.NumberFormat('id-ID').format(amount)
}

// Get consistent cashier identifier
const getCashierIdentifier = (user) => {
  if (!user) return 'Kasir Aktif'
  return user.username || user.name || user.email?.split('@')[0] || 'Kasir Aktif'
}

const loadCartFromLocalStorage = () => {
  try {
    const savedCart = localStorage.getItem('cartItems')
    if (savedCart) {
      const parsedCart = JSON.parse(savedCart)
      
      console.log('📦 Raw cart data from localStorage:', parsedCart)
      
      // Pastikan setiap item memiliki properti is_pre_order dan availability
      cartItems.value = parsedCart.map(item => {
        // Konversi ke boolean dengan benar
        const isPreOrder = item.is_pre_order === true || item.is_pre_order === 1 || item.is_pre_order === '1' || item.is_pre_order === 'true'
        const availability = item.availability || 'tersedia'
        
        console.log(`🔍 Item: ${item.name}, original is_pre_order: ${item.is_pre_order}, converted: ${isPreOrder}, availability: ${availability}`)
        
        return {
          ...item,
          is_pre_order: isPreOrder,
          availability: availability
        }
      })
      
      console.log('🛒 Processed cart items:', cartItems.value.map(item => ({
        name: item.name,
        price: item.price,
        quantity: item.quantity,
        total: item.price * item.quantity,
        is_pre_order: item.is_pre_order,
        status: item.is_pre_order ? 'PRE-ORDER' : 'REGULER'
      })))
    } else {
      console.log('⚠️ No cart items found in localStorage')
    }
  } catch (error) {
    console.error('❌ Error loading cart:', error)
    cartItems.value = []
  }
}

const clearCart = () => {
  cartItems.value = []
  localStorage.removeItem('cartItems')
  localStorage.removeItem('kasir_cart')
}

// Payment processing
const processPayment = async () => {
  if (!canProcessPayment.value) return

  try {
    loading.value = true

    const transactionDate = new Date().toISOString().split('T')[0]
    const cashierId = user.value?.id || 1
    const cashierIdentifier = getCashierIdentifier(user.value)

    // Hitung total profit
    const totalProfit = cartItems.value.reduce((total, item) => {
      const profitPerItem = (item.price - (item.cost_price || 0))
      return total + (profitPerItem * item.quantity)
    }, 0)

    console.log('📝 Processing payment:', {
      cartTotal: cartTotal.value,
      taxAmount: taxAmount.value,
      grandTotal: grandTotal.value,
      cashAmount: cashAmount.value,
      changeAmount: changeAmount.value
    })

    // Buat record transaksi
    const transactionRecord = {
      id_transaksi: Date.now(),
      transaction_date: transactionDate,
      total_amount: grandTotal.value.toString(),
      total_profit: totalProfit.toString(),
      cashier_name: cashierIdentifier,
      cashier_id: cashierId,
      payment_method: paymentMethod.value,
      cash_amount: paymentMethod.value === 'cash' ? cashAmount.value : null,
      change_amount: paymentMethod.value === 'cash' ? changeAmount.value : null,
      created_at: new Date().toISOString(),
      updated_at: new Date().toISOString(),
      has_pre_order: hasPreOrderItems.value,
      pre_order_count: preOrderCount.value,
      has_instant_items: hasInstantItems.value,
      instant_count: instantCount.value,
      cart_items: cartItems.value.map(item => {
        const isPreOrder = item.is_pre_order === true || item.availability === 'tidaktersedia' || item.stock <= 0
        return {
          id: item.id,
          name: item.name,
          price: item.price,
          quantity: item.quantity,
          cost_price: item.cost_price || 0,
          photo_url: item.photo_url,
          category_name: item.category_name,
          stock: item.stock,
          availability: item.availability,
          is_pre_order: isPreOrder,
          estimate: isPreOrder ? ESTIMATE.SEVEN_DAYS : ESTIMATE.INSTANT,
          estimate_text: isPreOrder ? '7 Hari Kerja / 7 Hari Dapat Diambil' : 'Langsung Ambil'
        }
      })
    }

    // Simpan ke localStorage
    const existingTransactions = JSON.parse(localStorage.getItem('transactions') || '[]')
    existingTransactions.push(transactionRecord)
    localStorage.setItem('transactions', JSON.stringify(existingTransactions))

    // Update stok produk
    for (const item of cartItems.value) {
      try {
        const newStock = item.stock - item.quantity
        
        await $fetch(`${API_BASE_URL}/products/${item.id}/stock`, {
          method: 'PUT',
          body: { stock: newStock },
          headers: { 'Content-Type': 'application/json' }
        }).catch(error => {
          console.warn(`⚠️ Stock update failed for ${item.name}:`, error)
        })

        console.log(`📦 Stock updated: ${item.name} from ${item.stock} to ${newStock}`)
      } catch (error) {
        console.error('❌ Error updating stock:', error)
      }
    }

    // Kirim ke API
    try {
      const transactionData = {
        cashier_id: cashierId,
        product_id: cartItems.value[0]?.id || 1,
        quantity: cartItems.value.reduce((total, item) => total + item.quantity, 0),
        total_amount: grandTotal.value.toString(),
        description: `Transaksi dengan ${cartItems.value.length} produk - Total: Rp ${formatCurrency(grandTotal.value)}`
      }

      await $fetch(`${API_BASE_URL}/transactions`, {
        method: 'POST',
        body: transactionData,
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json'
        }
      })
      
      console.log('✅ Transaction sent to API')
    } catch (error) {
      console.warn('⚠️ API transaction failed, saved locally only:', error)
    }

    // Simpan data transaksi untuk ditampilkan di modal
    transactionResult.value = {
      cartItems: [...cartItems.value],
      cartTotal: cartTotal.value,
      taxAmount: taxAmount.value,
      grandTotal: grandTotal.value,
      paymentMethod: paymentMethod.value,
      cashAmount: cashAmount.value,
      changeAmount: changeAmount.value,
      hasPreOrderItems: hasPreOrderItems.value,
      hasInstantItems: hasInstantItems.value,
      preOrderCount: preOrderCount.value,
      instantCount: instantCount.value
    }

    // Tampilkan modal sukses
    showSuccessModal.value = true
    
    // Toast notification
    if (hasPreOrderItems.value) {
      showToast(`✅ Transaksi berhasil! Total: Rp ${formatCurrency(grandTotal.value)} - PRE-ORDER dapat diambil dalam 7 Hari Kerja / 7 Hari Dapat Diambil`, 'success')
    } else {
      showToast(`✅ Transaksi berhasil! Total: Rp ${formatCurrency(grandTotal.value)}`, 'success')
    }

    // JANGAN CLEAR CART DULU - tunggu sampai modal ditutup
    // Clear cart akan dilakukan di finishTransaction

  } catch (error) {
    console.error('🚨 Error processing payment:', error)
    
    // Fallback ke mode offline
    try {
      const transactionDate = new Date().toISOString().split('T')[0]
      const cashierId = user.value?.id || 1
      const cashierIdentifier = getCashierIdentifier(user.value)

      const totalProfit = cartItems.value.reduce((total, item) => {
        const profitPerItem = (item.price - (item.cost_price || 0))
        return total + (profitPerItem * item.quantity)
      }, 0)

      const transactionRecord = {
        id_transaksi: Date.now(),
        transaction_date: transactionDate,
        total_amount: grandTotal.value.toString(),
        total_profit: totalProfit.toString(),
        cashier_name: cashierIdentifier,
        cashier_id: cashierId,
        payment_method: paymentMethod.value,
        cash_amount: paymentMethod.value === 'cash' ? cashAmount.value : null,
        change_amount: paymentMethod.value === 'cash' ? changeAmount.value : null,
        created_at: new Date().toISOString(),
        updated_at: new Date().toISOString(),
        status: 'pending_sync',
        has_pre_order: hasPreOrderItems.value,
        pre_order_count: preOrderCount.value,
        has_instant_items: hasInstantItems.value,
        instant_count: instantCount.value,
        cart_items: cartItems.value.map(item => {
          const isPreOrder = item.is_pre_order === true || item.availability === 'tidaktersedia' || item.stock <= 0
          return {
            id: item.id,
            name: item.name,
            price: item.price,
            quantity: item.quantity,
            cost_price: item.cost_price || 0,
            photo_url: item.photo_url,
            category_name: item.category_name,
            stock: item.stock,
            availability: item.availability,
            is_pre_order: isPreOrder,
            estimate: isPreOrder ? ESTIMATE.SEVEN_DAYS : ESTIMATE.INSTANT,
            estimate_text: isPreOrder ? '7 Hari Kerja / 7 Hari Dapat Diambil' : 'Langsung Ambil'
          }
        })
      }

      // Simpan ke pending transactions
      const pending = JSON.parse(localStorage.getItem('transactions_pending') || '[]')
      pending.push(transactionRecord)
      localStorage.setItem('transactions_pending', JSON.stringify(pending))

      // Juga simpan ke transactions biasa
      const existing = JSON.parse(localStorage.getItem('transactions') || '[]')
      existing.push(transactionRecord)
      localStorage.setItem('transactions', JSON.stringify(existing))

      console.log('💾 Transaction saved offline:', transactionRecord)

      // Simpan data transaksi untuk ditampilkan di modal
      transactionResult.value = {
        cartItems: [...cartItems.value],
        cartTotal: cartTotal.value,
        taxAmount: taxAmount.value,
        grandTotal: grandTotal.value,
        paymentMethod: paymentMethod.value,
        cashAmount: cashAmount.value,
        changeAmount: changeAmount.value,
        hasPreOrderItems: hasPreOrderItems.value,
        hasInstantItems: hasInstantItems.value,
        preOrderCount: preOrderCount.value,
        instantCount: instantCount.value
      }

      showSuccessModal.value = true
      
      showToast(`📱 Transaksi offline! Total: Rp ${formatCurrency(grandTotal.value)}`, 'warning')

    } catch (fallbackError) {
      console.error('🚨 Fallback also failed:', fallbackError)
      showToast('❌ Gagal memproses transaksi', 'error')
    }

  } finally {
    loading.value = false
  }
}

// Sync pending transactions
const syncPendingTransactions = async () => {
  try {
    const pending = JSON.parse(localStorage.getItem('transactions_pending') || '[]')
    
    if (pending.length === 0) return
    
    console.log('🔄 Syncing', pending.length, 'pending transactions...')
    
    const syncedIds = []
    
    for (const transaction of pending) {
      try {
        // Buat data untuk API (tanpa field tambahan)
        const apiData = {
          cashier_id: transaction.cashier_id,
          product_id: transaction.cart_items[0]?.id || 1,
          quantity: transaction.cart_items.reduce((total, item) => total + item.quantity, 0),
          total_amount: transaction.total_amount,
          description: `Transaksi offline dengan ${transaction.cart_items.length} produk - Total: Rp ${formatCurrency(parseInt(transaction.total_amount))}`
        }
        
        const response = await $fetch(`${API_BASE_URL}/transactions`, {
          method: 'POST',
          body: apiData,
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
          }
        }).catch(error => {
          console.warn('⚠️ Sync failed for transaction:', transaction.id_transaksi, error)
          return null
        })
        
        if (response) {
          console.log('✅ Synced transaction:', transaction.id_transaksi)
          syncedIds.push(transaction.id_transaksi)
        }
      } catch (error) {
        console.error('🚨 Error syncing transaction:', error)
      }
    }
    
    // Hapus transaksi yang sudah disync
    if (syncedIds.length > 0) {
      const remainingPending = pending.filter(t => !syncedIds.includes(t.id_transaksi))
      localStorage.setItem('transactions_pending', JSON.stringify(remainingPending))
      console.log(`✅ Synced ${syncedIds.length} transactions, ${remainingPending.length} remaining`)
    }
    
  } catch (error) {
    console.error('🚨 Error in sync:', error)
  }
}

// Toast notification
const showToast = (message, type = 'info') => {
  if (process.server) return
  
  const existingToasts = document.querySelectorAll('.custom-toast')
  existingToasts.forEach(toast => toast.remove())
  
  const toast = document.createElement('div')
  toast.className = `custom-toast fixed top-4 right-4 px-6 py-3 rounded-xl shadow-md z-50 transition-all duration-200 ${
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

const printReceipt = () => {
  if (!transactionResult.value) return
  
  const transactionId = Date.now()
  const cashierIdentifier = getCashierIdentifier(user.value)
  
  // Create detailed receipt
  const receiptContent = `
=========================
        TOKO ANDA
=========================
Tanggal: ${new Date().toLocaleString('id-ID')}
Kasir: ${cashierIdentifier}
No. Transaksi: #${transactionId}
=========================
${transactionResult.value.cartItems.map(item => {
  const isPreOrder = item.is_pre_order === true || item.availability === 'tidaktersedia' || item.stock <= 0
  let itemStr = `${item.name.substring(0, 20)}
${item.quantity} x Rp ${formatCurrency(item.price)} = Rp ${formatCurrency(item.price * item.quantity)}`
  if (isPreOrder) {
    itemStr += `\n   [PRE-ORDER - 7 Hari Kerja / 7 Hari Dapat Diambil]`
  } else {
    itemStr += `\n   [LANGSUNG AMBIL]`
  }
  return itemStr
}).join('\n')}
=========================
Subtotal: Rp ${formatCurrency(transactionResult.value.cartTotal)}
Pajak (10%): Rp ${formatCurrency(transactionResult.value.taxAmount)}
-------------------------
Total Bayar: Rp ${formatCurrency(transactionResult.value.grandTotal)}
=========================
${transactionResult.value.paymentMethod === 'cash' ? `Uang Tunai: Rp ${formatCurrency(transactionResult.value.cashAmount)}
Kembalian: Rp ${formatCurrency(transactionResult.value.changeAmount)}` : `Total Pembayaran: Rp ${formatCurrency(transactionResult.value.grandTotal)}`}
=========================
${transactionResult.value.hasPreOrderItems ? `* ${transactionResult.value.preOrderCount} produk PRE-ORDER - 7 Hari Kerja / 7 Hari Dapat Diambil` : ''}
${transactionResult.value.hasInstantItems ? `* ${transactionResult.value.instantCount} produk LANGSUNG AMBIL` : ''}
Terima kasih atas kunjungannya!
www.tokoanda.com
  `.trim()

  try {
    const iframe = document.createElement('iframe')
    iframe.style.display = 'none'
    document.body.appendChild(iframe)

    const doc = iframe.contentWindow.document
    doc.open()
    doc.write(`
      <!DOCTYPE html>
      <html>
        <head>
          <title>Struk Pembayaran - Toko Anda</title>
          <style>
            body {
              font-family: 'Courier New', monospace;
              font-size: 12px;
              margin: 0;
              padding: 10px;
              white-space: pre-wrap;
              line-height: 1.2;
            }
            .pre-order { color: #6b21a8; font-weight: bold; }
            .instant { color: #059669; font-weight: bold; }
            @media print {
              body { margin: 0; padding: 5px; }
              .store-name { font-size: 14px; font-weight: bold; text-align: center; margin-bottom: 5px; }
              .separator { text-align: center; margin: 5px 0; }
            }
          </style>
        </head>
        <body>
          <div class="store-name">TOKO ANDA</div>
          <div class="separator">=========================</div>
          <div>Tanggal: ${new Date().toLocaleString('id-ID')}</div>
          <div>Kasir: ${cashierIdentifier}</div>
          <div>No. Transaksi: #${transactionId}</div>
          <div class="separator">=========================</div>
          ${transactionResult.value.cartItems.map(item => {
            const isPreOrder = item.is_pre_order === true || item.availability === 'tidaktersedia' || item.stock <= 0
            return `<div>${item.name.substring(0, 20)}</div>
            <div>${item.quantity} x Rp ${formatCurrency(item.price)} = Rp ${formatCurrency(item.price * item.quantity)}</div>
            ${isPreOrder ? 
              '<div class="pre-order">   [PRE-ORDER - 7 Hari Kerja / 7 Hari Dapat Diambil]</div>' : 
              '<div class="instant">   [LANGSUNG AMBIL]</div>'}`
          }).join('')}
          <div class="separator">=========================</div>
          <div>Subtotal: Rp ${formatCurrency(transactionResult.value.cartTotal)}</div>
          <div>Pajak (10%): Rp ${formatCurrency(transactionResult.value.taxAmount)}</div>
          <div>-------------------------</div>
          <div>Total Bayar: Rp ${formatCurrency(transactionResult.value.grandTotal)}</div>
          <div class="separator">=========================</div>
          <div>${transactionResult.value.paymentMethod === 'cash' ? 
            `Uang Tunai: Rp ${formatCurrency(transactionResult.value.cashAmount)}<br>Kembalian: Rp ${formatCurrency(transactionResult.value.changeAmount)}` : 
            `Total Pembayaran: Rp ${formatCurrency(transactionResult.value.grandTotal)}`}
          </div>
          <div class="separator">=========================</div>
          ${transactionResult.value.hasPreOrderItems ? `<div class="pre-order">* ${transactionResult.value.preOrderCount} produk PRE-ORDER - 7 Hari Kerja / 7 Hari Dapat Diambil</div>` : ''}
          ${transactionResult.value.hasInstantItems ? `<div class="instant">* ${transactionResult.value.instantCount} produk LANGSUNG AMBIL</div>` : ''}
          <div>Terima kasih atas kunjungannya!</div>
          <div>www.tokoanda.com</div>
        </body>
      </html>
    `)
    doc.close()

    iframe.onload = () => {
      iframe.contentWindow.print()
      setTimeout(() => {
        document.body.removeChild(iframe)
      }, 1000)
    }

    setTimeout(() => {
      if (document.body.contains(iframe)) {
        iframe.contentWindow.print()
        setTimeout(() => {
          if (document.body.contains(iframe)) {
            document.body.removeChild(iframe)
          }
        }, 1000)
      }
    }, 500)

  } catch (error) {
    console.error('❌ Error printing receipt:', error)
    alert('Struk Pembayaran:\n\n' + receiptContent)
  }
}

const finishTransaction = () => {
  clearCart()
  showSuccessModal.value = false
  transactionResult.value = null
  navigateTo('/kasir/products')
}

// Lifecycle
onMounted(() => {
  loadCartFromLocalStorage()
  
  if (cartItems.value.length === 0) {
    navigateTo('/kasir/products')
  }
  
  console.log('🔍 Cart items status:', cartItems.value.map(item => ({
    name: item.name,
    price: item.price,
    quantity: item.quantity,
    subtotal: item.price * item.quantity,
    is_pre_order: item.is_pre_order,
    type: item.is_pre_order ? 'PRE-ORDER' : 'REGULER'
  })))
  
  console.log('💰 Cart total:', cartTotal.value)
  console.log('💰 Grand total:', grandTotal.value)
  
  // Sync pending transactions
  syncPendingTransactions()
})
</script>

<style scoped>
/* Custom scrollbar untuk konsistensi */
.custom-scrollbar::-webkit-scrollbar {
  width: 6px;
}

.custom-scrollbar::-webkit-scrollbar-track {
  background: rgba(38, 69, 152, 0.1);
  border-radius: 10px;
}

.custom-scrollbar::-webkit-scrollbar-thumb {
  background: rgba(38, 69, 152, 0.3);
  border-radius: 10px;
}

.custom-scrollbar::-webkit-scrollbar-thumb:hover {
  background: rgba(38, 69, 152, 0.5);
}

/* Animasi untuk loading */
@keyframes pulse {
  0%, 100% {
    opacity: 1;
  }
  50% {
    opacity: 0.5;
  }
}

.animate-pulse {
  animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}

/* Smooth transitions untuk semua elemen */
* {
  transition-property: color, background-color, border-color, transform, box-shadow;
  transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
  transition-duration: 200ms;
}

/* Improved focus states */
input:focus, select:focus, textarea:focus {
  outline: 2px solid #166534;
  outline-offset: 2px;
}

/* Enhanced hover effects */
.hover-lift:hover {
  transform: translateY(-1px);
}

/* Responsive improvements */
@media (max-width: 1024px) {
  .sticky {
    position: relative;
    top: 0;
  }
}
</style>