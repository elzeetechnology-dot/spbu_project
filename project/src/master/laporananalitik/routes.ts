import { RouteRecordRaw } from 'vue-router';

// Definisikan rute dalam array konstanta
export const routes: RouteRecordRaw[] = [
  {
    path: '/LaporanAnalitik',
    name: 'LaporanAnalitik', // HARUS SAMA DENGAN 'to' di menu.ts
    // Path komponen di folder pages/report/
    component: () => import('pages/report/AnalitikPage.vue'), 
    meta: {
      title: 'Laporan&Analitik',
      requiresAuth: true,
      isSubmenu: true, 
      subtitle: 'Laporan & Analitik', // Sesuai dengan menu.ts
      parent: 'Report',   
      roles: ['administrator', 'supervisor'],   
    },
  },
];


