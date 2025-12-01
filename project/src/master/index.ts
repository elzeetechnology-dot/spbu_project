// src/master/index.ts

// ---- ROUTES (Named export 'routes') ----
import { routes as dashboardRoutes } from './dashboard/routes';
import { routes as employeeRoutes } from './employee/routes';
import { routes as productRoutes } from './product/routes';

import { routes as reportFuelSalesRoutes } from './report-fuel-sales/routes';

import { routes as penyesuaianBarangRoutes } from './penyesuaianbarang/routes';
import { routes as inputdataRoutes } from './inputdata/routes';
import { routes as tankdevRoutes } from './tankdev/routes';
import { routes as totalisatorRoutes } from './totalisator/routes';
import { routes as devorderRoutes } from './devorder/routes';
import { routes as absensiPegawaiRoutes } from './absensi/routes';
import { routes as auditLogRoutes } from './audit/routes';
import { routes as laporanAnalitikRoutes } from './laporananalitik/routes';
import { routes as notifikasiRoutes } from './notifikasi/routes';
import { routes as assetRoutes } from './Assset/routes';
import { routes as inputtdRoutes } from './inputtankdev/routes';

// ---- MENU ----
import { menu, subMenu } from './menu';

// ---- MERGE ALL ROUTES (AMAN) ----
export const routes = [
    ...(dashboardRoutes ?? []),
    ...(employeeRoutes ?? []),
    ...(productRoutes ?? []),
    ...(reportFuelSalesRoutes ?? []),
    ...(penyesuaianBarangRoutes ?? []),
    ...(inputdataRoutes ?? []),
    ...(tankdevRoutes ?? []),
    ...(totalisatorRoutes ?? []),
    ...(devorderRoutes ?? []),
    ...(absensiPegawaiRoutes ?? []),
    ...(auditLogRoutes ?? []),
    ...(laporanAnalitikRoutes ?? []),
    ...(notifikasiRoutes ?? []),
    ...(assetRoutes ?? []),
    ...(inputtdRoutes ?? []),
];

// ---- EXPORT MENU ----
export { menu, subMenu };
