<style lang="scss">
.bg-auth-card-shape {
  background-image: url('/public/assets/images/icons/spot-illustrations/half-circle.png');
}
</style>

<template>
  <main class="main" id="top">
    <div class="container-fluid">
      <div class="row min-vh-100 flex-center g-0">
        <div class="col-lg-8 col-xxl-5 py-3 position-relative"><img class="bg-auth-circle-shape"
            src="/public/assets/images/icons/spot-illustrations/bg-shape.png" alt="" width="250"><img
            class="bg-auth-circle-shape-2" src="/public/assets/images/icons/spot-illustrations/shape-1.png" alt=""
            width="150">
          <div class="card overflow-hidden z-1">
            <div class="card-body p-0">
              <div class="row g-0 h-100">
                <div class="col-md-5 text-center bg-card-gradient">
                  <div class="position-relative p-4 pt-md-5 pb-md-7" data-bs-theme="light">
                    <div class="bg-holder bg-auth-card-shape"></div><!--/.bg-holder-->
                    <div class="z-1 position-relative"><a
                        class="link-light mb-4 font-sans-serif fs-5 d-inline-block fw-bolder"
                        href="https://prium.github.io/falcon/v3.23.0/index.html">SUBuilder HRMS</a>
                      <p class="opacity-75 text-white">Simplify HR operations and empower your workforce with SUBuilder
                        HRMS — your all-in-one HR solution.</p>
                    </div>
                  </div>
                  <div class="mt-3 mb-4 mt-md-4 mb-md-5" data-bs-theme="light">
                    <p class="mb-0 mt-4 mt-md-5 fs-10 fw-semi-bold text-white opacity-75">Read our <a
                        class="text-decoration-underline text-white" href="#!">terms</a> and <a
                        class="text-decoration-underline text-white" href="#!">conditions </a></p>
                  </div>
                </div>
                <div class="col-md-7 d-flex flex-center">
                  <router-view></router-view>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>
</template>

<script setup>
import { ref, onMounted } from 'vue';

const isDarkTheme = ref(false);

const getStoredTheme = () => localStorage.getItem('theme');

const setTheme = (theme) => {
  document.documentElement.setAttribute('data-bs-theme', theme);
};

onMounted(() => {
  const storedTheme = getStoredTheme();
  if (storedTheme) {
    isDarkTheme.value = storedTheme === 'dark';
    setTheme(storedTheme);
  } else {
    const preferredTheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    isDarkTheme.value = preferredTheme === 'dark';
    setTheme(preferredTheme);
  }
});
</script>