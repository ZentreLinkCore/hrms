<template>
  <main class="relative flex-1 flex flex-col p-4 md:p-6 lg:p-8 min-h-screen bg-slate-50/60 dark:bg-slate-950/40">
    <!-- Header -->
    <header class="mb-6">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h1 class="text-2xl md:text-3xl font-bold text-slate-900 dark:text-white tracking-tight">
            Database Migration & Seeder Manager
          </h1>
          <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
            Control, execute, and monitor database schema updates and table seeders.
          </p>
        </div>
        <div class="flex items-center gap-3">
          <button
            class="btn-secondary text-sm font-semibold flex items-center gap-2"
            @click="fetchData"
            :disabled="isLoading"
          >
            <i class="fas fa-sync" :class="{ 'animate-spin': isLoading }"></i>
            <span>Refresh Status</span>
          </button>
        </div>
      </div>
    </header>

    <!-- DB Stats and Info Card -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 md:gap-6 mb-6">
      <!-- Info Card -->
      <div class="card p-5 flex flex-col justify-between">
        <div>
          <span class="text-xs font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Database Connection</span>
          <h3 class="text-lg font-bold text-slate-800 dark:text-slate-200 mt-1 flex items-center gap-2">
            <i class="fas fa-database text-teal-500"></i>
            {{ dbInfo.name || 'Loading...' }}
          </h3>
        </div>
        <div class="mt-4 flex gap-4 text-xs text-slate-500 dark:text-slate-400 font-mono">
          <div>Driver: <span class="font-semibold text-teal-500">{{ dbInfo.driver || 'N/A' }}</span></div>
          <div>Env: <span class="font-semibold text-slate-700 dark:text-slate-350">{{ dbInfo.connection || 'N/A' }}</span></div>
        </div>
      </div>

      <!-- Stats: Total -->
      <div class="card p-5">
        <span class="text-xs font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Total Migrations</span>
        <div class="flex items-baseline gap-2 mt-2">
          <span class="text-3xl font-extrabold text-slate-900 dark:text-white">{{ counts.total_migrations }}</span>
          <span class="text-xs text-slate-400">files found</span>
        </div>
        <div class="w-full bg-slate-100 dark:bg-slate-700 h-1.5 rounded-full mt-4 overflow-hidden">
          <div class="bg-teal-500 h-full" :style="{ width: `${counts.total_migrations > 0 ? (counts.applied_migrations / counts.total_migrations) * 100 : 0}%` }"></div>
        </div>
      </div>

      <!-- Stats: Applied -->
      <div class="card p-5">
        <span class="text-xs font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Applied Migrations</span>
        <div class="flex items-baseline gap-2 mt-2">
          <span class="text-3xl font-extrabold text-emerald-600 dark:text-emerald-500">{{ counts.applied_migrations }}</span>
          <span class="text-xs text-slate-400">applied to DB</span>
        </div>
        <div class="mt-4 flex items-center gap-1.5 text-xs text-emerald-600 dark:text-emerald-500 font-medium">
          <i class="fas fa-check-circle"></i>
          <span>Database schema is active</span>
        </div>
      </div>

      <!-- Stats: Pending -->
      <div class="card p-5 relative overflow-hidden">
        <span class="text-xs font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider">Pending Migrations</span>
        <div class="flex items-baseline gap-2 mt-2">
          <span class="text-3xl font-extrabold" :class="counts.pending_migrations > 0 ? 'text-amber-500' : 'text-slate-500 dark:text-slate-400'">
            {{ counts.pending_migrations }}
          </span>
          <span class="text-xs text-slate-400">unapplied updates</span>
        </div>
        <div class="mt-4 flex items-center gap-1.5 text-xs font-medium" :class="counts.pending_migrations > 0 ? 'text-amber-500 animate-pulse' : 'text-slate-500 dark:text-slate-400'">
          <i class="fas" :class="counts.pending_migrations > 0 ? 'fa-exclamation-triangle' : 'fa-check-circle'"></i>
          <span>{{ counts.pending_migrations > 0 ? 'Updates available' : 'System up-to-date' }}</span>
        </div>
      </div>
    </div>

    <!-- Quick Action Control Panel -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
      <!-- Action Controls -->
      <div class="lg:col-span-1 card p-5 md:p-6 space-y-6">
        <h3 class="text-base font-bold text-slate-900 dark:text-white flex items-center gap-2">
          <i class="fas fa-sliders-h text-teal-500"></i>
          Database Controls
        </h3>

        <!-- Action: Run Migrations -->
        <div class="bg-slate-50/50 dark:bg-slate-800/30 border border-slate-200/60 dark:border-slate-700/55 rounded-xl p-4 space-y-3">
          <div class="flex items-start gap-3">
            <div class="p-2 rounded-lg bg-teal-500/10 text-teal-600 dark:text-teal-400 mt-0.5">
              <i class="fas fa-database text-sm"></i>
            </div>
            <div>
              <h4 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Run Pending Migrations</h4>
              <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5 font-normal">
                Executes all outstanding migration schemas to the active database.
              </p>
            </div>
          </div>
          <button
            class="w-full flex items-center justify-center gap-2 px-4 py-2 text-sm font-semibold rounded-lg bg-teal-600 hover:bg-teal-500 text-white shadow-sm transition-colors duration-150 disabled:opacity-50 disabled:cursor-not-allowed"
            :disabled="isRunning"
            @click="confirmAction('migrate')"
          >
            <i class="fas fa-play text-xs"></i>
            <span>Run Migrations</span>
          </button>
        </div>

        <!-- Action: Run Seeder -->
        <div class="bg-slate-50/50 dark:bg-slate-800/30 border border-slate-200/60 dark:border-slate-700/55 rounded-xl p-4 space-y-3">
          <div class="flex items-start gap-3">
            <div class="p-2 rounded-lg bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 mt-0.5">
              <i class="fas fa-seedling text-sm"></i>
            </div>
            <div>
              <h4 class="text-sm font-semibold text-slate-800 dark:text-slate-200">Run Database Seeder</h4>
              <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5 font-normal">
                Populate databases with seeders or custom setup variables.
              </p>
            </div>
          </div>

          <div class="space-y-2">
            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Target Seeder Class</label>
            <CSelect
              :options="seederOptions"
              v-model="selectedSeeder"
              :placeholder="'Select Seeder Class'"
              :searchable="true"
            />
          </div>

          <button
            class="w-full flex items-center justify-center gap-2 px-4 py-2 text-sm font-semibold rounded-lg bg-teal-600 hover:bg-teal-500 text-white shadow-sm transition-colors duration-150 disabled:opacity-50 disabled:cursor-not-allowed"
            :disabled="isRunning"
            @click="confirmAction('seed')"
          >
            <i class="fas fa-seedling text-xs"></i>
            <span>Execute Seeder</span>
          </button>
        </div>
      </div>

      <!-- Execution Console Log Output -->
      <div class="lg:col-span-2 card bg-slate-950 dark:bg-slate-950 border border-slate-200 dark:border-slate-700 flex flex-col min-h-[350px] overflow-hidden">
        <!-- Console Header -->
        <div class="flex items-center justify-between px-4 py-3 bg-slate-900/60 dark:bg-slate-900/40 border-b border-slate-200 dark:border-slate-700">
          <div class="flex items-center gap-2">
            <span class="flex gap-1.5">
              <span class="w-3.5 h-3.5 rounded-full bg-rose-500"></span>
              <span class="w-3.5 h-3.5 rounded-full bg-amber-500"></span>
              <span class="w-3.5 h-3.5 rounded-full bg-emerald-500"></span>
            </span>
            <span class="text-xs text-slate-400 font-mono select-none ml-2 flex items-center gap-1.5">
              <i class="fas fa-terminal text-[10px]"></i>
              artisan-terminal.sh
            </span>
          </div>
          <div class="flex items-center gap-2">
            <button
              class="p-1 px-2.5 rounded hover:bg-slate-800 text-xs font-semibold text-slate-400 hover:text-white transition-colors duration-150 flex items-center gap-1 cursor-pointer"
              @click="copyConsoleLog"
              :disabled="!consoleLog"
            >
              <i class="fas fa-copy text-[10px]"></i>
              Copy
            </button>
            <button
              class="p-1 px-2.5 rounded hover:bg-slate-800 text-xs font-semibold text-slate-400 hover:text-rose-400 transition-colors duration-150 flex items-center gap-1 cursor-pointer"
              @click="clearConsoleLog"
              :disabled="!consoleLog"
            >
              <i class="fas fa-trash-alt text-[10px]"></i>
              Clear
            </button>
          </div>
        </div>

        <!-- Monospace Log Content -->
        <div
          ref="consoleBody"
          class="flex-1 p-5 overflow-y-auto font-mono text-xs text-emerald-400 space-y-1.5 selection:bg-indigo-500 selection:text-white"
        >
          <div v-if="!consoleLog" class="text-slate-500 italic select-none">
            &gt; Waiting for command execution log...
          </div>
          <div v-else class="whitespace-pre-wrap leading-relaxed select-text">{{ consoleLog }}</div>
        </div>
      </div>
    </div>

    <!-- Interactive Searchable Tables -->
    <div class="card flex-1 flex flex-col overflow-hidden">
      <!-- Tabs and Search Bar -->
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between px-6 py-4 border-b border-slate-200 dark:border-slate-700 gap-4 bg-slate-50/20 dark:bg-slate-900/20">
        <div class="flex border-b border-slate-200 dark:border-slate-700 -mb-4">
          <button
            class="px-4 py-2.5 font-semibold text-sm transition-all duration-200 border-b-2 cursor-pointer"
            :class="activeTab === 'migrations' ? 'border-teal-500 text-teal-600 dark:text-teal-400' : 'border-transparent text-slate-500 hover:text-slate-700 dark:hover:text-slate-300'"
            @click="activeTab = 'migrations'"
          >
            Migrations ({{ migrations.length }})
          </button>
          <button
            class="px-4 py-2.5 font-semibold text-sm transition-all duration-200 border-b-2 cursor-pointer"
            :class="activeTab === 'seeders' ? 'border-teal-500 text-teal-600 dark:text-teal-400' : 'border-transparent text-slate-500 hover:text-slate-700 dark:hover:text-slate-300'"
            @click="activeTab = 'seeders'"
          >
            Seeders ({{ seeders.length }})
          </button>
        </div>

        <div class="flex items-center gap-3">
          <!-- Status Filter (Migrations Tab Only) -->
          <!-- Status Filter (Migrations Tab Only) -->
          <div v-if="activeTab === 'migrations'" class="w-36">
            <CSelect
              :options="statusOptions"
              v-model="statusFilter"
              :placeholder="'Filter Status'"
              :searchable="false"
            />
          </div>

          <!-- Search Bar -->
          <div class="relative">
            <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
            <input
              type="text"
              v-model="searchQuery"
              placeholder="Search items..."
              class="w-60 text-xs rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 pl-8 pr-3 py-1.5 text-slate-700 dark:text-slate-300 placeholder-slate-400 focus:border-teal-500 focus:outline-none"
            />
          </div>
        </div>
      </div>

      <!-- Tab: Migrations List Table -->
      <!-- Tab: Migrations List Table -->
      <div v-show="activeTab === 'migrations'" class="flex-1 flex flex-col justify-between">
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="bg-slate-50/50 dark:bg-slate-900/20 text-[10px] font-bold text-slate-500 uppercase tracking-wider border-b border-slate-200 dark:border-slate-700 select-none">
                <th class="px-6 py-3.5">Migration Name</th>
                <th class="px-6 py-3.5">Status</th>
                <th class="px-6 py-3.5">Batch</th>
                <th class="px-6 py-3.5">File Location</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 dark:divide-slate-700 text-sm">
              <tr v-if="filteredMigrations.length === 0">
                <td colspan="4" class="px-6 py-8 text-center text-slate-400 italic">
                  No migrations matching the filters were found.
                </td>
              </tr>
              <tr
                v-for="migration in paginatedMigrations"
                :key="migration.name"
                class="hover:bg-slate-50/50 dark:hover:bg-slate-800/50 transition-colors duration-200"
              >
                <td class="px-6 py-3.5 font-semibold text-slate-700 dark:text-slate-250 break-all max-w-sm">
                  {{ migration.name }}
                </td>
                <td class="px-6 py-3.5 select-none">
                  <span
                    class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-semibold"
                    :class="migration.status === 'applied' ? 'bg-emerald-100 dark:bg-emerald-900/50 text-emerald-700 dark:text-emerald-400' : 'bg-amber-100 dark:bg-amber-900/50 text-amber-700 dark:text-amber-400'"
                  >
                    <i class="fas" :class="migration.status === 'applied' ? 'fa-check-circle' : 'fa-exclamation-triangle'"></i>
                    {{ migration.status === 'applied' ? 'Applied' : 'Pending' }}
                  </span>
                </td>
                <td class="px-6 py-3.5 font-mono text-slate-500 dark:text-slate-400 text-xs">
                  {{ migration.batch !== null ? `#${migration.batch}` : '—' }}
                </td>
                <td class="px-6 py-3.5 font-mono text-slate-400 text-xs break-all max-w-xs">
                  {{ migration.path }}
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        <!-- Pagination -->
        <div class="px-6 py-2 border-t border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/10">
          <Pagination
            v-if="filteredMigrations.length > 0"
            :data="migrationsPaginationData"
            :current-page="migrationsCurrentPage"
            :total-pages="migrationsTotalPages"
            :limit="5"
            @page-changed="migrationsCurrentPage = $event"
          />
        </div>
      </div>

      <!-- Tab: Seeders List Table -->
      <!-- Tab: Seeders List Table -->
      <div v-show="activeTab === 'seeders'" class="flex-1 flex flex-col justify-between">
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="bg-slate-50/50 dark:bg-slate-900/20 text-[10px] font-bold text-slate-500 uppercase tracking-wider border-b border-slate-200 dark:border-slate-700 select-none">
                <th class="px-6 py-3.5">Seeder Class Name</th>
                <th class="px-6 py-3.5">File Location</th>
                <th class="px-6 py-3.5 text-right">Quick Run</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 dark:divide-slate-700 text-sm">
              <tr v-if="filteredSeeders.length === 0">
                <td colspan="3" class="px-6 py-8 text-center text-slate-400 italic">
                  No seeders matching the search query were found.
                </td>
              </tr>
              <tr
                v-for="seeder in paginatedSeeders"
                :key="seeder.name"
                class="hover:bg-slate-50/50 dark:hover:bg-slate-800/50 transition-colors duration-200"
              >
                <td class="px-6 py-3.5 font-semibold text-slate-700 dark:text-slate-250">
                  {{ seeder.name }}
                </td>
                <td class="px-6 py-3.5 font-mono text-slate-400 text-xs break-all max-w-sm">
                  {{ seeder.path }}
                </td>
                <td class="px-6 py-3.5 text-right select-none">
                  <button
                    class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-semibold rounded-lg bg-teal-600 hover:bg-teal-500 text-white transition-colors duration-150 disabled:opacity-50 cursor-pointer"
                    :disabled="isRunning"
                    @click="runSpecificSeeder(seeder.class || seeder.name)"
                  >
                    <i class="fas fa-play text-[9px]"></i>
                    Run
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        <!-- Pagination -->
        <div class="px-6 py-2 border-t border-slate-100 dark:border-slate-700 bg-slate-50/50 dark:bg-slate-900/10">
          <Pagination
            v-if="filteredSeeders.length > 0"
            :data="seedersPaginationData"
            :current-page="seedersCurrentPage"
            :total-pages="seedersTotalPages"
            :limit="5"
            @page-changed="seedersCurrentPage = $event"
          />
        </div>
      </div>
    </div>

    <!-- Confirm Modal -->
    <!-- Confirm Modal -->
    <Modal :show="modal.show" @update:show="modal.show = $event">
      <div class="p-6 space-y-4">
        <div class="flex items-start gap-4">
          <div class="p-3 rounded-full mt-0.5" :class="modal.action === 'migrate' ? 'bg-teal-100 dark:bg-teal-900/40 text-teal-700 dark:text-teal-400' : 'bg-emerald-100 dark:bg-emerald-900/40 text-emerald-700 dark:text-emerald-400'">
            <i class="fas" :class="modal.action === 'migrate' ? 'fa-exclamation-triangle text-lg' : 'fa-seedling text-lg'"></i>
          </div>
          <div class="space-y-1">
            <h3 class="text-base font-bold text-slate-900 dark:text-white">
              Confirm Action Requirement
            </h3>
            <p class="text-xs text-slate-500 dark:text-slate-400">
              {{ modal.message }}
            </p>
          </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-2">
          <button
            class="px-4 py-2 text-xs font-semibold rounded-lg border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-450 bg-white dark:bg-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700/60"
            @click="closeModal"
          >
            Cancel
          </button>
          <button
            class="px-4 py-2 text-xs font-semibold rounded-lg text-white shadow-sm cursor-pointer"
            :class="modal.action === 'migrate' ? 'bg-teal-600 hover:bg-teal-500' : 'bg-emerald-600 hover:bg-emerald-500'"
            @click="executeConfirmedAction"
          >
            Confirm & Run
          </button>
        </div>
      </div>
    </Modal>
  </main>
