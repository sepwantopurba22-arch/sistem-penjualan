import { API_ENDPOINTS } from '@/constants/api';
import { apiClient } from '@/services/api-client';
import type { ApiResponse, BankAccount, Order, Payment, Transaction } from '@/types/api';

export async function fetchOrders(): Promise<Order[]> {
  const { data } = await apiClient.get<ApiResponse<Order[]>>(API_ENDPOINTS.orders);
  return data.data;
}

export type CreateOrderItem = { product_id: number; qty: number };

export async function createOrder(items: CreateOrderItem[]): Promise<Transaction> {
  const { data } = await apiClient.post<ApiResponse<Transaction>>(API_ENDPOINTS.orders, { items });
  return data.data;
}

export async function fetchTransactions(): Promise<Transaction[]> {
  const { data } = await apiClient.get<ApiResponse<Transaction[]>>(API_ENDPOINTS.transactions);
  return data.data;
}

export async function fetchTransaction(id: number): Promise<Transaction> {
  const { data } = await apiClient.get<ApiResponse<Transaction>>(API_ENDPOINTS.transaction(id));
  return data.data;
}

export async function fetchBankAccounts(): Promise<BankAccount[]> {
  const { data } = await apiClient.get<ApiResponse<BankAccount[]>>(API_ENDPOINTS.bankAccounts);
  return data.data;
}

export type ProofAsset = {
  uri: string;
  name: string;
  type: string;
};

export type PaymentPayload = {
  transaction_id: number;
  amount: number;
  payment_method: 'transfer' | 'cash';
  bank_account_id?: number;
  proof?: ProofAsset | null;
};

export async function submitPayment(payload: PaymentPayload): Promise<Payment> {
  const form = new FormData();
  form.append('transaction_id', String(payload.transaction_id));
  form.append('amount', String(payload.amount));
  form.append('payment_method', payload.payment_method);
  if (payload.bank_account_id) {
    form.append('bank_account_id', String(payload.bank_account_id));
  }
  if (payload.proof) {
    form.append('proof', payload.proof as unknown as Blob);
  }

  const { data } = await apiClient.post<ApiResponse<Payment>>(API_ENDPOINTS.payments, form, {
    headers: { 'Content-Type': 'multipart/form-data' },
  });
  return data.data;
}
