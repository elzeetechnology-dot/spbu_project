// src/stores/useTankDeliveryStore.ts

import { defineStore } from 'pinia';
import { api } from 'boot/axios';

// --- INTERFACES ---

// 🎯 INTERFACE TAMBAHAN: Untuk data tangki lengkap (Digunakan oleh fetchTanks)
export interface Tank {
    id: number;
    nama_tangki: string; // Properti yang dicari frontend di inputTDPage.vue
    fuel_type: string;
    capacity_liters: number;
    actual_stock: number;
    // ... properti lain yang dikembalikan oleh /api/tanks
}

// Interface untuk data pengiriman
export interface TankDelivery {
    id?: number
    tanggal: string;
    waktu: string;
    jenis_bbm: string;
    tipe_transaksi: 'masuk' | 'keluar';
    volume: number;
    tank_id: number;
    catatan?: string;
}

// Interface untuk data Monitor (Data yang lebih ringkas, digunakan oleh fetchMonitors)
export interface TankMonitor {
    id: number; 
    fuel_type: string;
    capacity_liters: number;
    actual_stock: number; 
}

export const useTankDeliveryStore = defineStore('tankDelivery', {
    state: () => ({
        // 🎯 KOREKSI: Menggunakan Tank[] untuk daftar tangki lengkap (nama_tangki, dll.)
        tanks: [] as Tank[], 
        deliveries: [] as TankDelivery[],
        monitors: [] as TankMonitor[], 
    }),

    actions: {
        async fetchTanks() {
            try {
                // Diasumsikan endpoint ini mengembalikan data tangki lengkap (termasuk nama_tangki)
                const res = await api.get('/tanks'); 
                // Menggunakan Tank[] sebagai tipe data
                this.tanks = res.data.data as Tank[]; 
            } catch (error) {
                console.error('fetchTanks error:', error);
            }
        },

        async addDelivery(delivery: TankDelivery) {
            try {
                const res = await api.post('/tank-delivery', delivery);
                return res.data;
            } catch (error) {
                console.error('addDelivery error:', error);
                throw error;
            }
        },
        
        async fetchDeliveries() {
            try {
                const res = await api.get('/deliveries'); 
                this.deliveries = res.data.data || res.data; 
            } catch (error) {
                console.error('fetchDeliveries error:', error);
            }
        },
        
        async fetchMonitors(): Promise<TankMonitor[]> {
            try {
                const res = await api.get('/monitors'); 
                const data = res.data.data || res.data;
                this.monitors = data;
                return data; 
            } catch (error) {
                console.error('fetchMonitors error:', error);
                return [];
            }
        },
        
        async updateStock(tankId: number, newStock: number) {
            try {
                const response = await api.put(`/tanks/${tankId}/stock`, {
                    actual_stock: newStock 
                });
                
                await this.fetchMonitors(); 
                
                return response.data;
            } catch (error) {
                console.error('API Error: Gagal update stok tangki.', error);
                throw error; 
            }
        },
    },
});