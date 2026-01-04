<template>
    <MobileSheetModal
        :show="show"
        :title="displayDate"
        :show-handle="false"
        header-class="header-gradient"
        @update:show="$emit('update:show', $event)"
        @close="$emit('close')"
    >
        <!-- Content -->
        <div class="ddm-info-section">
            <!-- Shift Info (always show if available, even on holidays) -->
            <div v-if="details?.hasShift || (!details?.isHoliday && !details?.isRestDay)" class="ddm-info-item shift">
                <i class="fas fa-clock"></i>
                <span>{{ details?.shiftTitle || 'No Shift Assigned' }}</span>
            </div>
            <!-- Rest Day -->
            <div v-if="details?.isRestDay" class="ddm-info-item rest-day">
                <i class="fas fa-bed"></i>
                <span>Rest Day</span>
            </div>
            <!-- Holiday Info -->
            <div v-if="details?.isHoliday" class="ddm-info-item holiday">
                <i class="fas fa-star"></i>
                <span>{{ details.holidayTitle || 'Holiday' }}</span>
            </div>
        </div>
        
        <!-- Applications Section -->
        <div v-if="applications.length > 0" class="ddm-apps-section">
            <h4>Applications</h4>
            <div 
                v-for="app in applications" 
                :key="app.id" 
                class="ddm-app-item" 
                @click="$emit('view-application', app)"
            >
                <div class="ddm-app-icon" :class="app.type">
                    <i :class="getAppIcon(app.type)"></i>
                </div>
                <div class="ddm-app-info">
                    <div class="ddm-app-title">{{ app.title }}</div>
                    <div class="ddm-app-date">{{ app.formattedDate }}</div>
                </div>
                <div class="ddm-app-status" :class="app.statusText?.toLowerCase()">
                    {{ app.statusText }}
                </div>
            </div>
        </div>
        <div v-else class="ddm-no-apps">
            <i class="fas fa-inbox"></i>
            <span>No applications for this date</span>
        </div>
        
        <!-- Footer -->
        <template v-if="showApplyButton" #footer>
            <button class="ddm-apply-btn" @click="$emit('apply')">
                <i class="fas fa-plus"></i> New Application
            </button>
        </template>
    </MobileSheetModal>
</template>

<script setup>
import { computed } from 'vue';
import MobileSheetModal from '@/src/components/MobileSheetModal.vue';
import '../../scss/date-details-modal.scss';

const props = defineProps({
    show: {
        type: Boolean,
        default: false
    },
    date: {
        type: Date,
        default: null
    },
    dateString: {
        type: String,
        default: ''
    },
    details: {
        type: Object,
        default: () => ({})
    },
    applications: {
        type: Array,
        default: () => []
    },
    showApplyButton: {
        type: Boolean,
        default: true
    }
});

const emit = defineEmits(['update:show', 'view-application', 'apply', 'close']);

// Computed
const displayDate = computed(() => {
    if (!props.date) return '';
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    return props.date.toLocaleDateString('en-US', options);
});

// Methods
const getAppIcon = (type) => {
    const icons = {
        cs: 'fas fa-exchange-alt',
        ot: 'fas fa-user-clock',
        obt: 'fas fa-briefcase',
        leave: 'fas fa-calendar-minus',
        aa: 'fas fa-clock'
    };
    return icons[type] || 'fas fa-file-alt';
};
</script>