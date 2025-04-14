<template>
    <div class="offcanvas offcanvas-end settings-panel border-0" id="settings-offcanvas" tabindex="-1" aria-labelledby="settings-offcanvas">
        <div class="offcanvas-header settings-panel-header justify-content-between bg-shape">
            <div class="z-1 py-1">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <h5 class="text-white mb-0 me-2">
                        <span class="fas fa-palette me-2 fs-9"></span>Settings
                    </h5>
                    <button class="btn btn-primary btn-sm rounded-pill mt-0 mb-0" data-theme-control="reset" style="font-size:12px">
                        <span class="fas fa-redo-alt me-1" data-fa-transform="shrink-3"></span>Reset
                    </button>
                </div>
                <p class="mb-0 fs-10 text-white opacity-75"> Set your own customized style</p>
            </div>
            <div class="z-1" data-bs-theme="dark">
                <button class="btn-close z-1 mt-0" type="button" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
        </div>
        <div class="offcanvas-body scrollbar-overlay px-x1 h-100" id="themeController">
            <div class="d-flex justify-content-between">
                <div class="d-flex align-items-start">
                    <img class="me-2" src="https://prium.github.io/falcon/v3.23.0/assets/img/icons/arrows-h.svg" width="20" alt="" />
                    <div class="flex-1">
                        <h5 class="fs-9">Fluid Layout</h5>
                        <p class="fs-10 mb-0">Toggle container layout system </p>
                    </div>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input ms-0" id="mode-fluid" type="checkbox" v-model="change.fluid" @change="setCustomizeStyle(change.fluid, 'fluid')"/>
                </div>
            </div>
            <hr />
            <div class="d-flex align-items-start"><img class="me-2"
                    src="https://prium.github.io/falcon/v3.23.0/assets/img/icons/paragraph.svg" width="20" alt="" />
                <div class="flex-1">
                    <h5 class="fs-9 d-flex align-items-center">Navigation Position</h5>
                    <p class="fs-10 mb-2">Select a suitable navigation system for your web application </p>
                    <div>
                        <select class="form-select form-select-sm" aria-label="Navbar position" data-theme-control="navbarPosition" v-model="change.navigation" @change="setCustomizeStyle(change.navigation, 'navigation')">
                            <option value="vertical">Vertical</option>
                            <option value="top">Top</option>
                            <option value="double-top">Double Top</option>
                        </select>
                    </div>
                </div>
            </div>
            <hr />
            <h5 class="fs-9 d-flex align-items-center">Vertical Navbar Style</h5>
            <p class="fs-10 mb-0">Switch between styles for your vertical navbar </p>
            <p> <a class="fs-10"
                    href="https://prium.github.io/falcon/v3.23.0/modules/components/navs-and-tabs/vertical-navbar.html#navbar-styles">See
                    Documentation</a></p>
            <div class="btn-group d-block w-100 btn-group-navbar-style">
                <div class="row gx-2">
                    <div class="col-6">
                        <input class="btn-check" id="navbar-style-transparent" type="radio" name="navbarStyle" value="transparent" v-model="change.sidebarStyle" @change.prevent="setCustomizeStyle(change.sidebarStyle, 'sidebarStyle')" />
                        <label class="btn d-block w-100 btn-navbar-style fs-10" for="navbar-style-transparent"> 
                            <img class="img-fluid img-prototype" src="/public/assets/images/generic/default.png" alt="" />
                            <span class="label-text">Transparent</span>
                        </label>
                    </div>
                    <div class="col-6">
                        <input class="btn-check" id="navbar-style-inverted" type="radio" name="navbarStyle" value="inverted" v-model="change.sidebarStyle" @change.prevent="setCustomizeStyle(change.sidebarStyle, 'sidebarStyle')" />
                        <label class="btn d-block w-100 btn-navbar-style fs-10" for="navbar-style-inverted"> 
                            <img class="img-fluid img-prototype" src="/public/assets/images/generic/inverted.png" alt="" />
                            <span class="label-text">Inverted</span>
                        </label>
                    </div>
                    <div class="col-6">
                        <input class="btn-check" id="navbar-style-card" type="radio" name="navbarStyle" value="card" v-model="change.sidebarStyle" @change.prevent="setCustomizeStyle(change.sidebarStyle, 'sidebarStyle')" />
                        <label class="btn d-block w-100 btn-navbar-style fs-10" for="navbar-style-card"> 
                            <img class="img-fluid img-prototype" src="/public/assets/images/generic/card.png" alt="" />
                            <span class="label-text">Card</span>
                        </label>
                    </div>
                    <div class="col-6">
                        <input class="btn-check" id="navbar-style-vibrant" type="radio" name="navbarStyle" value="vibrant" v-model="change.sidebarStyle" @change.prevent="setCustomizeStyle(change.sidebarStyle, 'sidebarStyle')" />
                        <label class="btn d-block w-100 btn-navbar-style fs-10" for="navbar-style-vibrant"> 
                            <img class="img-fluid img-prototype" src="/public/assets/images/generic/vibrant.png" alt="" />
                            <span class="label-text">Vibrant</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import { 
    getStoredSidebarStyle, 
    setSidebarStyle 
} from '@/src/utils/theme';


const change = ref({ fluid: false, navigation: 'vertical', sidebarStyle: 'transparent' });

const toggleContainerClass = (isFluid) => {
    const container = document.querySelector('.container') || document.querySelector('.container-fluid');
    if (!container) return;

    container.classList.toggle('container-fluid', isFluid);
    container.classList.toggle('container', !isFluid);
};

const setCustomizeStyle = (value, type) => {
    if(type == 'fluid') {
        localStorage.setItem('isContainer', value);
        change.value.fluid = value;
        toggleContainerClass(value);   
    }
    
    if(type == 'navigation') {
        localStorage.setItem('isNavPosition', value);
        change.value.navigation = value;
        location.reload();
    }

    if(type == 'sidebarStyle') {
        const storedSidebarStyle = getStoredSidebarStyle();

        const sidebar = document.querySelector('.navbar-vertical');
        const topbar = document.querySelector('.navbar-top');

        if (sidebar) {
            sidebar.classList.remove('navbar-' + storedSidebarStyle);
            sidebar.classList.add('navbar-' + value);
        }

        if (topbar) {
            topbar.classList.remove('navbar-' + storedSidebarStyle);
            topbar.classList.add('navbar-' + value);
        }

        change.value.sidebarStyle = value;
        setSidebarStyle(value);
    }
};

onMounted(() => {
  const isNavPosition = localStorage.getItem('isNavPosition') || 'vertical';
  const isSidebarStyle = getStoredSidebarStyle() || 'transparent';

  change.value.navigation = isNavPosition;
  change.value.sidebarStyle = isSidebarStyle;

  const sidebar = document.querySelector('.navbar-vertical');
  const topbar = document.querySelector('.navbar-top');

  if (sidebar) {
    sidebar.classList.add('navbar-' + isSidebarStyle);
  }

  if (topbar) {
    topbar.classList.add('navbar-' + isSidebarStyle);
  }
});
</script>