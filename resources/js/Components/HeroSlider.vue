<template>
  <div class=" w-full overflow-hidden h-[80vh] min-h-[500px] max-h-[800px]">
    <!-- Slides -->
    <div
      v-for="(slide, index) in slides"
      :key="index"
      class="absolute inset-0 transition-opacity duration-1000"
      :class="currentSlide === index ? 'opacity-100' : 'opacity-0'"
      
    >
      <img
        :src="slide.image ?? '@/assets/img/slider_welcome.png'"
        :alt="slide.title"
        class="w-full h-full object-cover"
      />
      <!-- Overlay -->
      <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center">
        <div class="text-center px-6 md:px-12 lg:px-20 pt-32">
          <h1 class="text-4xl md:text-6xl font-extrabold text-white">
            {{ slide.title }}
          </h1>
          <p class="mt-4 text-lg md:text-xl text-gray-200">
            {{ slide.description }}
          </p>
          <div class="mt-8 flex justify-center space-x-4">
            <Link
              v-if="slide.primaryLink"
              :href="slide.primaryLink.url"
              class="px-8 py-3 bg-primary-600 text-white rounded-md font-medium hover:bg-primary-700 transition"
            >
              {{ slide.primaryLink.label }}
            </Link>
            <Link
              v-if="slide.secondaryLink"
              :href="slide.secondaryLink.url"
              class="px-8 py-3 bg-white text-primary-700 rounded-md font-medium hover:bg-primary-100 transition"
            >
              {{ slide.secondaryLink.label }}
            </Link>
          </div>
        </div>
      </div>
    </div>

    <!-- Navigation Buttons -->
    <button
      @click="prevSlide"
      class="absolute left-4 top-1/2 transform -translate-y-1/2 bg-black bg-opacity-40 hover:bg-opacity-70 text-white p-3 rounded-full"
    >
      <ChevronLeftIcon class="h-6 w-6" />
    </button>
    <button
      @click="nextSlide"
      class="absolute right-4 top-1/2 transform -translate-y-1/2 bg-black bg-opacity-40 hover:bg-opacity-70 text-white p-3 rounded-full"
    >
      <ChevronRightIcon class="h-6 w-6" />
    </button>

    <!-- Indicators -->
    <div class="absolute bottom-6 w-full flex justify-center space-x-2">
      <button
        v-for="(_, index) in slides"
        :key="index"
        @click="goToSlide(index)"
        class="w-3 h-3 rounded-full"
        :class="currentSlide === index ? 'bg-primary-600' : 'bg-gray-400'"
      ></button>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, onBeforeUnmount, watch } from "vue";
import { Link } from "@inertiajs/vue3";
import { ChevronLeftIcon, ChevronRightIcon } from "@heroicons/vue/outline"; // Heroicons v1

// ✅ Receive slides from parent
const props = defineProps({
  slides: {
    type: Array,
    required: true,
    default: () => [],
  },
  intervalTime: {
    type: Number,
    default: 6000, // slide duration
  },
});



const currentSlide = ref(0);
let interval = null;

const nextSlide = () => {
  if (props.slides.length > 0)
    currentSlide.value = (currentSlide.value + 1) % props.slides.length;
};
const prevSlide = () => {
  if (props.slides.length > 0)
    currentSlide.value =
      (currentSlide.value - 1 + props.slides.length) % props.slides.length;
};
const goToSlide = (index) => {
  currentSlide.value = index;
};

const startAutoSlide = () => {
  clearInterval(interval);
  interval = setInterval(nextSlide, props.intervalTime);
};

onMounted(() => {
  startAutoSlide();
});

onBeforeUnmount(() => {
  clearInterval(interval);
});

// Restart interval if slides change dynamically
watch(
  () => props.slides,
  () => {
    currentSlide.value = 0;
    startAutoSlide();
  },
  { deep: true }
);
</script>
