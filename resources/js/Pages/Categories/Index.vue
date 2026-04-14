<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    categories: Array,
});

const deleteCategory = (id) => {
    if (confirm('Are you sure you want to delete this category? This action cannot be undone.')) {
        router.delete(route('categories.destroy', id));
    }
};
</script>

<template>
    <Head title="Categories Management" />
    
    <AuthenticatedLayout>
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <div class="flex items-center justify-between mb-6">
                            <h1 class="text-2xl font-semibold text-gray-800">Categories Management</h1>
                            <Link :href="route('categories.create')" 
                                  class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                                Create New Category
                            </Link>
                        </div>

                        <!-- Categories Grid -->
                        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                            <div v-for="category in categories" :key="category.id" 
                                 class="bg-gradient-to-br from-blue-50 to-purple-50 rounded-lg p-6 border border-gray-200 hover:shadow-lg transition-shadow">
                                <div class="flex justify-between items-start mb-4">
                                    <h3 class="text-xl font-semibold text-gray-800">{{ category.name }}</h3>
                                    <div class="flex space-x-2">
                                        <Link :href="route('categories.edit', category.id)"
                                              class="text-blue-600 hover:text-blue-800">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                                      d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                            </svg>
                                        </Link>
                                        <button @click="deleteCategory(category.id)" 
                                                class="text-red-600 hover:text-red-800">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                                      d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                                <p v-if="category.description" class="text-gray-600 mb-4">{{ category.description }}</p>
                                <p v-else class="text-gray-400 italic mb-4">No description available</p>
                                <div class="flex items-center justify-between">
                                    <span class="bg-blue-100 text-blue-800 text-sm font-medium px-3 py-1 rounded-full">
                                        {{ category.faqs_count }} FAQs
                                    </span>
                                    <Link :href="route('faqs.index', { category: category.id })"
                                          class="text-blue-600 hover:text-blue-800 font-medium text-sm">
                                        View FAQs
                                    </Link>
                                </div>
                            </div>
                        </div>

                        <div v-if="categories.length === 0" class="text-center py-8 text-gray-500">
                            <p>No categories found. Create your first category to get started.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
