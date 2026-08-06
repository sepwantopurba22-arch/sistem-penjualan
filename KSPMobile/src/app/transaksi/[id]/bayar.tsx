import { Ionicons } from '@expo/vector-icons';
import * as ImagePicker from 'expo-image-picker';
import { useLocalSearchParams, useRouter } from 'expo-router';
import { StatusBar } from 'expo-status-bar';
import { useMemo, useState } from 'react';
import { ActivityIndicator, Image, Pressable, StyleSheet, Text, View } from 'react-native';

import { Screen } from '@/components/screen';
import { ScreenHeader } from '@/components/screen-header';
import { Button } from '@/components/ui/button';
import { Card } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Spacing } from '@/constants/theme';
import { useApiData } from '@/hooks/use-api-data';
import { useTheme } from '@/hooks/use-theme';
import { fetchBankAccounts, fetchTransaction, submitPayment, type ProofAsset } from '@/services/customer';
import type { BankAccount } from '@/types/api';
import { getErrorMessage } from '@/utils/errors';
import { formatRupiah } from '@/utils/format';

type Method = 'transfer' | 'cash';

export default function PaymentScreen() {
  const { id } = useLocalSearchParams<{ id: string }>();
  const router = useRouter();
  const theme = useTheme();
  const txId = Number(id);

  const fetcher = useMemo(() => () => fetchTransaction(txId), [txId]);
  const { data: transaction, loading, error: txError, refresh } = useApiData(fetcher);
  const bankAccounts = useApiData(fetchBankAccounts);

  const [method, setMethod] = useState<Method>('transfer');
  const [amount, setAmount] = useState('');
  const [bankId, setBankId] = useState<number | null>(null);
  const [proof, setProof] = useState<ProofAsset | null>(null);
  const [submitting, setSubmitting] = useState(false);
  const [error, setError] = useState<string | null>(null);

  const handlePick = async (fromCamera: boolean) => {
    try {
      if (fromCamera) {
        const permission = await ImagePicker.requestCameraPermissionsAsync();
        if (!permission.granted) {
          setError('Izin kamera ditolak. Gunakan pilih dari galeri.');
          return;
        }
        const result = await ImagePicker.launchCameraAsync({
          mediaTypes: ['images'],
          quality: 0.7,
        });
        if (!result.canceled && result.assets[0]) {
          applyAsset(result.assets[0]);
        }
      } else {
        const result = await ImagePicker.launchImageLibraryAsync({
          mediaTypes: ['images'],
          quality: 0.7,
        });
        if (!result.canceled && result.assets[0]) {
          applyAsset(result.assets[0]);
        }
      }
    } catch (err) {
      setError(getErrorMessage(err));
    }
  };

  const applyAsset = (asset: ImagePicker.ImagePickerAsset) => {
    setError(null);
    setProof({
      uri: asset.uri,
      name: asset.fileName ?? `bukti-${Date.now()}.jpg`,
      type: asset.mimeType ?? 'image/jpeg',
    });
  };

  const handleSubmit = async () => {
    if (!transaction) return;

    const parsedAmount = Number(amount.replace(/[^0-9]/g, '') || '0');
    if (!parsedAmount || parsedAmount <= 0) {
      setError('Masukkan jumlah pembayaran yang valid.');
      return;
    }
    if (method === 'transfer' && !bankId) {
      setError('Pilih rekening tujuan transfer.');
      return;
    }
    if (method === 'transfer' && !proof) {
      setError('Unggah bukti transfer terlebih dahulu.');
      return;
    }

    setSubmitting(true);
    setError(null);
    try {
      await submitPayment({
        transaction_id: transaction.id,
        amount: parsedAmount,
        payment_method: method,
        bank_account_id: method === 'transfer' ? bankId ?? undefined : undefined,
        proof: method === 'transfer' ? proof : null,
      });
      router.replace({ pathname: '/transaksi/[id]/index', params: { id: String(transaction.id) } });
    } catch (err) {
      setError(getErrorMessage(err));
    } finally {
      setSubmitting(false);
    }
  };

  if (loading && !transaction) {
    return (
      <Screen padded={false}>
        <StatusBar style="dark" />
        <ScreenHeader title="Pembayaran" />
        <View style={styles.center}>
          <ActivityIndicator size="large" color={theme.primary} />
        </View>
      </Screen>
    );
  }

  if (!transaction) {
    return (
      <Screen padded={false}>
        <StatusBar style="dark" />
        <ScreenHeader title="Pembayaran" />
        <View style={styles.center}>
          <Text style={[styles.infoText, { color: theme.textSecondary }]}>
            {txError ?? 'Transaksi tidak ditemukan.'}
          </Text>
          <Button title="Muat Ulang" variant="outline" size="md" onPress={refresh} />
        </View>
      </Screen>
    );
  }

  return (
    <Screen scroll>
      <StatusBar style="dark" />
      <ScreenHeader title="Pembayaran" subtitle={transaction.code} />

      <Card style={styles.section}>
        <Text style={[styles.muted, { color: theme.textSecondary }]}>Total Tagihan</Text>
        <Text style={[styles.amount, { color: theme.text }]}>
          {formatRupiah(transaction.total)}
        </Text>
      </Card>

      <Text style={[styles.sectionLabel, { color: theme.textSecondary }]}>METODE</Text>
      <View style={styles.methodRow}>
        <MethodButton
          label="Transfer Bank"
          icon="swap-horizontal"
          active={method === 'transfer'}
          onPress={() => setMethod('transfer')}
        />
        <MethodButton
          label="Tunai"
          icon="cash-outline"
          active={method === 'cash'}
          onPress={() => setMethod('cash')}
        />
      </View>

      <Input
        icon="wallet-outline"
        placeholder="Jumlah pembayaran"
        keyboardType="numeric"
        value={amount}
        onChangeText={(text) => {
          setAmount(text.replace(/[^0-9]/g, ''));
          setError(null);
        }}
        editable={!submitting}
      />

      {method === 'transfer' ? (
        <>
          <Text style={[styles.sectionLabel, { color: theme.textSecondary }]}>
            REKENING TUJUAN
          </Text>
          {bankAccounts.loading ? (
            <ActivityIndicator style={styles.state} color={theme.primary} />
          ) : bankAccounts.error ? (
            <Text style={[styles.warning, { color: theme.danger }]}>{bankAccounts.error}</Text>
          ) : bankAccounts.data?.length ? (
            <Card style={styles.section}>
              {(bankAccounts.data ?? []).map((account) => (
                <BankRow
                  key={account.id}
                  account={account}
                  selected={bankId === account.id}
                  onSelect={() => {
                    setBankId(account.id);
                    setError(null);
                  }}
                />
              ))}
            </Card>
          ) : (
            <Text style={[styles.warning, { color: theme.warning }]}>
              Belum ada rekening tujuan. Silakan pilih metode Tunai atau hubungi admin.
            </Text>
          )}

          <Text style={[styles.sectionLabel, { color: theme.textSecondary }]}>
            BUKTI TRANSFER
          </Text>
          <View style={styles.proofRow}>
            <Pressable
              onPress={() => handlePick(true)}
              disabled={submitting}
              style={({ pressed }) => [
                styles.proofButton,
                { backgroundColor: theme.primaryLight },
                pressed && styles.pressed,
              ]}>
              <Ionicons name="camera-outline" size={20} color={theme.primary} />
              <Text style={[styles.proofLabel, { color: theme.primary }]}>Ambil Foto</Text>
            </Pressable>
            <Pressable
              onPress={() => handlePick(false)}
              disabled={submitting}
              style={({ pressed }) => [
                styles.proofButton,
                { backgroundColor: theme.primaryLight },
                pressed && styles.pressed,
              ]}>
              <Ionicons name="images-outline" size={20} color={theme.primary} />
              <Text style={[styles.proofLabel, { color: theme.primary }]}>Dari Galeri</Text>
            </Pressable>
          </View>
          {proof ? (
            <View style={styles.previewWrap}>
              <Image source={{ uri: proof.uri }} style={styles.preview} resizeMode="cover" />
              <Pressable
                onPress={() => setProof(null)}
                hitSlop={8}
                style={[styles.previewRemove, { backgroundColor: theme.danger }]}>
                <Ionicons name="close" size={16} color="#FFFFFF" />
              </Pressable>
            </View>
          ) : null}
        </>
      ) : (
        <Text style={[styles.infoText, { color: theme.textSecondary }]}>
          Pembayaran tunai akan dikonfirmasi oleh admin saat barang diterima.
        </Text>
      )}

      {error ? (
        <View style={[styles.errorBanner, { backgroundColor: theme.dangerLight }]}>
          <Ionicons name="alert-circle" size={18} color={theme.danger} />
          <Text style={[styles.errorText, { color: theme.danger }]}>{error}</Text>
        </View>
      ) : null}

      <Button title="Kirim Pembayaran" onPress={handleSubmit} loading={submitting} />
    </Screen>
  );
}

