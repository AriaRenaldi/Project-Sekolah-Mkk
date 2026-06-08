export const useCurrency = () => {
  const formatCurrency = (amount) => {
    if (!amount && amount !== 0) return '0'
    return new Intl.NumberFormat('id-ID').format(amount)
  }

  const parseCurrency = (value) => {
    if (!value) return 0
    return parseFloat(value.toString().replace(/[^\d]/g, ''))
  }

  return {
    formatCurrency,
    parseCurrency
  }
}