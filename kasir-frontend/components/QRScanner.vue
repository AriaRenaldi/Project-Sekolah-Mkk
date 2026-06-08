<template>
  <div class="qr-scanner">
    <div class="scanner-container">
      <video ref="video" class="scanner-video" :style="videoStyle"></video>
      <canvas ref="canvas" class="scanner-canvas"></canvas>
      <div class="scanner-overlay">
        <div class="scan-frame"></div>
        <div class="scan-line" :style="scanLineStyle"></div>
      </div>
    </div>
    
    <div class="scanner-controls">
      <button @click="stopScanner" class="btn-stop">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
        Stop Scanner
      </button>
      
      <div class="scanner-status">
        <div v-if="loading" class="status-loading">
          <svg class="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
          </svg>
          Memuat scanner...
        </div>
        <div v-else-if="error" class="status-error">
          {{ error }}
        </div>
        <div v-else class="status-ready">
          Arahkan kamera ke QR Code produk
        </div>
      </div>
    </div>
    
    <div v-if="lastScanned" class="scanned-result">
      <div class="result-success">
        <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        Berhasil scan: {{ lastScanned.name }}
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted, computed } from 'vue'

const props = defineProps({
  onResult: {
    type: Function,
    required: true
  }
})

const video = ref(null)
const canvas = ref(null)
const loading = ref(true)
const error = ref('')
const lastScanned = ref(null)
const scanLinePosition = ref(0)
const animationFrame = ref(null)

// Scanner state
let stream = null
let scanning = false

const videoStyle = computed(() => ({
  transform: 'scaleX(-1)' // Mirror video
}))

const scanLineStyle = computed(() => ({
  top: `${scanLinePosition.value}%`
}))

const startScanner = async () => {
  try {
    loading.value = true
    error.value = ''

    // Request camera access
    stream = await navigator.mediaDevices.getUserMedia({ 
      video: { 
        facingMode: 'environment',
        width: { ideal: 1280 },
        height: { ideal: 720 }
      } 
    })

    if (video.value) {
      video.value.srcObject = stream
      await video.value.play()
    }

    loading.value = false
    scanning = true
    
    // Start scanning animation
    animateScanLine()
    
    // Start QR code scanning
    startScanning()

  } catch (err) {
    console.error('Error starting scanner:', err)
    error.value = 'Tidak dapat mengakses kamera. Pastikan Anda memberikan izin akses kamera.'
    loading.value = false
  }
}

const startScanning = async () => {
  if (!video.value || !canvas.value) return

  const ctx = canvas.value.getContext('2d')
  
  const scanFrame = async () => {
    if (!scanning || !video.value || video.value.readyState !== video.value.HAVE_ENOUGH_DATA) {
      animationFrame.value = requestAnimationFrame(scanFrame)
      return
    }

    // Set canvas size to match video
    canvas.value.width = video.value.videoWidth
    canvas.value.height = video.value.videoHeight

    // Draw video frame to canvas
    ctx.drawImage(video.value, 0, 0, canvas.value.width, canvas.value.height)

    try {
      // Get image data from canvas
      const imageData = ctx.getImageData(0, 0, canvas.value.width, canvas.value.height)
      
      // Load jsQR dynamically to avoid SSR issues
      const jsQR = (await import('jsqr')).default
      
      // Decode QR code
      const code = jsQR(imageData.data, imageData.width, imageData.height, {
        inversionAttempts: 'dontInvert',
      })

      if (code) {
        handleScanResult(code.data)
      }
    } catch (err) {
      console.error('Scanning error:', err)
    }

    animationFrame.value = requestAnimationFrame(scanFrame)
  }

  animationFrame.value = requestAnimationFrame(scanFrame)
}

const handleScanResult = (text) => {
  try {
    const productData = JSON.parse(text)
    
    // Validate product data
    if (productData.id && productData.name && productData.price) {
      lastScanned.value = productData
      props.onResult(productData)
      scanning = false // Stop scanning after successful scan
      
      // Reset scanned result after 2 seconds
      setTimeout(() => {
        lastScanned.value = null
        scanning = true // Resume scanning
      }, 2000)
    } else {
      throw new Error('Data produk tidak valid')
    }
  } catch (err) {
    console.error('Invalid QR code data:', err)
    error.value = 'QR Code tidak valid. Pastikan Anda scan QR code produk yang benar.'
  }
}

const animateScanLine = () => {
  const animate = () => {
    scanLinePosition.value = (scanLinePosition.value + 1) % 100
    animationFrame.value = requestAnimationFrame(animate)
  }
  animationFrame.value = requestAnimationFrame(animate)
}

const stopScanner = () => {
  scanning = false
  
  // Stop animation
  if (animationFrame.value) {
    cancelAnimationFrame(animationFrame.value)
    animationFrame.value = null
  }

  // Stop video stream
  if (stream) {
    stream.getTracks().forEach(track => track.stop())
    stream = null
  }

  // Clear video element
  if (video.value) {
    video.value.srcObject = null
  }
}

onMounted(() => {
  startScanner()
})

onUnmounted(() => {
  stopScanner()
})

