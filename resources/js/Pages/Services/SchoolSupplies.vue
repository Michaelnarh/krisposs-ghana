<template>
  <MainLayout title="School Supplies">
    <!-- Hero Section -->
    <div class="bg-primary-700">
      <div class="relative h-[430px]">
        <div class="absolute inset-0">
          <img
            class="w-full h-full object-cover object-top opacity-100"
            src="@/assets/img/banner1.jpg"
            alt="School Supplies"
          />
          <!-- <div class="absolute inset-0  mix-blend-multiply" aria-hidden="true"></div> -->
          
        <!-- DARK OVERLAY HERE -->
        <div class="absolute inset-0 bg-black/50 rounded-2xl"></div>
        </div>
        <div class="relative max-w-7xl mx-auto h-full flex items-center px-4 sm:px-6 lg:px-8">
          <div class="max-w-3xl">
            <h1 class="text-4xl font-extrabold tracking-tight text-white sm:text-5xl lg:text-6xl">School Supplies</h1>
            <p class="mt-6 text-xl text-primary-100 max-w-3xl">
              High-quality educational materials and resources for schools, teachers, and students at all levels.
            </p>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Content -->
    <div class="py-16 bg-gray-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="lg:flex lg:items-center lg:justify-between mb-12">
          <div class="flex-1 min-w-0">
            <h2 class="text-2xl font-bold text-gray-900 sm:text-3xl">Our School Supplies Catalog</h2>
            <p class="mt-2 text-lg text-gray-500">
              Browse our extensive collection of educational materials and school supplies
            </p>
          </div>
          <div class="mt-5 flex lg:mt-0 lg:ml-4">
            <div class="relative rounded-md shadow-sm">
              <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <SearchIcon class="h-5 w-5 text-gray-400" aria-hidden="true" />
              </div>
              <input
                v-model="searchQuery"
                type="text"
                class="focus:ring-primary-500 focus:border-primary-500 block w-full pl-10 sm:text-sm border-gray-300 rounded-md py-2"
                placeholder="Search products..."
              />
            </div>
            <div class="ml-3">
              <select 
                v-model="selectedCategory"
                class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm rounded-md"
              >
                <option value="all">All Categories</option>
                <option v-for="category in categories" :key="category.id" :value="category.id">
                  {{ category.name }}
                </option>
              </select>
            </div>
            <div class="ml-3 lg:hidden">
              <button
                type="button"
                class="inline-flex items-center p-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500"
                @click="mobileFiltersOpen = true"
              >
                <span class="sr-only">Filters</span>
                <AdjustmentsIcon class="h-5 w-5" aria-hidden="true" />
              </button>
            </div>
          </div>
        </div>

        <div class="lg:grid lg:grid-cols-4 lg:gap-8">
          <!-- Filters Sidebar -->
          <div class="hidden lg:block">
            <h3 class="text-sm font-medium text-gray-900 mb-4">Filter by</h3>
            
            <!-- Price Range -->
            <div class="border-b border-gray-200 pb-6">
              <h4 class="text-sm font-medium text-gray-900 mb-4">Price Range</h4>
              <div class="space-y-4">
                <div class="flex items-center">
                  <input
                    id="price-all"
                    v-model="selectedPriceRange"
                    value="all"
                    name="price"
                    type="radio"
                    class="h-4 w-4 border-gray-300 text-primary-600 focus:ring-primary-500"
                  />
                  <label for="price-all" class="ml-3 text-sm text-gray-600">All Prices</label>
                </div>
                <div class="flex items-center">
                  <input
                    id="price-1"
                    v-model="selectedPriceRange"
                    value="0-50"
                    name="price"
                    type="radio"
                    class="h-4 w-4 border-gray-300 text-primary-600 focus:ring-primary-500"
                  />
                  <label for="price-1" class="ml-3 text-sm text-gray-600">Under GHS 50</label>
                </div>
                <div class="flex items-center">
                  <input
                    id="price-2"
                    v-model="selectedPriceRange"
                    value="50-200"
                    name="price"
                    type="radio"
                    class="h-4 w-4 border-gray-300 text-primary-600 focus:ring-primary-500"
                  />
                  <label for="price-2" class="ml-3 text-sm text-gray-600">GHS 50 - GHS 200</label>
                </div>
                <div class="flex items-center">
                  <input
                    id="price-3"
                    v-model="selectedPriceRange"
                    value="200+"
                    name="price"
                    type="radio"
                    class="h-4 w-4 border-gray-300 text-primary-600 focus:ring-primary-500"
                  />
                  <label for="price-3" class="ml-3 text-sm text-gray-600">GHS 200+</label>
                </div>
              </div>
            </div>

            <!-- Categories -->
            <div class="border-b border-gray-200 py-6">
              <h4 class="text-sm font-medium text-gray-900 mb-4">Categories</h4>
              <div class="space-y-4">
                <div v-for="category in categories" :key="category.id" class="flex items-center">
                  <input
                    :id="`category-${category.id}`"
                    :value="category.id"
                    v-model="selectedCategories"
                    type="checkbox"
                    class="h-4 w-4 border-gray-300 rounded text-primary-600 focus:ring-primary-500"
                  />
                  <label :for="`category-${category.id}`" class="ml-3 text-sm text-gray-600">
                    {{ category.name }} ({{ category.count }})
                  </label>
                </div>
              </div>
            </div>

            <!-- Grade Level -->
            <div class="border-b border-gray-200 py-6">
              <h4 class="text-sm font-medium text-gray-900 mb-4">Grade Level</h4>
              <div class="space-y-4">
                <div v-for="level in gradeLevels" :key="level.id" class="flex items-center">
                  <input
                    :id="`level-${level.id}`"
                    :value="level.id"
                    v-model="selectedGradeLevels"
                    type="checkbox"
                    class="h-4 w-4 border-gray-300 rounded text-primary-600 focus:ring-primary-500"
                  />
                  <label :for="`level-${level.id}`" class="ml-3 text-sm text-gray-600">
                    {{ level.name }}
                  </label>
                </div>
              </div>
            </div>

            <button
              type="button"
              @click="resetFilters"
              class="mt-6 w-full bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500"
            >
              Clear all filters
            </button>
          </div>

          <!-- Product grid -->
          <div class="lg:col-span-3">
            <!-- Sorting -->
            <div class="flex items-center justify-between mb-6">
              <p class="text-sm text-gray-700">
                Showing <span class="font-medium">1</span> to <span class="font-medium">{{ filteredProducts.length }}</span> of <span class="font-medium">{{ filteredProducts.length }}</span> results
              </p>
              <div class="flex items-center">
                <label for="sort" class="mr-2 text-sm font-medium text-gray-700">Sort by:</label>
                <select
                  id="sort"
                  v-model="sortBy"
                  class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-primary-500 focus:border-primary-500 sm:text-sm rounded-md"
                >
                  <option value="featured">Featured</option>
                  <option value="price-low">Price: Low to High</option>
                  <option value="price-high">Price: High to Low</option>
                  <option value="name-asc">Name: A to Z</option>
                  <option value="name-desc">Name: Z to A</option>
                </select>
              </div>
            </div>

            <!-- Products -->
            <div class="grid grid-cols-1 gap-y-10 gap-x-6 sm:grid-cols-2 lg:grid-cols-3 xl:gap-x-8">
              <div v-for="product in sortedProducts" :key="product.id" class="group relative bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="w-full min-h-80 bg-gray-200 aspect-w-1 aspect-h-1 overflow-hidden group-hover:opacity-75 lg:h-80 lg:aspect-none">
                  <img
                    :src="product.imageSrc"
                    :alt="product.imageAlt"
                    class="w-full h-full object-center object-cover lg:w-full lg:h-full"
                  />
                </div>
                <div class="p-4">
                  <div class="flex justify-between">
                    <div>
                      <h3 class="text-sm font-medium text-gray-900">
                        <a :href="`/products/${product.id}`" class="hover:text-primary-600">
                          <span aria-hidden="true" class="absolute inset-0" />
                          {{ product.name }}
                        </a>
                      </h3>
                      <p class="mt-1 text-sm text-gray-500 capitalize">{{ product.category }}</p>
                    </div>
                    <p class="text-sm font-medium text-gray-900">{{ formatPrice(product.price) }}</p>
                  </div>
                  <div class="mt-4">
                    <button
                      @click="addToCart(product)"
                      class="w-full bg-primary-600 border border-transparent rounded-md py-2 px-4 flex items-center justify-center text-sm font-medium text-white hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition-colors duration-200"
                    >
                      <ShoppingCartIcon class="h-5 w-5 mr-2" aria-hidden="true" />
                      Add to cart
                    </button>
                  </div>
                </div>
              </div>
            </div>

            <!-- Empty state -->
            <div v-if="filteredProducts.length === 0" class="text-center py-12 bg-white rounded-lg border border-gray-200">
              <AcademicCapIcon class="mx-auto h-12 w-12 text-gray-400" aria-hidden="true" />
              <h3 class="mt-2 text-sm font-medium text-gray-900">No products found</h3>
              <p class="mt-1 text-sm text-gray-500">Try adjusting your search or filter to find what you're looking for.</p>
              <div class="mt-6">
                <button
                  @click="resetFilters"
                  type="button"
                  class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500"
                >
                  <RefreshIcon class="-ml-1 mr-2 h-5 w-5" aria-hidden="true" />
                  Reset filters
                </button>
              </div>
            </div>

            <!-- Mobile filter dialog -->
            <div class="fixed inset-0 flex z-40 lg:hidden" v-show="mobileFiltersOpen">
              <div class="fixed inset-0 bg-black bg-opacity-25" @click="mobileFiltersOpen = false"></div>
              <div class="ml-auto relative max-w-xs w-full h-full bg-white shadow-xl py-4 pb-12 flex flex-col overflow-y-auto">
                <div class="px-4 flex items-center justify-between">
                  <h2 class="text-lg font-medium text-gray-900">Filters</h2>
                  <button
                    type="button"
                    class="-mr-2 w-10 h-10 bg-white p-2 rounded-md flex items-center justify-center text-gray-400"
                    @click="mobileFiltersOpen = false"
                  >
                    <span class="sr-only">Close menu</span>
                    <XIcon class="h-6 w-6" aria-hidden="true" />
                  </button>
                </div>

                <!-- Mobile Filters -->
                <div class="mt-4 border-t border-gray-200">
                  <!-- Price Range -->
                  <Disclosure as="div" class="border-t border-gray-200 px-4 py-6">
                    <h3 class="-mx-2 -my-3 flow-root">
                      <DisclosureButton class="px-2 py-3 bg-white w-full flex items-center justify-between text-gray-400 hover:text-gray-500">
                        <span class="font-medium text-gray-900">Price Range</span>
                        <span class="ml-6 flex items-center">
                          <ChevronDownIcon class="h-5 w-5" aria-hidden="true" />
                        </span>
                      </DisclosureButton>
                    </h3>
                    <DisclosurePanel class="pt-6">
                      <div class="space-y-4">
                        <div class="flex items-center">
                          <input
                            id="mobile-price-all"
                            v-model="selectedPriceRange"
                            value="all"
                            name="mobile-price"
                            type="radio"
                            class="h-4 w-4 border-gray-300 text-primary-600 focus:ring-primary-500"
                          />
                          <label for="mobile-price-all" class="ml-3 text-sm text-gray-600">All Prices</label>
                        </div>
                        <div class="flex items-center">
                          <input
                            id="mobile-price-1"
                            v-model="selectedPriceRange"
                            value="0-50"
                            name="mobile-price"
                            type="radio"
                            class="h-4 w-4 border-gray-300 text-primary-600 focus:ring-primary-500"
                          />
                          <label for="mobile-price-1" class="ml-3 text-sm text-gray-600">Under GHS 50</label>
                        </div>
                        <div class="flex items-center">
                          <input
                            id="mobile-price-2"
                            v-model="selectedPriceRange"
                            value="50-200"
                            name="mobile-price"
                            type="radio"
                            class="h-4 w-4 border-gray-300 text-primary-600 focus:ring-primary-500"
                          />
                          <label for="mobile-price-2" class="ml-3 text-sm text-gray-600">GHS 50 - GHS 200</label>
                        </div>
                        <div class="flex items-center">
                          <input
                            id="mobile-price-3"
                            v-model="selectedPriceRange"
                            value="200+"
                            name="mobile-price"
                            type="radio"
                            class="h-4 w-4 border-gray-300 text-primary-600 focus:ring-primary-500"
                          />
                          <label for="mobile-price-3" class="ml-3 text-sm text-gray-600">GHS 200+</label>
                        </div>
                      </div>
                    </DisclosurePanel>
                  </Disclosure>

                  <!-- Categories -->
                  <Disclosure as="div" class="border-t border-gray-200 px-4 py-6">
                    <h3 class="-mx-2 -my-3 flow-root">
                      <DisclosureButton class="px-2 py-3 bg-white w-full flex items-center justify-between text-gray-400 hover:text-gray-500">
                        <span class="font-medium text-gray-900">Categories</span>
                        <span class="ml-6 flex items-center">
                          <ChevronDownIcon class="h-5 w-5" aria-hidden="true" />
                        </span>
                      </DisclosureButton>
                    </h3>
                    <DisclosurePanel class="pt-6">
                      <div class="space-y-4">
                        <div v-for="category in categories" :key="category.id" class="flex items-center">
                          <input
                            :id="`mobile-category-${category.id}`"
                            :value="category.id"
                            v-model="selectedCategories"
                            type="checkbox"
                            class="h-4 w-4 border-gray-300 rounded text-primary-600 focus:ring-primary-500"
                          />
                          <label :for="`mobile-category-${category.id}`" class="ml-3 text-sm text-gray-600">
                            {{ category.name }} ({{ category.count }})
                          </label>
                        </div>
                      </div>
                    </DisclosurePanel>
                  </Disclosure>

                  <!-- Grade Level -->
                  <Disclosure as="div" class="border-t border-gray-200 px-4 py-6">
                    <h3 class="-mx-2 -my-3 flow-root">
                      <DisclosureButton class="px-2 py-3 bg-white w-full flex items-center justify-between text-gray-400 hover:text-gray-500">
                        <span class="font-medium text-gray-900">Grade Level</span>
                        <span class="ml-6 flex items-center">
                          <ChevronDownIcon class="h-5 w-5" aria-hidden="true" />
                        </span>
                      </DisclosureButton>
                    </h3>
                    <DisclosurePanel class="pt-6">
                      <div class="space-y-4">
                        <div v-for="level in gradeLevels" :key="level.id" class="flex items-center">
                          <input
                            :id="`mobile-level-${level.id}`"
                            :value="level.id"
                            v-model="selectedGradeLevels"
                            type="checkbox"
                            class="h-4 w-4 border-gray-300 rounded text-primary-600 focus:ring-primary-500"
                          />
                          <label :for="`mobile-level-${level.id}`" class="ml-3 text-sm text-gray-600">
                            {{ level.name }}
                          </label>
                        </div>
                      </div>
                    </DisclosurePanel>
                  </Disclosure>
                </div>

                <div class="px-4 py-6">
                  <button
                    @click="resetFilters"
                    type="button"
                    class="w-full bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500"
                  >
                    Clear all filters
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </MainLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Disclosure, DisclosureButton, DisclosurePanel } from '@headlessui/vue';
import { 
  SearchIcon, 
  XIcon, 
  ChevronDownIcon, 
  ShoppingCartIcon, 
  AcademicCapIcon, 
  RefreshIcon,
  AdjustmentsIcon 
} from '@heroicons/vue/outline';
import MainLayout from '@/Layouts/MainLayout.vue';

