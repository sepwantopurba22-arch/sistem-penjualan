import { Ionicons } from '@expo/vector-icons';
import { LinearGradient } from 'expo-linear-gradient';
import { useRouter } from 'expo-router';
import { StatusBar } from 'expo-status-bar';
import { useMemo } from 'react';
import { ActivityIndicator, Pressable, RefreshControl, ScrollView, StyleSheet, Text, View } from 'react-native';
import { useSafeAreaInsets } from 'react-native-safe-area-context';

import { Avatar } from '@/components/avatar';
import { EmptyState } from '@/components/ui/empty-state';
import { ErrorState } from '@/components/ui/error-state';
import { Card } from '@/components/ui/card';
import { StatusBadge } from '@/components/status-badge';
import { APP_INFO } from '@/constants/api';
import { Spacing } from '@/constants/theme';
import { useAuth } from '@/context/auth-context';
import { useCart } from '@/context/cart-context';
import { useApiData } from '@/hooks/use-api-data';
import { useTheme } from '@/hooks/use-theme';
import { fetchOrders, fetchTransactions } from '@/services/customer';
import { fetchProducts } from '@/services/products';
import type { Transaction } from '@/types/api';
import { formatDateTime, formatRupiah } from '@/utils/format';

export default function DashboardScreen() {
  const router = useRouter();
  const theme = useTheme();
  const insets = useSafeAreaInsets();
  const { user } = useAuth();
  const { count } = useCart();

  const transactions = useApiData(fetchTransactions);
  const orders = useApiData(fetchOrders);
  const products = useApiData(fetchProducts);

  const pendingCount = useMemo(
    () => (transactions.data ?? []).filter((t) => t.status === 'pending').length,
    [transactions.data],
  );

  const availableProducts = useMemo(
    () => (products.data ?? []).filter((p) => p.stock > 0).length,
    [products.data],
  );

  const recentTransactions = useMemo(
    () => (transactions.data ?? []).slice(0, 5),
    [transactions.data],
  );

  const firstName = user?.name?.split(' ')[0] ?? 'Pengguna';
  const storeName = user?.store_name || APP_INFO.tagline;

  return (
    <View style={[styles.root, { backgroundColor: theme.background }]}>
      <StatusBar style="light" />

      <LinearGradient
        colors={[theme.primary, theme.primaryDark]}
        start={{ x: 0, y: 0 }}
        end={{ x: 1, y: 1 }}
        style={[styles.header, { paddingTop: insets.top + Spacing.three }]}>
        <View style={styles.headerRow}>
          <View style={styles.headerText}>
            <Text style={styles.greeting}>Halo, {firstName}</Text>
            <Text style={styles.subGreeting}>{storeName}</Text>
          </View>
          <Pressable onPress={() => router.push('/profil')} hitSlop={8}>
            <Avatar name={user?.name ?? ''} size={52} />
          </Pressable>
        </View>
      </LinearGradient>

      <ScrollView
        contentContainerStyle={styles.content}
        showsVerticalScrollIndicator={false}
        refreshControl={
          <RefreshControl
            refreshing={transactions.refreshing || orders.refreshing || products.refreshing}
            onRefresh={() => {
              transactions.refresh();
              orders.refresh();
              products.refresh();
            }}
            tintColor={theme.primary}
          />
        }>
        <View style={styles.statsRow}>
          <StatCard
            icon="hourglass-outline"
            label="Menunggu Konfirmasi"
            value={pendingCount}
            color={theme.warning}
            onPress={() => router.push('/pesanan')}
          />
          <StatCard
            icon="receipt-outline"
            label="Total Pesanan"
            value={(transactions.data ?? []).length}
            color={theme.primary}
            onPress={() => router.push('/pesanan')}
          />
          <StatCard
            icon="cube-outline"
            label="Produk Tersedia"
            value={availableProducts}
            color={theme.success}
            onPress={() => router.push('/produk')}
          />
        </View>

        <View style={styles.quickRow}>
          <QuickActionCard
            icon="cart-outline"
            label="Keranjang"
            badge={count}
            onPress={() => router.push('/cart')}
          />
          <QuickActionCard
            icon="cube-outline"
            label="Belanja Sekarang"
            onPress={() => router.push('/produk')}
          />
        </View>

        <Card style={styles.recentCard}>
          <View style={styles.sectionHeader}>
            <Text style={[styles.sectionTitle, { color: theme.text }]}>Pesanan Terbaru</Text>
            <Pressable onPress={() => router.push('/pesanan')} hitSlop={8}>
              <Text style={[styles.link, { color: theme.primary }]}>Lihat Semua</Text>
            </Pressable>
          </View>

          {transactions.loading ? (
            <ActivityIndicator style={styles.sectionState} color={theme.primary} />
          ) : transactions.error ? (
            <ErrorState message={transactions.error} onRetry={transactions.refresh} />
          ) : recentTransactions.length === 0 ? (
            <EmptyState
              title="Belum ada pesanan"
              subtitle="Mulai belanja dan buat pesanan pertama Anda."
            />
          ) : (
            <View style={styles.recentList}>
              {recentTransactions.map((transaction) => (
                <RecentTransactionRow
                  key={transaction.id}
                  transaction={transaction}
                  onPress={() =>
                    router.push({
                      pathname: '/transaksi/[id]/index',
                      params: { id: String(transaction.id) },
                    })
                  }
                />
              ))}
            </View>
          )}
        </Card>
      </ScrollView>
    </View>
  );
}

