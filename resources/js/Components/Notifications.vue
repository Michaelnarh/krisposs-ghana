<template>
  <div class="fixed inset-0 flex items-end justify-center px-4 py-6 pointer-events-none sm:p-6 sm:items-start sm:justify-end z-50">
    <transition-group
      tag="div"
      enter-active-class="transform ease-out duration-300 transition"
      enter-from-class="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
      enter-to-class="translate-y-0 opacity-100 sm:translate-x-0"
      leave-active-class="transition ease-in duration-100"
      leave-from-class="opacity-100"
      leave-to-class="opacity-0"
      class="w-full flex flex-col space-y-4 sm:w-96"
    >
      <div
        v-for="notification in allNotifications"
        :key="notification.id"
        class="pointer-events-auto w-full max-w-sm overflow-hidden rounded-lg shadow-lg ring-1 ring-black ring-opacity-5"
        :class="notificationClasses(notification.type)"
      >
        <div class="p-4">
          <div class="flex items-start">
            <div class="flex-shrink-0">
              <component :is="notificationIcon(notification.type)" class="h-6 w-6" aria-hidden="true" />
            </div>
            <div class="ml-3 w-0 flex-1 pt-0.5">
              <p class="text-sm font-medium text-gray-900 dark:text-white">
                {{ notification.message }}
              </p>
            </div>
            <div class="ml-4 flex flex-shrink-0">
              <button
                @click="remove(notification.id)"
                class="inline-flex rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2"
                :class="notificationButtonClasses(notification.type)"
              >
                <span class="sr-only">Close</span>
                <XIcon class="h-5 w-5" aria-hidden="true" />
              </button>
            </div>
          </div>
        </div>
      </div>
    </transition-group>
  </div>
</template>

<script setup>
import { XIcon } from '@heroicons/vue/outline'
import { CheckCircleIcon, ExclamationCircleIcon, ExclamationIcon, InformationCircleIcon } from '@heroicons/vue/outline'
import notificationStore from '@/Shared/notifications' // Adjust path to your store

const { allNotifications, remove } = notificationStore

const notificationClasses = (type) => {
  const base = 'bg-white dark:bg-gray-800'
  const typeClasses = {
    success: 'border-l-4 border-green-500',
    error: 'border-l-4 border-red-500',
    warning: 'border-l-4 border-yellow-500',
    info: 'border-l-4 border-blue-500',
  }
  
  return `${base} ${typeClasses[type] || typeClasses.info}`
}

const notificationButtonClasses = (type) => {
  const base = 'inline-flex rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2'
  const typeClasses = {
    success: 'text-green-400 hover:text-green-500 focus:ring-green-500',
    error: 'text-red-400 hover:text-red-500 focus:ring-red-500',
    warning: 'text-yellow-400 hover:text-yellow-500 focus:ring-yellow-500',
    info: 'text-blue-400 hover:text-blue-500 focus:ring-blue-500',
  }
  
  return `${base} ${typeClasses[type] || typeClasses.info}`
}

const notificationIcon = (type) => {
  const icons = {
    success: CheckCircleIcon,
    error: ExclamationCircleIcon,
    warning: ExclamationIcon,
    info: InformationCircleIcon,
  }
  
  return icons[type] || InformationCircleIcon
}
</script>