import { defineStore } from 'pinia';
import { ref } from 'vue';

interface UserModel {
  id: number;
  name: string;
  email: string;
  role: 'administrator' | 'supervisor' | 'operator';
}

export const useLogin = defineStore('login', () => {
  const showReport = ref(false);

  // Simpan user + token di localStorage
  async function setUser(payload: UserModel, accessToken: string) {
    localStorage.setItem('token', accessToken);
    localStorage.setItem('userRole', payload.role);
    localStorage.setItem('fullname', payload.name);
  }

  // Hapus data user
  async function deleteUser() {
    localStorage.removeItem('token');
    localStorage.removeItem('userRole');
    localStorage.removeItem('fullname');
  }

  const getToken = () => localStorage.getItem('token') ?? '';
  const getRole = () => localStorage.getItem('userRole') ?? '';
  const getFullname = () => localStorage.getItem('fullname') ?? 'Admin';

  return {
    setUser,
    deleteUser,
    getToken,
    getRole,
    getFullname,
    showReport,
  };
});
