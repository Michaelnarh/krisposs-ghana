<template>
  <MainLayout title="School Supplies">
    <!-- Hero Section -->
    <div class="bg-primary-700">
      <div class="relative h-[430px]">
        <div class="absolute inset-0">
          <img
            class="w-full h-full object-cover object-top opacity-100"
            src="@/assets/img/slider_welcome.png"
            alt="School Supplies"
          />
          <!-- Dark Overlay -->
          <div class="absolute inset-0 bg-black/50 rounded-2xl"></div>
        </div>
        <div class="relative max-w-7xl mx-auto h-full flex items-center px-4 sm:px-6 lg:px-8">
          <div class="max-w-3xl">
            <h1 class="text-4xl font-extrabold tracking-tight text-white sm:text-5xl lg:text-6xl">School Supplies</h1>
            <p class="mt-6 text-xl text-primary-100 max-w-3xl">
              We are dedicated to supporting educational institutions with high-quality, 
              customized school supplies that reflect excellence, identity, and durability. We 
              understand that every school has its own unique brand and culture — and our 
              products are designed to capture just that. 
              We provide a full range of school supplies tailored to meet the needs of basic, 
              secondary, and tertiary institutions across Ghana.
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
                <option v-for="category in suppliesCategories" :key="category.id" :value="category.id">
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
                <div v-for="category in suppliesCategories" :key="category.id" class="flex items-center">
                  <input
                    :id="`category-${category.id}`"
                    :value="category.id"
                    v-model="selectedCategories"
                    type="checkbox"
                    class="h-4 w-4 border-gray-300 rounded text-primary-600 focus:ring-primary-500"
                  />
                  <label :for="`category-${category.id}`" class="ml-3 text-sm text-gray-600">
                    {{ category.name }} 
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
                Showing 
                <span class="font-medium">{{ Math.min(sortedProducts.length, 1) }}</span> 
                to 
                <span class="font-medium">{{ Math.min(sortedProducts.length, 9) }}</span> 
                of 
                <span class="font-medium">{{ sortedProducts.length }}</span> 
                results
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
            <div v-if="sortedProducts.length > 0" class="grid grid-cols-1 gap-y-10 gap-x-6 sm:grid-cols-2 lg:grid-cols-3 xl:gap-x-8">
              <div v-for="product in sortedProducts.slice(0, 9)" :key="product.id" class="group relative bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow duration-300">
                <div class="w-full h-64 bg-gray-100 overflow-hidden">
                  <img
                    :src="product.image_url"
                    :alt="product.name"
                    class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-300"
                    @error="handleImageError"
                  />
                </div>
                <div class="p-5">
                  <div class="mb-3">
                    <h3 class="text-lg font-semibold text-gray-900 mb-1">
                      <span class="hover:text-primary-600 cursor-pointer">
                        {{ product.name }}
                      </span>
                    </h3>
                    <p class="text-sm text-gray-500 capitalize">
                      {{ product.category?.name || 'Uncategorized' }}
                    </p>
                  </div>
                  <div class="mt-4">
                    <button
                      @click="openCreateModal(product)"
                      class="w-full bg-primary-600 hover:bg-primary-700 text-white font-medium py-3 px-4 rounded-lg flex items-center justify-center transition-all duration-200 hover:shadow-lg"
                    >
                      <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                      </svg>
                      Request Price
                    </button>
                  </div>
                </div>
              </div>
            </div>

            <!-- Empty state -->
            <div v-else class="text-center py-16 bg-white rounded-lg border border-gray-200">
              <AcademicCapIcon class="mx-auto h-16 w-16 text-gray-400" aria-hidden="true" />
              <h3 class="mt-4 text-lg font-medium text-gray-900">No products found</h3>
              <p class="mt-2 text-sm text-gray-500 max-w-md mx-auto">
                Try adjusting your search or filter to find what you're looking for.
              </p>
              <div class="mt-8">
                <button
                  @click="resetFilters"
                  type="button"
                  class="inline-flex items-center px-5 py-3 border border-transparent shadow-sm text-sm font-medium rounded-lg text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition-colors duration-200"
                >
                  <RefreshIcon class="-ml-1 mr-2 h-5 w-5" aria-hidden="true" />
                  Reset all filters
                </button>
              </div>
            </div>

            <!-- Pagination (if needed) -->
            <div v-if="sortedProducts.length > 9" class="mt-12 flex justify-center">
              <nav class="flex items-center space-x-2">
                <button class="px-3 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50">
                  Previous
                </button>
                <button class="px-3 py-2 rounded-lg bg-primary-600 text-white">
                  1
                </button>
                <button class="px-3 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50">
                  2
                </button>
                <button class="px-3 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50">
                  3
                </button>
                <span class="px-3 py-2 text-gray-500">...</span>
                <button class="px-3 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50">
                  Next
                </button>
              </nav>
            </div>

            <!-- Mobile filter dialog -->
            <div class="fixed inset-0 flex z-50 lg:hidden" v-show="mobileFiltersOpen">
              <div class="fixed inset-0 bg-black bg-opacity-50 transition-opacity" @click="mobileFiltersOpen = false"></div>
              <div class="ml-auto relative max-w-xs w-full h-full bg-white shadow-xl py-4 pb-12 flex flex-col overflow-y-auto transform transition-transform duration-300 ease-in-out">
                <div class="px-4 flex items-center justify-between">
                  <h2 class="text-lg font-medium text-gray-900">Filters</h2>
                  <button
                    type="button"
                    class="-mr-2 w-10 h-10 bg-white p-2 rounded-md flex items-center justify-center text-gray-400 hover:text-gray-500"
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
                        <div v-for="category in suppliesCategories" :key="category.id" class="flex items-center">
                          <input
                            :id="`mobile-category-${category.id}`"
                            :value="category.id"
                            v-model="selectedCategories"
                            type="checkbox"
                            class="h-4 w-4 border-gray-300 rounded text-primary-600 focus:ring-primary-500"
                          />
                          <label :for="`mobile-category-${category.id}`" class="ml-3 text-sm text-gray-600">
                            {{ category.name }}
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

                <div class="px-4 py-6 border-t border-gray-200">
                  <button
                    @click="resetFilters"
                    type="button"
                    class="w-full bg-white py-3 px-4 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500"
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

    <!-- Request Modal -->
    <Modal :show="showModal" @close="closeModal" max-width="4xl">
      <div class="p-6">
        <div class="flex justify-between items-start mb-6">
          <h2 class="text-2xl font-bold text-gray-900">
            Request Product Quote
          </h2>
          <button 
            @click="closeModal"
            class="text-gray-400 hover:text-gray-500 transition-colors"
          >
            <XIcon class="h-6 w-6" />
          </button>
        </div>

        <div class="mt-6">
          <form @submit.prevent="submitRequest">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
              <!-- Left Column - Form -->
              <div class="lg:col-span-2 space-y-6">
                <!-- Product Name -->
                <div>
                  <InputLabel for="name" value="Product Name *" />
                  <TextInput
                    id="name"
                    v-model="form.name"
                    type="text"
                    class="mt-2 block w-full bg-gray-50 border-gray-300"
                    required
                    readonly
                  />
                  <InputError :message="form.errors.name" class="mt-2" />
                </div>

                <!-- Contact Information -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                  <div>
                    <InputLabel for="full_name" value="Full Name *" />
                    <TextInput
                      id="full_name"
                      v-model="form.full_name"
                      type="text"
                      class="mt-2 block w-full"
                      required
                      placeholder="Enter your full name"
                    />
                    <InputError :message="form.errors.full_name" class="mt-2" />
                  </div>

                  <div>
                    <InputLabel for="contact" value="Contact Information *" />
                    <TextInput
                      id="contact"
                      v-model="form.contact"
                      type="text"
                      class="mt-2 block w-full"
                      required
                      placeholder="Phone number or email"
                    />
                    <InputError :message="form.errors.contact" class="mt-2" />
                  </div>
                </div>

                <!-- Category and Quantity -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                  <div>
                    <InputLabel for="category_id" value="Product Category *" />
                    <select
                      id="category_id"
                      v-model="form.category_id"
                      class="mt-2 block w-full border-gray-300 focus:border-primary-500 focus:ring-primary-500 rounded-lg shadow-sm py-2.5"
                      required
                      :disabled="!!selectedProduct"
                    >
                      <option value="">Select a category</option>
                      <option 
                        v-for="category in categories" 
                        :key="category.id" 
                        :value="category.id"
                      >
                        {{ category.name }}
                      </option>
                    </select>
                    <InputError :message="form.errors.category_id" class="mt-2" />
                  </div>

                  <div>
                    <InputLabel for="quantity" value="Quantity *" />
                    <TextInput
                      id="quantity"
                      v-model="form.quantity"
                      type="number"
                      min="1"
                      class="mt-2 block w-full"
                      required
                      placeholder="How many units?"
                    />
                    <InputError :message="form.errors.quantity" class="mt-2" />
                  </div>
                </div>

                <!-- Message -->
                <div>
                  <InputLabel for="message" value="Additional Details" />
                  <textarea
                    id="message"
                    v-model="form.message"
                    class="mt-2 block w-full border-gray-300 focus:border-primary-500 focus:ring-primary-500 rounded-lg shadow-sm py-3 px-4"
                    rows="5"
                    placeholder="Any specific requirements, customization needs, or additional information..."
                  ></textarea>
                  <InputError :message="form.errors.message" class="mt-2" />
                </div>
              </div>

              <!-- Right Column - Product Preview -->
              <div class="lg:col-span-1">
                <div v-if="selectedProduct" class="bg-gray-50 p-6 rounded-xl border border-gray-200 sticky top-6">
                  <h3 class="font-semibold text-gray-900 mb-4 text-lg">Product Details</h3>
                  <div class="aspect-square w-full bg-white rounded-lg overflow-hidden mb-5 border border-gray-200">
                    <img
                      :src="selectedProduct.image_url"
                      :alt="selectedProduct.name"
                      class="w-full h-full object-contain p-4"
                      @error="handleImageError"
                    />
                  </div>
                  <h4 class="font-semibold text-gray-900 text-lg mb-2">{{ selectedProduct.name }}</h4>
                  <p class="text-sm text-gray-600 mb-1">
                    <span class="font-medium">Category:</span> {{ selectedProduct.category?.name || 'N/A' }}
                  </p>
                  <div class="mt-5 p-4 bg-blue-50 rounded-lg border border-blue-100">
                    <p class="text-sm text-blue-700">
                      <span class="font-medium">Note:</span> You are requesting a custom quote for this product. 
                      We'll contact you within 24-48 hours with pricing and customization options.
                    </p>
                  </div>
                </div>
                <div v-else class="bg-gray-50 p-8 rounded-xl border border-gray-200 flex flex-col items-center justify-center h-full">
                  <AcademicCapIcon class="h-14 w-14 text-gray-400 mb-4" />
                  <p class="text-gray-500 text-center font-medium">Select a product to request a quote</p>
                </div>
              </div>
            </div>

            <!-- Form Actions -->
            <div class="flex justify-end mt-10 pt-6 border-t border-gray-200 space-x-4">
              <button
                type="button"
                @click="closeModal"
                class="px-6 py-3 text-base font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 transition-colors duration-200"
              >
                Cancel
              </button>
              <PrimaryButton 
                type="submit" 
                :disabled="form.processing"
                class="px-6 py-3 text-base font-medium"
              >
                <span v-if="form.processing" class="flex items-center">
                  <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                  </svg>
                  Sending Request...
                </span>
                <span v-else class="flex items-center">
                  <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                  </svg>
                  Send Quote Request
                </span>
              </PrimaryButton>
            </div>
          </form>
        </div>
      </div>
    </Modal>
  </MainLayout>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import Modal from '@/Components/Modal.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import { Disclosure, DisclosureButton, DisclosurePanel } from '@headlessui/vue';
