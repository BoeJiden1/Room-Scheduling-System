/**
 * Theme Switcher Utility
 * 
 * This module handles theme switching on the client side.
 * Theme configuration is loaded from the server via window.themeConfig.
 * 
 * Usage:
 *   import { setTheme, getTheme, getAvailableThemes } from './theme';
 *   setTheme('ocean-blue');
 */

const THEME_KEY = 'app-theme';
const THEME_COOKIE_NAME = 'app_theme';

/**
 * Get theme configuration from server or fallback to defaults
 */
function getThemeConfig() {
    return window.themeConfig || {
        default: 'dusty-grape',
        themes: []
    };
}

/**
 * Get all available themes
 * @returns {Array} List of theme objects with id, name, description, and color
 */
export function getAvailableThemes() {
    return getThemeConfig().themes;
}

/**
 * Get the default theme ID
 * @returns {string} Default theme id
 */
export function getDefaultTheme() {
    return getThemeConfig().default;
}

/**
 * Set the active theme
 * @param {string} themeId - Theme identifier (e.g., 'dusty-grape', 'ocean-blue')
 * @returns {boolean} Whether the theme was successfully set
 */
export function setTheme(themeId) {
    const availableThemes = getAvailableThemes();
    const validTheme = availableThemes.find(t => t.id === themeId);

    if (!validTheme) {
        console.warn(`Theme "${themeId}" not found. Available themes:`, availableThemes.map(t => t.id));
        return false;
    }

    document.documentElement.setAttribute('data-theme', themeId);
    localStorage.setItem(THEME_KEY, themeId);

    // Set cookie for server-side rendering (1 year expiry)
    document.cookie = `${THEME_COOKIE_NAME}=${themeId}; path=/; max-age=31536000; SameSite=Lax`;

    // Dispatch event for reactive components
    window.dispatchEvent(new CustomEvent('theme-changed', { detail: { theme: themeId } }));

    return true;
}

/**
 * Get the current theme
 * @returns {string} Current theme id
 */
export function getTheme() {
    return document.documentElement.getAttribute('data-theme') || getDefaultTheme();
}

/**
 * Initialize theme from localStorage (call on page load)
 */
export function initTheme() {
    const savedTheme = localStorage.getItem(THEME_KEY);
    if (savedTheme) {
        setTheme(savedTheme);
    } else {
        // Apply default theme if no saved preference
        const defaultTheme = getDefaultTheme();
        if (defaultTheme && !document.documentElement.getAttribute('data-theme')) {
            document.documentElement.setAttribute('data-theme', defaultTheme);
        }
    }
}

/**
 * Cycle to the next theme (useful for quick toggle)
 */
export function nextTheme() {
    const availableThemes = getAvailableThemes();
    const currentTheme = getTheme();
    const currentIndex = availableThemes.findIndex(t => t.id === currentTheme);
    const nextIndex = (currentIndex + 1) % availableThemes.length;
    setTheme(availableThemes[nextIndex].id);
}

// Auto-initialize theme on script load
if (typeof window !== 'undefined') {
    initTheme();

    // Re-initialize on Livewire navigation
    document.addEventListener('livewire:navigated', () => {
        initTheme();
    });

    // Expose theme utilities globally for Alpine.js components
    window.themeUtils = {
        setTheme,
        getTheme,
        getAvailableThemes,
        getDefaultTheme,
        nextTheme,
        initTheme
    };
}
