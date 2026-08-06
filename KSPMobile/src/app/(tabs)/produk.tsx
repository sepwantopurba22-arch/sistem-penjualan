import { Ionicons } from '@expo/vector-icons';
import { useRouter } from 'expo-router';
import { StatusBar } from 'expo-status-bar';
import { useMemo, useState } from 'react';
import {
  ActivityIndicator,
  FlatList,
  Pressable,
  RefreshControl,
  StyleSheet,
  Text,
  View,
} from 'react-native';

import { EmptyState } from '@/components/ui/empty-state';
import { ErrorState } from '@/components/ui/error-state';
import { Input } from '@/components/ui/input';
import { Screen } from '@/components/screen';
import { Spacing } from '@/constants/theme';
import { useCart } from '@/context/cart-context';
import { useApiData } from '@/hooks/use-api-data';
import { useTheme } from '@/hooks/use-theme';
import { fetchProducts } from '@/services/products';
import type { Product } from '@/types/api';
import { formatRupiah } from '@/utils/format';

export default function ProductsScreen() {
  const theme = useTheme();
  const router = useRouter();
  const { count } = useCart();
  const { data: products, loading, refreshing, error, refresh } = useApiData(fetchProducts);
  const [search, setSearch] = useState('');

  const filtered = useMemo(() => {
    const query = search.trim().toLowerCase();
    if (!query) {
      return products ?? [];
    }
    return (products ?? []).filter(
      (p) =>
        p.name.toLowerCase().includes(query) ||
        (p.category?.name ?? '').toLowerCase().includes(query) ||
        (p.barcode ?? '').toLowerCase().includes(query),
    );
  }, [products, search]);

  const header = (
    <View style={styles.header}>
      <Text style={[styles.title, { color: theme.text }]}>Produk</Text>
      <Text style={[styles.subtitle, { color: theme.textSecondary }]}>
        {filtered.length} produk tersedia
      </Text>
      <Input
        icon="search-outline"
        placeholder="Cari nama, kategori, atau barcode..."
        value={search}
        onChangeText={setSearch}
        autoCorrect={false}
      />
    </View>
  );

  return (
    <Screen scroll={false} padded={false}>
      <StatusBar style="dark" />
      <View style={styles.content}>
        {header}

        {loading ? (
          <ActivityIndicator style={styles.state} color={theme.primary} />
        ) : error ? (
          <ErrorState message={error} onRetry={refresh} />
        ) : (
          <FlatList
            data={filtered}
            keyExtractor={(item) => String(item.id)}
            renderItem={({ item }) => <ProductItem product={item} />}
            contentContainerStyle={styles.listContent}
            showsVerticalScrollIndicator={false}
            refreshControl={
              <RefreshControl refreshing={refreshing} onRefresh={refresh} tintColor={theme.primary} />
            }
            ListEmptyComponent={
              <EmptyState
                title="Tidak ada produk"
                subtitle={
                  search.trim()
                    ? 'Coba ubah kata kunci pencarian Anda.'
                    : 'Data produk belum tersedia.'
                }
              />
            }
          />
        )}
      </View>

      {count > 0 ? (
        <Pressable
          onPress={() => router.push('/cart')}
          style={({ pressed }) => [
            styles.cartFab,
            { backgroundColor: theme.primary, shadowColor: '#0F172A' },
            pressed && styles.pressed,
          ]}>
          <Ionicons name="cart" size={24} color="#FFFFFF" />
          <View style={[styles.cartBadge, { backgroundColor: theme.danger }]}>
            <Text style={styles.cartBadgeText}>{count > 99 ? '99+' : count}</Text>
          </View>
        </Pressable>
      ) : null}
    </Screen>
  );
}

