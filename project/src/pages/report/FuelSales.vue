<script setup lang="ts">
import { ref, computed, onMounted } from 'vue';
import { useReportStore } from 'src/stores/useReportStore';
import type { TransactionRow } from 'src/stores/types'; 
import ReportFilter from '../ReportFilter.vue'; 
import ReportResult from '../ReportResult.vue'; 
import html2canvas from 'html2canvas'; 
import type { QTableColumn } from 'quasar'; 
import { date, useQuasar } from 'quasar';
import { useRouter } from 'vue-router';
import * as XLSX from 'xlsx';
import jsPDF from 'jspdf';
import autoTable from 'jspdf-autotable';

// ********* DEFINISI STATE DAN STORE *******
const router = useRouter();
const $q = useQuasar(); 
const reportStore = useReportStore();
const reportTableId = 'report-table-snapshot-target'; 
const isLoading = ref(false);
const isPrinting = ref(false);

// Format tanggal yang konsisten
const DATE_FORMAT = 'YYYY/MM/DD'; 

// *** STATE UNTUK FILTER (Default ke Tanggal Hari Ini) ***
const filterState = ref({
    shift: 1 as number | 'Day', 
    tanggalMulai: date.formatDate(Date.now(), DATE_FORMAT), 
    tanggalAkhir: date.formatDate(Date.now(), DATE_FORMAT), 
    jenisLaporan: 'Semua' as 'BBM' | 'Barang' | 'Semua',
});


// 1. AMBIL DATA DARI PINIA STORE
// 1. AMBIL DATA DARI PINIA STORE
const reportData = computed<TransactionRow[]>(() => {
    // Diasumsikan reportStore.getMappedRecords sudah berisi data yang difilter tanggal/shift dari backend.
    const allRecords = reportStore.getMappedRecords as TransactionRow[];
    const selectedJenis = filterState.value.jenisLaporan;

    let filteredRecords: TransactionRow[];
    if (selectedJenis === 'BBM') {
        filteredRecords = allRecords.filter(r => r.jenis === 'BBM');
    } else if (selectedJenis === 'Barang') {
        filteredRecords = allRecords.filter(r => r.jenis === 'Barang');
    } else {
        filteredRecords = allRecords;
    }

    // 🎯 PERBAIKAN: Tambahkan kunci unik komposit ke setiap baris
    // Kunci komposit: tanggal + shift + index (untuk memastikan keunikan)
    const recordsWithUniqueKey = filteredRecords.map((r, index) => ({
        ...r,
        // Properti uniqueKey akan menjadi row-key baru di QTable
        uniqueKey: `${r.tanggal}-${r.shift}-${r.product}-${index}`, 
    }));


    return recordsWithUniqueKey; // Mengembalikan data dengan uniqueKey
});


// 2. COMPUTED PROPERTIES UNTUK TOTAL FOOTER
const computedTotalLiterUnit = computed(() => {
    return reportData.value.reduce((sum: number, row: TransactionRow) => sum + row.totalLiterUnitJual, 0);
});

const computedTotalKeuntungan = computed(() => {
    return reportData.value.reduce((sum: number, row: TransactionRow) => sum + row.keuntungan, 0);
});


