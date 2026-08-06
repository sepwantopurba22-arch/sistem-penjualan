import {
  ActivityIndicator,
  Pressable,
  StyleSheet,
  Text,
  type StyleProp,
  type ViewStyle,
} from 'react-native';

import { useTheme } from '@/hooks/use-theme';

type ButtonProps = {
  title: string;
  onPress?: () => void;
  loading?: boolean;
  disabled?: boolean;
  variant?: 'primary' | 'outline' | 'ghost' | 'danger';
  size?: 'md' | 'lg';
  style?: StyleProp<ViewStyle>;
};

export function Button({
  title,
  onPress,
  loading,
  disabled,
  variant = 'primary',
  size = 'lg',
  style,
}: ButtonProps) {
  const theme = useTheme();

  const isPrimary = variant === 'primary';
  const isDanger = variant === 'danger';

  const backgroundColor = isDanger ? theme.danger : isPrimary ? theme.primary : 'transparent';
  const borderColor = variant === 'outline' ? theme.border : 'transparent';
  const textColor =
    isPrimary || isDanger ? '#FFFFFF' : variant === 'outline' ? theme.text : theme.primary;

  return (
    <Pressable
      onPress={onPress}
      disabled={disabled || loading}
      style={({ pressed }) => [
        styles.base,
        size === 'lg' && styles.large,
        size === 'md' && styles.medium,
        { backgroundColor, borderColor },
        (pressed || disabled) && styles.muted,
        style,
      ]}>
      {loading ? (
        <ActivityIndicator color={textColor} />
      ) : (
        <Text style={[styles.label, { color: textColor }]}>{title}</Text>
      )}
    </Pressable>
  );
}

const styles = StyleSheet.create({
  base: {
    borderRadius: 14,
    alignItems: 'center',
    justifyContent: 'center',
    borderWidth: 1,
    flexDirection: 'row',
    paddingHorizontal: 16,
  },
  large: {
    height: 52,
  },
  medium: {
    height: 44,
    paddingHorizontal: 20,
  },
  label: {
    fontSize: 16,
    fontWeight: '700',
  },
  muted: {
    opacity: 0.6,
  },
});
