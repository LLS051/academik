import { onUnmounted } from 'vue';

let activeLayouts = 0;

/**
 * Apply the brand colors to the whole document while a layout is in use, so
 * dialogs and menus rendered outside of the layout get them too.
 */
export function useBrandTheme(): void {
    if (typeof document === 'undefined') {
        return;
    }

    activeLayouts++;
    document.documentElement.classList.add('brand-theme');

    onUnmounted(() => {
        activeLayouts--;

        if (activeLayouts === 0) {
            document.documentElement.classList.remove('brand-theme');
        }
    });
}
