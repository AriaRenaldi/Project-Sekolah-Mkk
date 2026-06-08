<template>
  <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 flex">
    <!-- Left Side - Information Panel (Dinamis sesuai metode) -->
    <div class="hidden lg:flex lg:flex-1 relative overflow-hidden"
         :class="metode === 'email' ? 'bg-gradient-to-br from-slate-800 via-slate-900 to-blue-900' : 'bg-gradient-to-br from-emerald-800 via-emerald-900 to-green-900'">
      
      <!-- Background Pattern -->
      <div class="absolute inset-0 opacity-5">
        <div class="absolute top-10 left-10 w-32 h-32 bg-white rounded-full"></div>
        <div class="absolute top-40 right-20 w-24 h-24 bg-white rounded-full"></div>
        <div class="absolute bottom-20 left-20 w-28 h-28 bg-white rounded-full"></div>
      </div>
      
      <div class="relative z-10 flex flex-col justify-center px-12 xl:px-20 py-12">
        <!-- Logo (Berubah sesuai metode) -->
        <div class="mb-12">
          <div class="w-16 h-16 rounded-2xl flex items-center justify-center shadow-lg mb-4"
               :class="metode === 'email' ? 'bg-gradient-to-r from-blue-400 to-cyan-400' : 'bg-gradient-to-r from-green-400 to-emerald-400'">
            <svg v-if="metode === 'email'" class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
            </svg>
            <svg v-else class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
            </svg>
          </div>
          <h1 class="text-3xl font-bold text-white">
            {{ metode === 'email' ? 'Reset Password via Email' : 'Reset Password via WhatsApp' }}
          </h1>
          <p class="text-slate-300 mt-2">
            {{ metode === 'email' 
              ? 'Kode OTP akan dikirim ke alamat email Anda' 
              : 'Kode OTP akan dikirim ke nomor WhatsApp Anda' 
            }}
          </p>
        </div>

        <!-- Info Panel Khusus Email -->
        <div v-if="metode === 'email'" class="mt-8 p-6 bg-blue-500/20 backdrop-blur-sm rounded-2xl border border-blue-400/30">
          <div class="flex items-center space-x-3 mb-3">
            <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center">
              <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
              </svg>
            </div>
            <div>
              <h4 class="text-white font-semibold">Via Email</h4>
              <p class="text-blue-200 text-sm">Cukup masukkan email Anda</p>
            </div>
          </div>
          <p class="text-blue-100 text-sm">
            Kode OTP akan dikirim ke email yang terdaftar. Cek juga folder spam.
          </p>
        </div>

        <!-- Info Panel Khusus WhatsApp -->
        <div v-else class="mt-8 p-6 bg-green-500/20 backdrop-blur-sm rounded-2xl border border-green-400/30">
          <div class="flex items-center space-x-3 mb-3">
            <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center">
              <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
              </svg>
            </div>
            <div>
              <h4 class="text-white font-semibold">Via WhatsApp</h4>
              <p class="text-green-200 text-sm">Masukkan email & nomor WhatsApp</p>
            </div>
          </div>
          <p class="text-green-100 text-sm">
            Kode OTP akan dikirim ke nomor WhatsApp Anda. Pastikan nomor sudah terdaftar.
          </p>
        </div>

        <!-- Security Tips -->
        <div class="mt-12 space-y-6">
          <div class="flex items-start space-x-4">
            <div class="w-10 h-10 bg-amber-500/20 rounded-xl flex items-center justify-center flex-shrink-0 mt-1">
              <svg class="w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.35 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
              </svg>
            </div>
            <div>
              <h3 class="text-lg font-semibold text-white">Jaga Kerahasiaan</h3>
              <p class="text-slate-400 mt-1">Jangan pernah membagikan kode OTP kepada siapapun</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Right Side - Change Password Form -->
    <div class="flex-1 flex flex-col justify-center py-12 px-4 sm:px-6 lg:px-20">
      <div class="mx-auto w-full max-w-md">
        <!-- Mobile Logo -->
        <div class="lg:hidden flex justify-center mb-8">
          <div class="w-16 h-16 rounded-2xl flex items-center justify-center shadow-lg"
               :class="metode === 'email' ? 'bg-gradient-to-r from-blue-600 to-cyan-600' : 'bg-gradient-to-r from-green-600 to-emerald-600'">
            <svg v-if="metode === 'email'" class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
            </svg>
            <svg v-else class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
            </svg>
          </div>
        </div>

        <!-- Pilihan Metode -->
        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 p-4 mb-6">
          <div class="flex items-center justify-between bg-slate-100 p-1 rounded-xl">
            <button
              @click="metode = 'email'"
              class="flex-1 py-3 px-4 rounded-xl text-sm font-semibold transition-all duration-200 flex items-center justify-center space-x-2"
              :class="metode === 'email' 
                ? 'bg-white text-blue-600 shadow-md' 
                : 'text-slate-600 hover:text-blue-600'"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
              </svg>
              <span>Via Email</span>
            </button>
            <button
              @click="metode = 'whatsapp'"
              class="flex-1 py-3 px-4 rounded-xl text-sm font-semibold transition-all duration-200 flex items-center justify-center space-x-2"
              :class="metode === 'whatsapp' 
                ? 'bg-white text-green-600 shadow-md' 
                : 'text-slate-600 hover:text-green-600'"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
              </svg>
              <span>Via WhatsApp</span>
            </button>
          </div>
        </div>

        <div class="bg-white rounded-2xl shadow-xl border border-slate-200 p-8">
          <!-- Step Indicator -->
          <div class="mb-8">
            <div class="flex items-center justify-between">
              <div class="flex items-center">
                <div :class="[
                  'w-8 h-8 rounded-full flex items-center justify-center text-sm font-semibold',
                  step === 'request' 
                    ? metode === 'email' ? 'bg-blue-600 text-white' : 'bg-green-600 text-white'
                    : metode === 'email' ? 'bg-blue-100 text-blue-600' : 'bg-green-100 text-green-600'
                ]">
                  1
                </div>
                <div class="ml-3">
                  <p class="text-sm font-medium text-slate-700">Request OTP</p>
                  <p class="text-xs text-slate-500">
                    {{ metode === 'email' ? 'Masukkan email' : 'Masukkan email & nomor WA' }}
                  </p>
                </div>
              </div>
              <div class="w-12 h-0.5 bg-slate-200"></div>
              <div class="flex items-center">
                <div :class="[
                  'w-8 h-8 rounded-full flex items-center justify-center text-sm font-semibold',
                  step === 'verify' 
                    ? metode === 'email' ? 'bg-blue-600 text-white' : 'bg-green-600 text-white'
                    : 'bg-slate-200 text-slate-600'
                ]">
                  2
                </div>
                <div class="ml-3">
                  <p class="text-sm font-medium text-slate-700">Verifikasi</p>
                  <p class="text-xs text-slate-500">Masukkan kode & password baru</p>
                </div>
              </div>
            </div>
          </div>

          <div class="text-center mb-8">
            <h2 class="text-2xl font-bold text-slate-800">
              {{ step === 'request' 
                ? (metode === 'email' ? 'Reset via Email' : 'Reset via WhatsApp')
                : 'Verifikasi OTP'
              }}
            </h2>
            <p class="mt-2 text-slate-600">
              {{ step === 'request' 
                ? (metode === 'email' 
                    ? 'Masukkan email terdaftar' 
                    : 'Masukkan email & nomor WhatsApp terdaftar')
                : (metode === 'email'
                    ? 'Kode OTP telah dikirim ke email Anda'
                    : 'Kode OTP telah dikirim ke WhatsApp Anda')
              }}
            </p>
          </div>

          <form class="space-y-6" @submit.prevent="step === 'request' ? requestOtp() : handleChangePassword()">
            <!-- FIELD UNTUK EMAIL - Tampil di kedua metode -->
            <div>
              <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">
                Alamat Email <span class="text-red-500">*</span>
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
                  type="email"
                  required
                  :disabled="step === 'verify'"
                  class="block w-full pl-10 pr-4 py-3 border border-slate-200 rounded-xl placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white transition-all duration-200 disabled:bg-slate-50 disabled:text-slate-500"
                  placeholder="nama@perusahaan.com"
                >
              </div>
            </div>

            <!-- FIELD UNTUK WHATSAPP - Tampil hanya jika metode = whatsapp dan step = request -->
            <div v-if="metode === 'whatsapp' && step === 'request'">
              <label for="phone" class="block text-sm font-semibold text-slate-700 mb-2">
                Nomor WhatsApp <span class="text-red-500">*</span>
              </label>
              <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <svg class="h-5 w-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                  </svg>
                </div>
                <input
                  id="phone"
                  v-model="form.phone"
                  type="tel"
                  required
                  class="block w-full pl-10 pr-4 py-3 border border-slate-200 rounded-xl placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent bg-white transition-all duration-200"
                  placeholder="081234567890"
                >
              </div>
              <p class="mt-1 text-xs text-slate-500">
                Gunakan format: 081234567890 atau 6281234567890
              </p>
            </div>

            <!-- STEP 1: Request OTP -->
            <template v-if="step === 'request'">
              <!-- Role Selection -->
              <div class="relative">
                <label class="block text-sm font-semibold text-slate-700 mb-3">Role Akun <span class="text-red-500">*</span></label>
                <div class="relative w-full grid grid-cols-2 gap-3 p-1 bg-slate-100 rounded-2xl">
                  <div
                    class="absolute top-1 left-1 w-[calc(50%-0.25rem)] h-[calc(100%-0.5rem)] bg-white shadow-sm rounded-xl transition-all duration-500 ease-in-out"
                    :class="form.level === 'kasir' ? 'translate-x-full' : 'translate-x-0'"
                  ></div>
                  <button
                    type="button"
                    @click="form.level = 'super_admin'"
                    class="relative z-10 py-3 px-4 rounded-xl text-sm font-semibold transition-all duration-300 flex flex-col items-center justify-center"
                    :class="form.level === 'super_admin' 
                      ? (metode === 'email' ? 'text-blue-600' : 'text-green-600')
                      : 'text-slate-500 hover:text-slate-700'"
                  >
                    <svg class="w-5 h-5 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    Super Admin
                  </button>
                  <button
                    type="button"
                    @click="form.level = 'kasir'"
                    class="relative z-10 py-3 px-4 rounded-xl text-sm font-semibold transition-all duration-300 flex flex-col items-center justify-center"
                    :class="form.level === 'kasir' 
                      ? (metode === 'email' ? 'text-blue-600' : 'text-green-600')
                      : 'text-slate-500 hover:text-slate-700'"
                  >
                    <svg class="w-5 h-5 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                    </svg>
                    Kasir
                  </button>
                </div>
              </div>
            </template>

            <!-- STEP 2: Verifikasi OTP (Sama untuk kedua metode) -->
            <template v-if="step === 'verify'">
              <div>
                <label for="otp" class="block text-sm font-semibold text-slate-700 mb-2">
                  Kode OTP (6 digit)
                </label>
                <div class="relative">
                  <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.39-2.823 1.07-4"></path>
                    </svg>
                  </div>
                  <input
                    id="otp"
                    v-model="form.otp"
                    type="text"
                    maxlength="6"
                    required
                    class="block w-full pl-10 pr-4 py-3 border border-slate-200 rounded-xl placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white transition-all duration-200 text-center font-mono text-lg tracking-widest"
                    placeholder="• • • • • •"
                  >
                </div>
                <p class="mt-2 text-xs text-slate-500">
                  {{ metode === 'email' 
                    ? 'Cek inbox atau folder spam email Anda' 
                    : 'Cek aplikasi WhatsApp Anda' 
                  }}
                </p>
              </div>

              <!-- New Password -->
              <div>
                <label for="new_password" class="block text-sm font-semibold text-slate-700 mb-2">
                  Password Baru
                </label>
                <div class="relative">
                  <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                  </div>
                  <input
                    id="new_password"
                    v-model="form.new_password"
                    :type="showNewPassword ? 'text' : 'password'"
                    required
                    class="block w-full pl-10 pr-12 py-3 border border-slate-200 rounded-xl placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white transition-all duration-200"
                    placeholder="Minimal 6 karakter"
                  >
                  <button
                    type="button"
                    @click="showNewPassword = !showNewPassword"
                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-blue-500 transition-colors duration-200"
                  >
                    <svg v-if="showNewPassword" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                    <svg v-else class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>
                    </svg>
                  </button>
                </div>
              </div>

              <!-- Confirm New Password -->
              <div>
                <label for="confirm_password" class="block text-sm font-semibold text-slate-700 mb-2">
                  Konfirmasi Password Baru
                </label>
                <div class="relative">
                  <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                  </div>
                  <input
                    id="confirm_password"
                    v-model="form.confirm_password"
                    :type="showConfirmPassword ? 'text' : 'password'"
                    required
                    class="block w-full pl-10 pr-12 py-3 border border-slate-200 rounded-xl placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent bg-white transition-all duration-200"
                    placeholder="Ketik ulang password baru"
                  >
                  <button
                    type="button"
                    @click="showConfirmPassword = !showConfirmPassword"
                    class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-blue-500 transition-colors duration-200"
                  >
                    <svg v-if="showConfirmPassword" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                    <svg v-else class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>
                    </svg>
                  </button>
                </div>
              </div>

              <!-- Countdown Timer -->
              <div class="flex items-center justify-between rounded-xl p-3"
                   :class="metode === 'email' ? 'bg-blue-50' : 'bg-green-50'">
                <div class="flex items-center">
                  <svg class="h-5 w-5 mr-2" :class="metode === 'email' ? 'text-blue-500' : 'text-green-500'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                  </svg>
                  <span class="text-sm text-slate-600">Kode berlaku:</span>
                </div>
                <span class="font-mono font-bold" :class="metode === 'email' ? 'text-blue-600' : 'text-green-600'">
                  {{ Math.floor(countdown / 60) }}:{{ (countdown % 60).toString().padStart(2, '0') }}
                </span>
              </div>

              <!-- Resend OTP Link -->
              <div class="text-center" v-if="countdown === 0">
                <button
                  @click="requestOtp"
                  type="button"
                  :disabled="loading"
                  class="text-sm font-medium"
                  :class="metode === 'email' ? 'text-blue-600 hover:text-blue-500' : 'text-green-600 hover:text-green-500'"
                >
                  Kirim ulang OTP
                </button>
              </div>
            </template>

            <!-- Error & Success Messages -->
            <div v-if="errorMessage" class="rounded-xl bg-red-50 border border-red-200 p-4">
              <div class="flex">
                <svg class="h-5 w-5 text-red-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div class="ml-3">
                  <h3 class="text-sm font-medium text-red-800">{{ errorMessage }}</h3>
                </div>
              </div>
            </div>

            <div v-if="successMessage" class="rounded-xl bg-green-50 border border-green-200 p-4">
              <div class="flex">
                <svg class="h-5 w-5 text-green-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div class="ml-3">
                  <h3 class="text-sm font-medium text-green-800">{{ successMessage }}</h3>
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
                    : step === 'request'
                      ? (metode === 'email' ? 'bg-blue-600 hover:bg-blue-700' : 'bg-green-600 hover:bg-green-700')
                      : 'bg-green-600 hover:bg-green-700'
                ]"
              >
                <svg v-if="loading" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span>
                  {{ loading 
                    ? 'Memproses...' 
                    : step === 'request' 
                      ? 'Kirim Kode OTP' 
                      : 'Verifikasi & Ubah Password' 
                  }}
                </span>
              </button>
            </div>

            <!-- Back Button -->
            <div v-if="step === 'verify'" class="text-center">
              <button
                @click="step = 'request'"
                type="button"
                class="text-sm text-slate-600 hover:text-slate-500"
              >
                ← Gunakan {{ metode === 'email' ? 'email' : 'nomor' }} lain
              </button>
            </div>

            <!-- Login Link -->
            <div class="text-center">
              <p class="text-sm text-slate-600">
                <NuxtLink to="/login" class="font-medium text-blue-600 hover:text-blue-500">
                  Kembali ke halaman Login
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
import { useRouter, useRoute } from 'vue-router'

