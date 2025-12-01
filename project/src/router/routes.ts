// src/router/routes.ts
import { RouteRecordRaw } from 'vue-router';

// ROUTES UTAMA
import { routes as home } from 'src/home/routes';
import { routes as masterRoutes } from 'src/master'; 
// masterRoutes SUDAH termasuk dashboard, employee, product, report-fuel-sales, dll

const routes: RouteRecordRaw[] = [
  {
    path: '/',
    component: () => import('layouts/MainLayout.vue'),
    redirect: { name: 'Home' },

    children: [
      ...home,
      ...masterRoutes,  // SUDAH TERMASUK report fuel sales

      {
        path: 'pegawai',
        name: 'PegawaiAbsensi',
        component: () => import('pages/beranda/PegawaiPage.vue'),
        meta: { 
          requiresAuth: true,
          roles: ['administrator', 'operator'],
        }
      },

      {
        path: 'stok/detail',   // FIX: TANPA SLASH DI DEPAN
        name: 'StockDetail',
        component: () => import('pages/beranda/StockDetail.vue'),
        meta: {
          requiresAuth: true,
          title: 'Detail Stok Tangki',
          roles: ['administrator', 'supervisor'],
        },
      },
      {
        // Path child route
         path: '/InputDeliveryOrder',
    name: 'InputDeliveryOrder',
        component: () => import('pages/beranda/inputTDpage.vue'), 
        meta: {
            requiresAuth: true,
            title: 'Input-Tank-Delivery',
            // *** KOREKSI INI PENTING! ***
            // Pastikan 'supervisor' ADA di sini untuk mengatasi "Akses Ditolak"
            roles: ['administrator', 'supervisor', 'operator'] 
        }
    },
      {
        // Path child route
         path: '/InputReport',
    name: 'InputReport',
        component: () => import('pages/report/InputLaporan.vue'), 
        meta: {
            requiresAuth: true,
            title: 'InputReportSales',
            // *** KOREKSI INI PENTING! ***
            // Pastikan 'supervisor' ADA di sini untuk mengatasi "Akses Ditolak"
            roles: ['administrator', 'supervisor', 'operator'] 
        }
    },
    
    ],

    meta: {
      requiresAuth: true,
    },
  },

  {
    path: '/login',
    name: 'login',
    component: () => import('pages/LoginPage.vue'),
    meta: { requiresAuth: false }
  },

  {
    path: '/akses-ditolak',
    name: 'AksesDitolak',
    component: () => import('pages/ErrorNotFound.vue'),
  },

  {
    path: '/:catchAll(.*)*',
    component: () => import('pages/ErrorNotFound.vue'),
  },
];

export default routes;
