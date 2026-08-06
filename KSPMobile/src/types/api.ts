export type UserRole = 'admin' | 'admin_penjualan' | 'admin_produk' | 'customer';

export type ApiUser = {
  id: number;
  name: string;
  username?: string | null;
  user_code?: string | null;
  email: string;
  role: UserRole;
  photo?: string | null;
  store_name?: string | null;
  created_at?: string;
  updated_at?: string;
};

export type Product = {
  id: number;
  name: string;
  unit: string;
  purchase_price: number;
  selling_price: number;
  stock: number;
  barcode?: string | null;
  category_id?: number | null;
  created_at?: string;
  updated_at?: string;
  creator?: { id: number; name: string } | null;
  category?: { id: number; name: string; description?: string | null } | null;
};

export type Category = {
  id: number;
  name: string;
  description?: string | null;
  created_at?: string;
  updated_at?: string;
};

export type ApiResponse<T> = {
  success: boolean;
  message?: string;
  data: T;
};

export type LoginResponse = ApiResponse<{ user: ApiUser; token: string }>;
