<!-- <script setup lang="ts">
import { ref, computed, onMounted } from 'vue';
import { date, useQuasar } from 'quasar';

const $q = useQuasar();
const isLoading = ref(false);
const searchQuery = ref('');

// --- INTERFACE SIMULASI ---
// Menggunakan 'any' untuk log agar fleksibel, sesuai kompleksitas di dunia nyata.
interface LogRecord {
    id: number;
    tanggal?: string;
    operatorName?: string;
    pompa?: string;
    fuelType?: string;
    volume?: number;
    transactionTime?: string;
    refNumber?: string;
    timestamp?: string; // Untuk Audit Log
    user?: string;
    action?: string;
    oldValue?: string;
    newValue?: string;
}

// --- STATE SIMULASI ---
const dateStart = ref(date.formatDate(date.subtractFromDate(Date.now(), { days: 7 }), 'YYYY/MM/DD'));
const dateEnd = ref(date.formatDate(Date.now(), 'YYYY/MM/DD'));

// Data Simulasi Log Transaksi (Riwayat)
const transactionLogs = ref<LogRecord[]>([
    { id: 1, tanggal: '2025/10/11', operatorName: 'Operator 1', pompa: '1', fuelType: 'Pertalite', volume: 10, transactionTime: '13:37', refNumber: 'T0001' },
    { id: 2, tanggal: '2025/10/11', operatorName: 'Operator 2', pompa: '2', fuelType: 'Solar', volume: 12, transactionTime: '13:38', refNumber: 'T0002' },
    { id: 3, tanggal: '2025/10/11', operatorName: 'Operator 3', pompa: '3', fuelType: 'Pertamax', volume: 18, transactionTime: '13:40', refNumber: 'T0003' },
    { id: 4, tanggal: '2025/10/12', operatorName: 'Operator 1', pompa: '1', fuelType: 'Pertalite', volume: 15, transactionTime: '08:05', refNumber: 'T0004' },
]);

// Data Simulasi Audit Trail
const auditData = ref<LogRecord[]>([ 
    { id: 1, timestamp: '2025/10/14 10:00', user: 'Admin', action: 'Update Harga Dasar', oldValue: 'Rp 10.000', newValue: 'Rp 10.500' },
    { id: 2, timestamp: '2025/10/14 11:30', user: 'Supervisor', action: 'Koreksi Stok Awal', oldValue: '8000 L', newValue: '8200 L' },
]);


// --- METHODS ---

const fetchLogs = () => {
    isLoading.value = true;
    // Logika pemanggilan API dengan filter: dateStart, dateEnd
    
    // Simulasi loading
    setTimeout(() => {
        isLoading.value = false;
        $q.notify({ message: `Log dimuat untuk periode ${dateStart.value} hingga ${dateEnd.value}`, color: 'blue' });
    }, 1000);
};

// Computed untuk fitur pencarian (sesuai tampilan video)
const filteredLogs = computed(() => {
    const query = searchQuery.value.toLowerCase();
    if (!query) return transactionLogs.value;

    return transactionLogs.value.filter(log => 
        (log.operatorName && log.operatorName.toLowerCase().includes(query)) ||
        (log.pompa && log.pompa.includes(query)) ||
        (log.fuelType && log.fuelType.toLowerCase().includes(query))
    );
});

// Jalankan fetch awal
onMounted(fetchLogs);
</script>

<template>
    <q-page class="q-pa-md bg-grey-1">
        <div class="text-h5 text-primary q-mb-md">Riwayat & Audit Log</div>
        
        <q-card flat bordered class="q-mb-md">
            <q-card-section class="row q-gutter-md">
                <q-input v-model="dateStart" label="Pilih Tanggal Mulai" outlined dense readonly style="width: 180px">
                    <template v-slot:append>
                        <q-icon name="calendar_today" class="cursor-pointer">
                            <q-popup-proxy><q-date v-model="dateStart" mask="YYYY/MM/DD" minimal /></q-popup-proxy>
                        </q-icon>
                    </template>
                </q-input>
                
                <q-input v-model="dateEnd" label="Pilih Tanggal Akhir" outlined dense readonly style="width: 180px">
                    <template v-slot:append>
                        <q-icon name="calendar_today" class="cursor-pointer">
                            <q-popup-proxy><q-date v-model="dateEnd" mask="YYYY/MM/DD" minimal /></q-popup-proxy>
                        </q-icon>
                    </template>
                </q-input>
                
                <q-btn label="Cari" color="primary" @click="fetchLogs" />
            </q-card-section>
        </q-card>
        
        <q-list bordered separator class="rounded-borders q-mt-md">
            <q-item-label header class="text-weight-bold bg-grey-2">Log Transaksi Penjualan</q-item-label>

            <q-input 
                v-model="searchQuery" 
                placeholder="Cari operator, pompa, atau BBM..." 
                dense outlined 
                class="q-mx-md q-mt-sm"
            >
                <template v-slot:append><q-icon name="search" /></template>
            </q-input>

            <q-item v-if="!filteredLogs.length && !isLoading">
                <q-item-section class="text-grey-7 q-pa-md">Tidak ada data riwayat transaksi.</q-item-section>
            </q-item>
            
            <q-item v-for="log in filteredLogs" :key="log.id">
                <q-item-section>
                    <q-item-label class="text-weight-medium">
                        {{ log.fuelType }} - {{ log.volume ? log.volume.toFixed(2) : 'N/A' }} L
                    </q-item-label>
                    <q-item-label caption>
                        Operator: {{ log.operatorName }} | Pompa: {{ log.pompa }}
                    </q-item-label>
                    <q-item-label caption class="text-grey-7">
                        Tanggal: {{ log.tanggal }} {{ log.transactionTime }} | Ref: {{ log.refNumber }}
                    </q-item-label>
                </q-item-section>
            </q-item>
            
            <q-inner-loading :showing="isLoading" label="Memuat Riwayat..." />
        </q-list>

        <div class="text-h6 q-mt-lg">Audit Trail (Perubahan Data Penting)</div>
        <q-list bordered dense class="q-mt-sm">
             <q-item-label header>Log Perubahan Harga & Stok</q-item-label>
             <q-item v-for="audit in auditData" :key="audit.id" dense>
                 <q-item-section>
                     <q-item-label class="text-weight-medium">{{ audit.action }} oleh {{ audit.user }}</q-item-label>
                     <q-item-label caption>
                         Dari: {{ audit.oldValue }} -> Menjadi: {{ audit.newValue }}
                     </q-item-label>
                 </q-item-section>
                 <q-item-section side>{{ audit.timestamp }}</q-item-section>
             </q-item>
        </q-list>
        
        <q-card flat bordered class="q-mt-lg bg-yellow-1">
             <q-card-section class="text-caption text-grey-8">
                 <q-icon name="info" color="warning" class="q-mr-sm" />
                 Fitur Restore / Backup Data Otomatis diaktifkan di backend untuk menjaga integritas data.
             </q-card-section>
        </q-card>
        
    </q-page>
</template> -->

<template>
    <ProFeaturePlaceholder title="Audit Log" />
</template>

<script setup lang="ts">
import ProFeaturePlaceholder from 'src/components/ProFeaturePlaceholder.vue';
</script>