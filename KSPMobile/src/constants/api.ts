/**
 * Konfigurasi API backend Laravel.
 *
 * Ganti API_BASE_URL sesuai environment yang dipakai:
 * - Produksi : https://toko-dasuha22.online
 * - Lokal    : http://10.0.2.2/sistem-penjualan/public (Android emulator)
 */
export const API_BASE_URL = 'https://toko-dasuha22.online';

export const API_ENDPOINTS = {
  login: '/api/login',
  logout: '/api/logout',
  user: '/api/user',
  products: '/api/products',
  categories: '/api/categories',
} as const;

export const APP_INFO = {
  name: 'KSP Mobile',
  tagline: 'Koperasi Simpan Pinjam',
  version: '1.0.0',
  webUrl: 'https://toko-dasuha22.online',
} as const;
