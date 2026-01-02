<script setup>
import { Head, Link } from '@inertiajs/vue3';
import MainLayout from '@/Layouts/MainLayout.vue';
import { format } from 'date-fns';

defineProps({
    news: {
        type: Object,
        required: true,
    },
    relatedNews: {
        type: Array,
        default: () => [],
    },
});

const formatDate = (dateString) => {
    return format(new Date(dateString), 'MMMM d, yyyy');
};

const shareOnSocialMedia = (platform) => {
    const url = encodeURIComponent(window.location.href);
    const title = encodeURIComponent(document.title);
    const text = encodeURIComponent(document.querySelector('meta[name="description"]')?.content || '');
    
    let shareUrl = '';
    
    switch (platform) {
        case 'facebook':
            shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${url}`;
            break;
        case 'twitter':
            shareUrl = `https://twitter.com/intent/tweet?url=${url}&text=${title}`;
            break;
        case 'linkedin':
            shareUrl = `https://www.linkedin.com/shareArticle?mini=true&url=${url}&title=${title}&summary=${text}`;
            break;
        case 'whatsapp':
            shareUrl = `https://wa.me/?text=${title}%20${url}`;
            break;
    }
    
    if (shareUrl) {
        window.open(shareUrl, '_blank', 'width=600,height=400');
    }
};
</script>

