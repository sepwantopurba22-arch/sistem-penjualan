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

export type OrderStatus = 'pending' | 'confirmed' | 'cancelled';
export type PaymentStatus = 'pending' | 'verified' | 'rejected';
export type PaymentMethod = 'transfer' | 'cash';

export type BankAccount = {
  id: number;
  bank_name: string;
  account_name: string;
  account_number: string;
  is_active: boolean;
};

export type Payment = {
  id: number;
  order_id?: number | null;
  transaction_id?: number | null;
  bank_account_id?: number | null;
  amount: number;
  payment_method: PaymentMethod;
  status: PaymentStatus;
  proof?: string | null;
  notes?: string | null;
  verified_at?: string | null;
  created_at?: string;
  bankAccount?: BankAccount | null;
};

export type Order = {
  id: number;
  user_id: number;
  transaction_id?: number | null;
  product_id?: number | null;
  product_name: string;
  qty: number;
  price: number;
  total: number;
  status: OrderStatus;
  notes?: string | null;
  created_at?: string;
  product?: Product | null;
  payment?: Payment | null;
};

export type Transaction = {
  id: number;
  user_id: number;
  code: string;
  total: number;
  status: OrderStatus;
  notes?: string | null;
  created_at?: string;
  orders?: Order[];
  payment?: Payment | null;
};

export type CartItem = {
  product: Product;
  qty: number;
};
