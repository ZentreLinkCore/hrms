<template>
  <button @click="showModal = true" class="btn btn-primary">Open Modal</button>

  <Modal v-model:show="showModal" :dialogClass="'modal-dialog-centered'">
    <template #header>
      <h5 class="modal-title">My Custom Header</h5>
      <button type="button" class="btn-close" @click="showModal = false"></button>
    </template>

    <template #body>
      <p>This is the modal body content.</p>
    </template>

    <template #footer>
      <button class="btn btn-secondary" @click="showModal = false">Close</button>
      <button class="btn btn-primary">Save changes</button>
    </template>
  </Modal>
</template>

<script setup>
import { ref } from 'vue';

// component
import Modal from '@/src/components/Modal.vue';

const pos = defineProps({
  data: {
    type: Object,
    required: true
  }
});

const showModal = ref(false);
</script>
