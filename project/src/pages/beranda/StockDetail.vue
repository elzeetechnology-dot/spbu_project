<script setup lang="ts">
import { ref, computed } from 'vue';
import { QTableProps } from 'quasar';
import { useRouter } from 'vue-router'; // <-- INI YANG BENAR

const router = useRouter();

// --- DUMMY DATA UNTUK DETAIL TANGKI ---
const stockDetailData = ref([
    { 
        id: 1, 
        product: 'Pertamax', 
        capacity: 30000, 
        currentVolume: 15000, // Ini adalah data Stok Sebenarnya
        percentage: 50.0, 
        minLevel: 5000,
        status: 'Aman'
    },
    { 
        id: 2, 
        product: 'Pertolite', 
        capacity: 25000, 
        currentVolume: 8500, 
        percentage: 34.0, 
        minLevel: 10000,
        status: 'Kritis'
    },
    { 
        id: 3, 
        product: 'Solar', 
        capacity: 40000, 
        currentVolume: 35000, 
        percentage: 87.5, 
        minLevel: 8000,
        status: 'Aman'
    },
]);

// --- DEFINISI KOLOM Q-TABLE ---
const columns: QTableProps['columns'] = [
    { name: 'product', label: 'Produk', field: 'product', align: 'left' as const, sortable: true },
    { 
        name: 'capacity', 
        label: 'Kapasitas (L)', 
        field: 'capacity', 
        align: 'right' as const,
        format: val => `${new Intl.NumberFormat('id-ID', { minimumFractionDigits: 2 }).format(val)} L` // Pastikan 2 desimal
    },
    { 
        name: 'currentVolume', 
        label: 'Volume Saat Ini (L)', 
        field: 'currentVolume', 
        align: 'right' as const,
        sortable: true,
        format: val => `${new Intl.NumberFormat('id-ID', { minimumFractionDigits: 2 }).format(val)} L` // Pastikan 2 desimal
    },
    { 
        name: 'percentage', 
        label: 'Level (%)', 
        field: 'percentage', 
        align: 'center' as const,
        format: val => `${val.toFixed(1)} %`
    },
    { 
        name: 'minLevel', 
        label: 'Batas Min. (L)', 
        field: 'minLevel', 
        align: 'right' as const,
        format: val => `${new Intl.NumberFormat('id-ID', { minimumFractionDigits: 2 }).format(val)} L` // Pastikan 2 desimal
    },
    { name: 'status', label: 'Status', field: 'status', align: 'center' as const },
];

// --- COMPUTED TOTAL ---
const totalCapacity = computed(() => {
    return stockDetailData.value.reduce((sum, item) => sum + item.capacity, 0);
});

const totalCurrentVolume = computed(() => {
    return stockDetailData.value.reduce((sum, item) => sum + item.currentVolume, 0);
});

// --- FUNGSI UTILITY ---
const formatLiter = (number: number) => {
    // Fungsi ini akan digunakan di footer
    return new Intl.NumberFormat('id-ID', { minimumFractionDigits: 2 }).format(number);
};

const goBack = () => {
    router.go(-1);
};
</script>

<template>
    <q-page class="q-pa-md bg-grey-2">
        <div class="row items-center q-mb-md">
            <q-btn icon="arrow_back" flat round @click="goBack" class="q-mr-sm" />
            <div class="text-h5 text-bold">Detail Monitoring Stok Tangki BBM</div>
        </div>

        <q-card flat class="shadow-2">
            <q-table
                :rows="stockDetailData"
                :columns="columns"
                row-key="id"
                hide-pagination
                :rows-per-page-options="[0]"
            >
                <template v-slot:header="props">
                    <q-tr :props="props" class="bg-blue-grey-1 text-bold">
                        <q-th v-for="col in props.cols" :key="col.name" :props="props" class="text-blue-grey-9">
                            {{ col.label }}
                        </q-th>
                    </q-tr>
                </template>

                <template v-slot:body-cell-status="props">
                    <q-td :props="props">
                        <q-chip 
                            :color="props.row.status === 'Kritis' ? 'red-6' : 'green-6'" 
                            text-color="white" 
                            size="sm"
                        >
                            {{ props.row.status }}
                        </q-chip>
                    </q-td>
                </template>

                <template v-slot:bottom-row>
                    <q-tr class="bg-blue-2 text-bold">
                        <q-td colspan="1" class="text-left text-blue-grey-9">
                            TOTAL KESELURUHAN
                        </q-td>
                        <q-td class="text-right text-blue-grey-9">
                            {{ formatLiter(totalCapacity) }} L
                        </q-td>
                        <q-td class="text-right text-blue-grey-9">
                            {{ formatLiter(totalCurrentVolume) }} L
                        </q-td>
                        <q-td colspan="3"></q-td> 
                    </q-tr>
                </template>
            </q-table>
        </q-card>

        <q-card flat class="shadow-2 q-mt-md">
            <q-card-section class="bg-grey-1 row justify-center items-center text-bold">
                <div class="col-6 text-left">TOTAL KESELURUHAN VOLUME TANGKI:</div>
                <div class="col-3 text-right text-h6 text-blue-grey-9">{{ formatLiter(totalCurrentVolume) }} L</div>
                <div class="col-3 text-right"></div>
            </q-card-section>
        </q-card>
        
    </q-page>
</template>