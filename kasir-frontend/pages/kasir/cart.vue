<template>
  <div class="min-h-screen bg-gradient-to-br from-green-50 to-white">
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
                <h1 class="text-2xl font-bold bg-gradient-to-r from-green-800 to-green-600 bg-clip-text text-transparent">Keranjang</h1>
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
                to="/kasir/cart"
                class="relative px-4 py-2 rounded-xl text-sm font-medium bg-green-600 text-white shadow-lg shadow-green-500/25 transition-all duration-300 hover:shadow-green-500/40 hover:scale-105"
              >
                <div class="flex items-center space-x-2">
                  <div class="relative">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    <span
                      v-if="cartStore.cart.totalItems > 0"
                      class="absolute -top-2 -right-2 bg-red-500 text-white text-xs font-bold rounded-full h-5 w-5 flex items-center justify-center min-w-[20px] shadow-lg"
                    >
                      {{ cartStore.cart.totalItems }}
                    </span>
                  </div>
                  <span>Keranjang</span>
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
            <div class="bg-white/90 backdrop-blur-xl rounded-2xl shadow-lg border border-green-200 px-4 py-2">
              <div class="flex items-center space-x-3">
                <div class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></div>
                <div class="text-sm">
                  <p class="font-semibold text-green-900">Barcode Scanner</p>
                  <p class="text-green-600 text-xs">Ready to scan</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </header>

    <div 
      v-if="isScanning"
      class="fixed top-20 left-1/2 transform -translate-x-1/2 z-50 animate-pulse"
    >
      <div class="bg-green-500 text-white px-6 py-3 rounded-2xl shadow-2xl flex items-center space-x-3">
        <div class="w-3 h-3 bg-white rounded-full animate-ping"></div>
        <span class="font-semibold">📦 Scanning Barcode...</span>
      </div>
    </div>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <div class="mb-8">
        <div class="flex justify-between items-center">
          <div>
            <h1 class="text-3xl font-bold bg-gradient-to-r from-green-900 to-green-700 bg-clip-text text-transparent mb-2">
              Keranjang Belanja
            </h1>
            <p class="text-green-600">Kelola pesanan dan lakukan pembayaran</p>
          </div>
          <div class="flex space-x-3">
            <NuxtLink 
              to="/kasir/products"
              class="bg-[#166534] text-white px-6 py-3 rounded-xl hover:bg-green-700 transition-all duration-300 shadow-lg shadow-[#166534]/25 hover:shadow-[#166534]/40 hover:scale-105 flex items-center space-x-2"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path>
              </svg>
              <span>Tambah Produk</span>
            </NuxtLink>
          </div>
        </div>
      </div>

      <div class="max-w-6xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
          <div class="lg:col-span-3">
            <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl shadow-green-500/5 border border-green-100/50 p-6">
              <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-semibold text-green-900 flex items-center space-x-2">
                  <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                  </svg>
                  <span>Item Belanja</span>
                </h2>
                <div class="flex items-center space-x-4">
                  <div class="bg-green-50 px-4 py-2 rounded-xl flex items-center space-x-2">
                    <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                    <span class="text-green-900 font-semibold">{{ cartStore.cart.totalItems }} Item{{ cartStore.cart.totalItems > 1 ? 's' : '' }}</span>
                  </div>
                  <button
                    @click="removeAllItems"
                    class="px-3 py-1 text-sm bg-red-100 text-red-700 rounded-lg hover:bg-red-200 transition-colors duration-200 font-medium"
                  >
                    Hapus Semua
                  </button>
                </div>
              </div>
              
              <div v-if="cartStore.cart.items.length === 0" class="text-center py-12">
                <div class="mb-6">
                  <div class="w-20 h-20 mx-auto bg-gradient-to-br from-green-100 to-green-200 rounded-2xl flex items-center justify-center shadow-lg shadow-green-500/10">
                    <svg class="w-10 h-10 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                  </div>
                </div>
                <h3 class="text-xl font-semibold text-green-900 mb-2">Keranjang Kosong</h3>
                <p class="text-green-600 mb-6 max-w-md mx-auto">Tambahkan produk ke keranjang untuk memulai transaksi</p>
                <NuxtLink 
                  to="/kasir/products"
                  class="bg-[#166534] text-white px-8 py-3 rounded-xl hover:bg-green-700 transition-all duration-300 shadow-lg shadow-[#166534]/25 hover:shadow-[#166534]/40 hover:scale-105 flex items-center space-x-2 mx-auto w-fit"
                >
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                  </svg>
                  <span>Mulai Belanja</span>
                </NuxtLink>
              </div>

              <div v-else class="space-y-6 max-w-5xl mx-auto">
                <div
                  v-for="item in cartStore.cart.items"
                  :key="item.id"
                  class="group bg-white rounded-3xl border-2 border-green-100 p-6 hover:border-green-200 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1"
                >
                  <div class="flex items-center space-x-6">
                    <div class="flex-shrink-0 relative">
                      <div class="w-24 h-24 bg-gradient-to-br from-green-100 to-green-200 rounded-xl overflow-hidden shadow-lg">
                        <img 
                          v-if="item.photo_url"
                          :src="item.photo_url" 
                          :alt="item.name"
                          class="w-full h-full object-cover"
                        >
                        <div v-else class="w-full h-full flex items-center justify-center">
                          <svg class="w-10 h-10 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                          </svg>
                        </div>
                      </div>
                      <div v-if="item.barcode_number" class="absolute -bottom-2 -right-2">
                        <div class="bg-purple-100 text-purple-700 text-xs px-2 py-1 rounded-full font-mono shadow">
                          📊
                        </div>
                      </div>
                    </div>
                    
                    <div class="flex-1">
                      <h4 class="font-bold text-xl text-green-900 mb-2 line-clamp-1">
                        {{ item.name }}
                      </h4>
                      <div class="flex items-center space-x-4 mb-3">
                        <div class="bg-green-50 px-3 py-2 rounded-lg shadow">
                          <p class="text-green-700 font-bold text-lg">Rp {{ formatCurrency(item.price) }}</p>
                        </div>
                        <div v-if="item.stock" class="flex items-center space-x-2">
                          <div class="w-3 h-3 rounded-full" :class="item.quantity <= item.stock ? 'bg-green-500' : 'bg-red-500'"></div>
                          <p class="text-sm text-green-600 font-medium">Stok: {{ item.stock }}</p>
                        </div>
                      </div>
                      <div v-if="item.description" class="mt-2">
                        <p class="text-sm text-green-500 line-clamp-2">{{ item.description }}</p>
                      </div>
                    </div>
                    
                    <div class="flex flex-col items-end space-y-4 min-w-[200px]">
                      <div class="text-right">
                        <p class="text-2xl font-bold text-green-900 mb-1">Rp {{ formatCurrency(getItemSubtotal(item)) }}</p>
                        <p class="text-sm text-green-600">Rp {{ formatCurrency(item.price) }} × {{ item.quantity }}</p>
                      </div>
                      
                      <div class="flex items-center space-x-3">
                        <div class="flex items-center bg-green-50 rounded-xl p-1.5 shadow-inner">
                          <button
                            @click="cartStore.updateQuantity(item.id, item.quantity - 1)"
                            :disabled="!canDecreaseQuantity(item)"
                            class="w-10 h-10 flex items-center justify-center text-green-700 hover:bg-green-100 rounded-lg disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
                          >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                            </svg>
                          </button>

                          <span class="w-12 text-center font-bold text-lg text-green-900">{{ item.quantity }}</span>

                          <button
                            @click="cartStore.updateQuantity(item.id, item.quantity + 1)"
                            :disabled="!canIncreaseQuantity(item)"
                            class="w-10 h-10 flex items-center justify-center text-green-700 hover:bg-green-100 rounded-lg disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
                          >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                          </button>
                        </div>

                        <button
                          @click="duplicateItem(item)"
                          class="w-10 h-10 flex items-center justify-center bg-cyan-100 text-cyan-700 rounded-lg hover:bg-cyan-200 transition-colors shadow"
                          title="Duplikat Item"
                        >
                          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                          </svg>
                        </button>

                        <button 
                          @click="cartStore.removeItem(item.id)"
                          class="w-10 h-10 flex items-center justify-center bg-red-100 text-red-600 hover:bg-red-200 rounded-lg transition-colors shadow"
                          title="Hapus Item"
                        >
                          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                          </svg>
                        </button>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="mt-8 flex justify-between items-center pt-6 border-t border-green-100">
                  <button
                    @click="clearCart"
                    class="px-8 py-4 bg-red-100 text-red-700 rounded-xl hover:bg-red-200 transition-all duration-300 flex items-center space-x-2 font-semibold text-lg shadow-lg hover:shadow-xl"
                  >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                    <span>Kosongkan Keranjang</span>
                  </button>

                  <button
                    @click="proceedToCheckout"
                    class="bg-gradient-to-r from-[#166534] to-green-600 text-white px-10 py-4 rounded-xl hover:from-green-700 hover:to-green-800 transition-all duration-300 shadow-xl shadow-[#166534]/25 hover:shadow-[#166534]/40 hover:scale-105 flex items-center space-x-2 font-semibold text-lg"
                  >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                    <span>Lanjut ke Checkout</span>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>
