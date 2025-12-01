/**
 * Role user yang diizinkan
 */
export type UserRole = 'administrator' | 'supervisor' | 'operator';

/**
 * @param {string} title - Title menu disamping
 * @param {string} icon - source icon untuk menu
 * @param {boolean} active - kondisi menunya sedang aktif / tidak
 * @param {boolean} isSubmenu - apakah punya sub menu / tidak
 * @param {boolean} expansion - ketika issubmenu true dan untuk membantu kondisi sub menu sedang aktif/ tidak
 * @param {UserRole[]} roles - daftar role yang boleh mengakses menu
 */
export interface MenuModel {
  title: string
  icon: string
  path?: string
  isSubmenu?: boolean
  roles?: UserRole[]
  active?: boolean
  expansion?: boolean
  to?: string;
}


/**
 * @param {string} subtitle
 * @param {boolean} subactive
 * @param {string} parent
 * @param {string} to
 * @param {UserRole[]} roles
 */
export interface SubMenuModel {
  subtitle: string;
  subactive: boolean;
  parent: string;
  to: string;
  children?: SubMenuModel[];
  roles?: UserRole[]; 
  // 👈 DITAMBAHKAN
}
