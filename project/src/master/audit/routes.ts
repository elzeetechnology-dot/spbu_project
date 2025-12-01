import { RouteRecordRaw } from 'vue-router';

// Definisikan rute dalam array konstanta
export const routes: RouteRecordRaw[] = [
  {
    path: '/AuditLog',
    name: 'AuditLog', // HARUS SAMA DENGAN 'to' di menu.ts
    // Path komponen di folder pages/report/
    component: () => import('pages/report/AuditLogPage.vue'), 
    meta: {
      title: 'Riwayat&Audit',
      requiresAuth: true,
      isSubmenu: true, 
      subtitle: 'Riwayat & Audit Log', // Sesuai dengan menu.ts
      parent: 'Report',     
      roles: ['administrator'],
    },
  },
];


