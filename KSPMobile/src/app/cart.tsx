import { Ionicons } from '@expo/vector-icons';
import { useRouter } from 'expo-router';
import { StatusBar } from 'expo-status-bar';
import { useState } from 'react';
import {
  ActivityIndicator,
  FlatList,
  Pressable,
  StyleSheet,
  Text,
  View,
} from 'react-native';

import { Screen } from '@/components/screen';
import { ScreenHeader } from '@/components/screen-header';
import { EmptyState } from '@/components/ui/empty-state';
import { Button } from '@/components/ui/button';
import { Spacing } from '@/constants/theme';
import { useCart } from '@/context/cart-context';
import { useTheme } from '@/hooks/use-theme';
import { createOrder } from '@/services/customer';
import type { CartItem } from '@/types/api';
import { getErrorMessage } from '@/utils/errors';
import { formatRupiah } from '@/utils/format';

export default function CartScreen() {
  const theme = useTheme();
  const router = useRouter();
  const { items, total, count, updateQty, remove, clear } = useCart();
  const [submitting, setSubmitting] = useState(false);
  const [error, setError] = useState<string | null>(null);

  const handleCheckout = async () => {
    if (items.length === 0) return;
    setSubmitting(true);
    setError(null);
    try {
      const transaction = await createOrder(
        items.map((item) => ({ product_id: item.product.id, qty: item.qty })),
      );
      clear();
      router.replace({
        pathname: '/transaksi/[id]/index',
        params: { id: String(transaction.id) },
      });
    } catch (err) {
      setError(getErrorMessage(err));
    } finally {
      setSubmitting(false);
    }
  };

  return (
    <Screen scroll={false} padded={false}>
      <StatusBar style="dark" />
      <ScreenHeader title="Keranjang" subtitle={count > 0 ? `${count} item` : undefined} />

      {items.length === 0 ? (
        <View style={styles.emptyWrap}>
          <EmptyState
            title="Keranjang kosong"
            subtitle="Tambahkan produk dari menu Produk untuk mulai belanja."
          />
          <Button title="Mulai Belanja" variant="outline" size="md" onPress={() => router.push('/produk')} />
        </View>
      ) : (
        <>
          <FlatList
            data={items}
            keyExtractor={(item) => String(item.product.id)}
            renderItem={({ item }) => <CartRow item={item} onUpdate={updateQty} onRemove={remove} />}
            contentContainerStyle={styles.listContent}
            showsVerticalScrollIndicator={false}
          />

          <View style={[styles.footer, { backgroundColor: theme.card, borderTopColor: theme.border }]}>
            {error ? (
              <View style={[styles.errorBanner, { backgroundColor: theme.dangerLight }]}>
                <Ionicons name="alert-circle" size={16} color={theme.danger} />
                <Text style={[styles.errorText, { color: theme.danger }]}>{error}</Text>
              </View>
            ) : null}

            <View style={styles.totalRow}>
              <Text style={[styles.totalLabel, { color: theme.textSecondary }]}>Total</Text>
              <Text style={[styles.totalValue, { color: theme.text }]}>{formatRupiah(total)}</Text>
            </View>
            <Button
              title="Buat Pesanan"
              onPress={handleCheckout}
              loading={submitting}
              disabled={items.length === 0}
            />
          </View>
        </>
      )}
    </Screen>
  );
}

type CartRowProps = {
  item: CartItem;
  onUpdate: (productId: number, qty: number) => void;
  onRemove: (productId: number) => void;
};

function CartRow({ item, onUpdate, onRemove }: CartRowProps) {
  const theme = useTheme();
  const { product, qty } = item;
  const [busy, setBusy] = useState(false);

  const handleRemove = async () => {
    setBusy(true);
    await onRemove(product.id);
    setBusy(false);
  };

  return (
    <View style={[styles.item, { backgroundColor: theme.card, borderColor: theme.border }]}>
      <View style={[styles.itemIcon, { backgroundColor: theme.primaryLight }]}>
        <Ionicons name="cube-outline" size={22} color={theme.primary} />
      </View>

      <View style={styles.itemBody}>
        <Text style={[styles.itemName, { color: theme.text }]} numberOfLines={1}>
          {product.name}
        </Text>
        <Text style={[styles.itemPrice, { color: theme.primary }]}>
          {formatRupiah(product.selling_price)}
        </Text>
        <Text style={[styles.itemStock, { color: theme.textSecondary }]}>
          Sisa stok {product.stock}
        </Text>

        <View style={styles.itemBottom}>
          <View style={[styles.stepper, { borderColor: theme.border }]}>
            <StepButton
              icon="remove"
              disabled={qty <= 1}
              onPress={() => onUpdate(product.id, qty - 1)}
            />
            <Text style={[styles.stepValue, { color: theme.text }]}>{qty}</Text>
            <StepButton
              icon="add"
              disabled={qty >= product.stock}
              onPress={() => onUpdate(product.id, qty + 1)}
            />
          </View>
          <Text style={[styles.subtotal, { color: theme.text }]}>
            {formatRupiah(product.selling_price * qty)}
          </Text>
        </View>
      </View>

      <Pressable
        onPress={handleRemove}
        disabled={busy}
        hitSlop={8}
        style={({ pressed }) => [
          styles.removeButton,
          { backgroundColor: theme.dangerLight },
          pressed && styles.pressed,
        ]}>
        {busy ? (
          <ActivityIndicator size="small" color={theme.danger} />
        ) : (
          <Ionicons name="trash-outline" size={18} color={theme.danger} />
        )}
      </Pressable>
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
  emptyWrap: {
    flex: 1,
    justifyContent: 'center',
    paddingHorizontal: Spacing.five,
    gap: Spacing.four,
  },
  listContent: {
    padding: Spacing.three,
    gap: Spacing.two,
    paddingBottom: Spacing.five,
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
  itemPrice: {
    fontSize: 14,
    fontWeight: '800',
    marginTop: 2,
  },
  itemStock: {
    fontSize: 11,
  },
  itemBottom: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    marginTop: Spacing.two,
  },
  stepper: {
    flexDirection: 'row',
    alignItems: 'center',
    borderRadius: 12,
    borderWidth: 1,
    overflow: 'hidden',
  },
  stepButton: {
    width: 32,
    height: 32,
    alignItems: 'center',
    justifyContent: 'center',
  },
  stepValue: {
    minWidth: 30,
    textAlign: 'center',
    fontSize: 14,
    fontWeight: '700',
  },
  subtotal: {
    fontSize: 15,
    fontWeight: '800',
  },
  removeButton: {
    width: 36,
    height: 36,
    borderRadius: 10,
    alignItems: 'center',
    justifyContent: 'center',
  },
  footer: {
    padding: Spacing.three,
    gap: Spacing.two,
    borderTopWidth: 1,
  },
  totalRow: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
  },
  totalLabel: {
    fontSize: 15,
  },
  totalValue: {
    fontSize: 20,
    fontWeight: '800',
  },
  errorBanner: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: Spacing.two,
    borderRadius: 12,
    padding: Spacing.three,
  },
  errorText: {
    flex: 1,
    fontSize: 13,
    fontWeight: '600',
  },
  pressed: {
    opacity: 0.6,
  },
});
