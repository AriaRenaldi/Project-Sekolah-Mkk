export default defineNuxtRouteMiddleware((to) => {
  // Skip middleware during SSR to avoid hydration issues
  if (process.server) {
    return
  }

  const auth = useAuth()
  
  // Initialize auth state
  auth.initializeAuth()
  
  const isLoggedIn = auth.isLoggedIn
  const user = auth.user
  
  console.log('🛡️ Auth Middleware:', { 
    path: to.path, 
    isLoggedIn: isLoggedIn?.value,
    user: user?.value
  })

  // Daftar route yang boleh diakses tanpa login
  const publicRoutes = [
    '/login',
    '/register',
    '/change-password',
    '/forgot-password'
  ]

  // Jika route adalah public route, biarkan akses
  if (publicRoutes.includes(to.path)) {
    console.log('✅ Public route, access allowed')
    return
  }

  // Jika belum login dan mencoba akses protected route
  if (!isLoggedIn?.value && !publicRoutes.includes(to.path)) {
    console.log('🚫 No auth, redirecting to login')
    return navigateTo('/login')
  }

  // Jika sudah login tapi mencoba akses login/register
  if (isLoggedIn?.value && (to.path === '/login' || to.path === '/register')) {
    console.log('🔀 Already logged in, redirecting to dashboard')
    
    // Redirect berdasarkan role
    const userLevel = user?.value?.level
    const redirectTo = userLevel === 'super_admin' ? '/admin/dashboard' : '/kasir/dashboard'
    console.log('🎯 Redirecting to:', redirectTo)
    
    return navigateTo(redirectTo)
  }

  // Cek role-based access
  if (isLoggedIn?.value) {
    const userLevel = user?.value?.level
    
    // Jika mencoba akses admin route tapi bukan super_admin
    if (to.path.startsWith('/admin') && userLevel !== 'super_admin') {
      console.log('🚫 Access denied: Not super admin')
      return navigateTo('/kasir/dashboard')
    }
    
    // Jika mencoba akses kasir route tapi bukan kasir
    if (to.path.startsWith('/kasir') && userLevel !== 'kasir') {
      console.log('🚫 Access denied: Not kasir')
      return navigateTo('/admin/dashboard')
    }
  }

  console.log('✅ Access granted to:', to.path)
})