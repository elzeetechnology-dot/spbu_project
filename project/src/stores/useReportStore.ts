// src/stores/useReportStore.ts

import { defineStore } from 'pinia';
import axios from 'axios';
import type { TransactionRow, ReportFilter } from './types';

// URL dasar API Laravel
const API_URL = 'http://localhost:8000/api';

// Buat instance axios dengan interceptor untuk token
const api = axios.create({ baseURL: API_URL });

// Tambahkan interceptor untuk otomatis menambahkan token
api.interceptors.request.use(config => {
  const token = localStorage.getItem('token'); // token disimpan saat login
  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }
  return config;
});

export const useReportStore = defineStore('report', {
  state: () => ({
    records: [] as TransactionRow[],
  }),
  getters: {
    getMappedRecords: (state) => state.records,
  },
  actions: {
    async addRecord(payload: TransactionRow) {
      try {
        const response = await api.post('/transactions', payload);
        this.records.push(response.data.data); 
        return response.data;
      } catch (error: any) {
        if (axios.isAxiosError(error) && error.response) {
          throw new Error(error.response.data.message || 'Gagal menyimpan data ke backend.');
        }
        throw new Error('Terjadi kesalahan jaringan.');
      }
    },

    async fetchRecords(filters: ReportFilter) {
      try {
        // Backend mungkin menerima shift sebagai string "1,2,3" atau array
        const params = {
          shift: filters.shift.join(','), 
          tanggalMulai: filters.tanggalMulai,
          tanggalAkhir: filters.tanggalAkhir,
          jenisLaporan: filters.jenisLaporan,
        };

        const response = await api.get('/transactions/report', { params });
        this.records = response.data.data;

      } catch (error: any) {
        if (axios.isAxiosError(error) && error.response) {
          // Kalau 401, bisa tambahkan log out otomatis
          if (error.response.status === 401) {
            throw new Error('Token tidak valid atau sesi telah habis. Silakan login ulang.');
          }
          throw new Error(error.response.data.message || 'Gagal mengambil laporan dari backend.');
        }
        throw new Error('Terjadi kesalahan jaringan.');
      }
    }
  }
});
