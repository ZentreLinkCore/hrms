import { ref, onMounted, onUnmounted } from 'vue';

export function useResponsive() {
  const windowWidth = ref(window.innerWidth);
  const windowHeight = ref(window.innerHeight);
  
  // Breakpoints based on Bootstrap defaults
  const breakpoints = {
    xs: 0,
    sm: 576,
    md: 768,
    lg: 992,
    xl: 1200,
    xxl: 1400
  };

  const handleResize = () => {
    windowWidth.value = window.innerWidth;
    windowHeight.value = window.innerHeight;
  };

  const isMobile = () => windowWidth.value < breakpoints.md;
  const isTablet = () => windowWidth.value >= breakpoints.md && windowWidth.value < breakpoints.lg;
  const isDesktop = () => windowWidth.value >= breakpoints.lg;
  const isSmallScreen = () => windowWidth.value < breakpoints.sm;
  const isExtraLarge = () => windowWidth.value >= breakpoints.xl;

  onMounted(() => {
    window.addEventListener('resize', handleResize);
  });

  onUnmounted(() => {
    window.removeEventListener('resize', handleResize);
  });

  return {
    windowWidth,
    windowHeight,
    breakpoints,
    isMobile,
    isTablet,
    isDesktop,
    isSmallScreen,
    isExtraLarge
  };
}
