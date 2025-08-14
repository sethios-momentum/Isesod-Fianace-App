<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';

// Données fictives
const totalFees = ref(125000);
const activeFees = ref(15);
const overdueFees = ref(3);
const recentPayments = ref([
  { id: 1, student_name: 'Jean Dupont', student_id: 'ET2023001', fee_name: 'Frais de scolarité', amount: 500, payment_date: '2023-06-15', status: 'completed' },
  { id: 2, student_name: 'Marie Martin', student_id: 'ET2023002', fee_name: 'Frais de bibliothèque', amount: 50, payment_date: '2023-06-14', status: 'completed' },
  { id: 3, student_name: 'Pierre Lambert', student_id: 'ET2023003', fee_name: 'Frais de laboratoire', amount: 75, payment_date: '2023-06-13', status: 'pending' },
  { id: 4, student_name: 'Sophie Leroy', student_id: 'ET2023004', fee_name: 'Frais de scolarité', amount: 500, payment_date: '2023-06-12', status: 'completed' },
  { id: 5, student_name: 'Thomas Moreau', student_id: 'ET2023005', fee_name: 'Frais de sport', amount: 30, payment_date: '2023-06-10', status: 'failed' }
]);

const feeDistribution = ref({
  total_fees: 18,
  active_fees: 15,
  overdue_fees: 3,
  unique_fees: 5,
  annual_fees: 8,
  semester_fees: 3,
  monthly_fees: 2
});

const monthlyRevenue = ref([
  { year: 2023, month: 6, total: 12500 },
  { year: 2023, month: 5, total: 11800 },
  { year: 2023, month: 4, total: 10500 },
  { year: 2023, month: 3, total: 9800 },
  { year: 2023, month: 2, total: 8750 },
  { year: 2023, month: 1, total: 9200 }
]);

const activeTab = ref('overview');

const formatCurrency = (value) => {
  return new Intl.NumberFormat('fr-FR', {
    style: 'currency',
    currency: 'EUR'
  }).format(value);
};

const getMonthName = (month) => {
  const months = ['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'];
  return months[month - 1];
};
</script>

