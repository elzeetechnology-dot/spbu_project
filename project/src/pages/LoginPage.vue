<script setup lang="ts">
import { ref, onBeforeMount } from 'vue';
import { api } from 'boot/axios';
import { useLogin } from 'stores/useLogin';
import { useRouter } from 'vue-router';
import { errorNotify } from 'methods/useNotify';

// -------------------------
// State
// -------------------------
const form = ref({ email: '', password: '' });
const visibility = ref(true);
const router = useRouter();
const loginStore = useLogin();

// -------------------------
// Submit Login
// -------------------------
const onSubmit = async () => {
  if (!form.value.email || !form.value.password) {
    return errorNotify('Email dan password wajib diisi');
  }

  try {
    const res = await api.post('/login', form.value);
  // BENAR
    const user = res.data.user;
    const token = res.data.access_token;

    if (!user || !token) throw new Error('Respons API tidak valid');

    // Simpan data user + token di Pinia / localStorage
    await loginStore.setUser(user, token);

    // Redirect berdasarkan role
    switch (user.role) {
      case 'administrator':
      case 'supervisor':
      case 'operator':
        router.push('/dashboard');
        break;
      default:
        errorNotify('Role tidak valid');
        await loginStore.deleteUser();
        router.push('/login');
        break;
    }
  } catch (err: any) {
    errorNotify(err.response?.data?.message || 'Login gagal');
  }
};

// -------------------------
// Auto redirect jika sudah login
// -------------------------
onBeforeMount(() => {
  if (loginStore.getToken()) {
    router.push('/dashboard');
  }
});
</script>

<template>
  <q-layout view="lHh LpR lFf">
    <q-drawer :model-value="true" side="left" behavior="desktop" :width="600">
      <div class="p-4">
        
        <img src="~assets/BgLogin.svg" alt="ilustrasi auth pages" class="object-fill w-full h-[calc(100vh_-_32px)]" />
      </div>
    </q-drawer>

    <q-page-container>
      <q-page>
        <div class="grid grid-rows-[auto_50px] min-h-screen">
          <div class="row items-center ml-[86px]">
            <div class="flex flex-col w-[500px]">
              <div class="flex flex-col mb-[40px]">
                <div class="tx-title-1 font-semibold text-neutral-90 mb-2">Login to your account</div>
                <div class="text-neutral-60 tx-caption-1">Enter using your company email and password</div>
              </div>

             <q-form @submit.prevent="onSubmit">
                <q-input
                  v-model="form.email"
                  type="email"
                  outlined
                  class="search-input"
                  dense
                  placeholder="email"
                  :rules="[(val:any) => (val && val.length > 0) || 'Email tidak boleh kosong']"
                  reactive-rules
                >
                  <template v-slot:prepend>
                    <img src="~assets/email.svg" alt="icon-email" class="w-6 h-6" />
                  </template>
                </q-input>

                <q-input
                  v-model="form.password"
                  outlined
                  class="search-input"
                  dense
                  placeholder="password"
                  :rules="[(val:any) => (val && val.length > 0) || 'Password tidak boleh kosong']"
                  reactive-rules
                  :type="visibility ? 'password' : 'text'"
                >
                  <template v-slot:prepend>
                    <img src="~assets/password.svg" alt="icon-password" class="w-6 h-6" />
                  </template>
                  <template v-slot:append>
                    <q-icon
                      :name="visibility ? 'visibility' : 'visibility_off'"
                      @click="visibility = !visibility"
                      class="cursor-pointer"
                    />
                  </template>
                </q-input>

                <q-btn type="submit" class="w-full">
                  <div>Login</div>
                </q-btn>
              </q-form>
            </div>
          </div>

          <div class="text-black-300 flex justify-center">
            Copyright 2025.
            <div class="text-red-500 text-bold">SPBU</div>
            . All Rights Reserved
          </div>
        </div>
      </q-page>
    </q-page-container>
  </q-layout>
</template>