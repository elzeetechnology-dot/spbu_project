// src/stores/useDashboard.ts

import { defineStore } from 'pinia';
import { ref, computed } from 'vue';
import { api } from 'boot/axios'; // Pastikan ini diimpor dengan benar

// --- INTERFACES ---

export interface StockLevel {
    name: string;
    level: number;
    capacity: number;
    color: string;
}

export interface RecentTransaction {
    id: string;
    time: string;
    product: string;
    amount: number;
}

// Interface yang dibutuhkan oleh DashboardPage.vue (OUTPUT)
export interface TrendData {
    labels: string[];
    sales: number[]; // Total Penjualan
    profit: number[]; // Total Keuntungan
}

// Interface untuk data mentah yang DITERIMA dari API
interface ApiTrendItem {
    day: string;
    total_sales: number;
    total_profit: number;
}


export const useDashboardStore = defineStore('dashboard', () => {
    // --- STATE UTAMA (Mestinya diisi dari API, tapi disimulasikan agar tidak kosong) ---
    const totalRevenue = ref(55000000); 
    const totalTransactions = ref(1250);
    const dailyRevenueChange = ref(0.05);
    const dailyTransactionChange = ref(-0.02);
    const totalProfitTarget = ref(12000000);

    // --- STOK & INVENTARIS (Disimulasikan) ---
    const totalStockLiters = ref(58500);
    const stockLevels = ref<StockLevel[]>([
        { name: 'Pertalite', level: 25000, capacity: 35000, color: 'green-6' },
    ]);

    // --- TRANSAKSI TERBARU (Disimulasikan) ---
    const recentTransactions = ref<RecentTransaction[]>([
        { id: 'T000101', time: '10:30', product: 'Pertamax', amount: 650000 },
    ]);
    
    // --- GETTERS ---
    const revenueChange = computed(() => dailyRevenueChange.value * 100);
    const transactionChange = computed(() => dailyTransactionChange.value * 100);
    const stockPercent = computed(() => Math.round((totalStockLiters.value / 100000) * 100));

    // --- ACTIONS ---

    /**
     * Mengambil data trend penjualan dan keuntungan dari Backend.
     * Maps to: GET /api/dashboard/sales-trend
     */
    const fetchSalesTrend = async (): Promise<TrendData> => {
        try {
            // 🎯 PANGGILAN API NYATA UNTUK MENDAPATKAN DATA REAL
            const response = await api.get('/dashboard/sales-trend');
            
            // Asumsi: Backend mengembalikan array data mentah (misal: [{day: "Sen", total_sales: 10000000, ...}])
            const rawData: ApiTrendItem[] = response.data.data || response.data;
            
            // Transformasi data mentah ke format TrendData
            const labels = rawData.map(item => item.day);
            const sales = rawData.map(item => item.total_sales);
            const profit = rawData.map(item => item.total_profit);
            
            // Simulasikan delay untuk UI/UX
            await new Promise(resolve => setTimeout(resolve, 300)); 

            return { labels, sales, profit };

        } catch (error) {
            console.error('fetchSalesTrend error:', error);
            // Kembalikan data kosong yang aman jika API gagal
            return { labels: [], sales: [], profit: [] }; 
        }
    };
    
    // --- EXPORT ---
    return {
        totalRevenue, totalTransactions, totalStockLiters, totalProfitTarget,
        revenueChange, transactionChange, stockLevels, recentTransactions,
        stockPercent,
        fetchSalesTrend, 
    };
});