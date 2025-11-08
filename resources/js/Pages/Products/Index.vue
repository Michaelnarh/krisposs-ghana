<template>
  <MainLayout title="Contact Us">
    <!-- Hero Section -->
    
    <BannerSection
      title="Our Products"
      description="Quality products at affordable prices"
      image="@/assets/img/banner1.jpg"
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
          :src="product.image"
          :alt="product.name"
          class="w-full h-64 object-contain mb-4"
        />
        <p class="text-gray-500 text-sm mb-1">{{ product.code }}</p>
        <h3
          class="text-gray-900 text-base font-medium mb-4 line-clamp-2"
        >
          {{ product.name }}
        </h3>
        <button
          class="border border-gray-300 text-blue-600 font-medium rounded-full px-6 py-2 hover:bg-blue-50 transition"
        >
          Get Price
        </button>
      </div>
    </div>
  </section>
  </MainLayout>
</template>

<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import BannerSection from '@/Components/BannerSection.vue';

const products = [
  {
    id: 1,
    code: "Art.1775",
    name: "Ladies Full Zip Hooded Jacket Manufacturer in...",
    image: "@/assets/img/img_01.png",
  },
  {
    id: 2,
    code: "Art.1776",
    name: "Wholesale Men's Hoodie Sweatshirts Supplier...",
    image: "@/assets/img/img_02.png",
  },
  {
    id: 3,
    code: "Art.9637",
    name: "Women Sweater Long Sleeve Hoodies from...",
    image: "@/assets/img/img_03.png",
  },
  {
    id: 4,
    code: "Art.9638",
    name: "Womens Casual Workout Long Sleeve Crop Tops Zi...",
    image: "@/assets/img/img_04.png",
  },
  {
    id: 5,
    code: "Art.9638",
    name: "Womens Casual Workout Long Sleeve Crop Tops Zi...",
    image: "@/assets/img/img_05.png",
  },
  {
    id: 6,
    code: "Art.9638",
    name: "Womens Casual Workout Long Sleeve Crop Tops Zi...",
    image: "@/assets/img/img_06.png",
  },
  {
    id: 7,
    code: "Art.9638",
    name: "Womens Casual Workout Long Sleeve Crop Tops Zi...",
    image: "@/assets/img/img_07.png",
  },
  {
    id: 8,
    code: "Art.9638",
    name: "Womens Casual Workout Long Sleeve Crop Tops Zi...",
    image: "@/assets/img/img_08.png",
  },
  {
    id: 9,
    code: "Art.9638",
    name: "Womens Casual Workout Long Sleeve Crop Tops Zi...",
    image: "@/assets/img/img_09.png",
  },
];



</script>











<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
