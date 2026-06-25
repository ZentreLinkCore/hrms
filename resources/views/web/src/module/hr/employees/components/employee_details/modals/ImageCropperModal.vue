<template>
    <Modal v-model:show="isVisible" dialogClass="max-w-2xl overflow-hidden shadow-2xl">
        <div class="shrink-0 px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between bg-slate-50/50 dark:bg-slate-800/50 z-20 backdrop-blur-md">
            <h3 class="text-xl font-bold text-slate-900 dark:text-white flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-cyan-100 dark:bg-cyan-900/30 flex items-center justify-center text-cyan-600 dark:text-cyan-400">
                    <i class="fa fa-crop"></i>
                </div>
                Crop Profile Picture
            </h3>
            <button type="button" @click="close" class="text-slate-400 hover:text-slate-600 hover:rotate-90 transition-all duration-300">
                <i class="fa fa-times"></i>
            </button>
        </div>

        <div class="p-6 space-y-6">
            <!-- Cropper Container -->
            <div class="relative w-full aspect-video md:aspect-square bg-slate-100 dark:bg-slate-900 rounded-2xl overflow-hidden border-2 border-slate-200 dark:border-slate-700 shadow-inner">
                <img ref="imageElement" :src="imageSrc" class="max-w-full block" alt="Source image" />
                
                <!-- Loading State Overlay -->
                <div v-if="!isReady" class="absolute inset-0 flex items-center justify-center bg-white/20 dark:bg-slate-900/40 backdrop-blur-sm z-50 transition-opacity">
                    <div class="flex flex-col items-center gap-3">
                        <i class="fa fa-circle-notch animate-spin text-3xl text-cyan-500"></i>
                        <p class="text-[10px] font-black uppercase text-slate-500 dark:text-slate-400 tracking-widest">Adjusting Viewport...</p>
                    </div>
                </div>
            </div>

            <!-- Controls -->
            <div class="flex items-center justify-between gap-4 p-2 bg-slate-50 dark:bg-slate-800/50 rounded-2xl border border-slate-100 dark:border-slate-700/50">
                <div class="flex items-center gap-1.5">
                    <button @click="zoom(0.1)" class="p-2.5 rounded-xl text-slate-600 dark:text-slate-400 hover:bg-white dark:hover:bg-slate-800 hover:shadow-sm hover:text-cyan-600 dark:hover:text-cyan-400 transition-all active:scale-95" title="Zoom In">
                        <i class="fa fa-search-plus"></i>
                    </button>
                    <button @click="zoom(-0.1)" class="p-2.5 rounded-xl text-slate-600 dark:text-slate-400 hover:bg-white dark:hover:bg-slate-800 hover:shadow-sm hover:text-cyan-600 dark:hover:text-cyan-400 transition-all active:scale-95" title="Zoom Out">
                        <i class="fa fa-search-minus"></i>
                    </button>
                    <div class="w-px h-6 bg-slate-200 dark:bg-slate-700 mx-2"></div>
                    <button @click="rotate(-90)" class="p-2.5 rounded-xl text-slate-600 dark:text-slate-400 hover:bg-white dark:hover:bg-slate-800 hover:shadow-sm hover:text-cyan-600 dark:hover:text-cyan-400 transition-all active:scale-95" title="Rotate Left">
                        <i class="fa fa-undo"></i>
                    </button>
                    <button @click="rotate(90)" class="p-2.5 rounded-xl text-slate-600 dark:text-slate-400 hover:bg-white dark:hover:bg-slate-800 hover:shadow-sm hover:text-cyan-600 dark:hover:text-cyan-400 transition-all active:scale-95" title="Rotate Right">
                        <i class="fa fa-redo"></i>
                    </button>
                </div>
                
                <button @click="reset" class="px-4 py-2 text-[10px] font-black text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 uppercase tracking-[0.2em] transition-colors">
                    Reset Frame
                </button>
            </div>
        </div>

        <div class="shrink-0 px-6 py-4 border-t border-slate-100 dark:border-slate-800 flex flex-col-reverse sm:flex-row items-center justify-end gap-3 sm:gap-4 bg-slate-50/50 dark:bg-slate-800/50 z-20 backdrop-blur-md">
            <button @click="close" class="w-full sm:w-auto px-6 py-2.5 rounded-xl text-sm font-bold text-slate-600 dark:text-slate-400 hover:bg-white dark:hover:bg-slate-800 hover:shadow-sm border border-transparent hover:border-slate-200 dark:hover:border-slate-700 transition-all">
                Cancel
            </button>
            <button @click="confirm" class="w-full sm:w-auto justify-center px-8 py-2.5 rounded-xl text-sm font-bold text-white bg-cyan-600 hover:bg-cyan-700 shadow-lg shadow-cyan-600/30 transition-all flex items-center gap-2 active:scale-95">
                <i class="fa fa-check"></i>
                Set Profile Image
            </button>
        </div>
    </Modal>