const router = useRouter()
const route = useRoute()

// State untuk metode yang dipilih
const metode = ref('email') // 'email' atau 'whatsapp'

// Form data
const form = ref({
  email: '',
  phone: '',
  new_password: '',
  confirm_password: '',
  level: 'kasir',
  otp: ''
})

// UI state
const loading = ref(false)
const errorMessage = ref('')
const successMessage = ref('')
const showNewPassword = ref(false)
const showConfirmPassword = ref(false)
const step = ref('request')
const countdown = ref(0)
let timerInterval = null

const startCountdown = (seconds = 300) => {
  countdown.value = seconds
  if (timerInterval) clearInterval(timerInterval)
  timerInterval = setInterval(() => {
    if (countdown.value > 0) {
      countdown.value--
    } else {
      clearInterval(timerInterval)
    }
  }, 1000)
}

const requestOtp = async () => {
  loading.value = true
  errorMessage.value = ''
  successMessage.value = ''

  try {
    // Validasi email (selalu required)
    if (!form.value.email) {
      errorMessage.value = 'Email harus diisi'
      return
    }
    if (!form.value.email.includes('@')) {
      errorMessage.value = 'Format email tidak valid'
      return
    }

    // Validasi nomor WA jika metode whatsapp
    if (metode.value === 'whatsapp') {
      if (!form.value.phone) {
        errorMessage.value = 'Nomor WhatsApp harus diisi'
        return
      }
      const phoneDigits = form.value.phone.replace(/\D/g, '')
      if (phoneDigits.length < 10 || phoneDigits.length > 15) {
        errorMessage.value = 'Nomor WhatsApp tidak valid (10-15 digit)'
        return
      }
    }

    console.log('Requesting OTP via:', metode.value, {
      email: form.value.email,
      phone: metode.value === 'whatsapp' ? form.value.phone : undefined,
      level: form.value.level
    })

    // Siapkan body request
    const requestBody = {
      email: form.value.email,
      level: form.value.level,
      metode: metode.value
    }

    // Tambahkan phone hanya jika metode whatsapp
    if (metode.value === 'whatsapp') {
      requestBody.phone = form.value.phone
    }

    const response = await $fetch('http://127.0.0.1:8000/api/change-password/request-otp', {
      method: 'POST',
      body: requestBody
    })

    if (response.success) {
      successMessage.value = metode.value === 'email' 
        ? '✅ Kode OTP telah dikirim ke email Anda'
        : '✅ Kode OTP telah dikirim ke WhatsApp Anda'
      step.value = 'verify'
      startCountdown(300)
      form.value.new_password = ''
      form.value.confirm_password = ''
      form.value.otp = ''
    } else {
      errorMessage.value = response.message
    }

  } catch (error) {
    console.error('Request OTP error:', error)
    errorMessage.value = error.data?.message || 'Terjadi kesalahan'
  } finally {
    loading.value = false
  }
}

