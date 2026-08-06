import { Ionicons } from '@expo/vector-icons';
import { StyleSheet, View } from 'react-native';

import { ThemedText } from '@/components/themed-text';
import { Button } from '@/components/ui/button';
import { useTheme } from '@/hooks/use-theme';

type ErrorStateProps = {
  message: string;
  onRetry?: () => void;
};

export function ErrorState({ message, onRetry }: ErrorStateProps) {
  const theme = useTheme();

  return (
    <View style={styles.container}>
      <Ionicons name="cloud-offline-outline" size={48} color={theme.textSecondary} />
      <ThemedText type="smallBold" style={styles.message}>
        {message}
      </ThemedText>
      {onRetry ? (
        <Button title="Coba Lagi" variant="outline" size="md" onPress={onRetry} />
      ) : null}
    </View>
  );
}

const styles = StyleSheet.create({
  container: {
    alignItems: 'center',
    gap: 12,
    paddingVertical: 24,
  },
  message: {
    textAlign: 'center',
  },
});
