<style scoped>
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
</style>

<style scoped>
.sidebar-fade-enter-active,
.sidebar-fade-leave-active {
  transition: opacity 0.15s ease;
}
.sidebar-fade-enter-from,
.sidebar-fade-leave-to {
  opacity: 0;
}
</style>

<template>
    <aside :class="[
        'fixed inset-y-0 left-0 z-50 border-r border-slate-200 bg-white dark:bg-slate-800 dark:border-slate-700 transform transition-all duration-300 ease-in-out lg:translate-x-0 flex flex-col',
        isOpen ? 'translate-x-0' : '-translate-x-full',
        isMinimized ? 'w-16' : 'w-64'
    ]" aria-label="Sidebar navigation">
        <div class="flex items-center gap-3 px-3 border-b border-slate-200 dark:border-slate-700 h-16 flex-shrink-0">
            <img src="/public/zentre-link.png" alt="" class="w-12 h-12 object-contain">
            <div v-if="!isMinimized" class="overflow-hidden">
                <span class="text-slate-900 dark:text-white whitespace-nowrap block" style="font-weight: 700; font-size: 1.05rem;">ZentreLinkCore</span>
                <p class="text-slate-400 dark:text-slate-500 whitespace-nowrap" style="font-size: 0.7rem;">HR Management</p>
            </div>
        </div>
        <!-- Navigation -->
        <SimpleBar class="flex-1 min-h-0">
        <Transition name="sidebar-fade" mode="out-in">
            <div v-if="props.isLoading" key="skeleton" :class="[isMinimized ? 'px-2' : 'px-3']">
                <!-- Loading Skeleton -->
                <SidebarSkeleton :is-minimized="isMinimized" />
            </div>

            <div v-else key="nav" :class="[isMinimized ? 'px-2' : 'px-3', 'py-4']">
                <!-- Main Navigation -->
                <div class="mb-6" v-for="(section, index) in currentMenu" :key="index">
                <p v-if="!isMinimized"
                    class="px-3 mb-2 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                    {{ section.name }}
                </p>
                <div v-else class="border-t border-slate-200 dark:border-slate-700 mb-3"></div>
                <ul role="list" class="space-y-1">
                    <li v-for="item in section.items" :key="item.name">
                        <!-- Item with children (collapsible) -->
                        <template v-if="item.children">
                            <button 
                                @click="toggleCollapse(item.id)"
                                :class="[ 'nav-link w-full', isMinimized ? 'justify-center px-3' : '' ]" 
                                :title="isMinimized ? item.name : undefined">
                                <span :class="item.icon" class="flex-shrink-0"></span>
                                <span v-if="!isMinimized" class="flex-1 text-left truncate">{{ item.name }}</span>
                                <svg v-if="!isMinimized" :class="['w-4 h-4 transition-transform', collapsedItems[item.id] ? '' : 'rotate-90']" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </button>
                            <!-- Children links -->
                            <ul v-show="!isMinimized && !collapsedItems[item.id]" class="ml-6 mt-1 space-y-1">
                                <li v-for="child in item.children" :key="child.name">
                                    <router-link 
                                        :to="child.route"
                                        :active-class="activeLinkClass"
                                        class="nav-link text-sm">
                                        <span class="truncate">{{ child.name }}</span>
                                    </router-link>
                                </li>
                            </ul>
                        </template>
                        <!-- Regular item (direct link) -->
                        <template v-else>
                            <router-link 
                                :to="item.route" 
                                @click="handleNavClick(item.pageKey)" 
                                :active-class="activeLinkClass" 
                                :class="[ 'nav-link', isMinimized ? 'justify-center px-3' : '' ]" 
                                :title="isMinimized ? item.name : undefined"
                                :aria-current="currentPage === item.pageKey ? 'page' : undefined">
                                <span :class="item.icon" class="flex-shrink-0"></span>
                                <span v-if="!isMinimized" class="truncate">{{ item.name }}</span>
                            </router-link>
                        </template>
                    </li>
                </ul>
            </div>
            </div>
        </Transition>
        </SimpleBar>
    </aside>
</template>

<script setup>
import { inject, computed, ref, watch } from 'vue'
import { useRoute } from 'vue-router'
import { useStore } from 'vuex'
import SimpleBar from 'simplebar-vue'
import 'simplebar-vue/dist/simplebar.min.css'
import SidebarSkeleton from '@/src/components/SidebarSkeleton.vue'

const props = defineProps({
    isOpen: {
        type: Boolean,
        default: false
    },
    isMinimized: {
        type: Boolean,
        default: false
    },
    isLoading: {
        type: Boolean,
        default: false
    },
    sidebarLinks: {
        type: Object,
        default: () => ({})
    }
})

const emit = defineEmits(['close', 'navigate', 'toggle-minimize'])

// Inject current page from parent
const currentPage = inject('currentPage')
const route = useRoute()
const store = useStore()

// Collapsed items state (true = collapsed, false/undefined = expanded)
const collapsedItems = ref({})

// Get user from Vuex store
const user = computed(() => store.state.authUser)

// Determine current portal from route
const currentPortal = computed(() => {
    const path = route.path
    if (path.startsWith('/employee')) return 'employee'
    if (path.startsWith('/manager')) return 'manager'
    if (path.startsWith('/hr')) return 'hr'
    if (path.startsWith('/timekeeping')) return 'timekeeping'
    if (path.startsWith('/payroll')) return 'payroll'
    if (path.startsWith('/admin')) return 'admin'
    return 'admin' // default fallback
})

const activeLinkClass = computed(() => {
    return `nav-link-active-${currentPortal.value}`
})

// Evaluate condition function
const evalCondition = (condition) => {
    if (!condition || !user.value) return true
    return condition(user.value)
}

// Get the menu for the current portal with condition filtering
const currentMenu = computed(() => {
    const menu = props.sidebarLinks?.[currentPortal.value]?.menu || []
    // Filter out sections that don't meet their conditions
    return menu.filter(section => {
        if (!section.condition) return true
        return evalCondition(section.condition)
    })
})

// Initialize collapsed state based on current route
const initializeCollapsedState = () => {
    const newCollapsedItems = {}
    currentMenu.value.forEach(section => {
        section.items?.forEach(item => {
            if (item.children && item.routePrefix) {
                // Expand if current route matches the prefix
                newCollapsedItems[item.id] = !route.path.startsWith(item.routePrefix)
            }
        })
    })
    collapsedItems.value = newCollapsedItems
}

// Watch for route changes to update collapsed state
watch(() => route.path, () => {
    initializeCollapsedState()
}, { immediate: true })

// Watch for menu changes
watch(currentMenu, () => {
    initializeCollapsedState()
}, { immediate: true })

// Toggle collapse state for items with children
const toggleCollapse = (itemId) => {
    collapsedItems.value[itemId] = !collapsedItems.value[itemId]
}

const handleNavClick = (pageKey) => {
    emit('navigate', pageKey)
}
</script>