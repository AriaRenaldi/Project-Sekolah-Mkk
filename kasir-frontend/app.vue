<!-- app.vue -->
<template>
  <div>
    <NuxtPage />
  </div>
</template>

<script setup>
onMounted(() => {
  // Redirect langsung ke login saat app mulai
  navigateTo('/login')
})
</script>