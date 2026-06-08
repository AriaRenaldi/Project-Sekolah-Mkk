<template>
  <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 flex">
    <!-- Left Side - Information Panel -->
    <div class="hidden lg:flex lg:flex-1 bg-gradient-to-br from-slate-800 via-slate-900 to-blue-900 relative overflow-hidden">
      <!-- Background Pattern -->
      <div class="absolute inset-0 opacity-5">
        <div class="absolute top-10 left-10 w-32 h-32 bg-white rounded-full"></div>
        <div class="absolute top-40 right-20 w-24 h-24 bg-white rounded-full"></div>
        <div class="absolute bottom-20 left-20 w-28 h-28 bg-white rounded-full"></div>
      </div>
      
      <div class="relative z-10 flex flex-col justify-center px-12 xl:px-20 py-12">
        <!-- Logo -->
        <div class="mb-12">
          <div class="w-16 h-16 bg-gradient-to-r from-blue-400 to-cyan-400 rounded-2xl flex items-center justify-center shadow-lg mb-4">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
          </div>
          <h1 class="text-3xl font-bold text-white">Sistem Kasir</h1>
          <p class="text-slate-300 mt-2">Management & Laporan Terintegrasi</p>
        </div>

        <!-- Features List -->
        <div class="space-y-8">
          <!-- Feature 1 -->
          <div class="flex items-start space-x-4">
            <div class="w-10 h-10 bg-blue-500/20 rounded-xl flex items-center justify-center flex-shrink-0 mt-1">
              <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
              </svg>
            </div>
            <div>
              <h3 class="text-lg font-semibold text-white">Laporan Real-time</h3>
              <p class="text-slate-400 mt-1">Pantun perkembangan penjualan dan transaksi secara langsung dengan update otomatis</p>
            </div>
          </div>

          <!-- Feature 2 -->
          <div class="flex items-start space-x-4">
            <div class="w-10 h-10 bg-green-500/20 rounded-xl flex items-center justify-center flex-shrink-0 mt-1">
              <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </div>
            <div>
              <h3 class="text-lg font-semibold text-white">24/7 Akses</h3>
              <p class="text-slate-400 mt-1">Akses sistem kapan saja dari mana saja dengan keamanan terjamin</p>
            </div>
          </div>

          <!-- Feature 3 -->
          <div class="flex items-start space-x-4">
            <div class="w-10 h-10 bg-purple-500/20 rounded-xl flex items-center justify-center flex-shrink-0 mt-1">
              <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
              </svg>
            </div>
            <div>
              <h3 class="text-lg font-semibold text-white">Keamanan Data</h3>
              <p class="text-slate-400 mt-1">Data transaksi dan laporan terlindungi dengan enkripsi tingkat tinggi</p>
            </div>
          </div>
        </div>

        <!-- Testimonial -->
        <div class="mt-16 p-6 bg-white/10 backdrop-blur-sm rounded-2xl border border-white/20">
          <div class="flex items-center space-x-3 mb-3">
            <div class="w-10 h-10 bg-gradient-to-r from-cyan-500 to-blue-500 rounded-full flex items-center justify-center">
              <span class="text-white font-semibold text-sm">AD</span>
            </div>
            <div>
              <h4 class="text-white font-semibold">Admin Dashboard</h4>
              <p class="text-slate-400 text-sm">Management System</p>
            </div>
          </div>
          <p class="text-slate-300 italic">
            "Sistem ini membantu tim kami memantau seluruh transaksi dan menghasilkan laporan keuangan dengan akurat dan efisien."
          </p>
        </div>
      </div>
    </div>

    <!-- Right Side - Login Form -->
    <div class="flex-1 flex flex-col justify-center py-12 px-4 sm:px-6 lg:px-20">
      <div class="mx-auto w-full max-w-md">
        <!-- Mobile Logo -->
        <div class="lg:hidden flex justify-center mb-8">
          <div class="w-16 h-16 bg-gradient-to-r from-slate-700 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
          </div>
        </div>

        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 p-8">
          <div class="text-center mb-8">
            <h2 class="text-2xl font-bold text-slate-800">
              Masuk ke Sistem
            </h2>
            <p class="mt-2 text-slate-600">Kelola data dan laporan kasir dengan mudah</p>
          </div>

          <form class="space-y-6" @submit.prevent="handleLogin">
            <!-- Role Selection -->
            <div class="relative">
              <label class="block text-sm font-semibold text-slate-700 mb-3">Pilih Role Akses</label>

              <div class="relative w-full grid grid-cols-2 gap-3 p-1 bg-slate-100 rounded-2xl">
                <!-- Sliding Background -->
                <div
                  class="absolute top-1 left-1 w-[calc(50%-0.25rem)] h-[calc(100%-0.5rem)] bg-white shadow-sm rounded-xl transition-all duration-500 ease-in-out"
                  :class="form.level === 'kasir' ? 'translate-x-full' : 'translate-x-0'"
                ></div>

                <!-- Super Admin -->
                <button
                  type="button"
                  @click="form.level = 'super_admin'"
                  class="relative z-10 py-3 px-4 rounded-xl text-sm font-semibold transition-all duration-300 flex flex-col items-center justify-center"
                  :class="form.level === 'super_admin' ? 'text-blue-600' : 'text-slate-500 hover:text-slate-700'"
                >
                  <svg class="w-5 h-5 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                  </svg>
                  Super Admin
                </button>

                <!-- Kasir -->
                <button
                  type="button"
                  @click="form.level = 'kasir'"
                  class="relative z-10 py-3 px-4 rounded-xl text-sm font-semibold transition-all duration-300 flex flex-col items-center justify-center"
                  :class="form.level === 'kasir' ? 'text-blue-600' : 'text-slate-500 hover:text-slate-700'"
                >
                  <svg class="w-5 h-5 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                  </svg>
                  Kasir
                </button>
              </div>
            </div>

            <!-- Email -->
            <div>
              <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">
                Email
              </label>
              <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <svg class="h-5 w-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path>
                  </svg>
                </div>
                <input
                  id="email"
                  v-model="form.email"
                  name="email"
                  type="email"
                  required
                  class="block w-full pl-10 pr-4 py-3 border border-slate-200 rounded-xl placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white transition-all duration-200"
                  placeholder="email@perusahaan.com"
                >
              </div>
            </div>

            <!-- Password -->
            <div>
              <label for="password" class="block text-sm font-semibold text-slate-700 mb-2">
                Password
              </label>
              <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <svg class="h-5 w-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                  </svg>
                </div>
                <input
                  id="password"
                  v-model="form.password"
                  name="password"
                  :type="showPassword ? 'text' : 'password'"
                  required
                  class="block w-full pl-10 pr-12 py-3 border border-slate-200 rounded-xl placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white transition-all duration-200"
                  placeholder="Masukkan password"
                >
                <button
                  type="button"
                  @click="showPassword = !showPassword"
                  class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-blue-500 transition-colors duration-200"
                >
                  <svg v-if="showPassword" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                  </svg>
                  <svg v-else class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>
                  </svg>
                </button>
              </div>
              <div class="mt-2 flex items-center">
                <input
                  id="show-password"
                  v-model="showPassword"
                  type="checkbox"
                  class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-slate-300 rounded"
                >
                <label for="show-password" class="ml-2 block text-sm text-slate-600">
                  Tampilkan Password
                </label>
              </div>
            </div>

            <!-- Error Message -->
            <div v-if="errorMessage" class="rounded-xl bg-red-50 border border-red-200 p-4">
              <div class="flex">
                <svg class="h-5 w-5 text-red-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div class="ml-3">
                  <h3 class="text-sm font-medium text-red-800">
                    {{ errorMessage }}
                  </h3>
                </div>
              </div>
            </div>

            <!-- Submit Button -->
            <div>
              <button
                type="submit"
                :disabled="loading"
                :class="[
                  'group relative w-full flex justify-center py-3 px-4 border border-transparent rounded-xl text-sm font-semibold text-white transition-all duration-300',
                  loading
                    ? 'bg-slate-400 cursor-not-allowed'
                    : 'bg-slate-800 hover:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-500 shadow-sm hover:shadow-md'
                ]"
              >
                <svg v-if="loading" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span>{{ loading ? 'Memproses...' : 'Masuk ke Sistem' }}</span>
              </button>
            </div>

            <!-- Links -->
            <div class="space-y-3 text-center">
              <p class="text-sm text-slate-600">
                Belum punya akses?
                <NuxtLink 
                  to="/register"
                  class="font-medium text-blue-600 hover:text-blue-500 transition-colors duration-200"
                >
                  Ajukan permintaan
                </NuxtLink>
              </p>
              <p class="text-sm text-slate-600">
                Lupa kredensial?
                <NuxtLink 
                  to="/change-password"
                  class="font-medium text-blue-600 hover:text-blue-500 transition-colors duration-200"
                >
                  Reset password
                </NuxtLink>
              </p>
            </div>
          </form>
        </div>

        <!-- Footer -->
        <div class="mt-8 text-center">
          <p class="text-xs text-slate-500">
            © 2024 Sistem Management Kasir. Hak cipta dilindungi.
          </p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