// Sample data
const products = ref([
  {
    id: 1,
    name: 'Exercise Books (Pack of 10)',
    category: 'stationery',
    price: 25.99,
    imageSrc: '@/assets/img/products/notebooks.jpg',
    imageAlt: 'Pack of exercise books',
    inStock: true,
    gradeLevel: ['basic', 'secondary']
  },
  {
    id: 2,
    name: 'Scientific Calculator',
    category: 'electronics',
    price: 89.99,
    imageSrc: '@/assets/img/products/calculator.jpg',
    imageAlt: 'Scientific calculator',
    inStock: true,
    gradeLevel: ['secondary', 'tertiary']
  },
  {
    id: 3,
    name: 'Mathematics Textbook JHS',
    category: 'textbooks',
    price: 45.50,
    imageSrc: '@/assets/img/products/math-textbook.jpg',
    imageAlt: 'Mathematics textbook',
    inStock: true,
    gradeLevel: ['basic']
  },
  {
    id: 4,
    name: 'School Uniform Set',
    category: 'uniforms',
    price: 120.00,
    imageSrc: '@/assets/img/products/uniform.jpg',
    imageAlt: 'School uniform',
    inStock: true,
    gradeLevel: ['basic', 'secondary']
  },
  {
    id: 5,
    name: 'Football',
    category: 'sports',
    price: 65.00,
    imageSrc: '@/assets/img/products/football.jpg',
    imageAlt: 'Football',
    inStock: true,
    gradeLevel: ['basic', 'secondary']
  },
  {
    id: 6,
    name: 'Colored Pencils Set',
    category: 'stationery',
    price: 15.75,
    imageSrc: '@/assets/img/products/colored-pencils.jpg',
    imageAlt: 'Colored pencils',
    inStock: true,
    gradeLevel: ['nursery', 'basic']
  },
  {
    id: 7,
    name: 'Geometry Set',
    category: 'stationery',
    price: 12.99,
    imageSrc: '@/assets/img/products/geometry-set.jpg',
    imageAlt: 'Geometry set',
    inStock: true,
    gradeLevel: ['basic', 'secondary']
  },
  {
    id: 8,
    name: 'Backpack',
    category: 'uniforms',
    price: 85.00,
    imageSrc: '@/assets/img/products/backpack.jpg',
    imageAlt: 'School backpack',
    inStock: true,
    gradeLevel: ['basic', 'secondary', 'tertiary']
  },
  {
    id: 9,
    name: 'English Literature Textbook',
    category: 'textbooks',
    price: 38.75,
    imageSrc: '@/assets/img/products/english-textbook.jpg',
    imageAlt: 'English literature textbook',
    inStock: true,
    gradeLevel: ['secondary']
  }
]);

