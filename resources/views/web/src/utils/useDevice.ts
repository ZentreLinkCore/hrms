import { ref, onMounted, onUnmounted } from 'vue';

const isMobile = ref<boolean>(window.innerWidth <= 768);

function useDevice() {
  const updateWidth = () => {
    isMobile.value = window.innerWidth <= 768;
  };

  onMounted(() => {
    window.addEventListener('resize', updateWidth);
  });

  onUnmounted(() => {
    window.removeEventListener('resize', updateWidth);
  });

  return { isMobile };
}

export { useDevice, isMobile };
