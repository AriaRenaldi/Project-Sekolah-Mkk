// composables/useLaravelAPI.js
export const useLaravelAPI = () => {
  const config = useRuntimeConfig()
  const apiBase = config.public.apiBase || 'http://localhost:8000'

  const fetchAPI = async (endpoint, options = {}) => {
    const url = `${apiBase}/api${endpoint}`

    const token = import.meta.client ? localStorage.getItem('token') : null
    const headers = {
      'Accept': 'application/json',
      'Content-Type': 'application/json',
      ...(token && { 'Authorization': `Bearer ${token}` })
    }

    const defaultOptions = {
      headers,
      credentials: 'include'
    }

    try {
      console.log(`🌐 API Call: ${url}`, options.body)
      const response = await $fetch(url, {
        ...defaultOptions,
        ...options
      })
      return response
    } catch (error) {
      console.error('❌ API Error:', error)
      throw error
    }
  }

  // Auth endpoints
  const login = (email, password, level) => 
    fetchAPI('/login', {
      method: 'POST',
      body: { email, password, level_enum: level }
    })

  const logout = () => 
    fetchAPI('/logout', { method: 'POST' })

  const getMe = () => 
    fetchAPI('/me')

  // Data endpoints
  const getKategori = () => 
    fetchAPI('/kategori')

  const getProduk = () => 
    fetchAPI('/produk')

  const getTransaksi = () => 
    fetchAPI('/transaksi')

  const createTransaksi = (data) => 
    fetchAPI('/transaksi', {
      method: 'POST',
      body: data
    })

  return {
    fetchAPI,
    login,
    logout,
    getMe,
    getKategori,
    getProduk,
    getTransaksi,
    createTransaksi
  }
}