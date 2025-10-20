<template>
    <div class="p-4 space-y-4">
      <button @click="showSuccess" class="btn btn-success">Success</button>
      <button @click="showError" class="btn btn-error">Error</button>
      <button @click="showWarning" class="btn btn-warning">Warning</button>
      <button @click="showInfo" class="btn btn-info">Info</button>
      <button @click="showPersistent" class="btn">Persistent Notification</button>
      <button @click="clearAll" class="btn btn-secondary">Clear All</button>
    </div>
  </template>
  
  <script setup>
  import notificationStore from '@/Shared/notifications'
  
  const { success, error, warning, info, clear } = notificationStore
  
  const showSuccess = () => {
    success('Operation completed successfully!')
  }
  
  const showError = () => {
    error('Something went wrong! Please try again.')
  }
  
  const showWarning = () => {
    warning('This action cannot be undone.')
  }
  
  const showInfo = () => {
    info('Here is some important information.')
  }
  
  const showPersistent = () => {
    // This notification won't auto-dismiss
    info('This is a persistent notification', { persistent: true })
    
    // Or with custom dismiss time
    // success('Custom duration', { dismissAfter: 10000 })
  }
  
  const clearAll = () => {
    clear()
  }
  </script>