<!-- <script setup lang="ts">
import { ref, computed, onMounted } from 'vue';
import { useQuasar, QTableColumn, date } from 'quasar';
// Asumsi: File interface ada di lokasi ini
import { Asset, ServiceRecord, SparePart } from 'src/interface/AssetInterfaces'; 

const $q = useQuasar();

// --- STATE NAVIGASI TAB & PENCARIAN ---
const currentTab = ref('assets'); // <--- DIBUTUHKAN UNTUK Q-TAB-PANELS
const assetSearchQuery = ref('');  // <--- DIBUTUHKAN UNTUK Q-INPUT SEARCH
const showServiceDialog = ref(false);
const showPartDialog = ref(false);
const showAddAssetDialog = ref(false); 
const showEditPartDialog = ref(false);

const currentAsset = ref<Asset | null>(null);
const currentPart = ref<SparePart | null>(null);

// --- MASTER DATA ASET (Simulasi) ---
const assets = ref<Asset[]>([
    { id: 1, name: 'Genset 1', assetType: 'Genset', lastService: '2025/08/15', nextService: '2025/11/15', status: 'Aktif' },
    { id: 2, name: 'Pompa 1', assetType: 'Pompa', lastService: '2025/09/01', nextService: '2025/12/01', status: 'Aktif' },
    { id: 3, name: 'Pompa 2', assetType: 'Pompa', lastService: '2025/08/20', nextService: '2025/11/20', status: 'Maintenance' },
]);

// --- INVENTARIS SUKU CADANG (Simulasi) ---
const spareParts = ref<SparePart[]>([
    { id: 101, name: 'Filter Pompa', assetType: 'Pompa', stock: 10, unitPrice: 850000 },
    { id: 102, name: 'Oli Genset', assetType: 'Genset', stock: 5, unitPrice: 150000 },
    { id: 103, name: 'Seal Tangki', assetType: 'Tangki', stock: 2, unitPrice: 50000 },
]);

// --- DIALOGS & FORMS STATE ---
const newServiceRecord = ref({
    description: '', cost: 0, partsUsed: '',
    nextServiceDate: date.formatDate(date.addToDate(Date.now(), { months: 3 }), 'YYYY/MM/DD'),
});

const newSparePart = ref({
    name: '',
    assetType: 'Pompa' as 'Pompa' | 'Tangki' | 'Genset',
    stock: 0,
    unitPrice: 0,
});

const newAsset = ref({ name: '', assetType: 'Pompa' as 'Pompa' | 'Tangki' | 'Genset', status: 'Aktif' as 'Operational' | 'Maintenance' | 'Aktif' });
const tempPartStock = ref(0);


// --- KOLOM TABEL ---

const assetColumns: QTableColumn<Asset>[] = [
    { name: 'name', label: 'Aset', field: 'name', align: 'left' },
    { name: 'assetType', label: 'Jenis', field: 'assetType', align: 'center' },
    { name: 'lastService', label: 'Servis Terakhir', field: 'lastService', align: 'center' },
    { name: 'nextService', label: 'Servis Berikutnya', field: 'nextService', align: 'center' },
    { name: 'status', label: 'Status', field: 'status', align: 'center' },
    { name: 'actions', label: 'Aksi', field: undefined as any, align: 'center' },
];

const partsColumns: QTableColumn<SparePart>[] = [
    { name: 'name', label: 'Suku Cadang', field: 'name', align: 'left' },
    { name: 'assetType', label: 'Digunakan Untuk', field: 'assetType', align: 'center' },
    { 
        name: 'stock', 
        label: 'Stok Saat Ini', 
        field: 'stock', 
        align: 'right',
        format: val => `${val} Unit`
    },
    { 
        name: 'unitPrice', 
        label: 'Harga Satuan', 
        field: 'unitPrice', 
        align: 'right',
        format: val => `Rp ${val.toLocaleString('id-ID')}`
    },
    { name: 'actions', label: 'Aksi', field: undefined as any, align: 'center' },
];


// --- METHODS ---

// --- ASET METHODS ---
const openServiceLog = (asset: Asset) => {
    currentAsset.value = asset;
    showServiceDialog.value = true;
    newServiceRecord.value = {
        description: '', cost: 0, partsUsed: '',
        nextServiceDate: asset.nextService 
    };
};

const saveServiceRecord = () => {
    if (!currentAsset.value || newServiceRecord.value.cost <= 0) {
        return $q.notify({ message: 'Lengkapi data perbaikan.', color: 'red' });
    }
    
    const asset = assets.value.find(a => a.id === currentAsset.value!.id);
    if (asset) {
        asset.lastService = date.formatDate(Date.now(), 'YYYY/MM/DD');
        asset.nextService = newServiceRecord.value.nextServiceDate;
        asset.status = 'Operational' as 'Aktif'; 
    }
    
    $q.notify({ message: `Perbaikan ${currentAsset.value.name} dicatat.`, color: 'green' });
    showServiceDialog.value = false;
};