const handleChangePassword = async () => {
  loading.value = true
  errorMessage.value = ''
  successMessage.value = ''

  try {
    // Validasi OTP
    if (!form.value.otp || form.value.otp.length !== 6) {
      errorMessage.value = 'Kode OTP harus 6 digit'
      return
    }

    // Validasi password
    if (!form.value.new_password || form.value.new_password.length < 6) {
      errorMessage.value = 'Password minimal 6 karakter'
      return
    }

    if (form.value.new_password !== form.value.confirm_password) {
      errorMessage.value = 'Password baru dan konfirmasi tidak cocok'
      return
    }

    // Siapkan body request
    const requestBody = {
      email: form.value.email,
      new_password: form.value.new_password,
      new_password_confirmation: form.value.confirm_password,
      level: form.value.level,
      otp: form.value.otp,
      metode: metode.value
    }

    // Tambahkan phone jika metode whatsapp
    if (metode.value === 'whatsapp') {
      requestBody.phone = form.value.phone
    }

    const response = await $fetch('http://127.0.0.1:8000/api/change-password', {
      method: 'POST',
      body: requestBody
    })

    if (response.success) {
      successMessage.value = '✅ Password berhasil diubah!'
      if (timerInterval) clearInterval(timerInterval)
      setTimeout(() => router.push('/login'), 3000)
    } else {
      errorMessage.value = response.message
    }

  } catch (error) {
    console.error('Change password error:', error)
    if (error.data?.code === 'OTP_EXPIRED') {
      errorMessage.value = 'Kode OTP sudah kadaluarsa. Silakan request ulang.'
      step.value = 'request'
    } else if (error.data?.code === 'OTP_INVALID') {
      errorMessage.value = 'Kode OTP tidak valid. Periksa kembali kode Anda.'
    } else {
      errorMessage.value = error.data?.message || 'Terjadi kesalahan'
    }
  } finally {
    loading.value = false
  }
}

const resendOtp = async () => {
  await requestOtp()
}

onUnmounted(() => {
  if (timerInterval) clearInterval(timerInterval)
})

onMounted(() => {
  // Cek query params
  if (route.query.metode) {
    metode.value = route.query.metode
  }
  if (route.query.email) {
    form.value.email = route.query.email
  }
  if (route.query.phone) {
    form.value.phone = route.query.phone
  }
  if (route.query.level) {
    form.value.level = route.query.level
  }
})
</script>