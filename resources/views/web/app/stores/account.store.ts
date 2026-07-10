import { defineStore } from 'pinia';
import { ref, computed } from 'vue';
import { accountService } from '../services/account.service';
import type { AccountResponse } from '../services/account.service';

export const useAccountStore = defineStore('account', () => {
    // State
    const account = ref<AccountResponse | null>(null);
    const isLoading = ref(false);
    const error = ref<string | null>(null);

    // Getters
    const hasAccount = computed(() => !!account.value);
    const accountId = computed(() => account.value?.id || null);
    const accountName = computed(() => account.value?.name || '');
    const accountEmail = computed(() => account.value?.email || '');
    const employeeId = computed(() => (account.value as any)?.empid || account.value?.employee_id || '');
    const position = computed(() => account.value?.position || '');
    const department = computed(() => account.value?.department || '');
    const avatar = computed(() => account.value?.avatar || '');

    // Actions
    async function fetchAccount() {
        isLoading.value = true;
        error.value = null;

        try {
            const response = await accountService.getAccount();
            account.value = response;
            return response;
        } catch (err: any) {
            error.value = err.message || 'Failed to fetch account data';
            throw err;
        } finally {
            isLoading.value = false;
        }
    }

    function setAccount(data: AccountResponse) {
        account.value = data;
    }

    function clearAccount() {
        account.value = null;
        error.value = null;
    }

    return {
        // State
        account,
        isLoading,
        error,
        
        // Getters
        hasAccount,
        accountId,
        accountName,
        accountEmail,
        employeeId,
        position,
        department,
        avatar,
        
        // Actions
        fetchAccount,
        setAccount,
        clearAccount,
    };
});