defineExpose({
  stopScanner
})
</script>

<style scoped>
.qr-scanner {
  @apply flex flex-col items-center;
}

.scanner-container {
  @apply relative w-full max-w-md aspect-square bg-black rounded-2xl overflow-hidden;
}

.scanner-video {
  @apply w-full h-full object-cover;
}

.scanner-canvas {
  @apply absolute top-0 left-0 w-full h-full hidden;
}

.scanner-overlay {
  @apply absolute inset-0 flex items-center justify-center;
}

.scan-frame {
  @apply w-64 h-64 border-2 border-green-400 rounded-lg;
  box-shadow: 0 0 0 9999px rgba(0, 0, 0, 0.5);
}

.scan-line {
  @apply absolute left-0 right-0 h-1 bg-green-400;
  animation: scan 2s linear infinite;
}

@keyframes scan {
  0% { top: 20%; }
  50% { top: 80%; }
  100% { top: 20%; }
}

.scanner-controls {
  @apply mt-4 flex flex-col items-center space-y-3 w-full;
}

.btn-stop {
  @apply px-6 py-3 bg-red-600 text-white rounded-xl hover:bg-red-700 transition-colors duration-200 flex items-center space-x-2;
}

.scanner-status {
  @apply text-center;
}

.status-loading {
  @apply flex items-center space-x-2 text-blue-600;
}

.status-error {
  @apply text-red-600 bg-red-50 px-4 py-2 rounded-lg;
}

.status-ready {
  @apply text-green-600;
}

.scanned-result {
  @apply mt-4;
}