const saveNewAsset = () => {
    const nextId = assets.value.length > 0 ? Math.max(...assets.value.map(a => a.id)) + 1 : 1;
    assets.value.push({ 
        id: nextId, 
        name: newAsset.value.name, 
        assetType: newAsset.value.assetType,
        status: newAsset.value.status,
        lastService: date.formatDate(Date.now(), 'YYYY/MM/DD'),
        nextService: date.formatDate(date.addToDate(Date.now(), { months: 3 }), 'YYYY/MM/DD'),
    });

    $q.notify({ message: `Aset ${newAsset.value.name} ditambahkan.`, color: 'blue' });
    showAddAssetDialog.value = false;
    newAsset.value = { name: '', assetType: 'Pompa', status: 'Aktif' };
};

// --- PARTS METHODS ---
const saveNewSparePart = () => {
    const nextId = spareParts.value.length > 0 ? Math.max(...spareParts.value.map(p => p.id)) + 1 : 101;
    spareParts.value.push({ id: nextId, ...newSparePart.value });
    
    $q.notify({ message: `${newSparePart.value.name} berhasil ditambahkan ke inventaris.`, color: 'green' });
    showPartDialog.value = false;
    newSparePart.value = { name: '', assetType: 'Pompa', stock: 0, unitPrice: 0 };
};

const openEditPart = (part: SparePart) => {
    currentPart.value = part;
    tempPartStock.value = part.stock;
    showEditPartDialog.value = true;
};

const saveEditedPartStock = () => {
    if (currentPart.value) {
        currentPart.value.stock = tempPartStock.value;
        $q.notify({ message: `Stok ${currentPart.value.name} diperbarui.`, color: 'green' });
    }
    showEditPartDialog.value = false;
};


onMounted(() => {
    // Pemuatan data awal (opsional)
});
</script>

