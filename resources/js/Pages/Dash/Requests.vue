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
    requests: {
        type: Array,
        required: true
    },
    products: {
        type: Array,
        required: true
    },
    services: {
        type: Array,
        required: true
    }
});

// Form for creating/updating requests
const form = useForm({
    id: null,
    title: '',
    message: '',
    quantity: 1,
    product_id: '',
    service_id: ''
});

// Modal states
const showModal = ref(false);
const isEditMode = ref(false);

// Open modal for creating a new request
const openCreateModal = () => {
    form.reset();
    form.quantity = 1;
    isEditMode.value = false;
    showModal.value = true;
};

// Open modal for editing a request
const openEditModal = (request) => {
    form.id = request.id;
    form.title = request.title;
    form.message = request.message || '';
    form.quantity = request.quantity || 1;
    form.product_id = request.product_id || '';
    form.service_id = request.service_id || '';
    isEditMode.value = true;
    showModal.value = true;
};

// Close modal
const closeModal = () => {
    showModal.value = false;
    form.clearErrors();
};

// Handle form submission
const submit = () => {
    if (isEditMode.value) {
        form.put(route('requests.update', form.id), {
            preserveScroll: true,
            onSuccess: () => closeModal(),
        });
    } else {
        form.post(route('requests.store'), {
            preserveScroll: true,
            onSuccess: () => closeModal(),
        });
    }
};

// Delete request
const deleteRequest = (id) => {
    if (confirm('Are you sure you want to delete this request?')) {
        router.delete(route('requests.destroy', id), {
            preserveScroll: true,
        });
    }
};

// Get product/service name by ID
const getProductName = (id) => {
    const product = props.products.find(p => p.id == id);
    return product ? product.name : 'N/A';
};

const getServiceName = (id) => {
    const service = props.services.find(s => s.id == id);
    return service ? service.name : 'N/A';
};
</script>

<template>
    <Head :title="isEditMode ? 'Edit Request' : 'Requests'" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    Requests/Messages
                </h2>
                <PrimaryButton @click="openCreateModal">
                    Create New Request
                </PrimaryButton>
            </div>
        </template>

        <div class="py-6">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <!-- Requests Table -->
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Title
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Product
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Service
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Quantity
                                        </th>
                                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Actions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr v-for="request in requests" :key="request.id">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ request.title }}
                                            </div>
                                            <div v-if="request.message" class="text-xs text-gray-500 mt-1">
                                                {{ request.message }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">
                                                {{ getProductName(request.product_id) }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">
                                                {{ getServiceName(request.service_id) }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">
                                                {{ request.quantity }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <button @click="openEditModal(request)" class="text-indigo-600 hover:text-indigo-900 mr-4">
                                                Edit
                                            </button>
                                            <button @click="deleteRequest(request.id)" class="text-red-600 hover:text-red-900">
                                                Delete
                                            </button>
                                        </td>
                                    </tr>
                                    <tr v-if="requests.length === 0">
                                        <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">
                                            No requests found.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Create/Edit Request Modal -->
        <Modal :show="showModal" @close="closeModal">
            <div class="p-6">
                <h2 class="text-lg font-medium text-gray-900">
                    {{ isEditMode ? 'Edit Request' : 'Create New Request' }}
                </h2>

                <div class="mt-6">
                    <form @submit.prevent="submit">
                        <div class="mb-4">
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

                        <div class="mb-4">
                            <InputLabel for="message" value="Message (Optional)" />
                            <textarea
                                id="message"
                                v-model="form.message"
                                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                rows="3"
                            ></textarea>
                            <InputError :message="form.errors.message" class="mt-2" />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <InputLabel for="product_id" value="Product" />
                                <select
                                    id="product_id"
                                    v-model="form.product_id"
                                    class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                >
                                    <option value="">Select a product</option>
                                    <option v-for="product in products" :key="product.id" :value="product.id">
                                        {{ product.name }}
                                    </option>
                                </select>
                                <InputError :message="form.errors.product_id" class="mt-2" />
                            </div>

                            <div>
                                <InputLabel for="service_id" value="Service (Optional)" />
                                <select
                                    id="service_id"
                                    v-model="form.service_id"
                                    class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                >
                                    <option value="">Select a service (optional)</option>
                                    <option v-for="service in services" :key="service.id" :value="service.id">
                                        {{ service.name }}
                                    </option>
                                </select>
                                <InputError :message="form.errors.service_id" class="mt-2" />
                            </div>
                        </div>

                        <div class="mb-4">
                            <InputLabel for="quantity" value="Quantity" />
                            <TextInput
                                id="quantity"
                                v-model.number="form.quantity"
                                type="number"
                                min="1"
                                class="mt-1 block w-32"
                                required
                            />
                            <InputError :message="form.errors.quantity" class="mt-2" />
                        </div>

                        <div class="flex justify-end">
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