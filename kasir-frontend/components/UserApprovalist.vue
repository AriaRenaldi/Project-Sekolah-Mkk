<!-- components/UserApprovalList.vue -->
<template>
  <div class="bg-white rounded-lg shadow-sm border border-slate-200">
    <div class="px-6 py-4 border-b border-slate-200">
      <h3 class="text-lg font-semibold text-slate-800">Daftar User Menunggu Persetujuan</h3>
    </div>
    
    <div class="overflow-x-auto">
      <table class="w-full">
        <thead class="bg-slate-50">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">
              User
            </th>
            <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">
              Role
            </th>
            <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">
              Tanggal Daftar
            </th>
            <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">
              Aksi
            </th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-slate-200">
          <tr v-for="user in pendingUsers" :key="user.id">
            <td class="px-6 py-4 whitespace-nowrap">
              <div class="flex items-center">
                <div class="flex-shrink-0 h-10 w-10">
                  <img 
                    v-if="user.photo" 
                    :src="`/storage/profiles/${user.photo}`" 
                    alt="Photo" 
                    class="h-10 w-10 rounded-full object-cover"
                  >
                  <div v-else class="h-10 w-10 bg-blue-100 rounded-full flex items-center justify-center">
                    <span class="text-blue-600 font-medium text-sm">
                      {{ user.username.charAt(0).toUpperCase() }}
                    </span>
                  </div>
                </div>
                <div class="ml-4">
                  <div class="text-sm font-medium text-slate-900">
                    {{ user.username }}
                  </div>
                  <div class="text-sm text-slate-500">
                    {{ user.email }}
                  </div>
                </div>
              </div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
              <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full" 
                    :class="user.level === 'super_admin' ? 'bg-purple-100 text-purple-800' : 'bg-green-100 text-green-800'">
                {{ user.level === 'super_admin' ? 'Super Admin' : 'Kasir' }}
              </span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500">
              {{ formatDate(user.created_at) }}
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
              <button 
                @click="approveUser(user.id)"
                class="text-green-600 hover:text-green-900 mr-4"
              >
                Setujui
              </button>
              <button 
                @click="rejectUser(user.id)"
                class="text-red-600 hover:text-red-900"
              >
                Tolak
              </button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup>
const pendingUsers = ref([])

// Fetch pending users
const fetchPendingUsers = async () => {
  try {
    const response = await $fetch('http://localhost:8000/api/admin/pending-users')
    pendingUsers.value = response.data
  } catch (error) {
    console.error('Error fetching pending users:', error)
  }
}

// Approve user
const approveUser = async (userId) => {
  try {
    await $fetch(`http://localhost:8000/api/admin/users/${userId}/approve`, {
      method: 'POST'
    })
    await fetchPendingUsers()
  } catch (error) {
    console.error('Error approving user:', error)
  }
}

// Reject user
const rejectUser = async (userId) => {
  try {
    await $fetch(`http://localhost:8000/api/admin/users/${userId}/reject`, {
      method: 'POST'
    })
    await fetchPendingUsers()
  } catch (error) {
    console.error('Error rejecting user:', error)
  }
}

// Format date
const formatDate = (dateString) => {
  return new Date(dateString).toLocaleDateString('id-ID')
}

// Fetch data on component mount
onMounted(() => {
  fetchPendingUsers()
})
</script>