import { Ionicons } from '@expo/vector-icons';
import { useLocalSearchParams, useRouter } from 'expo-router';
import { StatusBar } from 'expo-status-bar';
import { useMemo } from 'react';
import { ActivityIndicator, Image, RefreshControl, StyleSheet, Text, View } from 'react-native';

import { Screen } from '@/components/screen';
import { ScreenHeader } from '@/components/screen-header';
import { StatusBadge } from '@/components/status-badge';
import { Button } from '@/components/ui/button';
import { Card } from '@/components/ui/card';
import { ErrorState } from '@/components/ui/error-state';
import { API_BASE_URL } from '@/constants/api';
import { Spacing } from '@/constants/theme';
import { useApiData } from '@/hooks/use-api-data';
import { useTheme } from '@/hooks/use-theme';
import { fetchTransaction } from '@/services/customer';
import type { Order } from '@/types/api';
import { formatDateTime, formatRupiah, PAYMENT_METHOD_LABELS } from '@/utils/format';

export default function TransactionDetailScreen() {
  const { id } = useLocalSearchParams<{ id: string }>();
  const router = useRouter();
  const theme = useTheme();
  const txId = Number(id);

  const fetcher = useMemo(() => () => fetchTransaction(txId), [txId]);
  const { data: transaction, loading, error, refresh } = useApiData(fetcher);

  if (loading && !transaction) {
    return (
      <Screen padded={false}>
        <StatusBar style="dark" />
        <ScreenHeader title="Detail Pesanan" />
        <View style={styles.center}>
          <ActivityIndicator size="large" color={theme.primary} />
        </View>
      </Screen>
    );
  }

  if (error && !transaction) {
    return (
      <Screen padded={false}>
        <StatusBar style="dark" />
        <ScreenHeader title="Detail Pesanan" />
        <View style={styles.center}>
          <ErrorState message={error} onRetry={refresh} />
        </View>
      </Screen>
    );
  }

  if (!transaction) {
    return null;
  }

  const payment = transaction.payment;
  const canPay = transaction.status === 'confirmed';
  const showPayButton = canPay && (!payment || payment.status === 'rejected');

  return (
    <Screen
      scroll
      refreshControl={
        <RefreshControl refreshing={loading} onRefresh={refresh} tintColor={theme.primary} />
      }>
      <StatusBar style="dark" />
      <ScreenHeader title="Detail Pesanan" subtitle={transaction.code} />

      <Card style={styles.section}>
        <View style={styles.rowBetween}>
          <Text style={[styles.muted, { color: theme.textSecondary }]}>Kode Transaksi</Text>
          <Text style={[styles.bold, { color: theme.text }]}>{transaction.code}</Text>
        </View>
        <View style={[styles.divider, { backgroundColor: theme.border }]} />
        <View style={styles.rowBetween}>
          <Text style={[styles.muted, { color: theme.textSecondary }]}>Tanggal</Text>
          <Text style={[styles.bold, { color: theme.text }]}>
            {formatDateTime(transaction.created_at)}
          </Text>
        </View>
        <View style={[styles.divider, { backgroundColor: theme.border }]} />
        <View style={styles.rowBetween}>
          <Text style={[styles.muted, { color: theme.textSecondary }]}>Status</Text>
          <StatusBadge status={transaction.status} />
        </View>
        {transaction.notes ? (
          <>
            <View style={[styles.divider, { backgroundColor: theme.border }]} />
            <Text style={[styles.muted, { color: theme.textSecondary }]}>Catatan</Text>
            <Text style={[styles.bold, { color: theme.text }]}>{transaction.notes}</Text>
          </>
        ) : null}
      </Card>

      <Text style={[styles.sectionLabel, { color: theme.textSecondary }]}>ITEM</Text>
      <Card style={styles.section}>
        {(transaction.orders ?? []).map((order) => (
          <OrderRow key={order.id} order={order} />
        ))}
        <View style={[styles.divider, { backgroundColor: theme.border }]} />
        <View style={styles.rowBetween}>
          <Text style={[styles.totalLabel, { color: theme.text }]}>Total</Text>
          <Text style={[styles.totalValue, { color: theme.primary }]}>
            {formatRupiah(transaction.total)}
          </Text>
        </View>
      </Card>

      <Text style={[styles.sectionLabel, { color: theme.textSecondary }]}>PEMBAYARAN</Text>
      <Card style={styles.section}>
        {payment ? (
          <>
            <View style={styles.rowBetween}>
              <Text style={[styles.muted, { color: theme.textSecondary }]}>Metode</Text>
              <Text style={[styles.bold, { color: theme.text }]}>
                {PAYMENT_METHOD_LABELS[payment.payment_method] ?? payment.payment_method}
              </Text>
            </View>
            <View style={[styles.divider, { backgroundColor: theme.border }]} />
            <View style={styles.rowBetween}>
              <Text style={[styles.muted, { color: theme.textSecondary }]}>Jumlah Bayar</Text>
              <Text style={[styles.bold, { color: theme.text }]}>
                {formatRupiah(payment.amount)}
              </Text>
            </View>
            <View style={[styles.divider, { backgroundColor: theme.border }]} />
            <View style={styles.rowBetween}>
              <Text style={[styles.muted, { color: theme.textSecondary }]}>Status</Text>
              <StatusBadge status={payment.status} type="payment" />
            </View>
            {payment.bankAccount ? (
              <>
                <View style={[styles.divider, { backgroundColor: theme.border }]} />
                <View style={styles.rowBetween}>
                  <Text style={[styles.muted, { color: theme.textSecondary }]}>Rekening Tujuan</Text>
                  <View style={styles.bankInfo}>
                    <Text style={[styles.bold, { color: theme.text }]}>
                      {payment.bankAccount.bank_name}
                    </Text>
                    <Text style={[styles.muted, { color: theme.textSecondary }]}>
                      {payment.bankAccount.account_name} · {payment.bankAccount.account_number}
                    </Text>
                  </View>
                </View>
              </>
            ) : null}
            {payment.proof ? (
              <>
                <View style={[styles.divider, { backgroundColor: theme.border }]} />
                <Text style={[styles.muted, { color: theme.textSecondary }]}>Bukti Transfer</Text>
                <Image
                  source={{ uri: `${API_BASE_URL}/storage/${payment.proof}` }}
                  style={styles.proofImage}
                  resizeMode="cover"
                />
              </>
            ) : null}
          </>
        ) : (
          <Text style={[styles.emptyText, { color: theme.textSecondary }]}>
            Belum ada pembayaran.{' '}
            {transaction.status === 'pending'
              ? 'Tunggu konfirmasi admin sebelum membayar.'
              : transaction.status === 'cancelled'
                ? 'Transaksi ini dibatalkan.'
                : 'Silakan lakukan pembayaran.'}
          </Text>
        )}
      </Card>

      {showPayButton ? (
        <Button
          title={payment?.status === 'rejected' ? 'Bayar Ulang' : 'Bayar Sekarang'}
          onPress={() =>
            router.push({
              pathname: '/transaksi/[id]/bayar',
              params: { id: String(transaction.id) },
            })
          }
        />
      ) : null}
    </Screen>
  );
}

