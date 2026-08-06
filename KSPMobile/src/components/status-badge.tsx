import { StyleSheet, Text, View } from 'react-native';

import { useTheme } from '@/hooks/use-theme';
import { ORDER_STATUS_LABELS, PAYMENT_STATUS_LABELS } from '@/utils/format';

type StatusBadgeProps = {
  status: string;
  type?: 'order' | 'payment';
};

export function StatusBadge({ status, type = 'order' }: StatusBadgeProps) {
  const theme = useTheme();
  const label =
    type === 'payment' ? PAYMENT_STATUS_LABELS[status] ?? status : ORDER_STATUS_LABELS[status] ?? status;

  let bg: string = theme.backgroundElement;
  let fg: string = theme.textSecondary;

  if (status === 'verified' || status === 'confirmed') {
    bg = theme.successLight;
    fg = theme.success;
  } else if (status === 'rejected' || status === 'cancelled') {
    bg = theme.dangerLight;
    fg = theme.danger;
  } else if (status === 'pending') {
    bg = theme.warningLight;
    fg = theme.warning;
  }

  return (
    <View style={[styles.badge, { backgroundColor: bg }]}>
      <Text style={[styles.text, { color: fg }]}>{label}</Text>
    </View>
  );
}

const styles = StyleSheet.create({
  badge: {
    borderRadius: 20,
    paddingHorizontal: 10,
    paddingVertical: 4,
    alignSelf: 'flex-start',
  },
  text: {
    fontSize: 11,
    fontWeight: '700',
  },
});
