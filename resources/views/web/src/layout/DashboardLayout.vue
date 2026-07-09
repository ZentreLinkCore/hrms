<style scoped>
/* @import '../../../../../public/assets/css/style.css'; */
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.15s ease;
}
.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

/* SimpleBar custom scrollbar styling */
:deep(.simplebar-scrollbar::before) {
  background-color: #cbd5e1;
  opacity: 0.5;
  border-radius: 10px;
}

:deep(.simplebar-scrollbar.simplebar-visible::before) {
  opacity: 1;
}

.dark :deep(.simplebar-scrollbar::before) {
  background-color: #334155;
}

:deep(.simplebar-track.simplebar-vertical) {
  width: 8px;
}

:deep(.simplebar-track.simplebar-horizontal) {
  height: 8px;
}
:deep(.simplebar-content-wrapper) {
  display: flex !important;
  flex-direction: column !important;
  height: 100% !important;
}
:deep(.simplebar-content) {
  display: flex !important;
  flex-direction: column !important;
  flex: 1 !important;
  min-height: 100% !important;
}
</style>

<template>
  <div :class="['h-dvh overflow-hidden flex transition-colors duration-300 bg-slate-50 dark:bg-slate-900', { 'dark': isDark }]">
    <!-- Mobile sidebar backdrop -->
    <Transition enter-active-class="transition-opacity duration-300" enter-from-class="opacity-0"
      enter-to-class="opacity-100" leave-active-class="transition-opacity duration-300" leave-from-class="opacity-100"
      leave-to-class="opacity-0">
      <div v-if="sidebarOpen" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-40 lg:hidden"
        @click="closeSidebar" aria-hidden="true" />
    </Transition>

    <!-- Sidebar -->
    <SidebarLayout 
      v-if="!route.meta?.hideSidebar"
      :is-open="sidebarOpen" 
      :is-minimized="sidebarMinimized" 
      :is-loading="isPortalSwitching"
      @close="closeSidebar" 
      @navigate="navigateTo" 
      :sidebar-links="sidebarLinks" 
      @toggle-minimize="toggleMinimize" />

    <!-- Main content wrapper -->
    <div
      :class="['flex-1 flex flex-col h-dvh overflow-hidden transition-all duration-300 relative', route.meta?.hideSidebar ? '' : (sidebarMinimized ? 'lg:ml-16' : 'lg:ml-64')]">
      <!-- Top progress bar — fixed at very top of viewport during portal switches -->
      <TopProgressBar :is-visible="isPortalSwitching" />
      
      <!-- Top navbar -->
      <NavbarLayout :is-dark="isDark" :is-minimized="sidebarMinimized" @toggle-sidebar="toggleSidebar"
        @toggle-dark="toggleDarkMode" @toggle-minimize="toggleMinimize" />

      <!-- Main content area -->
      <div v-if="route.meta?.lockViewport" class="flex-1 flex flex-col min-h-0 overflow-hidden">
        <Transition
          enter-active-class="transition-opacity duration-200"
          enter-from-class="opacity-0"
          enter-to-class="opacity-100"
          leave-active-class="transition-opacity duration-150"
          leave-from-class="opacity-100"
          leave-to-class="opacity-0"
        >
          <PortalContentSkeleton v-if="isPortalSwitching && isDashboardRoute" />
        </Transition>

        <router-view v-if="!isPortalSwitching" v-slot="{ Component }" :key="route.path">
          <Transition name="fade" mode="out-in">
            <component :is="Component" :key="route.path" />
          </Transition>
        </router-view>

        <!-- Footer -->
        <FooterLayout v-if="!route.meta?.hideFooter" />
      </div>

      <SimpleBar v-else class="flex-1 min-h-0">
        <div class="flex flex-col min-h-full">
          <div class="flex-1 flex flex-col">
            <!-- Portal content skeleton shown during portal switch -->
            <Transition
              enter-active-class="transition-opacity duration-200"
              enter-from-class="opacity-0"
              enter-to-class="opacity-100"
              leave-active-class="transition-opacity duration-150"
              leave-from-class="opacity-100"
              leave-to-class="opacity-0"
            >
              <PortalContentSkeleton v-if="isPortalSwitching && isDashboardRoute" />
            </Transition>

            <router-view v-if="!isPortalSwitching" v-slot="{ Component }" :key="route.path">
              <Transition name="fade" mode="out-in">
                <component :is="Component" :key="route.path" />
              </Transition>
            </router-view>
          </div>

          <!-- Footer -->
          <FooterLayout v-if="!route.meta?.hideFooter" />
        </div>
      </SimpleBar>
    </div>

    <!-- Role-Aware AI Assistant Chatbot -->
    <HRMSChatbot v-if="route.path !== '/messages'" />
  </div>
</template>

