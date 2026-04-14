<script setup>
import { ref, watch } from 'vue';

const props = defineProps({
    placeholder: {
        type: String,
        default: 'Search...',
    },
    modelValue: {
        type: String,
        default: '',
    },
});

const emit = defineEmits(['update:modelValue', 'search']);

const query = ref(props.modelValue);
const isFocused = ref(false);

watch(query, (newValue) => {
    emit('update:modelValue', newValue);
    emit('search', newValue);
});

const handleInput = (event) => {
    query.value = event.target.value;
};

const clearSearch = () => {
    query.value = '';
    emit('search', '');
};
</script>

<template>
    <div class="relative">
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                          d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>
            <input
                type="text"
                :value="query"
                @input="handleInput"
                @focus="isFocused = true"
                @blur="isFocused = false"
                class="block w-full pl-10 pr-10 py-3 border border-gray-300 rounded-lg leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition-all duration-200"
                :placeholder="placeholder"
            />
            <div v-if="query" class="absolute inset-y-0 right-0 pr-3 flex items-center">
                <button @click="clearSearch" 
                        class="text-gray-400 hover:text-gray-600 transition-colors">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>
        
        <!-- Focus Ring Effect -->
        <div v-if="isFocused" 
             class="absolute inset-0 rounded-lg bg-blue-100 opacity-20 pointer-events-none animate-pulse"></div>
    </div>
</template>
