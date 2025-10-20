<template>
  <Link
    :href="href"
    :class="[
      'block pl-3 pr-4 py-2 border-l-4 text-base font-medium',
      active
        ? 'bg-indigo-50 border-indigo-500 text-indigo-700 dark:bg-gray-800 dark:border-indigo-500 dark:text-indigo-200'
        : 'border-transparent text-gray-600 hover:bg-gray-50 hover:border-gray-300 hover:text-gray-800 dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white',
    ]"
  >
    <slot />
  </Link>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
  href: {
    type: String,
    required: true,
  },
  active: {
    type: Boolean,
    default: false,
  },
});
</script>
