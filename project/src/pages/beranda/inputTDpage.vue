<script setup lang="ts">
import { ref, onMounted, computed, watch } from 'vue';
import { useTankDeliveryStore } from 'src/stores/useTankDeliveryStore';
import { storeToRefs } from 'pinia';
import { date, useQuasar } from 'quasar';
import type { TankDelivery, Tank } from 'src/stores/useTankDeliveryStore'; 

const store = useTankDeliveryStore() as any;
const { tanks } = storeToRefs(store);
const $q = useQuasar();

// 🎯 FIX TS2339: Deklarasikan ref isLoading di top scope
const isLoading = ref(false);

// --- INTERFACE DAN STATE FORM ---

// ✅ FIX TS2430: Hapus tank_id dari Omit dan definisikan secara eksplisit di bawah
interface FormState extends Omit<TankDelivery, 'id' | 'tank_id'> {
    tipe_transaksi: 'masuk' | 'keluar'; 
    tank_id: number | null; // Diizinkan null untuk form state
}

// Nilai default form
const defaultForm: FormState = {
    tanggal: date.formatDate(Date.now(), 'YYYY-MM-DD'),
    waktu: date.formatDate(Date.now(), 'HH:mm'),
    jenis_bbm: '',
    tipe_transaksi: 'masuk', 
    volume: 0,
    tank_id: null, // Default null untuk select
    catatan: '',
};
const form = ref<FormState>({ ...defaultForm });

// --- COMPUTED OPTIONS DAN WATCHERS ---

// Tank Options (Menggunakan interface Tank eksplisit)
const tankOptions = computed(() => {
    // ✅ FIX TS7006: Definisikan tipe parameter sebagai 'Tank'
    return (tanks.value as Tank[] || []).map((t: Tank) => ({
        label: `${t.nama_tangki} (${t.fuel_type})`,
        value: t.id,
        fuelType: t.fuel_type,
    }));
});

watch(() => form.value.tank_id, (newTankId) => {
    if (newTankId !== null) {
        const selectedOption = tankOptions.value.find(opt => opt.value === newTankId);
        if (selectedOption) {
            form.value.jenis_bbm = selectedOption.fuelType;
            return;
        }
    }
    form.value.jenis_bbm = '';
});

// --- LIFECYCLE & SUBMIT ---

onMounted(async () => {
    await store.fetchTanks();
});

const resetForm = () => {
    form.value = { ...defaultForm };
};

const onSubmit = async () => {
    // 1. Validasi Kritis
    if (form.value.tank_id === null || form.value.volume <= 0) {
        $q.notify({ type: 'negative', message: 'Tangki Tujuan dan Volume harus diisi.' });
        return;
    }
    
    // Asumsi form divalidasi oleh QForm rules
    
    isLoading.value = true;
    try {
        // 2. Map payload ke tipe TankDelivery yang diharapkan store
        const payload: Omit<TankDelivery, 'id'> = {
            ...form.value,
            // 🎯 KOREKSI: Gunakan Non-Null Assertion (as number) di sini
            tank_id: form.value.tank_id as number, 
            volume: form.value.volume as number,
        };

        await store.addDelivery(payload);

        $q.notify({ type: 'positive', message: 'Delivery Order berhasil disimpan!' });
        resetForm();

    } catch (e) {
        $q.notify({ type: 'negative', message: 'Gagal menyimpan DO. Cek log server.' });
        console.error("Error submitting DO:", e);
    } finally {
        isLoading.value = false;
    }
};
</script>

<template>
  <q-page padding class="bg-grey-2">
    <div class="text-3xl font-bold text-gray-800 q-mb-md">Input Delivery Order (DO)</div>

    <q-card flat bordered class="shadow-3 q-pa-lg">
      <q-form @submit.prevent="onSubmit" class="q-gutter-md">
        
        <div class="row q-col-gutter-md">
          
          <div class="col-xs-12 col-sm-6">
            <q-input filled v-model="form.tanggal" label="Tanggal DO" mask="####-##-##" readonly required>
              <template v-slot:append>
                <q-icon name="event" class="cursor-pointer">
                  <q-popup-proxy cover transition-show="scale" transition-hide="scale">
                    <q-date v-model="form.tanggal" mask="YYYY-MM-DD" />
                  </q-popup-proxy>
                </q-icon>
              </template>
            </q-input>
          </div>
          <div class="col-xs-12 col-sm-6">
            <q-input filled v-model="form.waktu" label="Waktu Masuk" mask="##:##" required />
          </div>

          <div class="col-xs-12 col-sm-6">
            <q-select
              filled
              v-model="form.tank_id"
              :options="tankOptions"
              label="Tangki Tujuan"
              emit-value
              map-options
              required
            />
          </div>
          
          <div class="col-xs-12 col-sm-6">
            <q-input filled v-model="form.jenis_bbm" label="Jenis BBM" disable required />
          </div>

          <div class="col-xs-12 col-sm-6">
            <q-select
              filled
              v-model="form.tipe_transaksi"
              :options="['masuk', 'keluar']"
              label="Tipe Transaksi (Masuk/Keluar)"
              required
            />
          </div>
          <div class="col-xs-12 col-sm-6">
            <q-input filled v-model.number="form.volume" label="Volume (Liter)" type="number" step="any" required />
          </div>

          <div class="col-12">
            <q-input filled v-model="form.catatan" label="Catatan (Opsional)" type="textarea" rows="3" />
          </div>
        </div>

        <q-card-actions align="right">
          <q-btn label="Batal" color="grey" flat @click="resetForm" />
          <q-btn label="Simpan DO" type="submit" color="primary" unelevated :loading="isLoading" />
        </q-card-actions>
      </q-form>
    </q-card>
  </q-page>
</template>

<style scoped>
/* styling opsional */
</style>