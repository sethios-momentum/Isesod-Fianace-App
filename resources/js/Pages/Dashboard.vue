<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';

// Données adaptées pour SIGF EAC-GOMA
const totalRevenue = ref(12500000);
const activeProjects = ref(8);
const pendingPayments = ref(3);
const recentTransactions = ref([
  { id: 1, donor_name: 'Partenaire International', donor_id: 'PT2023001', transaction_type: 'Don international', amount: 5000000, transaction_date: '2023-06-15', status: 'completed' },
  { id: 2, donor_name: 'Communauté Locale', donor_id: 'PT2023002', transaction_type: 'Cotisations membres', amount: 250000, transaction_date: '2023-06-14', status: 'completed' },
  { id: 3, donor_name: 'Entreprise XYZ', donor_id: 'PT2023003', transaction_type: 'Sponsoring événement', amount: 750000, transaction_date: '2023-06-13', status: 'pending' },
  { id: 4, donor_name: 'Fonds Gouvernemental', donor_id: 'PT2023004', transaction_type: 'Subvention étatique', amount: 3000000, transaction_date: '2023-06-12', status: 'completed' },
  { id: 5, donor_name: 'Donateur Privé', donor_id: 'PT2023005', transaction_type: 'Don personnel', amount: 150000, transaction_date: '2023-06-10', status: 'failed' }
]);

const resourceDistribution = ref({
  total_resources: 12,
  active_resources: 8,
  pending_resources: 3,
  unique_resources: 4,
  international_funds: 5,
  local_funds: 4,
  government_grants: 3
});

const monthlyRevenue = ref([
  { year: 2023, month: 6, total: 12500000 },
  { year: 2023, month: 5, total: 11800000 },
  { year: 2023, month: 4, total: 10500000 },
  { year: 2023, month: 3, total: 9800000 },
  { year: 2023, month: 2, total: 8750000 },
  { year: 2023, month: 1, total: 9200000 }
]);

const activeTab = ref('overview');

const formatCurrency = (value) => {
  return new Intl.NumberFormat('fr-FR', {
    style: 'currency',
    currency: 'CDF',
    minimumFractionDigits: 0
  }).format(value);
};

const getMonthName = (month) => {
  const months = ['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'];
  return months[month - 1];
};
</script>

