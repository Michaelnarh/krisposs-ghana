<template>
    <!-- Delete Confirmation Modal -->
    <Modal
      :show="showDeleteModal"
      title="Confirm Deletion"
      size="lg"
      :loading="isDeleting"
      :disabled="isDeleting"
      confirmVariant="danger"
      confirmText="Delete"
      @confirm="confirmDelete"
      @close="closeDeleteModal"
    >
      <div class="p-6">
        <!-- Warning Icon -->
        <div class="flex justify-center mb-4">
          <div class="w-12 h-12 bg-red-100 dark:bg-red-900/30 rounded-full flex items-center justify-center">
            <svg class="w-6 h-6 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
            </svg>
          </div>
        </div>
  
        <!-- Message -->
        <div class="text-center mb-6">
          <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">
            Delete Sale Record?
          </h3>
          <p class="text-gray-600 dark:text-gray-400 text-sm">
            Are you sure you want to delete this sale record? This action cannot be undone and all data will be permanently removed.
          </p>
        </div>
  
        <!-- Sale Details (Optional) -->
        <div v-if="saleToDelete" class="bg-gray-50 dark:bg-gray-700/50 rounded-lg p-4 mb-6">
          <div class="grid grid-cols-2 gap-2 text-sm">
            <div class="text-gray-600 dark:text-gray-400">Description:</div>
            <div class="text-gray-900 dark:text-white font-medium truncate">
              {{ saleToDelete.description?.substring(0, 30) || 'No description' }}{{ saleToDelete.description?.length > 30 ? '...' : '' }}
            </div>
            
            <div class="text-gray-600 dark:text-gray-400">Amount:</div>
            <div class="text-gray-900 dark:text-white font-medium">
              {{ formatCurrency(saleToDelete.amount) }}
            </div>
            
            <div class="text-gray-600 dark:text-gray-400">Date:</div>
            <div class="text-gray-900 dark:text-white font-medium">
              {{ formatDate(saleToDelete.created_at) }}
            </div>
          </div>
        </div>
      </div>
    </Modal>
  </template>
  
  <script setup>
  import { ref } from 'vue';
  import Modal from '@/Components/Modal.vue';
  import { router } from '@inertiajs/vue3';
  import notifications from '@/Shared/notifications';
  
  // Modal state
  const showDeleteModal = ref(false);
  const saleToDelete = ref(null);
  const isDeleting = ref(false);
  
  // Open delete confirmation modal
  const openDeleteModal = (sale) => {
    saleToDelete.value = sale;
    showDeleteModal.value = true;
  };
  
  // Close modal
  const closeDeleteModal = () => {
    if (!isDeleting.value) {
      showDeleteModal.value = false;
      saleToDelete.value = null;
    }
  };
  
  // Confirm and execute deletion
  const confirmDelete = async () => {
    if (!saleToDelete.value) return;
  
    isDeleting.value = true;
    
    try {
      await router.delete(route('sales.destroy', saleToDelete.value.id), {
        preserveScroll: true,
        onSuccess: () => {
          notifications.success('Sale deleted successfully.');
          closeDeleteModal();
        },
        onError: () => {
          notifications.error('Failed to delete sale. Please try again.');
        },
        onFinish: () => {
          isDeleting.value = false;
        }
      });
    } catch (error) {
      notifications.error('An error occurred while deleting the sale.');
      isDeleting.value = false;
    }
  };
  
  // Utility functions (you can import these from your existing ones)
  const formatCurrency = (amount) => {
    return new Intl.NumberFormat('en-US', {
      style: 'currency',
      currency: 'GHS'
    }).format(amount);
  };
  
  const formatDate = (dateString) => {
    return new Date(dateString).toLocaleDateString('en-US', {
      year: 'numeric',
      month: 'short',
      day: 'numeric'
    });
  };
  
  // Expose the openDeleteModal function to parent component
  defineExpose({
    openDeleteModal
  });
  </script>