// 3. DEFINISI Q-TABLE COLUMNS
const columns = computed<QTableColumn<TransactionRow>[]>(() => {
    const selectedJenis = filterState.value.jenisLaporan;
    const isBarangFilter = selectedJenis === 'Barang';
    const isSemuaFilter = selectedJenis === 'Semua';

    let priceHeader = isBarangFilter ? 'Unit' : 'Liter';

    let stokAkhirLabel = 'Stok Akhir (Liter)';
    if (isBarangFilter) {
        stokAkhirLabel = 'Harga Beli (Rp)';
    } else if (isSemuaFilter) {
        stokAkhirLabel = 'Stok Akhir L / H. Beli';
    }

    let keuntunganLabel = 'Total Keuntungan (Rp)';
    if (isSemuaFilter) {
        keuntunganLabel = 'Total Keuntungan';
    }
    
    return [
        { name: 'tanggal', label: 'Tanggal', field: row => row.tanggal, align: 'left', sortable: true },
        { name: 'shift', label: 'Shift', field: row => row.shift, align: 'center', sortable: true },
        { name: 'product', label: 'Product', field: row => row.product, align: 'left', sortable: true },
        { name: 'jenis', label: 'Jenis', field: row => row.jenis, align: 'center', sortable: true },

        {
            name: 'stokAkhir',
            label: stokAkhirLabel,
            field: row => isBarangFilter ? row.hargaBeliBarang : row.stokAkhir,
            align: 'right',
        },

        {
            name: 'totalLiterUnitJual',
            label: `Total Jual (${isSemuaFilter ? 'L / Unit' : priceHeader})`,
            field: row => row.totalLiterUnitJual,
            align: 'right',
        },

        {
            name: 'hargaPerLiterUnit',
            label: `Harga Jual / ${priceHeader}`,
            field: row => row.hargaPerLiterUnit,
            align: 'right',
        },

        {
            name: 'totalPenjualan',
            label: 'Total Penjualan (Rp)',
            field: row => row.totalPenjualan,
            align: 'right',
        },

        {
            name: 'keuntungan',
            label: keuntunganLabel,
            field: row => row.keuntungan,
            align: 'right',
        },
    ];
});


// --- FUNGSI LOGIC ---

/**
 * 🎯 Handler yang memuat data terfilter dari backend.
 */
const handleFilterSubmit = async (filters: any) => {
    isLoading.value = true;

    // 1. Update State Lokal (untuk Computed Columns dan Total Footer)
    filterState.value = {
        shift: filters.shift,
        tanggalMulai: filters.dateStart,
        tanggalAkhir: filters.dateEnd,
        jenisLaporan: filters.jenisLaporan,
    };
    
    // 2. Persiapan Logika Filter Shift untuk Backend
    const selectedShift = filters.shift;
    // Jika 'Day' dipilih, kirim [1, 2, 3] ke backend. Jika angka, kirim [angka].
    const shiftsToSend: number[] = selectedShift === 'Day' ? [1, 2, 3] : [selectedShift];

    const storeFilters = {
        tanggalMulai: filters.dateStart,
        tanggalAkhir: filters.dateEnd,
        jenisLaporan: filters.jenisLaporan,
        shift: shiftsToSend, 
    };

    // 3. Memanggil Backend untuk mengisi Pinia Store
    try {
        await reportStore.fetchRecords(storeFilters);
    } catch (error) {
        $q.notify({
            type: 'negative',
            message: 'Gagal mengambil data laporan. Silakan coba lagi.',
        });
    }

    isLoading.value = false;
};

// 🎯 SOLUSI REFRESH: Memanggil filter dengan nilai default state saat mount
onMounted(async () => {
    // Panggil handler dengan nilai default saat komponen dimuat
    await handleFilterSubmit(filterState.value); 
});

// --- FUNGSI CETAK DAN EKSPOR ---

/**
 * 🎯 Implementasi Cetak Laporan (html2canvas)
 */
const onPreviewReport = async () => {
    if (reportData.value.length === 0) return $q.notify({ type: 'warning', message: 'Tidak ada data untuk dicetak.' });

    isPrinting.value = true;
    $q.loading.show({ message: 'Mempersiapkan preview cetak...' });

    const element = document.getElementById(reportTableId);

    if (!element) {
        isPrinting.value = false;
        $q.loading.hide();
        return $q.notify({ type: 'negative', message: 'Elemen tabel tidak ditemukan.' });
    }

    const options = {
        scale: 2, 
        useCORS: true,
        logging: false,
    };

    try {
        const canvas = await html2canvas(element, options);
        const imgData = canvas.toDataURL('image/png');

        const printWindow = window.open('', '_blank');
        if (printWindow) {
            printWindow.document.write('<html><head><title>Cetak Laporan</title>');
            printWindow.document.write('<style>');
            printWindow.document.write('@media print { @page { size: A4 landscape; margin: 10mm; } }'); // Fix for print size
            printWindow.document.write('body { margin: 0; padding: 0; }');
            printWindow.document.write('img { width: 100%; height: auto; display: block; }');
            printWindow.document.write('</style>');
            printWindow.document.write('</head><body>');
            printWindow.document.write('<img src="' + imgData + '" />');
            printWindow.document.write('</body></html>');
            printWindow.document.close();
            
            setTimeout(() => {
                printWindow.print();
            }, 500);
        }

    } catch (error) {
        $q.notify({ type: 'negative', message: 'Gagal membuat snapshot preview.' });
    } finally {
        isPrinting.value = false;
        $q.loading.hide();
    }
};

