// src/boot/apexcharts.ts
import { boot } from 'quasar/wrappers';
import VueApexCharts from 'vue3-apexcharts'; // Pastikan ini di-import

export default boot(({ app }) => {
  // Baris ini yang mendaftarkan komponen <apexchart>
  app.use(VueApexCharts);
});