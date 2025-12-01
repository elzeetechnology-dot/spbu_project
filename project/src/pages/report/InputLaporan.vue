<script setup lang="ts">
import { ref, computed, watch } from 'vue';
import { useRouter } from 'vue-router';
import { date, useQuasar } from 'quasar';
import type { TransactionRow, ReportFilter } from 'src/stores/types'; 
import { useReportStore } from 'src/stores/useReportStore'; 

const router = useRouter();
const $q = useQuasar();
const reportStore = useReportStore(); 

// --- DEFINISI FORM DATA (Flat Structure) ---
interface FormData {
    tanggal: string;
    shift: number;
    jenis: 'BBM' | 'Barang';
    product: string;
    totalLiterUnitJual: number; // BBM: Stok Awal | Barang: Unit Terjual
    hargaPerLiterUnit: number; // Harga Jual
    stokAkhir: number; 
    modalKas: number;
    hargaBeliBarang: number; // Harga Beli
}

// Nilai default non-null
const DATE_FORMAT = 'YYYY/MM/DD';
const defaultFormData: FormData = {
    tanggal: date.formatDate(Date.now(), DATE_FORMAT), 
    shift: 1,
    jenis: 'BBM',
    product: 'Pertalite',
    totalLiterUnitJual: 8000, 
    hargaPerLiterUnit: 10000,
    stokAkhir: 0,
    modalKas: 0,
    hargaBeliBarang: 9700,
};

const form = ref<FormData>({ ...defaultFormData });

// --- OPTIONS & COMPUTED PROPERTIES ---
const productOptionsBBM = ['Pertalite', 'Pertamax', 'Dexlite', 'Solar', 'Pertamax Turbo'];
const shiftOptions = [1, 2, 3]; 

const isBBMMode = computed(() => form.value.jenis === 'BBM');

const detailBlockTitle = computed(() => {
    return isBBMMode.value ? 'Detail Penjualan BBM' : 'Detail Penjualan Barang'; 
});

// ✅ CALCULATED PROPERTIES
// Untuk BBM: Liter Terjual = Stok Awal - Stok Akhir
// Untuk Barang: Ini adalah unit terjual (langsung dari form.totalLiterUnitJual)
const calculatedTotalLiter = computed(() => {
    if (isBBMMode.value) {
        const literTerjual = form.value.totalLiterUnitJual - form.value.stokAkhir; 
        return Math.max(0, literTerjual);
    }
    // Jika Barang, totalLiterUnitJual adalah Unit Terjual
    return form.value.totalLiterUnitJual; 
});

// TOTAL PENJUALAN (Amount)
const calculatedTotalPenjualan = computed(() => {
    return calculatedTotalLiter.value * form.value.hargaPerLiterUnit;
});

// KEUNTUNGAN
const calculatedKeuntungan = computed(() => {
    const totalJual = calculatedTotalLiter.value;
    const hargaJual = form.value.hargaPerLiterUnit;
    const hargaBeli = form.value.hargaBeliBarang; 
    
    // Gunakan Math.round() untuk menghindari masalah floating point
    return Math.round(totalJual * (hargaJual - hargaBeli)); 
});


// --- WATCHERS ---
watch(() => form.value.jenis, (newJenis) => {
    // Reset form saat ganti jenis
    if (newJenis === 'Barang') {
        form.value.product = 'Air Mineral'; 
        form.value.totalLiterUnitJual = 10; // Unit Terjual (misal 10 unit)
        form.value.hargaBeliBarang = 2000;
        form.value.hargaPerLiterUnit = 4000; 
        form.value.stokAkhir = 0; // Stok Akhir tidak relevan/digunakan untuk Barang, set ke 0
        form.value.modalKas = 0;
    } else {
        form.value.product = 'Pertalite'; 
        form.value.totalLiterUnitJual = 8000; // Stok Awal
        form.value.stokAkhir = 0; // Stok Akhir
        form.value.hargaPerLiterUnit = 10000; 
        form.value.hargaBeliBarang = 9700;
        form.value.modalKas = 0;
    }
}, { immediate: true });


// --- ATURAN VALIDASI ---
const rules = {
    required: (val: any) => (val !== null && val !== '') || 'Wajib diisi',
    isNumber: (val: any) => !isNaN(parseFloat(val)) || 'Harus berupa angka',
    positive: (val: number) => (val >= 0) || 'Tidak boleh negatif',
    // Gunakan totalLiterUnitJual sebagai acuan Stok Awal (Hanya untuk BBM)
    maxStock: (val: number) => !isBBMMode.value || (val <= form.value.totalLiterUnitJual) || 'Stock Akhir tidak boleh melebihi Stock Awal',
};