/**
 * 🎯 Implementasi Ekspor Data (PDF dan XLS) - TIDAK ADA PERUBAHAN
 */
const onExportData = async (format: 'pdf' | 'xls') => {
    // 1. Pengecekan Awal
    if (reportData.value.length === 0) {
        return $q.notify({ type: 'warning', message: 'Tidak ada data untuk diekspor.' });
    }

    $q.loading.show({ message: `Mempersiapkan file ${format.toUpperCase()}...` });

    try {
        const header = columns.value.map(col => col.label);
        
        // 2. Persiapan Body Data (Mapping dan Formatting)
        const body = reportData.value.map(row => 
            columns.value.map(col => {
                
                // Mendapatkan nilai (menggunakan field string atau accessor function)
                let val: any;
                if (typeof col.field === 'function') {
                    val = col.field(row); 
                } else {
                    val = row[col.field as keyof TransactionRow]; 
                }

                // Penggunaan Nullish Coalescing (`??`) di sini memastikan `val`
                // tidak pernah undefined/null saat digunakan dalam pemformatan
                const valueToFormat = val ?? 0; // Menggunakan 0 sebagai default jika val null/undefined
                
                // Logika Formatting Khusus
                if (col.name === 'totalLiterUnitJual') {
                    const isRowBarang = row.jenis === 'Barang';
                    const unit = isRowBarang ? 'UNIT' : 'L';
                    return (valueToFormat as number).toLocaleString('id-ID', { minimumFractionDigits: isRowBarang ? 0 : 2 }) + ` ${unit}`;
                }
                if (col.name === 'stokAkhir') {
                    const isRowBarang = row.jenis === 'Barang';
                    if (isRowBarang) return `Rp ${(valueToFormat as number).toLocaleString('id-ID')}`;
                    return (valueToFormat as number).toLocaleString('id-ID', { minimumFractionDigits: 2 }) + ` L`;
                }
                if (col.name === 'hargaPerLiterUnit' || col.name === 'totalPenjualan' || col.name === 'keuntungan') {
                    return `Rp ${(valueToFormat as number).toLocaleString('id-ID')}`;
                }
                
                // Default return (Nilai asli jika tidak ada formatting khusus)
                return val; 
            })
        );
        
        // 3. Persiapan Metadata dan Nama File (Solusi Error 'replace' sudah diimplementasikan)
        const tanggalMulai = filterState.value.tanggalMulai ?? ''; 
        const tanggalAkhir = filterState.value.tanggalAkhir ?? ''; 
        
        const dateRange = `${tanggalMulai} s/d ${tanggalAkhir}`;
        const shiftInfo = `Shift: ${filterState.value.shift}`;
        const jenisInfo = `Jenis Laporan: ${filterState.value.jenisLaporan}`;
        
        const filename = `Laporan_Transaksi_${filterState.value.jenisLaporan}_${tanggalMulai.replace(/\//g, '-')}_${tanggalAkhir.replace(/\//g, '-')}`;

        // Persiapan Total Footer
        const totalLiterUnit = computedTotalLiterUnit.value.toLocaleString('id-ID', { minimumFractionDigits: filterState.value.jenisLaporan === 'Barang' ? 0 : 2 });
        const unitLabel = filterState.value.jenisLaporan === 'Barang' ? 'UNIT' : (filterState.value.jenisLaporan === 'BBM' ? 'L' : '');
        const totalRowText = `TOTAL KESELURUHAN: ${totalLiterUnit} ${unitLabel}`;
        const totalProfitText = `TOTAL KEUNTUNGAN: Rp ${computedTotalKeuntungan.value.toLocaleString('id-ID')}`;
        const footerRow = ['', '', '', '', '', '', '', '', '', totalRowText, totalProfitText]; 

        // 4. Proses Ekspor File
        if (format === 'xls') {
            const ws = XLSX.utils.aoa_to_sheet([
                ['Laporan Transaksi'],
                [`Periode: ${dateRange}, ${shiftInfo}, ${jenisInfo}`],
                [],
                header,
                ...body,
                [],
                footerRow 
            ]);
            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, 'Laporan');
            XLSX.writeFile(wb, `${filename}.xlsx`);
        } 
        
        else if (format === 'pdf') {
            const doc = new jsPDF({
                orientation: 'landscape',
                unit: 'mm',
                format: 'a4'
            });

            doc.setFontSize(18);
            doc.text('Laporan Transaksi', 14, 15);
            doc.setFontSize(10);
            doc.text(`Periode: ${dateRange}, ${shiftInfo}, ${jenisInfo}`, 14, 22);

            autoTable(doc, {
                head: [header],
                body: body,
                startY: 28,
                styles: { fontSize: 8, cellPadding: 1.5 },
                headStyles: { fillColor: [52, 73, 94], halign: 'center' },
                foot: [footerRow],
                footStyles: { fillColor: [236, 240, 241], textColor: [0, 0, 0], fontSize: 9, fontStyle: 'bold' }
            });

            doc.save(`${filename}.pdf`);
        }

        $q.notify({ type: 'positive', message: `Data berhasil diekspor ke ${format.toUpperCase()}.` });
    } catch (error) {
        $q.notify({ type: 'negative', message: `Gagal mengekspor data ke ${format.toUpperCase()}. Lihat konsol untuk detail.` });
        console.error("Export Error:", error);
    } finally {
        $q.loading.hide();
    }
};
</script>