.result-success {
  @apply flex items-center space-x-2 bg-green-50 text-green-700 px-4 py-2 rounded-lg;
}
</style>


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
                  <span>Transaksi</span>
                </div>
              </NuxtLink>
            </nav>
          </div>
          
          <!-- Keranjang Icon -->
          <div class="relative">
            <button 
              @click="showCart = true"
              class="relative p-2 text-green-700 hover:text-green-900 hover:bg-green-50 rounded-xl transition-all duration-300"
            >
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
              </svg>
              <span 
                v-if="cartItems.length > 0"
                class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center"
              >
                {{ cartTotalItems }}
              </span>
            </button>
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
              Manajemen Produk
            </h1>
            <p class="text-green-600">Kelola semua produk dan inventaris toko</p>
          </div>
          <div class="flex space-x-3">
            <button 
              @click="showBarcodeModal = true"
              class="bg-blue-600 text-white px-6 py-3 rounded-xl hover:bg-blue-700 transition-all duration-300 shadow-lg shadow-blue-500/25 hover:shadow-blue-500/40 hover:scale-105 flex items-center space-x-2"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path>
              </svg>
              <span>Scan Barcode</span>
            </button>
            <button 
              @click="showAddModal = true"
              class="bg-green-600 text-white px-6 py-3 rounded-xl hover:bg-green-700 transition-all duration-300 shadow-lg shadow-green-500/25 hover:shadow-green-500/40 hover:scale-105 flex items-center space-x-2"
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
          <!-- Barcode Scanner Input -->
          <div class="md:col-span-1 order-first md:order-none">
            <div class="relative">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                </svg>
              </div>
              <input
                ref="barcodeInput"
                v-model="scannedBarcode"
                @keyup.enter="processScannedBarcode"
                type="text"
                class="block w-full pl-10 pr-3 py-3 border border-blue-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-blue-50/50 backdrop-blur-sm font-mono text-sm"
                placeholder="Scan barcode..."
                autocomplete="off"
              />
              <div v-if="scannedBarcode" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                <button 
                  @click="scannedBarcode = ''; $refs.barcodeInput?.focus()"
                  class="text-blue-400 hover:text-blue-600"
                >
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                  </svg>
                </button>
              </div>
            </div>
            <p class="text-xs text-blue-500 mt-1">
              <span v-if="lastScannedProduct" class="text-green-600">✓ {{ lastScannedProduct }}</span>
              <span v-else>Letakkan kursor di sini, lalu scan barcode</span>
            </p>
          </div>

          <!-- Search Box -->
          <div class="md:col-span-1">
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
                placeholder="Cari produk..."
              />
            </div>
          </div>

          <!-- Category Filter -->
          <div>
            <select
              v-model="selectedCategory"
              class="block w-full px-3 py-3 border border-green-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent bg-white/50 backdrop-blur-sm"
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

        <!-- Tidak Tersedia -->
        <div class="group bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl shadow-green-500/5 border border-green-100/50 p-6 hover:shadow-2xl hover:shadow-green-500/10 transition-all duration-500 hover:scale-105 hover:border-green-200/50">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <div class="w-14 h-14 bg-gradient-to-br from-red-500 to-red-600 rounded-2xl flex items-center justify-center shadow-lg shadow-red-500/25 group-hover:shadow-red-500/40 transition-all duration-300">
                <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
              </div>
            </div>
            <div class="ml-4 flex-1">
              <p class="text-sm font-medium text-red-600">Tidak Tersedia</p>
              <p class="text-2xl font-bold text-green-900">{{ stats.unavailable }}</p>
              <div class="flex items-center space-x-2 mt-1">
                <div class="w-2 h-2 bg-green-400 rounded-full"></div>
                <p class="text-xs text-red-500">Status non-aktif</p>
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
          class="group bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl shadow-green-500/5 border border-green-100/50 p-6 hover:shadow-2xl hover:shadow-green-500/10 transition-all duration-500 hover:scale-105 hover:border-green-200/50"
        >
          <!-- Product Selection Checkbox -->
          <div class="flex justify-between items-start mb-3">
            <input
              type="checkbox"
              :value="product.id"
              v-model="selectedProducts"
              class="w-4 h-4 text-green-600 bg-green-100 border-green-300 rounded focus:ring-green-500 focus:ring-2"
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
                :disabled="product.stock <= 0 || product.availability !== 'tersedia'"
                :class="[
                  'flex-1 px-4 py-2 rounded-xl font-medium transition-all duration-300',
                  product.stock <= 0 || product.availability !== 'tersedia' 
                    ? 'bg-gray-300 text-gray-500 cursor-not-allowed' 
                    : 'bg-green-600 text-white hover:bg-green-700 hover:scale-105'
                ]"
              >
                {{ product.stock <= 0 ? 'Stok Habis' : 'Tambah ke Keranjang' }}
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
          class="bg-green-600 text-white px-6 py-2 rounded-xl hover:bg-green-700 transition-all duration-300 shadow-lg shadow-green-500/25 hover:shadow-green-500/40 hover:scale-105"
        >
          Tambah Produk Pertama
        </button>
      </div>
    </main>

    <!-- Barcode Scanner Modal -->
    <div v-if="showBarcodeModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
      <div class="bg-white rounded-3xl shadow-2xl w-full max-w-2xl">
        <div class="p-6 border-b border-green-100">
          <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold text-green-900">Scan Barcode Produk</h2>
            <button 
              @click="closeBarcodeModal"
              class="text-green-600 hover:text-green-900 p-2 rounded-lg hover:bg-green-50 transition-colors duration-200"
            >
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
              </svg>
            </button>
          </div>
        </div>
        
        <div class="p-8">
          <!-- Scanner Area -->
          <div class="bg-gradient-to-br from-gray-50 to-white rounded-2xl border-2 border-green-200 p-6 mb-6">
            <div class="text-center">
              <div class="relative inline-block">
                <video 
                  ref="videoElement" 
                  class="w-full h-64 bg-gray-100 rounded-xl mb-4 mx-auto"
                  autoplay
                  playsinline
                ></video>
                <div class="absolute inset-0 border-2 border-green-500 rounded-xl pointer-events-none"></div>
              </div>
              <p class="text-green-600 mt-2">Arahkan kamera ke barcode produk</p>
            </div>
          </div>
          
          <!-- Manual Input -->
          <div class="bg-blue-50 rounded-2xl p-6 mb-6">
            <h3 class="text-lg font-semibold text-blue-900 mb-4">Atau Input Manual</h3>
            <div class="space-y-4">
              <div>
                <label class="block text-sm font-medium text-blue-700 mb-2">Kode Barcode</label>
                <input
                  v-model="manualBarcode"
                  type="text"
                  class="w-full px-4 py-3 border border-blue-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                  placeholder="Masukkan kode barcode"
                />
              </div>
              <div>
                <label class="block text-sm font-medium text-blue-700 mb-2">Pilih Produk</label>
                <select
                  v-model="selectedProductForBarcode"
                  class="w-full px-4 py-3 border border-blue-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
                  <option value="">Pilih Produk</option>
                  <option v-for="product in products" :key="product.id" :value="product.id">
                    {{ product.name }} - Rp {{ formatCurrency(product.price) }}
                  </option>
                </select>
              </div>
              <button 
                @click="addBarcodeToProduct"
                :disabled="!manualBarcode || !selectedProductForBarcode"
                class="w-full bg-blue-600 text-white py-3 rounded-xl hover:bg-blue-700 transition-colors duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
              >
                Simpan Barcode ke Produk
              </button>
            </div>
          </div>
          
          <!-- Action Buttons -->
          <div class="flex justify-end space-x-3">
            <button 
              @click="closeBarcodeModal"
              class="px-6 py-2 border-2 border-green-200 text-green-700 rounded-xl hover:bg-green-50 transition-colors duration-200 font-semibold"
            >
              Tutup
            </button>
            <button 
              @click="startScanner"
              class="px-6 py-2 bg-green-600 text-white rounded-xl hover:bg-green-700 transition-colors duration-200 font-semibold"
            >
              Mulai Scan
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Cart Sidebar -->
    <div 
      v-if="showCart"
      class="fixed inset-0 z-50 overflow-hidden"
    >
      <div class="absolute inset-0 bg-black bg-opacity-50" @click="showCart = false"></div>
      <div class="absolute right-0 top-0 h-full w-full max-w-md bg-white shadow-2xl transform transition-transform duration-300">
        <div class="h-full flex flex-col">
          <!-- Cart Header -->
          <div class="flex-shrink-0 px-6 py-4 border-b border-green-100">
            <div class="flex items-center justify-between">
              <h2 class="text-lg font-semibold text-green-900">Keranjang Belanja</h2>
              <button @click="showCart = false" class="text-green-600 hover:text-green-900">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
              </button>
            </div>
          </div>

          <!-- Cart Items -->
          <div class="flex-1 overflow-y-auto p-6">
            <div v-if="cartItems.length === 0" class="text-center py-8">
              <svg class="w-16 h-16 text-green-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
              </svg>
              <p class="text-green-600">Keranjang belanja kosong</p>
            </div>

            <div v-else class="space-y-4">
              <div 
                v-for="item in cartItems" 
                :key="item.id"
                class="flex items-center space-x-4 p-4 bg-green-50 rounded-xl"
              >
                <div class="flex-shrink-0 w-16 h-16 bg-green-200 rounded-xl overflow-hidden">
                  <img 
                    v-if="item.photo_url"
                    :src="item.photo_url" 
                    :alt="item.name"
                    class="w-full h-full object-cover"
                  >
                  <div v-else class="w-full h-full flex items-center justify-center bg-green-300">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                  </div>
                </div>
                
                <div class="flex-1">
                  <h4 class="font-semibold text-green-900">{{ item.name }}</h4>
                  <p class="text-green-600">Rp {{ formatCurrency(item.price) }}</p>
                </div>
                
                <div class="flex items-center space-x-2">
                  <button 
                    @click="updateQuantity(item.id, item.quantity - 1)"
                    class="w-8 h-8 flex items-center justify-center bg-green-200 text-green-800 rounded-lg hover:bg-green-300"
                  >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                    </svg>
                  </button>
                  
                  <span class="w-8 text-center font-semibold text-green-900">{{ item.quantity }}</span>
                  
                  <button 
                    @click="updateQuantity(item.id, item.quantity + 1)"
                    :disabled="item.quantity >= item.stock"
                    class="w-8 h-8 flex items-center justify-center bg-green-200 text-green-800 rounded-lg hover:bg-green-300 disabled:opacity-50 disabled:cursor-not-allowed"
                  >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                  </button>
                </div>
                
                <button 
                  @click="removeFromCart(item.id)"
                  class="text-red-600 hover:text-red-900 p-1"
                >
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                  </svg>
                </button>
              </div>
            </div>
          </div>

          <!-- Cart Footer -->
          <div class="flex-shrink-0 border-t border-green-100 p-6">
            <div class="space-y-4">
              <div class="flex justify-between text-lg font-semibold text-green-900">
                <span>Total:</span>
                <span>Rp {{ formatCurrency(cartTotal) }}</span>
              </div>
              
              <button 
                @click="proceedToCheckout"
                :disabled="cartItems.length === 0"
                :class="[
                  'w-full py-3 px-4 rounded-xl font-semibold transition-all duration-300',
                  cartItems.length === 0 
                    ? 'bg-gray-300 text-gray-500 cursor-not-allowed' 
                    : 'bg-green-600 text-white hover:bg-green-700 hover:scale-105'
                ]"
              >
                Lanjut ke Pembayaran
              </button>
            </div>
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

          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Input Foto -->
            <div class="md:col-span-2">
              <label class="block text-sm font-medium text-green-900 mb-2">Foto Produk</label>
              <input 
                type="file"
                ref="fileInput"
                @change="handleFileUpload"
                accept="image/*"
                class="w-full px-4 py-2 border border-green-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100"
              >
              <p class="text-xs text-green-600 mt-1">Format: JPG, PNG, GIF (Maks. 2MB)</p>
            </div>
            
            <div>
              <label class="block text-sm font-medium text-green-900 mb-2">Nama Produk *</label>
              <input 
                v-model="form.name"
                type="text" 
                required
                class="w-full px-4 py-2 border border-green-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent"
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
                class="w-full px-4 py-2 border border-green-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent"
                placeholder="Jumlah stok"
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
                class="w-full px-4 py-2 border border-green-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent"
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
                class="w-full px-4 py-2 border border-green-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent"
                placeholder="Harga jual"
              >
            </div>
            
            <div>
              <label class="block text-sm font-medium text-green-900 mb-2">Kategori *</label>
              <select 
                v-model="form.category_id"
                required
                class="w-full px-4 py-2 border border-green-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent"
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
                class="w-full px-4 py-2 border border-green-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent"
              >
                <option value="tersedia">Tersedia</option>
                <option value="tidaktersedia">Tidak Tersedia</option>
              </select>
            </div>

            <div>
              <label class="block text-sm font-medium text-green-900 mb-2">Estimasi</label>
              <select 
                v-model="form.estimate"
                class="w-full px-4 py-2 border border-green-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent"
              >
                <option value="langsung_ambil">Langsung Ambil</option>
                <option value="7_hari_kerja">7 Hari Kerja</option>
              </select>
            </div>
            
            <div class="md:col-span-2">
              <label class="block text-sm font-medium text-green-900 mb-2">Deskripsi</label>
              <textarea 
                v-model="form.description"
                rows="3"
                class="w-full px-4 py-2 border border-green-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent"
                placeholder="Deskripsi produk (opsional)"
              ></textarea>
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
              class="px-6 py-2 bg-green-600 text-white rounded-xl hover:bg-green-700 transition-colors duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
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
          <h2 class="text-xl font-semibold text-green-900">Konfirmasi Hapus Produk</h2>
        </div>
        <div class="p-6">
          <p class="text-green-900 mb-4">Apakah Anda yakin ingin menghapus produk ini? Tindakan ini tidak dapat dibatalkan.</p>
          <div class="flex justify-end space-x-3">
            <button 
              @click="showDeleteModal = false"
              class="px-6 py-2 border border-green-200 text-green-700 rounded-xl hover:bg-green-50 transition-colors duration-200"
            >
              Batal
            </button>
            <button 
              @click="confirmDelete"
              :disabled="loading"
              class="px-6 py-2 bg-red-600 text-white rounded-xl hover:bg-red-700 transition-colors duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
            >
              <span v-if="loading">Menghapus...</span>
              <span v-else>Ya, Hapus</span>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
