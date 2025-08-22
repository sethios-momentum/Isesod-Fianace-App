<template>
  <GuestLayout>
    <Head title="Connexion" />

    <div class="min-h-screen flex flex-col justify-center py-12 sm:px-6 lg:px-8 bg-gradient-to-br from-blue-50 to-white">
      <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <div class="flex justify-center">
          <svg class="h-16 w-auto text-blue-800" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 2L3 7V17L12 22L21 17V7L12 2Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M12 22V12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M7 7L12 12L17 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </div>
        <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
          Connexion au SIGF EAC-GOMA
        </h2>
        <p class="mt-2 text-center text-sm text-gray-600">
          Système d'Information de Gestion Financière
        </p>
        <p class="mt-1 text-center text-sm text-gray-600">
          Ou <Link :href="route('register')" class="font-medium text-blue-700 hover:text-blue-600">créez un compte</Link>
        </p>
      </div>

      <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="bg-white py-8 px-6 shadow rounded-lg sm:px-10">
          <div v-if="status" class="mb-4 p-4 rounded-md bg-green-50 text-green-800 text-sm font-medium">
            {{ status }}
          </div>

          <form @submit.prevent="submit" class="space-y-6">
            <div>
              <InputLabel for="email" value="Adresse email" class="block text-sm font-medium text-gray-700" />
              <div class="mt-1 relative rounded-md shadow-sm">
                <TextInput
                  id="email"
                  type="email"
                  class="block w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition duration-200"
                  v-model="form.email"
                  required
                  autofocus
                  autocomplete="username"
                  placeholder="votre@email.com"
                />
              </div>
              <InputError class="mt-2 text-sm text-red-600" :message="form.errors.email" />
            </div>

            <div>
              <InputLabel for="password" value="Mot de passe" class="block text-sm font-medium text-gray-700" />
              <div class="mt-1 relative rounded-md shadow-sm">
                <TextInput
                  id="password"
                  type="password"
                  class="block w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition duration-200"
                  v-model="form.password"
                  required
                  autocomplete="current-password"
                  placeholder="••••••••"
                />
              </div>
              <InputError class="mt-2 text-sm text-red-600" :message="form.errors.password" />
            </div>

            <div class="flex items-center justify-between">
              <div class="flex items-center">
                <Checkbox
                  name="remember"
                  v-model:checked="form.remember"
                  class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                />
                <InputLabel for="remember" value="Se souvenir de moi" class="ml-2 block text-sm text-gray-700" />
              </div>

              <div class="text-sm">
                <Link
                  v-if="canResetPassword"
                  :href="route('password.request')"
                  class="font-medium text-blue-700 hover:text-blue-600"
                >
                  Mot de passe oublié ?
                </Link>
              </div>
            </div>

            <div>
              <PrimaryButton
                class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-blue-800 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-600 transition duration-200"
                :class="{ 'opacity-50 cursor-not-allowed': form.processing }"
                :disabled="form.processing"
              >
                <span v-if="!form.processing">Se connecter</span>
                <span v-else class="flex items-center">
                  <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                  </svg>
                  Connexion...
                </span>
              </PrimaryButton>
            </div>
          </form>
        </div>

        <div class="mt-6 text-center">
          <p class="text-xs text-gray-500">
            &copy; 2023 SIGF EAC-GOMA. Tous droits réservés.<br>
            Eglise Anglicane, Diocèse de Goma - RDC
          </p>
        </div>
      </div>
    </div>
  </GuestLayout>
</template>

<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
  canResetPassword: {
    type: Boolean,
  },
  status: {
    type: String,
  },
});

const form = useForm({
  email: '',
  password: '',
  remember: false,
});

const submit = () => {
  form.post(route('login'), {
    onFinish: () => form.reset('password'),
  });
};
</script>

<style scoped>
.bg-blue-800 {
  background-color: #1a365d;
}

.hover\:bg-blue-700:hover {
  background-color: #2c5282;
}
</style>
