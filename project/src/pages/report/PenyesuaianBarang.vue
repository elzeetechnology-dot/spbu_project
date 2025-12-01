<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'; 
import { useRouter, useRoute } from 'vue-router'; 
import type { QTableProps } from 'quasar'; 
import { useQuasar } from 'quasar';
import * as XLSX from 'xlsx';
import jsPDF from 'jspdf';
import autoTable from 'jspdf-autotable';
import { 
    useAdjustmentStore, 
    type ReportHeader, 
    type ProductReconciliationRow, 
    type AdjustmentReport 
} from 'src/stores/useAdjustmentStore'; 

const router = useRouter();
const route = useRoute(); 
const $q = useQuasar();
const adjustmentStore = useAdjustmentStore(); 

// --- STATE DATA REAL (REF) ---
const headerData = ref<ReportHeader | null>(null); 
const productDetail = ref<ProductReconciliationRow[]>([]);
const isLoading = ref(true); 
const isPrinting = ref(false);

// --- COMPUTED: TOTAL ---
const totalAdjustment = computed(() => {
    return reconciledData.value.reduce((sum: number, item: any) => sum + item.subTotal, 0); 
});

// --- HELPER FORMATTER & NAVIGATION ---
const formatRupiah = (number: number) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 2 }).format(number);
const formatUnit = (jumlah: number, satuan: string) => {
    // Memastikan angka yang diformat adalah abs (nilai mutlak) dan menghilangkan desimal jika nol
    const formatted = new Intl.NumberFormat('id-ID', { maximumFractionDigits: 2, minimumFractionDigits: 0 }).format(Math.abs(jumlah));
    return jumlah < 0 ? `-${formatted} ${satuan}` : `${formatted} ${satuan}`;
};
const goBack = () => router.go(-1);

const formatDate = (dateString: string | undefined): string => {
    if (!dateString) return 'N/A';
    try {
        // Menggunakan dateObj untuk memastikan format output benar
        const dateObj = new Date(dateString); 
        return new Intl.DateTimeFormat('id-ID', { year: 'numeric', month: '2-digit', day: '2-digit' }).format(dateObj);
    } catch (e) {
        return dateString ? dateString.substring(0, 10) : 'N/A';
    }
};

// 💡 COMPUTED: MENGHITUNG METRIK OIL MOVEMENT
const reconciledData = computed(() => {
    return productDetail.value.map(item => {
        // 1. Hitung Stok Tercatat (Book Stock)
        const stokTercatat = item.stokAwal + item.penerimaan - item.penjualan; 
        const stokFisik = item.stokFisik; 
        
        // 2. Hitung Selisih (Varian): Selisih = Stok Fisik - Stok Tercatat
        const selisihFinal = stokFisik - stokTercatat; 
        
        // 3. Hitung Nilai Adj. (Rp)
        const nilaiAdjFinal = round(selisihFinal * item.harga, 2); 
        
        // 4. Hitung Deskripsi
        const deskripsiFinal = (selisihFinal === 0) 
            ? 'Nihil' 
            : (selisihFinal < 0 ? 'Kekurangan Stok' : 'Kelebihan Stok');

        return {
            ...item,
            // 💡 PASTIKAN SEMUA KUNCI BARU DITIMPA (Override):
            stokTercatat: stokTercatat, // Nilai Book Stock
            selisih: selisihFinal, 
            subTotal: nilaiAdjFinal,       
            detail_description: deskripsiFinal, 
        };
    });
});
const round = (num: number, decimals: number) => {
    const power = Math.pow(10, decimals);
    return Math.round(num * power) / power;
};


// --- FUNGSI FETCH DATA REAL ---
const fetchReportData = async () => {
    const routeNoRef = route.params.noRef;
    
    // 💡 PERBAIKAN: Ganti fallback statis lama dengan noRef Hari Ini
    // Fallback ini akan digunakan jika tidak ada noRef di URL.
   const noRef: string = Array.isArray(routeNoRef) 
    ? routeNoRef[0] || 'ADJ-2025NovMon-D2' 
    : routeNoRef || 'ADJ-2025NovMon-D2';

    isLoading.value = true;
    try {
        const apiData: AdjustmentReport = await adjustmentStore.fetchAdjustmentDetail(noRef); 
        
        headerData.value = apiData.header;
        productDetail.value = apiData.details;
        
    } catch (e) {
        const errorMessage = (e as Error).message || 'Gagal memuat detail laporan. Cek koneksi API.';
        $q.notify({ type: 'negative', message: errorMessage });
        headerData.value = null;
        productDetail.value = [];
    } finally {
        isLoading.value = false;
    }
};