</template>

<script setup>
import { ref, watch, onUnmounted, nextTick, shallowRef } from 'vue';
import Modal from '@/src/components/Modal.vue';
import Cropper from 'cropperjs';

const props = defineProps({
    show: Boolean,
    imageSrc: String,
});

const emit = defineEmits(['update:show', 'confirm']);

const isVisible = ref(props.show);
const isReady = ref(false);
const imageElement = ref(null);
const cropper = shallowRef(null);

watch(() => props.show, async (newVal) => {
    isVisible.value = newVal;
    if (newVal) {
        await nextTick();
        // Give the modal animation a moment to settle so dimensions are correct
        setTimeout(() => {
            initCropper();
        }, 150);
    } else {
        destroyCropper();
    }
});

watch(isVisible, (newVal) => {
    emit('update:show', newVal);
});

const initCropper = () => {
    if (!imageElement.value) return;
    
    const setup = () => {
        isReady.value = false;
        destroyCropper();
        
        console.log("Initializing Cropper on image...");
        
        // Handle potential ESM/CJS interop issues
        const CropperConstructor = Cropper.default || Cropper;
        
        try {
            cropper.value = new CropperConstructor(imageElement.value, {
                aspectRatio: 1,
                viewMode: 1,
                dragMode: 'move',
                guides: false,
                center: true,
                highlight: false,
                cropBoxMovable: false,
                cropBoxResizable: false,
                toggleDragModeOnDblclick: false,
                background: false,
                ready() {
                    console.log("Cropper Ready! zoom method exists:", typeof cropper.value?.zoom === 'function');
                    isReady.value = true;
                },
            });
            console.log("Cropper initialized object:", cropper.value);
        } catch (err) {
            console.error("Failed to initialize Cropper:", err);
        }
    };

    if (imageElement.value.complete) {
        setup();
    } else {
        imageElement.value.onload = setup;
    }
};

const zoom = (val) => cropper.value?.zoom(val);
const rotate = (deg) => cropper.value?.rotate(deg);

const destroyCropper = () => {
    if (cropper.value) {
        cropper.value.destroy();
        cropper.value = null;
    }
    isReady.value = false;
};

const reset = () => cropper.value?.reset();

const close = () => {
    isVisible.value = false;
};

const confirm = () => {
    if (!cropper.value) return;
    
    const canvas = cropper.value.getCroppedCanvas({
        width: 400,
        height: 400,
        imageSmoothingEnabled: true,
        imageSmoothingQuality: 'high',
    });

    canvas.toBlob((blob) => {
        emit('confirm', blob);
        close();
    }, 'image/jpeg', 0.9);
};

onUnmounted(() => {
    destroyCropper();
});
</script>

<style scoped>
@import 'cropperjs/dist/cropper.css';

/* Standard Cropper UI Overrides */
:deep(.cropper-view-box) {
    outline: 2px solid #0891b2;
    outline-color: rgba(8, 145, 178, 0.7);
    border-radius: 12px;
}

:deep(.cropper-line), 
:deep(.cropper-point) {
    background-color: #0891b2;
    display: none; /* Hide resizing points since we force 1:1 */
}

:deep(.cropper-modal) {
    background-color: rgba(15, 23, 42, 0.85); /* Slate-900 with opacity */
    backdrop-filter: blur(4px);
}

:deep(.cropper-face) {
    background-color: transparent;
}

/* Custom Scrollbar for responsiveness if needed */
.custom-scrollbar::-webkit-scrollbar {
    width: 4px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: transparent;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background: #e2e8f0;
    border-radius: 10px;
}
</style>
