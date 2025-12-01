import { RouteRecordRaw } from 'vue-router';

export const routes: RouteRecordRaw[] = [
  {
    path: '/Notif',
    name: 'Notif', 
    component: () => import('pages/pengaturan/NotificationPage.vue'), 
    meta: {
      title: 'Notifikasi',
      requiresAuth: true,
      isSubmenu: true, 
      subtitle: 'Notification', 
      parent: 'Pengaturan',    
      roles: ['administrator'],  
    },
  },
];


