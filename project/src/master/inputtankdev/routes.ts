import { RouteRecordRaw } from 'vue-router';

// Definisikan rute dalam array konstanta
export const routes: RouteRecordRaw[] = [
  {
    path: '/InputDeliveryOrder',
    name: 'InputDeliveryOrder', // HARUS SAMA DENGAN 'to' di menu.ts
    // Path komponen di folder pages/report/
    component: () => import('pages/beranda/inputTDpage.vue'), 
    meta: {
      title: 'Input-Tank-Delivery',
      requiresAuth: true,
      isSubmenu: true, 
      subtitle: 'Input Delivery Order', // Sesuai dengan menu.ts
      parent: 'Beranda',     
      roles: ['administrator', 'operator'],
    },
  },
];


