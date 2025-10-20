<template>
  <div>
    <label v-if="label" :for="id || name" class="block text-sm font-medium text-gray-700">
      {{ label }}
      <span v-if="required" class="text-red-500">*</span>
    </label>
    <div class="relative mt-1">
      <select
        :id="id || name"
        :name="name"
        :value="modelValue"
        :class="[
          'block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm',
          { 'border-red-300 text-red-900 placeholder-red-300 focus:border-red-500 focus:outline-none focus:ring-red-500': error },
          { 'bg-gray-100 text-gray-500 cursor-not-allowed': disabled },
          { 'pl-3 pr-10 py-2': !multiple, 'pl-3 pr-10 py-2': multiple },
        ]"
        :multiple="multiple"
        :disabled="disabled"
        :required="required"
        v-bind="$attrs"
        @change="handleChange"
      >
        <option v-if="placeholder" value="" disabled selected hidden>
          {{ placeholder }}
        </option>
        <option
          v-for="option in options"
          :key="option.value"
          :value="option.value"
          :disabled="option.disabled"
          :selected="isOptionSelected(option)"
        >
          {{ option.label }}
        </option>
      </select>
      <div
        v-if="error"
        class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3"
      >
        <ExclamationCircleIcon class="h-5 w-5 text-red-500" aria-hidden="true" />
      </div>
    </div>
    <p v-if="error" class="mt-1 text-sm text-red-600">
      {{ error }}
    </p>
    <p v-else-if="hint" class="mt-1 text-xs text-gray-500">
      {{ hint }}
    </p>
  </div>
</template>

<script setup>
import { ExclamationCircleIcon } from '@heroicons/vue/solid';
import { computed } from 'vue';

const props = defineProps({
  modelValue: {
    type: [String, Number, Array, Object],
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
  options: {
    type: Array,
    required: true,
    validator: (value) => {
      return value.every(
        (option) =>
          typeof option === 'object' &&
          option !== null &&
          'value' in option &&
          'label' in option
      );
    },
  },
  multiple: {
    type: Boolean,
    default: false,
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
  required: {
    type: Boolean,
    default: false,
  },
  optionValue: {
    type: String,
    default: 'value',
  },
  optionLabel: {
    type: String,
    default: 'label',
  },
});

const emit = defineEmits(['update:modelValue', 'change']);

const normalizedOptions = computed(() => {
  return props.options.map((option) => ({
    value: option[props.optionValue],
    label: option[props.optionLabel],
    disabled: option.disabled || false,
  }));
});

const isOptionSelected = (option) => {
  if (props.multiple) {
    return Array.isArray(props.modelValue) && props.modelValue.includes(option.value);
  }
  return props.modelValue === option.value;
};

const handleChange = (event) => {
  let selectedValue;
  
  if (props.multiple) {
    const options = event.target.options;
    const selectedOptions = [];
    
    for (let i = 0; i < options.length; i++) {
      if (options[i].selected) {
        selectedOptions.push(options[i].value);
      }
    }
    
    selectedValue = selectedOptions;
  } else {
    selectedValue = event.target.value;
  }
  
  emit('update:modelValue', selectedValue);
  emit('change', selectedValue);
};
</script>
