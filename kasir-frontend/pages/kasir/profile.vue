<template>
  <div class="min-h-screen bg-gradient-to-br from-green-50 via-white to-green-25">
    <!-- Enhanced Header dengan Glass Effect -->
    <header class="bg-white/80 backdrop-blur-xl shadow-sm border-b border-green-100/50 sticky top-0 z-50">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
          <div class="flex items-center space-x-4">
            <button
              @click="$router.back()"
              class="flex items-center space-x-2 text-green-600 hover:text-green-800 hover:bg-green-50/80 px-3 py-2 rounded-xl transition-all duration-300 group"
            >
              <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
              </svg>
              <span class="font-medium">Kembali</span>
            </button>
            <div class="w-1 h-8 bg-green-200/50 rounded-full"></div>
            <h1 class="text-2xl font-bold bg-gradient-to-r from-green-900 to-green-700 bg-clip-text text-transparent">Profil Saya</h1>
          </div>
          
          <!-- Enhanced User Profile in Header -->
          <div class="flex items-center space-x-4">
            <div class="text-right hidden sm:block">
              <p class="text-sm font-semibold text-green-900">{{ user?.name || user?.username }}</p>
              <p class="text-xs text-green-600 capitalize">Kasir</p>
            </div>
            <div class="relative">
              <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-green-600 to-green-700 flex items-center justify-center shadow-lg border-2 border-white/80 overflow-hidden">
                <img 
                  v-if="user?.photo_url" 
                  :src="user.photo_url" 
                  :alt="user?.name || user?.username"
                  class="w-full h-full rounded-2xl object-cover"
                >
                <div v-else class="text-white font-bold text-lg">
                  {{ getUserInitial(user?.name) }}
                </div>
              </div>
              <!-- Online Status Indicator -->
              <div class="absolute -bottom-1 -right-1 w-3.5 h-3.5 bg-green-400 rounded-full border-2 border-white shadow-sm"></div>
            </div>
          </div>
        </div>
      </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Profile Information Section -->
        <div class="lg:col-span-2 space-y-6">
          <!-- Enhanced Profile Card dengan Glass Effect -->
          <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl shadow-green-500/5 border border-green-100/50 p-8 hover:shadow-2xl hover:shadow-green-500/10 transition-all duration-500">
            <div class="flex items-center justify-between mb-8">
              <h3 class="text-2xl font-bold bg-gradient-to-r from-green-900 to-green-700 bg-clip-text text-transparent">Informasi Profil</h3>
              <div class="flex items-center space-x-2 text-green-500">
                <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                <span class="text-sm font-medium">Auto-save</span>
              </div>
            </div>
            
            <!-- Enhanced Error Message -->
            <div v-if="profileError" class="mb-6 p-4 bg-red-50/80 border border-red-200/50 rounded-2xl backdrop-blur-sm">
              <div class="flex items-center space-x-3">
                <div class="w-8 h-8 bg-red-100 rounded-xl flex items-center justify-center">
                  <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                  </svg>
                </div>
                <p class="text-red-700 font-medium">{{ profileError }}</p>
              </div>
            </div>
            
            <!-- Enhanced Success Message -->
            <div v-if="profileSuccess" class="mb-6 p-4 bg-green-50/80 border border-green-200/50 rounded-2xl backdrop-blur-sm">
              <div class="flex items-center space-x-3">
                <div class="w-8 h-8 bg-green-100 rounded-xl flex items-center justify-center">
                  <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                  </svg>
                </div>
                <p class="text-green-700 font-medium">{{ profileSuccess }}</p>
              </div>
            </div>
            
            <form @submit.prevent="updateProfile" class="space-y-8">
              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Name Field dengan Enhanced Design -->
                <div class="group">
                  <label class="block text-sm font-semibold text-green-700 mb-3">Nama Lengkap</label>
                  <div class="relative">
                    <input
                      v-model="profileForm.name"
                      type="text"
                      required
                      class="w-full bg-white/50 border border-green-200/50 rounded-2xl px-4 py-4 focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-300 backdrop-blur-sm group-hover:border-green-300/50 placeholder-green-400/70"
                      placeholder="Masukkan nama lengkap"
                    >
                    <div class="absolute inset-y-0 right-0 flex items-center pr-4">
                      <svg class="w-5 h-5 text-green-400/70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                      </svg>
                    </div>
                  </div>
                </div>

                <!-- Email Field dengan Enhanced Design -->
                <div class="group">
                  <label class="block text-sm font-semibold text-green-700 mb-3">Email</label>
                  <div class="relative">
                    <input
                      v-model="profileForm.email"
                      type="email"
                      required
                      disabled
                      class="w-full bg-green-50/50 border border-green-200/30 rounded-2xl px-4 py-4 cursor-not-allowed transition-all duration-300 backdrop-blur-sm group-hover:border-green-300/30 text-green-600"
                      placeholder="Masukkan email"
                    >
                    <div class="absolute inset-y-0 right-0 flex items-center pr-4">
                      <svg class="w-5 h-5 text-green-400/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path>
                      </svg>
                    </div>
                  </div>
                  <p class="text-xs text-green-500/80 mt-2 ml-1">Email tidak dapat diubah</p>
                </div>

                <!-- Username Field dengan Enhanced Design -->
                <div class="group">
                  <label class="block text-sm font-semibold text-green-700 mb-3">Username</label>
                  <div class="relative">
                    <input
                      v-model="profileForm.username"
                      type="text"
                      required
                      class="w-full bg-white/50 border border-green-200/50 rounded-2xl px-4 py-4 focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-300 backdrop-blur-sm group-hover:border-green-300/50 placeholder-green-400/70"
                      placeholder="Masukkan username"
                    >
                    <div class="absolute inset-y-0 right-0 flex items-center pr-4">
                      <svg class="w-5 h-5 text-green-400/70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                      </svg>
                    </div>
                  </div>
                </div>

                <!-- Phone Field dengan Enhanced Design -->
                <div class="group">
                  <label class="block text-sm font-semibold text-green-700 mb-3">Nomor Telepon</label>
                  <div class="relative">
                    <input
                      v-model="profileForm.phone"
                      type="tel"
                      class="w-full bg-white/50 border border-green-200/50 rounded-2xl px-4 py-4 focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-300 backdrop-blur-sm group-hover:border-green-300/50 placeholder-green-400/70"
                      placeholder="Masukkan nomor telepon"
                    >
                    <div class="absolute inset-y-0 right-0 flex items-center pr-4">
                      <svg class="w-5 h-5 text-green-400/70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                      </svg>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Bio Field dengan Enhanced Design -->
              <div class="group">
                <label class="block text-sm font-semibold text-green-700 mb-3">Bio</label>
                <div class="relative">
                  <textarea
                    v-model="profileForm.bio"
                    rows="4"
                    class="w-full bg-white/50 border border-green-200/50 rounded-2xl px-4 py-4 focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-300 backdrop-blur-sm group-hover:border-green-300/50 placeholder-green-400/70 resize-none"
                    placeholder="Tentang diri Anda..."
                  ></textarea>
                  <div class="absolute top-4 right-4">
                    <svg class="w-5 h-5 text-green-400/70" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path>
                    </svg>
                  </div>
                </div>
              </div>

              <!-- Enhanced Submit Button -->
              <div class="flex justify-end pt-6">
                <button
                  type="submit"
                  :disabled="profileLoading"
                  class="bg-gradient-to-r from-green-600 to-green-700 text-white px-8 py-4 rounded-2xl hover:from-green-700 hover:to-green-800 transition-all duration-300 disabled:opacity-50 flex items-center space-x-3 shadow-lg shadow-green-500/25 hover:shadow-green-500/40 hover:scale-105 font-semibold"
                >
                  <svg v-if="profileLoading" class="animate-spin -ml-1 mr-2 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                  </svg>
                  <span>{{ profileLoading ? 'Menyimpan...' : 'Simpan Perubahan' }}</span>
                  <svg v-if="!profileLoading" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                  </svg>
                </button>
              </div>
            </form>
          </div>

          <!-- Enhanced Change Password Card -->
          <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl shadow-green-500/5 border border-green-100/50 p-8 hover:shadow-2xl hover:shadow-green-500/10 transition-all duration-500">
            <h3 class="text-2xl font-bold bg-gradient-to-r from-green-900 to-green-700 bg-clip-text text-transparent mb-8">Ubah Password</h3>
            
            <!-- Enhanced Error Message -->
            <div v-if="passwordError" class="mb-6 p-4 bg-red-50/80 border border-red-200/50 rounded-2xl backdrop-blur-sm">
              <div class="flex items-center space-x-3">
                <div class="w-8 h-8 bg-red-100 rounded-xl flex items-center justify-center">
                  <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                  </svg>
                </div>
                <p class="text-red-700 font-medium">{{ passwordError }}</p>
              </div>
            </div>
            
            <!-- Enhanced Success Message -->
            <div v-if="passwordSuccess" class="mb-6 p-4 bg-green-50/80 border border-green-200/50 rounded-2xl backdrop-blur-sm">
              <div class="flex items-center space-x-3">
                <div class="w-8 h-8 bg-green-100 rounded-xl flex items-center justify-center">
                  <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                  </svg>
                </div>
                <p class="text-green-700 font-medium">{{ passwordSuccess }}</p>
              </div>
            </div>
            
            <form @submit.prevent="changePassword" class="space-y-8">
              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Current Password dengan Enhanced Design -->
                <div class="md:col-span-2 group">
                  <label class="block text-sm font-semibold text-green-700 mb-3">Password Saat Ini</label>
                  <div class="relative">
                    <input
                      v-model="passwordForm.current_password"
                      :type="showCurrentPassword ? 'text' : 'password'"
                      required
                      class="w-full bg-white/50 border border-green-200/50 rounded-2xl px-4 py-4 focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-300 backdrop-blur-sm group-hover:border-green-300/50 placeholder-green-400/70 pr-12"
                      placeholder="Masukkan password saat ini"
                    >
                    <button
                      type="button"
                      @click="showCurrentPassword = !showCurrentPassword"
                      class="absolute inset-y-0 right-0 flex items-center pr-4 text-green-500 hover:text-green-700 transition-colors duration-300"
                    >
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <template v-if="showCurrentPassword">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>
                        </template>
                        <template v-else>
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </template>
                      </svg>
                    </button>
                  </div>
                </div>

                <!-- New Password dengan Enhanced Design -->
                <div class="group">
                  <label class="block text-sm font-semibold text-green-700 mb-3">Password Baru</label>
                  <div class="relative">
                    <input
                      v-model="passwordForm.new_password"
                      :type="showNewPassword ? 'text' : 'password'"
                      required
                      minlength="6"
                      class="w-full bg-white/50 border border-green-200/50 rounded-2xl px-4 py-4 focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-300 backdrop-blur-sm group-hover:border-green-300/50 placeholder-green-400/70 pr-12"
                      placeholder="Password baru (min. 6 karakter)"
                    >
                    <button
                      type="button"
                      @click="showNewPassword = !showNewPassword"
                      class="absolute inset-y-0 right-0 flex items-center pr-4 text-green-500 hover:text-green-700 transition-colors duration-300"
                    >
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <template v-if="showNewPassword">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>
                        </template>
                        <template v-else>
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </template>
                      </svg>
                    </button>
                  </div>
                </div>

                <!-- Confirm Password dengan Enhanced Design -->
                <div class="group">
                  <label class="block text-sm font-semibold text-green-700 mb-3">Konfirmasi Password</label>
                  <div class="relative">
                    <input
                      v-model="passwordForm.new_password_confirmation"
                      :type="showConfirmPassword ? 'text' : 'password'"
                      required
                      class="w-full bg-white/50 border border-green-200/50 rounded-2xl px-4 py-4 focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-300 backdrop-blur-sm group-hover:border-green-300/50 placeholder-green-400/70 pr-12"
                      placeholder="Konfirmasi password baru"
                    >
                    <button
                      type="button"
                      @click="showConfirmPassword = !showConfirmPassword"
                      class="absolute inset-y-0 right-0 flex items-center pr-4 text-green-500 hover:text-green-700 transition-colors duration-300"
                    >
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <template v-if="showConfirmPassword">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>
                        </template>
                        <template v-else>
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </template>
                      </svg>
                    </button>
                  </div>
                </div>
              </div>

              <!-- Enhanced Submit Button -->
              <div class="flex justify-end pt-6">
                <button
                  type="submit"
                  :disabled="passwordLoading"
                  class="bg-gradient-to-r from-green-600 to-green-700 text-white px-8 py-4 rounded-2xl hover:from-green-700 hover:to-green-800 transition-all duration-300 disabled:opacity-50 flex items-center space-x-3 shadow-lg shadow-green-500/25 hover:shadow-green-500/40 hover:scale-105 font-semibold"
                >
                  <svg v-if="passwordLoading" class="animate-spin -ml-1 mr-2 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                  </svg>
                  <span>{{ passwordLoading ? 'Mengubah...' : 'Ubah Password' }}</span>
                  <svg v-if="!passwordLoading" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                  </svg>
                </button>
              </div>
            </form>
          </div>
        </div>

        <!-- Profile Photo & Sidebar Section -->
        <div class="space-y-6">
          <!-- Enhanced Profile Photo Card -->
          <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl shadow-green-500/5 border border-green-100/50 p-8 hover:shadow-2xl hover:shadow-green-500/10 transition-all duration-500">
            <h3 class="text-2xl font-bold bg-gradient-to-r from-green-900 to-green-700 bg-clip-text text-transparent mb-6">Foto Profil</h3>
            
            <!-- Enhanced Upload Error -->
            <div v-if="uploadError" class="mb-6 p-4 bg-red-50/80 border border-red-200/50 rounded-2xl backdrop-blur-sm">
              <div class="flex items-center space-x-3">
                <div class="w-8 h-8 bg-red-100 rounded-xl flex items-center justify-center">
                  <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                  </svg>
                </div>
                <p class="text-red-700 font-medium text-sm">{{ uploadError }}</p>
              </div>
            </div>
            
            <div class="flex flex-col items-center space-y-6">
              <!-- Enhanced Profile Photo -->
              <div class="relative">
                <div class="w-32 h-32 rounded-3xl bg-gradient-to-br from-green-600 to-green-700 flex items-center justify-center shadow-2xl shadow-green-500/25 border-4 border-white/80 overflow-hidden relative">
                  <img 
                    v-if="profileForm.photo_url" 
                    :src="profileForm.photo_url" 
                    alt="Profile Photo"
                    class="w-full h-full rounded-3xl object-cover"
                  >
                  <div v-else class="text-white font-bold text-4xl">
                    {{ getUserInitial(user?.name) }}
                  </div>
                  <!-- Animated Gradient Overlay -->
                  <div class="absolute inset-0 bg-gradient-to-br from-green-400/20 to-green-600/20 rounded-3xl"></div>
                </div>
                
                <!-- Upload Progress dengan Enhanced Design -->
                <div v-if="uploadProgress > 0" class="absolute inset-0 flex items-center justify-center bg-black/50 rounded-3xl backdrop-blur-sm">
                  <div class="text-center">
                    <div class="w-16 h-16 border-4 border-green-500 border-t-transparent rounded-full animate-spin mb-2"></div>
                    <div class="text-white font-semibold text-sm">{{ uploadProgress }}%</div>
                  </div>
                </div>
              </div>

              <!-- Enhanced Upload Actions -->
              <div class="flex flex-col space-y-3 w-full">
                <label class="cursor-pointer">
                  <input
                    type="file"
                    ref="fileInput"
                    @change="handleFileSelect"
                    accept="image/*"
                    class="hidden"
                  >
                  <span class="block w-full bg-gradient-to-r from-green-600 to-green-700 text-white text-center py-3.5 px-4 rounded-2xl hover:from-green-700 hover:to-green-800 transition-all duration-300 shadow-lg shadow-green-500/25 hover:shadow-green-500/40 font-semibold">
                    Pilih Foto
                  </span>
                </label>
                
                <button
                  v-if="profileForm.photo_url"
                  @click="removePhoto"
                  class="w-full bg-gradient-to-r from-red-600 to-red-700 text-white py-3.5 px-4 rounded-2xl hover:from-red-700 hover:to-red-800 transition-all duration-300 shadow-lg shadow-red-500/25 hover:shadow-red-500/40 font-semibold"
                >
                  Hapus Foto
                </button>
                
                <p class="text-xs text-green-500/80 text-center mt-2">
                  Format: JPG, PNG, GIF (max 2MB)
                </p>
              </div>
            </div>
          </div>

          <!-- Enhanced Account Info Card -->
          <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl shadow-green-500/5 border border-green-100/50 p-8 hover:shadow-2xl hover:shadow-green-500/10 transition-all duration-500">
            <h3 class="text-2xl font-bold bg-gradient-to-r from-green-900 to-green-700 bg-clip-text text-transparent mb-6">Informasi Akun</h3>
            
            <div class="space-y-4">
              <div class="flex justify-between items-center p-3 bg-green-50/50 rounded-2xl">
                <span class="text-sm font-medium text-green-700">Role</span>
                <span class="text-sm font-semibold text-green-900 capitalize px-3 py-1 bg-white rounded-xl border border-green-200/50">Kasir</span>
              </div>
              
              <div class="flex justify-between items-center p-3 bg-green-50/50 rounded-2xl">
                <span class="text-sm font-medium text-green-700">Status</span>
                <span class="text-sm font-semibold text-green-900 px-3 py-1 bg-white rounded-xl border border-green-200/50 flex items-center space-x-2">
                  <div class="w-2 h-2 bg-green-400 rounded-full"></div>
                  <span>Aktif</span>
                </span>
              </div>
              
              <div class="flex justify-between items-center p-3 bg-green-50/50 rounded-2xl">
                <span class="text-sm font-medium text-green-700">Bergabung</span>
                <span class="text-sm font-semibold text-green-900 px-3 py-1 bg-white rounded-xl border border-green-200/50">{{ formatDate(userProfileData?.created_at) }}</span>
              </div>

              <div class="flex justify-between items-center p-3 bg-green-50/50 rounded-2xl">
                <span class="text-sm font-medium text-green-700">Terakhir Login</span>
                <span class="text-sm font-semibold text-green-900 px-3 py-1 bg-white rounded-xl border border-green-200/50">{{ formatDate(userProfileData?.last_login) }}</span>
              </div>
            </div>
          </div>

          <!-- Enhanced Danger Zone -->
          <div class="bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl shadow-red-500/5 border border-red-100/50 p-8 hover:shadow-2xl hover:shadow-red-500/10 transition-all duration-500">
            <h3 class="text-2xl font-bold bg-gradient-to-r from-red-900 to-red-700 bg-clip-text text-transparent mb-4">Zona Berbahaya</h3>
            
            <div class="space-y-4">
              <p class="text-sm text-red-600 bg-red-50/50 p-4 rounded-2xl border border-red-200/50">
                ⚠️ Tindakan ini tidak dapat dibatalkan. Hapus akun Anda secara permanen.
              </p>
              
              <button
                @click="confirmDeleteAccount"
                class="w-full bg-gradient-to-r from-red-600 to-red-700 text-white py-3.5 px-4 rounded-2xl hover:from-red-700 hover:to-red-800 transition-all duration-300 shadow-lg shadow-red-500/25 hover:shadow-red-500/40 font-semibold flex items-center justify-center space-x-2"
              >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                </svg>
                <span>Hapus Akun</span>
              </button>
            </div>
          </div>
        </div>
      </div>
    </main>
  </div>