</template>

<script setup>
import { ref, onMounted, computed, nextTick, watch } from 'vue';
import { useToast } from 'vue-toastification';
import http from '@/app/axios/axiosInstance';
import Modal from '@/src/components/Modal.vue';

const toast = useToast();

// State Variables
const isLoading = ref(false);
const isRunning = ref(false);
const consoleLog = ref('');
const activeTab = ref('migrations');
const searchQuery = ref('');
const statusFilter = ref('all');
const selectedSeeder = ref('DatabaseSeeder');

// Pagination State
const migrationsPerPage = 10;
const migrationsCurrentPage = ref(1);
const seedersPerPage = 10;
const seedersCurrentPage = ref(1);

// Data Bindings
const dbInfo = ref({ name: '', driver: '', connection: '' });
const counts = ref({ total_migrations: 0, applied_migrations: 0, pending_migrations: 0, seeders_count: 0 });
const migrations = ref([]);
const seeders = ref([]);

// Modals Setup
const modal = ref({
  show: false,
  action: '',
  message: '',
  target: ''
});

// Console DOM Reference
const consoleBody = ref(null);

// Methods
const appendConsole = (text) => {
  const timestamp = new Date().toLocaleTimeString();
  consoleLog.value += `[${timestamp}] ${text}\n`;
  scrollConsole();
};

