// src/stores/useAdjustmentStore.ts

import { defineStore } from 'pinia';
import { api } from 'boot/axios'; 

// --- INTERFACES ---
export interface ReportHeader {
    tanggal: string; noRef: string; departemen: string; proyek: string;
    dataGudang: string; deskripsi: string; status: 'DRAFT' | 'APPROVED' | 'REJECTED';
    dibuatOleh: string; dibuatTanggal: string;
}
// ProductRow Asli (hanya adjustment detail)
export interface AdjustmentProductRow {
    kode: string; nama: string; jumlah: number; satuan: string; 
    harga: number; subTotal: number; deskripsi: string;
}

// 💡 INTERFACE BARU: Untuk Rekonsiliasi (Oil Movement)
export interface ProductReconciliationRow extends AdjustmentProductRow {
    // Properti Oil Movement yang HARUS DIKIRIM OLEH BACKEND
    stokAwal: number; 
    penerimaan: number; // Penerimaan (Receipts)
    penjualan: number;  // Penjualan/Keluaran (Sales/Disbursement)
    stokFisik: number;  // Stok Akhir Hasil Pengukuran/Inspeksi Fisik
    // Selisih (Stok Tercatat - Stok Fisik) dihitung di frontend, 
    // tetapi API mungkin bisa mengirimnya juga, atau kita hitung:
    // selisih: number; 
}


export interface AdjustmentReport {
    header: ReportHeader;
    // 💡 Ganti tipe array detail menjadi Reconciliation Row
    details: ProductReconciliationRow[]; 
}

// --- STORE DEFINITION ---

export const useAdjustmentStore = defineStore('adjustment', {
    state: () => ({
        currentDetail: null as AdjustmentReport | null, // Ganti tipe state
    }),
    actions: {
        // Ganti tipe kembalian Promise
        async fetchAdjustmentDetail(noRef: string): Promise<AdjustmentReport> { 
            try {
                // PANGGILAN API NYATA KE LARAVEL
                // ASUMSI: API Laravel kini mengembalikan data Oil Movement
                const response = await api.get(`/adjustments/${noRef}`);
                
                const data = response.data.data;
                const report: AdjustmentReport = { 
                    header: data.header, 
                    // API harus mengembalikan data dalam format ProductReconciliationRow
                    details: data.details as ProductReconciliationRow[] 
                };
                
                this.currentDetail = report;
                return report;

            } catch (error) {
                console.error(`fetchAdjustmentDetail for ${noRef} error:`, error);
                throw new Error('Gagal memuat detail laporan dari API. Cek koneksi backend.'); 
            }
        },
    },
});