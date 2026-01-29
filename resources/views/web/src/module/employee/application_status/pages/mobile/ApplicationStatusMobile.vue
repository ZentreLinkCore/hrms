<template>
    <div class="status-page">
        <!-- Category Tabs -->
        <div class="category-tabs">
            <div class="tabs-scroll">
                <button 
                    v-for="cat in categories" 
                    :key="cat.type"
                    class="tab-btn"
                    :class="{ active: selectedCategory === cat.type }"
                    @click="selectCategory(cat.type)"
                >
                    <i :class="cat.icon"></i>
                    <span>{{ cat.shortName }}</span>
                </button>
            </div>
        </div>
        
        {{ console.log(formattedPeriod) }}

        <!-- Search Bar -->
        <div class="search-wrapper">
            <div class="search-box" :class="{ focused: isSearchFocused, 'has-value': searchQuery }">
                <div class="search-icon-wrap">
                    <i class="fas fa-search"></i>
                </div>
                <input 
                    type="text" 
                    v-model="searchQuery"
                    placeholder="Search applications..."
                    @focus="isSearchFocused = true"
                    @blur="isSearchFocused = false"
                    @input="debounceSearch"
                />
                <Transition name="fade">
                    <button v-if="searchQuery" class="clear-btn" @click="clearSearch">
                        <i class="fas fa-times"></i>
                    </button>
                </Transition>
                <div class="search-shortcut" v-if="!searchQuery && !isSearchFocused">
                    <span>⌘K</span>
                </div>
            </div>
            <button 
                class="filter-btn" 
                :class="{ active: hasActiveFilters }" 
                @click="showFilterSheet = true"
            >
                <i class="fas fa-sliders-h"></i>
                <span v-if="activeFilterCount" class="filter-badge">{{ activeFilterCount }}</span>
            </button>
        </div>

        <!-- Content Area -->
        <div class="content-area" ref="contentArea" @scroll="handleScroll">
            <!-- Loading State -->
            <div v-if="isLoading && !applications.length" class="loading-state">
                <div v-for="i in 4" :key="i" class="skeleton-card">
                    <div class="skeleton-row">
                        <div class="skeleton-circle"></div>
                        <div class="skeleton-lines">
                            <div class="skeleton-line w-60"></div>
                            <div class="skeleton-line w-40"></div>
                        </div>
                        <div class="skeleton-badge"></div>
                    </div>
                    <div class="skeleton-content">
                        <div class="skeleton-line w-80"></div>
                        <div class="skeleton-line w-50"></div>
                    </div>
                </div>
            </div>

            <!-- Empty State -->
            <div v-else-if="!applications.length && !isLoading" class="empty-state">
                <div class="empty-visual">
                    <div class="empty-icon-wrapper">
                        <i class="fas fa-folder-open"></i>
                    </div>
                    <div class="empty-rings">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </div>
                <h3>No Applications Found</h3>
                <p v-if="hasActiveFilters">Try adjusting your filters or search</p>
                <p v-else>Start by submitting your first application</p>
                <button v-if="hasActiveFilters" class="reset-btn" @click="clearAllFilters">
                    <i class="fas fa-redo"></i>
                    Reset Filters
                </button>
            </div>

            <!-- Applications List -->
            <div v-else class="apps-list">
                <TransitionGroup name="card" tag="div">
                    <template v-for="(group, date) in groupedApplications" :key="date">
                        <!-- Date Header -->
                        <div class="date-header">
                            <span class="date-text">{{ formatDateHeader(date) }}</span>
                            <span class="date-count">{{ group.length }} item{{ group.length > 1 ? 's' : '' }}</span>
                        </div>

                        <!-- App Cards -->
                        <div 
                            v-for="app in group" 
                            :key="app.id + '-' + app.type"
                            class="app-card"
                            @click="viewApplicationDetails(app)"
                        >
                            <div class="card-left">
                                <div class="type-icon" :class="app.type">
                                    <i :class="getTypeIcon(app.type)"></i>
                                </div>
                            </div>
                            
                            <div class="card-center">
                                <div class="card-top">
                                    <h4 class="app-title">{{ getTypeName(app.type) }}</h4>
                                    <span class="status-badge" :class="getStatusClass(app.status)">
                                        {{ getStatusText(app.status) }}
                                    </span>
                                </div>
                                <div class="card-meta">
                                    <span class="meta-item">
                                        <i class="fas fa-hashtag"></i>
                                        {{ app.docnumber || app.id }}
                                    </span>
                                    <span class="meta-divider">•</span>
                                    <span class="meta-item">
                                        <i class="far fa-calendar"></i>
                                        {{ formatAppDate(app) }}
                                    </span>
                                </div>
                                <p v-if="app.remarks" class="card-remarks">{{ truncateText(app.remarks, 50) }}</p>
                            </div>

                            <div class="card-right">
                                <i class="fas fa-chevron-right"></i>
                            </div>
                        </div>
                    </template>
                </TransitionGroup>

                <!-- Load More -->
                <div v-if="hasMore" class="load-more">
                    <button v-if="!isLoadingMore" class="load-btn" @click="loadMore">
                        Load More
                        <i class="fas fa-angle-down"></i>
                    </button>
                    <div v-else class="loading-spinner">
                        <i class="fas fa-spinner fa-spin"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Sheet -->
        <MobileSheetModal 
            v-model:show="showFilterSheet" 
            title="Filter Applications"
            size="large"
        >
            <div class="filter-sheet-v2">
                <!-- Scrollable Content -->
                <div class="filter-sheet-content">
                    <!-- Quick Presets -->
                    <div class="filter-presets">
                    <button 
                        class="preset-chip"
                        :class="{ active: isPresetActive('today') }"
                        @click="applyPreset('today')"
                    >
                        <i class="fas fa-sun"></i>
                        <span>Today</span>
                    </button>
                    <button 
                        class="preset-chip"
                        :class="{ active: isPresetActive('week') }"
                        @click="applyPreset('week')"
                    >
                        <i class="fas fa-calendar-week"></i>
                        <span>This Week</span>
                    </button>
                    <button 
                        class="preset-chip"
                        :class="{ active: isPresetActive('month') }"
                        @click="applyPreset('month')"
                    >
                        <i class="fas fa-calendar-alt"></i>
                        <span>This Month</span>
                    </button>
                </div>

                <!-- Status Filter -->
                <div class="filter-group">
                    <div class="filter-group-header">
                        <div class="filter-group-icon status">
                            <i class="fas fa-flag"></i>
                        </div>
                        <div class="filter-group-info">
                            <span class="filter-group-title">Status</span>
                            <span class="filter-group-hint">Filter by approval status</span>
                        </div>
                    </div>
                    <div class="status-selector">
                        <button 
                            v-for="status in statusOptions" 
                            :key="status.value"
                            class="status-option"
                            :class="[status.class, { active: filters.status === status.value }]"
                            @click="filters.status = filters.status === status.value ? null : status.value"
                        >
                            <div class="status-option-icon">
                                <i :class="status.icon"></i>
                            </div>
                            <span class="status-option-label">{{ status.label }}</span>
                            <div class="status-option-indicator"></div>
                        </button>
                    </div>
                </div>

                <!-- Type Filter -->
                <div class="filter-group">
                    <div class="filter-group-header">
                        <div class="filter-group-icon type">
                            <i class="fas fa-layer-group"></i>
                        </div>
                        <div class="filter-group-info">
                            <span class="filter-group-title">Application Type</span>
                            <span class="filter-group-hint">Select type of application</span>
                        </div>
                    </div>
                    <div class="type-cards">
                        <button 
                            v-for="type in typeOptions" 
                            :key="type.value"
                            class="type-card"
                            :class="[type.value, { active: filters.type === type.value }]"
                            @click="filters.type = filters.type === type.value ? null : type.value"
                        >
                            <div class="type-card-icon">
                                <i :class="type.icon"></i>
                            </div>
                            <span class="type-card-label">{{ type.label }}</span>
                            <div class="type-card-check" v-if="filters.type === type.value">
                                <i class="fas fa-check"></i>
                            </div>
                        </button>
                    </div>
                </div>

                <!-- Date Range -->
                <div class="filter-group">
                    <div class="filter-group-header">
                        <div class="filter-group-icon date">
                            <i class="fas fa-calendar-range"></i>
                        </div>
                        <div class="filter-group-info">
                            <span class="filter-group-title">Date Range</span>
                            <span class="filter-group-hint">Specify date boundaries</span>
                        </div>
                    </div>
                    <div class="date-range-modern">
                        <div class="date-input-group">
                            <label class="date-input-label">
                                <i class="fas fa-calendar-day"></i>
                                From
                            </label>
                            <div class="date-input-wrapper">
                                <input 
                                    type="date" 
                                    v-model="filters.dateFrom"
                                    class="date-input-field"
                                    :max="filters.dateTo || undefined"
                                />
                                <span v-if="filters.dateFrom" class="date-display-text">
                                    {{ formatDateDisplay(filters.dateFrom) }}
                                </span>
                                <span v-else class="date-placeholder">Select start date</span>
                            </div>
                        </div>
                        
                        <div class="date-separator">
                            <i class="fas fa-long-arrow-alt-right"></i>
                        </div>
                        
                        <div class="date-input-group">
                            <label class="date-input-label">
                                <i class="fas fa-calendar-check"></i>
                                To
                            </label>
                            <div class="date-input-wrapper">
                                <input 
                                    type="date" 
                                    v-model="filters.dateTo"
                                    class="date-input-field"
                                    :min="filters.dateFrom || undefined"
                                />
                                <span v-if="filters.dateTo" class="date-display-text">
                                    {{ formatDateDisplay(filters.dateTo) }}
                                </span>
                                <span v-else class="date-placeholder">Select end date</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Date Range Summary -->
                    <Transition name="fade">
                        <div v-if="filters.dateFrom && filters.dateTo" class="date-range-summary">
                            <i class="fas fa-info-circle"></i>
                            <span>{{ getDateRangeSummary() }}</span>
                        </div>
                    </Transition>
                </div>

                    <!-- Active Filters Summary -->
                    <Transition name="slide-fade">
                        <div v-if="activeFilterCount > 0" class="active-filters-summary">
                            <div class="summary-content">
                                <i class="fas fa-filter"></i>
                                <span>{{ activeFilterCount }} filter{{ activeFilterCount > 1 ? 's' : '' }} active</span>
                            </div>
                            <button class="summary-clear" @click="clearAllFilters">
                                Clear all
                            </button>
                        </div>
                    </Transition>
                </div>
            </div>

            <!-- Actions in Footer Slot (Fixed Bottom) -->
            <template #footer>
                <div class="filter-actions-v2">
                    <button class="btn-reset-v2" @click="clearAllFilters">
                        <i class="fas fa-rotate-left"></i>
                        <span>Reset</span>
                    </button>
                    <button class="btn-apply-v2" @click="applyFilters">
                        <span>Apply Filters</span>
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </template>
        </MobileSheetModal>

        <!-- Details Sheet -->
        <MobileSheetModal 
            v-model:show="showDetailsSheet" 
            :title="selectedApp ? getTypeName(selectedApp.type) : 'Details'"
            size="large"
        >
            <div v-if="selectedApp" class="details-sheet">
                <!-- Status Header -->
                <div class="detail-status" :class="getStatusClass(selectedApp.status)">
                    <div class="status-icon">
                        <i :class="getStatusIcon(selectedApp.status)"></i>
                    </div>
                    <div class="status-text">
                        <h3>{{ getStatusText(selectedApp.status) }}</h3>
                        <p>{{ getStatusDescription(selectedApp.status) }}</p>
                    </div>
                </div>

                <!-- Info Grid -->
                <div class="info-grid">
                    <div class="info-item">
                        <span class="info-label">Document No.</span>
                        <span class="info-value">{{ selectedApp.docnumber || `#${selectedApp.id}` }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Date</span>
                        <span class="info-value">{{ formatFullDate(selectedApp.date) }}</span>
                    </div>
                    <div v-if="selectedApp.time_from" class="info-item">
                        <span class="info-label">Time</span>
                        <span class="info-value">{{ formatTimeRange(selectedApp) }}</span>
                    </div>
                    <div v-if="selectedApp.type === 'leave' && selectedApp.leavetype" class="info-item">
                        <span class="info-label">Leave Type</span>
                        <span class="info-value">{{ selectedApp.leavetype }}</span>
                    </div>
                </div>

                <!-- Shift Change Visual -->
                <div v-if="selectedApp.type === 'cs'" class="shift-change">
                    <h4><i class="fas fa-exchange-alt"></i> Shift Change</h4>
                    <div class="shift-boxes">
                        <div class="shift-box old">
                            <span class="shift-label">From</span>
                            <span class="shift-value">{{ selectedApp.old_shift || 'N/A' }}</span>
                        </div>
                        <div class="shift-arrow">
                            <i class="fas fa-arrow-right"></i>
                        </div>
                        <div class="shift-box new">
                            <span class="shift-label">To</span>
                            <span class="shift-value">{{ selectedApp.new_shift || 'N/A' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Remarks -->
                <div v-if="selectedApp.remarks" class="detail-remarks">
                    <h4><i class="fas fa-comment-alt"></i> Remarks</h4>
                    <p>{{ selectedApp.remarks }}</p>
                </div>

                <!-- Attachment -->
                <div v-if="selectedApp.file" class="detail-attachment">
                    <h4><i class="fas fa-paperclip"></i> Attachment</h4>
                    <button class="attachment-link" @click="viewAttachment(selectedApp.file)">
                        <i class="fas fa-file-pdf"></i>
                        <span>{{ selectedApp.file }}</span>
                        <i class="fas fa-external-link-alt"></i>
                    </button>
                </div>

                <!-- Approval Flow -->
                <div v-if="selectedApp.approvers?.length" class="approval-flow">
                    <h4><i class="fas fa-user-check"></i> Approval Flow</h4>
                    <div class="flow-timeline">
                        <div 
                            v-for="(approver, idx) in selectedApp.approvers" 
                            :key="idx"
                            class="flow-step"
                            :class="getApprovalStepClass(approver.status)"
                        >
                            <div class="step-marker">
                                <i v-if="approver.status?.toLowerCase() === 'approved'" class="fas fa-check"></i>
                                <i v-else-if="approver.status?.toLowerCase() === 'disapproved'" class="fas fa-times"></i>
                                <span v-else>{{ idx + 1 }}</span>
                            </div>
                            <div class="step-content">
                                <span class="step-name">{{ approver.approver_name }}</span>
                                <span class="step-status">{{ approver.status || 'Pending' }}</span>
                                <span v-if="approver.date_approve" class="step-date">
                                    {{ formatFullDateTime(approver.date_approve) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="detail-actions">
                    <button v-if="selectedApp.status === 0" class="btn-cancel" @click="confirmCancelApplication">
                        <i class="fas fa-ban"></i>
                        Cancel Request
                    </button>
                    <button class="btn-print" @click="printDetails">
                        <i class="fas fa-print"></i>
                        Print
                    </button>
                </div>
            </div>
        </MobileSheetModal>
    </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted, watch } from 'vue';
import { useRoute } from 'vue-router';
import { useToast } from 'vue-toastification';
import { format, formatDistanceToNow, parseISO, isToday, isYesterday, isThisWeek } from 'date-fns';
import MobileSheetModal from '@/src/components/MobileSheetModal.vue';
import { useApiRequest } from '@/src/module/employee/timekeeping_applications/script/useApiRequest.js';
import { useMobileTimekeeping } from '@/src/module/employee/composables/useMobileTimekeeping';

const route = useRoute();
const toast = useToast();
const apiRequest = useApiRequest();

// Refs
const contentArea = ref(null);
const isSearchFocused = ref(false);

// State
const isLoading = ref(false);
const isLoadingMore = ref(false);
const applications = ref([]);
const currentPage = ref(1);
const lastPage = ref(1);
const searchQuery = ref('');
const searchTimeout = ref(null);
const showFilterSheet = ref(false);
const showDetailsSheet = ref(false);
const selectedApp = ref(null);
const selectedStatus = ref(null);
const selectedCategory = ref('all');

// Composable
const {
    formattedPeriod
} = useMobileTimekeeping();

// Stats
const stats = reactive({
    pending: 0,
    approved: 0,
    declined: 0
});

// Filters
const filters = reactive({
    status: null,
    type: null,
    dateFrom: '',
    dateTo: ''
});

// Categories
const categories = [
    { type: 'all', shortName: 'All', icon: 'fas fa-th-large' },
    { type: 'cs', shortName: 'Shift', icon: 'fas fa-exchange-alt' },
    { type: 'aa', shortName: 'Adjust', icon: 'fas fa-clock' },
    { type: 'ot', shortName: 'OT', icon: 'fas fa-business-time' },
    { type: 'obt', shortName: 'OBT', icon: 'fas fa-plane' },
    { type: 'leave', shortName: 'Leave', icon: 'fas fa-umbrella-beach' }
];

// Options
const statusOptions = [
    { value: 0, label: 'Pending', icon: 'fas fa-clock', class: 'pending' },
    { value: 1, label: 'Approved', icon: 'fas fa-check', class: 'approved' },
    { value: 2, label: 'Declined', icon: 'fas fa-times', class: 'declined' }
];

const typeOptions = [
    { value: 'cs', label: 'Shift', icon: 'fas fa-exchange-alt' },
    { value: 'aa', label: 'Adjust', icon: 'fas fa-clock' },
    { value: 'ot', label: 'OT', icon: 'fas fa-business-time' },
    { value: 'obt', label: 'OBT', icon: 'fas fa-plane' },
    { value: 'leave', label: 'Leave', icon: 'fas fa-umbrella-beach' }
];

// Computed
const hasMore = computed(() => currentPage.value < lastPage.value);

const hasActiveFilters = computed(() => {
    return filters.status !== null || 
           filters.type !== null || 
           filters.dateFrom || 
           filters.dateTo ||
           searchQuery.value ||
           selectedCategory.value !== 'all';
});

const activeFilterCount = computed(() => {
    let count = 0;
    if (filters.status !== null) count++;
    if (filters.type !== null) count++;
    if (filters.dateFrom) count++;
    if (filters.dateTo) count++;
    if (selectedCategory.value !== 'all') count++;
    return count;
});

const groupedApplications = computed(() => {
    const groups = {};
    applications.value.forEach(app => {
        const date = app.date || app.created_at?.split(' ')[0];
        if (!groups[date]) {
            groups[date] = [];
        }
        groups[date].push(app);
    });
    return groups;
});

// Methods
const loadApplications = async (page = 1, append = false, type) => {
    if (page === 1) isLoading.value = true;
    else isLoadingMore.value = true;

    try {
        const params = {
            page,
            search: searchQuery.value,
            status: filters.status,
            type: selectedCategory.value !== 'all' ? selectedCategory.value : filters.type,
            date_from: filters.dateFrom,
            date_to: filters.dateTo,
            type: type || null
        };

        const response = await apiRequest.getApplicationStatus(params);
        
        if (response) {
            if (append) {
                applications.value = [...applications.value, ...(response.data || [])];
            } else {
                applications.value = response.data || [];
            }
            currentPage.value = response.current_page || 1;
            lastPage.value = response.last_page || 1;
            
            if (response.stats) {
                stats.pending = response.stats.pending || 0;
                stats.approved = response.stats.approved || 0;
                stats.declined = response.stats.declined || 0;
            }
        }
    } catch (error) {
        console.error('Failed to load applications:', error);
        toast.error('Failed to load applications');
    } finally {
        isLoading.value = false;
        isLoadingMore.value = false;
    }
};

const loadStats = async () => {
    try {
        const response = await apiRequest.getShiftSchedule();
        if (response?.app_status) {
            stats.pending = 0;
            stats.approved = 0;
            stats.declined = 0;
            response.app_status.forEach(s => {
                stats.pending += parseInt(s.pending) || 0;
                stats.approved += parseInt(s.approved) || 0;
                stats.declined += parseInt(s.declined) || 0;
            });
        }
    } catch (error) {
        console.error('Failed to load stats:', error);
    }
};

const selectCategory = (type) => {
    selectedCategory.value = type;
    currentPage.value = 1;    
    loadApplications(currentPage.value, false, selectedCategory.value);
};

const filterByStatus = (status) => {
    if (selectedStatus.value === status) {
        selectedStatus.value = null;
        filters.status = null;
    } else {
        selectedStatus.value = status;
        filters.status = status === 'pending' ? 0 : (status === 'approved' ? 1 : 2);
    }
    currentPage.value = 1;
    loadApplications();
};

const debounceSearch = () => {
    clearTimeout(searchTimeout.value);
    searchTimeout.value = setTimeout(() => {
        currentPage.value = 1;
        loadApplications();
    }, 500);
};

// Preset helpers
const activePreset = ref(null);

const isPresetActive = (preset) => activePreset.value === preset;

const applyPreset = (preset) => {
    const today = new Date();
    const formatDate = (d) => d.toISOString().split('T')[0];
    
    // Toggle off if same preset clicked
    if (activePreset.value === preset) {
        activePreset.value = null;
        filters.dateFrom = '';
        filters.dateTo = '';
        filters.status = null;
        return;
    }
    
    activePreset.value = preset;
    
    switch (preset) {
        case 'today':
            filters.dateFrom = formatDate(today);
            filters.dateTo = formatDate(today);
            filters.status = null;
            break;
        case 'week':
            const weekStart = new Date(today);
            weekStart.setDate(today.getDate() - today.getDay());
            filters.dateFrom = formatDate(weekStart);
            filters.dateTo = formatDate(today);
            filters.status = null;
            break;
        case 'month':
            const monthStart = new Date(today.getFullYear(), today.getMonth(), 1);
            filters.dateFrom = formatDate(monthStart);
            filters.dateTo = formatDate(today);
            filters.status = null;
            break;
        case 'pending':
            filters.dateFrom = '';
            filters.dateTo = '';
            filters.status = 0;
            break;
    }
};

const clearSearch = () => {
    searchQuery.value = '';
    currentPage.value = 1;
    loadApplications();
};

const applyFilters = () => {
    showFilterSheet.value = false;
    currentPage.value = 1;
    loadApplications();
};

const clearAllFilters = () => {
    filters.status = null;
    filters.type = null;
    filters.dateFrom = '';
    filters.dateTo = '';
    searchQuery.value = '';
    selectedStatus.value = null;
    selectedCategory.value = 'all';
    activePreset.value = null;
    showFilterSheet.value = false;
    currentPage.value = 1;
    loadApplications();
};

const loadMore = () => {
    loadApplications(currentPage.value + 1, true);
};

const handleScroll = (event) => {
    const { scrollTop, scrollHeight, clientHeight } = event.target;
    if (scrollTop + clientHeight >= scrollHeight - 100 && hasMore.value && !isLoadingMore.value) {
        loadMore();
    }
};

const viewApplicationDetails = async (app) => {
    selectedApp.value = app;
    showDetailsSheet.value = true;
    
    if (!app.approvers) {
        try {
            const details = await apiRequest.getApplicationDetails(app.id, app.type);
            if (details) {
                selectedApp.value = { ...app, ...details };
            }
        } catch (error) {
            console.error('Failed to load details:', error);
        }
    }
};

const confirmCancelApplication = () => {
    if (confirm('Are you sure you want to cancel this application?')) {
        cancelApplication();
    }
};

const cancelApplication = async () => {
    try {
        await apiRequest.cancelApplication(selectedApp.value.id, selectedApp.value.type);
        toast.success('Application cancelled');
        showDetailsSheet.value = false;
        loadApplications();
    } catch (error) {
        toast.error('Failed to cancel application');
    }
};

const printDetails = () => window.print();
const viewAttachment = (file) => window.open(`/attachments/${file}`, '_blank');

// Format helpers
const getTypeName = (type) => {
    const names = { cs: 'Change Shift', aa: 'Attendance Adjustment', ot: 'Overtime', obt: 'Official Business', leave: 'Leave' };
    return names[type] || 'Application';
};

const getTypeIcon = (type) => {
    const icons = { cs: 'fas fa-exchange-alt', aa: 'fas fa-clock', ot: 'fas fa-business-time', obt: 'fas fa-plane', leave: 'fas fa-umbrella-beach' };
    return icons[type] || 'fas fa-file';
};

const getStatusClass = (status) => ({ 0: 'pending', 1: 'approved', 2: 'declined' }[status] || 'pending');
const getStatusText = (status) => ({ 0: 'Pending', 1: 'Approved', 2: 'Declined' }[status] || 'Unknown');
const getStatusIcon = (status) => ({ 0: 'fas fa-clock', 1: 'fas fa-check-circle', 2: 'fas fa-times-circle' }[status] || 'fas fa-question');
const getStatusDescription = (status) => ({ 0: 'Awaiting approval', 1: 'Request approved', 2: 'Request declined' }[status] || '');
const getApprovalStepClass = (status) => {
    const s = status?.toLowerCase();
    if (s === 'approved') return 'completed';
    if (s === 'disapproved' || s === 'declined') return 'rejected';
    return 'pending';
};

const formatDateHeader = (dateStr) => {
    if (!dateStr) return 'Unknown';
    try {
        const d = parseISO(dateStr);
        if (isToday(d)) return 'Today';
        if (isYesterday(d)) return 'Yesterday';
        if (isThisWeek(d)) return format(d, 'EEEE');
        return format(d, 'MMM d, yyyy');
    } catch { return dateStr; }
};

const formatAppDate = (app) => {
    if (app.date_start && app.date_end && app.date_start !== app.date_end) {
        return `${format(parseISO(app.date_start), 'MMM d')} - ${format(parseISO(app.date_end), 'd')}`;
    }
    return app.date ? format(parseISO(app.date), 'MMM d') : 'N/A';
};

const formatTimeRange = (app) => {
    if (!app.time_from && !app.time_to) return '';
    const fmt = (t) => {
        if (!t || t === '--:--') return '--:--';
        try {
            const [h, m] = t.split(':');
            const d = new Date();
            d.setHours(parseInt(h), parseInt(m), 0);
            return format(d, 'h:mm a');
        } catch { return t; }
    };
    return `${fmt(app.time_from)} - ${fmt(app.time_to)}`;
};

const formatFullDate = (dateStr) => {
    if (!dateStr) return 'N/A';
    try { return format(parseISO(dateStr), 'MMMM d, yyyy'); } 
    catch { return dateStr; }
};

const formatDateDisplay = (dateStr) => {
    if (!dateStr) return '';
    try { return format(parseISO(dateStr), 'MMM d, yyyy'); } 
    catch { return dateStr; }
};

const getDateRangeSummary = () => {
    if (!filters.dateFrom || !filters.dateTo) return '';
    try {
        const start = parseISO(filters.dateFrom);
        const end = parseISO(filters.dateTo);
        const diffTime = Math.abs(end - start);
        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
        
        if (diffDays === 1) return '1 day selected';
        if (diffDays <= 7) return `${diffDays} days selected`;
        if (diffDays <= 31) {
            const weeks = Math.floor(diffDays / 7);
            const days = diffDays % 7;
            if (days === 0) return `${weeks} week${weeks > 1 ? 's' : ''} selected`;
            return `${weeks} week${weeks > 1 ? 's' : ''} ${days} day${days > 1 ? 's' : ''} selected`;
        }
        const months = Math.floor(diffDays / 30);
        return `~${months} month${months > 1 ? 's' : ''} selected`;
    } catch { return ''; }
};

const formatFullDateTime = (dateStr) => {
    if (!dateStr) return 'N/A';
    try { return format(new Date(dateStr), 'MMM d, yyyy h:mm a'); } 
    catch { return dateStr; }
};

const truncateText = (text, len) => {
    if (!text) return '';
    return text.length > len ? text.substring(0, len) + '...' : text;
};

// Watch route
watch(() => route.query, (q) => {
    if (q.status) {
        selectedStatus.value = q.status;
        filters.status = q.status === 'pending' ? 0 : (q.status === 'approved' ? 1 : (q.status === 'declined' ? 2 : null));
    }
    if (q.type) selectedCategory.value = q.type;
}, { immediate: true });

// Init
onMounted(() => {
    loadStats();
    loadApplications();
});
</script>
