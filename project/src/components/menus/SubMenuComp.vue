<template>
  <div class="w-full">
    <!-- Menu Header -->
    <div
      class="menu-item rounded-lg p-3 cursor-pointer flex items-center justify-between"
      :class="active ? 'menu-active' : 'menu-default'"
      @click="toggle"
    >
      <div class="flex items-center gap-3">
        <img :src="icon" class="w-5 h-5" />

        <span v-if="!miniMode" class="font-medium">
          {{ title }}
        </span>
      </div>

      <q-icon
        v-if="!miniMode"
        name="expand_more"
        size="18px"
        :class="expansion ? 'rotate-180' : ''"
        color="white"
      />
    </div>

    <!-- Sub Menu List dengan QSlideTransition -->
    <QSlideTransition>
      <div
        v-show="expansion && !miniMode"
        class="ml-8 mt-2 flex flex-col relative z-50" 
      
      >
        <div
          v-for="(s, i) in subMenus"
          :key="s.subtitle"
          class="submenu-block"
        >
          <!-- Item Submenu yang Dapat Diklik -->
          <div
            class="submenu-item cursor-pointer px-2 py-1 rounded-md"
            :class="s.subactive ? 'submenu-active' : 'submenu-default'"
            @click.stop="navigateTo(s.to)" 
            
            color="white"
          >
            {{ s.subtitle }}
          </div>

          <!-- Separator antar SUB MENU -->
          <q-separator
            v-if="i !== subMenus.length - 1"
            class="submenu-separator"
            color="white"
          />
        </div>
      </div>
    </QSlideTransition>
  </div>
</template>

<script setup lang="ts">
import { defineProps, defineEmits } from "vue";
// Impor QSlideTransition secara eksplisit untuk mengatasi masalah resolusi komponen
import { QSlideTransition } from 'quasar';
import type { SubMenuModel } from "src/interface/Menu.interface";

const props = defineProps<{
  miniMode: boolean;
  title: string;
  active: boolean;
  icon: string;
  expansion: boolean;
  subMenus: SubMenuModel[];
}>();

const emit = defineEmits(["update:expansion", "navigate"]);

const toggle = () => {
  emit("update:expansion", !props.expansion);
};

const navigateTo = (path: string) => {
  // Log diagnostik untuk memastikan klik mencapai fungsi ini
  console.log('NAVIGATE ATTEMPT:', path); 

  emit("navigate", path);
};
</script>

<style scoped>
/* PERBAIKAN: Sintaks CSS dirapikan dan dibersihkan dari karakter tersembunyi */

.menu-default {
  background: transparent;
  color: #dbe0ea;
}

.menu-active {
  background: rgba(42, 101, 226, 0.952);
  color: white;
  font-weight: 600;
}

/* SUB MENU */
.submenu-item {
  font-size: 14px;
}

.submenu-default {
  color: #bfc6d5;
}

.submenu-active {
  color: white;
  font-weight: 600;
}

/* Separator KHUSUS submenu */
.submenu-separator {
  opacity: 0.15;
  margin: 4px 0 4px 0;
  margin-left: 6px;
  margin-right: 20px;
}

.submenu-block {
  display: flex;
  flex-direction: column;
}
</style>