// Composables
const { user } = useAuth()

// Reactive state
const showAddModal = ref(false)
const showEditModal = ref(false)
const showDeleteModal = ref(false)
const showCart = ref(false)
const showBarcodeModal = ref(false)
const searchQuery = ref('')
const selectedCategory = ref('')
const selectedProducts = ref([])
const loading = ref(false)
const imagePreview = ref(null)
const selectedFile = ref(null)
const fileInput = ref(null)
const productToDelete = ref(null)

// Barcode Scanner state
const barcodeInput = ref(null)
const scannedBarcode = ref('')
const lastScannedProduct = ref('')
const isScanning = ref(false)
const videoElement = ref(null)
const manualBarcode = ref('')
const selectedProductForBarcode = ref('')

// Cart state
const cartItems = ref([])

// Data state
const products = ref([])
const categories = ref([])
const productBarcodes = ref([]) // Menyimpan mapping barcode ke produk
const stats = ref({
  totalProducts: 0,
  availableStock: 0,
  lowStock: 0,
  unavailable: 0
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

// Constants
const API_BASE_URL = 'http://127.0.0.1:8000/api'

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

const cartTotal = computed(() => {
  return cartItems.value.reduce((total, item) => total + (item.price * item.quantity), 0)
})

const cartTotalItems = computed(() => {
  return cartItems.value.reduce((total, item) => total + item.quantity, 0)
})

// Utility functions
const formatCurrency = (amount) => {
  if (!amount && amount !== 0) return '0'
  return new Intl.NumberFormat('id-ID').format(amount)
}

// File handling functions
const handleFileUpload = (event) => {
  const file = event.target.files[0]
  if (file) {
    if (file.size > 2 * 1024 * 1024) {
      alert('Ukuran file maksimal 2MB')
      resetFileInput()
      return
    }

    if (!file.type.startsWith('image/')) {
      alert('File harus berupa gambar')
      resetFileInput()
      return
    }

    selectedFile.value = file
    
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

// Cart functions
const addToCart = (product) => {
  console.log('🛒 ADD TO CART CALLED:', product.name)
  
  if (!product || !product.id) {
    console.error('❌ Invalid product')
    showToast('Produk tidak valid', 'error')
    return
  }

  // Check stock
  if (product.stock <= 0) {
    showToast(`${product.name} - Stok Habis`, 'error')
    return
  }

  // Check availability
  if (product.availability !== 'tersedia') {
    showToast(`${product.name} - Tidak Tersedia`, 'error')
    return
  }

  // Find existing item in cart
  const existingIndex = cartItems.value.findIndex(item => item.id === product.id)
  
  if (existingIndex !== -1) {
    // Product already in cart, increment quantity
    if (cartItems.value[existingIndex].quantity >= product.stock) {
      showToast(`Stok ${product.name} tidak mencukupi`, 'error')
      return
    }
    cartItems.value[existingIndex].quantity += 1
    console.log('📈 Quantity increased:', cartItems.value[existingIndex])
  } else {
    // Add new product to cart
    cartItems.value.push({
      ...product,
      quantity: 1
    })
    console.log('✅ New product added to cart')
  }
  
  showToast(`✓ ${product.name} ditambahkan ke keranjang`, 'success')
  saveCartToLocalStorage()
  
  // Auto open cart after delay
  setTimeout(() => {
    showCart.value = true
  }, 800)
}

const removeFromCart = (productId) => {
  cartItems.value = cartItems.value.filter(item => item.id !== productId)
  showToast('Produk dihapus dari keranjang', 'success')
  saveCartToLocalStorage()
}

const updateQuantity = (productId, newQuantity) => {
  const item = cartItems.value.find(item => item.id === productId)
  if (!item) return

  if (newQuantity <= 0) {
    removeFromCart(productId)
    return
  }

  if (newQuantity > item.stock) {
    showToast('Stok produk tidak mencukupi', 'error')
    return
  }

  item.quantity = newQuantity
  saveCartToLocalStorage()
}

const proceedToCheckout = () => {
  if (cartItems.value.length === 0) return
  saveCartToLocalStorage()
  navigateTo('/kasir/checkout')
}

const saveCartToLocalStorage = () => {
  localStorage.setItem('cartItems', JSON.stringify(cartItems.value))
  console.log('💾 Cart saved to localStorage')
}

const loadCartFromLocalStorage = () => {
  const savedCart = localStorage.getItem('cartItems')
  if (savedCart) {
    try {
      cartItems.value = JSON.parse(savedCart)
      console.log('📦 Cart loaded from localStorage:', cartItems.value.length, 'items')
    } catch (error) {
      console.error('Error loading cart:', error)
      cartItems.value = []
    }
  }
}

// BARCODE SCANNER FUNCTIONS - DENGAN DATABASE INTEGRATION
const processScannedBarcode = async () => {
  if (!scannedBarcode.value || scannedBarcode.value.length < 3) {
    showToast('Barcode tidak valid', 'error')
    return
  }

  try {
    isScanning.value = true
    const barcode = scannedBarcode.value.trim()
    console.log('🔍 Processing barcode:', barcode)
    
    if (products.value.length === 0) {
      console.warn('⚠️ No products loaded yet')
      showToast('Data produk belum dimuat, tunggu sebentar...', 'error')
      isScanning.value = false
      return
    }
    
    // Cari produk berdasarkan barcode dari database
    let foundProduct = await findProductByBarcode(barcode)
    
    if (foundProduct) {
      console.log('🎯 Product found by barcode:', {
        id: foundProduct.id,
        name: foundProduct.name,
        stock: foundProduct.stock,
        price: foundProduct.price
      })
      
      // Validasi stok dan ketersediaan
      if (foundProduct.stock <= 0) {
        showToast(`⚠️ ${foundProduct.name} - Stok Habis`, 'error')
        resetBarcodeInput()
        return
      }

      if (foundProduct.availability !== 'tersedia') {
        showToast(`⚠️ ${foundProduct.name} - Tidak Tersedia`, 'error')
        resetBarcodeInput()
        return
      }
      
      // Tambahkan ke keranjang
      console.log('🛒 Adding product to cart...')
      addToCart(foundProduct)
      
      // Update last scanned product
      lastScannedProduct.value = foundProduct.name
      
      // Reset input
      resetBarcodeInput()

    } else {
      console.warn('❌ Product not found for barcode:', barcode)
      showToast(`❌ Produk dengan barcode '${barcode}' tidak ditemukan`, 'error')
      resetBarcodeInput()
    }
  } catch (error) {
    console.error('🚨 Error processing barcode:', error)
    showToast('Error memproses barcode: ' + error.message, 'error')
    resetBarcodeInput()
  } finally {
    isScanning.value = false
  }
}

// Cari produk berdasarkan barcode dari database
const findProductByBarcode = async (barcode) => {
  try {
    console.log('🔍 Searching product by barcode in database:', barcode)
    
    // Cari di mapping barcode yang sudah dimuat
    const barcodeMapping = productBarcodes.value.find(b => b.barcode === barcode)
    if (barcodeMapping) {
      console.log('✅ Found barcode mapping:', barcodeMapping)
      const product = products.value.find(p => p.id === barcodeMapping.product_id)
      if (product) {
        console.log('✅ Product found from barcode mapping')
        return product
      }
    }
    
    // Jika tidak ditemukan, coba cari di API
    console.log('🔍 Searching in API...')
    const response = await $fetch(`${API_BASE_URL}/barcode/find-by-barcode`, {
      method: 'POST',
      body: {
        barcode: barcode
      }
    })
    
    if (response?.success && response.data) {
      console.log('✅ Product found from API:', response.data)
      // Simpan ke local mapping untuk cache
      productBarcodes.value.push({
        barcode: barcode,
        product_id: response.data.id
      })
      return response.data
    }
    
    return null
  } catch (error) {
    console.error('Error finding product by barcode:', error)
    return null
  }
}

// Tambah barcode ke produk (simpan ke database)
const addBarcodeToProduct = async () => {
  if (!manualBarcode.value || !selectedProductForBarcode.value) {
    showToast('Barcode dan produk harus dipilih', 'error')
    return
  }

  try {
    loading.value = true
    console.log('💾 Saving barcode to database:', {
      barcode: manualBarcode.value,
      product_id: selectedProductForBarcode.value
    })

    const response = await $fetch(`${API_BASE_URL}/barcode`, {
      method: 'POST',
      body: {
        barcode: manualBarcode.value,
        product_id: selectedProductForBarcode.value,
        type: 'EAN13'
      }
    })

    if (response?.success) {
      console.log('✅ Barcode saved to database')
      showToast('Barcode berhasil disimpan ke produk', 'success')
      
      // Update local mapping
      productBarcodes.value.push({
        barcode: manualBarcode.value,
        product_id: parseInt(selectedProductForBarcode.value)
      })
      
      // Reset form
      manualBarcode.value = ''
      selectedProductForBarcode.value = ''
      
      // Tutup modal
      showBarcodeModal.value = false
    } else {
      showToast('Gagal menyimpan barcode', 'error')
    }
  } catch (error) {
    console.error('Error saving barcode:', error)
    showToast('Error menyimpan barcode: ' + error.message, 'error')
  } finally {
    loading.value = false
  }
}

// Load product barcodes dari database
const loadProductBarcodes = async () => {
  try {
    console.log('🔄 Loading product barcodes...')
    const response = await $fetch(`${API_BASE_URL}/barcode`)
    
    if (response?.success) {
      productBarcodes.value = response.data || []
      console.log('✅ Product barcodes loaded:', productBarcodes.value.length)
    } else {
      console.error('❌ Failed to load product barcodes')
      productBarcodes.value = []
    }
  } catch (error) {
    console.error('Error loading product barcodes:', error)
    productBarcodes.value = []
  }
}

// Barcode generation functions
const generateBarcode = async (product) => {
  try {
    loading.value = true
    console.log('📊 Generating barcode for product:', product.name)

    // Generate EAN-13 barcode
    const ean13 = generateEAN13(product.id)

    // Simpan ke database
    const response = await $fetch(`${API_BASE_URL}/barcode`, {
      method: 'POST',
      body: {
        barcode: ean13,
        product_id: product.id,
        type: 'EAN13'
      }
    })

    if (response?.success) {
      console.log('✅ Barcode saved to database')
      
      // Update local mapping
      productBarcodes.value.push({
        barcode: ean13,
        product_id: product.id
      })
      
      showToast('Barcode berhasil digenerate dan disimpan', 'success')
      
      // Tampilkan barcode
      await showGeneratedBarcode(product, ean13)
    } else {
      showToast('Gagal menyimpan barcode', 'error')
    }
  } catch (error) {
    console.error('Error generating barcode:', error)
    showToast('Error: ' + error.message, 'error')
  } finally {
    loading.value = false
  }
}

const showGeneratedBarcode = async (product, barcode) => {
  // Buka modal untuk menampilkan barcode
  const printWindow = window.open('', '_blank')
  printWindow.document.write(`
    <!DOCTYPE html>
    <html>
    <head>
      <title>Barcode - ${product.name}</title>
      <style>
        body { 
          font-family: Arial, sans-serif;
          padding: 20px;
          text-align: center;
        }
        .barcode-container {
          margin: 20px auto;
          padding: 20px;
          border: 1px solid #ddd;
          max-width: 400px;
        }
        .product-info {
          margin-bottom: 15px;
        }
        .barcode-number {
          font-family: monospace;
          font-size: 18px;
          font-weight: bold;
          margin: 15px 0;
          padding: 10px;
          background: #f5f5f5;
          border-radius: 5px;
        }
        @media print {
          body { padding: 10px; }
          .barcode-container { border: none; }
        }
      </style>
    </head>
    <body>
      <div class="barcode-container">
        <div class="product-info">
          <h2>${product.name}</h2>
          <p><strong>Rp ${formatCurrency(product.price)}</strong></p>
        </div>
        <div class="barcode-number">
          ${barcode}
        </div>
        <p><small>Scan barcode ini untuk menambahkan ke keranjang</small></p>
        <p><small>${new Date().toLocaleDateString('id-ID', { timeZone: 'Asia/Jakarta' })}</small></p>
      </div>
      <script>
        setTimeout(() => {
          window.print();
          setTimeout(() => window.close(), 500);
        }, 100);
      <\/script>
    </body>
    </html>
  `)
  printWindow.document.close()
}

// Helper function untuk reset barcode input
const resetBarcodeInput = () => {
  scannedBarcode.value = ''
  setTimeout(() => {
    if (barcodeInput.value) {
      barcodeInput.value.focus()
    }
  }, 100)
}

// Generate EAN-13 dari product ID
const generateEAN13 = (productId) => {
  const countryCode = '899'
  const productPart = String(productId).padStart(9, '0')
  const ean12 = countryCode + productPart
  
  let sum = 0
  for (let i = 0; i < 12; i++) {
    const digit = parseInt(ean12[i])
    sum += (i % 2 === 0) ? digit : digit * 3
  }
  const checksum = (10 - (sum % 10)) % 10
  
  return ean12 + checksum
}

// Camera scanner functions
const startScanner = async () => {
  try {
    const stream = await navigator.mediaDevices.getUserMedia({ 
      video: { facingMode: 'environment' } 
    })
    
    if (videoElement.value) {
      videoElement.value.srcObject = stream
    }
    
    // Load QR scanner library untuk scan barcode
    await loadBarcodeScanner()
    
  } catch (error) {
    console.error('Error starting camera:', error)
    showToast('Tidak dapat mengakses kamera', 'error')
  }
}

const closeBarcodeModal = () => {
  showBarcodeModal.value = false
  // Stop camera stream if exists
  if (videoElement.value && videoElement.value.srcObject) {
    const tracks = videoElement.value.srcObject.getTracks()
    tracks.forEach(track => track.stop())
  }
}

const loadBarcodeScanner = async () => {
  // Implementasi scanner menggunakan library seperti QuaggaJS atau Html5Qrcode
  console.log('📷 Barcode scanner ready')
  showToast('Kamera siap untuk scan barcode', 'success')
}

// Product CRUD functions
const loadProducts = async () => {
  try {
    loading.value = true
    console.log('🔄 Loading products...')

    const response = await $fetch(`${API_BASE_URL}/products`, {
      method: 'GET',
      headers: {
        'Content-Type': 'application/json'
      }
    })

    console.log('📦 Products response:', response)

    if (response?.success) {
      products.value = response.data || []
      calculateStats()
      console.log('✅ Products loaded:', products.value.length)
    } else {
      console.error('❌ Products response not successful')
      products.value = []
      calculateStats()
    }
  } catch (error) {
    console.error('🚨 Error loading products:', error)
    products.value = []
    calculateStats()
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
    console.error('Error loading categories:', error)
    categories.value = []
  }
}

const submitProduct = async () => {
  try {
    loading.value = true
    
    if (!form.value.name || !form.value.category_id) {
      showToast('Nama produk dan kategori harus diisi', 'error')
      loading.value = false
      return
    }

    const profit = parseFloat(form.value.price) - parseFloat(form.value.cost_price)
    const formData = new FormData()
    
    formData.append('name', form.value.name)
    formData.append('description', form.value.description || '')
    formData.append('price', form.value.price)
    formData.append('stock', form.value.stock)
    formData.append('cost_price', form.value.cost_price)
    formData.append('profit', profit)
    formData.append('category_id', form.value.category_id)
    formData.append('availability', form.value.availability)
    formData.append('estimate', form.value.estimate)

    if (selectedFile.value) {
      formData.append('image', selectedFile.value)
    }

    if (showEditModal.value) {
      const response = await $fetch(`${API_BASE_URL}/products/${form.value.id}`, {
        method: 'POST',
        body: formData,
        params: {
          _method: 'PUT'
        }
      })

      if (response?.success) {
        await loadProducts()
        closeModal()
        showToast('Produk berhasil diupdate', 'success')
      } else {
        showToast('Gagal mengupdate produk', 'error')
      }
    } else {
      const response = await $fetch(`${API_BASE_URL}/products`, {
        method: 'POST',
        body: formData
      })

      if (response?.success) {
        await loadProducts()
        closeModal()
        showToast('Produk berhasil dibuat', 'success')
      } else {
        showToast('Gagal membuat produk', 'error')
      }
    }
  } catch (error) {
    console.error('Error submitting product:', error)
    showToast('Terjadi kesalahan saat menyimpan produk', 'error')
  } finally {
    loading.value = false
  }
}

const deleteProduct = (productId) => {
  productToDelete.value = productId
  showDeleteModal.value = true
}

const confirmDelete = async () => {
  if (!productToDelete.value) return

  try {
    loading.value = true
    const response = await $fetch(`${API_BASE_URL}/products/${productToDelete.value}`, {
      method: 'DELETE',
      headers: {
        'Content-Type': 'application/json'
      }
    })

    if (response?.success) {
      await loadProducts()
      showDeleteModal.value = false
      productToDelete.value = null
      showToast('Produk berhasil dihapus', 'success')
    } else {
      showToast('Gagal menghapus produk', 'error')
    }
  } catch (error) {
    console.error('Error deleting product:', error)
    showToast('Terjadi kesalahan saat menghapus produk', 'error')
  } finally {
    loading.value = false
  }
}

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
  showEditModal.value = true
}

const closeModal = () => {
  showAddModal.value = false
  showEditModal.value = false
  showDeleteModal.value = false
  showBarcodeModal.value = false
  productToDelete.value = null
  resetForm()
}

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
  resetFileInput()
}

const calculateStats = () => {
  const totalProducts = products.value.length
  const availableStock = products.value.reduce((sum, product) => sum + (parseInt(product.stock) || 0), 0)
  const lowStock = products.value.filter(product => (parseInt(product.stock) || 0) <= 5).length
  const unavailable = products.value.filter(product => product.availability === 'tidaktersedia').length

  stats.value = {
    totalProducts,
    availableStock,
    lowStock,
    unavailable
  }
}

// Toast notification function
const showToast = (message, type = 'info') => {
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

// Lifecycle
onMounted(() => {
  console.log('📦 Products page mounted')
  loadProducts()
  loadCategories()
  loadProductBarcodes()
  loadCartFromLocalStorage()
  
  // Auto-focus barcode input setelah data dimuat
  setTimeout(() => {
    if (barcodeInput.value) {
      barcodeInput.value.focus()
      console.log('🎯 Barcode input focused - Ready for scanning!')
    }
  }, 2000)
})

// Watch untuk clear last scanned product
watch(scannedBarcode, (newVal) => {
  if (!newVal) {
    setTimeout(() => {
      lastScannedProduct.value = ''
    }, 3000)
  }
})

// Watch untuk profit calculation
watch([() => form.value.price, () => form.value.cost_price], ([price, costPrice]) => {
  if (price && costPrice) {
    form.value.profit = parseFloat(price) - parseFloat(costPrice)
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

.custom-toast {
  animation: slideInRight 0.3s ease-out;
}

@keyframes slideInRight {
  from {
    transform: translateX(100%);
    opacity: 0;
  }
  to {
    transform: translateX(0);
    opacity: 1;
  }
}
</style>