type StatCardProps = {
  icon: keyof typeof Ionicons.glyphMap;
  label: string;
  value: number;
  color: string;
  onPress?: () => void;
};

function StatCard({ icon, label, value, color, onPress }: StatCardProps) {
  const theme = useTheme();

  return (
    <Pressable
      onPress={onPress}
      style={({ pressed }) => [
        styles.statCard,
        { backgroundColor: theme.card, borderColor: theme.border },
        pressed && styles.pressed,
      ]}>
      <View style={[styles.statIcon, { backgroundColor: `${color}1A` }]}>
        <Ionicons name={icon} size={18} color={color} />
      </View>
      <Text style={[styles.statValue, { color: theme.text }]}>{value}</Text>
      <Text style={[styles.statLabel, { color: theme.textSecondary }]} numberOfLines={1}>
        {label}
      </Text>
    </Pressable>
  );
}

type QuickActionCardProps = {
  icon: keyof typeof Ionicons.glyphMap;
  label: string;
  badge?: number;
  onPress: () => void;
};

function QuickActionCard({ icon, label, badge, onPress }: QuickActionCardProps) {
  const theme = useTheme();

  return (
    <Pressable
      onPress={onPress}
      style={({ pressed }) => [
        styles.quickCard,
        { backgroundColor: theme.card, borderColor: theme.border },
        pressed && styles.pressed,
      ]}>
      <View style={[styles.quickIcon, { backgroundColor: theme.primaryLight }]}>
        <Ionicons name={icon} size={22} color={theme.primary} />
        {badge ? (
          <View style={[styles.badge, { backgroundColor: theme.danger }]}>
            <Text style={styles.badgeText}>{badge > 99 ? '99+' : badge}</Text>
          </View>
        ) : null}
      </View>
      <Text style={[styles.quickLabel, { color: theme.text }]}>{label}</Text>
      <Ionicons name="chevron-forward" size={18} color={theme.textSecondary} />
    </Pressable>
  );
}

type RecentTransactionRowProps = {
  transaction: Transaction;
  onPress: () => void;
};

