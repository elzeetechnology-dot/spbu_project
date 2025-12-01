// src/stores/types.ts

export interface TransactionRow {
    tanggal: string;
    shift: number;
    jenis: 'BBM' | 'Barang';
    product: string;
    totalLiterUnitJual: number; 
    hargaPerLiterUnit: number; 
    totalPenjualan: number;
    stokAkhir: number; 
    keuntungan: number; 
    modalKas?: number;
    hargaBeliBarang?: number;
}

export interface ReportFilter {
    // FIX: Menggunakan Array of number untuk menangani filter Shift tunggal dan 'Day'
    shift: number[]; 
    tanggalMulai: string;
    tanggalAkhir: string;
    jenisLaporan: 'Semua' | 'BBM' | 'Barang';
}