import { useForm } from '@inertiajs/vue3';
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

const { products, categories } = defineProps({
  products: Array,
  categories: Array,
});

// Reactive state
const showModal = ref(false);
const selectedProduct = ref(null);
const mobileFiltersOpen = ref(false);
const searchQuery = ref('');
const selectedCategory = ref('all');
const selectedCategories = ref([]);
const selectedGradeLevels = ref([]);
const selectedPriceRange = ref('all');
const sortBy = ref('featured');

// Grade levels for filtering
const gradeLevels = ref([
  { id: 'nursery', name: 'Nursery' },
  { id: 'basic', name: 'Basic School' },
  { id: 'secondary', name: 'Secondary School' },
  { id: 'tertiary', name: 'Tertiary' },
]);

// Initialize form
const form = useForm({
  name: '',
  message: '',
  category_id: '',
  quantity: 1,
  product_id: null,
  full_name: '',
  contact: '',
  type: 'quote_request'
});

// Computed: Filter categories for school supplies (service_id = 2)
const suppliesCategories = computed(() => {
  return categories.filter(category => category.service_id === 2);
});

// Computed: Filter products based on search and filters
const filteredProducts = computed(() => {
  return products.filter(product => {
    // Search filter
    const matchesSearch = searchQuery.value === '' || 
                         product?.name?.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
                         product?.category?.name?.toLowerCase().includes(searchQuery.value.toLowerCase());
    
    // Category filter
    const matchesCategory = selectedCategory.value === 'all' || 
                           product?.category?.id == selectedCategory.value;
    
    // Multiple categories filter
    const matchesCategories = selectedCategories.value.length === 0 || 
                            selectedCategories.value.includes(product?.category?.id?.toString());
    
    // Grade level filter (if product has grade_level property)
    const matchesGrade = selectedGradeLevels.value.length === 0 || 
                        (product.grade_level && selectedGradeLevels.value.includes(product.grade_level));
    
    // Price range filter
    let matchesPrice = true;
    if (selectedPriceRange.value !== 'all' && product?.price) {
      const price = parseFloat(product.price);
      if (selectedPriceRange.value === '0-50') {
        matchesPrice = price < 50;
      } else if (selectedPriceRange.value === '50-200') {
        matchesPrice = price >= 50 && price <= 200;
      } else if (selectedPriceRange.value === '200+') {
        matchesPrice = price > 200;
      }
    }
    
    return matchesSearch && matchesCategory && matchesCategories && matchesGrade && matchesPrice;
  });
});

