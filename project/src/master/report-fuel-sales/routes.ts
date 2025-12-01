export const routes = [
  {
    path: '/ReportFuelSales',
    name: 'ReportFuelSales',
    component: () => import('pages/report/FuelSales.vue'),
    meta: {
      title: 'Laporan Penjualan Shift',
      requiresAuth: true,
      isSubmenu: true,
      subtitle: 'Keuangan & Transaksi',
      parent: 'Report',
      roles: ['administrator', 'supervisor'],
    },
  },
];