function OrderRow({ order }: { order: Order }) {
  const theme = useTheme();

  return (
    <View style={styles.orderRow}>
      <View style={[styles.orderIcon, { backgroundColor: theme.primaryLight }]}>
        <Ionicons name="cube-outline" size={18} color={theme.primary} />
      </View>
      <View style={styles.orderBody}>
        <Text style={[styles.orderName, { color: theme.text }]} numberOfLines={1}>
          {order.product_name}
        </Text>
        <Text style={[styles.muted, { color: theme.textSecondary }]}>
          {order.qty} x {formatRupiah(order.price)}
        </Text>
      </View>
      <Text style={[styles.orderTotal, { color: theme.text }]}>{formatRupiah(order.total)}</Text>
    </View>
  );
}

const styles = StyleSheet.create({
  center: {
    flex: 1,
    alignItems: 'center',
    justifyContent: 'center',
    padding: Spacing.four,
  },
  section: {
    gap: Spacing.two,
  },
  sectionLabel: {
    fontSize: 12,
    fontWeight: '700',
    letterSpacing: 1,
    marginTop: Spacing.three,
    marginBottom: Spacing.one,
    marginLeft: Spacing.one,
  },
  rowBetween: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    gap: Spacing.three,
  },
  divider: {
    height: 1,
  },
  muted: {
    fontSize: 13,
  },
  bold: {
    fontSize: 13,
    fontWeight: '600',
  },
  totalLabel: {
    fontSize: 16,
    fontWeight: '700',
  },
  totalValue: {
    fontSize: 18,
    fontWeight: '800',
  },
  orderRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: Spacing.three,
  },
  orderIcon: {
    width: 36,
    height: 36,
    borderRadius: 10,
    alignItems: 'center',
    justifyContent: 'center',
  },
  orderBody: {
    flex: 1,
    gap: 2,
  },
  orderName: {
    fontSize: 14,
    fontWeight: '700',
  },
  orderTotal: {
    fontSize: 14,
    fontWeight: '800',
  },
  bankInfo: {
    alignItems: 'flex-end',
    gap: 2,
  },
  proofImage: {
    width: '100%',
    height: 160,
    borderRadius: 12,
    marginTop: Spacing.one,
  },
  emptyText: {
    fontSize: 14,
    lineHeight: 20,
  },
});