<template>
  <q-page class="q-pa-md">
    <div class="text-h4 q-mb-md">Pemeliharaan & Manajemen Aset</div>
    
    <q-card flat bordered>
        <q-tabs
            v-model="currentTab"
            dense
            class="text-grey-7"
            active-color="primary"
            indicator-color="primary"
            align="left"
            narrow-indicator
        >
            <q-tab name="assets" label="Aset Utama (Pompa, Tangki, Genset)" icon="construction" />
            <q-tab name="parts" label="Manajemen Suku Cadang / Spare Part" icon="settings_suggest" />
        </q-tabs>

        <q-separator />

        <q-tab-panels v-model="currentTab" animated>
            
            <q-tab-panel name="assets">
                <div class="flex justify-between q-mb-md">
                    <q-input v-model="assetSearchQuery" outlined dense placeholder="Cari aset..." class="col-6"/>
                    <q-btn label="Tambah Aset Baru" icon="add" color="blue-7" @click="showAddAssetDialog = true" />
                </div>
                <q-table
                    title="Daftar Aset & Jadwal Servis"
                    :rows="assets"
                    :columns="assetColumns"
                    row-key="id"
                >
                    <template v-slot:body-cell-status="props">
                        <q-td :props="props">
                            <q-chip :color="props.row.status === 'Aktif' ? 'green' : 'red'" text-color="white" size="sm">
                                {{ props.row.status }}
                            </q-chip>
                        </q-td>
                    </template>
                    <template v-slot:body-cell-actions="props">
                        <q-td :props="props">
                            <q-btn 
                                label="Catat Servis" 
                                size="sm" 
                                color="orange-8" 
                                @click="openServiceLog(props.row)"
                            />
                        </q-td>
                    </template>
                </q-table>
            </q-tab-panel>

            <q-tab-panel name="parts">
                <div class="flex justify-between q-mb-md">
                    <q-input v-model="assetSearchQuery" outlined dense placeholder="Cari suku cadang..." class="col-6"/>
                    <q-btn label="Tambah Suku Cadang" icon="add" color="green-7" @click="showPartDialog = true" />
                </div>
                <q-table
                    title="Inventaris Suku Cadang"
                    :rows="spareParts"
                    :columns="partsColumns"
                    row-key="id"
                >
                    <template v-slot:body-cell-stock="props">
                        <q-td :props="props">
                            <q-chip :color="props.row.stock < 5 ? 'red' : 'green'" text-color="white" size="sm">
                                {{ props.row.stock }} Unit
                            </q-chip>
                        </q-td>
                    </template>
                    <template v-slot:body-cell-actions="props">
                        <q-td :props="props">
                            <q-btn flat icon="edit" size="sm" color="blue" dense @click="openEditPart(props.row)" />
                            <q-btn flat icon="delete" size="sm" color="red" dense disabled />
                        </q-td>
                    </template>
                </q-table>
            </q-tab-panel>

        </q-tab-panels>
    </q-card>

    <q-dialog v-model="showServiceDialog">
        <q-card style="min-width: 450px">
            <q-card-section>
                <div class="text-h6">Catat Perbaikan & Biaya ({{ currentAsset?.name }})</div>
            </q-card-section>
            
            <q-form @submit="saveServiceRecord">
                <q-card-section class="q-gutter-md">
                    <q-input v-model="newServiceRecord.description" label="Deskripsi Perbaikan" type="textarea" outlined dense required />
                    
                    <q-input v-model.number="newServiceRecord.cost" label="Total Biaya Servis (Rp)" type="number" outlined dense required prefix="Rp" />
                    
                    <q-input v-model="newServiceRecord.partsUsed" label="Suku Cadang Dipakai (Cth: 1x Nozzle)" outlined dense />

                    <q-input v-model="newServiceRecord.nextServiceDate" label="Jadwal Servis Berikutnya" outlined dense readonly>
                        <template v-slot:append>
                            <q-icon name="calendar_today" class="cursor-pointer">
                                <q-popup-proxy><q-date v-model="newServiceRecord.nextServiceDate" minimal mask="YYYY/MM/DD" /></q-popup-proxy>
                            </q-icon>
                        </template>
                    </q-input>

                </q-card-section>

                <q-card-actions align="right">
                    <q-btn flat label="Batal" v-close-popup />
                    <q-btn label="Simpan Catatan" type="submit" color="primary" />
                </q-card-actions>
            </q-form>
        </q-card>
    </q-dialog>

    <q-dialog v-model="showAddAssetDialog">
        <q-card style="min-width: 350px">
            <q-card-section>
                <div class="text-h6">Tambah Aset Baru</div>
            </q-card-section>
            <q-form @submit="saveNewAsset">
                <q-card-section class="q-gutter-md">
                    <q-input v-model="newAsset.name" label="Nama Aset (Cth: Genset A)" outlined dense required />
                    <q-select v-model="newAsset.assetType" :options="['Pompa', 'Tangki', 'Genset']" label="Jenis Aset" outlined dense required />
                    <q-select v-model="newAsset.status" :options="['Aktif', 'Maintenance']" label="Status Awal" outlined dense required />
                </q-card-section>
                <q-card-actions align="right">
                    <q-btn flat label="Batal" v-close-popup />
                    <q-btn label="Simpan" type="submit" color="primary" />
                </q-card-actions>
            </q-form>
        </q-card>
    </q-dialog>

    <q-dialog v-model="showPartDialog">
        <q-card style="min-width: 350px">
            <q-card-section>
                <div class="text-h6">Tambah Suku Cadang Baru</div>
            </q-card-section>
            
            <q-form @submit="saveNewSparePart">
                <q-card-section class="q-gutter-md">
                    <q-input v-model="newSparePart.name" label="Nama Suku Cadang" outlined dense required />
                    <q-select v-model="newSparePart.assetType" :options="['Pompa', 'Tangki', 'Genset']" label="Digunakan untuk" outlined dense required />
                    <q-input v-model.number="newSparePart.stock" label="Stok Awal" type="number" outlined dense required />
                    <q-input v-model.number="newSparePart.unitPrice" label="Harga Satuan (Rp)" type="number" outlined dense prefix="Rp" />
                </q-card-section>

                <q-card-actions align="right">
                    <q-btn flat label="Batal" v-close-popup />
                    <q-btn label="Simpan" type="submit" color="primary" />
                </q-card-actions>
            </q-form>
        </q-card>
    </q-dialog>

    <q-dialog v-model="showEditPartDialog">
        <q-card style="min-width: 300px">
            <q-card-section>
                <div class="text-h6">Edit Stok {{ currentPart?.name }}</div>
            </q-card-section>
            <q-card-section>
                <q-input v-model.number="tempPartStock" label="Stok Saat Ini" type="number" outlined dense required />
            </q-card-section>
            <q-card-actions align="right">
                <q-btn flat label="Batal" v-close-popup />
                <q-btn label="Simpan" color="primary" @click="saveEditedPartStock" />
            </q-card-actions>
        </q-card>
    </q-dialog>

  </q-page>
</template> -->

<template>
    <ProFeaturePlaceholder title="ASET" />
</template>

<script setup lang="ts">
import ProFeaturePlaceholder from 'src/components/ProFeaturePlaceholder.vue';
</script>