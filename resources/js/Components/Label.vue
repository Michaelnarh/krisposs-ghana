<template>
  <label
    :for="forId"
    :class="[
      'block text-sm font-medium text-gray-700',
      { 'sr-only': srOnly, 'text-red-700': error },
      $attrs.class,
    ]"
  >
    <slot></slot>
    <span v-if="required" class="text-red-500">*</span>
  </label>
</template>

<script setup>
defineProps({
  forId: {
    type: String,
    default: '',
  },
  required: {
    type: Boolean,
    default: false,
  },
  srOnly: {
    type: Boolean,
    default: false,
  },
  error: {
    type: Boolean,
    default: false,
  },
});
</script>