</template>

<script setup>
definePageMeta({
  middleware: 'auth'
})

const { user, logout, updateUser } = useAuth()
const fileInput = ref(null)

// Loading states
const profileLoading = ref(false)
const passwordLoading = ref(false)
const uploadProgress = ref(0)

// Error states
const profileError = ref('')
const profileSuccess = ref('')
const passwordError = ref('')
const passwordSuccess = ref('')
const uploadError = ref('')

// Show password states
const showCurrentPassword = ref(false)
const showNewPassword = ref(false)
const showConfirmPassword = ref(false)

// Store profile data separately
const userProfileData = ref({
  created_at: null,
  last_login: null
})

// Forms
const profileForm = ref({
  name: '',
  email: '',
  username: '',
  phone: '',
  bio: '',
  photo_url: null
})

const passwordForm = ref({
  current_password: '',
  new_password: '',
  new_password_confirmation: ''
})

// Utility functions
const getUserInitial = (name) => {
  if (!name) return 'K'
  return name.charAt(0).toUpperCase()
}

// Format date dengan enhanced design
const formatDate = (dateString) => {
  if (!dateString) return '-'
  
  try {
    const date = new Date(dateString)
    
    // Cek jika date valid
    if (isNaN(date.getTime())) {
      return '-'
    }
    
    return date.toLocaleDateString('id-ID', {
      day: '2-digit',
      month: '2-digit',
      year: 'numeric',
      hour: '2-digit',
      minute: '2-digit'
    })
  } catch (error) {
    console.error('Error formatting date:', error)
    return '-'
  }
}

