<template>
  <section class="banner-section bg-white text-center py-10">
    <div class=" px-4">
      <!-- Title -->
      <h1 class="text-3xl md:text-5xl font-bold text-gray-900 mb-2">
        {{ title }}
      </h1>

      <!-- Short Description -->
      <p class="text-gray-600 mb-6 text-lg">
        {{ description }}
      </p>

      <!-- Image Banner -->
      <div v-if="image" class="flex justify-center">
        <img
          :src="image"
          :alt="title"
          class="rounded-2xl shadow-md w-full object-cover object-top"
          :style="{ height: imageHeight }"
        />
      </div>
    </div>
  </section>
</template>

<script setup>
defineProps({
  title: {
    type: String,
    required: true
  },
  description: {
    type: String,
    default: ''
  },
  image: {
    type: String,
    default: ''
  },
  imageHeight: {
    type: String,
    default: '450px' // You can adjust this or override it via props
  }
})
</script>

<style scoped>
.banner-section {
  background-color: #f9fafb;
}
</style>
