<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { PencilIcon, TrashIcon, PlusIcon, EyeIcon } from '@heroicons/vue/outline';
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';

const props = defineProps({
    news: {
        type: Object,
        required: true,
    },
});

const form = useForm({});

const deleteNews = (id) => {
    if (confirm('Are you sure you want to delete this news article?')) {
        router.delete(route('admin.news.destroy', id), {
            preserveScroll: true,
            onSuccess: () => {
                // Handle success (e.g., show a notification)
            },
        });
    }
};

const formatDate = (dateString) => {
    const options = { year: 'numeric', month: 'short', day: 'numeric' };
    return new Date(dateString).toLocaleDateString(undefined, options);
};
</script>

<template>
    <Head title="Manage News" />

    <AuthenticatedLayout>
        <template #header>  
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    News Management
                </h2>
                <Link
                    :href="route('admin.news.create')"
                    class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500 focus:bg-blue-700 active:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150"
                >
                    <PlusIcon class="h-4 w-4 mr-2" />
                    Add News
                </Link>
            </div>
        </template>

        <div class="py-6">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Title
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Author
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Published
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Status
                                    </th>
                                    <th scope="col" class="relative px-6 py-3">
                                        <span class="sr-only">Actions</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-for="item in news.data" :key="item.id">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div v-if="item.featured_image" class="flex-shrink-0 h-10 w-10">
                                                <img class="h-10 w-10 rounded-full object-cover" :src="'/storage/' + item.featured_image" :alt="item.title" />
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">
                                                    {{ item.title }}
                                                </div>
                                                <div class="text-sm text-gray-500">
                                                    {{ formatDate(item.created_at) }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ item.author }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ item.published_at ? formatDate(item.published_at) : 'Draft' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span 
                                            :class="{
                                                'bg-green-100 text-green-800': item.is_published,
                                                'bg-yellow-100 text-yellow-800': !item.is_published
                                            }" 
                                            class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full"
                                        >
                                            {{ item.is_published ? 'Published' : 'Draft' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <div class="flex justify-end space-x-2">
                                            <Link 
                                                :href="route('news.show', item.slug)" 
                                                class="text-blue-600 hover:text-blue-900 mr-2"
                                                target="_blank"
                                            >
                                                <EyeIcon class="h-5 w-5" />
                                            </Link>
                                            <Link 
                                                :href="route('admin.news.edit', item.id)" 
                                                class="text-indigo-600 hover:text-indigo-900 mr-2"
                                            >
                                                <PencilIcon class="h-5 w-5" />
                                            </Link>
                                            <button 
                                                @click="deleteNews(item.id)" 
                                                class="text-red-600 hover:text-red-900"
                                            >
                                                <TrashIcon class="h-5 w-5" />
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-if="news.data.length === 0">
                                    <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">
                                        No news articles found.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <div class="px-6 py-4 flex items-center justify-between border-t border-gray-200">
                        <div class="flex-1 flex justify-between sm:hidden">
                            <Link 
                                v-if="news.prev_page_url" 
                                :href="news.prev_page_url" 
                                class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50"
                            >
                                Previous
                            </Link>
                            <Link 
                                v-if="news.next_page_url" 
                                :href="news.next_page_url" 
                                class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50"
                            >
                                Next
                            </Link>
                        </div>
                        <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                            <div>
                                <p class="text-sm text-gray-700">
                                    Showing
                                    <span class="font-medium">{{ news.from || 0 }}</span>
                                    to
                                    <span class="font-medium">{{ news.to || 0 }}</span>
                                    of
                                    <span class="font-medium">{{ news.total }}</span>
                                    results
                                </p>
                            </div>
                            <div>
                                <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                                    <Link 
                                        v-for="(link, index) in news.links" 
                                        :key="index"
                                        :href="link.url || '#'"
                                        :class="{
                                            'bg-blue-50 border-blue-500 text-blue-600 z-10': link.active,
                                            'bg-white border-gray-300 text-gray-500 hover:bg-gray-50': !link.active && link.url,
                                            'bg-white border-gray-300 text-gray-300 cursor-not-allowed': !link.url
                                        }"
                                        class="relative inline-flex items-center px-4 py-2 border text-sm font-medium"
                                        v-html="link.label"
                                        :aria-current="link.active ? 'page' : undefined"
                                    ></Link>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