</template>

<script setup>
// Composables
const cartStore = useCart()
const router = useRouter()

// Reactive state
const isScanning = ref(false)

// Barcode scanner state
const barcodeBuffer = ref('')
const barcodeTimer = ref(null)

// Utility functions
const formatCurrency = (amount) => {
  if (!amount && amount !== 0) return '0'
  return new Intl.NumberFormat('id-ID').format(amount)
}

// Barcode scanner function
const handleBarcodeScan = (e) => {
  if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA' || e.target.tagName === 'SELECT') {
    return
  }

  if (e.key !== 'Enter') {
    e.preventDefault()
  }

  const key = e.key
  
  if (key === 'Enter' && barcodeBuffer.value.length > 0) {
    processBarcodeScan(barcodeBuffer.value)
    barcodeBuffer.value = ''
    if (barcodeTimer.value) clearTimeout(barcodeTimer.value)
    
  } else if (key.length === 1 && /[0-9]/.test(key)) {
    barcodeBuffer.value += key
    
    if (barcodeTimer.value) clearTimeout(barcodeTimer.value)
    barcodeTimer.value = setTimeout(() => {
      barcodeBuffer.value = ''
    }, 150)
  }
}

const processBarcodeScan = async (barcode) => {
  try {
    isScanning.value = true

    if (barcode.length < 8) {
      showToast('Barcode terlalu pendek: ' + barcode, 'error')
      return
    }

    // Cari produk berdasarkan barcode
    const response = await $fetch(`http://127.0.0.1:8000/api/products?barcode=${barcode}`, {
      method: 'GET'
    })

    if (response?.success && response.data && response.data.length > 0) {
      const product = response.data[0]
      
      if (product.stock <= 0) {
        showToast(`${product.name} - Stok habis!`, 'error')
        return
      }

      if (product.availability !== 'tersedia') {
        showToast(`${product.name} - Tidak tersedia!`, 'error')
        return
      }

      cartStore.addItem(product)
      showToast(`✓ ${product.name} ditambahkan via barcode`, 'success')
      
    } else {
      showToast(`Produk dengan barcode ${barcode} tidak ditemukan`, 'error')
    }
  } catch (error) {
    console.error('🚨 Error processing barcode:', error)
    showToast('Error memproses barcode', 'error')
  } finally {
    isScanning.value = false
  }
}

