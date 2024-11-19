<style scoped>
.spinner-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: var(--bs-body-bg);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 9999;
}

.loader {
  --w:10ch;
  font-weight: bold;
  font-family: monospace;
  font-size: 30px;
  line-height: 1.4em;
  letter-spacing: var(--w);
  width: var(--w);
  overflow: hidden;
  white-space: nowrap;
  color: var(--bs-body-color);
  text-shadow: 
        calc( 0*var(--w)) 0 var(--bs-body-color),calc(-1*var(--w)) 0 var(--bs-body-color),calc(-2*var(--w)) 0 var(--bs-body-color),calc(-3*var(--w)) 0 var(--bs-body-color),calc(-4*var(--w)) 0 var(--bs-body-color), 
        calc(-5*var(--w)) 0 var(--bs-body-color),calc(-6*var(--w)) 0 var(--bs-body-color),calc(-7*var(--w)) 0 var(--bs-body-color),calc(-8*var(--w)) 0 var(--bs-body-color),calc(-9*var(--w)) 0 var(--bs-body-color);
  animation: l20 2s infinite linear;
}
.loader:before {
  content:"Loading...";
}

@keyframes l20 {
  9.09% {text-shadow: 
        calc( 0*var(--w)) -10px var(--bs-body-color),calc(-1*var(--w)) 0 var(--bs-body-color),calc(-2*var(--w)) 0 var(--bs-body-color),calc(-3*var(--w)) 0 var(--bs-body-color),calc(-4*var(--w)) 0 var(--bs-body-color), 
        calc(-5*var(--w)) 0 var(--bs-body-color),calc(-6*var(--w)) 0 var(--bs-body-color),calc(-7*var(--w)) 0 var(--bs-body-color),calc(-8*var(--w)) 0 var(--bs-body-color),calc(-9*var(--w)) 0 var(--bs-body-color)}
  18.18% {text-shadow: 
        calc( 0*var(--w)) 0 var(--bs-body-color),calc(-1*var(--w)) -10px var(--bs-body-color),calc(-2*var(--w)) 0 var(--bs-body-color),calc(-3*var(--w)) 0 var(--bs-body-color),calc(-4*var(--w)) 0 var(--bs-body-color), 
        calc(-5*var(--w)) 0 var(--bs-body-color),calc(-6*var(--w)) 0 var(--bs-body-color),calc(-7*var(--w)) 0 var(--bs-body-color),calc(-8*var(--w)) 0 var(--bs-body-color),calc(-9*var(--w)) 0 var(--bs-body-color)}
  27.27% {text-shadow: 
        calc( 0*var(--w)) 0 var(--bs-body-color),calc(-1*var(--w)) 0 var(--bs-body-color),calc(-2*var(--w)) -10px var(--bs-body-color),calc(-3*var(--w)) 0 var(--bs-body-color),calc(-4*var(--w)) 0 var(--bs-body-color), 
        calc(-5*var(--w)) 0 var(--bs-body-color),calc(-6*var(--w)) 0 var(--bs-body-color),calc(-7*var(--w)) 0 var(--bs-body-color),calc(-8*var(--w)) 0 var(--bs-body-color),calc(-9*var(--w)) 0 var(--bs-body-color)}
  36.36% {text-shadow: 
        calc( 0*var(--w)) 0 var(--bs-body-color),calc(-1*var(--w)) 0 var(--bs-body-color),calc(-2*var(--w)) 0 var(--bs-body-color),calc(-3*var(--w)) -10px var(--bs-body-color),calc(-4*var(--w)) 0 var(--bs-body-color), 
        calc(-5*var(--w)) 0 var(--bs-body-color),calc(-6*var(--w)) 0 var(--bs-body-color),calc(-7*var(--w)) 0 var(--bs-body-color),calc(-8*var(--w)) 0 var(--bs-body-color),calc(-9*var(--w)) 0 var(--bs-body-color)}
  45.45% {text-shadow: 
        calc( 0*var(--w)) 0 var(--bs-body-color),calc(-1*var(--w)) 0 var(--bs-body-color),calc(-2*var(--w)) 0 var(--bs-body-color),calc(-3*var(--w)) 0 var(--bs-body-color),calc(-4*var(--w)) -10px var(--bs-body-color), 
        calc(-5*var(--w)) 0 var(--bs-body-color),calc(-6*var(--w)) 0 var(--bs-body-color),calc(-7*var(--w)) 0 var(--bs-body-color),calc(-8*var(--w)) 0 var(--bs-body-color),calc(-9*var(--w)) 0 var(--bs-body-color)}
  54.54% {text-shadow: 
        calc( 0*var(--w)) 0 var(--bs-body-color),calc(-1*var(--w)) 0 var(--bs-body-color),calc(-2*var(--w)) 0 var(--bs-body-color),calc(-3*var(--w)) 0 var(--bs-body-color),calc(-4*var(--w)) 0 var(--bs-body-color), 
        calc(-5*var(--w)) -10px var(--bs-body-color),calc(-6*var(--w)) 0 var(--bs-body-color),calc(-7*var(--w)) 0 var(--bs-body-color),calc(-8*var(--w)) 0 var(--bs-body-color),calc(-9*var(--w)) 0 var(--bs-body-color)}
  63.63% {text-shadow: 
        calc( 0*var(--w)) 0 var(--bs-body-color),calc(-1*var(--w)) 0 var(--bs-body-color),calc(-2*var(--w)) 0 var(--bs-body-color),calc(-3*var(--w)) 0 var(--bs-body-color),calc(-4*var(--w)) 0 var(--bs-body-color), 
        calc(-5*var(--w)) 0 var(--bs-body-color),calc(-6*var(--w)) -10px var(--bs-body-color),calc(-7*var(--w)) 0 var(--bs-body-color),calc(-8*var(--w)) 0 var(--bs-body-color),calc(-9*var(--w)) 0 var(--bs-body-color)}
  72.72% {text-shadow: 
        calc( 0*var(--w)) 0 var(--bs-body-color),calc(-1*var(--w)) 0 var(--bs-body-color),calc(-2*var(--w)) 0 var(--bs-body-color),calc(-3*var(--w)) 0 var(--bs-body-color),calc(-4*var(--w)) 0 var(--bs-body-color), 
        calc(-5*var(--w)) 0 var(--bs-body-color),calc(-6*var(--w)) 0 var(--bs-body-color),calc(-7*var(--w)) -10px var(--bs-body-color),calc(-8*var(--w)) 0 var(--bs-body-color),calc(-9*var(--w)) 0 var(--bs-body-color)}
  81.81% {text-shadow: 
        calc( 0*var(--w)) 0 var(--bs-body-color),calc(-1*var(--w)) 0 var(--bs-body-color),calc(-2*var(--w)) 0 var(--bs-body-color),calc(-3*var(--w)) 0 var(--bs-body-color),calc(-4*var(--w)) 0 var(--bs-body-color), 
        calc(-5*var(--w)) 0 var(--bs-body-color),calc(-6*var(--w)) 0 var(--bs-body-color),calc(-7*var(--w)) 0 var(--bs-body-color),calc(-8*var(--w)) -10px var(--bs-body-color),calc(-9*var(--w)) 0 var(--bs-body-color)}
  90.90% {text-shadow: 
        calc( 0*var(--w)) 0 var(--bs-body-color),calc(-1*var(--w)) 0 var(--bs-body-color),calc(-2*var(--w)) 0 var(--bs-body-color),calc(-3*var(--w)) 0 var(--bs-body-color),calc(-4*var(--w)) 0 var(--bs-body-color), 
        calc(-5*var(--w)) 0 var(--bs-body-color),calc(-6*var(--w)) 0 var(--bs-body-color),calc(-7*var(--w)) 0 var(--bs-body-color),calc(-8*var(--w)) 0 var(--bs-body-color),calc(-9*var(--w)) -10px var(--bs-body-color)}
}
</style>

<template>
    <div v-if="isVisible" class="spinner-overlay">
        <div class="loader"></div>
    </div>
</template>

<script setup>
const props = defineProps({
    isVisible: Boolean
});
</script>