definePageMeta({
  middleware: 'auth'
})

// Gunakan useAuth composable
const { login, initializeAuth } = useAuth()

const form = reactive({
  email: '',
  password: '',
  level: 'kasir'
})

const errorMessage = ref('')
const loading = ref(false)
const showPassword = ref(false)

const handleLogin = async () => {
  errorMessage.value = ''
  loading.value = true

  try {
    console.log('🔄 Attempting login...', form)

    // Gunakan login method dari useAuth
    const result = await login(form.email, form.password, form.level)

    if (result.success) {
      console.log('🎉 Login successful!')
      
      if (result.token && result.user) {
        console.log('🔐 Token saved:', result.token)
        console.log('👤 User saved:', result.user)
        
        // Tunggu sebentar sebelum redirect
        setTimeout(() => {
          const redirectPath = result.user.level === 'super_admin' || result.user.level === 'admin' 
            ? '/admin/dashboard' 
            : '/kasir/dashboard'
          
          console.log('🚀 Redirecting to:', redirectPath)
          navigateTo(redirectPath)
        }, 100)
      } else {
        throw new Error('Token atau user tidak ditemukan dalam response')
      }
      
    } else {
      errorMessage.value = result.message || result.error || 'Login gagal'
    }

  } catch (err) {
    console.error('❌ Login error:', err)
    errorMessage.value = err.message || 'Terjadi kesalahan saat login'
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  console.log('🔧 Login component mounted')
  // Initialize auth state
  initializeAuth()
})
</script>