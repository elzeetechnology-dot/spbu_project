<template>
  <div class="bg-white p-6 rounded-xl shadow-lg mb-8 border border-gray-200">
    <div class="grid grid-cols-1 md:grid-cols-5 gap-6 items-end">
      
      <div class="flex flex-col gap-1 col-span-1">
        <label class="text-sm font-medium text-gray-600">Shift ke</label>
        <q-select
          v-model="shiftOption"
          :options="shiftOptions"
          outlined
          dense
          class="rounded-lg bg-gray-50 border-gray-300"
          placeholder="Pilih Shift"
        />
      </div>
      
      <div class="flex flex-col gap-1 col-span-1">
        <label class="text-sm font-medium text-gray-600">Tanggal Mulai</label>
        <q-input v-model="dateStart" outlined dense readonly class="rounded-lg bg-gray-50 border-gray-300">
          <template v-slot:append>
            <q-icon name="calendar_today" class="cursor-pointer text-indigo-7">
              <q-popup-proxy cover transition-show="scale" transition-hide="scale">
                <q-card>
                  <q-card-section class="q-pa-none">
                    <q-date v-model="dateStart" mask="YYYY/MM/DD" color="indigo-7" minimal />
                  </q-card-section>
                  <q-card-actions align="right" class="q-pa-sm">
                    <q-btn label="Tutup" color="primary" flat v-close-popup />
                  </q-card-actions>
                </q-card>
              </q-popup-proxy>
            </q-icon>
          </template>
        </q-input>
      </div>

      <div class="flex flex-col gap-1 col-span-1">
        <label class="text-sm font-medium text-gray-600">Tanggal Akhir</label>
        <q-input v-model="dateEnd" outlined dense readonly class="rounded-lg bg-gray-50 border-gray-300">
          <template v-slot:append>
            <q-icon name="calendar_today" class="cursor-pointer text-indigo-7">
              <q-popup-proxy cover transition-show="scale" transition-hide="scale">
                <q-card>
                  <q-card-section class="q-pa-none">
                    <q-date v-model="dateEnd" mask="YYYY/MM/DD" color="indigo-7" minimal />
                  </q-card-section>
                  <q-card-actions align="right" class="q-pa-sm">
                    <q-btn label="Tutup" color="primary" flat v-close-popup />
                  </q-card-actions>
                </q-card>
              </q-popup-proxy>
            </q-icon>
          </template>
        </q-input>
      </div>
      
      <div class="flex flex-col gap-1 col-span-1">
        <label class="text-sm font-medium text-gray-600">Jenis</label>
        <q-select
          v-model="jenisLaporanFilter"
          :options="jenisOptions"
          outlined
          dense
          class="rounded-lg bg-gray-50 border-gray-300"
          placeholder="Pilih Jenis Laporan"
        />
      </div>

      <div class="col-span-1">
        <q-btn 
          label="Tampilkan Laporan" 
          color="green-7" 
          unelevated 
          @click="onSubmit" 
          class="rounded-lg w-full h-10"
        />
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, defineEmits } from 'vue';
import { date } from 'quasar'; 

const emit = defineEmits(['filter-submit']);

// --- INISIALISASI TANGGAL REAL-TIME ---
const DATE_FORMAT = 'YYYY/MM/DD';
const today = date.formatDate(Date.now(), DATE_FORMAT);

const shiftOption = ref<number | 'Day'>(1); 

const dateStart = ref(today); 
const dateEnd = ref(today); 
const jenisLaporanFilter = ref<'BBM' | 'Barang' | 'Semua'>('Semua'); 

const shiftOptions: (number | 'Day')[] = [1, 2, 3, 'Day']; 
const jenisOptions = ['BBM', 'Barang', 'Semua'];


const onSubmit = () => {
    emit('filter-submit', { 
        shift: shiftOption.value, 
        dateStart: dateStart.value, 
        dateEnd: dateEnd.value,
        jenisLaporan: jenisLaporanFilter.value
    });
};
</script>