onMounted(fetchReportData); 

// --- EKSPOR & CETAK IMPLEMENTATION ---

const getPdfTableData = () => {
    const header = ['PRODUK', 'STOK AWAL', 'PENERIMAAN', 'PENJUALAN', 'STOK FISIK', 'SELISIH (VARIAN)', 'NILAI ADJ. (RP)'];
    const body = reconciledData.value.map((item: any) => [
        item.nama,
        formatUnit(item.stokAwal, item.satuan),
        formatUnit(item.penerimaan, item.satuan),
        formatUnit(item.penjualan, item.satuan),
        formatUnit(item.stokFisik, item.satuan),
        formatUnit(item.selisih, item.satuan), 
        formatRupiah(item.subTotal),
    ]);
    return { header, body };
}

const onPreviewReport = async () => {
    if (!headerData.value || reconciledData.value.length === 0) return $q.notify({ type: 'warning', message: 'Tidak ada data untuk dicetak.' });
    
    isPrinting.value = true;
    await new Promise(resolve => setTimeout(resolve, 100)); 
    window.print();
    isPrinting.value = false;
};

const onExportData = async (format: 'pdf' | 'xls') => {
    if (!headerData.value || reconciledData.value.length === 0) return $q.notify({ type: 'warning', message: 'Tidak ada data untuk diekspor.' });

    $q.loading.show({ message: `Mengekspor data ke ${format.toUpperCase()}...` });
    try {
        const fileName = `ADJ-${headerData.value.noRef}-${headerData.value.tanggal}`;

        if (format === 'xls') {
            const dataForXls = reconciledData.value.map((item: any) => ({
                'KODE PRODUK': item.kode,
                'NAMA PRODUK': item.nama,
                'STOK AWAL': item.stokAwal,
                'PENERIMAAN': item.penerimaan,
                'PENJUALAN': item.penjualan,
                'STOK TERCATAT (CALC)': item.stokTercatat,
                'STOK FISIK': item.stokFisik,
                'SATUAN': item.satuan,
                'SELISIH (VARIAN)': item.selisih,
                'HARGA SATUAN': item.harga,
                'NILAI ADJ. (RP)': item.subTotal,
                'DESKRIPSI': item.detail_description,
            }));
            const ws = XLSX.utils.json_to_sheet(dataForXls);
            XLSX.utils.sheet_add_aoa(ws, [
                ["", "", "", "", "", "", "", "", "", "TOTAL ADJUSTMENT:", totalAdjustment.value]
            ], { origin: -1 });

            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, "Reconciliation Details");
            XLSX.writeFile(wb, `${fileName}.xlsx`);
        } 
        else if (format === 'pdf') {
            const doc = new jsPDF('l', 'mm', 'a4'); 
            const tableData = getPdfTableData();
            let yOffset = 15;

            // Header Report
            doc.setFontSize(16);
            doc.text(`LAPORAN REKONSILIASI STOK (${headerData.value.deskripsi})`, 14, yOffset);
            yOffset += 5;
            doc.setFontSize(10);
            doc.text(`No. Ref: ${headerData.value.noRef} | Tanggal: ${formatDate(headerData.value.tanggal)} | Gudang: ${headerData.value.dataGudang}`, 14, yOffset);
            yOffset += 10;

            // Tabel Detail Produk
            autoTable(doc, {
                head: [tableData.header],
                body: tableData.body,
                startY: yOffset,
                styles: { fontSize: 8, cellPadding: 1, overflow: 'linebreak' },
                headStyles: { fillColor: [230, 230, 230], textColor: [0, 0, 0] },
                columnStyles: {
                    1: { halign: 'right' as const }, 
                    2: { halign: 'right' as const }, 
                    3: { halign: 'right' as const }, 
                    4: { halign: 'right' as const }, 
                    5: { halign: 'right' as const, fontStyle: 'bold' }, 
                    6: { halign: 'right' as const, fontStyle: 'bold' }, 
                },
            });
            
            // Footer / Total
            const finalY = (doc as any).lastAutoTable.finalY || 10;
            doc.setFontSize(10);
            doc.setFont('helvetica', 'bold'); 
            doc.text('TOTAL ADJUSTMENT:', 200, finalY + 5, { align: 'right' });
            doc.text(formatRupiah(totalAdjustment.value), 260, finalY + 5, { align: 'right' });
            
            doc.save(`${fileName}.pdf`);
        }
    } catch (e) {
        $q.notify({ type: 'negative', message: 'Gagal mengekspor data.' });
    } finally {
        $q.loading.hide();
    }
};