const scrollConsole = () => {
  nextTick(() => {
    if (consoleBody.value) {
      consoleBody.value.scrollTop = consoleBody.value.scrollHeight;
    }
  });
};

const clearConsoleLog = () => {
  consoleLog.value = '';
  toast.info('Console log cleared.');
};

const copyConsoleLog = () => {
  if (consoleLog.value) {
    navigator.clipboard.writeText(consoleLog.value);
    toast.success('Logs copied to clipboard!');
  }
};

const fetchData = async () => {
  isLoading.value = true;
  try {
    const response = await http.get('api/admin/database/migrations');
    if (response.data?.success) {
      const data = response.data.data;
      dbInfo.value = data.database;
      counts.value = data.counts;
      migrations.value = data.migrations;
      seeders.value = data.seeders;
    } else {
      console.error('Failed response data:', response.data);
      toast.error('Failed to load database schemas: success is false.');
    }
  } catch (error) {
    console.error('Error fetching database updates status:', error);
    const serverMessage = error.response?.data?.message || error.message;
    toast.error('Failed to load database schemas: ' + serverMessage);
  } finally {
    isLoading.value = false;
  }
};

const confirmAction = (action, target = '') => {
  modal.value.action = action;
  modal.value.target = target;
  if (action === 'migrate') {
    modal.value.message = 'Are you sure you want to run pending database migrations? This will apply all outstanding schema files to the database.';
  } else if (action === 'seed') {
    const targetClass = target || selectedSeeder.value;
    modal.value.message = `Are you sure you want to execute database seeder "${targetClass}"? This will populate the tables with the configured records.`;
  }
  modal.value.show = true;
};

