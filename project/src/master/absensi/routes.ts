import { RouteRecordRaw } from 'vue-router';

// Definisikan rute dalam array konstanta
export const routes: RouteRecordRaw[] = [
  {
    path: '/beranda/AbsensiPegawai',
    name: 'Pegawai', // HARUS SAMA DENGAN 'to' di menu.ts
    // Path komponen di folder pages/report/
    component: () => import('pages/beranda/PegawaiPage.vue'), 
    meta: {
      requiresAuth: true,
            title: 'Absensi Pegawai',
            // Digunakan oleh Operator & dipantau Admin/Supervisor
            roles: ['administrator', 'supervisor', 'operator'], 
    },
  },
];
