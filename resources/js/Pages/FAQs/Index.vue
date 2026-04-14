<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import FAQCard from '@/Components/FAQCard.vue';
import SearchBar from '@/Components/SearchBar.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    faqs: Array,
    categories: Array,
});

const searchQuery = ref('');
const selectedCategory = ref('');

const handleSearch = (query) => {
    searchQuery.value = query;
    // Implement search functionality
};

const handleCategoryFilter = (categoryId) => {
    selectedCategory.value = categoryId;
    // Implement category filter
};

const deleteFAQ = (id) => {
    if (confirm('Are you sure you want to delete this FAQ?')) {
        router.delete(route('faqs.destroy', id));
    }
};
</script>

<template>
    <Head title="FAQs Management" />
    
    <AuthenticatedLayout>
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <div class="flex items-center justify-between mb-6">
                            <h1 class="text-2xl font-semibold text-gray-800">FAQs Management</h1>
                            <Link :href="route('faqs.create')" 
                                  class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                                Create New FAQ
                            </Link>
                        </div>

                        <!-- Search and Filter -->
                        <div class="flex flex-col md:flex-row gap-4 mb-6">
                            <div class="flex-1">
                                <SearchBar @search="handleSearch" placeholder="Search FAQs..." />
                            </div>
                            <select v-model="selectedCategory" @change="handleCategoryFilter(selectedCategory)"
                                    class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="">All Categories</option>
                                <option v-for="category in categories" :key="category.id" :value="category.id">
                                    {{ category.name }}
                                </option>
                            </select>
                        </div>

                        <!-- FAQs Grid -->
                        <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                            <div v-for="faq in faqs" :key="faq.id" 
                                 class="bg-gray-50 rounded-lg p-4 border border-gray-200 hover:shadow-md transition-shadow">
                                <div class="flex justify-between items-start mb-2">
                                    <span class="inline-block bg-blue-100 text-blue-800 text-xs font-medium px-2 py-1 rounded">
                                        {{ faq.category.name }}
                                    </span>
                                    <div class="flex space-x-2">
                                        <Link :href="route('faqs.edit', faq.id)"
                                              class="text-blue-600 hover:text-blue-800">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                                      d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                            </svg>
                                        </Link>
                                        <button @click="deleteFAQ(faq.id)" 
                                                class="text-red-600 hover:text-red-800">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                                      d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                                <h3 class="font-medium text-gray-800 mb-2">{{ faq.question }}</h3>
                                <p class="text-gray-600 text-sm line-clamp-3">{{ faq.answer }}</p>
                            </div>
                        </div>

                        <div v-if="faqs.length === 0" class="text-center py-8 text-gray-500">
                            <p>No FAQs found. Create your first FAQ to get started.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