const closeModal = () => {
  modal.value.show = false;
  modal.value.action = '';
  modal.value.target = '';
  modal.value.message = '';
};

const executeConfirmedAction = () => {
  const action = modal.value.action;
  const target = modal.value.target;
  closeModal();

  if (action === 'migrate') {
    runMigration();
  } else if (action === 'seed') {
    runSeeder(target || selectedSeeder.value);
  }
};

const runMigration = async () => {
  isRunning.value = true;
  appendConsole('artisan migrate --force');
  appendConsole('Executing database migrations. Please wait...');
  try {
    const response = await http.post('api/admin/database/migrate');
    if (response.data?.success) {
      appendConsole('Command Output:\n' + response.data.data.output);
      appendConsole('SUCCESS: Database migrations successfully executed.');
      toast.success('Database migrations completed.');
      fetchData();
    } else {
      appendConsole('FAILED: ' + response.data?.message);
      toast.error('Migration failed. Inspect the console for logs.');
    }
  } catch (error) {
    const errMsg = error.response?.data?.message || 'Server error';
    const output = error.response?.data?.data?.output || '';
    appendConsole(`ERROR: Migration run failed.\nMessage: ${errMsg}\nOutput: ${output}`);
    toast.error('Migration execution failed.');
  } finally {
    isRunning.value = false;
  }
};

