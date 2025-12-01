import { RouteRecordRaw } from 'vue-router';
export const routes: RouteRecordRaw[] = [
  {
    path: '/dashboard',
    name: 'Dashboard',
    // Gunakan path ALIAS ke folder 'pages'
    component: () => import('pages/beranda/DashboardPage.vue'), 
    
    // Atau jika Anda ingin path yang lebih singkat dan aman:
    // component: () => import('pages/DashboardPage.vue'), // jika Anda meletakkan langsung di pages/
    
    meta: {
      requiresAuth: true,
            title: 'Beranda Utama',
            // Semua Role diizinkan
            roles: ['administrator', 'supervisor', 'operator'],
    },
  },
];