<template>
  <div
    class="menu-item rounded-lg p-3 cursor-pointer"
    :class="menuSelected ? 'menu-active' : 'menu-default'"
    @click="onClickMenu"
  >
    <div class="flex items-center gap-3">
      <img :src="menuIcon" class="w-5 h-5" :class="menuSelected ? 'icon-active' : 'icon-default'" />
      <span :class="menuSelected ? 'text-active font-semibold' : 'text-default'">
        {{ menuName }}
      </span>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue'

interface Props {
  menuName: string
  menuIcon: string
  path?: string
  selectedMenu?: string
}

const props = defineProps<Props>()
const emit = defineEmits(['update:selectedMenu', 'navigate'])

const menuSelected = computed(() => props.selectedMenu === props.path)

const onClickMenu = () => {
  emit('update:selectedMenu', props.path)
  emit('navigate', props.path)
}
</script>

<style scoped>
.menu-item {
  transition: 0.2s ease;
  border-left: 3px solid transparent; /* penting agar layout tidak loncat */
  padding-left: 10px; /* beri jarak dari garis kiri */
}

.menu-default {
  background: transparent;
  color: #5b7bd5;
  border-left-color: transparent;
}

.menu-active {
  background: #2d4fc4;
  border-left-color: #00a3ff; /* warna garis kiri (ganti sesuai tema kamu) */
}

/* TEKS */
.text-default {
  color: #5b7bd5;
}

.text-active {
  color: white;
}

/* IKON */
.icon-default {
  filter: brightness(0) saturate(100%) invert(67%) sepia(21%) saturate(670%) hue-rotate(186deg) brightness(92%) contrast(88%);
}

.icon-active {
  filter: brightness(0) invert(1);
}
</style>