const categories = ref([
  { id: 'stationery', name: 'Stationery', count: 24 },
  { id: 'textbooks', name: 'Textbooks', count: 18 },
  { id: 'electronics', name: 'Electronics', count: 12 },
  { id: 'uniforms', name: 'Uniforms', count: 8 },
  { id: 'sports', name: 'Sports Equipment', count: 15 },
]);

const gradeLevels = ref([
  { id: 'nursery', name: 'Nursery' },
  { id: 'basic', name: 'Basic School' },
  { id: 'secondary', name: 'Secondary School' },
  { id: 'tertiary', name: 'Tertiary' },
]);

// Reactive state
const mobileFiltersOpen = ref(false);
const searchQuery = ref('');
const selectedCategory = ref('all');
const selectedCategories = ref([]);
const selectedGradeLevels = ref([]);
const selectedPriceRange = ref('all');
const sortBy = ref('featured');

// Computed properties
const filteredProducts = computed(() => {
  return products.value.filter(product => {
    // Search filter
    const matchesSearch = searchQuery.value === '' || 
                         product.name.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
                         product.category.toLowerCase().includes(searchQuery.value.toLowerCase());
    
    // Category filter
    const matchesCategory = selectedCategory.value === 'all' || 
                           product.category === selectedCategory.value;
    
    // Multiple categories filter
    const matchesCategories = selectedCategories.value.length === 0 || 
                             selectedCategories.value.includes(product.category);
    
    // Grade level filter
    const matchesGrade = selectedGradeLevels.value.length === 0 || 
                        product.gradeLevel.some(level => selectedGradeLevels.value.includes(level));
    
    // Price range filter
    const matchesPrice = selectedPriceRange.value === 'all' || 
                        (selectedPriceRange.value === '0-50' && product.price < 50) ||
                        (selectedPriceRange.value === '50-200' && product.price >= 50 && product.price <= 200) ||
                        (selectedPriceRange.value === '200+' && product.price > 200);
    
    return matchesSearch && matchesCategory && matchesCategories && matchesGrade && matchesPrice;
  });
});

