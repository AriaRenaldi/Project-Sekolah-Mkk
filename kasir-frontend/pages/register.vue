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
          <h1 class="text-3xl font-bold text-white">Bergabung dengan Kami</h1>
          <p class="text-slate-300 mt-2">Daftar akun untuk akses sistem management</p>
        </div>

        <!-- Benefits List -->
        <div class="space-y-8">
          <!-- Benefit 1 -->
          <div class="flex items-start space-x-4">
            <div class="w-10 h-10 bg-green-500/20 rounded-xl flex items-center justify-center flex-shrink-0 mt-1">
              <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
              </svg>
            </div>
            <div>
              <h3 class="text-lg font-semibold text-white">Akses Lengkap</h3>
              <p class="text-slate-400 mt-1">Dapatkan akses penuh ke semua fitur sistem management kasir</p>
            </div>
          </div>

          <!-- Benefit 2 -->
          <div class="flex items-start space-x-4">
            <div class="w-10 h-10 bg-blue-500/20 rounded-xl flex items-center justify-center flex-shrink-0 mt-1">
              <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
              </svg>
            </div>
            <div>
              <h3 class="text-lg font-semibold text-white">Proses Cepat</h3>
              <p class="text-slate-400 mt-1">Registrasi sederhana dengan persetujuan admin yang cepat</p>
            </div>
          </div>

          <!-- Benefit 3 -->
          <div class="flex items-start space-x-4">
            <div class="w-10 h-10 bg-purple-500/20 rounded-xl flex items-center justify-center flex-shrink-0 mt-1">
              <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
              </svg>
            </div>
            <div>
              <h3 class="text-lg font-semibold text-white">Tim Support</h3>
              <p class="text-slate-400 mt-1">Dukungan penuh dari tim IT untuk membantu penggunaan sistem</p>
            </div>
          </div>
        </div>

        <!-- Info Box -->
        <div class="mt-16 p-6 bg-blue-500/20 backdrop-blur-sm rounded-2xl border border-blue-400/30">
          <div class="flex items-center space-x-3 mb-3">
            <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center">
              <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </div>
            <div>
              <h4 class="text-white font-semibold">Perhatian</h4>
              <p class="text-blue-200 text-sm">Proses Registrasi</p>
            </div>
          </div>
          <p class="text-blue-100">
            Akun yang didaftarkan akan melalui proses verifikasi oleh admin sebelum dapat digunakan. Anda akan menerima email konfirmasi setelah akun disetujui.
          </p>
        </div>
      </div>
    </div>

    <!-- Right Side - Register Form -->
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
              Daftar Akun Baru
            </h2>
            <p class="mt-2 text-slate-600">Isi form berikut untuk mendaftar</p>
          </div>

          <form class="space-y-6" @submit.prevent="handleRegister">
            <!-- Username -->
            <div>
              <label for="username" class="block text-sm font-semibold text-slate-700 mb-2">
                Username
              </label>
              <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <svg class="h-5 w-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                  </svg>
                </div>
                <input
                  id="username"
                  v-model="form.username"
                  name="username"
                  type="text"
                  required
                  class="block w-full pl-10 pr-4 py-3 border border-slate-200 rounded-xl placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white transition-all duration-200"
                  placeholder="Masukkan username"
                >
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
                  placeholder="Minimal 6 karakter"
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
            </div>

            <!-- Confirm Password -->
            <div>
              <label for="confirmPassword" class="block text-sm font-semibold text-slate-700 mb-2">
                Konfirmasi Password
              </label>
              <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <svg class="h-5 w-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                  </svg>
                </div>
                <input
                  id="confirmPassword"
                  v-model="form.confirmPassword"
                  name="confirmPassword"
                  :type="showPassword ? 'text' : 'password'"
                  required
                  class="block w-full pl-10 pr-4 py-3 border border-slate-200 rounded-xl placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white transition-all duration-200"
                  placeholder="Ulangi password"
                >
              </div>
            </div>

            <!-- Photo Upload (Visible only for kasir) -->
            <div v-if="form.level === 'kasir'">
              <label class="block text-sm font-semibold text-slate-700 mb-3">
                Foto Profil
              </label>
              <div class="flex items-center justify-center w-full">
                <label 
                  for="photo" 
                  class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-slate-300 rounded-xl cursor-pointer bg-slate-50 hover:bg-slate-100 transition-colors duration-200"
                  :class="{'border-blue-500 bg-blue-50': isDragging}"
                  @dragover.prevent="isDragging = true"
                  @dragleave.prevent="isDragging = false"
                  @drop.prevent="handleFileDrop"
                >
                  <div class="flex flex-col items-center justify-center pt-5 pb-6" v-if="!form.photo">
                    <svg class="w-8 h-8 mb-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <p class="mb-2 text-sm text-slate-500">
                      <span class="font-semibold">Klik untuk upload</span> atau drag & drop
                    </p>
                    <p class="text-xs text-slate-400">PNG, JPG, JPEG (Max. 2MB)</p>
                  </div>
                  <div v-else class="flex flex-col items-center justify-center">
                    <img 
                      :src="form.photoPreview" 
                      alt="Preview" 
                      class="w-16 h-16 rounded-full object-cover mb-2"
                    >
                    <p class="text-sm text-slate-600">{{ form.photoName }}</p>
                    <button 
                      type="button"
                      @click.stop="removePhoto"
                      class="mt-1 text-xs text-red-500 hover:text-red-700"
                    >
                      Hapus
                    </button>
                  </div>
                  <input 
                    id="photo" 
                    type="file" 
                    accept="image/*" 
                    class="hidden" 
                    @change="handleFileSelect"
                  >
                </label>
              </div>
            </div>

            <!-- Show Password Toggle -->
            <div class="flex items-center">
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



            <!-- Error Message -->
            <div v-if="error" class="rounded-xl bg-red-50 border border-red-200 p-4">
              <div class="flex">
                <svg class="h-5 w-5 text-red-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div class="ml-3">
                  <h3 class="text-sm font-medium text-red-800">
                    {{ error }}
                  </h3>
                </div>
              </div>  
            </div>

            <!-- Success Message -->
            <div v-if="success" class="rounded-xl bg-green-50 border border-green-200 p-4">
              <div class="flex">
                <svg class="h-5 w-5 text-green-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div class="ml-3">
                  <h3 class="text-sm font-medium text-green-800">
                    {{ success }}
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
                    : 'bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 shadow-sm hover:shadow-md'
                ]"
              >
                <svg v-if="loading" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span>{{ loading ? 'Mendaftarkan...' : 'Daftar Sekarang' }}</span>
              </button>
            </div>

            <!-- Login Link -->
            <div class="text-center">
              <p class="text-sm text-slate-600">
                Sudah punya akun?
                <NuxtLink 
                  to="/login"
                  class="font-medium text-blue-600 hover:text-blue-500 transition-colors duration-200"
                >
                  Login di sini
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
const form = reactive({
  username: '',
  email: '',
  password: '',
  confirmPassword: '',
  level: 'kasir',
  photo: null,
  photoPreview: null,
  photoName: ''
})

