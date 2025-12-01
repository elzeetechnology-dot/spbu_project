import { MenuModel, SubMenuModel } from 'src/interface/Menu.interface';

export const menu: MenuModel[] = [
    {
        title: 'Beranda',
        icon: 'logo',
        active: false,
        isSubmenu: true,
        expansion: false,
        to: "/dashboard", // Path Absolut
        // 'supervisor' sudah ada di sini
        roles: ['administrator', 'supervisor', 'operator'],
    },
    {
        title: 'Report',
        icon: 'im-master',
        active: false,
        isSubmenu: true,
        expansion: false,
        to: "/report", // Path Absolut
        // 'supervisor' sudah ada di sini
        roles: ['administrator', 'supervisor'],
    },
    {
        title: 'Admin Area',
        icon: 'im-master',
        active: false,
        isSubmenu: true,
        expansion: false,
        to: "/admin-area", // Path Absolut
        // Tambahkan 'supervisor'
        roles: ['administrator', ],
    },
    {
        title: 'Pengaturan',
        icon: 'im-master',
        active: false,
        isSubmenu: true,
        expansion: false,
        to: "/settings", // Path Absolut
        // Tambahkan 'supervisor'
        roles: ['administrator',],
    },
];

export const subMenu: SubMenuModel[] = [
    // --- ADMIN AREA ---
    // Employee: HANYA administrator
    { subtitle: 'Employee', subactive: false, parent: 'Admin Area', to: '/employee', roles: ['administrator'] },
    // Product: HANYA administrator
    { subtitle: 'Product', subactive: false, parent: 'Admin Area', to: '/product', roles: ['administrator'] },

    // --- BERANDA ---
    { subtitle: 'Dashboard', subactive: false, parent: 'Beranda', to: '/dashboard', roles: ['administrator', 'supervisor', 'operator'] },
    // Absensi Pegawai: HANYA administrator, operator (supervisor dikecualikan)
    { subtitle: 'Absensi Pegawai', subactive: false, parent: 'Beranda', to: 'Pegawai', roles: ['administrator', 'operator'] },
    { subtitle: 'Input Delivery Order', subactive: false, parent: 'Beranda', to: '/InputDeliveryOrder', roles: ['administrator', 'supervisor', 'operator'] },
    { subtitle: 'Tank', subactive: false, parent: 'Beranda', to: '/TankDelivery', roles: ['administrator', 'supervisor'] },
    { subtitle: 'Input Report', subactive: false, parent: 'Beranda', to: '/InputReport', roles: ['administrator', 'supervisor', 'operator'] },

    // --- REPORT ---
    { subtitle: 'Delivery Order', subactive: false, parent: 'Report', to: '/DeliveryOrder', roles: ['administrator', 'supervisor'] },
    { subtitle: 'Keuangan & Transaksi', subactive: false, parent: 'Report', to: '/ReportFuelSales', roles: ['administrator', 'supervisor'] },
    { subtitle: 'Penyesuaian Laporan', subactive: false, parent: 'Report', to: '/PenyesuaianLaporan', roles: ['administrator', 'supervisor'] },
    // Aset: HANYA administrator
    { subtitle: 'Aset', subactive: false, parent: 'Report', to: '/asset', roles: ['administrator'] },
    // Riwayat & Audit Log: HANYA administrator
    { subtitle: 'Riwayat & Audit Log', subactive: false, parent: 'Report', to: '/AuditLog', roles: ['administrator'] },
    // Laporan & Analitik: HANYA administrator
    { subtitle: 'Laporan & Analitik', subactive: false, parent: 'Report', to: '/LaporanAnalitik', roles: ['administrator'] },

    // --- PENGATURAN ---
    // Notification: HANYA administrator
    { subtitle: 'Notification', subactive: false, parent: 'Pengaturan', to: '/Notif', roles: ['administrator'] },
];