const runSeeder = async (seederClass) => {
  isRunning.value = true;
  appendConsole(`artisan db:seed --class=${seederClass} --force`);
  appendConsole(`Running seeder "${seederClass}". Please wait...`);
  try {
    const response = await http.post('api/admin/database/seed', { class: seederClass });
    if (response.data?.success) {
      appendConsole('Command Output:\n' + response.data.data.output);
      appendConsole(`SUCCESS: Seeder "${seederClass}" executed successfully.`);
      toast.success(`Seeder "${seederClass}" executed.`);
      fetchData();
    } else {
      appendConsole('FAILED: ' + response.data?.message);
      toast.error('Seeder execution failed.');
    }
  } catch (error) {
    const errMsg = error.response?.data?.message || 'Server error';
    const output = error.response?.data?.data?.output || '';
    appendConsole(`ERROR: Seeder run failed.\nMessage: ${errMsg}\nOutput: ${output}`);
    toast.error('Seeder execution failed.');
  } finally {
    isRunning.value = false;
  }
};

const runSpecificSeeder = (seederName) => {
  confirmAction('seed', seederName);
};

// Computed Properties
const filteredMigrations = computed(() => {
  return migrations.value.filter(migration => {
    const matchesSearch = migration.name.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
                          migration.path.toLowerCase().includes(searchQuery.value.toLowerCase());
    
    if (!matchesSearch) return false;

    if (statusFilter.value === 'all') return true;
    return migration.status === statusFilter.value;
  });
});