// Clear messages
const clearMessages = () => {
  profileError.value = ''
  profileSuccess.value = ''
  passwordError.value = ''
  passwordSuccess.value = ''
  uploadError.value = ''
}

// Load user profile
const loadUserProfile = async () => {
  try {
    console.log('👤 Loading user profile...')

    const response = await $fetch(`http://127.0.0.1:8000/api/profile?email=${user.value.email}`, {
      method: 'GET',
      headers: {
        'Authorization': `Bearer ${useAuth().token.value}`,
        'Accept': 'application/json'
      }
    })

    console.log('📦 Profile response:', response)

    if (response?.success) {
      const profileData = response.data
      
      // Simpan data lengkap termasuk created_at dan last_login
      userProfileData.value = {
        created_at: profileData.created_at,
        last_login: profileData.last_login
      }
      
      profileForm.value = {
        name: profileData.name || user.value?.name || '',
        email: profileData.email || user.value?.email || '',
        username: profileData.username || user.value?.username || '',
        phone: profileData.phone || user.value?.phone || '',
        bio: profileData.bio || user.value?.bio || '',
        photo_url: profileData.photo_url || user.value?.photo_url || null
      }
      console.log('✅ User profile loaded:', profileForm.value)
      console.log('📅 Profile dates - Created:', userProfileData.value.created_at, 'Last Login:', userProfileData.value.last_login)
    } else {
      console.warn('⚠️ No profile data found, using auth user data')
      // Fallback to auth user data
      userProfileData.value = {
        created_at: user.value?.created_at,
        last_login: user.value?.last_login
      }
      
      profileForm.value = {
        name: user.value?.name || '',
        email: user.value?.email || '',
        username: user.value?.username || '',
        phone: user.value?.phone || '',
        bio: user.value?.bio || '',
        photo_url: user.value?.photo_url || null
      }
    }
  } catch (error) {
    console.error('🚨 Error loading user profile:', error)
    // Fallback to auth user data
    userProfileData.value = {
      created_at: user.value?.created_at,
      last_login: user.value?.last_login
    }
    
    profileForm.value = {
      name: user.value?.name || '',
      email: user.value?.email || '',
      username: user.value?.username || '',
      phone: user.value?.phone || '',
      bio: user.value?.bio || '',
      photo_url: user.value?.photo_url || null
    }
  }
}

