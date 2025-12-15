<template>
  <MainLayout title="Contact Us">
    <!-- Hero Section -->
    <BannerSection
      title="Our Products"
      description="Quality products at affordable prices"
      image="assets/img/banner1.jpg"
    />

    <section class="py-16 px-6 md:px-12 bg-white text-center">
      <!-- Header -->
      <div class="mb-10">
        <p class="text-gray-500 mb-2">These items show what we make</p>
        <h2 class="text-3xl md:text-4xl font-serif font-semibold tracking-wide">
          Quality Products for your satisfaction
        </h2>
      </div>

      <!-- Product Grid -->
      <div
        class="grid gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 justify-center"
      >
        <div
          v-for="product in products"
          :key="product.id"
          class="bg-white rounded-2xl shadow-sm hover:shadow-md transition p-4 flex flex-col items-center"
        >
          <img
            :src="product.image_url"
            :alt="product.name"
            class="w-full h-64 object-contain mb-4"
          />
          <p class="text-gray-500 text-sm mb-1">{{ product.category?.name }}</p>
          <h3 class="text-gray-900 text-base font-medium mb-4 line-clamp-2">
            {{ product.name }}
          </h3>
          <button
            @click="openCreateModal(product)"
            class="border border-gray-300 text-blue-600 font-medium rounded-full px-6 py-2 hover:bg-blue-50 transition"
          >
            Get Price
          </button>
        </div>
      </div>
    </section>

    <!-- Request Modal -->
    <Modal :show="showModal" @close="closeModal" max-width="4xl">
      <div class="p-6">
        <h2 class="text-lg font-medium text-gray-900">
          Request Product
        </h2>

        <div class="mt-6">
          <form @submit.prevent="submit">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
              <!-- Left Column -->
              <div class="md:col-span-2 space-y-4">
                <div>
                  <InputLabel for="name" value="Product Name" />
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

                <div>
                  <InputLabel for="message" value="Message" />
                  <textarea
                    id="message"
                    v-model="form.message"
                    class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                    rows="4"
                    placeholder="Additional details about your request..."
                  ></textarea>
                  <InputError :message="form.errors.message" class="mt-2" />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <div>
                    <InputLabel for="category_id" value="Category" />
                    <select
                      id="category_id"
                      v-model="form.category_id"
                      class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                      required
                    >
                      <option value="">Select a category</option>
                      <option v-for="category in categories" :key="category.id" :value="category.id">
                        {{ category.name }}
                      </option>
                    </select>
                    <InputError :message="form.errors.category_id" class="mt-2" />
                  </div>

                  <div>
                    <InputLabel for="quantity" value="Quantity" />
                    <TextInput
                      id="quantity"
                      v-model="form.quantity"
                      type="number"
                      min="1"
                      class="mt-1 block w-full"
                      required
                    />
                    <InputError :message="form.errors.quantity" class="mt-2" />
                  </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <div>
                    <InputLabel for="full_name" value="Full Name" />
                    <TextInput
                      id="full_name"
                      v-model="form.full"
                      type="number"
                      min="1"
                      class="mt-1 block w-full"
                      required
                    />
                    <InputError :message="form.errors.category_id" class="mt-2" />
                  </div>

                  <div>
                    <InputLabel for="quantity" value="Quantity" />
                    <TextInput
                      id="quantity"
                      v-model="form.quantity"
                      type="number"
                      min="1"
                      class="mt-1 block w-full"
                      required
                    />
                    <InputError :message="form.errors.quantity" class="mt-2" />
                  </div>
                </div>

              </div>

              <!-- Right Column (for product image/info if needed) -->
              <div class="md:col-span-1">
                <div v-if="selectedProduct" class="bg-gray-50 p-4 rounded-lg">
                  <img
                    :src="selectedProduct.image_url"
                    :alt="selectedProduct.name"
                    class="w-full h-48 object-contain mb-4"
                  />
                  <h3 class="font-medium text-gray-900">{{ selectedProduct.name }}</h3>
                  <p class="text-sm text-gray-500 mt-1">{{ selectedProduct.category?.name }}</p>
                  <p class="text-sm text-gray-600 mt-2 line-clamp-3">
                    Requesting quote for this product
                  </p>
                </div>
                <div v-else class="bg-gray-50 p-4 rounded-lg flex items-center justify-center h-full">
                  <p class="text-gray-500 text-center">Select a product to request a quote</p>
                </div>
              </div>
            </div>

            <div class="flex justify-end mt-6 space-x-3">
              <button
                type="button"
                @click="closeModal"
                class="px-4 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 transition-colors"
              >
                Cancel
              </button>
              <PrimaryButton :disabled="form.processing">
                <span v-if="form.processing">Sending...</span>
                <span v-else>Send Request</span>
              </PrimaryButton>
            </div>
          </form>
        </div>
      </div>
    </Modal>
  </MainLayout>
</template>

<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import BannerSection from '@/Components/BannerSection.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import Modal from '@/Components/Modal.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import { ref, reactive } from "vue";
import { useForm } from '@inertiajs/vue3';

const { products, categories = [] } = defineProps({
  products: Array,
  categories: {
    type: Array,
    default: () => []
  }
});

const showModal = ref(false);
const selectedProduct = ref(null);

// Initialize form using Inertia's useForm
const form = useForm({
  name: '',
  message: '',
  category_id: '',
  quantity: 1,
  product_id: null,
  full_name:'',
  contact:''
});

// Open modal with product data
const openCreateModal = (product) => {
  form.reset();
  
  if (product) {
    selectedProduct.value = product;
    form.name = product.name;
    form.category_id = product.category_id || '';
    form.product_id = product.id;
  }
  
  showModal.value = true;
};

// Close modal and reset
const closeModal = () => {
  showModal.value = false;
  selectedProduct.value = null;
  form.reset();
  form.clearErrors();
};

// Handle form submission
const submit = () => {
  // You might want to adjust the route based on your backend
  form.post(route('requests.store'), {
    preserveScroll: true,
    onSuccess: () => {
      closeModal();
      // You could add a success notification here
      alert('Request submitted successfully!');
    },
    onError: (errors) => {
      console.error('Submission errors:', errors);
    }
  });
};
</script>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.line-clamp-3 {
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>