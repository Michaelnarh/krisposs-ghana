<script setup>
import { ref } from 'vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import Modal from '@/Components/Modal.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';

defineProps({
    services: {
        type: Array,
        required: true
    }
});

// Form for creating/updating services
const form = useForm({
    id: null,
    name: '',
    description: '',
    image: null,
    image_url: '',
    public_id: ''
});

// Modal states
const showModal = ref(false);
const isEditMode = ref(false);
const imagePreview = ref(null);

// Open modal for creating a new service
const openCreateModal = () => {
    form.reset();
    isEditMode.value = false;
    imagePreview.value = null;
    showModal.value = true;
};

// Open modal for editing a service
const openEditModal = (service) => {
    form.id = service.id;
    form.name = service.name;
    form.description = service.description || '';
    form.image_url = service.image_url || '';
    form.public_id = service.public_id || '';
    isEditMode.value = true;
    imagePreview.value = service.image_url || null;
    showModal.value = true;
};

// Handle image selection
const handleImageChange = (e) => {
    const file = e.target.files[0];
    if (!file) return;
    
    form.image = file;
    
    // Create preview
    const reader = new FileReader();
    reader.onload = (e) => {
        imagePreview.value = e.target.result;
    };
    reader.readAsDataURL(file);
};

// Close modal
const closeModal = () => {
    showModal.value = false;
    form.clearErrors();
};

// Handle form submission
const submit = () => {
    const formData = new FormData();
    formData.append('name', form.name);
    formData.append('description', form.description);
    if (form.image) {
        formData.append('image', form.image);
    }

    if (isEditMode.value) {
        formData.append('_method', 'PUT');
        form.post(route('services.update', form.id), {
            data: formData,
            preserveScroll: true,
            onSuccess: () => closeModal(),
        });
    } else {
        form.post(route('services.store'), {
            data: formData,
            preserveScroll: true,
            onSuccess: () => closeModal(),
        });
    }
};

// Delete service
const deleteService = (id) => {
    if (confirm('Are you sure you want to delete this service?')) {
        router.delete(route('services.destroy', id), {
            preserveScroll: true,
        });
    }
};
</script>

<template>
    <Head :title="isEditMode ? 'Edit Service' : 'Services'" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Services
                </h2>
                <PrimaryButton @click="openCreateModal">
                    Add New Service
                </PrimaryButton>
            </div>
        </template>

        <div class="py-6">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <!-- Services Table -->
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Image
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Name
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Description
                                        </th>
                                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Actions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr v-for="service in services" :key="service.id">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <img :src="service.image_url" :alt="service.name" class="w-16 h-16 object-cover rounded">
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ service.name }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="text-sm text-gray-500">
                                                {{ service.description || 'N/A' }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <button @click="openEditModal(service)" class="text-indigo-600 hover:text-indigo-900 mr-4">
                                                Edit
                                            </button>
                                            <button @click="deleteService(service.id)" class="text-red-600 hover:text-red-900">
                                                Delete
                                            </button>
                                        </td>
                                    </tr>
                                    <tr v-if="services.length === 0">
                                        <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">
                                            No services found.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Create/Edit Service Modal -->
        <Modal :show="showModal" @close="closeModal" max-width="2xl">
            <div class="p-6">
                <h2 class="text-lg font-medium text-gray-900">
                    {{ isEditMode ? 'Edit Service' : 'Create New Service' }}
                </h2>

                <div class="mt-6">
                    <form @submit.prevent="submit">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <div class="mb-4">
                                    <InputLabel for="name" value="Name" />
                                    <TextInput
                                        id="name"
                                        v-model="form.name"
                                        type="text"
                                        class="mt-1 block w-full"
                                        required
                                        autofocus
                                    />
                                    <InputError :message="form.errors.name" class="mt-2" />
                                </div>

                                <div class="mb-4">
                                    <InputLabel for="description" value="Description" />
                                    <textarea
                                        id="description"
                                        v-model="form.description"
                                        class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                        rows="4"
                                    ></textarea>
                                    <InputError :message="form.errors.description" class="mt-2" />
                                </div>
                            </div>

                            <div>
                                <InputLabel value="Image" />
                                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md">
                                    <div class="space-y-1 text-center">
                                        <div class="flex justify-center">
                                            <div v-if="!imagePreview" class="space-y-1 text-center">
                                                <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                                </svg>
                                                <div class="flex text-sm text-gray-600">
                                                    <label for="image-upload" class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-indigo-500">
                                                        <span>Upload an image</span>
                                                        <input id="image-upload" name="image-upload" type="file" class="sr-only" @change="handleImageChange" accept="image/*" />
                                                    </label>
                                                    <p class="pl-1">or drag and drop</p>
                                                </div>
                                                <p class="text-xs text-gray-500">
                                                    PNG, JPG, GIF up to 10MB
                                                </p>
                                            </div>
                                            <div v-else class="relative">
                                                <img :src="imagePreview" :alt="form.name" class="h-48 w-auto object-cover rounded">
                                                <button @click="imagePreview = null; form.image = null" class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full p-1 hover:bg-red-600">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <InputError :message="form.errors.image" class="mt-2" />
                            </div>
                        </div>

                        <div class="flex justify-end mt-6">
                            <button
                                type="button"
                                @click="closeModal"
                                class="mr-4 px-4 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50"
                            >
                                Cancel
                            </button>
                            <PrimaryButton :disabled="form.processing">
                                {{ isEditMode ? 'Update' : 'Create' }}
                            </PrimaryButton>
                        </div>
                    </form>
                </div>
            </div>
        </Modal>
    </AuthenticatedLayout>
</template>

<style scoped>
/* Add any custom styles here */
</style>