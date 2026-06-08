g<template>
  <div ref="receipt" class="receipt bg-white p-6 rounded-lg shadow-lg max-w-md mx-auto">
    <div class="text-center mb-4">
      <h2 class="text-xl font-bold">KASIR PRO</h2>
      <p class="text-sm text-gray-600">Struk Pembayaran</p>
    </div>
    
    <div class="border-b border-gray-300 pb-2 mb-2">
      <div class="flex justify-between text-sm">
        <span>No. Transaksi:</span>
        <span class="font-mono">#{{ transaction.id }}</span>
      </div>
      <div class="flex justify-between text-sm">
        <span>Tanggal:</span>
        <span>{{ formatDateTime(transaction.created_at) }}</span>
      </div>
      <div class="flex justify-between text-sm">
        <span>Kasir:</span>
        <span>{{ transaction.cashier_name || 'System' }}</span>
      </div>
    </div>
    
    <!-- Pre-Order Warning -->
    <div v-if="hasPreOrder" class="bg-yellow-100 border border-yellow-400 rounded p-2 mb-4 text-xs">
      <p class="font-bold text-yellow-800">📦 PRE-ORDER</p>
      <p class="text-yellow-700">Ada item pre-order dalam transaksi ini!</p>
      <p class="text-yellow-600 mt-1">Silakan ambil pada tanggal yang tertera</p>
    </div>
    
    <div class="mb-4">
      <div class="flex justify-between font-semibold text-sm border-b border-gray-200 pb-1 mb-2">
        <span class="w-1/2">Item</span>
        <span class="w-1/4 text-center">Qty</span>
        <span class="w-1/4 text-right">Subtotal</span>
      </div>
      
      <div v-for="item in transaction.items" :key="item.id" class="flex justify-between text-sm py-1 border-b border-gray-100">
        <div class="w-1/2">
          <span>{{ item.product_name }}</span>
          <span v-if="item.is_preorder" class="block text-xs text-yellow-600 font-bold">[PRE-ORDER]</span>
        </div>
        <span class="w-1/4 text-center">{{ item.quantity }}</span>
        <span class="w-1/4 text-right">Rp {{ formatCurrency(item.subtotal) }}</span>
      </div>
    </div>
    
    <!-- Pre-Order Pickup Details -->
    <div v-if="hasPreOrder" class="bg-yellow-50 border border-yellow-200 rounded p-3 mb-4 text-xs">
      <p class="font-bold text-yellow-800 mb-2">📅 Jadwal Pengambilan Pre-Order:</p>
      <div v-for="item in preOrderItems" :key="item.id" class="mb-2 pb-2 border-b border-yellow-100 last:border-0">
        <p class="font-semibold">{{ item.product_name }}</p>
        <p v-if="item.pickup_date" class="text-yellow-700">
          Ambil mulai: {{ formatDate(item.pickup_date) }}
        </p>
        <p v-else class="text-yellow-600">
          Estimasi: 7 Hari Kerja / 7 Hari Dapat Diambil
        </p>
      </div>
    </div>
    
    <div class="border-t border-gray-300 pt-2 space-y-1 text-sm">
      <div class="flex justify-between">
        <span>Subtotal:</span>
        <span>Rp {{ formatCurrency(transaction.subtotal) }}</span>
      </div>
      <div class="flex justify-between">
        <span>Pajak ({{ transaction.tax_percentage || 0 }}%):</span>
        <span>Rp {{ formatCurrency(transaction.tax_amount) }}</span>
      </div>
      <div class="flex justify-between">
        <span>Diskon:</span>
        <span>- Rp {{ formatCurrency(transaction.discount_amount) }}</span>
      </div>
      <div class="flex justify-between font-bold text-lg border-t border-gray-300 pt-2 mt-2">
        <span>Total:</span>
        <span>Rp {{ formatCurrency(transaction.total_amount) }}</span>
      </div>
      <div class="flex justify-between text-sm">
        <span>Bayar:</span>
        <span>Rp {{ formatCurrency(transaction.paid_amount) }}</span>
      </div>
      <div class="flex justify-between text-sm">
        <span>Kembali:</span>
        <span>Rp {{ formatCurrency(transaction.change_amount) }}</span>
      </div>
    </div>
    
    <div class="text-center mt-6 pt-4 border-t border-gray-300">
      <p class="text-xs text-gray-600">Terima kasih atas kunjungan Anda</p>
      <p class="text-xs text-gray-600">Barang yang sudah dibeli tidak dapat ditukar/dikembalikan</p>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'

const props = defineProps({
  transaction: {
    type: Object,
    required: true
  }
})

const receipt = ref(null)

// Check if transaction has pre-order items (is_preorder=true OR availability=tidaktersedia OR stock<=0)
const hasPreOrder = computed(() => {
  return props.transaction.items && props.transaction.items.some(item => item.is_preorder || item.availability === 'tidaktersedia' || item.stock <= 0)
})

// Get pre-order items
const preOrderItems = computed(() => {
  if (!props.transaction.items) return []
  return props.transaction.items.filter(item => item.is_preorder || item.availability === 'tidaktersedia' || item.stock <= 0)
})

const formatCurrency = (amount) => {
  return new Intl.NumberFormat('id-ID').format(amount || 0)
}

const formatDateTime = (dateString) => {
  const date = new Date(dateString)
  return date.toLocaleString('id-ID')
}

const formatDate = (dateString) => {
  if (!dateString) return ''
  const date = new Date(dateString)
  return date.toLocaleDateString('id-ID', {
    day: '2-digit',
    month: 'long',
    year: 'numeric'
  })
}

const printReceipt = () => {
  const printWindow = window.open('', '_blank')
  const receiptHtml = receipt.value.innerHTML
  
  printWindow.document.write(`
    <!DOCTYPE html>
    <html>
      <head>
        <title>Struk #${props.transaction.id}</title>
        <style>
          body { 
            font-family: 'Courier New', monospace;
            margin: 0;
            padding: 20px;
            font-size: 14px;
          }
          .receipt { 
            max-width: 300px;
            margin: 0 auto;
          }
          @media print {
            body { margin: 0; }
          }
        </style>
      </head>
      <body>
        ${receiptHtml}
        <script>
          window.onload = function() {
            window.print();
            setTimeout(() => window.close(), 500);
          }
        <\/script>
      </body>
    </html>
  `)
  printWindow.document.close()
}

defineExpose({
  printReceipt
})
</script>

<style scoped>
.receipt {
  font-family: 'Courier New', monospace;
}
</style>