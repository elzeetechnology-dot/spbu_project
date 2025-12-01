<script setup lang="ts">
import { onMounted } from 'vue';
import { useTankDeliveryStore } from 'src/stores/useTankDeliveryStore';

const store = useTankDeliveryStore();

onMounted(async () => {
  await store.fetchDeliveries(); // data masuk ke store.deliveries
});
</script>

<template>
  <q-page class="q-pa-md">
    <div class="text-h5 q-mb-md">Laporan Delivery Order</div>

    <q-table
      title="Data Delivery"
      :rows="store.deliveries"
      :columns="[
        { name: 'tanggal', label: 'Tanggal', field: 'tanggal', align: 'left' },
        { name: 'jenis_bbm', label: 'Jenis BBM', field: 'jenis_bbm', align: 'left' },
        { name: 'volume', label: 'Volume (L)', field: 'volume', align: 'left' },
        { name: 'waktu', label: 'Waktu', field: 'waktu', align: 'left' },
      ]"
      row-key="id"
      :rows-per-page-options="[10,20,50,0]"
    />
  </q-page>
</template>