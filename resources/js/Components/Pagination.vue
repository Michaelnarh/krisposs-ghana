<template>
  <div
      v-if="shouldShow"
      class="flex items-center justify-between flex-wrap gap-4"
  >
      <!-- Results Info -->
      <div 
          v-if="showInfo"
          class="text-sm text-gray-700 dark:text-gray-300"
      >
          <slot name="info" :from="from" :to="to" :total="total">
              Showing {{ from }} to {{ to }} of {{ total }} results
          </slot>
      </div>
      
      <!-- Pagination Links -->
      <div class="flex space-x-1 flex-wrap">
          <template v-for="(link, index) in links" :key="index">
              <Link
                  :href="link.url || '#'"
                  class="px-3 py-1 rounded-md text-sm transition-colors duration-200"
                  :class="getLinkClasses(link)"
                  v-html="link.label"
                  :preserve-scroll="preserveScroll"
                  :preserve-state="preserveState"
              />
          </template>
      </div>
  </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'
import { computed } from 'vue'

const props = defineProps({
  links: {
      type: Array,
      default: () => []
  },
  from: {
      type: Number,
      default: 0
  },
  to: {
      type: Number,
      default: 0
  },
  total: {
      type: Number,
      default: 0
  },
  showInfo: {
      type: Boolean,
      default: true
  },
  minLinks: {
      type: Number,
      default: 3
  },
  preserveScroll: {
      type: Boolean,
      default: false
  },
  preserveState: {
      type: Boolean,
      default: true
  },
  // Custom classes
  activeClass: {
      type: String,
      default: 'bg-indigo-600 text-white font-medium'
  },
  inactiveClass: {
      type: String,
      default: 'text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-800'
  },
  disabledClass: {
      type: String,
      default: 'text-gray-300 dark:text-gray-600 cursor-not-allowed'
  }
})

const shouldShow = computed(() => {
  return props.links && props.links.length > props.minLinks
})

const getLinkClasses = (link) => {
  if (link.active) {
      return props.activeClass
  }
  
  if (!link.url) {
      return props.disabledClass
  }
  
  return props.inactiveClass
}
</script>