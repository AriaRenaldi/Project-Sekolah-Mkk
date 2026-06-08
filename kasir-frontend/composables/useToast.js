export const useToast = () => {
  const showToast = (message, type = 'info') => {
    // Implementation same as above
    if (process.client) {
      const existingToasts = document.querySelectorAll('.custom-toast')
      existingToasts.forEach(toast => toast.remove())
      
      const toast = document.createElement('div')
      toast.className = `custom-toast fixed top-4 right-4 px-6 py-3 rounded-xl shadow-lg z-50 transition-all duration-300 ${
        type === 'success' ? 'bg-green-500 text-white' :
        type === 'error' ? 'bg-red-500 text-white' :
        type === 'warning' ? 'bg-yellow-500 text-white' :
        'bg-blue-500 text-white'
      }`
      toast.textContent = message
      toast.style.transform = 'translateX(100%)'
      
      document.body.appendChild(toast)
      
      setTimeout(() => {
        toast.style.transform = 'translateX(0)'
      }, 100)
      
      setTimeout(() => {
        toast.style.transform = 'translateX(100%)'
        setTimeout(() => {
          if (toast.parentNode) {
            toast.remove()
          }
        }, 300)
      }, 3000)
    }
  }

  return {
    showToast
  }
}