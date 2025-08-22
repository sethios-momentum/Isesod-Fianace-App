<template>
  <div class="min-h-screen bg-gray-50 text-gray-800 dark:bg-gray-900 dark:text-white/50">
    <!-- Header -->
    <header class="bg-blue-900 text-white">
      <div class="container mx-auto px-6 py-4">
        <div class="grid grid-cols-2 items-center gap-2 py-4 lg:grid-cols-3">
          <div class="flex lg:col-start-2 lg:justify-center">
            <div class="flex items-center">
              <svg class="h-12 w-auto text-white lg:h-16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 2L3 7V17L12 22L21 17V7L12 2Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M12 22V12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M7 7L12 12L17 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
              <span class="ml-2 text-2xl font-bold">SIGF EAC-GOMA</span>
            </div>
          </div>
          <nav v-if="canLogin" class="-mx-3 flex flex-1 justify-end">
            <Link
              v-if="$page.props.auth.user"
              :href="route('dashboard')"
              class="rounded-md px-3 py-2 text-white ring-1 ring-transparent transition hover:text-blue-200 focus:outline-none focus-visible:ring-[#4F46E5]"
            >
              Tableau de bord
            </Link>

            <template v-else>
              <Link
                :href="route('login')"
                class="rounded-md px-3 py-2 text-white ring-1 ring-transparent transition hover:text-blue-200 focus:outline-none focus-visible:ring-[#4F46E5]"
              >
                Connexion
              </Link>

              <Link
                v-if="canRegister"
                :href="route('register')"
                class="rounded-md px-3 py-2 text-white ring-1 ring-transparent transition hover:text-blue-200 focus:outline-none focus-visible:ring-[#4F46E5]"
              >
                Inscription
              </Link>
            </template>
          </nav>
        </div>
      </div>
    </header>

    <!-- Hero Section -->
    <div class="relative">
      <div class="absolute inset-0 bg-blue-900 opacity-10"></div>
      <div class="relative container mx-auto px-6 py-16 text-center">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-4">
          Système d'Information de Gestion Financière
        </h1>
        <p class="text-xl text-gray-700 dark:text-gray-300 max-w-3xl mx-auto">
          Solution moderne pour une gestion transparente et efficace des ressources de l'Eglise Anglicane, Diocèse de Goma
        </p>
      </div>
    </div>

    <!-- Main Content -->
    <main class="container mx-auto px-6 mt-6">
      <!-- Features Section -->
      <div class="text-center mb-16">
        <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">
          Une gestion financière complète et intégrée
        </h2>
        <p class="text-lg text-gray-700 dark:text-gray-300 max-w-3xl mx-auto">
          Le SIGF EAC-GOMA offre une plateforme centralisée pour la gestion de toutes les ressources financières du diocèse
        </p>
      </div>

      <div class="grid gap-6 lg:grid-cols-2 lg:gap-8 mb-16">
        <!-- Main Feature Card -->
        <div class="flex flex-col items-start gap-6 overflow-hidden rounded-lg bg-white p-6 shadow-lg ring-1 ring-white/[0.05] transition duration-300 hover:text-black/70 hover:ring-black/20 focus:outline-none focus-visible:ring-[#4F46E5] md:row-span-3 lg:p-10 lg:pb-10 dark:bg-gray-800 dark:ring-gray-700 dark:hover:text-white/70 dark:hover:ring-gray-600 dark:focus-visible:ring-[#4F46E5]">
          <div class="relative flex w-full flex-1 items-stretch">
            <div class="aspect-video h-full w-full flex-1 rounded-[10px] bg-blue-100 object-cover object-top flex items-center justify-center">
              <svg class="w-24 h-24 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
              </svg>
            </div>
          </div>

          <div class="relative flex items-center gap-6 lg:items-end">
            <div class="flex items-start gap-6 lg:flex-col">
              <div class="flex size-12 shrink-0 items-center justify-center rounded-full bg-[#4F46E5]/10 sm:size-16">
                <svg class="size-5 sm:size-6 text-[#4F46E5]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
              </div>

              <div class="pt-3 sm:pt-5 lg:pt-0">
                <h2 class="text-xl font-semibold text-black dark:text-white">
                  Tableau de bord complet
                </h2>

                <p class="mt-4 text-sm/relaxed">
                  Visualisez l'état des finances du diocèse en un clin d'œil avec des graphiques clairs et des indicateurs personnalisés. Suivez les recettes, dépenses et budgets en temps réel.
                </p>
              </div>
            </div>
          </div>
        </div>

        <!-- Other Features -->
        <div class="space-y-6">
          <!-- Feature 1 -->
          <div class="flex items-start gap-4 rounded-lg bg-white p-6 shadow-lg ring-1 ring-white/[0.05] transition duration-300 hover:text-black/70 hover:ring-black/20 focus:outline-none focus-visible:ring-[#4F46E5] lg:pb-10 dark:bg-gray-800 dark:ring-gray-700 dark:hover:text-white/70 dark:hover:ring-gray-600 dark:focus-visible:ring-[#4F46E5]">
            <div class="flex size-12 shrink-0 items-center justify-center rounded-full bg-[#4F46E5]/10 sm:size-16">
              <svg class="size-5 sm:size-6 text-[#4F46E5]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>

            <div class="pt-3 sm:pt-5">
              <h2 class="text-xl font-semibold text-black dark:text-white">
                Gestion des ressources
              </h2>

              <p class="mt-4 text-sm/relaxed">
                Centralisez la gestion des cotisations, œuvres sociales, locations, dons, legs, partenariats et activités génératrices de revenus.
              </p>
            </div>
          </div>

          <!-- Feature 2 -->
          <div class="flex items-start gap-4 rounded-lg bg-white p-6 shadow-lg ring-1 ring-white/[0.05] transition duration-300 hover:text-black/70 hover:ring-black/20 focus:outline-none focus-visible:ring-[#4F46E5] lg:pb-10 dark:bg-gray-800 dark:ring-gray-700 dark:hover:text-white/70 dark:hover:ring-gray-600 dark:focus-visible:ring-[#4F46E5]">
            <div class="flex size-12 shrink-0 items-center justify-center rounded-full bg-[#4F46E5]/10 sm:size-16">
              <svg class="size-5 sm:size-6 text-[#4F46E5]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
              </svg>
            </div>

            <div class="pt-3 sm:pt-5">
              <h2 class="text-xl font-semibold text-black dark:text-white">
                Conformité et traçabilité
              </h2>

              <p class="mt-4 text-sm/relaxed">
                Garantissez que les fonds sont utilisés conformément aux textes régissant le Diocèse et aux conventions de financement avec une traçabilité complète.
              </p>
            </div>
          </div>

          <!-- Feature 3 -->
          <div class="flex items-start gap-4 rounded-lg bg-white p-6 shadow-lg ring-1 ring-white/[0.05] lg:pb-10 dark:bg-gray-800 dark:ring-gray-700">
            <div class="flex size-12 shrink-0 items-center justify-center rounded-full bg-[#4F46E5]/10 sm:size-16">
              <svg class="size-5 sm:size-6 text-[#4F46E5]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
              </svg>
            </div>

            <div class="pt-3 sm:pt-5">
              <h2 class="text-xl font-semibold text-black dark:text-white">
                Sécurité des données
              </h2>

              <p class="mt-4 text-sm/relaxed">
                Protégez les données financières avec des protocoles de sécurité avancés et un contrôle d'accès granulaires pour différents utilisateurs.
              </p>
            </div>
          </div>
        </div>
      </div>

      <!-- Resources Section -->
      <div class="mb-16">
        <h2 class="text-3xl font-bold text-center text-gray-900 dark:text-white mb-8">
          Ressources gérées par le système
        </h2>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
          <div v-for="resource in resources" :key="resource.id" class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow text-center">
            <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900 rounded-full flex items-center justify-center mb-2 mx-auto">
              <svg class="w-6 h-6 text-blue-600 dark:text-blue-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <h3 class="font-semibold text-sm">{{ resource.title }}</h3>
          </div>
        </div>
      </div>

      <!-- Benefits Section -->
      <div class="mb-16">
        <h2 class="text-3xl font-bold text-center text-gray-900 dark:text-white mb-8">
          Avantages du système SIGF
        </h2>
        <div class="grid md:grid-cols-2 gap-8">
          <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
            <h3 class="text-xl font-semibold text-blue-700 dark:text-blue-300 mb-4">Pour le Diocèse</h3>
            <ul class="space-y-3">
              <li class="flex items-start">
                <svg class="h-5 w-5 text-green-500 mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span>Amélioration de l'efficacité et de la transparence</span>
              </li>
              <li class="flex items-start">
                <svg class="h-5 w-5 text-green-500 mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span>Meilleure prévisibilité et planification budgétaire</span>
              </li>
              <li class="flex items-start">
                <svg class="h-5 w-5 text-green-500 mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span>Exactitude et rapidité dans les transactions</span>
              </li>
            </ul>
          </div>

          <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
            <h3 class="text-xl font-semibold text-blue-700 dark:text-blue-300 mb-4">Pour les partenaires</h3>
            <ul class="space-y-3">
              <li class="flex items-start">
                <svg class="h-5 w-5 text-green-500 mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span>Assurance de l'utilisation conforme des fonds</span>
              </li>
              <li class="flex items-start">
                <svg class="h-5 w-5 text-green-500 mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span>Rapports détaillés et transparents</span>
              </li>
              <li class="flex items-start">
                <svg class="h-5 w-5 text-green-500 mr-2 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span>Renforcement de la confiance</span>
              </li>
            </ul>
          </div>
        </div>
      </div>

      <!-- CTA Section -->
      <div class="text-center my-16">
        <Link
          v-if="canRegister"
          :href="route('register')"
          class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
        >
          Démarrer avec SIGF
        </Link>
      </div>
    </main>

    <!-- Footer -->
    <footer class="py-12 bg-gray-100 dark:bg-gray-800 text-center text-sm text-black dark:text-white/70">
      <div class="container mx-auto px-6">
        <p>SIGF EAC-GOMA v{{ appVersion }} - Système d'Information de Gestion Financière</p>
        <p class="mt-2">Eglise Anglicane, Diocèse de Goma - RDC</p>
      </div>
    </footer>
  </div>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
  canLogin: {
    type: Boolean,
  },
  canRegister: {
    type: Boolean,
  },
  appVersion: {
    type: String,
    required: true,
  },
});

// Données pour les ressources gérées
const resources = [
  { id: 1, title: 'Cotisations des membres' },
  { id: 2, title: 'Œuvres sociales' },
  { id: 3, title: 'Location des biens' },
  { id: 4, title: 'Télécommunications' },
  { id: 5, title: 'Dons et legs' },
  { id: 6, title: 'Partenaires' },
  { id: 7, title: 'Subventions' },
  { id: 8, title: 'Activités génératrices' },
];
</script>

<style scoped>
.bg-blue-900 {
  background-color: #1a365d;
}

.hover\:text-blue-200:hover {
  color: #bee3f8;
}
</style>
