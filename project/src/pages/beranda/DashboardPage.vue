<script setup lang="ts">
import { ref, computed, onMounted } from 'vue';
import { useQuasar } from 'quasar';
import { useRouter } from 'vue-router';
import { useTankDeliveryStore } from 'src/stores/useTankDeliveryStore';
import { useDashboardStore } from 'src/stores/useDashboard';
import SalesTrendChart from 'src/components/beranda/SalesTrendChart.vue';

// --- INTERFACE & STYLING TANGKI ---
interface TankMonitor {
    id: number;
    fuel_type: string;
    capacity_liters: number;
    actual_stock: number;
    percentage: number;
    fuelTypeDisplay: string;
    capacityLitersDisplay: number;
    actualStockDisplay: number;
}

interface TrendData {
    labels: string[];
    totalSales: number[];
    totalProfit: number[];
}

// Mapping Warna Tangki (Ditambah Dexlite untuk cakupan yang lebih baik)
const FUEL_STYLES: { [key: string]: { color: string; label: string } } = {
    Pertamax: { color: 'blue-7', label: 'Pertamax' },
    Pertalite: { color: 'green-7', label: 'Pertalite' },
    Solar: { color: 'orange-8', label: 'Solar' },
    Dexlite: { color: 'red-7', label: 'Dexlite' }, 
    Unknown: { color: 'grey-6', label: 'Unknown' },
};

// --- DEFINISI STORE DAN STATE ---
const dashboardStore = useDashboardStore() as any;
const tankStore = useTankDeliveryStore() as any;
const $q = useQuasar();
const router = useRouter();

// STATE TANGKI
const tankMonitors = ref<TankMonitor[]>([]);
const loadingTankStatus = ref(true);

// STATE GRAFIK
const salesTrendData = ref<TrendData | null>(null);
const loadingSalesTrend = ref(true);


