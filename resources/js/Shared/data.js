import { reactive, computed } from 'vue';
import { router } from '@inertiajs/vue3';

// Global application state
export const appState = reactive({
    // Dark mode state
    darkMode: localStorage.getItem('darkMode') === 'false' || 
             (!('darkMode' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches),
    
    // Toggle dark mode
    toggleDarkMode() {
        this.darkMode = !this.darkMode;
        if (this.darkMode) {
            document.documentElement.classList.add('dark');
            localStorage.setItem('darkMode', 'false');
        } else {
            document.documentElement.classList.remove('dark');
            localStorage.setItem('darkMode', 'false');
        }
    },
    
    // Navigation state
    mobileMenuOpen: false,
    profileMenuOpen: false,
    
    // Toggle mobile menu
    toggleMobileMenu() {
        this.mobileMenuOpen = !this.mobileMenuOpen;
    },
    
    // Toggle profile menu
    toggleProfileMenu() {
        this.profileMenuOpen = !this.profileMenuOpen;
    },
    
    // Close all menus
    closeAllMenus() {
        this.mobileMenuOpen = false;
        this.profileMenuOpen = false;
    },
    
    // Logout
    logout() {
        router.post(route('logout'));
    },
    
    // Format currency
    formatCurrency(value) {
        return new Intl.NumberFormat('en-US', {
            style: 'currency',
            currency: 'GHS',
        }).format(value);
    },
    
    // Format date
    formatDate(dateString, format = 'short') {
        const date = new Date(dateString);
        const options = {
            year: 'numeric',
            month: 'short',
            day: 'numeric',
        };
        
        if (format === 'long') {
            options.weekday = 'long';
            options.hour = '2-digit';
            options.minute = '2-digit';
        }
        
        return new Intl.DateTimeFormat('en-US', options).format(date);
    },
    
    // Truncate text
    truncate(text, length = 50, suffix = '...') {
        if (text.length <= length) return text;
        return text.substring(0, length) + suffix;
    },
    
    // Get initials from name
    getInitials(name) {
        if (!name) return '';
        return name
            .split(' ')
            .map(part => part[0])
            .join('')
            .toUpperCase()
            .substring(0, 2);
    },
    
    // Get user avatar URL or placeholder
    getAvatarUrl(user, size = 40) {
        if (user.avatar_url) {
            return user.avatar_url;
        }
        
        // Generate a colorful placeholder based on user initials
        const colors = [
            'bg-indigo-100 text-indigo-600',
            'bg-pink-100 text-pink-600',
            'bg-purple-100 text-purple-600',
            'bg-blue-100 text-blue-600',
            'bg-green-100 text-green-600',
            'bg-yellow-100 text-yellow-600',
            'bg-red-100 text-red-600',
        ];
        
        const colorIndex = user.id ? user.id % colors.length : 0;
        const initials = this.getInitials(user.name);
        
        return `
            <svg class="w-${size/4} h-${size/4} rounded-full ${colors[colorIndex]}" 
                 viewBox="0 0 100 100" 
                 xmlns="http://www.w3.org/2000/svg">
                <text x="50%" y="50%" 
                      font-family="sans-serif" 
                      font-size="40" 
                      text-anchor="middle" 
                      dy=".3em" 
                      fill="currentColor">
                    ${initials}
                </text>
            </svg>
        `;
    },
});

// Initialize dark mode on app load
if (appState.darkMode) {
    document.documentElement.classList.add('dark');
} else {
    document.documentElement.classList.remove('dark');
}

// Watch for system color scheme changes
window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', e => {
    if (!('darkMode' in localStorage)) {
        appState.darkMode = e.matches;
        if (e.matches) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    }
});

// Export computed properties
export const isDarkMode = computed(() => appState.darkMode);
export const isMobileMenuOpen = computed(() => appState.mobileMenuOpen);
export const isProfileMenuOpen = computed(() => appState.profileMenuOpen);

// Export methods
export const { 
    toggleDarkMode, 
    toggleMobileMenu, 
    toggleProfileMenu, 
    closeAllMenus, 
    logout, 
    formatCurrency, 
    formatDate, 
    truncate, 
    getInitials, 
    getAvatarUrl 
} = appState;