// Cart management functions
const clearCart = () => {
  cartStore.clearCart()
  showToast('Keranjang berhasil dikosongkan', 'success')
}

const proceedToCheckout = () => {
  // Save cart items to localStorage for checkout page
  if (process.client) {
    localStorage.setItem('cartItems', JSON.stringify(cartStore.cart.items))
    console.log('🛒 Saved cart items to localStorage:', cartStore.cart.items.length, 'items')
    console.log('📦 Cart items data:', cartStore.cart.items)
  }

  // Navigate to checkout page (cart will be cleared after successful payment)
  router.push('/kasir/checkout')
}

// Additional cart functions
const removeAllItems = () => {
  if (confirm('Apakah Anda yakin ingin menghapus semua item dari keranjang?')) {
    cartStore.clearCart()
    showToast('Semua item berhasil dihapus', 'success')
  }
}

const duplicateItem = (item) => {
  try {
    cartStore.addItem(item)
    showToast(`Item "${item.name}" berhasil diduplikat`, 'success')
  } catch (error) {
    showToast(error.message || 'Gagal menduplikat item', 'error')
  }
}

const getItemSubtotal = (item) => {
  return item.price * item.quantity
}

const canIncreaseQuantity = (item) => {
  return item.quantity < (item.stock || 999)
}

const canDecreaseQuantity = (item) => {
  return item.quantity > 1
}

// Toast notification
const showToast = (message, type = 'info') => {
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

// Lifecycle
onMounted(() => {
  document.addEventListener('keydown', handleBarcodeScan)
})

onUnmounted(() => {
  document.removeEventListener('keydown', handleBarcodeScan)
  if (barcodeTimer.value) {
    clearTimeout(barcodeTimer.value)
  }
})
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

.transition-all {
  transition-property: all;
  transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
  transition-duration: 300ms;
}

button:active {
  transform: scale(0.98);
}

button:focus, a:focus {
  outline: 2px solid #166534;
  outline-offset: 2px;
}

@media (max-width: 768px) {
  .grid-cols-2 {
    grid-template-columns: 1fr;
  }
}

.loading {
  opacity: 0.7;
  pointer-events: none;
}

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

.custom-toast {
  transition: transform 0.3s ease-in-out;
}

.hover-lift:hover {
  transform: translateY(-2px);
  box-shadow: 0 10px 25px -5px rgba(22, 163, 74, 0.1);
}

.card-shadow {
  box-shadow: 0 4px 20px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
}
</style>