<!-- <script setup lang="ts">
import { ref, computed, onMounted } from 'vue';
import { date, useQuasar } from 'quasar';
import { useRouter } from 'vue-router';

const $q = useQuasar();
const router = useRouter();

// --- STATE FILTER ---
const today = date.formatDate(Date.now(), 'YYYY/MM/DD');

const dateRange = ref({ from: today, to: today }); 
const selectedPompa = ref('Semua');
const selectedOperator = ref('Semua');
const chartDataLoaded = ref(false);
const isLoading = ref(false); 

// FilterState harus dideklarasikan di sini (Sudah benar)
const filterState = ref({
    shift: 1,
    tanggalMulai: date.formatDate(Date.now(), 'YYYY/MM/DD'),
    tanggalAkhir: date.formatDate(Date.now(), 'YYYY/MM/DD'),
    jenisLaporan: 'Semua' as 'BBM' | 'Barang' | 'Semua', 
});


// Computed untuk label Tanggal Range
const dateRangeLabel = computed(() => {
    const { from, to } = dateRange.value;
    if (from === to) return from;
    if (from && to) return `${from} - ${to}`; 
    return 'Pilih Periode';
});


// --- DATA SIMULASI CHART (Disingkat) ---
// ... (Data simulasi)


// --- METHODS ---

const updateCharts = () => {
    isLoading.value = true;
    chartDataLoaded.value = false;
    $q.loading.show({ message: 'Memproses data dan forecast...' });

    // Simulasi loading
    setTimeout(() => {
        chartDataLoaded.value = true;
        $q.loading.hide();
        isLoading.value = false;
        $q.notify({ message: 'Grafik berhasil diperbarui.', color: 'green' });
    }, 1500);
};

// FUNGSI ONEXPORTDATA DENGAN PERBAIKAN DEKLARASI FILTERPARAMS
const onExportData = (format: 'pdf' | 'xls') => {
    
    // 1. Tambahkan kembali logika pembuatan filterParams
    const filterParams = new URLSearchParams({
        format: format,
        shift: filterState.value.shift.toString(), // Mengakses filterState yang dideklarasikan di luar
        tanggalMulai: filterState.value.tanggalMulai,
        tanggalAkhir: filterState.value.tanggalAkhir,
        jenisLaporan: filterState.value.jenisLaporan,
        ref: 'Laporan-Penjualan-SPBU'
    }).toString();

    // 2. Logika Download
    const downloadUrl = `/api/reports/export?${filterParams}`;
    
    const link = document.createElement('a');
    link.href = downloadUrl;
    link.setAttribute('download', `Laporan_${format.toUpperCase()}.` + format);
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    
    $q.notify({ message: `Permintaan Ekspor Laporan ${format.toUpperCase()} dikirim.`, color: 'blue-6' });
};


// --- INITIAL LOAD ---
onMounted(updateCharts);
</script>

<template>
    <q-page class="q-pa-md bg-grey-1">
        <div class="text-h5 text-primary q-mb-md">Laporan & Analitik</div>
        
        <q-card flat bordered class="q-mb-md">
            <q-card-section class="row q-gutter-md items-end">
                <q-input v-model="dateRangeLabel" label="Pilih Periode" outlined dense readonly style="width: 250px">
                    <template v-slot:append>
                        <q-icon name="date_range" class="cursor-pointer">
                            <q-popup-proxy>
                                <q-date v-model="dateRange" range minimal /> 
                            </q-popup-proxy>
                        </q-icon>
                    </template>
                </q-input>
                
                <q-select 
                    v-model="selectedPompa" 
                    :options="['Semua', 'Pompa 1', 'Pompa 2']" 
                    label="Pompa" 
                    outlined dense style="width: 150px"
                />
                
                <q-select 
                    v-model="selectedOperator" 
                    :options="['Semua', 'Operator 1', 'Operator 2']" 
                    label="Operator" 
                    outlined dense style="width: 150px"
                />
                
                <q-btn 
                    label="Tampilkan Grafik" 
                    color="green" 
                    @click="updateCharts" 
                    :loading="isLoading"
                />
            </q-card-section>
        </q-card>

        <q-card flat bordered class="q-mb-md">
            <q-card-section>
                <div class="text-h6">Grafik Tren Penjualan (Liter - 7 Hari Terakhir)</div>
            </q-card-section>
            <q-card-section>
                <div class="bg-white q-pa-lg text-center text-grey-6" style="height: 250px; border: 1px dashed #ddd;">
                    Area Grafik Tren Penjualan Per BBM
                    <div v-if="!chartDataLoaded && !isLoading" class="q-mt-sm">Filter dan tampilkan grafik</div>
                    <q-spinner v-if="isLoading" color="primary" size="3em" />
                </div>
            </q-card-section>
        </q-card>
        
        <q-card flat bordered class="q-mb-md">
            <q-card-section>
                <div class="text-h6">Forecasting Permintaan BBM (Liter - Minggu Depan)</div>
            </q-card-section>
            <q-card-section>
                <div class="bg-white q-pa-lg text-center text-grey-6" style="height: 250px; border: 1px dashed #ddd;">
                    Area Grafik Prediksi Stok BBM (Forecast)
                </div>
            </q-card-section>
        </q-card>

        <div class="q-mt-lg flex justify-end q-gutter-md">
            <q-btn label="Export PDF" color="red-8" icon="picture_as_pdf" @click="onExportData('pdf')" />
            <q-btn label="Export Excel" color="green-8" icon="table_chart" @click="onExportData('xls')" />
        </div>
    </q-page>
</template> -->

<template>
    <ProFeaturePlaceholder title="Analitik Pages" />
</template>

<script setup lang="ts">
import ProFeaturePlaceholder from 'src/components/ProFeaturePlaceholder.vue';
</script>