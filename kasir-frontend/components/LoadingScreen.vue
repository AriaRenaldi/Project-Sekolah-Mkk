<template>
  <div
    v-if="show"
    class="fixed inset-0 z-50 flex items-center justify-center"
    :class="backgroundClass"
  >
    <!-- Main Loading Container -->
    <div class="relative">
      <!-- Outer Glow Ring -->
      <div class="absolute inset-0 rounded-full opacity-20 blur-xl animate-pulse" :class="glowClass"></div>

      <!-- Main Loading Card -->
      <div class="relative backdrop-blur-xl rounded-3xl shadow-2xl border p-8 min-w-[320px]" :class="cardClass">
        <!-- Loading Animation -->
        <div class="flex flex-col items-center space-y-6">
          <!-- Spinner Container -->
          <div class="relative">
            <!-- Outer Ring -->
            <div class="w-16 h-16 border-4 rounded-full" :class="outerRingClass"></div>

            <!-- Inner Ring -->
            <div class="absolute inset-0 w-16 h-16 border-4 border-transparent rounded-full animate-spin" :class="innerRingClass"></div>

            <!-- Center Dot -->
            <div class="absolute inset-0 flex items-center justify-center">
              <div class="w-3 h-3 rounded-full animate-pulse" :class="dotClass"></div>
            </div>
          </div>

          <!-- Loading Text -->
          <div class="text-center space-y-2">
            <h3 class="text-xl font-bold bg-clip-text text-transparent" :class="titleClass">
              {{ title || 'Memuat...' }}
            </h3>
            <p class="text-sm" :class="messageClass">
              {{ message || 'Mohon tunggu sebentar' }}
            </p>
          </div>

          <!-- Progress Indicator (optional) -->
          <div v-if="showProgress" class="w-full max-w-xs">
            <div class="rounded-full h-2 overflow-hidden" :class="progressBgClass">
              <div
                class="h-full rounded-full transition-all duration-300 ease-out"
                :class="progressBarClass"
                :style="{ width: progress + '%' }"
              ></div>
            </div>
            <p class="text-xs text-center mt-2" :class="progressTextClass">
              {{ Math.round(progress) }}%
            </p>
          </div>

          <!-- Animated Dots -->
          <div class="flex space-x-1">
            <div class="w-2 h-2 rounded-full animate-bounce" :class="dot1Class" style="animation-delay: 0ms"></div>
            <div class="w-2 h-2 rounded-full animate-bounce" :class="dot2Class" style="animation-delay: 150ms"></div>
            <div class="w-2 h-2 rounded-full animate-bounce" :class="dot3Class" style="animation-delay: 300ms"></div>
          </div>
        </div>

        <!-- Decorative Elements -->
        <div class="absolute -top-2 -right-2 w-6 h-6 rounded-full opacity-60 animate-ping" :class="decorative1Class"></div>
        <div class="absolute -bottom-2 -left-2 w-4 h-4 rounded-full opacity-40 animate-pulse" :class="decorative2Class"></div>
      </div>
    </div>
  </div>
</template>

<script setup>
const props = defineProps({
  show: {
    type: Boolean,
    default: false
  },
  title: {
    type: String,
    default: 'Memuat...'
  },
  message: {
    type: String,
    default: 'Mohon tunggu sebentar'
  },
  showProgress: {
    type: Boolean,
    default: false
  },
  progress: {
    type: Number,
    default: 0
  },
  theme: {
    type: String,
    default: 'green', // 'green' or 'blue'
    validator: (value) => ['green', 'blue'].includes(value)
  }
})

// Computed classes based on theme
const backgroundClass = computed(() => {
  return props.theme === 'blue'
    ? 'bg-gradient-to-br from-blue-50/95 to-white/95 backdrop-blur-xl'
    : 'bg-gradient-to-br from-green-50/95 to-white/95 backdrop-blur-xl'
})

const glowClass = computed(() => {
  return props.theme === 'blue'
    ? 'bg-gradient-to-r from-blue-400 to-blue-600'
    : 'bg-gradient-to-r from-green-400 to-green-600'
})

const cardClass = computed(() => {
  return props.theme === 'blue'
    ? 'bg-white/90 backdrop-blur-xl shadow-blue-500/20 border-blue-100/50'
    : 'bg-white/90 backdrop-blur-xl shadow-green-500/20 border-green-100/50'
})

const outerRingClass = computed(() => {
  return props.theme === 'blue'
    ? 'border-blue-200'
    : 'border-green-200'
})

const innerRingClass = computed(() => {
  return props.theme === 'blue'
    ? 'border-t-blue-600'
    : 'border-t-green-600'
})

const dotClass = computed(() => {
  return props.theme === 'blue'
    ? 'bg-blue-600'
    : 'bg-green-600'
})

const titleClass = computed(() => {
  return props.theme === 'blue'
    ? 'from-blue-700 to-blue-600'
    : 'from-green-700 to-green-600'
})

const messageClass = computed(() => {
  return props.theme === 'blue'
    ? 'text-blue-600'
    : 'text-green-600'
})

const progressBgClass = computed(() => {
  return props.theme === 'blue'
    ? 'bg-blue-100'
    : 'bg-green-100'
})

const progressBarClass = computed(() => {
  return props.theme === 'blue'
    ? 'bg-gradient-to-r from-blue-500 to-blue-600'
    : 'bg-gradient-to-r from-green-500 to-green-600'
})

const progressTextClass = computed(() => {
  return props.theme === 'blue'
    ? 'text-blue-500'
    : 'text-green-500'
})

const dot1Class = computed(() => {
  return props.theme === 'blue'
    ? 'bg-blue-400'
    : 'bg-green-400'
})

const dot2Class = computed(() => {
  return props.theme === 'blue'
    ? 'bg-blue-500'
    : 'bg-green-500'
})

const dot3Class = computed(() => {
  return props.theme === 'blue'
    ? 'bg-blue-600'
    : 'bg-green-600'
})

const decorative1Class = computed(() => {
  return props.theme === 'blue'
    ? 'bg-blue-400'
    : 'bg-green-400'
})

const decorative2Class = computed(() => {
  return props.theme === 'blue'
    ? 'bg-blue-500'
    : 'bg-green-500'
})
</script>

<style scoped>
/* Custom animations for smoother loading experience */
@keyframes gentle-spin {
  from {
    transform: rotate(0deg);
  }
  to {
    transform: rotate(360deg);
  }
}

.animate-spin {
  animation: gentle-spin 1s linear infinite;
}

/* Enhanced backdrop blur for better visual hierarchy */
.backdrop-blur-xl {
  backdrop-filter: blur(24px);
  -webkit-backdrop-filter: blur(24px);
}

/* Subtle shadow effects */
.shadow-green-500\/20 {
  box-shadow: 0 25px 50px -12px rgba(34, 197, 94, 0.25);
}

/* Gradient text effect */
.bg-clip-text {
  -webkit-background-clip: text;
  background-clip: text;
}

/* Responsive adjustments */
@media (max-width: 640px) {
  .min-w-\[320px\] {
    min-width: 280px;
  }

  .p-8 {
    padding: 1.5rem;
  }
}
</style>