// --- FUNGSI SUBMIT ---
const onSubmit = async () => {
    // Asumsi: form sudah divalidasi oleh QForm
    
    try {
        // 1. DEFINISIKAN PAYLOAD FINAL
        const payload: TransactionRow = {
            tanggal: form.value.tanggal, 
            shift: form.value.shift, 
            jenis: form.value.jenis,
            product: form.value.product,
            
            // Total Liter Terjual (BBM) atau Unit Terjual (Barang)
            totalLiterUnitJual: calculatedTotalLiter.value,
            
            hargaPerLiterUnit: form.value.hargaPerLiterUnit,
            
            // Computed values
            totalPenjualan: calculatedTotalPenjualan.value,
            keuntungan: calculatedKeuntungan.value,
            
            // Conditional values
            // Hanya simpan stok Akhir jika BBM, jika Barang, set ke 0
            stokAkhir: isBBMMode.value ? form.value.stokAkhir : 0, 
            modalKas: form.value.modalKas,
            hargaBeliBarang: form.value.hargaBeliBarang,
            
            // Tambahkan ID Unik jika diperlukan oleh QTable/Pinia Store, misalnya:
            // id: Date.now() 
        };
        
        // 2. Simpan Data (FIX SINKRONISASI)
        await reportStore.addRecord(payload);
        
        // 3. Refresh Laporan (untuk hari dan shift yang sama)
        const shiftsToSend: number[] = [payload.shift]; // Hanya shift yang baru diinput
        
        const todayFilter: ReportFilter = {
            shift: shiftsToSend, 
            jenisLaporan: 'Semua' as 'BBM' | 'Barang' | 'Semua', 
            tanggalMulai: payload.tanggal,
            tanggalAkhir: payload.tanggal,
        };
        
        // Asumsi: Pinia Store akan menggabungkan data baru dengan data lama yang sudah difetch
        await reportStore.fetchRecords(todayFilter); 
        
        $q.notify({
            message: `Data ${form.value.jenis} ${form.value.product} berhasil disimpan!`,
            color: 'green-6'
        });
        
        // Reset form setelah sukses (opsional)
        form.value = { ...defaultFormData };
        
    } catch (error) {
        const message = (error as Error).message || 'Terjadi kesalahan tidak terduga.';
        $q.notify({
            message: `Gagal menyimpan data: ${message}`,
            color: 'red-6'
        });
    }
};
</script>

