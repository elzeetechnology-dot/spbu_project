// boot/axios.ts
import axios from 'axios';
import { useLogin } from 'stores/useLogin';
import { errorNotify } from 'methods/useNotify';

const BASE_URL = import.meta.env.VITE_APP_API_URL || 'http://127.0.0.1:8000/api';

const api = axios.create({ baseURL: BASE_URL });

const scyllaApi = api; 
console.log("BASE_URL =", BASE_URL);
// ini cukup, jangan import lagi

api.interceptors.request.use(config => {
  const token = useLogin().getToken();
  if (token) config.headers.Authorization = `Bearer ${token}`;
  return config;
});

api.interceptors.response.use(
  res => res,
  async err => {
    const status = err.response?.status;
    if ((status === 401 || status === 403) && err.config) {
      errorNotify('Sesi berakhir, silakan login kembali');
      await useLogin().deleteUser();
      window.location.href = '/login';
    }
    return Promise.reject(err);
  }
);


// Export instances
export { api, scyllaApi };
