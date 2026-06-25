<template>
  <!-- Org Chart canvas -->
  <div
    class="org-chart-canvas"
    :class="{ 'is-dragging': isDragging }"
    @dragover.prevent
  >
    <!-- Loading skeleton -->
    <div v-if="isLoading" class="chart-skeleton">
      <div v-for="i in 7" :key="i" class="skeleton-card" :style="{ animationDelay: `${i * 0.08}s` }"></div>
    </div>

    <!-- Tree view -->
    <template v-else-if="!isFiltered">
      <div class="chart-scroll-area">
        <div class="chart-inner" :style="{ transform: `scale(${zoomLevel})`, transformOrigin: 'top center' }">
          <div class="tree-root">
            <OrgNode
              v-for="root in orgData"
              :key="root.id"
              :node="root"
              :depth="0"
              :dragged-id="draggedNode?.id ?? null"
              :drag-over-id="dragOverNode?.id ?? null"
              @dragstart="onDragStart"
              @dragover="onDragOver"
              @dragleave="onDragLeave"
              @drop="onDrop"
              @dragend="onDragEnd"
              @click="openEmployee"
            />
          </div>
        </div>
      </div>

      <!-- Zoom controls -->
      <div class="zoom-controls">
        <button class="zoom-btn" @click="zoomIn"  title="Zoom in"  :disabled="zoomLevel >= 1.5">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
            <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
            <line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/>
          </svg>
        </button>
        <span class="zoom-label">{{ Math.round(zoomLevel * 100) }}%</span>
        <button class="zoom-btn" @click="zoomOut" title="Zoom out" :disabled="zoomLevel <= 0.5">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
            <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
            <line x1="8" y1="11" x2="14" y2="11"/>
          </svg>
        </button>
        <div class="zoom-divider"></div>
        <button class="zoom-btn" @click="resetZoom" title="Reset zoom">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
            <polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 102.13-9.36L1 10"/>
          </svg>
        </button>
      </div>

      <!-- Drag hint -->
      <div v-if="isDragging" class="drag-hint">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M5 9l-3 3 3 3M9 5l3-3 3 3M15 19l-3 3-3-3M19 9l3 3-3 3M2 12h20M12 2v20"/>
        </svg>
        Drop on a node to reassign
      </div>
    </template>

    <!-- Flat/filtered view -->
    <template v-else>
      <div class="flat-container">
        <div class="flat-notice">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
          </svg>
          Showing <strong>{{ filteredOrgData.length }}</strong> result{{ filteredOrgData.length !== 1 ? 's' : '' }}
          &nbsp;— <button class="clear-btn" @click="clearFilters">Clear filters</button>
        </div>
        <FlatList :nodes="filteredOrgData" @click="openEmployee" />
      </div>
    </template>
  </div>
</template>

<script setup>
import OrgNode  from './OrgNode.vue';
import FlatList from './FlatList.vue';

const props = defineProps({
  orgData:          { type: Array,   default: () => [] },
  filteredOrgData:  { type: Array,   default: () => [] },
  isFiltered:       { type: Boolean, default: false     },
  isLoading:        { type: Boolean, default: false     },
  zoomLevel:        { type: Number,  default: 1         },
  draggedNode:      { type: Object,  default: null      },
  dragOverNode:     { type: Object,  default: null      },
  isDragging:       { type: Boolean, default: false     },
});

const emit = defineEmits([
  'dragstart', 'dragover', 'dragleave', 'drop', 'dragend',
  'open-employee', 'zoom-in', 'zoom-out', 'reset-zoom',
  'clear-filters',
]);

const onDragStart  = (n, e) => emit('dragstart', n, e);
const onDragOver   = (n, e) => emit('dragover', n, e);
const onDragLeave  = (e)    => emit('dragleave', e);
const onDrop       = (n, e) => emit('drop', n, e);
const onDragEnd    = (e)    => emit('dragend', e);
const openEmployee = (n)    => emit('open-employee', n);
const zoomIn       = ()     => emit('zoom-in');
const zoomOut      = ()     => emit('zoom-out');
const resetZoom    = ()     => emit('reset-zoom');
const clearFilters = ()     => emit('clear-filters');
</script>