<template>
  <Head title="Dashboard" />

  <AuthenticatedLayout>
    <template #header>
      <div class="flex items-center justify-between">
        <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
          Tableau de bord financier
        </h2>
        <div class="flex space-x-2">
          <button
            @click="activeTab = 'overview'"
            :class="{
              'bg-indigo-600 text-white': activeTab === 'overview',
              'bg-gray-200 dark:bg-gray-700': activeTab !== 'overview'
            }"
            class="px-4 py-2 text-sm rounded-lg transition"
          >
            Aperçu
          </button>
          <button
            @click="activeTab = 'analytics'"
            :class="{
              'bg-indigo-600 text-white': activeTab === 'analytics',
              'bg-gray-200 dark:bg-gray-700': activeTab !== 'analytics'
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
            <!-- Total Fees Card -->
            <div class="p-6 bg-white rounded-lg shadow dark:bg-gray-800">
              <div class="flex items-center">
                <div class="p-3 mr-4 text-blue-500 bg-blue-100 rounded-full dark:text-blue-100 dark:bg-blue-500">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                </div>
                <div>
                  <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">Total des frais</p>
                  <p class="text-2xl font-semibold text-gray-700 dark:text-gray-200">{{ formatCurrency(totalFees) }}</p>
                </div>
              </div>
            </div>

            <!-- Active Fees Card -->
            <div class="p-6 bg-white rounded-lg shadow dark:bg-gray-800">
              <div class="flex items-center">
                <div class="p-3 mr-4 text-green-500 bg-green-100 rounded-full dark:text-green-100 dark:bg-green-500">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                </div>
                <div>
                  <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">Frais actifs</p>
                  <p class="text-2xl font-semibold text-gray-700 dark:text-gray-200">{{ activeFees }}</p>
                </div>
              </div>
            </div>

            <!-- Overdue Fees Card -->
            <div class="p-6 bg-white rounded-lg shadow dark:bg-gray-800">
              <div class="flex items-center">
                <div class="p-3 mr-4 text-red-500 bg-red-100 rounded-full dark:text-red-100 dark:bg-red-500">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                </div>
                <div>
                  <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">Frais en retard</p>
                  <p class="text-2xl font-semibold text-gray-700 dark:text-gray-200">{{ overdueFees }}</p>
                </div>
              </div>
            </div>

            <!-- Recent Payments Card -->
            <div class="p-6 bg-white rounded-lg shadow dark:bg-gray-800">
              <div class="flex items-center">
                <div class="p-3 mr-4 text-purple-500 bg-purple-100 rounded-full dark:text-purple-100 dark:bg-purple-500">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                  </svg>
                </div>
                <div>
                  <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">Paiements récents</p>
                  <p class="text-2xl font-semibold text-gray-700 dark:text-gray-200">{{ recentPayments.length }}</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Recent Payments Table -->
          <div class="p-6 bg-white rounded-lg shadow dark:bg-gray-800">
            <h3 class="mb-4 text-lg font-semibold text-gray-700 dark:text-gray-300">Paiements récents</h3>
            <div class="overflow-x-auto">
              <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-700">
                  <tr>
                    <th scope="col" class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase dark:text-gray-400">Étudiant</th>
                    <th scope="col" class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase dark:text-gray-400">Type de frais</th>
                    <th scope="col" class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase dark:text-gray-400">Montant</th>
                    <th scope="col" class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase dark:text-gray-400">Date</th>
                    <th scope="col" class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase dark:text-gray-400">Statut</th>
                  </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200 dark:bg-gray-800 dark:divide-gray-700">
                  <tr v-for="payment in recentPayments" :key="payment.id" class="hover:bg-gray-50 dark:hover:bg-gray-700">
                    <td class="px-6 py-4 whitespace-nowrap">
                      <div class="flex items-center">
                        <div class="ml-4">
                          <div class="text-sm font-medium text-gray-900 dark:text-gray-200">{{ payment.student_name }}</div>
                          <div class="text-sm text-gray-500 dark:text-gray-400">{{ payment.student_id }}</div>
                        </div>
                      </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                      <div class="text-sm text-gray-900 dark:text-gray-200">{{ payment.fee_name }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                      <div class="text-sm text-gray-900 dark:text-gray-200">{{ formatCurrency(payment.amount) }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                      <div class="text-sm text-gray-500 dark:text-gray-400">{{ new Date(payment.payment_date).toLocaleDateString('fr-FR') }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                      <span :class="{
                        'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200': payment.status === 'completed',
                        'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200': payment.status === 'pending',
                        'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200': payment.status === 'failed'
                      }" class="inline-flex px-2 text-xs font-semibold leading-5 rounded-full capitalize">
                        {{ payment.status === 'completed' ? 'Payé' : payment.status === 'pending' ? 'En attente' : 'Échoué' }}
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
          <!-- Fee Distribution Chart -->
          <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <div class="p-6 bg-white rounded-lg shadow dark:bg-gray-800">
              <h3 class="mb-4 text-lg font-semibold text-gray-700 dark:text-gray-300">Répartition des frais</h3>
              <div class="h-64">
                <!-- Exemple de graphique simple avec CSS -->
                <div class="flex items-end justify-between h-48 pt-4">
                  <div class="flex flex-col items-center">
                    <div class="w-8 bg-blue-500" :style="{ height: `${(feeDistribution.unique_fees / feeDistribution.total_fees) * 100}%` }"></div>
                    <span class="mt-2 text-xs text-gray-500 dark:text-gray-400">Unique</span>
                  </div>
                  <div class="flex flex-col items-center">
                    <div class="w-8 bg-green-500" :style="{ height: `${(feeDistribution.annual_fees / feeDistribution.total_fees) * 100}%` }"></div>
                    <span class="mt-2 text-xs text-gray-500 dark:text-gray-400">Annuel</span>
                  </div>
                  <div class="flex flex-col items-center">
                    <div class="w-8 bg-yellow-500" :style="{ height: `${(feeDistribution.semester_fees / feeDistribution.total_fees) * 100}%` }"></div>
                    <span class="mt-2 text-xs text-gray-500 dark:text-gray-400">Semestre</span>
                  </div>
                  <div class="flex flex-col items-center">
                    <div class="w-8 bg-purple-500" :style="{ height: `${(feeDistribution.monthly_fees / feeDistribution.total_fees) * 100}%` }"></div>
                    <span class="mt-2 text-xs text-gray-500 dark:text-gray-400">Mensuel</span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Monthly Revenue Chart -->
            <div class="p-6 bg-white rounded-lg shadow dark:bg-gray-800">
              <h3 class="mb-4 text-lg font-semibold text-gray-700 dark:text-gray-300">Revenus mensuels</h3>
              <div class="h-64">
                <!-- Exemple de graphique simple avec CSS -->
                <div class="flex items-end justify-between h-48 pt-4">
                  <div v-for="month in monthlyRevenue" :key="`${month.year}-${month.month}`" class="flex flex-col items-center">
                    <div
                      class="w-6 bg-indigo-500"
                      :style="{ height: `${(month.total / 15000) * 100}%` }"
                      :title="`${getMonthName(month.month)} ${month.year}: ${formatCurrency(month.total)}`"
                    ></div>
                    <span class="mt-2 text-xs text-gray-500 dark:text-gray-400">{{ getMonthName(month.month).substring(0, 3) }}</span>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Fee Status Overview -->
          <div class="p-6 bg-white rounded-lg shadow dark:bg-gray-800">
            <h3 class="mb-4 text-lg font-semibold text-gray-700 dark:text-gray-300">Statut des frais</h3>
            <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
              <div class="p-4 border rounded-lg dark:border-gray-700">
                <h4 class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">Total des frais</h4>
                <p class="text-2xl font-semibold text-gray-700 dark:text-gray-200">{{ feeDistribution.total_fees }}</p>
              </div>
              <div class="p-4 border rounded-lg dark:border-gray-700">
                <h4 class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">Frais actifs</h4>
                <p class="text-2xl font-semibold text-gray-700 dark:text-gray-200">{{ feeDistribution.active_fees }}</p>
              </div>
              <div class="p-4 border rounded-lg dark:border-gray-700">
                <h4 class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">Frais en retard</h4>
                <p class="text-2xl font-semibold text-gray-700 dark:text-gray-200">{{ feeDistribution.overdue_fees }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
