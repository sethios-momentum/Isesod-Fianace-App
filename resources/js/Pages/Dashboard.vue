<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    totalFees: Number,
    activeFees: Number,
    overdueFees: Number,
    recentPayments: Array,
    feeDistribution: Object,
    monthlyRevenue: Object
});

const activeTab = ref('overview');

const formatCurrency = (value) => {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD'
    }).format(value);
};
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                    Finance Dashboard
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
                        Overview
                    </button>
                    <button
                        @click="activeTab = 'analytics'"
                        :class="{
                            'bg-indigo-600 text-white': activeTab === 'analytics',
                            'bg-gray-200 dark:bg-gray-700': activeTab !== 'analytics'
                        }"
                        class="px-4 py-2 text-sm rounded-lg transition"
                    >
                        Analytics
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
                                    <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">Total Fees</p>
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
                                    <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">Active Fees</p>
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
                                    <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">Overdue Fees</p>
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
                                    <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400">Recent Payments</p>
                                    <p class="text-2xl font-semibold text-gray-700 dark:text-gray-200">{{ recentPayments.length }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Payments Table -->
                    <div class="p-6 bg-white rounded-lg shadow dark:bg-gray-800">
                        <h3 class="mb-4 text-lg font-semibold text-gray-700 dark:text-gray-300">Recent Payments</h3>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-700">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase dark:text-gray-400">Student</th>
                                        <th scope="col" class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase dark:text-gray-400">Fee</th>
                                        <th scope="col" class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase dark:text-gray-400">Amount</th>
                                        <th scope="col" class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase dark:text-gray-400">Date</th>
                                        <th scope="col" class="px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-500 uppercase dark:text-gray-400">Status</th>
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
                                            <div class="text-sm text-gray-500 dark:text-gray-400">{{ new Date(payment.payment_date).toLocaleDateString() }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span :class="{
                                                'bg-green-100 text-green-800': payment.status === 'completed',
                                                'bg-yellow-100 text-yellow-800': payment.status === 'pending',
                                                'bg-red-100 text-red-800': payment.status === 'failed'
                                            }" class="inline-flex px-2 text-xs font-semibold leading-5 rounded-full">
                                                {{ payment.status }}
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
                            <h3 class="mb-4 text-lg font-semibold text-gray-700 dark:text-gray-300">Fee Distribution by Type</h3>
                            <div class="h-64">
                                <!-- Chart placeholder - integrate with Chart.js or similar -->
                                <div class="flex items-center justify-center h-full bg-gray-100 rounded dark:bg-gray-700">
                                    <p class="text-gray-500 dark:text-gray-400">Fee Distribution Chart</p>
                                </div>
                            </div>
                        </div>

                        <!-- Monthly Revenue Chart -->
                        <div class="p-6 bg-white rounded-lg shadow dark:bg-gray-800">
                            <h3 class="mb-4 text-lg font-semibold text-gray-700 dark:text-gray-300">Monthly Revenue</h3>
                            <div class="h-64">
                                <!-- Chart placeholder - integrate with Chart.js or similar -->
                                <div class="flex items-center justify-center h-full bg-gray-100 rounded dark:bg-gray-700">
                                    <p class="text-gray-500 dark:text-gray-400">Monthly Revenue Chart</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Fee Status Overview -->
                    <div class="p-6 bg-white rounded-lg shadow dark:bg-gray-800">
                        <h3 class="mb-4 text-lg font-semibold text-gray-700 dark:text-gray-300">Fee Status Overview</h3>
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                            <div v-for="(value, key) in feeDistribution" :key="key" class="p-4 border rounded-lg dark:border-gray-700">
                                <h4 class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-400 capitalize">{{ key.replace('_', ' ') }}</h4>
                                <p class="text-2xl font-semibold text-gray-700 dark:text-gray-200">{{ value }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
