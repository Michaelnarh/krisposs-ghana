<script setup>
import { Head } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import NewsForm from './Form.vue';

defineProps({
    news: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <Head :title="`Edit: ${news.title}`" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Edit: {{ news.title }}
                </h2>
            </div>
        </template>

        <div class="py-6">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <NewsForm :news="news" />
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
