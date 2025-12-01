<script setup lang="ts">
import { QTableProps } from "quasar";
import { computed } from "vue";

// Definisikan props
const props = defineProps({
    rows: {
        type: Array,
        required: true,
    },
    columns: {
        type: Array as () => QTableProps['columns'],
        required: true,
    },
    loading: {
        type: Boolean,
        default: false,
    },
    title: {
        type: String,
        default: 'Hasil Laporan',
    },
    // PROPS BARU: Untuk menerima nama properti Kunci Unik dari Induk
    rowKeyName: {
        type: String,
        default: 'tanggal', // Default ke 'tanggal' jika tidak diset, tapi kita akan ubah ini di Induk
    },
    // PROPS BARU: Untuk menerima ID yang digunakan oleh html2canvas
    snapshotId: { 
        type: String,
        default: 'default-report-id',
    },
});

// Penamaan key yang unik untuk QTable: Langsung ambil dari props
const rowKey = computed(() => {
    // Kita akan pastikan ini diset ke 'uniqueKey' di FuelSales.vue
    return props.rowKeyName;
});
</script>

<template>
    <q-table
        :rows="props.rows"
        :columns="props.columns"
        :row-key="rowKey" :title="props.title"
        :loading="props.loading"
        flat
        hide-pagination
        :rows-per-page-options="[0]"
        
        :id="props.snapshotId" >
        
        <template v-slot:bottom-row>
            <slot name="bottom-row"></slot> 
        </template>
        
        <template v-slot:loading>
            <q-inner-loading showing color="indigo-7" />
        </template>

        <template v-slot:no-data>
            <div class="full-width row flex-center text-grey q-gutter-sm">
                <q-icon size="2em" name="warning" />
                <span>Tidak ada data transaksi untuk periode ini.</span>
            </div>
        </template>
    </q-table>
</template>