import { ref, computed, nextTick, watch } from 'vue';
import { useToast } from 'vue-toastification';
import { useDatabaseApi } from '../api/database.api';
import type {
  DatabaseInfo,
  DatabaseCounts,
  MigrationItem,
  SeederItem,
  DatabaseSummaryPayload
} from '../types/types.database';

export function useDatabase() {
  const toast = useToast();
  const api = useDatabaseApi();

  // State Variables
  const isLoading = ref<boolean>(false);
  const isRunning = ref<boolean>(false);
  const consoleLog = ref<string>('');
  const activeTab = ref<string>('migrations');
  const searchQuery = ref<string>('');
  const statusFilter = ref<string>('all');
  const selectedSeeder = ref<string>('DatabaseSeeder');

  // Pagination State
  const migrationsPerPage = 10;
  const migrationsCurrentPage = ref<number>(1);
  const seedersPerPage = 10;
  const seedersCurrentPage = ref<number>(1);

  // Data Bindings
  const dbInfo = ref<DatabaseInfo>({ name: '', driver: '', connection: '' });
  const counts = ref<DatabaseCounts>({
    total_migrations: 0,
    applied_migrations: 0,
    pending_migrations: 0,
    seeders_count: 0
  });
  const migrations = ref<MigrationItem[]>([]);
  const seeders = ref<SeederItem[]>([]);

  // Modals Setup
  const modal = ref({
    show: false,
    action: '',
    message: '',
    target: ''
  });

  // Console DOM Reference
  const consoleBody = ref<HTMLElement | null>(null);

  // Methods
  const appendConsole = (text: string) => {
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
      const data = await api.getMigrations();
      if (data) {
        dbInfo.value = data.database;
        counts.value = data.counts;
        migrations.value = data.migrations;
        seeders.value = data.seeders;
      } else {
        toast.error('Failed to load database schemas: Empty response data.');
      }
    } catch (error: any) {
      console.error('Error fetching database updates status:', error);
      const serverMessage = error.response?.data?.message || error.message;
      toast.error('Failed to load database schemas: ' + serverMessage);
    } finally {
      isLoading.value = false;
    }
  };

  const confirmAction = (action: string, target = '') => {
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
      const response = await api.runMigration();
      if (response?.success) {
        appendConsole('Command Output:\n' + response.data.output);
        appendConsole('SUCCESS: Database migrations successfully executed.');
        toast.success('Database migrations completed.');
        fetchData();
      } else {
        appendConsole('FAILED: ' + response?.message);
        toast.error('Migration failed. Inspect the console for logs.');
      }
    } catch (error: any) {
      const errMsg = error.response?.data?.message || 'Server error';
      const output = error.response?.data?.data?.output || '';
      appendConsole(`ERROR: Migration run failed.\nMessage: ${errMsg}\nOutput: ${output}`);
      toast.error('Migration execution failed.');
    } finally {
      isRunning.value = false;
    }
  };

  const runSeeder = async (seederClass: string) => {
    isRunning.value = true;
    appendConsole(`artisan db:seed --class=${seederClass} --force`);
    appendConsole(`Running seeder "${seederClass}". Please wait...`);
    try {
      const response = await api.runSeeder(seederClass);
      if (response?.success) {
        appendConsole('Command Output:\n' + response.data.output);
        appendConsole(`SUCCESS: Seeder "${seederClass}" executed successfully.`);
        toast.success(`Seeder "${seederClass}" executed.`);
        fetchData();
      } else {
        appendConsole('FAILED: ' + response?.message);
        toast.error('Seeder execution failed.');
      }
    } catch (error: any) {
      const errMsg = error.response?.data?.message || 'Server error';
      const output = error.response?.data?.data?.output || '';
      appendConsole(`ERROR: Seeder run failed.\nMessage: ${errMsg}\nOutput: ${output}`);
      toast.error('Seeder execution failed.');
    } finally {
      isRunning.value = false;
    }
  };

  const runSpecificSeeder = (seederName: string) => {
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

  return {
    isLoading,
    isRunning,
    consoleLog,
    activeTab,
    searchQuery,
    statusFilter,
    selectedSeeder,
    migrationsCurrentPage,
    seedersCurrentPage,
    dbInfo,
    counts,
    migrations,
    seeders,
    modal,
    consoleBody,
    clearConsoleLog,
    copyConsoleLog,
    fetchData,
    confirmAction,
    closeModal,
    executeConfirmedAction,
    runSpecificSeeder,
    filteredMigrations,
    filteredSeeders,
    seederOptions,
    statusOptions,
    migrationsTotalPages,
    paginatedMigrations,
    migrationsPaginationData,
    seedersTotalPages,
    paginatedSeeders,
    seedersPaginationData
  };
}