function ProductItem({ product }: { product: Product }) {
  const theme = useTheme();
  const { add } = useCart();
  const [qty, setQty] = useState(1);

  const outOfStock = product.stock <= 0;

  const increase = () => setQty((value) => Math.min(product.stock, value + 1));
  const decrease = () => setQty((value) => Math.max(1, value - 1));

  return (
    <View style={[styles.item, { backgroundColor: theme.card, borderColor: theme.border }]}>
      <View style={[styles.itemIcon, { backgroundColor: theme.primaryLight }]}>
        <Ionicons name="cube-outline" size={22} color={theme.primary} />
      </View>

      <View style={styles.itemBody}>
        <Text style={[styles.itemName, { color: theme.text }]} numberOfLines={1}>
          {product.name}
        </Text>
        <Text style={[styles.itemMeta, { color: theme.textSecondary }]} numberOfLines={1}>
          {product.category?.name ?? 'Tanpa kategori'} · {product.unit}
        </Text>
        <Text style={[styles.itemPrice, { color: theme.primary }]}>
          {formatRupiah(product.selling_price)}
        </Text>
        <Text
          style={[
            styles.itemStock,
            { color: outOfStock ? theme.danger : theme.textSecondary },
          ]}>
          {outOfStock ? 'Stok habis' : `Stok ${product.stock}`}
        </Text>
      </View>

      {outOfStock ? (
        <View style={[styles.stockBadge, { backgroundColor: theme.dangerLight }]}>
          <Text style={[styles.stockText, { color: theme.danger }]}>Habis</Text>
        </View>
      ) : (
        <View style={styles.itemActions}>
          <View style={[styles.stepper, { borderColor: theme.border }]}>
            <StepButton icon="remove" disabled={qty <= 1} onPress={decrease} />
            <Text style={[styles.stepValue, { color: theme.text }]}>{qty}</Text>
            <StepButton icon="add" disabled={qty >= product.stock} onPress={increase} />
          </View>
          <Pressable
            onPress={() => add(product, qty)}
            disabled={outOfStock}
            style={({ pressed }) => [
              styles.addButton,
              { backgroundColor: theme.primary },
              (pressed || outOfStock) && styles.pressed,
            ]}>
            <Ionicons name="cart-outline" size={16} color="#FFFFFF" />
            <Text style={styles.addText}>Tambah</Text>
          </Pressable>
        </View>
      )}
    </View>
  );
}

function StepButton({
  icon,
  disabled,
  onPress,
}: {
  icon: 'add' | 'remove';
  disabled: boolean;
  onPress: () => void;
}) {
  const theme = useTheme();

  return (
    <Pressable
      onPress={onPress}
      disabled={disabled}
      hitSlop={6}
      style={({ pressed }) => [
        styles.stepButton,
        { backgroundColor: theme.backgroundElement },
        (pressed || disabled) && styles.pressed,
      ]}>
      <Ionicons name={icon} size={16} color={disabled ? theme.textSecondary : theme.primary} />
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
    marginBottom: Spacing.two,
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
  item: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: Spacing.three,
    borderRadius: 16,
    borderWidth: 1,
    padding: Spacing.three,
  },
  itemIcon: {
    width: 44,
    height: 44,
    borderRadius: 12,
    alignItems: 'center',
    justifyContent: 'center',
  },
  itemBody: {
    flex: 1,
    gap: 2,
  },
  itemName: {
    fontSize: 15,
    fontWeight: '700',
  },
  itemMeta: {
    fontSize: 12,
  },
  itemPrice: {
    fontSize: 15,
    fontWeight: '800',
    marginTop: 2,
  },
  itemStock: {
    fontSize: 11,
    marginTop: 2,
  },
  itemActions: {
    alignItems: 'flex-end',
    gap: Spacing.two,
  },
  stepper: {
    flexDirection: 'row',
    alignItems: 'center',
    borderRadius: 12,
    borderWidth: 1,
    overflow: 'hidden',
  },
  stepButton: {
    width: 34,
    height: 34,
    alignItems: 'center',
    justifyContent: 'center',
  },
  stepValue: {
    minWidth: 30,
    textAlign: 'center',
    fontSize: 15,
    fontWeight: '700',
  },
  addButton: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: Spacing.one,
    borderRadius: 12,
    paddingHorizontal: Spacing.three,
    height: 36,
  },
  addText: {
    color: '#FFFFFF',
    fontSize: 13,
    fontWeight: '700',
  },
  stockBadge: {
    borderRadius: 20,
    paddingHorizontal: Spacing.two,
    paddingVertical: Spacing.one,
  },
  stockText: {
    fontSize: 11,
    fontWeight: '700',
  },
  cartFab: {
    position: 'absolute',
    right: Spacing.three,
    bottom: Spacing.four,
    width: 56,
    height: 56,
    borderRadius: 28,
    alignItems: 'center',
    justifyContent: 'center',
    elevation: 6,
    shadowOpacity: 0.25,
    shadowRadius: 12,
    shadowOffset: { width: 0, height: 4 },
  },
  cartBadge: {
    position: 'absolute',
    top: -4,
    right: -4,
    minWidth: 20,
    height: 20,
    borderRadius: 10,
    alignItems: 'center',
    justifyContent: 'center',
    paddingHorizontal: 4,
  },
  cartBadgeText: {
    color: '#FFFFFF',
    fontSize: 11,
    fontWeight: '800',
  },
  pressed: {
    opacity: 0.6,
  },
});
