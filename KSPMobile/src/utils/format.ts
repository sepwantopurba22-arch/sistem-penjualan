export function formatRupiah(value: number): string {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    maximumFractionDigits: 0,
  }).format(value);
}

export function getInitials(name: string): string {
  return name
    .split(' ')
    .filter(Boolean)
    .slice(0, 2)
    .map((part) => part[0]?.toUpperCase() ?? '')
    .join('');
}

export const ROLE_LABELS: Record<string, string> = {
  admin: 'Super Admin',
  admin_penjualan: 'Admin Penjualan',
  admin_produk: 'Admin Produk',
  customer: 'Pelanggan',
};

export const ORDER_STATUS_LABELS: Record<string, string> = {
  pending: 'Menunggu',
  confirmed: 'Dikonfirmasi',
  cancelled: 'Dibatalkan',
};

export const PAYMENT_STATUS_LABELS: Record<string, string> = {
  pending: 'Menunggu Verifikasi',
  verified: 'Lunas',
  rejected: 'Ditolak',
};

export const PAYMENT_METHOD_LABELS: Record<string, string> = {
  transfer: 'Transfer Bank',
  cash: 'Tunai',
};

export function formatDateTime(value?: string): string {
  if (!value) return '-';
  const date = new Date(value);
  if (Number.isNaN(date.getTime())) return '-';
  return date.toLocaleDateString('id-ID', {
    day: 'numeric',
    month: 'long',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  });
}
