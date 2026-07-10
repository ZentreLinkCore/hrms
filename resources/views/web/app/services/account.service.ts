import { http } from '../axios/http';

/**
 * Account data response interface
 */
export interface AccountResponse {
    id: number;
    name: string;
    email: string;
    employee_id?: string;
    position?: string;
    department?: string;
    avatar?: string;
    [key: string]: any;
}

/**
 * Account Service
 * Handles account-related API calls on the web
 */
class AccountService {
    /**
     * Get current user account information
     */
    async getAccount(): Promise<AccountResponse> {
        return http.get<AccountResponse>('api/account');
    }
}

export const accountService = new AccountService();
