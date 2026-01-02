<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { format } from 'date-fns';
import { PencilIcon, ArrowLeftIcon } from '@heroicons/vue/outline';

const props = defineProps({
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
    <Head :title="news.title" />

    <AuthenticatedLayout>
        <div class="py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="mb-6">
                    <Link 
                        :href="route('admin.news.index')" 
                        class="inline-flex items-center text-sm text-gray-600 hover:text-gray-900"
                    >
                        <ArrowLeftIcon class="h-4 w-4 mr-1" />
                        Back to News
                    </Link>
                </div>

                <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                    <div class="px-4 py-5 sm:px-6 flex justify-between items-center">
                        <div>
                            <h3 class="text-lg leading-6 font-medium text-gray-900">
                                {{ news.title }}
                            </h3>
                            <p class="mt-1 max-w-2xl text-sm text-gray-500">
                                Published on {{ formatDate(news.published_at || news.created_at) }} by {{ news.author || 'Unknown' }}
                            </p>
                        </div>
                        <div>
                            <Link 
                                :href="route('admin.news.edit', news.id)" 
                                class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                            >
                                <PencilIcon class="h-4 w-4 mr-2" />
                                Edit Article
                            </Link>
                        </div>
                    </div>
                    
                    <div class="border-t border-gray-200 px-4 py-5 sm:p-0">
                        <dl class="sm:divide-y sm:divide-gray-200">
                            <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                                <dt class="text-sm font-medium text-gray-500">
                                    Status
                                </dt>
                                <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                    <span 
                                        :class="{
                                            'bg-green-100 text-green-800': news.is_published,
                                            'bg-yellow-100 text-yellow-800': !news.is_published
                                        }" 
                                        class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full"
                                    >
                                        {{ news.is_published ? 'Published' : 'Draft' }}
                                    </span>
                                </dd>
                            </div>
                            
                            <div v-if="news.featured_image" class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                                <dt class="text-sm font-medium text-gray-500">
                                    Featured Image
                                </dt>
                                <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                    <img 
                                        :src="'/storage/' + news.featured_image" 
                                        :alt="news.title"
                                        class="h-48 w-auto object-cover rounded-md"
                                    />
                                </dd>
                            </div>
                            
                            <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                                <dt class="text-sm font-medium text-gray-500">
                                    Summary
                                </dt>
                                <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                    {{ news.summary || 'No summary provided.' }}
                                </dd>
                            </div>
                            
                            <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                                <dt class="text-sm font-medium text-gray-500">
                                    Content
                                </dt>
                                <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                    <div class="prose max-w-none" v-html="news.content"></div>
                                </dd>
                            </div>
                            
                            <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                                <dt class="text-sm font-medium text-gray-500">
                                    SEO Information
                                </dt>
                                <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2 space-y-4">
                                    <div>
                                        <h4 class="text-sm font-medium text-gray-700">Meta Title</h4>
                                        <p class="mt-1 text-gray-600">{{ news.meta_title || 'Not set' }}</p>
                                    </div>
                                    <div>
                                        <h4 class="text-sm font-medium text-gray-700">Meta Description</h4>
                                        <p class="mt-1 text-gray-600">{{ news.meta_description || 'Not set' }}</p>
                                    </div>
                                    <div>
                                        <h4 class="text-sm font-medium text-gray-700">Meta Keywords</h4>
                                        <p class="mt-1 text-gray-600">{{ news.meta_keywords || 'Not set' }}</p>
                                    </div>
                                </dd>
                            </div>
                            
                            <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                                <dt class="text-sm font-medium text-gray-500">
                                    Timestamps
                                </dt>
                                <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2 space-y-2">
                                    <div class="flex">
                                        <span class="w-32 text-gray-500">Created:</span>
                                        <span>{{ formatDate(news.created_at) }}</span>
                                    </div>
                                    <div class="flex">
                                        <span class="w-32 text-gray-500">Updated:</span>
                                        <span>{{ formatDate(news.updated_at) }}</span>
                                    </div>
                                    <div v-if="news.deleted_at" class="flex">
                                        <span class="w-32 text-gray-500">Deleted:</span>
                                        <span class="text-red-600">{{ formatDate(news.deleted_at) }}</span>
                                    </div>
                                </dd>
                            </div>
                        </dl>
                    </div>
                </div>
                
                <div class="mt-6 flex justify-end">
                    <Link 
                        :href="route('admin.news.edit', news.id)" 
                        class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                    >
                        <PencilIcon class="h-4 w-4 mr-2" />
                        Edit Article
                    </Link>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
