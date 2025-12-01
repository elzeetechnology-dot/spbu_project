import { RouteRecordRaw } from 'vue-router';

export const routes: RouteRecordRaw[] = [
  {
    path: '/DeliveryOrder',
    name: 'DeliveryOrder', 
    component: () => import('pages/report/DelivOrder.vue'), 
    meta: {
      title: 'Laporan Delivery Order',
      requiresAuth: true,
      isSubmenu: true, 
      subtitle: 'devorder', 
      parent: 'Report',     
      roles: ['administrator', 'supervisor', 'operator'], 
    },
  },
];