const error = ref('')
const success = ref('')
const loading = ref(false)
const showPassword = ref(false)
const isDragging = ref(false)

// Handle file selection
const handleFileSelect = (event) => {
  const file = event.target.files[0]
  if (file) {
    validateAndSetFile(file)
  }
}

// Handle file drop
const handleFileDrop = (event) => {
  isDragging.value = false
  const file = event.dataTransfer.files[0]
  if (file) {
    validateAndSetFile(file)
  }
}

// Validate and set file
const validateAndSetFile = (file) => {
  // Check file type
  if (!file.type.startsWith('image/')) {
    error.value = 'File harus berupa gambar'
    return
  }

  // Check file size (2MB)
  if (file.size > 2 * 1024 * 1024) {
    error.value = 'Ukuran file maksimal 2MB'
    return
  }

  form.photo = file
  form.photoName = file.name

  // Create preview
  const reader = new FileReader()
  reader.onload = (e) => {
    form.photoPreview = e.target.result
  }
  reader.readAsDataURL(file)
  
  error.value = ''
}

// Remove photo
const removePhoto = () => {
  form.photo = null
  form.photoPreview = null
  form.photoName = ''
}

const handleRegister = async () => {
  error.value = ''
  success.value = ''
  loading.value = true

  try {
    console.log('🔄 Starting registration...')

    // Validasi client-side
    if (!form.username || !form.email || !form.password || !form.confirmPassword) {
      error.value = 'Semua field harus diisi'
      loading.value = false
      return
    }

    if (form.password !== form.confirmPassword) {
      error.value = 'Password tidak cocok'
      loading.value = false
      return
    }

    if (form.password.length < 6) {
      error.value = 'Password minimal 6 karakter'
      loading.value = false
      return
    }

    // Validasi foto untuk kasir
    if (form.level === 'kasir' && !form.photo) {
      error.value = 'Foto profil wajib diupload untuk role kasir'
      loading.value = false
      return
    }

    console.log('📤 Sending data to API...', {
      username: form.username,
      email: form.email,
      password: '***',
      level: form.level,
      hasPhoto: !!form.photo
    })

    // Create FormData for file upload
    const formData = new FormData()
    formData.append('username', form.username)
    formData.append('email', form.email)
    formData.append('password', form.password)
    formData.append('level', form.level)
    
    // HAPUS BARIS INI: formData.append('gambar', form.gambar)
    // Ganti dengan:
    if (form.photo) {
      formData.append('photo', form.photo) // Pastikan key-nya 'photo'
    }

    const response = await $fetch('http://localhost:8000/api/register', {
      method: 'POST',
      body: formData,
      headers: {
        'Accept': 'application/json'
      }
    })

    console.log('✅ API Response:', response)

    if (response.success) {
      success.value = response.message || 'Registrasi berhasil! Akun Anda menunggu persetujuan admin.'
      
      // Reset form
      form.username = ''
      form.email = ''
      form.password = ''
      form.confirmPassword = ''
      form.level = 'kasir'
      form.photo = null
      form.photoPreview = null
      form.photoName = ''
      
      // Redirect ke login setelah 5 detik
      setTimeout(() => {
        navigateTo('/login')
      }, 5000)
    } else {
      error.value = response.message || 'Terjadi kesalahan saat pendaftaran'
    }

  } catch (err) {
    console.error('❌ Registration error:', err)
    
    if (err.data) {
      if (err.data.errors) {
        const firstError = Object.values(err.data.errors)[0][0]
        error.value = firstError
      } else if (err.data.message) {
        error.value = err.data.message
      } else {
        error.value = 'Terjadi kesalahan saat pendaftaran'
      }
    } else if (err.message) {
      error.value = err.message
    } else {
      error.value = 'Terjadi kesalahan tidak diketahui'
    }
  } finally {
    loading.value = false
  }
}
</script>