function RecentTransactionRow({ transaction, onPress }: RecentTransactionRowProps) {
  const theme = useTheme();

  return (
    <Pressable
      onPress={onPress}
      style={({ pressed }) => [
        styles.productRow,
        { borderBottomColor: theme.border },
        pressed && styles.pressed,
      ]}>
      <View style={[styles.productIcon, { backgroundColor: theme.primaryLight }]}>
        <Ionicons name="receipt-outline" size={20} color={theme.primary} />
      </View>
      <View style={styles.productBody}>
        <Text style={[styles.productName, { color: theme.text }]} numberOfLines={1}>
          {transaction.code}
        </Text>
        <Text style={[styles.productMeta, { color: theme.textSecondary }]} numberOfLines={1}>
          {formatDateTime(transaction.created_at)}
        </Text>
      </View>
      <View style={styles.productRight}>
        <Text style={[styles.productPrice, { color: theme.text }]}>
          {formatRupiah(transaction.total)}
        </Text>
        <StatusBadge status={transaction.status} />
      </View>
    </Pressable>
  );
}

const styles = StyleSheet.create({
  root: {
    flex: 1,
  },
  header: {
    paddingHorizontal: Spacing.four,
    paddingBottom: Spacing.four,
    borderBottomLeftRadius: 24,
    borderBottomRightRadius: 24,
  },
  headerRow: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
  },
  headerText: {
    flex: 1,
    marginRight: Spacing.three,
  },
  greeting: {
    color: '#FFFFFF',
    fontSize: 24,
    fontWeight: '800',
  },
  subGreeting: {
    color: 'rgba(255, 255, 255, 0.85)',
    fontSize: 14,
    marginTop: 4,
  },
  content: {
    padding: Spacing.three,
    paddingBottom: Spacing.six,
    gap: Spacing.three,
  },
  statsRow: {
    flexDirection: 'row',
    gap: Spacing.two,
    marginTop: -Spacing.two,
  },
  statCard: {
    flex: 1,
    borderRadius: 16,
    borderWidth: 1,
    padding: Spacing.three,
    gap: Spacing.two,
    elevation: 2,
    shadowColor: '#0F172A',
    shadowOpacity: 0.06,
    shadowRadius: 10,
    shadowOffset: { width: 0, height: 3 },
  },
  statIcon: {
    width: 34,
    height: 34,
    borderRadius: 10,
    alignItems: 'center',
    justifyContent: 'center',
  },
  statValue: {
    fontSize: 20,
    fontWeight: '800',
  },
  statLabel: {
    fontSize: 12,
  },
  quickRow: {
    flexDirection: 'row',
    gap: Spacing.two,
  },
  quickCard: {
    flex: 1,
    flexDirection: 'row',
    alignItems: 'center',
    gap: Spacing.two,
    borderRadius: 16,
    borderWidth: 1,
    padding: Spacing.three,
  },
  quickIcon: {
    width: 38,
    height: 38,
    borderRadius: 12,
    alignItems: 'center',
    justifyContent: 'center',
  },
  badge: {
    position: 'absolute',
    top: -6,
    right: -6,
    minWidth: 18,
    height: 18,
    borderRadius: 9,
    alignItems: 'center',
    justifyContent: 'center',
    paddingHorizontal: 4,
  },
  badgeText: {
    color: '#FFFFFF',
    fontSize: 10,
    fontWeight: '800',
  },
  quickLabel: {
    flex: 1,
    fontSize: 13,
    fontWeight: '700',
  },
  recentCard: {
    gap: Spacing.two,
  },
  sectionHeader: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
  },
  sectionTitle: {
    fontSize: 16,
    fontWeight: '700',
  },
  link: {
    fontSize: 13,
    fontWeight: '600',
  },
  sectionState: {
    paddingVertical: Spacing.four,
  },
  recentList: {
    gap: Spacing.two,
  },
  productRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: Spacing.three,
    paddingVertical: Spacing.two,
    borderBottomWidth: 1,
  },
  productIcon: {
    width: 40,
    height: 40,
    borderRadius: 12,
    alignItems: 'center',
    justifyContent: 'center',
  },
  productBody: {
    flex: 1,
    gap: 2,
  },
  productName: {
    fontSize: 14,
    fontWeight: '700',
  },
  productMeta: {
    fontSize: 12,
  },
  productRight: {
    alignItems: 'flex-end',
    gap: 4,
  },
  productPrice: {
    fontSize: 14,
    fontWeight: '800',
  },
  pressed: {
    opacity: 0.7,
  },
});
