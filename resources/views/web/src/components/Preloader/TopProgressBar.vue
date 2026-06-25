<template>
    <Transition
        enter-active-class="transition-opacity duration-150"
        enter-from-class="opacity-0"
        enter-to-class="opacity-100"
        leave-active-class="transition-opacity duration-300"
        leave-from-class="opacity-100"
        leave-to-class="opacity-0"
    >
        <div v-if="isVisible" class="progress-bar-wrapper">
            <div class="progress-bar-track">
                <div class="progress-bar-fill" :style="{ width: progress + '%' }"></div>
            </div>
        </div>
    </Transition>
</template>

<script setup>
import { ref, watch, onUnmounted } from 'vue'

const props = defineProps({
    isVisible: {
        type: Boolean,
        default: false
    }
})

const progress = ref(0)
let timer = null
let completeTimer = null

const startProgress = () => {
    progress.value = 0
    clearInterval(timer)
    clearTimeout(completeTimer)

    // Quickly jump to 30%, then slowly crawl to 85% to simulate real loading
    setTimeout(() => { progress.value = 30 }, 50)
    setTimeout(() => { progress.value = 55 }, 200)
    setTimeout(() => { progress.value = 72 }, 500)

    // Slowly crawl toward 85% — never reaching 100% until we're done
    timer = setInterval(() => {
        if (progress.value < 85) {
            progress.value += (85 - progress.value) * 0.04
        }
    }, 100)
}

const completeProgress = () => {
    clearInterval(timer)
    progress.value = 100
    completeTimer = setTimeout(() => {
        progress.value = 0
    }, 400)
}

watch(() => props.isVisible, (val) => {
    if (val) {
        startProgress()
    } else {
        completeProgress()
    }
})

onUnmounted(() => {
    clearInterval(timer)
    clearTimeout(completeTimer)
})
</script>

<style scoped>
.progress-bar-wrapper {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    z-index: 9999;
    height: 3px;
}

.progress-bar-track {
    width: 100%;
    height: 100%;
    background: transparent;
}

.progress-bar-fill {
    height: 100%;
    background: linear-gradient(90deg, #14b8a6, #0ea5e9, #14b8a6);
    background-size: 200% 100%;
    animation: shimmer-progress 1.5s linear infinite;
    border-radius: 0 2px 2px 0;
    box-shadow: 0 0 8px rgba(20, 184, 166, 0.7), 0 0 16px rgba(14, 165, 233, 0.4);
    transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

@keyframes shimmer-progress {
    0% { background-position: 200% 0; }
    100% { background-position: -200% 0; }
}
</style>
