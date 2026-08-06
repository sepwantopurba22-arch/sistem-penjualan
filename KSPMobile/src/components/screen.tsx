import type { PropsWithChildren, ReactElement } from 'react';
import {
  RefreshControlProps,
  ScrollView,
  StyleSheet,
  View,
  type StyleProp,
  type ViewStyle,
} from 'react-native';
import { SafeAreaView } from 'react-native-safe-area-context';

import { Spacing } from '@/constants/theme';
import { useTheme } from '@/hooks/use-theme';

type ScreenProps = PropsWithChildren<{
  /** Gunakan ScrollView bila konten lebih panjang dari layar. */
  scroll?: boolean;
  /** Nonaktifkan padding default untuk konten full-width. */
  padded?: boolean;
  refreshControl?: ReactElement<RefreshControlProps>;
  style?: StyleProp<ViewStyle>;
  contentContainerStyle?: StyleProp<ViewStyle>;
}>;

export function Screen({
  children,
  scroll = false,
  padded = true,
  refreshControl,
  style,
  contentContainerStyle,
}: ScreenProps) {
  const theme = useTheme();

  const paddingStyle = padded ? styles.padded : undefined;

  if (scroll) {
    return (
      <SafeAreaView style={[styles.screen, { backgroundColor: theme.background }, style]}>
        <ScrollView
          contentContainerStyle={[paddingStyle, contentContainerStyle]}
          showsVerticalScrollIndicator={false}
          refreshControl={refreshControl}>
          {children}
        </ScrollView>
      </SafeAreaView>
    );
  }

  return (
    <SafeAreaView style={[styles.screen, { backgroundColor: theme.background }, style]}>
      <View style={[styles.flex, paddingStyle, contentContainerStyle]}>{children}</View>
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({
  screen: {
    flex: 1,
  },
  flex: {
    flex: 1,
  },
  padded: {
    paddingHorizontal: Spacing.four,
    paddingVertical: Spacing.three,
  },
});
