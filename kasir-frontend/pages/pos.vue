<script setup>
definePageMeta({ middleware: 'auth' });

import api from '@/utils/api';

const produkList = ref([]);
const cart = ref([]);

async function loadProduk() {
  produkList.value = (await api.get('/produk')).data;
}

onMounted(loadProduk);

function addToCart(p) {
  const exist = cart.value.find(i => i.id === p.id);

  if (exist) {
    exist.qty++;
  } else {
    cart.value.push({
      id: p.id,
      nama: p.nama_produk,
      harga: p.harga_jual,
      qty: 1
    });
  }
}

function total() {
  return cart.value.reduce((a, v) => a + v.harga * v.qty, 0);
}

async function checkout() {
  const items = cart.value.map(c => ({
    produk_id: c.id,
    qty: c.qty
  }));

  const res = await api.post('/transaksi', { items });

  alert("Transaksi berhasil!");
  navigateTo('/transaksi/' + res.data.id);
}
</script>

<template>
  <div>
    <h1 class="text-3xl mb-4 font-bold">POS Kasir</h1>

    <div class="grid grid-cols-2 gap-5">
      <!-- Produk -->
      <div class="bg-white p-4 shadow">
        <h2 class="text-xl font-semibold mb-3">Pilih Produk</h2>

        <div class="grid grid-cols-2 gap-3">
          <div v-for="p in produkList" @click="addToCart(p)"
            class="p-3 border rounded cursor-pointer hover:bg-gray-100">
            <h3 class="font-bold">{{ p.nama_produk }}</h3>
            <p class="text-sm">Rp {{ p.harga_jual }}</p>
            <p class="text-sm text-gray-500">Stok: {{ p.stok }}</p>
          </div>
        </div>
      </div>

      <!-- Cart -->
      <div class="bg-white p-4 shadow">
        <h2 class="text-xl font-semibold mb-3">Keranjang</h2>

        <table class="table">
          <tr>
            <th>Nama</th>
            <th>Qty</th>
            <th>Subtotal</th>
          </tr>

          <tr v-for="c in cart" :key="c.id">
            <td>{{ c.nama }}</td>
            <td>{{ c.qty }}</td>
            <td>Rp {{ c.qty * c.harga }}</td>
          </tr>
        </table>

        <h3 class="text-xl font-bold mt-4">
          Total: Rp {{ total() }}
        </h3>

        <button @click="checkout" class="btn-primary w-full mt-3">Bayar</button>
      </div>
    </div>
  </div>
</template>


