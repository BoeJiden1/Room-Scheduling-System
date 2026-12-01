import './bootstrap';
import '../../vendor/masmerise/livewire-toaster/resources/js';
import './../../vendor/power-components/livewire-powergrid/dist/powergrid';
import { setTheme, getTheme, getAvailableThemes, initTheme, nextTheme } from './theme';

// Expose theme functions globally for Alpine/Livewire
window.themeUtils = {
    setTheme,
    getTheme,
    getAvailableThemes,
    initTheme,
    nextTheme
};

// ============================================
// Lazy-loaded Libraries (Code Splitting)
// ============================================

// ApexCharts - Only loaded when needed (Dashboard)
let apexChartsPromise = null;
window.loadApexCharts = async () => {
    if (window.ApexCharts) return window.ApexCharts;
    
    if (!apexChartsPromise) {
        apexChartsPromise = import('apexcharts').then(module => {
            window.ApexCharts = module.default;
            return module.default;
        });
    }
    return apexChartsPromise;
};

// Flatpickr - Only loaded when needed (Date/Time pickers)
let flatpickrPromise = null;
window.loadFlatpickr = async () => {
    if (window.flatpickr) return window.flatpickr;
    
    if (!flatpickrPromise) {
        flatpickrPromise = import('flatpickr').then(module => {
            window.flatpickr = module.default;
            return module.default;
        });
    }
    return flatpickrPromise;
};

// ============================================
// Modal Scroll Lock Utility
// ============================================
window.modalUtils = {
    openCount: 0,
    
    open() {
        this.openCount++;
        if (this.openCount === 1) {
            const scrollbarWidth = window.innerWidth - document.documentElement.clientWidth;
            document.body.style.setProperty('--scrollbar-width', scrollbarWidth + 'px');
            document.body.classList.add('modal-open');
        }
    },
    
    close() {
        this.openCount = Math.max(0, this.openCount - 1);
        if (this.openCount === 0) {
            document.body.classList.remove('modal-open');
            document.body.style.removeProperty('--scrollbar-width');
        }
    },
    
    closeAll() {
        this.openCount = 0;
        document.body.classList.remove('modal-open');
        document.body.style.removeProperty('--scrollbar-width');
    }
};

// Auto-detect modals via MutationObserver for Livewire components
document.addEventListener('DOMContentLoaded', () => {
    const observer = new MutationObserver((mutations) => {
        mutations.forEach((mutation) => {
            mutation.addedNodes.forEach((node) => {
                if (node.nodeType === 1 && node.matches && node.matches('[role="dialog"]')) {
                    window.modalUtils.open();
                }
            });
            mutation.removedNodes.forEach((node) => {
                if (node.nodeType === 1 && node.matches && node.matches('[role="dialog"]')) {
                    window.modalUtils.close();
                }
            });
        });
    });
    
    observer.observe(document.body, { childList: true, subtree: true });
});

// Livewire hook for modal state changes
document.addEventListener('livewire:init', () => {
    Livewire.hook('morph.added', ({ el }) => {
        if (el.matches && el.matches('[role="dialog"]')) {
            window.modalUtils.open();
        }
    });
    
    Livewire.hook('morph.removed', ({ el }) => {
        if (el.matches && el.matches('[role="dialog"]')) {
            window.modalUtils.close();
        }
    });
});
