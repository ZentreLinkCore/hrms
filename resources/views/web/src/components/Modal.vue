<style scoped>
  /* Hide completely when not shown */
  .modal:not(.fade-in),
  .modal-backdrop:not(.fade-in) {
    display: none !important;
  }
</style>

<template>
  <teleport to="body">
    <!-- Backdrop -->
    <div class="modal-backdrop fade" :class="{ 'fade-in': visible, show: showClass }" v-if="visible" @click.self="close"></div>
  </teleport>

  <!-- Modal -->
  <div class="modal fade" :class="{ 'fade-in': visible, show: showClass }" tabindex="-1" style="display: block"
    v-show="visible" @click.self="close">
    <div class="modal-dialog" :class="dialogClass">
      <div class="modal-content" :class="contentClass">
         <slot>
          <!-- Header slot -->
          <div class="modal-header">
            <h5 class="modal-title">Modal Title</h5>
            <button type="button" class="btn-close" @click="close"></button>
          </div>

          <!-- Body slot -->
          <div class="modal-body">
            Default body content
          </div>

          <!-- Footer slot -->
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" @click="close">Close</button>
          </div>
        </slot>
      </div>
    </div>
  </div>
</template>

<script setup>
import { watch, ref, nextTick, onMounted, onBeforeUnmount } from 'vue';

defineOptions({
  inheritAttrs: false
});

const props = defineProps({
  show: Boolean,
  dialogClass: String,
  contentClass: String
});
const emit = defineEmits(['update:show']);

function close() {
  if (window.getSelection().toString()) return;
  emit('update:show', false);
}

function onKeydown(e) {
  if (e.key === 'Escape' && props.show) close();
}

let originalPaddingRight = '';
const visible = ref(false);      // controls v-show
const showClass = ref(false);    // controls .show class separately

watch(
  () => props.show,
  async (val) => {
    if (val) {
      visible.value = true;
      await nextTick(); // wait DOM paint
      requestAnimationFrame(() => {
        showClass.value = true;
      });

      originalPaddingRight = document.body.style.paddingRight || '';
      const scrollbarWidth = window.innerWidth - document.documentElement.clientWidth;
      document.body.classList.add('modal-open');
      document.body.style.overflow = 'hidden';
      document.body.style.paddingRight = scrollbarWidth ? `${scrollbarWidth}px` : originalPaddingRight;
    } else {
      showClass.value = false;
      setTimeout(() => {
        visible.value = false;
      }, 300);
      document.body.classList.remove('modal-open');
      document.body.style.overflow = '';
      document.body.style.paddingRight = originalPaddingRight;
    }
  },
  { immediate: true }
);

onMounted(() => window.addEventListener('keydown', onKeydown));
onBeforeUnmount(() => window.removeEventListener('keydown', onKeydown));
</script>
