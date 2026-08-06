import { apiClient } from '@/services/api-client';
import { API_ENDPOINTS } from '@/constants/api';
import type { ApiResponse, Category, Product } from '@/types/api';

export async function fetchProducts(): Promise<Product[]> {
  const { data } = await apiClient.get<ApiResponse<Product[]>>(API_ENDPOINTS.products);
  return data.data;
}

export async function fetchCategories(): Promise<Category[]> {
  const { data } = await apiClient.get<ApiResponse<Category[]>>(API_ENDPOINTS.categories);
  return data.data;
}