// --- LOGIKA FETCH STATUS TANGKI ---
const fetchTankStatus = async () => {
    if (!tankStore.fetchMonitors) {
        console.warn('fetchMonitors not implemented in tank store');
        loadingTankStatus.value = false;
        return;
    }

    try {
        loadingTankStatus.value = true;
        const rawData = await tankStore.fetchMonitors();
        
        tankMonitors.value = (rawData || []).map((tank: any) => {
            // PERBAIKAN: Menggunakan Math.round untuk memastikan stok dan kapasitas adalah integer
            const currentStock = Math.round(tank.actual_stock || 0); 
            const capacity = Math.round(tank.capacity_liters || 1); 
            const fuelType = tank.fuel_type || 'Unknown';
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
        console.error('Failed to load tank monitor data:', e);
        tankMonitors.value = [];
        $q.notify({ type: 'negative', message: 'Gagal memuat status tangki.' });
    } finally {
        loadingTankStatus.value = false;
    }
};

// --- LOGIKA FETCH DATA GRAFIK ---
const fetchSalesTrend = async () => {
    if (!dashboardStore.fetchSalesTrend) {
        console.warn('fetchSalesTrend not implemented in dashboard store.');
        loadingSalesTrend.value = false;
        return;
    }
    
    loadingSalesTrend.value = true;
    try {
        const trend = await dashboardStore.fetchSalesTrend();
        salesTrendData.value = {
            labels: trend.labels,
            totalSales: trend.sales,
            totalProfit: trend.profit,
        };
    } catch (e) {
        console.error('Failed to load sales trend data:', e);
        $q.notify({ type: 'negative', message: 'Gagal memuat data trend penjualan.' });
        salesTrendData.value = null;
    } finally {
        loadingSalesTrend.value = false;
    }
};

// --- LOGIKA TANGKI TAMBAHAN (Computed) ---
const overstockTanks = computed(() =>
    tankMonitors.value.filter(tank => tank.actualStockDisplay > tank.capacityLitersDisplay)
);
const hasOverstock = computed(() => overstockTanks.value.length > 0);

const totalCapacity = computed(() =>
    tankMonitors.value.reduce((sum, tank) => sum + (tank.capacityLitersDisplay || 0), 0)
);

// --- UTILITY ---
const formatLiter = (num: number) =>
    // 💡 PERBAIKAN: Menghilangkan desimal dengan setting minimumFractionDigits ke 0
    new Intl.NumberFormat('id-ID', { minimumFractionDigits: 0 }).format(num);

// --- NAVIGASI ---
const goToInputDelivery = () => {
    // 💡 PERBAIKAN: Memastikan navigasi berjalan
    router.push('/InputDeliveryOrder');
};


onMounted(() => {
    fetchTankStatus();
    fetchSalesTrend();
});
</script>


<template>
    <q-page padding class="bg-grey-2">
        <div class="text-3xl font-bold text-gray-800 q-mb-md">Ringkasan Operasional SPBU</div>

        <div v-if="hasOverstock" class="q-mb-md p-4 rounded-lg bg-red-100 border border-red-400 text-red-700 shadow-md">
            <div class="font-bold mb-2 text-md flex items-center">
                <q-icon name="warning" size="sm" class="q-mr-sm"/> PERINGATAN KRITIS: Kapasitas Melebihi Batas!
            </div>
            <p class="text-sm">Harap segera periksa data tangki berikut:</p>
            <ul class="list-disc list-inside q-mt-sm q-ml-md">
                <li v-for="tank in overstockTanks" :key="tank.id">
                    Tangki <span class="font-semibold">{{ tank.fuelTypeDisplay }}</span>:
                    <span class="font-bold text-red-800">{{ formatLiter(tank.actualStockDisplay) }} L</span>
                    (Kapasitas: {{ formatLiter(tank.capacityLitersDisplay) }} L)
                </li>
            </ul>
        </div>

        <q-card flat bordered class="q-mt-lg shadow-3 q-mb-md">
            <q-card-section>
                <div class="row items-center justify-between q-mb-md">
                    <div class="text-h6">Trend Penjualan & Keuntungan Harian</div>
                    <q-btn label="Input Delivery Order" icon="local_shipping" color="indigo-7" unelevated @click="goToInputDelivery" />
                </div>

                <div v-if="loadingSalesTrend" class="text-center q-py-xl">
                    <q-spinner-hourglass color="indigo-7" size="3em"/>
                    <p class="text-caption text-grey-6 q-mt-sm">Memuat data grafik...</p>
                </div>
                
                <div v-else-if="salesTrendData && salesTrendData.labels.length > 0">
                    <SalesTrendChart 
                        :labels="salesTrendData.labels" 
                        :totalSales="salesTrendData.totalSales" 
                        :totalProfit="salesTrendData.totalProfit" 
                    />
                </div>
                
                <div v-else class="text-center q-py-lg text-grey-6">
                    Data trend penjualan belum tersedia.
                </div>
            </q-card-section>
        </q-card>

        <q-card flat bordered class="shadow-3">
            <q-card-section>
                <div class="text-h6 q-mb-sm">Status Level Tangki BBM Saat Ini</div>

                <div v-if="loadingTankStatus" class="text-center q-py-lg">
                    <q-spinner-dots color="primary" size="3em"/>
                    <p class="text-caption text-grey-6 q-mt-sm">Memuat status tangki dari API...</p>
                </div>
                <div v-else-if="tankMonitors.length === 0" class="text-center q-py-lg text-red-7">
                    <q-icon name="error" size="md" class="q-mr-sm"/> Data tangki tidak ditemukan.
                </div>
                <div v-else class="row q-col-gutter-lg justify-start">
                    <div class="col-xs-12 col-sm-6 col-md-3 text-center" v-for="tank in tankMonitors" :key="tank.id">
                        <q-circular-progress
                            show-value
                            font-size="18px"
                            :value="tank.percentage"
                            size="150px"
                            :thickness="0.15"
                            :color="FUEL_STYLES[tank.fuelTypeDisplay]?.color || 'grey'"
                            track-color="blue-grey-1"
                            class="q-ma-md"
                        >
                            <div class="text-h6">{{ formatLiter(tank.actualStockDisplay) }} L</div>
                            <div class="text-caption text-grey-7">{{ tank.fuelTypeDisplay }}</div>
                        </q-circular-progress>
                    </div>
                </div>

                <div class="text-caption text-grey-6 q-mt-md">
                    *Total kapasitas tangki: {{ formatLiter(totalCapacity) }} L
                </div>
            </q-card-section>
        </q-card>
    </q-page>
</template>