<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    canLogin: {
        type: Boolean,
    },
    canRegister: {
        type: Boolean,
    },
    laravelVersion: {
        type: String,
        required: true,
    },
    phpVersion: {
        type: String,
        required: true,
    },
});

function handleImageError() {
    document.getElementById('screenshot-container')?.classList.add('!hidden');
    document.getElementById('docs-card')?.classList.add('!row-span-1');
    document.getElementById('docs-card-content')?.classList.add('!flex-row');
    document.getElementById('background')?.classList.add('!hidden');
}
</script>

<template>
    <Head title="FAQ Management System" />
    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800">
        <div class="absolute inset-0 bg-gradient-to-br from-red-50 to-transparent opacity-50"></div>
        <div
            class="relative flex min-h-screen flex-col items-center justify-center selection:bg-[#FF2D20] selection:text-white"
        >
            <div class="relative w-full max-w-2xl px-6 lg:max-w-7xl">
                <header
                    class="grid grid-cols-2 items-center gap-2 py-10 lg:grid-cols-3"
                >
                    <div class="flex lg:col-start-2 lg:justify-center">
                        <div class="text-center">
                            <div class="mb-4">
                                <div class="inline-flex items-center justify-center w-16 h-16 bg-red-500 rounded-xl shadow-lg">
                                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                            </div>
                            <h1 class="text-4xl font-bold text-gray-900 lg:text-5xl dark:text-white">
                                FAQ Management
                            </h1>
                            <p class="mt-3 text-xl text-gray-600 dark:text-gray-300">
                                Professional FAQ System for Modern Teams
                            </p>
                            <div class="mt-2 flex items-center justify-center space-x-2">
                                <span class="px-3 py-1 text-xs font-semibold text-red-600 bg-red-100 rounded-full dark:text-red-400 dark:bg-red-900/30">
                                    Powered by Laravel
                                </span>
                                <span class="px-3 py-1 text-xs font-semibold text-green-600 bg-green-100 rounded-full dark:text-green-400 dark:bg-green-900/30">
                                    v2.0
                                </span>
                            </div>
                        </div>
                    </div>
                    <nav v-if="canLogin" class="-mx-3 flex flex-1 justify-end">
                        <Link
                            v-if="$page.props.auth.user"
                            :href="route('dashboard')"
                            class="inline-flex items-center px-4 py-2 bg-red-500 text-white font-medium rounded-lg shadow-md hover:bg-red-600 transition-colors focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                        >
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                            </svg>
                            Dashboard
                        </Link>

                        <template v-else>
                            <Link
                                :href="route('login')"
                                class="inline-flex items-center px-4 py-2 bg-white text-red-500 font-medium rounded-lg shadow-md hover:bg-gray-50 transition-colors border border-red-200 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                            >
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                                </svg>
                                Sign In
                            </Link>

                            <Link
                                v-if="canRegister"
                                :href="route('register')"
                                class="inline-flex items-center px-4 py-2 ml-3 text-red-500 font-medium rounded-lg hover:bg-red-50 transition-colors focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                            >
                                Register
                            </Link>
                        </template>
                    </nav>
                </header>

                <main class="mt-12">
                    <div class="text-center mb-16">
                        <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-6">
                            Streamline Your Customer Support
                        </h2>
                        <p class="text-xl text-gray-600 dark:text-gray-300 max-w-3xl mx-auto leading-relaxed">
                            Transform your customer support experience with our intelligent FAQ management system.
                            Reduce support tickets, improve customer satisfaction, and empower your team with powerful tools.
                        </p>

                        <div v-if="!canLogin" class="mt-8 flex flex-col sm:flex-row gap-4 justify-center">
                            <Link
                                :href="route('login')"
                                class="inline-flex items-center px-8 py-3 bg-red-500 text-white font-semibold rounded-lg shadow-lg hover:bg-red-600 transition-all transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                            >
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                                </svg>
                                Sign In to Dashboard
                            </Link>

                            <Link
                                v-if="canRegister"
                                :href="route('register')"
                                class="inline-flex items-center px-8 py-3 bg-white text-red-500 font-semibold rounded-lg shadow-lg hover:bg-gray-50 transition-all border-2 border-red-500 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                            >
                                Create Free Account
                            </Link>
                        </div>
                    </div>

                    <!-- Stats Section -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
                        <div class="text-center">
                            <div class="text-4xl font-bold text-red-500 mb-2">10K+</div>
                            <div class="text-gray-600 dark:text-gray-300">FAQs Managed</div>
                        </div>
                        <div class="text-center">
                            <div class="text-4xl font-bold text-red-500 mb-2">500+</div>
                            <div class="text-gray-600 dark:text-gray-300">Active Teams</div>
                        </div>
                        <div class="text-center">
                            <div class="text-4xl font-bold text-red-500 mb-2">99.9%</div>
                            <div class="text-gray-600 dark:text-gray-300">Uptime</div>
                        </div>
                    </div>

                    <!-- Features Grid -->
                    <div class="grid gap-8 lg:grid-cols-2 lg:gap-12">
                        <div
                            class="flex flex-col items-start gap-6 overflow-hidden rounded-2xl bg-white p-8 shadow-xl ring-1 ring-white/[0.05] transition duration-300 hover:shadow-2xl hover:ring-red-500/20 focus:outline-none focus-visible:ring-[#FF2D20] dark:bg-zinc-900 dark:ring-zinc-800 dark:hover:ring-zinc-700"
                        >
                            <div class="flex items-center gap-4">
                                <div
                                    class="flex size-14 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-red-500 to-red-600 shadow-lg"
                                >
                                    <svg
                                        class="size-7 text-white"
                                        xmlns="http://www.w3.org/2000/svg"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke="currentColor"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                                        />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">Easy Management</h3>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Intuitive interface</p>
                                </div>
                            </div>

                            <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                                Create, edit, and organize your FAQs with our user-friendly dashboard.
                                Bulk import, rich text editing, and media support make content management effortless.
                            </p>

                            <ul class="space-y-3 text-gray-600 dark:text-gray-300">
                                <li class="flex items-center">
                                    <svg class="w-5 h-5 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    Drag-and-drop interface
                                </li>
                                <li class="flex items-center">
                                    <svg class="w-5 h-5 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    Rich text editor
                                </li>
                                <li class="flex items-center">
                                    <svg class="w-5 h-5 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    Bulk operations
                                </li>
                            </ul>
                        </div>

                        <div
                            class="flex flex-col items-start gap-6 overflow-hidden rounded-2xl bg-white p-8 shadow-xl ring-1 ring-white/[0.05] transition duration-300 hover:shadow-2xl hover:ring-red-500/20 focus:outline-none focus-visible:ring-[#FF2D20] dark:bg-zinc-900 dark:ring-zinc-800 dark:hover:ring-zinc-700"
                        >
                            <div class="flex items-center gap-4">
                                <div
                                    class="flex size-14 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-blue-500 to-blue-600 shadow-lg"
                                >
                                    <svg
                                        class="size-7 text-white"
                                        xmlns="http://www.w3.org/2000/svg"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke="currentColor"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"
                                        />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">Advanced Analytics</h3>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Data-driven insights</p>
                                </div>
                            </div>

                            <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                                Gain valuable insights into your FAQ performance. Track user engagement,
                                identify knowledge gaps, and optimize your support strategy with comprehensive analytics.
                            </p>

                            <ul class="space-y-3 text-gray-600 dark:text-gray-300">
                                <li class="flex items-center">
                                    <svg class="w-5 h-5 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    Real-time statistics
                                </li>
                                <li class="flex items-center">
                                    <svg class="w-5 h-5 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    Search trend analysis
                                </li>
                                <li class="flex items-center">
                                    <svg class="w-5 h-5 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    Performance reports
                                </li>
                            </ul>
                        </div>

                        <div
                            class="flex flex-col items-start gap-6 overflow-hidden rounded-2xl bg-white p-8 shadow-xl ring-1 ring-white/[0.05] transition duration-300 hover:shadow-2xl hover:ring-red-500/20 focus:outline-none focus-visible:ring-[#FF2D20] dark:bg-zinc-900 dark:ring-zinc-800 dark:hover:ring-zinc-700"
                        >
                            <div class="flex items-center gap-4">
                                <div
                                    class="flex size-14 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-green-500 to-green-600 shadow-lg"
                                >
                                    <svg
                                        class="size-7 text-white"
                                        xmlns="http://www.w3.org/2000/svg"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke="currentColor"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"
                                        />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">Smart Organization</h3>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Hierarchical categories</p>
                                </div>
                            </div>

                            <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                                Organize your knowledge base with intelligent categorization.
                                Create nested structures, tags, and custom taxonomies for optimal content discovery.
                            </p>

                            <ul class="space-y-3 text-gray-600 dark:text-gray-300">
                                <li class="flex items-center">
                                    <svg class="w-5 h-5 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    Multi-level categories
                                </li>
                                <li class="flex items-center">
                                    <svg class="w-5 h-5 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    Custom tags system
                                </li>
                                <li class="flex items-center">
                                    <svg class="w-5 h-5 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    Auto-categorization
                                </li>
                            </ul>
                        </div>

                        <div
                            class="flex flex-col items-start gap-6 overflow-hidden rounded-2xl bg-white p-8 shadow-xl ring-1 ring-white/[0.05] transition duration-300 hover:shadow-2xl hover:ring-red-500/20 focus:outline-none focus-visible:ring-[#FF2D20] dark:bg-zinc-900 dark:ring-zinc-800 dark:hover:ring-zinc-700"
                        >
                            <div class="flex items-center gap-4">
                                <div
                                    class="flex size-14 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-purple-500 to-purple-600 shadow-lg"
                                >
                                    <svg
                                        class="size-7 text-white"
                                        xmlns="http://www.w3.org/2000/svg"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke="currentColor"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
                                        />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-xl font-bold text-gray-900 dark:text-white">Powerful Search</h3>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">AI-powered discovery</p>
                                </div>
                            </div>

                            <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                                Advanced search capabilities with natural language processing.
                                Users find exactly what they need with intelligent suggestions and contextual results.
                            </p>

                            <ul class="space-y-3 text-gray-600 dark:text-gray-300">
                                <li class="flex items-center">
                                    <svg class="w-5 h-5 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    Full-text search
                                </li>
                                <li class="flex items-center">
                                    <svg class="w-5 h-5 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    Smart suggestions
                                </li>
                                <li class="flex items-center">
                                    <svg class="w-5 h-5 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                    </svg>
                                    Advanced filtering
                                </li>
                            </ul>
                        </div>
                    </div>
                </main>

                <!-- CTA Section -->
                <div class="mt-20 text-center">
                    <div class="bg-gradient-to-r from-red-500 to-red-600 rounded-2xl p-12 shadow-2xl">
                        <h2 class="text-3xl font-bold text-white mb-4">
                            Ready to Transform Your Support?
                        </h2>
                        <p class="text-xl text-red-100 mb-8 max-w-2xl mx-auto">
                            Join thousands of teams already using our FAQ management system to deliver exceptional customer support.
                        </p>
                        <div v-if="!canLogin" class="flex flex-col sm:flex-row gap-4 justify-center">
                            <Link
                                :href="route('login')"
                                class="inline-flex items-center px-8 py-3 bg-white text-red-500 font-semibold rounded-lg shadow-lg hover:bg-gray-50 transition-all transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-red-500"
                            >
                                Start Free Trial
                            </Link>
                            <Link
                                :href="route('register')"
                                class="inline-flex items-center px-8 py-3 bg-red-600 text-white font-semibold rounded-lg shadow-lg hover:bg-red-700 transition-all border-2 border-red-400 transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-red-400 focus:ring-offset-2 focus:ring-offset-red-500"
                            >
                                Schedule Demo
                            </Link>
                        </div>
                    </div>
                </div>

                <footer
                    class="mt-20 py-12 border-t border-gray-200 dark:border-gray-700"
                >
                    <div class="text-center">
                        <div class="mb-4">
                            <div class="inline-flex items-center justify-center w-12 h-12 bg-red-500 rounded-xl mb-4">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">
                            FAQ Management System
                        </h3>
                        <p class="text-gray-600 dark:text-gray-400 mb-4">
                            Professional FAQ solution for modern businesses
                        </p>
                        <div class="flex items-center justify-center space-x-6 text-sm text-gray-500 dark:text-gray-400">
                            <span>Powered by Laravel v{{ laravelVersion }}</span>
                            <span>•</span>
                            <span>PHP v{{ phpVersion }}</span>
                            <span>•</span>
                            <span>© 2024 FAQ Management System</span>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
    </div>
</template>
