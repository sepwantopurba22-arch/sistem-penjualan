import { Ionicons } from '@expo/vector-icons';
import { useRouter } from 'expo-router';
import { StatusBar } from 'expo-status-bar';
import { useState } from 'react';
import { Pressable, StyleSheet, Text, View } from 'react-native';

import { Avatar } from '@/components/avatar';
import { Screen } from '@/components/screen';
import { Button } from '@/components/ui/button';
import { Card } from '@/components/ui/card';
import { APP_INFO } from '@/constants/api';
import { Spacing } from '@/constants/theme';
import { useAuth } from '@/context/auth-context';
import { useTheme } from '@/hooks/use-theme';
import { ROLE_LABELS } from '@/utils/format';

export default function ProfileScreen() {
  const router = useRouter();
  const theme = useTheme();
  const { user, signOut } = useAuth();
  const [signingOut, setSigningOut] = useState(false);

  const handleLogout = async () => {
    setSigningOut(true);
    try {
      await signOut();
    } finally {
      setSigningOut(false);
    }
  };

  const roleLabel = user ? ROLE_LABELS[user.role] ?? user.role : '';

  return (
    <Screen scroll>
      <StatusBar style="dark" />

      <Card style={styles.headerCard}>
        <Avatar name={user?.name ?? ''} size={76} />
        <Text style={[styles.name, { color: theme.text }]}>{user?.name ?? 'Pengguna'}</Text>
        {user?.username ? (
          <Text style={[styles.username, { color: theme.textSecondary }]}>@{user.username}</Text>
        ) : null}
        <View style={[styles.roleBadge, { backgroundColor: theme.primaryLight }]}>
          <Text style={[styles.roleText, { color: theme.primary }]}>{roleLabel}</Text>
        </View>
      </Card>

      <Text style={[styles.sectionLabel, { color: theme.textSecondary }]}>AKUN</Text>
      <Card style={styles.infoCard}>
        <InfoRow icon="mail-outline" label="Email" value={user?.email ?? '-'} />
        <View style={[styles.divider, { backgroundColor: theme.border }]} />
        <InfoRow icon="storefront-outline" label="Toko" value={user?.store_name ?? '-'} />
        <View style={[styles.divider, { backgroundColor: theme.border }]} />
        <InfoRow icon="id-card-outline" label="Kode User" value={user?.user_code ?? '-'} />
      </Card>

      <Text style={[styles.sectionLabel, { color: theme.textSecondary }]}>LAINNYA</Text>
      <Card style={styles.infoCard}>
        <MenuItem
          icon="receipt-outline"
          label="Pesanan Saya"
          onPress={() => router.push('/pesanan')}
        />
        <View style={[styles.divider, { backgroundColor: theme.border }]} />
        <MenuItem
          icon="cart-outline"
          label="Keranjang Belanja"
          onPress={() => router.push('/cart')}
        />
        <View style={[styles.divider, { backgroundColor: theme.border }]} />
        <MenuItem
          icon="cube-outline"
          label="Belanja Produk"
          onPress={() => router.push('/produk')}
        />
        <View style={[styles.divider, { backgroundColor: theme.border }]} />
        <MenuItem
          icon="globe-outline"
          label="Buka Toko Online"
          onPress={() => router.push('/webview')}
        />
      </Card>

      <Button title="Keluar" variant="danger" onPress={handleLogout} loading={signingOut} />

      <Text style={[styles.version, { color: theme.textSecondary }]}>
        {APP_INFO.name} v{APP_INFO.version}
      </Text>
    </Screen>
  );
}

type InfoRowProps = {
  icon: keyof typeof Ionicons.glyphMap;
  label: string;
  value: string;
};

function InfoRow({ icon, label, value }: InfoRowProps) {
  const theme = useTheme();

  return (
    <View style={styles.infoRow}>
      <View style={[styles.infoIcon, { backgroundColor: theme.backgroundElement }]}>
        <Ionicons name={icon} size={18} color={theme.textSecondary} />
      </View>
      <Text style={[styles.infoLabel, { color: theme.textSecondary }]}>{label}</Text>
      <Text style={[styles.infoValue, { color: theme.text }]} numberOfLines={1}>
        {value}
      </Text>
    </View>
  );
}

type MenuItemProps = {
  icon: keyof typeof Ionicons.glyphMap;
  label: string;
  onPress: () => void;
};

function MenuItem({ icon, label, onPress }: MenuItemProps) {
  const theme = useTheme();

  return (
    <Pressable
      onPress={onPress}
      style={({ pressed }) => [styles.menuItem, pressed && styles.pressed]}>
      <View style={[styles.menuIcon, { backgroundColor: theme.primaryLight }]}>
        <Ionicons name={icon} size={18} color={theme.primary} />
      </View>
      <Text style={[styles.menuLabel, { color: theme.text }]}>{label}</Text>
      <Ionicons name="chevron-forward" size={18} color={theme.textSecondary} />
    </Pressable>
  );
}

const styles = StyleSheet.create({
  headerCard: {
    alignItems: 'center',
    gap: Spacing.two,
    paddingVertical: Spacing.four,
  },
  name: {
    fontSize: 22,
    fontWeight: '800',
  },
  username: {
    fontSize: 14,
  },
  roleBadge: {
    borderRadius: 20,
    paddingHorizontal: Spacing.three,
    paddingVertical: Spacing.one,
  },
  roleText: {
    fontSize: 12,
    fontWeight: '700',
  },
  sectionLabel: {
    fontSize: 12,
    fontWeight: '700',
    letterSpacing: 1,
    marginTop: Spacing.four,
    marginBottom: Spacing.two,
    marginLeft: Spacing.one,
  },
  infoCard: {
    gap: Spacing.two,
  },
  infoRow: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: Spacing.three,
  },
  infoIcon: {
    width: 34,
    height: 34,
    borderRadius: 10,
    alignItems: 'center',
    justifyContent: 'center',
  },
  infoLabel: {
    fontSize: 14,
    flex: 1,
  },
  infoValue: {
    fontSize: 14,
    fontWeight: '600',
    flexShrink: 1,
  },
  menuItem: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: Spacing.three,
    paddingVertical: Spacing.two,
  },
  menuIcon: {
    width: 34,
    height: 34,
    borderRadius: 10,
    alignItems: 'center',
    justifyContent: 'center',
  },
  menuLabel: {
    flex: 1,
    fontSize: 15,
    fontWeight: '600',
  },
  divider: {
    height: 1,
  },
  version: {
    textAlign: 'center',
    fontSize: 12,
    marginTop: Spacing.four,
    marginBottom: Spacing.three,
  },
  pressed: {
    opacity: 0.7,
  },
});
