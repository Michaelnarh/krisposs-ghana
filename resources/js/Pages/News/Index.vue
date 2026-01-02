<script setup>
import { Head, Link } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';
import { format } from 'date-fns';

defineProps({
    news: {
        type: Object,
        required: true,
    },
});

const formatDate = (dateString) => {
    return format(new Date(dateString), 'MMMM d, yyyy');
};
</script>

<template>
    <Head title="Latest News" />
    
    <MainLayout>
        <!-- Hero Section -->
        <div class="bg-blue-700 text-white">
            <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
                <div class="text-center">
                    <h1 class="text-4xl font-extrabold tracking-tight sm:text-5xl md:text-6xl">
                        Latest News & Updates
                    </h1>
                    <p class="mt-3 max-w-md mx-auto text-base text-blue-100 sm:text-lg md:mt-5 md:text-xl md:max-w-3xl">
                        Stay informed with the latest news, announcements, and updates from our team.
                    </p>
                </div>
            </div>
        </div>

        <!-- News List -->
        <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
            <div v-if="news.data.length > 0" class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                <div v-for="item in news.data" :key="item.id" class="flex flex-col rounded-lg shadow-lg overflow-hidden">
                    <div class="flex-shrink-0">
                        <Link :href="route('news.show', item.slug)">
                            <img 
                                v-if="item.featured_image" 
                                class="h-48 w-full object-cover" 
                                :src="'/storage/' + item.featured_image" 
                                :alt="item.title"
                            >
                            <div v-else class="h-48 w-full bg-gray-200 flex items-center justify-center">
                                <span class="text-gray-400">No Image</span>
                            </div>
                        </Link>
                    </div>
                    <div class="flex-1 bg-white p-6 flex flex-col justify-between">
                        <div class="flex-1">
                            <p class="text-sm font-medium text-blue-600">
                                {{ formatDate(item.published_at || item.created_at) }}
                            </p>
                            <Link :href="route('news.show', item.slug)" class="block mt-2">
                                <h3 class="text-xl font-semibold text-gray-900">
                                    {{ item.title }}
                                </h3>
                                <p class="mt-3 text-base text-gray-500 line-clamp-3">
                                    {{ item.summary || item.content.substring(0, 150) + '...' }}
                                </p>
                            </Link>
                        </div>
                        <div class="mt-6 flex items-center">
                            <div class="flex-shrink-0">
                                <span class="sr-only">{{ item.author || 'Admin' }}</span>
                                <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-medium">
                                    {{ (item.author || 'A')[0].toUpperCase() }}
                                </div>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-gray-900">
                                    {{ item.author || 'Admin' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- No news message -->
            <div v-else class="text-center py-12">
                <svg
                    class="mx-auto h-12 w-12 text-gray-400"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    aria-hidden="true"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"
                    />
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">No news articles yet</h3>
                <p class="mt-1 text-sm text-gray-500">Check back later for updates.</p>
            </div>

            <!-- Pagination -->
            <div v-if="news.data.length > 0" class="mt-12">
                <nav class="flex items-center justify-between border-t border-gray-200 px-4 sm:px-0">
                    <div class="-mt-px flex w-0 flex-1">
                        <Link 
                            v-if="news.prev_page_url"
                            :href="news.prev_page_url"
                            class="inline-flex items-center border-t-2 border-transparent pt-4 pr-1 text-sm font-medium text-gray-500 hover:border-gray-300 hover:text-gray-700"
                        >
                            <svg class="mr-3 h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M18 10a.75.75 0 01-.75.75H4.66l2.1 1.95a.75.75 0 11-1.02 1.1l-3.5-3.25a.75.75 0 010-1.1l3.5-3.25a.75.75 0 111.02 1.1l-2.1 1.95h12.59A.75.75 0 0118 10z" clip-rule="evenodd" />
                            </svg>
                            Previous
                        </Link>
                    </div>
                    <div class="hidden md:-mt-px md:flex">
                        <template v-for="(link, index) in news.links" :key="index">
                            <Link 
                                v-if="link.url && !link.active && link.label !== '&laquo; Previous' && link.label !== 'Next &raquo;'"
                                :href="link.url"
                                class="inline-flex items-center border-t-2 border-transparent px-4 pt-4 text-sm font-medium text-gray-500 hover:border-gray-300 hover:text-gray-700"
                                :class="{ 'border-blue-500 text-blue-600': link.active }"
                                v-html="link.label"
                            ></Link>
                            <span 
                                v-else-if="!link.url && link.label !== '...'"
                                class="inline-flex items-center border-t-2 border-transparent px-4 pt-4 text-sm font-medium text-gray-300"
                                v-html="link.label"
                            ></span>
                        </template>
                    </div>
                    <div class="-mt-px flex w-0 flex-1 justify-end">
                        <Link 
                            v-if="news.next_page_url"
                            :href="news.next_page_url"
                            class="inline-flex items-center border-t-2 border-transparent pt-4 pl-1 text-sm font-medium text-gray-500 hover:border-gray-300 hover:text-gray-700"
                        >
                            Next
                            <svg class="ml-3 h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M2 10a.75.75 0 01.75-.75h12.59l-2.1-1.95a.75.75 0 111.02-1.1l3.5 3.25a.75.75 0 010 1.1l-3.5 3.25a.75.75 0 11-1.02-1.1l2.1-1.95H2.75A.75.75 0 012 10z" clip-rule="evenodd" />
                            </svg>
                        </Link>
                    </div>
                </nav>
            </div>
        </div>
    </MainLayout>
</template>