function MethodButton({
  label,
  icon,
  active,
  onPress,
}: {
  label: string;
  icon: keyof typeof Ionicons.glyphMap;
  active: boolean;
  onPress: () => void;
}) {
  const theme = useTheme();

  return (
    <Pressable
      onPress={onPress}
      style={({ pressed }) => [
        styles.methodButton,
        {
          backgroundColor: active ? theme.primaryLight : theme.card,
          borderColor: active ? theme.primary : theme.border,
        },
        pressed && styles.pressed,
      ]}>
      <Ionicons name={icon} size={20} color={active ? theme.primary : theme.textSecondary} />
      <Text
        style={[styles.methodLabel, { color: active ? theme.primary : theme.textSecondary }]}>
        {label}
      </Text>
    </Pressable>
  );
}

type BankRowProps = {
  account: BankAccount;
  selected: boolean;
  onSelect: () => void;
};

function BankRow({ account, selected, onSelect }: BankRowProps) {
  const theme = useTheme();

  return (
    <Pressable
      onPress={onSelect}
      style={({ pressed }) => [
        styles.bankRow,
        { borderBottomColor: theme.border },
        pressed && styles.pressed,
      ]}>
      <View style={[styles.bankIcon, { backgroundColor: theme.backgroundElement }]}>
        <Ionicons name="business-outline" size={18} color={theme.textSecondary} />
      </View>
      <View style={styles.bankBody}>
        <Text style={[styles.bankName, { color: theme.text }]}>{account.bank_name}</Text>
        <Text style={[styles.muted, { color: theme.textSecondary }]}>
          {account.account_name} · {account.account_number}
        </Text>
      </View>
      <Ionicons
        name={selected ? 'radio-button-on' : 'radio-button-off'}
        size={22}
        color={selected ? theme.primary : theme.textSecondary}
      />
    </Pressable>
  );
}