<style scoped>
/* ── Canvas ─────────────────────────────────────────────────── */
.org-chart-canvas {
  flex: 1;
  position: relative;
  overflow: hidden;
  min-height: 500px;
  border-radius: 16px;
  background:
    radial-gradient(circle at 20% 80%, rgba(99,102,241,0.04) 0%, transparent 50%),
    radial-gradient(circle at 80% 20%, rgba(16,185,129,0.04) 0%, transparent 50%),
    #f8fafc;
  border: 1.5px solid #e2e8f0;
}

/* ── Scroll area ────────────────────────────────────────────── */
.chart-scroll-area {
  width: 100%; height: 100%;
  overflow: auto;
  padding: 40px 32px 60px;
  min-height: 500px;
}

.chart-inner {
  display: inline-block;
  min-width: 100%;
  transition: transform 0.2s ease;
}

/* ── Tree root ──────────────────────────────────────────────── */
.tree-root {
  display: flex;
  gap: 40px;
  align-items: flex-start;
  justify-content: center;
}

/* ── Zoom controls ──────────────────────────────────────────── */
.zoom-controls {
  position: absolute;
  bottom: 16px; right: 16px;
  display: flex; align-items: center; gap: 6px;
  background: white;
  border-radius: 12px;
  padding: 6px 10px;
  box-shadow: 0 2px 12px rgba(0,0,0,0.1);
  border: 1px solid #e2e8f0;
}

.zoom-btn {
  width: 28px; height: 28px; border-radius: 8px;
  border: none; background: transparent; color: #475569;
  display: flex; align-items: center; justify-content: center;
  cursor: pointer; transition: background 0.15s, color 0.15s;
}
.zoom-btn:hover:not(:disabled) { background: #f1f5f9; color: #1e293b; }
.zoom-btn:disabled { opacity: 0.35; cursor: not-allowed; }

.zoom-label { font-size: 12px; font-weight: 600; color: #64748b; min-width: 36px; text-align: center; }

.zoom-divider { width: 1px; height: 20px; background: #e2e8f0; margin: 0 2px; }

/* ── Drag hint ──────────────────────────────────────────────── */
.drag-hint {
  position: absolute;
  bottom: 16px; left: 50%; transform: translateX(-50%);
  display: flex; align-items: center; gap: 6px;
  background: rgba(15,23,42,0.8); color: white;
  padding: 8px 16px; border-radius: 20px;
  font-size: 12px; font-weight: 500;
  pointer-events: none;
  animation: pulse 1.5s ease infinite;
}
@keyframes pulse {
  0%, 100% { opacity: 1; }
  50% { opacity: 0.7; }
}

/* ── Flat container ─────────────────────────────────────────── */
.flat-container { padding: 20px; }

.flat-notice {
  display: flex; align-items: center; gap: 6px;
  font-size: 13px; color: #64748b;
  margin-bottom: 16px;
  padding: 10px 14px;
  background: #f0f9ff; border-radius: 8px;
  border: 1px solid #bae6fd;
}
.flat-notice strong { color: #0369a1; }

.clear-btn {
  background: none; border: none; color: #4f46e5;
  font-size: 13px; font-weight: 600; cursor: pointer;
  text-decoration: underline; padding: 0;
}
.clear-btn:hover { color: #4338ca; }

/* ── Loading skeleton ───────────────────────────────────────── */
.chart-skeleton {
  display: flex;
  flex-wrap: wrap;
  gap: 16px;
  padding: 40px 32px;
  justify-content: center;
}

.skeleton-card {
  width: 176px; height: 140px;
  background: linear-gradient(90deg, #f1f5f9 25%, #e2e8f0 50%, #f1f5f9 75%);
  background-size: 400% 100%;
  border-radius: 16px;
  animation: shimmer 1.4s ease infinite;
}

@keyframes shimmer {
  0%   { background-position: 100% 50%; }
  100% { background-position: 0% 50%; }
}
</style>
