<template>
  <div class="relative rounded-md shadow-sm">
    <div
      v-if="prepend"
      class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none"
    >
      <span class="text-gray-500 sm:text-sm">
        {{ prepend }}
      </span>
    </div>
    <input
      :id="id || name"
      :type="type"
      :name="name"
      :value="modelValue"
      :placeholder="placeholder"
      :disabled="disabled"
      :readonly="readonly"
      :class="[
        'block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm',
        {
          'pl-7': prepend,
          'pr-10': error || $slots.suffix,
          'border-red-300 text-red-900 placeholder-red-300 focus:border-red-500 focus:outline-none focus:ring-red-500':
            error,
          'bg-gray-100 text-gray-500 cursor-not-allowed': disabled,
          'bg-gray-50': readonly,
        },
      ]"
      v-bind="$attrs"
      @input="$emit('update:modelValue', $event.target.value)"
      @change="$emit('change', $event)"
      @blur="$emit('blur', $event)"
      @focus="$emit('focus', $event)"
    />
    <div
      v-if="suffix || $slots.suffix"
      class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none"
    >
      <span class="text-gray-500 sm:text-sm">
        <slot name="suffix">{{ suffix }}</slot>
      </span>
    </div>
    <div
      v-if="error"
      class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none"
    >
      <ExclamationCircleIcon
        class="h-5 w-5 text-red-500"
        aria-hidden="true"
      />
    </div>
  </div>
  <p v-if="error" class="mt-1 text-sm text-red-600">
    {{ error }}
  </p>
  <p v-else-if="hint" class="mt-1 text-xs text-gray-500">
    {{ hint }}
  </p>
</template>

<script setup>
import { ExclamationCircleIcon } from '@heroicons/vue/solid';

defineProps({
  modelValue: {
    type: [String, Number],
    default: '',
  },
  id: {
    type: String,
    default: '',
  },
  name: {
    type: String,
    required: true,
  },
  type: {
    type: String,
    default: 'text',
    validator: (value) =>
      [
        'text',
        'email',
        'password',
        'number',
        'tel',
        'url',
        'search',
        'date',
        'datetime-local',
        'time',
        'month',
        'week',
      ].includes(value),
  },
  placeholder: {
    type: String,
    default: '',
  },
  prepend: {
    type: String,
    default: '',
  },
  suffix: {
    type: String,
    default: '',
  },
  error: {
    type: String,
    default: '',
  },
  hint: {
    type: String,
    default: '',
  },
  disabled: {
    type: Boolean,
    default: false,
  },
  readonly: {
    type: Boolean,
    default: false,
  },
});

defineEmits([
  'update:modelValue',
  'change',
  'blur',
  'focus',
  'input',
  'keyup',
  'keydown',
  'keypress',
]);
</script>