const sortedProducts = computed(() => {
  const products = [...filteredProducts.value];
  
  switch (sortBy.value) {
    case 'price-low':
      return products.sort((a, b) => a.price - b.price);
    case 'price-high':
      return products.sort((a, b) => b.price - a.price);
    case 'name-asc':
      return products.sort((a, b) => a.name.localeCompare(b.name));
    case 'name-desc':
      return products.sort((a, b) => b.name.localeCompare(a.name));
    default:
      return products; // Default sorting (featured)
  }
});

// Methods
const formatPrice = (price) => {
  return new Intl.NumberFormat('en-GH', {
    style: 'currency',
    currency: 'GHS',
    minimumFractionDigits: 2
  }).format(price);
};

const addToCart = (product) => {
  // Implement add to cart functionality
  console.log('Added to cart:', product);
  // You can integrate with your cart store or API here
};

const resetFilters = () => {
  searchQuery.value = '';
  selectedCategory.value = 'all';
  selectedCategories.value = [];
  selectedGradeLevels.value = [];
  selectedPriceRange.value = 'all';
  sortBy.value = 'featured';
  mobileFiltersOpen.value = false;
};
</script>

<style scoped>
.aspect-w-1 {
  position: relative;
  padding-bottom: 100%;
}

.aspect-w-1 > * {
  position: absolute;
  height: 100%;
  width: 100%;
  top: 0;
  right: 0;
  bottom: 0;
  left: 0;
}
</style>