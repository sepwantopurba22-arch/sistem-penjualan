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
import { APP_INFO } from '@/constants/api';
import { Spacing } from '@/constants/theme';
import { useAuth } from '@/context/auth-context';
import { useApiData } from '@/hooks/use-api-data';
import { useTheme } from '@/hooks/use-theme';
import { fetchCategories, fetchProducts } from '@/services/products';
import type { Product } from '@/types/api';
import { ROLE_LABELS, formatRupiah } from '@/utils/format';

export default function DashboardScreen() {
  const router = useRouter();
  const theme = useTheme();
  const insets = useSafeAreaInsets();
  const { user } = useAuth();

  const products = useApiData(fetchProducts);
  const categories = useApiData(fetchCategories);

  const totalStock = useMemo(
    () => (products.data ?? []).reduce((sum, p) => sum + Number(p.stock || 0), 0),
    [products.data],
  );

  const recentProducts = useMemo(
    () =>
      (products.data ?? [])
        .slice()
        .sort((a, b) => (b.created_at ?? '').localeCompare(a.created_at ?? ''))
        .slice(0, 5),
    [products.data],
  );

  const firstName = user?.name?.split(' ')[0] ?? 'Pengguna';
  const roleLabel = user ? ROLE_LABELS[user.role] ?? user.role : '';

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
            <Text style={styles.subGreeting}>
              {user?.store_name || roleLabel || APP_INFO.tagline}
            </Text>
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
            refreshing={products.refreshing || categories.refreshing}
            onRefresh={() => {
              products.refresh();
              categories.refresh();
            }}
            tintColor={theme.primary}
          />
        }>
        <View style={styles.statsRow}>
          <StatCard
            icon="cube-outline"
            label="Produk"
            value={(products.data ?? []).length}
            color={theme.primary}
            onPress={() => router.push('/produk')}
          />
          <StatCard
            icon="pricetags-outline"
            label="Kategori"
            value={(categories.data ?? []).length}
            color={theme.warning}
          />
          <StatCard icon="layers-outline" label="Total Stok" value={totalStock} color={theme.success} />
        </View>

        <View style={styles.quickRow}>
          <QuickActionCard
            icon="globe-outline"
            label="Buka Toko Online"
            onPress={() => router.push('/webview')}
          />
          <QuickActionCard
            icon="cube-outline"
            label="Lihat Produk"
            onPress={() => router.push('/produk')}
          />
        </View>

        <Card style={styles.recentCard}>
          <View style={styles.sectionHeader}>
            <Text style={[styles.sectionTitle, { color: theme.text }]}>Produk Terbaru</Text>
            <Pressable onPress={() => router.push('/produk')} hitSlop={8}>
              <Text style={[styles.link, { color: theme.primary }]}>Lihat Semua</Text>
            </Pressable>
          </View>

          {products.loading ? (
            <ActivityIndicator style={styles.sectionState} color={theme.primary} />
          ) : products.error ? (
            <ErrorState message={products.error} onRetry={products.refresh} />
          ) : recentProducts.length === 0 ? (
            <EmptyState title="Belum ada produk" subtitle="Data produk akan tampil di sini." />
          ) : (
            <View style={styles.recentList}>
              {recentProducts.map((product) => (
                <RecentProductRow key={product.id} product={product} />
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
  onPress: () => void;
};

function QuickActionCard({ icon, label, onPress }: QuickActionCardProps) {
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
      </View>
      <Text style={[styles.quickLabel, { color: theme.text }]}>{label}</Text>
      <Ionicons name="chevron-forward" size={18} color={theme.textSecondary} />
    </Pressable>
  );
}

function RecentProductRow({ product }: { product: Product }) {
  const theme = useTheme();

  return (
    <View style={[styles.productRow, { borderBottomColor: theme.border }]}>
      <View style={[styles.productIcon, { backgroundColor: theme.primaryLight }]}>
        <Ionicons name="cube-outline" size={20} color={theme.primary} />
      </View>
      <View style={styles.productBody}>
        <Text style={[styles.productName, { color: theme.text }]} numberOfLines={1}>
          {product.name}
        </Text>
        <Text style={[styles.productMeta, { color: theme.textSecondary }]} numberOfLines={1}>
          {product.category?.name ?? 'Tanpa kategori'} · {product.unit}
        </Text>
      </View>
      <View style={styles.productRight}>
        <Text style={[styles.productPrice, { color: theme.primary }]}>
          {formatRupiah(product.selling_price)}
        </Text>
        <Text style={[styles.productStock, { color: theme.textSecondary }]}>
          Stok {product.stock}
        </Text>
      </View>
    </View>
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
    gap: 2,
  },
  productPrice: {
    fontSize: 14,
    fontWeight: '800',
  },
  productStock: {
    fontSize: 12,
  },
  pressed: {
    opacity: 0.7,
  },
});