// --- Q-TABLE DEFINITION ---
const columns: QTableProps['columns'] = [
    { name: 'nama', label: 'PRODUK', field: 'nama', align: 'left' as const, style: 'width: 150px' },
    { name: 'stokAwal', label: 'STOK AWAL', field: 'stokAwal', align: 'right' as const },
    { name: 'penerimaan', label: 'PENERIMAAN', field: 'penerimaan', align: 'right' as const },
    { name: 'penjualan', label: 'PENJUALAN', field: 'penjualan', align: 'right' as const },
    { name: 'stokFisik', label: 'STOK FISIK', field: 'stokFisik', align: 'right' as const },
    { name: 'selisih', label: 'SELISIH (VARIAN)', field: (row: any) => row.selisih, align: 'right' as const },
    { name: 'subTotal', label: 'NILAI ADJ. (RP)', field: 'subTotal', align: 'right' as const, style: 'width: 150px' },
    { name: 'deskripsi', label: 'DESKRIPSI ADJ.', field: 'deskripsi', align: 'left' as const, style: 'width: 200px' },
];
</script>

<template>
  <q-page class="py-6 px-8 bg-gray-50 min-h-screen">

    <!-- Header -->
    <div class="flex justify-between items-center mb-6 no-print">
      <div class="text-xl font-semibold text-gray-700">Detail Laporan Penyesuaian</div>

      <div class="flex gap-3">
        <template v-if="headerData">
          <q-btn-dropdown
            icon="print"
            label="CETAK"
            color="indigo-7"
            unelevated
            class="rounded-lg"
            :disable="isPrinting"
          >
            <q-list dense>
              <q-item clickable v-close-popup @click="onPreviewReport">
                <q-item-section avatar>
                  <q-icon name="visibility" color="blue-8" />
                </q-item-section>
                <q-item-section>Lihat Preview</q-item-section>
              </q-item>

              <q-separator />

              <q-item clickable v-close-popup @click="onExportData('xls')">
                <q-item-section avatar>
                  <q-icon name="table_chart" color="green-8" />
                </q-item-section>
                <q-item-section>Ekspor Data (XLS)</q-item-section>
              </q-item>

              <q-item clickable v-close-popup @click="onExportData('pdf')">
                <q-item-section avatar>
                  <q-icon name="picture_as_pdf" color="red-8" />
                </q-item-section>
                <q-item-section>Ekspor File PDF</q-item-section>
              </q-item>
            </q-list>
          </q-btn-dropdown>
        </template>

        <q-btn
          icon="close"
          flat
          color="gray-600"
          class="rounded-lg"
          label="Tutup"
          @click="goBack"
        />
      </div>
    </div>

    <!-- Loading -->
    <div v-if="isLoading" class="text-center q-py-xl">
      <q-spinner-hourglass color="indigo-7" size="4em" />
      <p class="text-indigo-7 q-mt-md">Memuat data laporan...</p>
    </div>

    <!-- Data Not Found -->
    <div v-else-if="!headerData" class="text-center q-py-xl text-red-700">
      <p class="font-bold">⚠️ Data laporan tidak ditemukan untuk referensi ini.</p>
      <p class="text-sm text-gray-600 mt-2">Pastikan Nomor Referensi di URL sudah benar.</p>
    </div>

    <!-- Main Content -->
    <div v-else>
      <!-- Header Box -->
      <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden mb-8">
        <div
          class="p-4 text-white font-bold text-lg flex justify-between items-center"
          :class="headerData.status === 'APPROVED' ? 'bg-green-600' : 'bg-red-600'"
        >
          <div class="uppercase">LAPORAN REKONSILIASI STOK</div>
          <div>STATUS: {{ headerData.status }}</div>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-5 gap-y-4 gap-x-8 p-6">
          <div class="flex flex-col">
            <span class="text-xs text-gray-500 uppercase font-medium">Tanggal</span>
            <span class="font-medium text-gray-800">{{ formatDate(headerData.tanggal) }}</span>
          </div>

          <div class="flex flex-col">
            <span class="text-xs text-gray-500 uppercase font-medium">No. Ref</span>
            <span class="font-medium text-gray-800">{{ headerData.noRef }}</span>
          </div>

          <div class="flex flex-col">
            <span class="text-xs text-gray-500 uppercase font-medium">Departemen</span>
            <span class="font-medium text-gray-800">{{ headerData.departemen }}</span>
          </div>

          <div class="flex flex-col">
            <span class="text-xs text-gray-500 uppercase font-medium">Proyek</span>
            <span class="font-medium text-gray-800">{{ headerData.proyek }}</span>
          </div>

          <div class="flex flex-col">
            <span class="text-xs text-gray-500 uppercase font-medium">Data Gudang</span>
            <span class="font-medium text-gray-800">{{ headerData.dataGudang }}</span>
          </div>
        </div>
      </div>

      <!-- Table -->
      <div id="product-table-content">
        <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">

          <q-table
            :rows="reconciledData"
            :columns="columns"
            row-key="kode"
            flat
            hide-pagination
            :rows-per-page-options="[0]"
          >
            <template #body-cell-stokAwal="props">
              <q-td :props="props" class="font-mono text-right">
                {{ formatUnit(props.row.stokAwal, props.row.satuan) }}
              </q-td>
            </template>

            <template #body-cell-penerimaan="props">
              <q-td :props="props" class="font-mono text-right text-blue-800">
                {{ formatUnit(props.row.penerimaan, props.row.satuan) }}
              </q-td>
            </template>

            <template #body-cell-penjualan="props">
              <q-td :props="props" class="font-mono text-right text-red-800">
                {{ formatUnit(props.row.penjualan, props.row.satuan) }}
              </q-td>
            </template>

            <template #body-cell-stokFisik="props">
              <q-td :props="props" class="font-mono text-right font-bold">
                {{ formatUnit(props.row.stokFisik, props.row.satuan) }}
              </q-td>
            </template>

            <template #body-cell-selisih="props">
              <q-td
                :props="props"
                class="font-mono text-right font-bold"
                :class="props.row.selisih < 0 ? 'text-red-600' : 'text-green-600'"
              >
                {{ formatUnit(props.row.selisih, props.row.satuan) }}
              </q-td>
            </template>

            <template #body-cell-subTotal="props">
              <q-td
                :props="props"
                class="font-mono text-right font-extrabold"
                :class="props.row.subTotal < 0 ? 'text-red-600' : 'text-green-600'"
              >
                {{ formatRupiah(props.row.subTotal) }}
              </q-td>
            </template>

            <template #body-cell-harga="props">
              <q-td :props="props" class="text-right">
                {{ formatRupiah(props.row.harga) }}
              </q-td>
            </template>
            <template #body-cell-deskripsi="props">
    <q-td :props="props" class="font-mono text-right">
        {{ props.row.detail_description }}
    </q-td>
</template>

            <template #bottom-row>
              <q-tr class="bg-gray-50 text-gray-800">
                <q-td colspan="6" class="text-left py-4 border-t border-gray-300">
                  <div class="text-sm">TOTAL ADJUSTMENT:</div>
                </q-td>

                <q-td
                  key="totalAdjustmentResult"
                  class="text-right py-4 border-t border-gray-300 font-extrabold text-lg"
                  :class="totalAdjustment < 0 ? 'text-red-700' : 'text-green-700'"
                >
                  {{ formatRupiah(totalAdjustment) }}
                </q-td>

                <q-td />
              </q-tr>
            </template>

          </q-table>

          <!-- Footer -->
          <div class="p-6 text-sm text-gray-600">
            <div>
              Dibuat oleh:
              <span class="font-semibold text-indigo-700">{{ headerData.dibuatOleh }}</span>
            </div>
            <div>
              Dibuat tanggal:
              <span class="font-semibold">{{ formatDate(headerData.dibuatTanggal) }}</span>
            </div>
          </div>

        </div>
      </div>
    </div>
  </q-page>
</template>
