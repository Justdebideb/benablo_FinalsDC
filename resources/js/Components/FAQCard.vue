<script setup>
import { ref } from 'vue';

const props = defineProps({
    faq: {
        type: Object,
        required: true,
    },
});

const isExpanded = ref(false);

const toggleExpanded = () => {
    isExpanded.value = !isExpanded.value;
};
</script>

<template>
    <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 border border-gray-100 overflow-hidden">
        <div class="p-6">
            <!-- Category Badge -->
            <div class="flex items-center justify-between mb-3">
                <span class="inline-block bg-gradient-to-r from-blue-500 to-purple-500 text-white text-xs font-medium px-3 py-1 rounded-full">
                    {{ faq.category.name }}
                </span>
                <button @click="toggleExpanded" 
                        class="text-blue-600 hover:text-blue-800 transition-colors">
                    <svg class="w-5 h-5 transform transition-transform" 
                         :class="{ 'rotate-180': isExpanded }"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
            </div>
            
            <!-- Question -->
            <h3 class="text-lg font-semibold text-gray-800 mb-3">{{ faq.question }}</h3>
            
            <!-- Answer -->
            <div class="text-gray-600">
                <p :class="{ 'line-clamp-3': !isExpanded }">
                    {{ faq.answer }}
                </p>
            </div>
            
            <!-- Show More/Less Button -->
            <button v-if="faq.answer.length > 150" @click="toggleExpanded"
                    class="mt-3 text-blue-600 hover:text-blue-800 font-medium text-sm">
                {{ isExpanded ? 'Show Less' : 'Show More' }}
            </button>
        </div>
    </div>
</template>

<style scoped>
.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
