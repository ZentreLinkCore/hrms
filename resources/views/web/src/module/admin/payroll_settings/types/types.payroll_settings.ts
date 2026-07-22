export interface PayrollPolicySetting {
  id: number;
  key: string;
  value: string;
  label: string | null;
  description: string | null;
  updated_by: number | null;
  created_at: string;
  updated_at: string;
}

export interface PayrollPolicyMap {
  retro_pay_mode: 'separate' | 'merged';
  [key: string]: string;
}

export interface PayrollPolicyIndexResponse {
  settings: PayrollPolicySetting[];
  map: PayrollPolicyMap;
}

export interface PayrollPolicyUpdatePayload {
  settings: Partial<PayrollPolicyMap>;
}
