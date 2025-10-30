<style scoped>
.offcanvas {
    transition: transform 0.3s ease-in-out, visibility 0.3s ease-in-out;
}

.offcanvas:not(.show) {
    transform: translateX(100%);
}

.offcanvas.show {
    transform: translateX(0);
}
</style>


<template>
    <div class="offcanvas offcanvas-end border-0 w-100" :class="{ show: isOpen }"
        :style="{ visibility: isOpen ? 'visible' : 'hidden' }" id="timesheet-mobile-drawer" v-offcanvas-back>
        <div class="offcanvas-header settings-panel-header justify-content-between bg-shape">
            <slot name="header"></slot>
            <div class="z-1" data-bs-theme="dark">
                <button class="btn-close z-1 mt-0" type="button" @click="close"></button>
            </div>
        </div>
        <div class="offcanvas-body scrollbar-overlay p-0 h-100" id="themeController">
            <slot name="body"></slot>
        </div>
        <div class="offcanvas-footer">
            <slot name="footer"></slot>
        </div>
    </div>
</template>

<script setup>
import { ref, watch, nextTick, onUnmounted } from 'vue';

const emit = defineEmits(['update:show']);

const props = defineProps({
    show: Boolean,
});

const isOpen = ref(false);

function close() {
    isOpen.value = false;
    emit('update:show', false);
}

watch(
    () => props.show,
    async (val) => {
        if (val) {
            await nextTick();
            requestAnimationFrame(() => (isOpen.value = true));
            document.body.style.overflow = 'hidden';
        } else {
            isOpen.value = false;
            document.body.style.overflow = '';
        }
    },
    { immediate: true }
);

onUnmounted(() => {
    document.body.style.overflow = '';
});
</script>