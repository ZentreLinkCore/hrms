<style>
.bounce-enter-active {
  animation: bounce-in 0.5s;
}
.bounce-leave-active {
  animation: bounce-in 0.5s reverse;
}
@keyframes bounce-in {
  0% {
    transform: scale(0);
  }
  50% {
    transform: scale(1.25);
  }
  100% {
    transform: scale(1);
  }
}
</style>

<template>
    <teleport to="body">
        <div class="modal-backdrop fade" :class="{ show: show }" v-if="show" @click.self="close"></div>
    </teleport>
    <Transition name="bounce">
        <div class="modal fade" :class="{ show: show }" tabindex="-1" style="display: block" v-if="show" @click.self="close">
            <div class="modal-dialog" :class="dialogClass">
                <div class="modal-content">
                <!-- Header slot -->
                    <div class="modal-header">
                        <slot name="header">
                            <h5 class="modal-title">Modal Title</h5>
                            <button type="button" class="btn-close" @click="close"></button>
                        </slot>
                    </div>

                    <!-- Body slot -->
                    <div class="modal-body">
                        <slot name="body">Default body content</slot>
                    </div>

                    <!-- Footer slot -->
                    <div class="modal-footer">
                        <slot name="footer">
                            <button type="button" class="btn btn-secondary" @click="close">Close</button>
                        </slot>
                    </div>
                </div>
            </div>
        </div>
    </Transition>
</template>

<script setup>
import { watch, onMounted, onBeforeUnmount } from 'vue';

const props = defineProps({
  show: Boolean,
  dialogClass: String
});
const emit = defineEmits(['update:show']);

// Close modal
function close() {
  emit('update:show', false);
}

// ESC key to close
function onKeydown(e) {
  if (e.key === 'Escape' && props.show) close();
}

let originalPaddingRight = '';
watch(
    () => props.show,
    (val) => {
        if (val) {
            originalPaddingRight = document.body.style.paddingRight || '';
            const scrollbarWidth = window.innerWidth - document.documentElement.clientWidth;
            document.body.classList.add('modal-open');
            document.body.style.overflow = 'hidden';
            document.body.style.paddingRight = scrollbarWidth ? `${scrollbarWidth}px` : originalPaddingRight;
        } else {
            document.body.classList.remove('modal-open');
            document.body.style.overflow = '';
            document.body.style.paddingRight = originalPaddingRight;
        }
    }
);

onMounted(() => window.addEventListener('keydown', onKeydown));
onBeforeUnmount(() => window.removeEventListener('keydown', onKeydown));
</script>
