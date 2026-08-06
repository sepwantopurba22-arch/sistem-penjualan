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