// Update profile
const updateProfile = async () => {
  try {
    clearMessages()
    profileLoading.value = true
    console.log('💾 Updating profile...', profileForm.value)

    const response = await $fetch('http://127.0.0.1:8000/api/profile', {
      method: 'PUT',
      body: profileForm.value,
      headers: {
        'Authorization': `Bearer ${useAuth().token.value}`,
        'Accept': 'application/json',
        'Content-Type': 'application/json'
      }
    })

    console.log('📨 Update response:', response)

    if (response?.success) {
      // Update user data in auth store
      if (response.data) {
        updateUser(response.data)
      }
      profileSuccess.value = 'Profil berhasil diperbarui!'
      console.log('✅ Profile updated successfully')
    } else {
      profileError.value = response?.message || 'Gagal memperbarui profil'
      console.error('❌ Profile update failed:', response)
    }
  } catch (error) {
    console.error('🚨 Error updating profile:', error)
    
    if (error.data) {
      profileError.value = error.data.message || 'Terjadi kesalahan saat memperbarui profil'
    } else {
      profileError.value = 'Terjadi kesalahan saat memperbarui profil'
    }
  } finally {
    profileLoading.value = false
  }
}

// Change password
const changePassword = async () => {
  try {
    clearMessages()
    passwordLoading.value = true
    console.log('🔐 Changing password...')

    // Validate password confirmation
    if (passwordForm.value.new_password !== passwordForm.value.new_password_confirmation) {
      passwordError.value = 'Konfirmasi password tidak sesuai'
      return
    }

    // Validate password length
    if (passwordForm.value.new_password.length < 6) {
      passwordError.value = 'Password baru harus minimal 6 karakter'
      return
    }

    const response = await $fetch('http://127.0.0.1:8000/api/change-password', {
      method: 'POST',
      body: {
        email: user.value.email,
        current_password: passwordForm.value.current_password,
        new_password: passwordForm.value.new_password,
        level: user.value.level
      },
      headers: {
        'Authorization': `Bearer ${useAuth().token.value}`,
        'Accept': 'application/json',
        'Content-Type': 'application/json'
      }
    })

    console.log('📨 Password change response:', response)

    if (response?.success) {
      passwordSuccess.value = 'Password berhasil diubah!'
      // Reset form
      passwordForm.value = {
        current_password: '',
        new_password: '',
        new_password_confirmation: ''
      }
      showCurrentPassword.value = false
      showNewPassword.value = false
      showConfirmPassword.value = false
      console.log('✅ Password changed successfully')
    } else {
      passwordError.value = response?.message || 'Gagal mengubah password'
      console.error('❌ Password change failed:', response)
    }
  } catch (error) {
    console.error('🚨 Error changing password:', error)
    
    if (error.data) {
      passwordError.value = error.data.message || 'Terjadi kesalahan saat mengubah password'
    } else {
      passwordError.value = 'Terjadi kesalahan saat mengubah password'
    }
  } finally {
    passwordLoading.value = false
  }
}

