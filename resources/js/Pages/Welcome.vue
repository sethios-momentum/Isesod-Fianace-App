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

function handleImageError() {
    document.getElementById('screenshot-container')?.classList.add('!hidden');
    document.getElementById('features-card')?.classList.add('!row-span-1');
    document.getElementById('features-card-content')?.classList.add('!flex-row');
    document.getElementById('background')?.classList.add('!hidden');
}
</script>

<template>
    <Head title="Bienvenue sur Financia" />
    <div class="bg-gray-50 text-black/50 dark:bg-gray-900 dark:text-white/50">
        <img
            id="background"
            class="absolute left-0 top-0 w-full h-full object-cover opacity-10"
            src="/images/finance-bg.jpg"
            alt="Background financier"
        />
        <div
            class="relative flex min-h-screen flex-col items-center justify-center selection:bg-[#4F46E5] selection:text-white"
        >
            <div class="relative w-full max-w-2xl px-6 lg:max-w-7xl">
                <header
                    class="grid grid-cols-2 items-center gap-2 py-10 lg:grid-cols-3"
                >
                    <div class="flex lg:col-start-2 lg:justify-center">
                        <div class="flex items-center">
                            <svg class="h-12 w-auto text-indigo-600 lg:h-16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 2L3 7V17L12 22L21 17V7L12 2Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M12 22V12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M7 7L12 12L17 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span class="ml-2 text-2xl font-bold text-indigo-600">ISESOD FIN APP</span>
                        </div>
                    </div>
                    <nav v-if="canLogin" class="-mx-3 flex flex-1 justify-end">
                        <Link
                            v-if="$page.props.auth.user"
                            :href="route('dashboard')"
                            class="rounded-md px-3 py-2 text-black ring-1 ring-transparent transition hover:text-black/70 focus:outline-none focus-visible:ring-[#4F46E5] dark:text-white dark:hover:text-white/80 dark:focus-visible:ring-white"
                        >
                            Tableau de bord
                        </Link>

                        <template v-else>
                            <Link
                                :href="route('login')"
                                class="rounded-md px-3 py-2 text-black ring-1 ring-transparent transition hover:text-black/70 focus:outline-none focus-visible:ring-[#4F46E5] dark:text-white dark:hover:text-white/80 dark:focus-visible:ring-white"
                            >
                                Connexion
                            </Link>

                            <Link
                                v-if="canRegister"
                                :href="route('register')"
                                class="rounded-md px-3 py-2 text-black ring-1 ring-transparent transition hover:text-black/70 focus:outline-none focus-visible:ring-[#4F46E5] dark:text-white dark:hover:text-white/80 dark:focus-visible:ring-white"
                            >
                                Inscription
                            </Link>
                        </template>
                    </nav>
                </header>

                <main class="mt-6">
                    <div class="text-center mb-12">
                        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-4">
                            Maîtrisez vos finances simplement
                        </h1>
                        <p class="text-xl text-gray-600 dark:text-gray-300 max-w-3xl mx-auto">
                            Cette Application  vous aide à suivre vos Finace, gérer vos budgets .
                        </p>
                    </div>

                    <div class="grid gap-6 lg:grid-cols-2 lg:gap-8">
                        <a
                            href="#"
                            id="features-card"
                            class="flex flex-col items-start gap-6 overflow-hidden rounded-lg bg-white p-6 shadow-[0px_14px_34px_0px_rgba(0,0,0,0.08)] ring-1 ring-white/[0.05] transition duration-300 hover:text-black/70 hover:ring-black/20 focus:outline-none focus-visible:ring-[#4F46E5] md:row-span-3 lg:p-10 lg:pb-10 dark:bg-gray-800 dark:ring-gray-700 dark:hover:text-white/70 dark:hover:ring-gray-600 dark:focus-visible:ring-[#4F46E5]"
                        >
                            <div
                                id="screenshot-container"
                                class="relative flex w-full flex-1 items-stretch"
                            >
                                <img
                                    src="/images/dashboard-preview.png"
                                    alt="Aperçu du tableau de bord Financia"
                                    class="aspect-video h-full w-full flex-1 rounded-[10px] object-cover object-top drop-shadow-[0px_4px_34px_rgba(0,0,0,0.06)]"
                                    @error="handleImageError"
                                />
                                <div
                                    class="absolute -bottom-16 -left-16 h-40 w-[calc(100%+8rem)] bg-gradient-to-b from-transparent via-white to-white dark:via-gray-800 dark:to-gray-800"
                                ></div>
                            </div>

                            <div
                                class="relative flex items-center gap-6 lg:items-end"
                            >
                                <div
                                    id="features-card-content"
                                    class="flex items-start gap-6 lg:flex-col"
                                >
                                    <div
                                        class="flex size-12 shrink-0 items-center justify-center rounded-full bg-[#4F46E5]/10 sm:size-16"
                                    >
                                        <svg
                                            class="size-5 sm:size-6 text-[#4F46E5]"
                                            xmlns="http://www.w3.org/2000/svg"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                        >
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                        </svg>
                                    </div>

                                    <div class="pt-3 sm:pt-5 lg:pt-0">
                                        <h2
                                            class="text-xl font-semibold text-black dark:text-white"
                                        >
                                            Tableau de bord complet
                                        </h2>

                                        <p class="mt-4 text-sm/relaxed">
                                            Visualisez l'état de vos finances en un clin d'œil avec des graphiques clairs et des indicateurs personnalisés. Suivez vos revenus, dépenses et épargne en temps réel.
                                        </p>
                                    </div>
                                </div>

                                <svg
                                    class="size-6 shrink-0 stroke-[#4F46E5]"
                                    xmlns="http://www.w3.org/2000/svg"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke-width="1.5"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M4.5 12h15m0 0l-6.75-6.75M19.5 12l-6.75 6.75"
                                    />
                                </svg>
                            </div>
                        </a>

                        <a
                            href="#"
                            class="flex items-start gap-4 rounded-lg bg-white p-6 shadow-[0px_14px_34px_0px_rgba(0,0,0,0.08)] ring-1 ring-white/[0.05] transition duration-300 hover:text-black/70 hover:ring-black/20 focus:outline-none focus-visible:ring-[#4F46E5] lg:pb-10 dark:bg-gray-800 dark:ring-gray-700 dark:hover:text-white/70 dark:hover:ring-gray-600 dark:focus-visible:ring-[#4F46E5]"
                        >
                            <div
                                class="flex size-12 shrink-0 items-center justify-center rounded-full bg-[#4F46E5]/10 sm:size-16"
                            >
                                <svg
                                    class="size-5 sm:size-6 text-[#4F46E5]"
                                    xmlns="http://www.w3.org/2000/svg"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                >
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>

                            <div class="pt-3 sm:pt-5">
                                <h2
                                    class="text-xl font-semibold text-black dark:text-white"
                                >
                                    Gestion des budgets
                                </h2>

                                <p class="mt-4 text-sm/relaxed">
                                    Créez des budgets personnalisés par catégorie et recevez des alertes lorsque vous approchez de vos limites. Notre système intelligent vous aide à identifier vos tendances de dépenses.
                                </p>
                            </div>

                            <svg
                                class="size-6 shrink-0 self-center stroke-[#4F46E5]"
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke-width="1.5"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M4.5 12h15m0 0l-6.75-6.75M19.5 12l-6.75 6.75"
                                />
                            </svg>
                        </a>

                        <a
                            href="#"
                            class="flex items-start gap-4 rounded-lg bg-white p-6 shadow-[0px_14px_34px_0px_rgba(0,0,0,0.08)] ring-1 ring-white/[0.05] transition duration-300 hover:text-black/70 hover:ring-black/20 focus:outline-none focus-visible:ring-[#4F46E5] lg:pb-10 dark:bg-gray-800 dark:ring-gray-700 dark:hover:text-white/70 dark:hover:ring-gray-600 dark:focus-visible:ring-[#4F46E5]"
                        >
                            <div
                                class="flex size-12 shrink-0 items-center justify-center rounded-full bg-[#4F46E5]/10 sm:size-16"
                            >
                                <svg
                                    class="size-5 sm:size-6 text-[#4F46E5]"
                                    xmlns="http://www.w3.org/2000/svg"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                >
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                </svg>
                            </div>

                            <div class="pt-3 sm:pt-5">
                                <h2
                                    class="text-xl font-semibold text-black dark:text-white"
                                >
                                    Objectifs financiers
                                </h2>

                                <p class="mt-4 text-sm/relaxed">
                                    Définissez et suivez vos objectifs d'épargne, que ce soit pour des vacances, un achat important ou votre retraite. Nous vous montrons votre progression et vous suggérons des ajustements.
                                </p>
                            </div>

                            <svg
                                class="size-6 shrink-0 self-center stroke-[#4F46E5]"
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke-width="1.5"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M4.5 12h15m0 0l-6.75-6.75M19.5 12l-6.75 6.75"
                                />
                            </svg>
                        </a>

                        <div
                            class="flex items-start gap-4 rounded-lg bg-white p-6 shadow-[0px_14px_34px_0px_rgba(0,0,0,0.08)] ring-1 ring-white/[0.05] lg:pb-10 dark:bg-gray-800 dark:ring-gray-700"
                        >
                            <div
                                class="flex size-12 shrink-0 items-center justify-center rounded-full bg-[#4F46E5]/10 sm:size-16"
                            >
                                <svg
                                    class="size-5 sm:size-6 text-[#4F46E5]"
                                    xmlns="http://www.w3.org/2000/svg"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                >
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>

                            <div class="pt-3 sm:pt-5">
                                <h2
                                    class="text-xl font-semibold text-black dark:text-white"
                                >
                                    Sécurité et confidentialité
                                </h2>

                                <p class="mt-4 text-sm/relaxed">
                                    Vos données financières sont chiffrées de bout en bout. Nous utilisons des protocoles bancaires standards et ne partageons jamais vos informations avec des tiers.
                                </p>
                            </div>
                        </div>
                    </div>
                </main>

                <div class="my-16 text-center">
                    <Link
                        v-if="canRegister"
                        :href="route('register')"
                        class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                    >
                        Commencer gratuitement
                    </Link>
                </div>

                <footer
                    class="py-16 text-center text-sm text-black dark:text-white/70"
                >
                    Financia v{{ appVersion }} - Gestion financière simplifiée
                </footer>
            </div>
        </div>
    </div>
</template>
