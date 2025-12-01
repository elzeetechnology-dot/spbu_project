export const routes = [
  {
    path: '/TankDelivery',
    name: 'TankDelivery',
    component: () => import('pages/report/TankDev.vue'),
    meta: {
      title: 'Laporan Tank',
      requiresAuth: true,
      isSubmenu: true,
      subtitle: 'Tank',
      parent: 'Beranda',
      roles: ['administrator', 'supervisor'],
    },
  },
];