const filteredSeeders = computed(() => {
  return seeders.value.filter(seeder => {
    return seeder.name.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
           seeder.path.toLowerCase().includes(searchQuery.value.toLowerCase());
  });
});

const seederOptions = computed(() => {
  return seeders.value.map(seeder => ({
    value: seeder.class || seeder.name,
    label: seeder.name
  }));
});

const statusOptions = [
  { value: 'all', label: 'All States' },
  { value: 'pending', label: 'Pending Only' },
  { value: 'applied', label: 'Applied Only' }
];

// Migrations Pagination Computed
const migrationsTotalPages = computed(() => Math.ceil(filteredMigrations.value.length / migrationsPerPage));
const paginatedMigrations = computed(() => {
  const start = (migrationsCurrentPage.value - 1) * migrationsPerPage;
  return filteredMigrations.value.slice(start, start + migrationsPerPage);
});
const migrationsPaginationData = computed(() => {
  const total = filteredMigrations.value.length;
  const from = total > 0 ? (migrationsCurrentPage.value - 1) * migrationsPerPage + 1 : 0;
  const to = Math.min(total, migrationsCurrentPage.value * migrationsPerPage);
  return { from, to, total };
});

// Seeders Pagination Computed
const seedersTotalPages = computed(() => Math.ceil(filteredSeeders.value.length / seedersPerPage));
const paginatedSeeders = computed(() => {
  const start = (seedersCurrentPage.value - 1) * seedersPerPage;
  return filteredSeeders.value.slice(start, start + seedersPerPage);
});
const seedersPaginationData = computed(() => {
  const total = filteredSeeders.value.length;
  const from = total > 0 ? (seedersCurrentPage.value - 1) * seedersPerPage + 1 : 0;
  const to = Math.min(total, seedersCurrentPage.value * seedersPerPage);
  return { from, to, total };
});

// Watch query & filters to reset pages
watch([searchQuery, statusFilter, activeTab], () => {
  migrationsCurrentPage.value = 1;
  seedersCurrentPage.value = 1;
});

// Lifecycle Hook
onMounted(() => {
  fetchData();
});
</script>

<style scoped>
/* Scoped Fade In animation for dialog modals */
.animate-fade-in {
  animation: fadeIn 0.18s ease-out forwards;
}

@keyframes fadeIn {
  from {
    opacity: 0;
    transform: scale(0.98);
  }
  to {
    opacity: 1;
    transform: scale(1);
  }
}
</style>
