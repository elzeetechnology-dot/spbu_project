import { RouteRecordRaw } from 'vue-router';

// Definisikan rute dalam array konstanta
export const routes: RouteRecordRaw[] = [
  {
    path: '/InputReport',
    name: 'InputReport', // HARUS SAMA DENGAN 'to' di menu.ts
    // Path komponen di folder pages/report/
    component: () => import('pages/report/InputLaporan.vue'), 
    meta: {
      title: 'InputReportSales',
      requiresAuth: true,
      isSubmenu: true, 
      subtitle: 'Input Report', // Sesuai dengan menu.ts
      parent: 'Beranda',     
      roles: ['administrator', 'operator'],
    },
  },
];


