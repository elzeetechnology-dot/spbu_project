import { defineStore } from 'pinia';
import { ref } from 'vue';
import { date } from 'quasar';

export interface DeliveryOrder {
    id: number;
    doNumber: string;
    fuelType: 'Pertalite' | 'Pertamax' | 'Solar';
    volumeLiters: number;
    deliveryDate: string;
    timeIn: string; // Waktu Tiba di SPBU
    timeVerified: string; // Waktu Diverifikasi (Selesai bongkar)
    status: 'Scheduled' | 'Delivered' | 'Verified';
    supplier: string;
}

const initialDOs: DeliveryOrder[] = [
    { 
        id: 1, 
        doNumber: 'DO-20251022-001', 
        fuelType: 'Pertalite', 
        volumeLiters: 16000, 
        deliveryDate: date.formatDate(new Date('2025/10/22'), 'YYYY/MM/DD'), 
        timeIn: '08:00',
        timeVerified: '09:30',
        status: 'Verified',
        supplier: 'Pertamina'
    },
    { 
        id: 2, 
        doNumber: 'DO-20251023-002', 
        fuelType: 'Solar', 
        volumeLiters: 8000, 
        deliveryDate: date.formatDate(date.addToDate(new Date('2025/10/23'), { days: 1 }), 'YYYY/MM/DD'), 
        timeIn: '09:00',
        timeVerified: '',
        status: 'Delivered', // Status awal saat dicatat
        supplier: 'Pertamina'
    }
];

export const useLogisticsStore = defineStore('logistics', () => {
    const deliveryOrders = ref(initialDOs as DeliveryOrder[]);

    // Tambahkan DO baru
    const addDO = (payload: Omit<DeliveryOrder, 'id' | 'status' | 'timeVerified'>) => {
        const newId = deliveryOrders.value.length > 0 ? Math.max(...deliveryOrders.value.map(d => d.id)) + 1 : 1;
        deliveryOrders.value.push({ id: newId, ...payload, timeVerified: '', status: 'Delivered' });
    };

    // Update status DO menjadi Verified
    const updateDOStatus = (id: number, newStatus: DeliveryOrder['status']) => {
        const index = deliveryOrders.value.findIndex(d => d.id === id);
        if (index !== -1) {
            deliveryOrders.value[index].status = newStatus;
            if (newStatus === 'Verified') {
                 deliveryOrders.value[index].timeVerified = date.formatDate(Date.now(), 'HH:mm');
            }
        }
    };

    return { deliveryOrders, addDO, updateDOStatus };
});