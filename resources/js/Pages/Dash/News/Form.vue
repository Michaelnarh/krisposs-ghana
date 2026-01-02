<script setup>
import { useForm } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import TextArea from '@/Components/TextArea.vue';
import Checkbox from '@/Components/Checkbox.vue';
import { TrashIcon } from '@heroicons/vue/24/outline';

const props = defineProps({
    news: {
        type: Object,
        default: () => ({
            title: '',
            summary: '',
            content: '',
            featured_image: null,
            author: '',
            published_at: '',
            is_published: false,
            meta_title: '',
            meta_description: '',
            meta_keywords: '',
        }),
    },
});

const form = useForm({
    title: props.news.title || '',
    summary: props.news.summary || '',
    content: props.news.content || '',
    featured_image: null,
    author: props.news.author || '',
    published_at: props.news.published_at || '',
    is_published: props.news.is_published || false,
    meta_title: props.news.meta_title || '',
    meta_description: props.news.meta_description || '',
    meta_keywords: props.news.meta_keywords || '',
    remove_image: false,
});

const previewImage = ref(props.news.featured_image ? `/storage/${props.news.featured_image}` : null);

const handleImageUpload = (event) => {
    const file = event.target.files[0];
    if (file) {
        form.featured_image = file;
        previewImage.value = URL.createObjectURL(file);
        form.remove_image = false;
    }
};

const removeImage = () => {
    form.featured_image = null;
    previewImage.value = null;
    form.remove_image = true;
};

const submit = () => {
    if (props.news.id) {
        form.put(route('admin.news.update', props.news.id), {
            preserveScroll: true,
            onSuccess: () => form.reset(),
        });
    } else {
        form.post(route('admin.news.store'), {
            preserveScroll: true,
            onSuccess: () => form.reset(),
        });
    }
};

// Watch for changes in the form's is_published to set published_at if needed
watch(() => form.is_published, (newVal) => {
    if (newVal && !form.published_at) {
        form.published_at = new Date().toISOString().slice(0, 16);
    }
});
</script>

