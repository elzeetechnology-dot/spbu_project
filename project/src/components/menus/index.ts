// src/components/menus/index.ts

export { default as MenuComp } from './MenuComp.vue';
export { default as SubMenuComp } from './SubMenuComp.vue';

import { ref } from 'vue';
import { MenuModel, SubMenuModel, UserRole } from 'src/models/menu';
import { menu as rawMenuMaster, subMenu as rawSubMenuMaster } from 'src/master';


/**
 * @description Daftar Role default yang akan diterapkan jika 'roles' tidak didefinisikan di modul sumber.
 * Ini memastikan Menu Filtering (RBAC) tidak gagal karena properti hilang.
 */
const DEFAULT_ROLES: UserRole[] = [
  'administrator',
  'supervisor',
  'operator'
];

// --- FUNGSI NORMALISASI ---

/** Normalisasi Menu Induk (MenuModel) */
const normalizeMenu = (item: any): MenuModel => {
  return {
    title: item.title,
    icon: item.icon,
    active: item.active ?? false,
    isSubmenu: item.isSubmenu ?? false,
    expansion: item.expansion ?? false,
    // 🚨 Memastikan 'roles' selalu ada (fallback ke DEFAULT_ROLES)
    roles: item.roles ?? DEFAULT_ROLES, 
    // Menggunakan 'to' opsional jika menu tunggal
    to: item.to, 
  };
};

/** Normalisasi SubMenu (SubMenuModel) - Rekursif untuk sub-submenu */
const normalizeSubMenu = (item: any): SubMenuModel => {
  return {
    subtitle: item.subtitle,
    subactive: item.subactive ?? false,
    parent: item.parent,
    to: item.to,
    // 🚨 Memastikan 'roles' selalu ada (fallback ke DEFAULT_ROLES)
    roles: item.roles ?? DEFAULT_ROLES,
    // Rekursif: Menormalisasi anak (sub-submenu)
    children: item.children?.map(normalizeSubMenu) ?? [] 
  };
};

// import { menu as menuParameterSetup, subMenu as subMenuParameterSetup } from 'src/parametersetup';
// import { menu as menuParameterSetupMobile, subMenu as subMenuParameterSetupMobile } from 'src/parametersetupMobile';
// import { menu as menuJourneyPlan, subMenu as subMenuJourneyPlan } from 'src/journeyplan';
// import { menu as menuSales, subMenu as subMenuSales } from 'src/sales';
// import { menu as menuAR, subMenu as subMenuAR } from 'src/accountreceivable';
// import { menu as menuPromotion, subMenu as subMenuOperation } from 'src/operation';
// import { menu as accountPayableMenu, subMenu as accountPayableSubMenu } from 'src/accountPayable/index';
// import { menu as menuInventory, subMenu as subMenuInventory } from 'src/inventory';
// import { menu as menuCashBank, subMenu as subMenuCashBank } from 'src/cashBank';
// import { menu as menuRetun, subMenu as subMenuReturn } from 'src/return';
// import { menu as menushipment, subMenu as subMenushipment } from 'src/shipment';
// import { menu as menuGamification, subMenu as subMenuGamification } from 'src/gamification';
// import { menu as menuManageTaxNumber, subMenu as subMenuManageTaxNumber } from 'src/manageTax';
// import { menu as menuManagePrice, subMenu as subMenuManagePrice } from 'src/price';


export const Menu = ref<MenuModel[]>([
  // ...menuParameterSetup,
  // ...menuParameterSetupMobile,
  ...rawMenuMaster.map(normalizeMenu),
  // ...menuManagePrice,
  // ...menuPromotion,
  // ...menuJourneyPlan,
  // ...menuSales,
  // ...menuAR,
  // ...menuInventory,
  // ...accountPayableMenu,
  // ...menuCashBank,
  // ...menuRetun,
  // ...menushipment,
  // ...menuGamification,
  // ...menuManageTaxNumber,
]);

export const SubMenu = ref<SubMenuModel[]>([
  // ...subMenuParameterSetup,
  // ...subMenuParameterSetupMobile,
   ...rawSubMenuMaster.map(normalizeSubMenu),
  // ...subMenuJourneyPlan,
  // ...subMenuSales,
  // ...subMenuAR,
  // ...subMenuInventory,
  // ...subMenuOperation,
  // ...accountPayableSubMenu,
  // ...subMenuCashBank,
  // ...subMenuReturn,
  // ...subMenushipment,
  // ...subMenuGamification,
  // ...subMenuManageTaxNumber,
  // ...subMenuManagePrice,
]);
