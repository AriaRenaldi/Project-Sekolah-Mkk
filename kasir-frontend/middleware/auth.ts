// middleware/auth.ts
export default defineNuxtRouteMiddleware((to) => {
  // Skip middleware on server side
  if (import.meta.server) return

  const auth = useAuth()
  
  console.log('🛡️ Auth Middleware:', {
    path: to.path,
    isLoggedIn: auth.isLogged.value,
    user: auth.user.value
  })

  // Public routes that don't require authentication
  const publicRoutes = ['/login', '/register', '/forgot-password']
  const isPublicRoute = publicRoutes.includes(to.path)

  // If not logged in and trying to access protected route
  if (!auth.isLogged.value && !isPublicRoute) {
    console.log('🚫 Redirecting to login')
    return navigateTo('/login')
  }

  // If already logged in and trying to access login/register
  if (auth.isLogged.value && isPublicRoute) {
    console.log('✅ Already logged in, redirecting to home')
    return navigateTo('/')
  }
})