<script setup lang="ts">
import { ref, onMounted, computed } from 'vue';
import { useTankDeliveryStore } from 'src/stores/useTankDeliveryStore'; 
import { useQuasar } from 'quasar'; 

// --- 1. DEFINISI TIPE (INTERFACE) ---
interface TankMonitor {
  id: number;
  fuel_type: string;
  capacity_liters: number;
  actual_stock: number; // 🎯 KOREKSI: Menggunakan snake_case sesuai backend
  
  percentage: number; 
  fuelTypeDisplay: string;
  capacityLitersDisplay: number;
  actualStockDisplay: number;
}

// --- 2. KONSTANTA UNTUK STYLING DAN LOGIKA ---
const CIRCLE_RADIUS = 70;
const CIRCLE_CIRCUMFERENCE = 2 * Math.PI * CIRCLE_RADIUS;

// Mapping Warna
const FUEL_STYLES: { [key: string]: { color: string; label: string } } = {
  Pertamax: { color: '#2196F3', label: 'Pertamax' }, // Biru
  Pertalite: { color: '#4CAF50', label: 'Pertalite' }, // Hijau
  Solar: { color: '#FF9800', label: 'Solar' }, // Oranye
};

// --- 3. STATE REAKTIF ---
const $q = useQuasar();
const store = useTankDeliveryStore() as any; 
const tankMonitors = ref<TankMonitor[]>([]); 
const loading = ref(true);

// --- STATE KHUSUS UNTUK EDIT STOK ---
const editDialog = ref(false);
const editedTank = ref<TankMonitor | null>(null);
const newStock = ref<number | null>(null);
const isUpdating = ref(false);

// --- 4. LOGIKA DAN FUNGSI UTAMA ---

const getCircleStyles = (percentage: number) => {
  const strokeDashoffset = CIRCLE_CIRCUMFERENCE - (percentage / 100) * CIRCLE_CIRCUMFERENCE;
  return {
    strokeDasharray: CIRCLE_CIRCUMFERENCE, 
    strokeDashoffset: strokeDashoffset, 
    transition: 'stroke-dashoffset 1.0s ease-in-out',
  };
};

const fetchData = async () => {
  if (!store.fetchMonitors) {
    console.warn('fetchMonitors belum diimplementasikan di store');
    loading.value = false;
    return;
  }
  
  try {
    loading.value = true;
    const rawData = await store.fetchMonitors(); 
    
    tankMonitors.value = (rawData || []).map((tank: any) => {
        
        const currentStock = tank.actual_stock || 0;
        const capacity = tank.capacity_liters || 1; 
        const fuelType = tank.fuel_type || 'Unknown';
        
        // Pembatasan Persentase visual (Math.min(100, ...))
        const visualPercentage = Math.min(100, (currentStock / capacity) * 100);

        return {
            ...tank,
            capacityLitersDisplay: capacity,
            actualStockDisplay: currentStock,
            fuelTypeDisplay: fuelType,
            percentage: visualPercentage,
        } as TankMonitor;
    });

  } catch (e) {
    console.error('Gagal memuat data monitor tangki:', e);
    $q.notify({ type: 'negative', message: 'Gagal memuat data tangki.' });
    tankMonitors.value = [];
  } finally {
    loading.value = false;
  }
};

onMounted(fetchData);

// Hitung total kapasitas tangki
const totalCapacity = computed(() => {
    return tankMonitors.value.reduce((sum, tank) => sum + (tank.capacityLitersDisplay || 0), 0);
});

// LOGIKA NOTIFIKASI OVERSTOCK
const overstockTanks = computed(() => {
    return tankMonitors.value.filter(tank => 
        tank.actualStockDisplay > tank.capacityLitersDisplay
    );
});
const hasOverstock = computed(() => {
    return overstockTanks.value.length > 0;
});


// FUNGSI MEMBUKA DIALOG EDIT
const openEditDialog = (tank: TankMonitor) => {
    editedTank.value = tank;
    // 🎯 KOREKSI TS2551: Menggunakan actual_stock (snake_case)
    newStock.value = tank.actual_stock; 
    editDialog.value = true;
};

