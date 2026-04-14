<script setup>
import { Head } from '@inertiajs/vue3';
import { ref, onMounted } from 'vue';
import axios from 'axios';
import FAQCard from '@/Components/FAQCard.vue';
import SearchBar from '@/Components/SearchBar.vue';

const props = defineProps({
    topFaqs: Array,
    categories: Array,
});

const searchQuery = ref('');
const searchResults = ref([]);
const isSearching = ref(false);

const searchFAQs = async (query) => {
    if (!query.trim()) {
        searchResults.value = [];
        isSearching.value = false;
        return;
    }

    isSearching.value = true;
    try {
        const response = await axios.get('/api/faqs', {
            params: { search: query }
        });
        searchResults.value = response.data.faqs;
    } catch (error) {
        console.error('Search error:', error);
    } finally {
        isSearching.value = false;
    }
};

const handleSearch = (query) => {
    searchQuery.value = query;
    searchFAQs(query);
};
</script>

<template>
    <Head title="FAQ Management System" />
    
    <div class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-purple-50">
        <!-- Hero Section -->
        <div class="relative overflow-hidden bg-gradient-to-r from-blue-600 to-purple-600 text-white">
            <div class="absolute inset-0 bg-black opacity-10"></div>
            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
                <div class="text-center">
                    <h1 class="text-4xl md:text-6xl font-bold mb-6 animate-fade-in">
                        FAQ Management System
                    </h1>
                    <p class="text-xl md:text-2xl mb-8 text-blue-100">
                        Find answers to frequently asked questions quickly and easily
                    </p>
                    <div class="max-w-2xl mx-auto">
                        <SearchBar @search="handleSearch" placeholder="Search for FAQs..." />
                    </div>
                </div>
            </div>
        </div>

        <!-- Search Results -->
        <div v-if="isSearching" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="text-center">
                <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
                <p class="mt-2 text-gray-600">Searching...</p>
            </div>
        </div>

        <div v-else-if="searchResults.length > 0" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Search Results</h2>
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                <FAQCard v-for="faq in searchResults" :key="faq.id" :faq="faq" />
            </div>
        </div>

        <div v-else-if="searchQuery && !isSearching" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="text-center text-gray-600">
                <p>No FAQs found matching your search.</p>
            </div>
        </div>

        <!-- Main Content (when not searching) -->
        <div v-if="!searchQuery">
            <!-- Categories Section -->
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
                <h2 class="text-3xl font-bold text-gray-800 mb-8 text-center">Browse by Category</h2>
                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    <div v-for="category in categories" :key="category.id" 
                         class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 p-6 border border-gray-100">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-xl font-semibold text-gray-800">{{ category.name }}</h3>
                            <span class="bg-blue-100 text-blue-800 text-sm font-medium px-3 py-1 rounded-full">
                                {{ category.faqs_count }} FAQs
                            </span>
                        </div>
                        <p v-if="category.description" class="text-gray-600 mb-4">{{ category.description }}</p>
                        <a :href="`/faqs?category=${category.id}`" 
                           class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium">
                            View FAQs
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Top FAQs Section -->
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
                <h2 class="text-3xl font-bold text-gray-800 mb-8 text-center">Featured FAQs</h2>
                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    <FAQCard v-for="faq in topFaqs" :key="faq.id" :faq="faq" />
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
@keyframes fade-in {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-fade-in {
    animation: fade-in 0.8s ease-out;
}
</style>
