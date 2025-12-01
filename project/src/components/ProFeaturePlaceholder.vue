<template>
  <q-page padding class="flex flex-center bg-grey-2">
    <q-card flat bordered class="q-pa-xl text-center shadow-4" style="max-width: 500px;">
      <q-icon name="lock" size="3em" color="red-6" class="q-mb-md" />
      <div class="text-h5 text-weight-bold text-red-8">
        {{ title }}
      </div>
      <div class="text-subtitle1 text-grey-7 q-mt-sm">
        Fungsionalitas ini adalah fitur eksklusif **Versi Pro**.
      </div>
      <p class="q-mt-lg text-body1">
        Untuk mengaktifkan atau mendapatkan akses penuh, silakan hubungi <span class="text-weight-bold text-indigo-8">Administrator</span> Anda.
      </p>
      <q-btn 
        label="Hubungi Admin" 
        color="indigo-7" 
        icon="contact_support" 
        class="q-mt-md" 
        unelevated 
        @click="copyAdminContact"
      />
    </q-card>
  </q-page>
</template>

<script setup lang="ts">
import { defineProps } from 'vue';
import { useQuasar } from 'quasar';

const $q = useQuasar();

// Definisikan prop untuk judul halaman yang akan ditampilkan
defineProps({
    title: {
        type: String,
        required: true,
        default: 'Akses Dibatasi'
    }
});

const copyAdminContact = () => {
    // Fungsi simulasi kontak admin
    navigator.clipboard.writeText('admin@spbupro.com'); // Ganti dengan email/kontak nyata
    $q.notify({
        message: 'Kontak Administrator (admin@spbupro.com) berhasil disalin.',
        color: 'green-6',
        icon: 'content_copy'
    });
}
</script>