<template>
    <Head :title="news.title">
        <meta name="description" :content="news.meta_description || news.summary">
        <meta name="keywords" :content="news.meta_keywords">
        <meta property="og:title" :content="news.meta_title || news.title">
        <meta property="og:description" :content="news.meta_description || news.summary">
        <meta property="og:type" content="article">
        <meta property="og:url" :content="route('news.show', news.slug)">
        <meta v-if="news.featured_image" property="og:image" :content="'/storage/' + news.featured_image">
        <meta name="twitter:card" content="summary_large_image">
    </Head>
    
    <MainLayout>
        <!-- Article Header -->
        <div class="bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <nav class="flex" aria-label="Breadcrumb">
                    <ol role="list" class="flex items-center space-x-4">
                        <li>
                            <div class="flex">
                                <Link :href="route('home')" class="text-gray-400 hover:text-gray-500">
                                    <span class="sr-only">Home</span>
                                    <svg class="h-5 w-5 flex-shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M9.293 2.293a1 1 0 011.414 0l7 7A1 1 0 0117 11h-1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-3a1 1 0 00-1-1H9a1 1 0 00-1 1v3a1 1 0 01-1 1H5a1 1 0 01-1-1v-6H3a1 1 0 01-.707-1.707l7-7z" clip-rule="evenodd" />
                                    </svg>
                                </Link>
                            </div>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <svg class="h-5 w-5 flex-shrink-0 text-gray-300" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" />
                                </svg>
                                <Link :href="route('news.index')" class="ml-4 text-sm font-medium text-gray-500 hover:text-gray-700">News</Link>
                            </div>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <svg class="h-5 w-5 flex-shrink-0 text-gray-300" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" />
                                </svg>
                                <span class="ml-4 text-sm font-medium text-gray-500" aria-current="page">{{ news.title }}</span>
                            </div>
                        </li>
                    </ol>
                </nav>
            </div>
        </div>

        <!-- Article Content -->
        <article class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="lg:grid lg:grid-cols-12 lg:gap-8">
                <div class="lg:col-span-8">
                    <!-- Article Header -->
                    <header class="mb-8">
                        <h1 class="text-3xl font-extrabold tracking-tight text-gray-900 sm:text-4xl">
                            {{ news.title }}
                        </h1>
                        <div class="mt-4 flex items-center">
                            <div class="flex-shrink-0">
                                <span class="sr-only">{{ news.author || 'Admin' }}</span>
                                <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-medium">
                                    {{ (news.author || 'A')[0].toUpperCase() }}
                                </div>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-gray-900">
                                    {{ news.author || 'Admin' }}
                                </p>
                                <div class="flex space-x-1 text-sm text-gray-500">
                                    <time :datetime="news.published_at || news.created_at">
                                        {{ formatDate(news.published_at || news.created_at) }}
                                    </time>
                                    <span aria-hidden="true">&middot;</span>
                                    <span>{{ Math.ceil(news.content.split(' ').length / 200) }} min read</span>
                                </div>
                            </div>
                        </div>
                    </header>

                    <!-- Featured Image -->
                    <div v-if="news.featured_image" class="mb-8">
                        <img 
                            class="w-full h-auto rounded-lg shadow-lg" 
                            :src="'/storage/' + news.featured_image" 
                            :alt="news.title"
                        >
                    </div>

                    <!-- Article Content -->
                    <div class="prose max-w-none">
                        <div v-html="news.content"></div>
                    </div>

                    <!-- Tags and Share Buttons -->
                    <div class="mt-12 pt-8 border-t border-gray-200">
                        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                            <div>
                                <h3 class="text-sm font-medium text-gray-500">Share this article</h3>
                                <div class="mt-2 flex space-x-4">
                                    <button 
                                        @click="shareOnSocialMedia('facebook')" 
                                        class="text-gray-400 hover:text-gray-500"
                                        aria-label="Share on Facebook"
                                    >
                                        <span class="sr-only">Facebook</span>
                                        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path fill-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                    <button 
                                        @click="shareOnSocialMedia('twitter')" 
                                        class="text-gray-400 hover:text-gray-500"
                                        aria-label="Share on Twitter"
                                    >
                                        <span class="sr-only">Twitter</span>
                                        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84" />
                                        </svg>
                                    </button>
                                    <button 
                                        @click="shareOnSocialMedia('linkedin')" 
                                        class="text-gray-400 hover:text-gray-500"
                                        aria-label="Share on LinkedIn"
                                    >
                                        <span class="sr-only">LinkedIn</span>
                                        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/>
                                        </svg>
                                    </button>
                                    <button 
                                        @click="shareOnSocialMedia('whatsapp')" 
                                        class="text-gray-400 hover:text-gray-500"
                                        aria-label="Share on WhatsApp"
                                    >
                                        <span class="sr-only">WhatsApp</span>
                                        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M17.498 14.382c-.301-.15-1.767-.867-2.04-.966-.273-.1-.473-.15-.673.149-.197.295-.771.964-.944 1.162-.175.195-.349.21-.646.075-.3-.15-1.263-.465-2.403-1.485-.888-.795-1.484-1.77-1.66-2.07-.174-.3-.019-.465.13-.615.136-.135.301-.345.451-.523.146-.18.194-.301.297-.496.1-.21.049-.375-.025-.524-.075-.15-.672-1.62-.922-2.206-.24-.584-.487-.51-.672-.51-.172-.015-.371-.015-.571-.015-.2 0-.524.074-.797.359-.273.3-1.045 1.02-1.045 2.475s1.07 2.865 1.219 3.075c.149.195 2.104 3.195 5.1 4.485.714.3 1.27.489 1.704.625.714.227 1.365.195 1.879.121.574-.091 1.767-.721 2.016-1.426.255-.705.255-1.29.18-1.425-.074-.135-.27-.21-.571-.345m-5.446 7.443h-.016c-1.77 0-3.524-.48-5.055-1.38l-.36-.214-3.75.975 1.005-3.645-.239-.375a9.86 9.86 0 01-1.5-5.26c.015-5.445 4.5-9.885 10-9.885 2.654 0 5.145 1.035 7.021 2.91 1.875 1.859 2.909 4.35 2.909 6.99-.004 5.444-4.5 9.885-10 9.885M20.52 3.449C18.24 1.245 15.24 0 12.045 0 5.463 0 .104 5.334.101 11.893c-.031 1.598.3 3.147.94 4.625L0 24l6.335-1.652c1.746.943 3.71 1.444 5.71 1.447h.006c6.585 0 11.946-5.336 11.949-11.896 0-3.176-1.24-6.165-3.495-8.411"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            <div class="text-sm text-gray-500">
                                Last updated {{ formatDate(news.updated_at) }}
                            </div>
                        </div>
                    </div>

                    <!-- Author Bio -->
                    <div class="mt-12 pt-8 border-t border-gray-200">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <span class="sr-only">{{ news.author || 'Admin' }}</span>
                                <div class="h-12 w-12 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 text-xl font-medium">
                                    {{ (news.author || 'A')[0].toUpperCase() }}
                                </div>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-sm font-medium text-gray-900">
                                    {{ news.author || 'Admin' }}
                                </h3>
                                <p class="text-sm text-gray-500">
                                    {{ news.user?.name ? `Published by ${news.user.name}` : 'Published by our team' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <aside class="hidden lg:block lg:col-span-4">
                    <div class="sticky top-6 space-y-8">
                        <!-- Related Articles -->
                        <div v-if="relatedNews.length > 0" class="bg-gray-50 p-6 rounded-lg">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Related Articles</h3>
                            <div class="space-y-4">
                                <div v-for="item in relatedNews" :key="item.id" class="group">
                                    <Link :href="route('news.show', item.slug)" class="flex items-start">
                                        <div v-if="item.featured_image" class="flex-shrink-0 mr-4">
                                            <img class="h-16 w-16 rounded object-cover" :src="'/storage/' + item.featured_image" :alt="item.title">
                                        </div>
                                        <div>
                                            <h4 class="text-sm font-medium text-gray-900 group-hover:text-blue-600">
                                                {{ item.title }}
                                            </h4>
                                            <p class="mt-1 text-xs text-gray-500">
                                                {{ formatDate(item.published_at || item.created_at) }}
                                            </p>
                                        </div>
                                    </Link>
                                </div>
                            </div>
                        </div>

                        <!-- Newsletter Signup -->
                        <div class="bg-blue-50 p-6 rounded-lg">
                            <h3 class="text-lg font-medium text-gray-900 mb-2">Subscribe to our newsletter</h3>
                            <p class="text-sm text-gray-600 mb-4">
                                Get the latest news and updates delivered to your inbox.
                            </p>
                            <form class="space-y-3">
                                <div>
                                    <label for="email" class="sr-only">Email address</label>
                                    <input 
                                        id="email" 
                                        name="email" 
                                        type="email" 
                                        required 
                                        class="block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:ring-blue-500 focus:border-blue-500"
                                        placeholder="Enter your email"
                                    >
                                </div>
                                <button 
                                    type="submit" 
                                    class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                                >
                                    Subscribe
                                </button>
                            </form>
                        </div>
                    </div>
                </aside>
            </div>
        </article>

        <!-- Related Articles (Mobile) -->
        <div v-if="relatedNews.length > 0" class="lg:hidden bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto">
                <h3 class="text-lg font-medium text-gray-900 mb-6">Related Articles</h3>
                <div class="grid gap-6 sm:grid-cols-2">
                    <div v-for="item in relatedNews" :key="item.id" class="group">
                        <Link :href="route('news.show', item.slug)" class="flex flex-col h-full">
                            <div v-if="item.featured_image" class="aspect-w-16 aspect-h-9 mb-3">
                                <img class="w-full h-40 object-cover rounded-lg" :src="'/storage/' + item.featured_image" :alt="item.title">
                            </div>
                            <h4 class="text-base font-medium text-gray-900 group-hover:text-blue-600">
                                {{ item.title }}
                            </h4>
                            <p class="mt-1 text-sm text-gray-500">
                                {{ formatDate(item.published_at || item.created_at) }}
                            </p>
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </MainLayout>
</template>
