import { Ionicons } from '@expo/vector-icons';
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
import { useApiData } from '@/hooks/use-api-data';
import { useTheme } from '@/hooks/use-theme';
import { fetchProducts } from '@/services/products';
import type { Product } from '@/types/api';
import { formatRupiah } from '@/utils/format';

export default function ProductsScreen() {
  const theme = useTheme();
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
    </Screen>
  );
}

function ProductItem({ product }: { product: Product }) {
  const theme = useTheme();
  const outOfStock = product.stock <= 0;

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
          {product.barcode ? ` · ${product.barcode}` : ''}
        </Text>
        <Text style={[styles.itemPrice, { color: theme.primary }]}>
          {formatRupiah(product.selling_price)}
        </Text>
      </View>

      <View
        style={[
          styles.stockBadge,
          { backgroundColor: outOfStock ? theme.dangerLight : theme.successLight },
        ]}>
        <Text
          style={[
            styles.stockText,
            { color: outOfStock ? theme.danger : theme.success },
          ]}>
          {outOfStock ? 'Habis' : `Stok ${product.stock}`}
        </Text>
      </View>
    </View>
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
  stockBadge: {
    borderRadius: 20,
    paddingHorizontal: Spacing.two,
    paddingVertical: Spacing.one,
  },
  stockText: {
    fontSize: 11,
    fontWeight: '700',
  },
});