// Computed: Sort products
const sortedProducts = computed(() => {
  const products = [...filteredProducts.value];
  
  switch (sortBy.value) {
    case 'price-low':
      return products.sort((a, b) => (a.price || 0) - (b.price || 0));
    case 'price-high':
      return products.sort((a, b) => (b.price || 0) - (a.price || 0));
    case 'name-asc':
      return products.sort((a, b) => (a.name || '').localeCompare(b.name || ''));
    case 'name-desc':
      return products.sort((a, b) => (b.name || '').localeCompare(a.name || ''));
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

const handleImageError = (event) => {
  event.target.src = 'https://via.placeholder.com/400x400?text=No+Image+Available';
};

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

const closeModal = () => {
  showModal.value = false;
  setTimeout(() => {
    selectedProduct.value = null;
    form.reset();
    form.clearErrors();
  }, 300);
};

const submitRequest = () => {
  // Validate required fields
  if (!form.full_name.trim() || !form.contact.trim() || !form.category_id || !form.quantity) {
    alert('Please fill in all required fields marked with *');
    return;
  }
  
  // Submit form
  form.post(route('requests.store'), {
    preserveScroll: true,
    preserveState: true,
    onSuccess: () => {
      closeModal();
      // Show success toast (you can replace this with your notification system)
      showNotification('success', 'Your quote request has been submitted successfully! We will contact you shortly.');
    },
    onError: (errors) => {
      console.error('Submission errors:', errors);
      showNotification('error', 'There was an error submitting your request. Please try again.');
    }
  });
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

// Watch for category selection
watch(selectedCategories, (newValue) => {
  if (newValue.length > 0) {
    selectedCategory.value = 'all'; // Reset single category filter when using multiple
  }
});

// Helper function for notifications (you can replace with your notification system)
const showNotification = (type, message) => {
  const notification = document.createElement('div');
  notification.className = `fixed top-4 right-4 p-4 rounded-lg shadow-lg z-[10000] ${
    type === 'success' ? 'bg-green-50 text-green-800 border border-green-200' : 'bg-red-50 text-red-800 border border-red-200'
  }`;
  notification.innerHTML = `
    <div class="flex items-center">
      <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
        ${type === 'success' 
          ? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>'
          : '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>'
        }
      </svg>
      <span class="font-medium">${message}</span>
    </div>
  `;
  document.body.appendChild(notification);
  
  setTimeout(() => {
    notification.classList.add('opacity-0', 'transition-opacity', 'duration-300');
    setTimeout(() => {
      if (notification.parentNode) {
        notification.parentNode.removeChild(notification);
      }
    }, 300);
  }, 3000);
};
</script>

<style scoped>
/* Custom styles */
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

/* Modal transition effects */
.modal-enter-active,
.modal-leave-active {
  transition: opacity 0.3s ease;
}

.modal-enter-from,
.modal-leave-to {
  opacity: 0;
}

/* Product card hover effects */
.product-card {
  transition: all 0.3s ease;
}

.product-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
}

/* Image hover effect */
.product-image {
  transition: transform 0.5s ease;
}

.product-card:hover .product-image {
  transform: scale(1.05);
}

/* Filter sidebar sticky */
@media (min-width: 1024px) {
  .filter-sidebar {
    position: sticky;
    top: 2rem;
    align-self: flex-start;
  }
}

/* Mobile filter animation */
.mobile-filter-enter-active {
  animation: slideInRight 0.3s ease;
}

.mobile-filter-leave-active {
  animation: slideOutRight 0.3s ease;
}

@keyframes slideInRight {
  from {
    transform: translateX(100%);
  }
  to {
    transform: translateX(0);
  }
}

@keyframes slideOutRight {
  from {
    transform: translateX(0);
  }
  to {
    transform: translateX(100%);
  }
}

/* Custom scrollbar */
::-webkit-scrollbar {
  width: 8px;
}

::-webkit-scrollbar-track {
  background: #f1f1f1;
  border-radius: 4px;
}

::-webkit-scrollbar-thumb {
  background: #888;
  border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
  background: #555;
}
</style>