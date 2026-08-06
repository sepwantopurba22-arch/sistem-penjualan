import { Ionicons } from '@expo/vector-icons';
import { useRouter } from 'expo-router';
import { StatusBar } from 'expo-status-bar';
import { ActivityIndicator, FlatList, Pressable, RefreshControl, StyleSheet, Text, View } from 'react-native';

import { EmptyState } from '@/components/ui/empty-state';
import { ErrorState } from '@/components/ui/error-state';
import { Screen } from '@/components/screen';
import { StatusBadge } from '@/components/status-badge';
import { Spacing } from '@/constants/theme';
import { useApiData } from '@/hooks/use-api-data';
import { useTheme } from '@/hooks/use-theme';
import { fetchTransactions } from '@/services/customer';
import type { Transaction } from '@/types/api';
import { formatDateTime, formatRupiah } from '@/utils/format';

export default function OrdersScreen() {
  const theme = useTheme();
  const router = useRouter();
  const { data, loading, refreshing, error, refresh } = useApiData(fetchTransactions);

  return (
    <Screen scroll={false} padded={false}>
      <StatusBar style="dark" />
      <View style={styles.content}>
        <View style={styles.header}>
          <Text style={[styles.title, { color: theme.text }]}>Pesanan</Text>
          <Text style={[styles.subtitle, { color: theme.textSecondary }]}>
            Riwayat transaksi belanja Anda
          </Text>
        </View>

        {loading ? (
          <ActivityIndicator style={styles.state} color={theme.primary} />
        ) : error ? (
          <ErrorState message={error} onRetry={refresh} />
        ) : (
          <FlatList
            data={data ?? []}
            keyExtractor={(item) => String(item.id)}
            renderItem={({ item }) => (
              <TransactionRow
                transaction={item}
                onPress={() =>
                  router.push({
                    pathname: '/transaksi/[id]/index',
                    params: { id: String(item.id) },
                  })
                }
              />
            )}
            contentContainerStyle={styles.listContent}
            showsVerticalScrollIndicator={false}
            refreshControl={
              <RefreshControl refreshing={refreshing} onRefresh={refresh} tintColor={theme.primary} />
            }
            ListEmptyComponent={
              <EmptyState
                title="Belum ada pesanan"
                subtitle="Mulai belanja dari menu Produk untuk membuat pesanan pertama Anda."
              />
            }
          />
        )}
      </View>
    </Screen>
  );
}

type TransactionRowProps = {
  transaction: Transaction;
  onPress: () => void;
};

function TransactionRow({ transaction, onPress }: TransactionRowProps) {
  const theme = useTheme();

  return (
    <Pressable
      onPress={onPress}
      style={({ pressed }) => [
        styles.card,
        { backgroundColor: theme.card, borderColor: theme.border },
        pressed && styles.pressed,
      ]}>
      <View style={styles.cardTop}>
        <View style={styles.codeWrap}>
          <Ionicons name="receipt-outline" size={16} color={theme.primary} />
          <Text style={[styles.code, { color: theme.text }]}>{transaction.code}</Text>
        </View>
        <StatusBadge status={transaction.status} />
      </View>

      <Text style={[styles.date, { color: theme.textSecondary }]}>
        {formatDateTime(transaction.created_at)}
      </Text>

      <View style={[styles.divider, { backgroundColor: theme.border }]} />

      <View style={styles.cardBottom}>
        <View style={styles.itemsInfo}>
          <Text style={[styles.itemCount, { color: theme.textSecondary }]}>
            {(transaction.orders ?? []).length} item
          </Text>
          {transaction.payment ? (
            <StatusBadge status={transaction.payment.status} type="payment" />
          ) : (
            <Text style={[styles.noPayment, { color: theme.textSecondary }]}>Belum bayar</Text>
          )}
        </View>
        <Text style={[styles.total, { color: theme.text }]}>
          {formatRupiah(transaction.total)}
        </Text>
      </View>
    </Pressable>
  );
}

const styles = StyleSheet.create({
  content: {
    flex: 1,
  },
  header: {
    paddingHorizontal: Spacing.four,
    paddingTop: Spacing.three,
    paddingBottom: Spacing.two,
    gap: Spacing.one,
  },
  title: {
    fontSize: 26,
    fontWeight: '800',
  },
  subtitle: {
    fontSize: 13,
  },
  state: {
    marginTop: Spacing.six,
  },
  listContent: {
    padding: Spacing.three,
    paddingTop: Spacing.two,
    paddingBottom: Spacing.six,
    gap: Spacing.two,
    flexGrow: 1,
  },
  card: {
    borderRadius: 16,
    borderWidth: 1,
    padding: Spacing.three,
    gap: Spacing.two,
  },
  cardTop: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    gap: Spacing.two,
  },
  codeWrap: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: Spacing.one,
    flex: 1,
  },
  code: {
    fontSize: 14,
    fontWeight: '800',
  },
  date: {
    fontSize: 12,
  },
  divider: {
    height: 1,
  },
  cardBottom: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    gap: Spacing.two,
  },
  itemsInfo: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: Spacing.two,
  },
  itemCount: {
    fontSize: 13,
  },
  noPayment: {
    fontSize: 12,
  },
  total: {
    fontSize: 16,
    fontWeight: '800',
  },
  pressed: {
    opacity: 0.7,
  },
});