// Handle file select
const handleFileSelect = async (event) => {
  const file = event.target.files[0]
  if (!file) return

  // Validate file type and size
  const validTypes = ['image/jpeg', 'image/png', 'image/gif']
  const maxSize = 2 * 1024 * 1024 // 2MB

  if (!validTypes.includes(file.type)) {
    uploadError.value = 'Format file tidak didukung. Gunakan JPG, PNG, atau GIF.'
    return
  }

  if (file.size > maxSize) {
    uploadError.value = 'Ukuran file terlalu besar. Maksimal 2MB.'
    return
  }

  await uploadPhoto(file)
}

// Upload photo
const uploadPhoto = async (file) => {
  try {
    clearMessages()
    uploadProgress.value = 10
    console.log('📸 Uploading photo...', file)

    const formData = new FormData()
    formData.append('email', user.value.email)
    formData.append('photo', file)

    const response = await $fetch('http://127.0.0.1:8000/api/profile/photo', {
      method: 'POST',
      body: formData,
      headers: {
        'Authorization': `Bearer ${useAuth().token.value}`
      },
      onRequest: () => {
        uploadProgress.value = 30
      },
      onResponse: () => {
        uploadProgress.value = 100
      }
    })

    console.log('📨 Photo upload response:', response)

    if (response?.success) {
      // Update profile form and user data
      profileForm.value.photo_url = response.data.photo_url
      
      // Update auth user
      if (user.value) {
        updateUser({
          ...user.value,
          photo_url: response.data.photo_url
        })
      }
      
      console.log('✅ Photo uploaded successfully and saved to database')
    } else {
      uploadError.value = response?.message || 'Gagal mengupload foto'
      console.error('❌ Photo upload failed:', response)
    }
  } catch (error) {
    console.error('🚨 Error uploading photo:', error)
    
    if (error.data) {
      uploadError.value = error.data.message || 'Terjadi kesalahan saat mengupload foto'
    } else {
      uploadError.value = 'Terjadi kesalahan saat mengupload foto'
    }
  } finally {
    uploadProgress.value = 0
    // Reset file input
    if (fileInput.value) {
      fileInput.value.value = ''
    }
  }
}