<script setup>
import { ref, provide, onMounted, onUnmounted, watch, computed } from 'vue'
import { useStore } from 'vuex'
import { useRoute, useRouter } from 'vue-router'
import { useSidebarLinks } from '@/src/composables/useSidebarLinks'
import SimpleBar from 'simplebar-vue'
import 'simplebar-vue/dist/simplebar.min.css'
import SidebarLayout from './SidebarLayout.vue'
import NavbarLayout from './NavbarLayout.vue'
import FooterLayout from './FooterLayout.vue'
import TopProgressBar from '@/src/components/Preloader/TopProgressBar.vue'
import PortalContentSkeleton from '@/src/components/PortalContentSkeleton.vue'
import HRMSChatbot from '@/src/components/Chatbot/HRMSChatbot.vue'

const store = useStore()
const route = useRoute()
const router = useRouter()
const sidebarOpen = ref(false); // Mobile sidebar toggle state
const sidebarMinimized = ref(false); // Desktop sidebar minimized state
const isDark = ref(false); // Dark mode state
const currentPage = ref('dashboard'); // Current active page
const isPortalSwitching = ref(true); // Loading state for portal switch (true by default for initial load)
const isDashboardRoute = computed(() => {
  const path = route.path;
  // Match empty root or explicitly dashboard-specific pages
  return path === '/' || 
         path === '/employee' || path === '/employee/' || path.endsWith('/dashboard') ||
         path === '/manager' || path === '/manager/' ||
         path === '/hr' || path === '/hr/' ||
         path === '/timekeeping' || path === '/timekeeping/' ||
         path === '/payroll' || path === '/payroll/' ||
         path === '/admin' || path === '/admin/';
});
const currentPortal = ref(''); // Track current portal
const user = ref({});

const { sidebarLinks } = useSidebarLinks();

// Provide current page to sidebar
provide('currentPage', currentPage)
provide('isDark', isDark)
provide('user', user)
provide('sidebarMinimized', sidebarMinimized)

// Get portal from route path
const getPortalFromPath = (path) => {
  if (path.startsWith('/employee')) return 'employee'
  if (path.startsWith('/manager')) return 'manager'
  if (path.startsWith('/hr')) return 'hr'
  if (path.startsWith('/timekeeping')) return 'timekeeping'
  if (path.startsWith('/payroll')) return 'payroll'
  if (path.startsWith('/admin')) return 'admin'
  return ''
}

// Use router guards instead of setTimeout for accurate loading state
// beforeEach fires the moment navigation starts, afterEach fires when it's fully resolved
let removeBeforeEach = null
let removeAfterEach = null

const setupRouterGuards = () => {
  removeBeforeEach = router.beforeEach((to, from) => {
    const toPortal = getPortalFromPath(to.path)
    const fromPortal = getPortalFromPath(from.path)
    // Only trigger loading when crossing portal boundaries
    if (toPortal && fromPortal && toPortal !== fromPortal) {
      isPortalSwitching.value = true
    }
  })

  removeAfterEach = router.afterEach(() => {
    // Navigation is fully resolved — data fetching in the route component
    // has completed. Add a minimal delay so the skeleton is visible at least
    // briefly even on fast connections (avoids jarring flash).
    if (isPortalSwitching.value) {
      setTimeout(() => {
        isPortalSwitching.value = false
      }, 150)
    }
  })
}

onUnmounted(() => {
  removeBeforeEach?.()
  removeAfterEach?.()
})

// Initialize dark mode from localStorage and fetch user data
onMounted(async () => {
  const savedTheme = localStorage.getItem('theme')
  if (savedTheme === 'dark' || (!savedTheme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
    isDark.value = true
    document.documentElement.classList.add('dark')
  } else {
    document.documentElement.classList.remove('dark')
  }

  // Set initial portal
  currentPortal.value = getPortalFromPath(route.path)

  // Setup router guards for portal-switch loading detection
  setupRouterGuards()

  // Fetch user data if not already loaded
  if (!store.state.authUser) {
    try {
      user.value = await store.dispatch('user')
    } catch (error) {
      console.error('Failed to load user data:', error)
    } finally {
      isPortalSwitching.value = false
    }
  } else {
    user.value = store.state.authUser
    isPortalSwitching.value = false
  }
})

const toggleDarkMode = () => {
  isDark.value = !isDark.value
  localStorage.setItem('theme', isDark.value ? 'dark' : 'light')
  if (isDark.value) {
    document.documentElement.classList.add('dark')
  } else {
    document.documentElement.classList.remove('dark')
  }
}

const toggleSidebar = () => {
  sidebarOpen.value = !sidebarOpen.value
}

const toggleMinimize = () => {
  sidebarMinimized.value = !sidebarMinimized.value
}

const closeSidebar = () => {
  sidebarOpen.value = false
}

const navigateTo = (page) => {
  currentPage.value = page
  closeSidebar()
}
</script>