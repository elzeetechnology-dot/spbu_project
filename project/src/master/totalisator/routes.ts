import { RouteRecordRaw } from 'vue-router';

export const routes: RouteRecordRaw[] = [
  {
    path: '/laporan/Report-Totalisattor',
    name: 'Totalisattor', 
    component: () => import('pages/report/LaporanTotalisator.vue'), 
    meta: {
      title: 'Laporan Totalisattor',
      requiresAuth: true,
      isSubmenu: true, 
      subtitle: 'Laporan Totalisattor ', 
      parent: 'Report',     
      roles: ['administrator', 'supervisor'],
    },
  },
];