// Remove photo
const removePhoto = async () => {
  if (!confirm('Apakah Anda yakin ingin menghapus foto profil?')) {
    return
  }

  try {
    clearMessages()
    console.log('🗑️ Removing photo...')

    const response = await $fetch(`http://127.0.0.1:8000/api/profile/photo?email=${user.value.email}`, {
      method: 'DELETE',
      headers: {
        'Authorization': `Bearer ${useAuth().token.value}`
      }
    })

    console.log('📨 Photo remove response:', response)

    if (response?.success) {
      // Update profile form and user data
      profileForm.value.photo_url = null
      
      // Update auth user
      if (user.value) {
        updateUser({
          ...user.value,
          photo_url: null
        })
      }
      
      console.log('✅ Photo removed successfully from database')
    } else {
      uploadError.value = response?.message || 'Gagal menghapus foto'
      console.error('❌ Photo remove failed:', response)
    }
  } catch (error) {
    console.error('🚨 Error removing photo:', error)
    uploadError.value = 'Terjadi kesalahan saat menghapus foto'
  }
}

// Confirm delete account
const confirmDeleteAccount = () => {
  if (confirm('Apakah Anda yakin ingin menghapus akun? Tindakan ini tidak dapat dibatalkan!')) {
    alert('Fitur hapus akun sedang dalam pengembangan')
  }
}

