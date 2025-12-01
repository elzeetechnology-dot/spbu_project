<!-- <script setup lang="ts">
import { ref, computed, onMounted } from 'vue';
import { date, useQuasar } from 'quasar';

// --- INTERFACES LOKAL ---
interface SystemAlert {
    id: number;
    type: 'Critical' | 'Warning' | 'Info';
    message: string;
    timestamp: string;
    isRead: boolean;
}
interface NotificationSettings {
    stockLow: boolean;
    tankAnomaly: boolean;
    nextShift: boolean;
    sendViaEmail: boolean;
    sendViaWhatsApp: boolean;
}


const $q = useQuasar();

// --- STATE DATA ---
const settings = ref<NotificationSettings>({
    stockLow: true,
    tankAnomaly: true,
    nextShift: true,
    sendViaEmail: true,
    sendViaWhatsApp: false,
});

const systemAlerts = ref<SystemAlert[]>([
    { id: 1, type: 'Critical', message: 'Tangki Solar (20%) di bawah ambang batas kritis!', timestamp: '14:30', isRead: false },
    { id: 2, type: 'Warning', message: 'Anomali terdeteksi di Tangki Pertamax (potensi kebocoran).', timestamp: '15:15', isRead: false },
]);

// Computed: Filter hanya peringatan aktif
const activeAlerts = computed(() => {
    return systemAlerts.value.filter(a => !a.isRead);
});


// --- METHODS ---

const triggerFloatingAlerts = () => {
    // Fungsi simulasi ini dipanggil saat dimuat, untuk menunjukkan notifikasi pop-up otomatis
    activeAlerts.value.forEach(alert => {
        $q.notify({
            message: alert.message,
            caption: `Terdeteksi pada ${alert.timestamp}`,
            icon: alert.type === 'Critical' ? 'bolt' : 'warning',
            color: alert.type === 'Critical' ? 'red' : 'orange',
            position: 'top-right', 
            timeout: 5000 
        });
    });
};

const saveSettings = () => {
    // Logika untuk mengirim pengaturan ke backend
    console.log('Pengaturan Notifikasi Disimpan:', settings.value);
    $q.notify({ message: 'Pengaturan Notifikasi berhasil disimpan.', color: 'green-7' });
};

const dismissAlert = (id: number) => {
    // Logika untuk menandai peringatan sebagai sudah dibaca (dismiss)
    const index = systemAlerts.value.findIndex(a => a.id === id);
    if (index !== -1) {
        systemAlerts.value[index].isRead = true;
        $q.notify({ message: 'Peringatan ditutup.', color: 'grey' });
    }
};

onMounted(triggerFloatingAlerts);
</script>

<template>
    <q-page class="q-pa-md bg-grey-1">
        <div class="text-h5 text-primary q-mb-md">Pusat Notifikasi & Pengaturan</div>
        
        <q-card flat bordered class="q-mb-lg">
            <q-card-section>
                <div class="text-h6 text-red-8 q-mb-sm">Peringatan Kritis Aktif ({{ activeAlerts.length }})</div>
            </q-card-section>
            
            <q-list separator>
                <q-item v-if="!activeAlerts.length">
                    <q-item-section class="text-grey-7 q-py-sm">Semua sistem dalam kondisi normal saat ini.</q-item-section>
                </q-item>
                
                <q-item v-for="alert in activeAlerts" :key="alert.id" :class="alert.type === 'Critical' ? 'bg-red-1' : 'bg-orange-1'">
                    <q-item-section avatar>
                        <q-icon :name="alert.type === 'Critical' ? 'bolt' : 'notifications_active'" :color="alert.type === 'Critical' ? 'red' : 'orange'" />
                    </q-item-section>
                    <q-item-section>
                        <q-item-label>{{ alert.message }}</q-item-label>
                        <q-item-label caption>{{ alert.timestamp }}</q-item-label>
                    </q-item-section>
                    <q-item-section side><q-btn icon="close" flat round size="sm" @click="dismissAlert(alert.id)" /></q-item-section>
                </q-item>
            </q-list>
        </q-card>
        
        <div class="text-h6 q-mb-md">Pengaturan Reminder & Notifikasi Otomatis</div>
        <q-card flat bordered>
            <q-list>
                <q-item tag="label" v-ripple>
                    <q-item-section>
                        <q-item-label>Notifikasi Stok Hampir Habis ⛽</q-item-label>
                        <q-item-label caption>Peringatan saat level BBM di bawah batas aman.</q-item-label>
                    </q-item-section>
                    <q-item-section side><q-toggle v-model="settings.stockLow" color="green" /></q-item-section>
                </q-item>
                
                <q-item tag="label" v-ripple>
                    <q-item-section>
                        <q-item-label>Peringatan Anomali Tangki (Bocor / Suhu Tinggi) 🌡️</q-item-label>
                        <q-item-label caption>Deteksi kebocoran atau suhu tangki yang tidak normal.</q-item-label>
                    </q-item-section>
                    <q-item-section side><q-toggle v-model="settings.tankAnomaly" color="red" /></q-item-section>
                </q-item>

                <q-separator />

                <q-item tag="label" v-ripple>
                    <q-item-section>
                        <q-item-label>Reminder Shift Berikutnya (Operator) ⏰</q-item-label>
                        <q-item-label caption>Kirim notif 30 menit sebelum shift dimulai (hanya info).</q-item-label>
                    </q-item-section>
                    <q-item-section side><q-toggle v-model="settings.nextShift" color="blue" /></q-item-section>
                </q-item>

                <q-separator />

                <q-item-label header>Metode Pengiriman Otomatis (Admin)</q-item-label>
                
                <q-item tag="label" v-ripple>
                    <q-item-section>
                        <q-item-label>Kirim Notif via WhatsApp</q-item-label>
                    </q-item-section>
                    <q-item-section side><q-toggle v-model="settings.sendViaWhatsApp" color="teal" /></q-item-section>
                </q-item>

                <q-item tag="label" v-ripple>
                    <q-item-section>
                        <q-item-label>Kirim Notif via Email</q-item-label>
                    </q-item-section>
                    <q-item-section side><q-toggle v-model="settings.sendViaEmail" color="teal" /></q-item-section>
                </q-item>

            </q-list>
            
            <q-card-actions align="right">
                <q-btn label="Simpan Pengaturan" color="primary" @click="saveSettings" />
            </q-card-actions>
        </q-card>
    </q-page>
</template> -->

<template>
    <ProFeaturePlaceholder title="NOTIFICATION" />
</template>

<script setup lang="ts">
import ProFeaturePlaceholder from 'src/components/ProFeaturePlaceholder.vue';
</script>