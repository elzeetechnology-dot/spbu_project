// src/master/dashboard/index.ts

// 1. Impor variabel 'routes' (yang merupakan nama ekspor yang benar)
import { routes } from './routes'; 
// export * from 'master/dashboard/useDashboard';
// export menu dll...

// 2. Export variabel rute ini dengan nama 'routes' agar modul master bisa menggunakannya
export { routes }; 
// ATAU: export const routes = routes; // Jika Anda perlu variabel lokal bernama 'routes'