const styles = StyleSheet.create({
  center: {
    flex: 1,
    alignItems: 'center',
    justifyContent: 'center',
    padding: Spacing.four,
    gap: Spacing.three,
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
  muted: {
    fontSize: 13,
  },
  amount: {
    fontSize: 26,
    fontWeight: '800',
  },
  methodRow: {
    flexDirection: 'row',
    gap: Spacing.two,
    marginBottom: Spacing.two,
  },
  methodButton: {
    flex: 1,
    alignItems: 'center',
    gap: Spacing.one,
    borderRadius: 16,
    borderWidth: 1,
    paddingVertical: Spacing.three,
  },
  methodLabel: {
    fontSize: 13,
    fontWeight: '700',
  },
  proofRow: {
    flexDirection: 'row',
    gap: Spacing.two,
  },
  proofButton: {
    flex: 1,
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'center',
    gap: Spacing.one,
    borderRadius: 14,
    paddingVertical: Spacing.three,
  },
  proofLabel: {
    fontSize: 13,
    fontWeight: '700',
  },
  previewWrap: {
    marginTop: Spacing.three,
  },
  preview: {
    width: '100%',
    height: 180,
    borderRadius: 12,
  },
  previewRemove: {
    position: 'absolute',
    top: 8,
    right: 8,
    width: 28,
    height: 28,
    borderRadius: 14,
    alignItems: 'center',
    justifyContent: 'center',
  },
  bankRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: Spacing.three,
    paddingVertical: Spacing.two,
    borderBottomWidth: 1,
  },
  bankIcon: {
    width: 36,
    height: 36,
    borderRadius: 10,
    alignItems: 'center',
    justifyContent: 'center',
  },
  bankBody: {
    flex: 1,
    gap: 2,
  },
  bankName: {
    fontSize: 14,
    fontWeight: '700',
  },
  errorBanner: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: Spacing.two,
    borderRadius: 12,
    padding: Spacing.three,
    marginTop: Spacing.three,
  },
  errorText: {
    flex: 1,
    fontSize: 13,
    fontWeight: '600',
  },
  warning: {
    fontSize: 13,
    lineHeight: 20,
    marginBottom: Spacing.two,
  },
  infoText: {
    fontSize: 13,
    lineHeight: 20,
  },
  state: {
    paddingVertical: Spacing.three,
  },
  pressed: {
    opacity: 0.6,
  },
});
