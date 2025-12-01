<!-- <script setup lang="ts">
import { ref, onMounted } from 'vue'; 
import { date, useQuasar } from 'quasar'; 

const $q = useQuasar();

// --- INTERFACES (Lokal) ---
interface Employee {
    id: number;
    name: string;
    shift: string;
    basicSalary: number;
    status: 'Clock-out' | 'Clock-in' | 'Absent'; 
    timeIn?: string;
}

interface AttendanceRecord { 
    id: number; 
    employeeName: string; 
    date: string; 
    timeIn: string; 
    timeOut: string; 
    status: string; 
}


// --- STATE SIMULASI ---
const showAddEmployeeDialog = ref(false);
const shiftOptions = ['Shift Pagi', 'Shift Siang', 'Shift Malam']; 

// Master Data Pegawai
const masterEmployees = ref<Employee[]>([
    { id: 101, name: 'Budi Operator', shift: 'Shift Pagi', basicSalary: 5000000, status: 'Absent' },
    { id: 102, name: 'Susi Operator', shift: 'Shift Siang', basicSalary: 4800000, status: 'Clock-in', timeIn: '14:55' },
    { id: 103, name: 'Adi Operator', shift: 'Shift Malam', basicSalary: 5200000, status: 'Absent' },
]);

// Riwayat Absensi (Log)
const attendanceLogs = ref<AttendanceRecord[]>([]);

const newEmployee = ref({
    name: '',
    shift: 'Shift Pagi',
    basicSalary: 0,
});

// --- METHODS ---

const handleClockAction = (employeeId: number, action: 'in' | 'out') => {
    const index = masterEmployees.value.findIndex(e => e.id === employeeId);
    if (index === -1) return;

    const employee = masterEmployees.value[index];
    const now = date.formatDate(Date.now(), 'HH:mm:ss');
    
    if (action === 'in') {
        employee.status = 'Clock-in';
        employee.timeIn = now;
        $q.notify({ message: `${employee.name} berhasil Clock-in pada ${now}.`, color: 'green-7' });
        
    } else if (action === 'out') {
        // Simpan log absensi saat Clock-out
        attendanceLogs.value.push({
            id: Date.now(), 
            employeeName: employee.name,
            date: date.formatDate(Date.now(), 'YYYY/MM/DD'),
            timeIn: employee.timeIn || 'N/A',
            timeOut: now,
            status: 'Hadir', 
        });

        employee.status = 'Absent'; 
        employee.timeIn = undefined;
        $q.notify({ message: `${employee.name} berhasil Clock-out pada ${now}.`, color: 'blue-7' });
    }
};

const saveNewEmployee = () => {
    if (!newEmployee.value.name || newEmployee.value.basicSalary <= 0) {
        return $q.notify({ message: 'Lengkapi data pegawai.', color: 'red-6' });
    }
    
    // Logika simpan Pegawai Baru
    const nextId = masterEmployees.value.length > 0 ? Math.max(...masterEmployees.value.map(e => e.id)) + 1 : 101;
    masterEmployees.value.push({
        id: nextId,
        name: newEmployee.value.name,
        shift: newEmployee.value.shift,
        basicSalary: newEmployee.value.basicSalary,
        status: 'Absent'
    });

    $q.notify({ message: `${newEmployee.value.name} berhasil ditambahkan.`, color: 'green' });
    showAddEmployeeDialog.value = false;
    newEmployee.value = { name: '', shift: 'Shift Pagi', basicSalary: 0 };
};

onMounted(() => {
    console.log('Halaman Pegawai & Absensi berhasil dimuat.');
});
</script>

<template>
    <q-page class="q-pa-md">
        <div class="flex justify-between items-center q-mb-md">
            <div class="text-h5 text-primary">Riwayat Pegawai & Absensi</div>
            
            <q-btn 
                icon="add" 
                color="primary" 
                round 
                @click="showAddEmployeeDialog = true"
            />
        </div>
        
        <q-list bordered separator class="q-mt-md">
            <q-item-label header class="text-weight-bold bg-grey-2">
                Daftar Pegawai Aktif (Clock-in/Clock-out)
            </q-item-label>

            <q-item v-for="employee in masterEmployees" :key="employee.id">
                <q-item-section avatar>
                    <q-icon name="person" color="primary" />
                </q-item-section>
                
                <q-item-section>
                    <q-item-label class="text-weight-bold">{{ employee.name }}</q-item-label>
                    <q-item-label caption>
                        Shift: {{ employee.shift }} | Status: 
                        <q-chip 
                            :color="employee.status === 'Clock-in' ? 'green' : 'red'" 
                            text-color="white" 
                            size="sm"
                        >
                            {{ employee.status }} {{ employee.timeIn ? `(${employee.timeIn})` : '' }}
                        </q-chip>
                    </q-item-label>
                </q-item-section>
                
                <q-item-section side>
                    <q-btn 
                        v-if="employee.status !== 'Clock-in'"
                        label="Clock-in"
                        icon="login"
                        color="green-7"
                        @click="handleClockAction(employee.id, 'in')"
                        dense
                    />
                    <q-btn 
                        v-else
                        label="Clock-out"
                        icon="logout"
                        color="red-7"
                        @click="handleClockAction(employee.id, 'out')"
                        dense
                    />
                </q-item-section>
            </q-item>
        </q-list>

        <div class="text-h6 q-mt-lg">Riwayat Absensi (Log)</div>
        <q-list bordered dense class="q-mt-sm">
            <q-item v-if="!attendanceLogs.length" dense>
                <q-item-section class="text-grey-7">Belum ada riwayat absensi yang tercatat.</q-item-section>
            </q-item>
            <q-item v-for="log in attendanceLogs" :key="log.id" dense>
                <q-item-section avatar>{{ log.employeeName }}</q-item-section>
                <q-item-section>{{ log.date }}</q-item-section>
                <q-item-section>{{ log.timeIn }} -> {{ log.timeOut }}</q-item-section>
                <q-item-section side><q-chip size="xs" color="blue" text-color="white">{{ log.status }}</q-chip></q-item-section>
            </q-item>
        </q-list>

        <q-dialog v-model="showAddEmployeeDialog">
            <q-card style="width: 300px">
                <q-card-section>
                    <div class="text-h6">Tambah Pegawai</div>
                </q-card-section>

                <q-card-section class="q-gutter-md">
                    <q-input v-model="newEmployee.name" label="Nama Pegawai" outlined dense />
                    <q-select v-model="newEmployee.shift" :options="shiftOptions" label="Shift" outlined dense />
                    <q-input v-model.number="newEmployee.basicSalary" label="Gaji Dasar (Rp)" type="number" outlined dense prefix="Rp" />
                </q-card-section>

                <q-card-actions align="right">
                    <q-btn flat label="Batal" color="grey" v-close-popup />
                    <q-btn label="Simpan" color="primary" @click="saveNewEmployee" />
                </q-card-actions>
            </q-card>
        </q-dialog>

    </q-page>
</template> -->
<template>
    <ProFeaturePlaceholder title="ABSENSI PEGAWAI" />
</template>

<script setup lang="ts">
import ProFeaturePlaceholder from 'src/components/ProFeaturePlaceholder.vue';
</script>