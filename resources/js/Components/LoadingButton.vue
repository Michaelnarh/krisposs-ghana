<template>
  <button
    :type="type"
    :disabled="disabled || loading"
    :class="[
      'inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 transition-colors duration-200',
      buttonVariant,
      buttonSize,
      { 'opacity-75 cursor-not-allowed': loading || disabled },
      $attrs.class,
    ]"
    v-bind="$attrs"
    @click="handleClick"
  >
    <svg
      v-if="loading"
      class="animate-spin -ml-1 mr-2 h-4 w-4 text-current"
      xmlns="http://www.w3.org/2000/svg"
      fill="none"
      viewBox="0 0 24 24"
    >
      <circle
        class="opacity-25"
        cx="12"
        cy="12"
        r="10"
        stroke="currentColor"
        stroke-width="4"
      ></circle>
      <path
        class="opacity-75"
        fill="currentColor"
        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
      ></path>
    </svg>
    <slot></slot>
  </button>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
  type: {
    type: String,
    default: 'button',
    validator: (value) => ['button', 'submit', 'reset'].includes(value),
  },
  variant: {
    type: String,
    default: 'primary',
    validator: (value) =>
      [
        'primary',
        'secondary',
        'success',
        'danger',
        'warning',
        'info',
        'light',
        'dark',
        'link',
        'outline-primary',
        'outline-secondary',
        'outline-success',
        'outline-danger',
        'outline-warning',
        'outline-info',
        'outline-light',
        'outline-dark',
      ].includes(value),
  },
  size: {
    type: String,
    default: 'md',
    validator: (value) => ['xs', 'sm', 'md', 'lg', 'xl'].includes(value),
  },
  loading: {
    type: Boolean,
    default: false,
  },
  disabled: {
    type: Boolean,
    default: false,
  },
  fullWidth: {
    type: Boolean,
    default: false,
  },
  pill: {
    type: Boolean,
    default: false,
  },
});

const emit = defineEmits(['click']);

const buttonVariant = computed(() => {
  const variants = {
    primary:
      'bg-indigo-600 text-white hover:bg-indigo-700 focus:ring-indigo-500 border-transparent',
    secondary:
      'bg-gray-600 text-white hover:bg-gray-700 focus:ring-gray-500 border-transparent',
    success:
      'bg-green-600 text-white hover:bg-green-700 focus:ring-green-500 border-transparent',
    danger:
      'bg-red-600 text-white hover:bg-red-700 focus:ring-red-500 border-transparent',
    warning:
      'bg-yellow-600 text-white hover:bg-yellow-700 focus:ring-yellow-500 border-transparent',
    info: 'bg-blue-600 text-white hover:bg-blue-700 focus:ring-blue-500 border-transparent',
    light:
      'bg-gray-100 text-gray-800 hover:bg-gray-200 focus:ring-gray-300 border-transparent',
    dark: 'bg-gray-800 text-white hover:bg-gray-900 focus:ring-gray-500 border-transparent',
    link: 'bg-transparent text-indigo-600 hover:text-indigo-800 focus:ring-indigo-500 border-transparent shadow-none',
    'outline-primary':
      'bg-transparent text-indigo-700 hover:bg-indigo-50 border border-indigo-300 focus:ring-indigo-500',
    'outline-secondary':
      'bg-transparent text-gray-700 hover:bg-gray-50 border border-gray-300 focus:ring-gray-500',
    'outline-success':
      'bg-transparent text-green-700 hover:bg-green-50 border border-green-300 focus:ring-green-500',
    'outline-danger':
      'bg-transparent text-red-700 hover:bg-red-50 border border-red-300 focus:ring-red-500',
    'outline-warning':
      'bg-transparent text-yellow-700 hover:bg-yellow-50 border border-yellow-300 focus:ring-yellow-500',
    'outline-info':
      'bg-transparent text-blue-700 hover:bg-blue-50 border border-blue-300 focus:ring-blue-500',
    'outline-light':
      'bg-transparent text-gray-500 hover:bg-gray-50 border border-gray-200 focus:ring-gray-300',
    'outline-dark':
      'bg-transparent text-gray-800 hover:bg-gray-100 border border-gray-400 focus:ring-gray-500',
  };

  return variants[props.variant] || variants.primary;
});

const buttonSize = computed(() => {
  const sizes = {
    xs: 'px-2.5 py-1.5 text-xs',
    sm: 'px-3 py-2 text-sm',
    md: 'px-4 py-2 text-sm',
    lg: 'px-4 py-2 text-base',
    xl: 'px-6 py-3 text-base',
  };

  return sizes[props.size] || sizes.md;
});

const handleClick = (event) => {
  if (!props.loading && !props.disabled) {
    emit('click', event);
  } else {
    event.preventDefault();
    event.stopPropagation();
  }
};
</script>