// Initialize
onMounted(() => {
  loadUserProfile()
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

/* Enhanced profile photo animations */
.profile-photo-enter-active, .profile-photo-leave-active {
  transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

.profile-photo-enter-from {
  opacity: 0;
  transform: scale(0.8) rotate(-10deg);
}

.profile-photo-leave-to {
  opacity: 0;
  transform: scale(0.8) rotate(-10deg);
}

/* Advanced form field animations */
.form-field-enter-active, .form-field-leave-active {
  transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

.form-field-enter-from {
  opacity: 0;
  transform: translateX(-30px);
}

.form-field-leave-to {
  opacity: 0;
  transform: translateX(-30px);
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

/* Enhanced form field hover effects */
.form-field {
  transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

.form-field:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
  border-color: rgba(34, 197, 94, 0.3);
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
  box-shadow: 0 0 20px rgba(34, 197, 94, 0.4);
}

.progress-step.completed {
  transform: scale(1.05);
  box-shadow: 0 0 15px rgba(34, 197, 94, 0.3);
}

/* Advanced upload progress animations */
.upload-progress {
  transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

.upload-progress.active {
  animation: upload-pulse 2s ease-in-out infinite;
}

@keyframes upload-pulse {
  0%, 100% {
    opacity: 1;
    transform: scale(1);
  }
  50% {
    opacity: 0.8;
    transform: scale(1.05);
  }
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
  box-shadow: 0 10px 25px -5px rgba(16, 185, 129, 0.1), 0 10px 10px -5px rgba(16, 185, 129, 0.04);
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
  outline: 2px solid #10b981;
  outline-offset: 2px;
  box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
}

/* Enhanced micro-interactions for form fields */
.form-field-remove:hover {
  transform: scale(1.2) rotate(90deg);
  transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

/* Advanced password visibility toggle */
.password-toggle {
  transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

.password-toggle:hover {
  transform: scale(1.1);
  color: rgba(16, 185, 129, 0.8);
}

/* Enhanced danger zone animations */
.danger-zone-enter-active, .danger-zone-leave-active {
  transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
}

.danger-zone-enter-from {
  opacity: 0;
  transform: translateY(30px) scale(0.9);
}

.danger-zone-leave-to {
  opacity: 0;
  transform: translateY(30px) scale(0.9);
}

/* Advanced success animations */
.success-animation {
  animation: success-bounce 0.8s ease-out;
}

@keyframes success-bounce {
  0% {
    transform: scale(0.8) rotate(-5deg);
    opacity: 0;
  }
  50% {
    transform: scale(1.1) rotate(2deg);
    opacity: 1;
  }
  100% {
    transform: scale(1) rotate(0deg);
    opacity: 1;
  }
}

/* Enhanced error animations */
.error-animation {
  animation: error-shake 0.6s ease-out;
}

@keyframes error-shake {
  0%, 100% {
    transform: translateX(0);
  }
  25% {
    transform: translateX(-5px);
  }
  75% {
    transform: translateX(5px);
  }
}

/* Advanced loading spinner */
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

/* Enhanced gentle pulse for status indicators */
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

.gentle-pulse {
  animation: gentle-pulse 2s ease-in-out infinite;
}

/* Enhanced custom scrollbar */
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

/* Enhanced card hover effects */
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
  background: linear-gradient(135deg, #166534, #16a34a, #22c55e, #4ade80);
  background-size: 200% 200%;
  animation: gradient 4s ease infinite;
}

/* Enhanced shadow effects */
.shadow-glow {
  box-shadow: 0 0 20px rgba(34, 197, 94, 0.15);
}

.shadow-glow:hover {
  box-shadow: 0 0 30px rgba(34, 197, 94, 0.25);
}

.shadow-glow-strong {
  box-shadow: 0 0 40px rgba(34, 197, 94, 0.3);
}

.shadow-glow-strong:hover {
  box-shadow: 0 0 60px rgba(34, 197, 94, 0.4);
}

/* Enhanced empty state styling */
.empty-state {
  background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 100%);
  border: 2px dashed rgba(34, 197, 94, 0.3);
  animation: gentle-pulse 3s ease-in-out infinite;
}

/* Custom border gradients */
.border-gradient {
  border: 2px solid transparent;
  background: linear-gradient(white, white) padding-box,
              linear-gradient(135deg, #22c55e, #16a34a) border-box;
}

/* Enhanced button hover effects */
button:hover {
  transform: translateY(-2px);
}

/* Enhanced focus states for form fields */
input:focus, textarea:focus {
  transform: translateY(-1px);
  box-shadow: 0 10px 25px -5px rgba(34, 197, 94, 0.1), 0 10px 10px -5px rgba(34, 197, 94, 0.04);
}

/* Enhanced hover effects for groups */
.group:hover .group-hover\:scale-105 {
  transform: scale(1.05);
}
</style>