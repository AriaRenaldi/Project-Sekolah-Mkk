export const useCart = () => {
  const cart = reactive({
    items: [],
    total: computed(() => cart.items.reduce((sum, item) => sum + (item.price * item.quantity), 0)),
    totalItems: computed(() => cart.items.reduce((sum, item) => sum + item.quantity, 0))
  })

  // Load cart from localStorage on initialization
  if (process.client) {
    const savedCart = localStorage.getItem('kasir_cart')
    if (savedCart) {
      try {
        const parsedCart = JSON.parse(savedCart)
        cart.items = parsedCart.items || []
      } catch (e) {
        console.error('Error loading cart from localStorage:', e)
        cart.items = []
      }
    }
  }

  const saveToLocalStorage = () => {
    if (process.client) {
      localStorage.setItem('kasir_cart', JSON.stringify({
        items: cart.items
      }))
    }
  }

  const addItem = (product) => {
    const existingItem = cart.items.find(item => item.id === product.id)
    
    if (existingItem) {
      if (existingItem.quantity + 1 > product.stock) {
        throw new Error(`Stok tidak cukup. Stok tersedia: ${product.stock}`)
      }
      existingItem.quantity += 1
    } else {
      if (product.stock < 1) {
        throw new Error('Produk habis')
      }
      cart.items.push({
        id: product.id,
        name: product.name,
        price: product.price,
        stock: product.stock,
        photo_url: product.photo_url,
        barcode_number: product.barcode_number,
        is_pre_order: product.is_pre_order || false,
        availability: product.availability || 'tersedia',
        quantity: 1
      })
    }
    saveToLocalStorage()
  }

  const updateQuantity = (productId, newQuantity) => {
    const item = cart.items.find(item => item.id === productId)
    if (item) {
      if (newQuantity < 1) {
        removeItem(productId)
        return
      }
      if (newQuantity > item.stock) {
        throw new Error(`Stok tidak cukup. Stok tersedia: ${item.stock}`)
      }
      item.quantity = newQuantity
      saveToLocalStorage()
    }
  }

  const removeItem = (productId) => {
    const index = cart.items.findIndex(item => item.id === productId)
    if (index !== -1) {
      cart.items.splice(index, 1)
      saveToLocalStorage()
    }
  }

  const clearCart = () => {
    cart.items = []
    if (process.client) {
      localStorage.removeItem('kasir_cart')
    }
  }

  const getCartSummary = () => {
    return {
      total: cart.total,
      totalItems: cart.totalItems,
      items: cart.items.map(item => ({
        id: item.id,
        name: item.name,
        price: item.price,
        quantity: item.quantity,
        subtotal: item.price * item.quantity
      }))
    }
  }

  return {
    cart: readonly(cart),
    addItem,
    updateQuantity,
    removeItem,
    clearCart,
    getCartSummary
  }
}