<template>
  <q-page class="py-6 ml-6 mr-8 bg-gray-50">

    <div class="flex justify-between items-center mb-6">
      <div class="text-2xl font-bold text-gray-800">Keuangan & Transaksi</div>

      <q-btn-dropdown
        v-if="reportData.length > 0 && !isPrinting"
        icon="print"
        label="Cetak Laporan"
        color="indigo-7"
        unelevated
        class="rounded-lg shadow-md no-print"
      >
        <q-list dense>
          <q-item clickable v-close-popup @click="onPreviewReport">
            <q-item-section avatar> <q-icon name="visibility" color="blue-8" /> </q-item-section>
            <q-item-section> Lihat Preview (Cetak) </q-item-section>
          </q-item>

          <q-separator />

          <q-item clickable v-close-popup @click="onExportData('xls')">
            <q-item-section avatar> <q-icon name="table_chart" color="green-8" /> </q-item-section>
            <q-item-section> Ekspor Data (XLS) </q-item-section>
          </q-item>

          <q-item clickable v-close-popup @click="onExportData('pdf')">
            <q-item-section avatar> <q-icon name="picture_as_pdf" color="red-8" /> </q-item-section>
            <q-item-section> Ekspor File PDF </q-item-section>
          </q-item>
        </q-list>
      </q-btn-dropdown>

      <q-btn v-if="isPrinting" flat color="blue-grey" icon="schedule" label="Mempersiapkan Snapshot Preview..." disable />
    </div>

    <ReportFilter @filter-submit="handleFilterSubmit" />

   <ReportResult
   title="Hasil Laporan"
   :rows="reportData"
   :loading="isLoading"
   :snapshot-id="reportTableId"
   :columns="columns"
   row-key-name="uniqueKey" />

    <q-card class="shadow-2 q-mt-md" v-if="!isLoading && reportData.length > 0">
        <q-card-section class="bg-blue-grey-1 text-weight-bold row justify-end">
            
            <div class="col-6 text-right q-pr-lg">
                TOTAL KESELURUHAN 
                <template v-if="filterState.jenisLaporan === 'BBM'">LITER</template>
                <template v-else-if="filterState.jenisLaporan === 'Barang'">UNIT</template>
                <template v-else>(LITER + UNIT)</template>:
            </div>

            <div class="col-3 text-right">
                {{ computedTotalLiterUnit.toLocaleString('id-ID', { minimumFractionDigits: filterState.jenisLaporan === 'Barang' ? 0 : 2 }) }}
                {{ filterState.jenisLaporan === 'Barang' ? 'UNIT' : (filterState.jenisLaporan === 'BBM' ? 'L' : '') }}
            </div>

            <div class="col-3 text-right text-green-8">
                TOTAL KEUNTUNGAN: Rp {{ computedTotalKeuntungan.toLocaleString('id-ID') }}
            </div>
        </q-card-section>
    </q-card>

  </q-page>
</template>