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
        'fixed inset-y-0 left-0 z-50 border-r transform transition-all duration-300 ease-in-out lg:translate-x-0 flex flex-col',
        isOpen ? 'translate-x-0' : '-translate-x-full',
        isMinimized ? 'w-16' : 'w-64'
    ]" style="background-color: var(--color-slate-800); border-color: var(--color-slate-700);" aria-label="Sidebar navigation">
        <div class="flex items-center gap-3 px-3.5 h-16 shrink-0" style="border-bottom: 1px solid var(--color-slate-700);">
            <img src="/public/zentre-link.png" alt="ZentreLink Core" class="w-10 h-10 object-contain shrink-0">
            <div v-if="!isMinimized" class="overflow-hidden">
                <span class="whitespace-nowrap block font-bold text-slate-100 tracking-tight" style="font-size: 1.05rem;">
                    ZentreLink <span class="font-semibold text-sky-400">Core</span>
                </span>
                <p class="whitespace-nowrap font-medium tracking-wider uppercase text-slate-400" style="font-size: 0.68rem; letter-spacing: 0.08em;">HR Management</p>
            </div>
        </div>

        <!-- Sticky Search Input for Admin Module Only -->
        <div v-if="currentPortal === 'admin' && !isMinimized" class="px-3 pt-3 pb-3 flex-shrink-0 border-b border-slate-700/60 bg-slate-800/95 backdrop-blur z-10">
            <div class="relative flex items-center">
                <span class="fas fa-search absolute left-3 text-slate-400 text-xs pointer-events-none"></span>
                <input 
                    v-model="searchQuery"
                    type="text" 
                    placeholder="Search admin pages..." 
                    class="w-full pl-8 pr-7 py-1.5 text-xs rounded-md bg-slate-900/80 text-slate-200 placeholder-slate-500 border border-slate-700 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition-colors"
                />
                <button 
                    v-if="searchQuery" 
                    @click="searchQuery = ''" 
                    type="button"
                    class="absolute right-2.5 text-slate-400 hover:text-slate-200 text-xs focus:outline-none"
                    title="Clear search">
                    <span class="fas fa-times"></span>
                </button>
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
                <template v-if="filteredMenu.length > 0">
                    <div class="mb-6" v-for="(section, index) in filteredMenu" :key="index">
                        <p v-if="!isMinimized"
                             class="px-3 mb-2 text-xs font-semibold uppercase tracking-wider" style="color: #475569;">
                            {{ section.name }}
                        </p>
                        <div v-else class="mb-3" style="border-top: 1px solid rgba(31, 41, 55, 0.8);"></div>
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
                </template>

                <!-- No Search Results Empty State -->
                <div v-else-if="searchQuery" class="px-3 py-6 text-center">
                    <span class="fas fa-search-minus text-slate-600 text-2xl mb-2 block"></span>
                    <p class="text-xs text-slate-400 font-medium">No pages found matching "{{ searchQuery }}"</p>
                    <button 
                        @click="searchQuery = ''" 
                        class="mt-2 text-xs text-blue-400 hover:text-blue-300 underline font-medium">
                        Clear search filter
                    </button>
                </div>
            </div>
        </Transition>
        </SimpleBar>
    </aside>
</template>

<script setup>
import { inject, computed, ref, watch } from 'vue'
import { useRoute } from 'vue-router'
import { useAuthStore } from '@/app/store'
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
const store = useAuthStore()

// Admin page search query
const searchQuery = ref('')

// Collapsed items state (true = collapsed, false/undefined = expanded)
const collapsedItems = ref({})

// Get user from Pinia store
const user = computed(() => store.authUser)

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

// Filtered menu based on search query (Admin Module Only)
const filteredMenu = computed(() => {
    const rawMenu = currentMenu.value
    const query = searchQuery.value.trim().toLowerCase()
    if (!query || currentPortal.value !== 'admin') {
        return rawMenu
    }

    const result = []

    for (const section of rawMenu) {
        const sectionNameMatches = section.name.toLowerCase().includes(query)
        const matchingItems = []

        for (const item of section.items) {
            const itemNameMatches = item.name.toLowerCase().includes(query)

            if (item.children) {
                const matchingChildren = item.children.filter(child =>
                    child.name.toLowerCase().includes(query)
                )

                if (sectionNameMatches || itemNameMatches || matchingChildren.length > 0) {
                    matchingItems.push({
                        ...item,
                        children: (sectionNameMatches || itemNameMatches) ? item.children : matchingChildren
                    })
                }
            } else {
                if (sectionNameMatches || itemNameMatches) {
                    matchingItems.push(item)
                }
            }
        }

        if (matchingItems.length > 0) {
            result.push({
                ...section,
                items: matchingItems
            })
        }
    }

    return result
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

// Watch for search query to expand matching dropdowns
watch(searchQuery, (newVal) => {
    if (newVal.trim() !== '') {
        filteredMenu.value.forEach(section => {
            section.items?.forEach(item => {
                if (item.children) {
                    collapsedItems.value[item.id] = false
                }
            })
        })
    } else {
        initializeCollapsedState()
    }
})

// Watch for route changes to update collapsed state
watch(() => route.path, () => {
    initializeCollapsedState()
}, { immediate: true })

// Watch for menu or portal changes
watch(currentMenu, () => {
    initializeCollapsedState()
}, { immediate: true })

watch(currentPortal, () => {
    searchQuery.value = ''
})

// Toggle collapse state for items with children
const toggleCollapse = (itemId) => {
    collapsedItems.value[itemId] = !collapsedItems.value[itemId]
}

const handleNavClick = (pageKey) => {
    emit('navigate', pageKey)
}
</script>