// FUNGSI MENGIRIM PERUBAHAN STOK KE BACKEND
const submitStockUpdate = async () => {
    if (!editedTank.value || newStock.value === null) return;
    
    if (newStock.value < 0) {
        $q.notify({ type: 'warning', message: 'Stok tidak boleh negatif.' });
        return;
    }
    
    if (!store.updateStock) {
        console.error('updateStock action tidak ditemukan di store.');
        $q.notify({ type: 'negative', message: 'Fungsi update stok belum diimplementasikan.' });
        return;
    }

    isUpdating.value = true;
    try {
        const tankId = editedTank.value.id;
        const stockValue = newStock.value;

        // Panggil Store untuk update ke backend
        await store.updateStock(tankId, stockValue); 

        $q.notify({ type: 'positive', message: `Stok ${editedTank.value.fuelTypeDisplay} berhasil diperbarui.` });

        // Refresh data dari backend untuk mendapatkan nilai visual baru
        await fetchData(); 
        
        editDialog.value = false;
        
    } catch (e) {
        $q.notify({ type: 'negative', message: 'Gagal memperbarui stok. Cek koneksi API.' });
        console.error('Error updating stock:', e);
    } finally {
        isUpdating.value = false;
    }
};
</script>
<template>
  <div class="p-6 bg-white rounded-lg shadow-xl container mx-auto">
    <h2 class="text-2xl font-semibold mb-6 border-b pb-2 text-gray-800">
      Status Level Tangki BBM Saat Ini
    </h2>

    <div v-if="hasOverstock" class="mb-6 p-4 rounded-lg bg-red-100 border border-red-400 text-red-700 shadow-md">
      <div class="font-bold mb-2 text-lg">⚠️ PERINGATAN KRITIS: Kapasitas Melebihi Batas!</div>
      <p>Stok Aktual terdeteksi melebihi Kapasitas Maksimum pada tangki berikut. Harap segera diverifikasi:</p>
      <ul class="list-disc list-inside mt-2 ml-4">
          <li v-for="tank in overstockTanks" :key="tank.id" class="my-1">
              Tangki <span class="font-semibold">{{ tank.fuelTypeDisplay }}</span> (ID: {{ tank.id }})
              memiliki stok <span class="font-bold text-red-800">{{ (tank.actualStockDisplay).toLocaleString('id-ID') }} L</span>
              melebihi batas <span class="font-bold">{{ (tank.capacityLitersDisplay).toLocaleString('id-ID') }} L</span>.
          </li>
      </ul>
    </div>
    <div v-if="loading" class="text-center py-10 text-lg text-gray-500">
      Memuat data monitor tangki...
    </div>
    
    <div v-else-if="tankMonitors.length === 0" class="text-center py-10 text-lg text-red-500">
      <p>⚠️ Tidak ada data tangki ditemukan.</p>
      <p class="mt-2 text-sm text-gray-600">Pastikan data tangki sudah terdaftar di database.</p>
    </div>
    
    <div v-else class="flex flex-wrap justify-around gap-8">
      <div v-for="tank in tankMonitors" :key="tank.id" class="flex flex-col items-center p-4 relative border rounded-lg shadow-sm">
        
        <svg 
            width="160" 
            height="160" 
            viewBox="0 0 160 160" 
            class="transform -rotate-90"
        >
          <circle
            cx="80" cy="80" :r="CIRCLE_RADIUS" fill="transparent"
            stroke="#e0e0e0" stroke-width="15" stroke-linecap="round"
          />

          <circle
            cx="80" cy="80" :r="CIRCLE_RADIUS" fill="transparent"
            :stroke="FUEL_STYLES[tank.fuelTypeDisplay]?.color || '#9E9E9E'"
            stroke-width="15" stroke-linecap="round"
            :style="getCircleStyles(tank.percentage)"
          />
        </svg>

        <div class="absolute flex flex-col items-center justify-center w-[160px] h-[160px]">
            <span class="text-2xl font-bold text-gray-900">
              {{ (tank.actualStockDisplay || 0).toLocaleString('id-ID') }} L
            </span>
            <span class="text-lg font-medium" :style="{ color: FUEL_STYLES[tank.fuelTypeDisplay]?.color || '#9E9E9E' }">
              {{ tank.fuelTypeDisplay }}
            </span>
        </div>
        
        <q-btn 
            label="Edit Stok" 
            color="indigo" 
            size="sm" 
            unelevated 
            class="mt-4"
            @click="openEditDialog(tank)"
        />

      </div>
    </div>
    
    <p class="mt-6 text-sm text-gray-600 border-t pt-3">
      *Total kapasitas tangki ditampilkan di card Stok Tangki. 
      <span class="font-bold">(Total Kapasitas: {{ totalCapacity.toLocaleString('id-ID') }} L)</span>
    </p>


    <q-dialog v-model="editDialog" persistent>
        <q-card style="min-width: 350px;">
            <q-card-section>
                <div class="text-h6">Perbarui Stok Tangki</div>
                <div v-if="editedTank" class="text-sm text-gray-600">
                    Tangki: <span class="font-bold">{{ editedTank.fuelTypeDisplay }}</span> (Max: {{ editedTank.capacityLitersDisplay.toLocaleString('id-ID') }} L)
                </div>
            </q-card-section>

            <q-card-section class="q-pt-none">
                <q-input
                    dense
                    v-model.number="newStock"
                    label="Stok Aktual Baru (Liter)"
                    type="number"
                    step="any"
                    autofocus
                    :loading="isUpdating"
                    :disable="isUpdating"
                />
            </q-card-section>

            <q-card-actions align="right" class="text-primary">
                <q-btn label="Batal" color="grey" flat @click="editDialog = false" :disable="isUpdating" />
                <q-btn 
                    label="Simpan" 
                    color="primary" 
                    unelevated 
                    @click="submitStockUpdate" 
                    :loading="isUpdating" 
                />
            </q-card-actions>
        </q-card>
    </q-dialog>

  </div>
</template>

<style scoped>
.flex.flex-col.items-center.p-4.relative {
    position: relative;
}

.transform {
    transform: rotate(-90deg);
}

.absolute {
    position: absolute;
    z-index: 10; 
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
}
</style>