<template>
<q-page class="py-6 px-8 bg-gray-50 min-h-screen">
    <div class="text-2xl font-bold text-gray-800 mb-6">INPUT DATA BBM & DATA BARANG</div>

    <div class="bg-white p-8 rounded-xl shadow-lg border border-gray-200">
        <div class="text-lg font-semibold text-indigo-700 mb-4">{{ detailBlockTitle }}</div>
        <div class="text-sm text-gray-600 mb-8">Masukkan Data Detail Sales</div>

        <q-form @submit.prevent="onSubmit" class="space-y-6"> <div class="grid grid-cols-1 md:grid-cols-3 gap-8 q-mb-lg"> 
                
                <div class="flex flex-col gap-1">
                    <label class="text-sm font-medium text-gray-600">Shift ke</label>
                    <q-select v-model.number="form.shift" :options="shiftOptions" outlined dense :rules="[rules.required]" />
                </div>

                <div class="flex flex-col gap-1">
                    <label class="text-sm font-medium text-gray-600">Jenis</label>
                    <q-select v-model="form.jenis" :options="['BBM', 'Barang']" outlined dense :rules="[rules.required]" />
                </div>
                
                <div class="flex flex-col gap-1">
                    <label class="text-sm font-medium text-gray-600">{{ isBBMMode ? 'Produk' : 'Nama Barang' }}</label>
                    
                    <q-select 
                        v-if="isBBMMode"
                        v-model="form.product" 
                        :options="productOptionsBBM" 
                        outlined dense :rules="[rules.required]" 
                        placeholder="Pilih Jenis Produk"
                    />
                    <q-input 
                        v-else
                        v-model="form.product"
                        outlined dense :rules="[rules.required]" 
                        placeholder="Masukkan Nama Barang"
                    />
                </div>
            </div>

            <q-separator class="q-my-md" />

            <div v-if="isBBMMode">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    
                    <div class="flex flex-col gap-1">
                        <label class="text-sm font-medium text-gray-600">Stock Awal (Liter)</label>
                        <q-input v-model.number="form.totalLiterUnitJual" type="number" outlined dense :rules="[rules.isNumber, rules.positive, rules.required]" />
                    </div>
                    
                    <div class="flex flex-col gap-1">
                        <label class="text-sm font-medium text-gray-600">Stock Akhir (Liter)</label>
                        <q-input v-model.number="form.stokAkhir" type="number" outlined dense :rules="[rules.isNumber, rules.positive, rules.maxStock, rules.required]" />
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 q-mt-md">
                    
                    <div class="flex flex-col gap-1">
                        <label class="text-sm font-medium text-gray-600">Harga Jual / Liter</label>
                        <q-input 
                            v-model.number="form.hargaPerLiterUnit" 
                            type="number" 
                            outlined dense 
                            prefix="Rp"
                            :rules="[rules.isNumber, rules.positive, rules.required]"
                        />
                    </div>
                    
                    <div class="flex flex-col gap-1">
                        <label class="text-sm font-medium text-gray-600">Harga Beli / Liter</label>
                        <q-input 
                            v-model.number="form.hargaBeliBarang" 
                            type="number" 
                            outlined dense 
                            prefix="Rp" 
                            :rules="[rules.isNumber, rules.positive, rules.required]" 
                        />
                    </div>

                    <div class="flex flex-col gap-1">
                        <label class="text-sm font-medium text-gray-600">Total Liter Terjual</label>
                        <q-input 
                            :model-value="calculatedTotalLiter.toLocaleString('id-ID', { minimumFractionDigits: 2 })" 
                            type="text" outlined dense disable suffix=" L" 
                        />
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 q-mt-md">
                    
                    <div class="flex flex-col gap-1">
                        <label class="text-sm font-medium text-gray-600">Amount Total Penjualan</label>
                        <q-input :model-value="calculatedTotalPenjualan.toLocaleString('id-ID')" type="text" outlined dense disable prefix="Rp" />
                    </div>

                    <div class="flex flex-col gap-1">
                        <label class="text-sm font-medium text-gray-600">TOTAL KEUNTUNGAN (Rp)</label>
                        <div class="p-2 rounded-lg border" :class="calculatedKeuntungan >= 0 ? 'bg-teal-50 border-teal-200' : 'bg-red-50 border-red-200'">
                            <span class="text-lg font-bold" :class="calculatedKeuntungan >= 0 ? 'text-green-600' : 'text-red-600'">
                                Rp {{ calculatedKeuntungan.toLocaleString('id-ID') }}
                            </span>
                        </div>
                    </div>
                </div>
            </div> 
            
            <div v-else>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 q-mt-md">
                    
                    <div class="flex flex-col gap-1">
                        <label class="text-sm font-medium text-gray-600">Harga Jual Barang / Unit</label>
                        <q-input 
                            v-model.number="form.hargaPerLiterUnit"
                            type="number" 
                            outlined dense 
                            prefix="Rp"
                            :rules="[rules.isNumber, rules.positive, rules.required]"
                        />
                    </div>
                    
                    <div class="flex flex-col gap-1">
                        <label class="text-sm font-medium text-gray-600">Harga Beli Barang / Unit</label>
                        <q-input 
                            v-model.number="form.hargaBeliBarang"
                            type="number" 
                            outlined dense 
                            prefix="Rp"
                            :rules="[rules.isNumber, rules.positive, rules.required]"
                        />
                    </div>

                    <div class="flex flex-col gap-1">
                        <label class="text-sm font-medium text-gray-600">Jumlah Unit Terjual</label>
                        <q-input 
                            v-model.number="form.totalLiterUnitJual" 
                            type="number" 
                            outlined dense 
                            :rules="[rules.isNumber, rules.positive, rules.required]"
                        />
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 q-mt-md">
                    
                    <div class="flex flex-col gap-1">
                        <label class="text-sm font-medium text-gray-600">TOTAL PENJUALAN</label>
                        <q-input
                            :model-value="calculatedTotalPenjualan.toLocaleString('id-ID')"
                            type="text"
                            outlined dense disable
                            prefix="Rp"
                        />
                    </div>

                    <div class="flex flex-col gap-1">
                        <label class="text-sm font-medium text-gray-600">TOTAL KEUNTUNGAN (Rp)</label>
                        <div class="p-2 rounded-lg border" :class="calculatedKeuntungan >= 0 ? 'bg-teal-50 border-teal-200' : 'bg-red-50 border-red-200'">
                            <span class="text-lg font-bold" :class="calculatedKeuntungan >= 0 ? 'text-green-600' : 'text-red-600'">
                                Rp {{calculatedKeuntungan.toLocaleString('id-ID')}}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 q-pt-md">
                
                <div class="flex flex-col gap-1">
    <label class="text-sm font-medium text-gray-600">Tanggal Bayar</label>
    <q-input v-model="form.tanggal" outlined dense readonly>
        <template v-slot:append>
            <q-icon name="calendar_today" class="cursor-pointer text-indigo-7">
                <q-popup-proxy ref="tanggalPopup" cover transition-show="scale" transition-hide="scale">
                    <q-card>
                        <q-card-section class="q-pa-none">
                            <q-date v-model="form.tanggal" mask="YYYY/MM/DD" color="indigo-7" minimal />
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
                
                <div class="flex justify-end items-end gap-3">
                    <q-btn label="Cancel" color="grey-5" text-color="grey-800" @click="router.go(-1)" unelevated class="rounded-lg" />
                    <q-btn label="Save" type="submit" color="indigo-7" unelevated class="rounded-lg" />
                </div>
            </div>

        </q-form>
    </div>
</q-page>
</template>