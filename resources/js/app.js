import '../css/app.css';
import './bootstrap';

import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { createApp, h } from 'vue';
import {  router} from '@inertiajs/vue3';
import { InertiaProgress } from '@inertiajs/progress';
import { ZiggyVue } from '../../vendor/tightenco/ziggy';


// Import our custom components
import NavLink from '@/Components/NavLink.vue';
// import MobileNavLink from '@/Components/MobileNavLink.vue';
import Notifications from '@/Components/Notifications.vue';
import Button from '@/Components/Button.vue';
import Input from '@/Components/Input.vue';
import Label from '@/Components/Label.vue';
import Checkbox from '@/Components/Checkbox.vue';
import Select from '@/Components/Select.vue';
import Textarea from '@/Components/Textarea.vue';
import Modal from '@/Components/Modal.vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import InputError from '@/Components/InputError.vue';
import LoadingButton from '@/Components/LoadingButton.vue';


// Import shared data and plugins
import { appState } from '@/Shared/data';
import notifications from '@/Shared/notifications';



// Create a global event bus
const eventBus = {
    on(event, callback) {
        document.addEventListener(event, (e) => callback(e.detail));
    },
    dispatch(event, data) {
        document.dispatchEvent(new CustomEvent(event, { detail: data }));
    },
    remove(event, callback) {
        document.removeEventListener(event, callback);
    },
};

// Make event bus available globally
window.eventBus = eventBus;

const appName = import.meta.env.VITE_APP_NAME || 'Krisposs Ghana LTD';

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: (name) =>
        resolvePageComponent(
            `./Pages/${name}.vue`,
            import.meta.glob('./Pages/**/*.vue'),
        ),
        setup({ el, App, props, plugin }) {
            const app = createApp({ render: () => h(App, props) });
        
            // Inertia plugin
            app.use(plugin);
        
            // Ziggy route helper (if ZiggyVue & Ziggy are imported above)
            app.use(ZiggyVue, Ziggy);
        
            // Register global components (assumes imports above)
            app.component('NavLink', NavLink);
            // app.component('MobileNavLink', MobileNavLink);
            app.component('Notifications', Notifications);
            app.component('Button', Button);
            app.component('Input', Input);
            app.component('Label', Label);
            app.component('Checkbox', Checkbox);
            app.component('Select', Select);
            app.component('Textarea', Textarea);
            app.component('Modal', Modal);
            app.component('Dropdown', Dropdown);
            app.component('DropdownLink', DropdownLink);
            app.component('InputError', InputError);
            app.component('LoadingButton', LoadingButton);
        
        
        
            // Provide app state and event bus (assumes appState/eventBus variables exist)
            app.provide('appState', appState);
            app.provide('eventBus', eventBus);
        
            // Provide notifications only if it's defined (prevents "undefined" errors)
            if (typeof notifications !== 'undefined') {
              app.provide('notifications', notifications);
            }
        
            // Global error handler (safe-guarded use of notifications)
            app.config.errorHandler = (err, vm, info) => {
              console.error('Vue error:', { err, vm, info });
              if (typeof notifications !== 'undefined' && notifications.error) {
                notifications.error('An unexpected error occurred. Please try again.');
              }
            };
        
            // Global properties (filters)
            app.config.globalProperties.$filters = {
              formatDate(date, format = 'short') {
                return appState.formatDate(date, format);
              },
              formatCurrency(amount) {
                return appState.formatCurrency(amount);
              },
              truncate(text, length = 100) {
                return appState.truncate(text, length);
              },
            };
        
            // Global directive
            app.directive('focus', {
              mounted(el) {
                el.focus();
              },
            });
        
            // Mount the app
            app.mount(el);
        
       
            return app;
          },
    progress: {
        delay: 250,
        color: '#00008B',
        includeCSS: true,
        showSpinner: false,
        easing: 'ease',
        speed: 500,
        trickle: true,
        trickleSpeed: 200,
        minimum: 0.08,
        parent: 'body',
      },
});


// Handle Inertia events
router.on('start', () => {
    // Close all menus when navigating
    appState.closeAllMenus();
});

router.on('finish', () => {
    // Scroll to top on page change
    window.scrollTo(0, 0);
});

// Handle page expiration
window.addEventListener('inertia:expired', () => {
    notifications.error('Your session has expired. Please refresh the page.');
});

// Handle offline/online status
window.addEventListener('offline', () => {
    notifications.warning('You are currently offline. Some features may be limited.', { persistent: true });
});

window.addEventListener('online', () => {
    notifications.success('Your connection has been restored.');
});

// Check initial connection status
if (!navigator.onLine) {
    notifications.warning('You are currently offline. Some features may be limited.', { persistent: true });
}

// Add a global error handler for unhandled promise rejections
window.addEventListener('unhandledrejection', (event) => {
    console.error('Unhandled promise rejection:', event.reason);
    
    // Show a user-friendly error message
    if (event.reason?.response?.data?.message) {
        notifications.error(event.reason.response.data.message);
    } else if (event.reason?.message) {
        notifications.error(event.reason.message);
    } else {
        notifications.error('An unexpected error occurred. Please try again.');
    }
    
    // Prevent the default handler
    event.preventDefault();
});


InertiaProgress.init({
    color: '#4f46e5',
    showSpinner: false,
});