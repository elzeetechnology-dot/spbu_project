export const routes = [
  {
    path: '/PenyesuaianLaporan',
    name: 'PenyesuaianLaporan',
    component: () => import('pages/report/PenyesuaianBarang.vue'),
    meta: {
      title: 'Penyesuaian Laporan',
      requiresAuth: true,
      isSubmenu: true,
      subtitle: 'Penyesuaian Laporan',
      parent: 'Report',
      roles: ['administrator', 'supervisor'],
    },
  },
];
