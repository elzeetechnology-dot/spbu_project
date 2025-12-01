// src/router/index.ts

import { createRouter, createWebHistory, createMemoryHistory, RouteLocationNormalized, NavigationGuardNext } from 'vue-router';
import { useLogin } from 'stores/useLogin'; // Pinia Store
import routes from './routes'; // Route definitions (routes.ts)
import { UserRole } from 'src/interface/Menu.interface'; // Import tipe UserRole

// --- 1. INISIALISASI ROUTER INSTANCE ---

const Router = createRouter({
    scrollBehavior: () => ({ left: 0, top: 0 }),
    routes: routes,
    history: process.env.SERVER 
        ? createMemoryHistory(process.env.VUE_ROUTER_BASE)
        : createWebHistory(process.env.VUE_ROUTER_BASE),
});


// --- 2. IMPLEMENTASI GLOBAL NAVIGATION GUARD ---

Router.beforeEach((
    to: RouteLocationNormalized,
    from: RouteLocationNormalized,
    next: NavigationGuardNext
) => {
    // Akses store Pinia
    const loginStore = useLogin();
    
    // Ambil Status Login dan Role dari store
    const userRole = loginStore.getRole() as UserRole | ''; // Cast ke tipe UserRole atau string kosong
    const isLoggedIn = !!loginStore.getToken(); 

    // --- Cek A: OTENTIKASI (Pemeriksaan Login) ---
    if (to.meta.requiresAuth && !isLoggedIn) {
        // Jika route terproteksi dan user belum login, redirect ke /login
        return next({ name: 'login' });
    }

    // --- Cek C: Cegah Akses Login Jika Sudah Login ---
    if (to.name === 'login' && isLoggedIn) {
        // Redirect ke halaman utama
        return next({ path: '/' });
    }
    
    // --- Cek B: OTORISASI (RBAC - Role-Based Access Control) ---
    // Pastikan roles di meta adalah array string
    const requiredRoles = to.meta.roles as UserRole[] | undefined; 
    
    if (requiredRoles && Array.isArray(requiredRoles) && requiredRoles.length > 0) { 
        
        // Cek apakah role user TIDAK ada di daftar peran yang diizinkan
        if (!userRole || !requiredRoles.includes(userRole)) {
            console.warn(`Akses Ditolak: User role '${userRole}' tidak diizinkan untuk ${to.path}`);
            
            // Redirect ke halaman 'Akses Ditolak' (asumsi nama route sudah benar)
            return next({ name: 'AksesDitolak' }); 
        }
    }
    
    // Lanjutkan navigasi jika semua cek lolos
    next();
});

// --- 3. EKSPOR INSTANCE ROUTER ---
export default Router;