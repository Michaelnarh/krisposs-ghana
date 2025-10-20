import { ref, computed } from 'vue';

// Notification types
export const NOTIFICATION_TYPES = {
    SUCCESS: 'success',
    ERROR: 'error',
    WARNING: 'warning',
    INFO: 'info',
};

// Store for notifications
const notifications = ref([]);
const nextId = ref(1);

// Auto-dismiss timeout (in milliseconds)
const AUTO_DISMISS_DELAY = 5000;

// Add a new notification
const addNotification = (message, type = NOTIFICATION_TYPES.INFO, options = {}) => {
   
    const id = nextId.value++;
    const notification = {
        id,
        message,
        type,
        dismissAfter: options.dismissAfter !== undefined ? options.dismissAfter : AUTO_DISMISS_DELAY,
        persistent: options.persistent || false,
    };
    notifications.value.push(notification);
    
    // Auto-dismiss if not persistent
    if (!notification.persistent && notification.dismissAfter > 0) {
        setTimeout(() => {
            removeNotification(id);
        }, notification.dismissAfter);
    }
    
    return id;
};

// Remove a notification by ID
const removeNotification = (id) => {
    const index = notifications.value.findIndex(n => n.id === id);
    if (index !== -1) {
        notifications.value.splice(index, 1);
    }
};

// Clear all notifications
const clearNotifications = () => {
    notifications.value = [];
};

// Helper methods for different notification types
const success = (message, options = {}) => {
    return addNotification(message, NOTIFICATION_TYPES.SUCCESS, options);
};

const error = (message, options = {}) => {

    return addNotification(message, NOTIFICATION_TYPES.ERROR, options);
};

const warning = (message, options = {}) => {
    return addNotification(message, NOTIFICATION_TYPES.WARNING, options);
};

const info = (message, options = {}) => {
    return addNotification(message, NOTIFICATION_TYPES.INFO, options);
};

// Get all notifications
const allNotifications = computed(() => notifications.value);

// Check if there are any notifications
const hasNotifications = computed(() => notifications.value.length > 0);

// Check if there are any unread notifications
const hasUnreadNotifications = computed(() => 
    notifications.value.some(notification => !notification.read)
);

export default {
    // Types
    NOTIFICATION_TYPES,
    
    // State
    allNotifications,
    hasNotifications,
    hasUnreadNotifications,
    
    // Methods
    add: addNotification,
    remove: removeNotification,
    clear: clearNotifications,
    success,
    error,
    warning,
    info,
};
