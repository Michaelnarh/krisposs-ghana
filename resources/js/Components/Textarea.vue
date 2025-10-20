<template>
  <div>
    <label v-if="label" :for="id || name" class="block text-sm font-medium text-gray-700">
      {{ label }}
      <span v-if="required" class="text-red-500">*</span>
    </label>
    <div class="mt-1 relative rounded-md shadow-sm">
      <textarea
        :id="id || name"
        :name="name"
        :value="modelValue"
        :rows="rows"
        :placeholder="placeholder"
        :disabled="disabled"
        :readonly="readonly"
        :required="required"
        :maxlength="maxlength"
        :class="[
          'block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm',
          { 'border-red-300 text-red-900 placeholder-red-300 focus:border-red-500 focus:outline-none focus:ring-red-500': error },
          { 'bg-gray-100 text-gray-500 cursor-not-allowed': disabled },
          { 'bg-gray-50': readonly },
        ]"
        v-bind="$attrs"
        @input="handleInput"
        @change="$emit('change', $event)"
        @blur="$emit('blur', $event)"
        @focus="$emit('focus', $event)"
      ></textarea>
      <div
        v-if="error"
        class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none"
      >
        <ExclamationCircleIcon class="h-5 w-5 text-red-500" aria-hidden="true" />
      </div>
    </div>
    <div class="mt-1 flex justify-between text-sm">
      <p v-if="error" class="text-red-600">
        {{ error }}
      </p>
      <p v-else-if="hint" class="text-gray-500">
        {{ hint }}
      </p>
      <div v-else class="flex-1"></div>
      
      <p v-if="showCharacterCount" class="text-gray-500">
        {{ characterCount }}/{{ maxlength }}
      </p>
    </div>
  </div>
</template>

<script setup>
import { ExclamationCircleIcon } from '@heroicons/vue/solid';
import { computed } from 'vue';

const props = defineProps({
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
  label: {
    type: String,
    default: '',
  },
  placeholder: {
    type: String,
    default: '',
  },
  rows: {
    type: [String, Number],
    default: 3,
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
  required: {
    type: Boolean,
    default: false,
  },
  maxlength: {
    type: [String, Number],
    default: null,
  },
  showCharacterCount: {
    type: Boolean,
    default: false,
  },
});

const emit = defineEmits([
  'update:modelValue',
  'change',
  'blur',
  'focus',
  'input',
]);

const characterCount = computed(() => {
  return String(props.modelValue || '').length;
});

const handleInput = (event) => {
  let value = event.target.value;
  
  if (props.maxlength && value.length > props.maxlength) {
    value = value.substring(0, props.maxlength);
  }
  
  emit('update:modelValue', value);
  emit('input', event);
};
</script>