<template>
    <form @submit.prevent="submit" class="space-y-6">
        <div class="bg-white shadow sm:rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg font-medium leading-6 text-gray-900">
                    {{ news.id ? 'Edit News Article' : 'Create New Article' }}
                </h3>
                
                <!-- Title -->
                <div class="mt-6">
                    <InputLabel for="title" value="Title" />
                    <TextInput
                        id="title"
                        v-model="form.title"
                        type="text"
                        class="mt-1 block w-full"
                        required
                        autofocus
                    />
                    <InputError :message="form.errors.title" class="mt-2" />
                </div>

                <!-- Summary -->
                <div class="mt-6">
                    <InputLabel for="summary" value="Summary" />
                    <TextArea
                        id="summary"
                        v-model="form.summary"
                        class="mt-1 block w-full"
                        rows="3"
                        placeholder="A brief summary of the article..."
                    />
                    <p class="mt-2 text-sm text-gray-500">
                        A short summary that will be displayed in article listings.
                    </p>
                    <InputError :message="form.errors.summary" class="mt-2" />
                </div>

                <!-- Content -->
                <div class="mt-6">
                    <InputLabel for="content" value="Content" />
                    <div class="mt-1">
                        <textarea
                            id="content"
                            v-model="form.content"
                            rows="10"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                            required
                        ></textarea>
                    </div>
                    <p class="mt-2 text-sm text-gray-500">
                        The full content of your news article.
                    </p>
                    <InputError :message="form.errors.content" class="mt-2" />
                </div>

                <!-- Featured Image -->
                <div class="mt-6">
                    <InputLabel for="featured_image" value="Featured Image" />
                    
                    <div v-if="previewImage" class="mt-2">
                        <img :src="previewImage" alt="Featured Image Preview" class="h-48 w-auto object-cover rounded-md">
                        <button
                            type="button"
                            @click="removeImage"
                            class="mt-2 inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md text-red-700 bg-red-100 hover:bg-red-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500"
                        >
                            <TrashIcon class="h-4 w-4 mr-1" />
                            Remove Image
                        </button>
                    </div>
                    
                    <div v-else class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md">
                        <div class="space-y-1 text-center">
                            <svg
                                class="mx-auto h-12 w-12 text-gray-400"
                                stroke="currentColor"
                                fill="none"
                                viewBox="0 0 48 48"
                                aria-hidden="true"
                            >
                                <path
                                    d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                            </svg>
                            <div class="flex text-sm text-gray-600">
                                <label
                                    for="file-upload"
                                    class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500"
                                >
                                    <span>Upload a file</span>
                                    <input
                                        id="file-upload"
                                        name="file-upload"
                                        type="file"
                                        class="sr-only"
                                        @change="handleImageUpload"
                                        accept="image/*"
                                    />
                                </label>
                                <p class="pl-1">or drag and drop</p>
                            </div>
                            <p class="text-xs text-gray-500">PNG, JPG, GIF up to 2MB</p>
                        </div>
                    </div>
                    <InputError :message="form.errors.featured_image" class="mt-2" />
                </div>

                <!-- Author -->
                <div class="mt-6">
                    <InputLabel for="author" value="Author" />
                    <TextInput
                        id="author"
                        v-model="form.author"
                        type="text"
                        class="mt-1 block w-full"
                    />
                    <p class="mt-2 text-sm text-gray-500">
                        Leave empty to use your name.
                    </p>
                    <InputError :message="form.errors.author" class="mt-2" />
                </div>

                <!-- Publish Status -->
                <div class="mt-6">
                    <div class="flex items-start">
                        <div class="flex items-center h-5">
                            <Checkbox id="is_published" v-model:checked="form.is_published" />
                        </div>
                        <div class="ml-3 text-sm">
                            <label for="is_published" class="font-medium text-gray-700">Publish this article</label>
                            <p class="text-gray-500">Make this article visible to the public.</p>
                        </div>
                    </div>
                    <InputError :message="form.errors.is_published" class="mt-2" />
                </div>

                <!-- Publish Date -->
                <div v-if="form.is_published" class="mt-6">
                    <InputLabel for="published_at" value="Publish Date & Time" />>
                    <input
                        id="published_at"
                        v-model="form.published_at"
                        type="datetime-local"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                    >
                    <InputError :message="form.errors.published_at" class="mt-2" />
                </div>

                <!-- Meta Information -->
                <div class="mt-8 pt-8 border-t border-gray-200">
                    <h3 class="text-lg font-medium leading-6 text-gray-900">
                        SEO Settings
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        These settings help search engines understand your content.
                    </p>

                    <div class="mt-6">
                        <InputLabel for="meta_title" value="Meta Title" />
                        <TextInput
                            id="meta_title"
                            v-model="form.meta_title"
                            type="text"
                            class="mt-1 block w-full"
                            :placeholder="form.title || 'Article Title - Site Name'"
                        />
                        <p class="mt-2 text-sm text-gray-500">
                            If empty, the article title will be used.
                        </p>
                        <InputError :message="form.errors.meta_title" class="mt-2" />
                    </div>

                    <div class="mt-6">
                        <InputLabel for="meta_description" value="Meta Description" />
                        <TextArea
                            id="meta_description"
                            v-model="form.meta_description"
                            class="mt-1 block w-full"
                            rows="3"
                            :placeholder="form.summary || 'A brief description of the article'"
                        />
                        <p class="mt-2 text-sm text-gray-500">
                            A brief summary of the page's content, used by search engines.
                        </p>
                        <InputError :message="form.errors.meta_description" class="mt-2" />
                    </div>

                    <div class="mt-6">
                        <InputLabel for="meta_keywords" value="Meta Keywords" />
                        <TextInput
                            id="meta_keywords"
                            v-model="form.meta_keywords"
                            type="text"
                            class="mt-1 block w-full"
                            placeholder="keyword1, keyword2, keyword3"
                        />
                        <p class="mt-2 text-sm text-gray-500">
                            Comma-separated list of keywords (optional).
                        </p>
                        <InputError :message="form.errors.meta_keywords" class="mt-2" />
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="mt-8 pt-5 border-t border-gray-200">
                    <div class="flex justify-end">
                        <Link
                            :href="route('admin.news.index')"
                            class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                        >
                            Cancel
                        </Link>
                        <button
                            type="submit"
                            class="ml-3 inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
                            :disabled="form.processing"
                        >
                            {{ form.processing ? (news.id ? 'Updating...' : 'Creating...') : (news.id ? 'Update Article' : 'Create Article') }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</template>
