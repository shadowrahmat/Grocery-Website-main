import { defineStore } from 'pinia';
import { ref } from 'vue';

export const useCartStore = defineStore('cart', () => {
    const drawerOpen = ref(false);

    function toggleDrawer() {
        drawerOpen.value = !drawerOpen.value;
    }

    function openDrawer() {
        drawerOpen.value = true;
    }

    function closeDrawer() {
        drawerOpen.value = false;
    }

    return { drawerOpen, toggleDrawer, openDrawer, closeDrawer };
});
