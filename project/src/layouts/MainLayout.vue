<script setup lang="ts">
import { ref, defineAsyncComponent, watch, onMounted, computed } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { getImage } from 'methods/general';
import { api } from 'boot/axios';
import AppButton from 'src/components/AppButton.vue';

// Stores & Auth
import { useLogin } from 'stores/useLogin';

// Menu models & master data
import { MenuModel, SubMenuModel, UserRole } from 'src/interface/Menu.interface';
import { menu as menuMaster, subMenu as subMenuMaster } from 'src/master/menu';

// -------------------------
// State Menu
// -------------------------
const menusState = ref<MenuModel[]>(menuMaster);
const subMenusState = ref<SubMenuModel[]>(subMenuMaster);

// -------------------------
// Components
// -------------------------
const SubMenuComp = defineAsyncComponent(() =>
  import('src/components/menus/SubMenuComp.vue')
);
const MenuComp = defineAsyncComponent(() =>
  import('src/components/menus/MenuComp.vue')
);

// -------------------------
// Router & Auth
// -------------------------
const router = useRouter();
const route = useRoute();
const loginStore = useLogin();
const { deleteUser, getFullname, getRole } = loginStore;

// -------------------------
// Role Based Access Control
// -------------------------
const userRole = computed(() => (getRole()?.toLowerCase() || "") as UserRole | "");
const isAuthenticated = computed(() => !!loginStore.getToken());

const isRoleAllowed = (allowed?: UserRole[]) => {
  if (!isAuthenticated.value) return false;
  if (!allowed?.length) return true;
  return allowed.map(r => r.toLowerCase()).includes(userRole.value);
};

// Filtered menus
const filteredMenus = computed(() =>
  menusState.value.filter(m => isRoleAllowed(m.roles))
);
const filteredSubMenus = computed(() =>
  subMenusState.value.filter(s => isRoleAllowed(s.roles))
);

// -------------------------
// Logout
// -------------------------
const clickLogout = async () => {
  try {
    const token = loginStore.getToken();
    if (token) await api.post('/logout');
  } catch (e) {
    console.warn("Logout gagal atau token expired, lanjutkan logout lokal.");
  } finally {
    await loginStore.deleteUser();
    router.push({ name: 'login' });
  }
};

// -------------------------
// Drawer Logic
// -------------------------
const drawerOpen = ref(true);      // <--- untuk FULL hide sidebar
const miniMode = ref(false);       // <--- untuk mini mode (icon-only)

// -------------------------
// Active & Expansion Logic
// -------------------------
const changeActiveStateMenu = () => {
  const meta = route.meta;

  if (meta.isSubmenu) {
    subMenusState.value = subMenusState.value.map(sub => ({
      ...sub,
      subactive: sub.subtitle === meta.subtitle && sub.parent === meta.parent
    }));

    menusState.value = menusState.value.map(menu => ({
      ...menu,
      active: menu.title === meta.parent,
      expansion: menu.title === meta.parent
    }));

  } else {
    menusState.value = menusState.value.map(menu => ({
      ...menu,
      active: menu.title === meta.title,
      expansion: false
    }));

    subMenusState.value = subMenusState.value.map(sub => ({
      ...sub,
      subactive: false
    }));
  }
};

watch(() => route.fullPath, () => changeActiveStateMenu());
onMounted(() => changeActiveStateMenu());

// -------------------------
// Logo
// -------------------------
const getLogoImage = () =>
  getImage(`sidebar/${miniMode.value ? "logo" : "logo-name"}.svg`);
</script>


<template>
  <q-layout view="lHh Lpr lFf">

    <!-- HEADER -->
    <q-header>
      <q-toolbar class="bg-white h-[72px] navbar-shadow pl-6">

        <!-- Toggle full drawer hide/show -->
        <div
          class="cursor-pointer"
          v-ripple="{ color: 'indigo-10', early: true }"
          @click="drawerOpen = !drawerOpen"
        >
          <q-icon name="menu" class="text-neutral-90" size="24px" />
        </div>

        <q-space />

        <!-- User dropdown -->
        <div class="flex mr-5 gap-x-4">
          <AppButton border-radius="rounded-3xl" bg-color="primary-red-20" padding="p-2" color="neutral-90">
            <div class="flex gap-x-3 items-center">
              <q-avatar size="32px" class="bg-primary-red-80 font-semibold text-white">
                {{ getFullname().charAt(0) }}
              </q-avatar>

              <div class="font-medium">{{ getFullname() }}</div>

              <div class="text-caption text-primary-red-60">
                ({{ userRole }})
              </div>

              <q-icon name="expand_more" size="18px" class="text-primary-red-60 mr-2" />
            </div>

            <q-menu class="submenu-table">
              <q-list style="min-width: 150px">
                <q-item clickable v-close-popup @click="clickLogout">
                  <q-item-section>
                    <div class="tx-body-3 font-medium text-neutral-70">Logout</div>
                  </q-item-section>
                </q-item>
              </q-list>
            </q-menu>
          </AppButton>
        </div>

      </q-toolbar>
    </q-header>

    <!-- SIDEBAR -->
    <q-drawer
      v-model="drawerOpen"
      show-if-above
      :width="280"
      :mini="miniMode"
      :mini-width="72"
      class="bg-primary-blue-100"
    >
      <div class="sidebar">
        <div class="text-white pt-8" :class="miniMode ? 'px-4 pb-[48px]' : 'pb-8 pl-8'">
          SPBU Sales
        </div>

        <q-scroll-area class="fit" dark>
          <q-list class="rounded-borders flex flex-col pb-8" :class="miniMode ? 'mx-3 gap-y-2' : 'mx-4 gap-y-4'">
            <div
              v-for="(m, index) in filteredMenus"
              :key="m.title"
              class="menu-block"
            >

              <SubMenuComp
                v-if="m.isSubmenu"
                :miniMode="miniMode"
                :title="m.title"
                :active="m.active"
                v-model:expansion="m.expansion"
                :icon="getImage(`sidebar/${m.icon}.svg`)"
                :subMenus="filteredSubMenus.filter(s => s.parent === m.title)"
                @navigate="router.push($event)"
                
              />

              <MenuComp
                v-else
                :menuName="m.title"
                :menuIcon="getImage(`sidebar/${m.icon}.svg`)"
                :path="m.to"
                :selectedMenu="route.path"
                @navigate="router.push($event)"
              />

              <q-separator
                v-if="index !== filteredMenus.length - 1"
                class="menu-separator"
              />
            </div>
          </q-list>

        </q-scroll-area>
      </div>
    </q-drawer>

    <!-- PAGE CONTENT -->
    <q-page-container class="bg-dashboard">
      <router-view />
    </q-page-container>

  </q-layout>
</template>
<style>
.sidebar {
  padding-top: 10px;
}

/* Section titles more spaced */
.q-list {
  gap: 10px;
}

.sidebar .q-item {
  font-size: 14px;
}

.sidebar img {
  width: 22px;
  height: 22px;
}
.menu-block {
  padding-bottom: 4px;
}

.menu-separator {
  margin: 8px 0;
  border-color: rgba(109, 123, 247, 0.836);
}
.q-drawer .menu-separator {
  margin-left: 0 !important;
  margin-right: 0 !important;
}



</style>