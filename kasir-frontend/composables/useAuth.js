export const useAuth = () => {
  const user = ref(null)
  const token = ref(null)
  const isLogged = ref(false)
  const loading = ref(false)

  // Login attempt tracking
  const MAX_LOGIN_ATTEMPTS = 3
  
  // Computed properties
  const isLoggedIn = computed(() => {
    if (process.server) return false
    return isLogged.value && !!token.value && !!user.value
  })
  
  const isSuperAdmin = computed(() => user.value?.level === 'super_admin')
  const isKasir = computed(() => user.value?.level === 'kasir')

  // Login attempt management functions
  const getLoginAttempts = (email) => {
    if (process.client) {
      const attempts = localStorage.getItem(`login_attempts_${email}`)
      return attempts ? JSON.parse(attempts) : { count: 0, isBlocked: false, lastAttempt: null }
    }
    return { count: 0, isBlocked: false, lastAttempt: null }
  }

  const setLoginAttempts = (email, attempts) => {
    if (process.client) {
      localStorage.setItem(`login_attempts_${email}`, JSON.stringify(attempts))
    }
  }

  const isAccountBlocked = (email) => {
    const attempts = getLoginAttempts(email)
    return { blocked: attempts.isBlocked || false }
  }

  const recordFailedAttempt = (email) => {
    const attempts = getLoginAttempts(email)
    attempts.count += 1
    attempts.lastAttempt = new Date().getTime()

    if (attempts.count >= MAX_LOGIN_ATTEMPTS) {
      // Block the account - only admin can unblock
      attempts.isBlocked = true
      console.log(`🚫 Account ${email} blocked due to ${attempts.count} failed attempts - admin intervention required`)
    }

    setLoginAttempts(email, attempts)
    return attempts
  }

  const resetLoginAttempts = (email) => {
    setLoginAttempts(email, { count: 0, isBlocked: false, lastAttempt: null })
  }

  const clearAllLoginAttempts = () => {
    if (process.client) {
      // Clear all login attempt data from localStorage
      const keys = Object.keys(localStorage)
      keys.forEach(key => {
        if (key.startsWith('login_attempts_')) {
          localStorage.removeItem(key)
        }
      })
      console.log('🧹 Cleared all login attempt data from localStorage')
    }
  }

  // formatRemainingTime function removed - blocking requires admin intervention

  // Login function
  const login = async (email, password, level) => {
    loading.value = true
    console.log("🔄 Login request:", { email, level })

    try {
      const response = await $fetch('http://localhost:8000/api/login', {
        method: 'POST',
        body: {
          email,
          password,
          level
        }
      })

      console.log("📥 Login Response:", response)

      if (response?.success) {
        // Reset login attempts on successful login
        resetLoginAttempts(email)

        user.value = response.user
        token.value = response.token
        isLogged.value = true

        if (process.client) {
          localStorage.setItem("user", JSON.stringify(response.user))
          localStorage.setItem("token", response.token)
          localStorage.setItem("isLogged", "true")
        }

        const tokenCookie = useCookie('auth_token', {
          maxAge: 60 * 60 * 24 * 7,
          path: '/'
        })
        const userCookie = useCookie('user_data', {
          maxAge: 60 * 60 * 24 * 7,
          path: '/'
        })

        tokenCookie.value = response.token
        userCookie.value = JSON.stringify(response.user)

        console.log("✅ Login berhasil - User:", response.user)

        return {
          success: true,
          user: response.user,
          token: response.token
        }
      } else {
        console.log("❌ Login failed:", response?.message)

        return {
          success: false,
          error: response?.message || "Login gagal"
        }
      }

    } catch (err) {
      console.error("❌ Login Exception:", err)


      let errorMessage = "Terjadi kesalahan saat login"

      if (err.data?.status === 'pending') {
        errorMessage = '⏳ ' + (err.data.message || 'Akun menunggu persetujuan admin')
      } else if (err.data?.status === 'rejected') {
        errorMessage = '❌ ' + (err.data.message || 'Akun Anda telah ditolak')
      } else if (err.data?.message) {
        errorMessage = err.data.message
      } else if (err.message) {
        errorMessage = err.message
      }


      return {
        success: false,
        error: errorMessage
      }
    } finally {
      loading.value = false
    }
  }

  // Logout function
  const logout = () => {
    const userName = user.value?.username || user.value?.name || 'User'
    console.log('🚪 Logging out user:', userName)
    
    user.value = null
    token.value = null
    isLogged.value = false
    
    if (process.client) {
      localStorage.removeItem('user')
      localStorage.removeItem('isLogged')
      localStorage.removeItem('token')
    }
    
    const tokenCookie = useCookie('auth_token')
    const userCookie = useCookie('user_data')
    tokenCookie.value = null
    userCookie.value = null
    
    navigateTo('/login')
  }

  // Initialize auth from localStorage
  const initializeAuth = () => {
    if (process.client) {
      try {
        const savedUser = localStorage.getItem('user')
        const savedLogin = localStorage.getItem('isLogged')
        const savedToken = localStorage.getItem('token')

        console.log('🔄 Initializing auth from localStorage:', {
          hasUser: !!savedUser,
          hasToken: !!savedToken,
          isLogged: savedLogin
        })

        if (savedUser && savedToken && savedLogin === 'true') {
          const userData = JSON.parse(savedUser)
          user.value = userData
          token.value = savedToken
          isLogged.value = true
          console.log('✅ Auth initialized for:', userData.username || userData.name || 'User')
        } else {
          console.log('🔧 No valid auth found in localStorage')
          const tokenCookie = useCookie('auth_token')
          const userCookie = useCookie('user_data')
          
          if (tokenCookie.value && userCookie.value) {
            try {
              user.value = JSON.parse(userCookie.value)
              token.value = tokenCookie.value
              isLogged.value = true
              console.log('✅ Auth initialized from cookies for:', user.value.username)
            } catch (e) {
              console.error('Error parsing user data from cookies:', e)
            }
          }
        }
      } catch (error) {
        console.error('❌ Error initializing auth:', error)
        if (process.client) {
          localStorage.removeItem('user')
          localStorage.removeItem('isLogged')
          localStorage.removeItem('token')
        }
      }
    }
  }

  // Get current user
  const getCurrentUser = () => {
    return user.value
  }

  // Update user profile
  const updateUserProfile = (newUserData) => {
    if (user.value) {
      user.value = { ...user.value, ...newUserData }
      
      if (process.client) {
        localStorage.setItem('user', JSON.stringify(user.value))
        
        const userCookie = useCookie('user_data')
        userCookie.value = JSON.stringify(user.value)
      }
      
      return { success: true, user: user.value }
    }
    
    return { success: false, error: 'No user logged in' }
  }

  // Update user (alias for updateUserProfile)
  const updateUser = (newUserData) => {
    return updateUserProfile(newUserData)
  }

  // Check permission
  const checkPermission = (requiredLevel) => {
    if (!user.value) return false
    return user.value.level === requiredLevel
  }

  // Auto-initialize auth when composable is used
  if (process.client) {
    initializeAuth()
  }

  return {
    // State
    user: readonly(user),
    token: readonly(token),
    loading: readonly(loading),
    isLogged: readonly(isLogged),

    // Computed
    isLoggedIn,
    isSuperAdmin,
    isKasir,

    // Methods
    login,
    logout,
    initializeAuth,
    getCurrentUser,
    updateUserProfile,
    updateUser,
    checkPermission,

    // Login attempt management (for admin use)
    getLoginAttempts,
    resetLoginAttempts,
    isAccountBlocked
  }
}