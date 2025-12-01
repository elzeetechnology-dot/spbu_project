import { RouteRecordRaw } from 'vue-router';

export const routes: RouteRecordRaw[] = [
  {
    path: '/asset',
    name: 'asset', 
    component: () => import('pages/report/AssetManagementPage.vue'), 
    meta: {
      title: 'Maintenance',
      requiresAuth: true,
      isSubmenu: true, 
      subtitle: 'Aset', 
      parent: 'Report',     
      roles: ['administrator', 'supervisor'],
    },
  },
];

