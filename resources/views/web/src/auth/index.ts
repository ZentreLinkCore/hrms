// Routes
export { authRoutes } from './route/auth.routes';

// API
export { useAuthApi } from './api/auth.api';

// Composables
export { useAuth, useAuthValidation } from './composables/useAuth';

// Types
export * from './types/types.auth';

// Store (re-export from app stores for convenience)
export { useAuthStore } from '@/app/store';

// Default export for module registration
import { authRoutes } from './route/auth.routes';
import { useAuthStore } from '@/app/store';
import { useAuthApi } from './api/auth.api';

export default {
  routes: authRoutes,
  store: useAuthStore,
  api: useAuthApi,
};