<template>
  <Head title="Tableau de Bord Financier" />

  <AuthenticatedLayout>
    <template #header>
      <div class="flex items-center justify-between">
        <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
          Tableau de bord financier - SIGF EAC-GOMA
        </h2>
        <div class="flex space-x-2">
          <button
            @click="activeTab = 'overview'"
            :class="{
              'bg-blue-800 text-white': activeTab === 'overview',
              'bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300': activeTab !== 'overview'
            }"
            class="px-4 py-2 text-sm rounded-lg transition"
          >
            Aperçu
          </button>
          <button
            @click="activeTab = 'analytics'"
            :class="{
              'bg-blue-800 text-white': activeTab === 'analytics',
              'bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300': activeTab !== 'analytics'
            }"
            class="px-4 py-2 text-sm rounded-lg transition"
          >
            Statistiques
          </button>
        </div>
      </div>
    </template>

    <div class="py-6">
      <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
        <!-- Overview Tab -->
        <div v-if="activeTab === 'overview'" class="space-y-6">
          <!-- Metrics Grid -->
          <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
            <!-- Total Revenue Card -->
            <div class="p-6 bg-white rounded-lg shadow dark:bg-gray-800">
              <div class="flex items-center">
                <div class="p-3 mr-4 text-blue-600 bg-blue-100 rounded-full dark:text-blue-100 dark:bg-blue-600">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                </div>
                <div>
                  <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">Revenu total</p>
                  <p class="text-2xl font-semibold text-gray-700 dark:text-gray-200">{{ formatCurrency(totalRevenue) }}</p>
                </div>
              </div>
            </div>

            <!-- Active Projects Card -->
            <div class="p-6 bg-white rounded-lg shadow dark:bg-gray-800">
              <div class="flex items-center">
                <div class="p-3 mr-4 text-green-600 bg-green-100 rounded-full dark:text-green-100 dark:bg-green-600">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                </div>
                <div>
                  <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">Projets actifs</p>
                  <p class="text-2xl font-semibold text-gray-700 dark:text-gray-200">{{ activeProjects }}</p>
                </div>
              </div>
            </div>

            <!-- Pending Payments Card -->
            <div class="p-6 bg-white rounded-lg shadow dark:bg-gray-800">
              <div class="flex items-center">
                <div class="p-3 mr-4 text-yellow-600 bg-yellow-100 rounded-full dark:text-yellow-100 dark:bg-yellow-600">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                </div>
                <div>
                  <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">Paiements en attente</p>
                  <p class="text-2xl font-semibold text-gray-700 dark:text-gray-200">{{ pendingPayments }}</p>
                </div>
              </div>
            </div>

            <!-- Recent Transactions Card -->
            <div class="p-6 bg-white rounded-lg shadow dark:bg-gray-800">
              <div class="flex items-center">
                <div class="p-3 mr-4 text-purple-600 bg-purple-100 rounded-full dark:text-purple-100 dark:bg-purple-600">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                  </svg>
                </div>
                <div>
                  <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">Transactions récentes</p>
                  <p class="text-2xl font-semibold text-gray-700 dark:text-gray-200">{{ recentTransactions.length }}</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Recent Transactions Table -->
          <div class="p-6 bg-white rounded-lg shadow dark:bg-gray-800">
            <h3 class="mb-4 text-lg font-semibold text-gray-700 dark:text-gray-300">Transactions récentes</h3>
            <div class="overflow-x-auto">
              <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-700">
                  <tr>
                    <th scope="col" class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase dark:text-gray-400">Source</th>
                    <th scope="col" class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase dark:text-gray-400">Type de transaction</th>
                    <th scope="col" class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase dark:text-gray-400">Montant</th>
                    <th scope="col" class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase dark:text-gray-400">Date</th>
                    <th scope="col" class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase dark:text-gray-400">Statut</th>
                  </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200 dark:bg-gray-800 dark:divide-gray-700">
                  <tr v-for="transaction in recentTransactions" :key="transaction.id" class="hover:bg-gray-50 dark:hover:bg-gray-700">
                    <td class="px-6 py-4 whitespace-nowrap">
                      <div class="flex items-center">
                        <div class="ml-4">
                          <div class="text-sm font-medium text-gray-900 dark:text-gray-200">{{ transaction.donor_name }}</div>
                          <div class="text-sm text-gray-500 dark:text-gray-400">{{ transaction.donor_id }}</div>
                        </div>
                      </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                      <div class="text-sm text-gray-900 dark:text-gray-200">{{ transaction.transaction_type }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                      <div class="text-sm text-gray-900 dark:text-gray-200">{{ formatCurrency(transaction.amount) }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                      <div class="text-sm text-gray-500 dark:text-gray-400">{{ new Date(transaction.transaction_date).toLocaleDateString('fr-FR') }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                      <span :class="{
                        'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200': transaction.status === 'completed',
                        'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200': transaction.status === 'pending',
                        'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200': transaction.status === 'failed'
                      }" class="inline-flex px-2 text-xs font-semibold leading-5 rounded-full capitalize">
                        {{ transaction.status === 'completed' ? 'Traité' : transaction.status === 'pending' ? 'En attente' : 'Échoué' }}
                      </span>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- Analytics Tab -->
        <div v-if="activeTab === 'analytics'" class="space-y-6">
          <!-- Resource Distribution Chart -->
          <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <div class="p-6 bg-white rounded-lg shadow dark:bg-gray-800">
              <h3 class="mb-4 text-lg font-semibold text-gray-700 dark:text-gray-300">Répartition des ressources</h3>
              <div class="h-64">
                <!-- Graphique simple avec CSS -->
                <div class="flex items-end justify-between h-48 pt-4">
                  <div class="flex flex-col items-center">
                    <div class="w-8 bg-blue-600" :style="{ height: `${(resourceDistribution.unique_resources / resourceDistribution.total_resources) * 100}%` }"></div>
                    <span class="mt-2 text-xs text-gray-500 dark:text-gray-400">Uniques</span>
                  </div>
                  <div class="flex flex-col items-center">
                    <div class="w-8 bg-green-600" :style="{ height: `${(resourceDistribution.international_funds / resourceDistribution.total_resources) * 100}%` }"></div>
                    <span class="mt-2 text-xs text-gray-500 dark:text-gray-400">Internationaux</span>
                  </div>
                  <div class="flex flex-col items-center">
                    <div class="w-8 bg-yellow-600" :style="{ height: `${(resourceDistribution.local_funds / resourceDistribution.total_resources) * 100}%` }"></div>
                    <span class="mt-2 text-xs text-gray-500 dark:text-gray-400">Locaux</span>
                  </div>
                  <div class="flex flex-col items-center">
                    <div class="w-8 bg-purple-600" :style="{ height: `${(resourceDistribution.government_grants / resourceDistribution.total_resources) * 100}%` }"></div>
                    <span class="mt-2 text-xs text-gray-500 dark:text-gray-400">Gouvernementaux</span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Monthly Revenue Chart -->
            <div class="p-6 bg-white rounded-lg shadow dark:bg-gray-800">
              <h3 class="mb-4 text-lg font-semibold text-gray-700 dark:text-gray-300">Revenus mensuels</h3>
              <div class="h-64">
                <!-- Graphique simple avec CSS -->
                <div class="flex items-end justify-between h-48 pt-4">
                  <div v-for="month in monthlyRevenue" :key="`${month.year}-${month.month}`" class="flex flex-col items-center">
                    <div
                      class="w-6 bg-blue-800"
                      :style="{ height: `${(month.total / 15000000) * 100}%` }"
                      :title="`${getMonthName(month.month)} ${month.year}: ${formatCurrency(month.total)}`"
                    ></div>
                    <span class="mt-2 text-xs text-gray-500 dark:text-gray-400">{{ getMonthName(month.month).substring(0, 3) }}</span>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Resource Status Overview -->
          <div class="p-6 bg-white rounded-lg shadow dark:bg-gray-800">
            <h3 class="mb-4 text-lg font-semibold text-gray-700 dark:text-gray-300">Statut des ressources</h3>
            <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
              <div class="p-4 border rounded-lg dark:border-gray-700">
                <h4 class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">Total des ressources</h4>
                <p class="text-2xl font-semibold text-gray-700 dark:text-gray-200">{{ resourceDistribution.total_resources }}</p>
              </div>
              <div class="p-4 border rounded-lg dark:border-gray-700">
                <h4 class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">Ressources actives</h4>
                <p class="text-2xl font-semibold text-gray-700 dark:text-gray-200">{{ resourceDistribution.active_resources }}</p>
              </div>
              <div class="p-4 border rounded-lg dark:border-gray-700">
                <h4 class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">En attente</h4>
                <p class="text-2xl font-semibold text-gray-700 dark:text-gray-200">{{ resourceDistribution.pending_resources }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
