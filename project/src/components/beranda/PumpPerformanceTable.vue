<template>
    <q-card flat bordered>
        <q-card-section>
            <div class="text-h6 q-mb-md">Perbandingan Volume Penjualan Nozzle</div>
            
            <q-list dense>
                <q-item v-for="pump in pumpData" :key="pump.id" class="q-py-sm">
                    <q-item-section>
                        <q-item-label class="text-weight-medium text-caption">
                            {{ pump.product }} ({{ pump.volumeSold.toLocaleString() }} L)
                        </q-item-label>
                        <q-item-label caption>
                            <q-linear-progress 
                                :value="pump.percentage / 100" 
                                size="12px" 
                                rounded
                                :color="pump.color" track-color="grey-3"
                                class="q-mt-xs"
                            />
                        </q-item-label>
                    </q-item-section>
                    <q-item-section side>
                        <q-btn flat icon="tune" size="sm" color="indigo-7" @click="viewDetail(pump.id)" />
                    </q-item-section>
                </q-item>
            </q-list>

            <div class="text-caption text-grey-6 q-mt-md text-center">
                *Data disimulasikan berdasarkan perbandingan penjualan volume.
            </div>
        </q-card-section>
    </q-card>
</template>

<script setup lang="ts">
import { ref, defineEmits } from 'vue';

// Definisikan Emits untuk event klik yang dipanggil dari Dashboard
const emit = defineEmits(['viewDetail']);

// Interface untuk data pompa (SUDAH DIPERBAIKI)
interface Pump {
    id: number;
    product: string;
    volumeSold: number;
    percentage: number;
    color: string; // <-- TAMBAHAN KRUSIAL
}

// Data Simulasi Performa Pompa (SUDAH DIPERBAIKI)
const pumpData = ref<Pump[]>([
    { id: 1, product: 'Pertalite (7.5/80 KL)', volumeSold: 7500, percentage: 75, color: 'green' },
    { id: 2, product: 'Pertamax (3.0/70 KL)', volumeSold: 3000, percentage: 42, color: 'orange' },
    { id: 3, product: 'Solar (5.5/80 KL)', volumeSold: 5500, percentage: 68, color: 'teal' },
    { id: 4, product: 'Dexlite (2.0/50 KL)', volumeSold: 2000, percentage: 40, color: 'blue' },
]);

// Fungsi yang dipanggil oleh tombol di Dashboard
const viewDetail = (pumpId: number) => {
    emit('viewDetail', pumpId);
};
</script>