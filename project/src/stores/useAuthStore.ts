// src/stores/useAuthStore.ts
import { defineStore } from 'pinia';
import axiosClient from 'src/axiosClient';

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null as null | { id: number; name: string; email: string; role: string },
    token: localStorage.getItem('token') || '',
  }),
  actions: {
    async login(email: string, password: string) {
      const response = await axiosClient.post('/login', { email, password });
      this.user = response.data.user;
      this.token = response.data.access_token;

      // Simpan token di localStorage supaya tetap login meski reload
      localStorage.setItem('token', this.token);
    },

    async logout() {
      try {
        await axiosClient.post('/logout'); // kirim token otomatis dari axiosClient
      } catch (error) {
        console.warn('Logout gagal atau token expired, lanjutkan logout lokal.');
      } finally {
        // Hapus token dan user dari store & localStorage
        this.token = '';
        this.user = null;
        localStorage.removeItem('token');
      }
    },

    async fetchMe() {
      if (!this.token) return;
      const response = await axiosClient.get('/me');
      this.user = response.data;
    },
  },
});
