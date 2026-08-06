/**
 * Palet warna yang digunakan di seluruh aplikasi.
 * Mendukung mode terang (light) dan gelap (dark).
 */

import '@/global.css';

import { Platform } from 'react-native';

export const Colors = {
  light: {
    text: '#0F172A',
    background: '#F4F6FB',
    card: '#FFFFFF',
    backgroundElement: '#EEF1F7',
    backgroundSelected: '#E2E8F0',
    textSecondary: '#64748B',
    border: '#E2E8F0',
    primary: '#2563EB',
    primaryDark: '#1D4ED8',
    primaryLight: '#EFF6FF',
    success: '#16A34A',
    successLight: '#DCFCE7',
    danger: '#DC2626',
    dangerLight: '#FEE2E2',
    warning: '#D97706',
    warningLight: '#FEF3C7',
    overlay: 'rgba(15, 23, 42, 0.5)',
  },
  dark: {
    text: '#F8FAFC',
    background: '#0B1220',
    card: '#131C2E',
    backgroundElement: '#1B2740',
    backgroundSelected: '#243450',
    textSecondary: '#94A3B8',
    border: '#1F2B45',
    primary: '#3B82F6',
    primaryDark: '#2563EB',
    primaryLight: '#172554',
    success: '#22C55E',
    successLight: '#14532D',
    danger: '#EF4444',
    dangerLight: '#7F1D1D',
    warning: '#F59E0B',
    warningLight: '#78350F',
    overlay: 'rgba(0, 0, 0, 0.6)',
  },
} as const;

export type ThemeColor = keyof typeof Colors.light & keyof typeof Colors.dark;

export const Fonts = Platform.select({
  ios: {
    /** iOS `UIFontDescriptorSystemDesignDefault` */
    sans: 'system-ui',
    /** iOS `UIFontDescriptorSystemDesignSerif` */
    serif: 'ui-serif',
    /** iOS `UIFontDescriptorSystemDesignRounded` */
    rounded: 'ui-rounded',
    /** iOS `UIFontDescriptorSystemDesignMonospaced` */
    mono: 'ui-monospace',
  },
  default: {
    sans: 'normal',
    serif: 'serif',
    rounded: 'normal',
    mono: 'monospace',
  },
  web: {
    sans: 'var(--font-display)',
    serif: 'var(--font-serif)',
    rounded: 'var(--font-rounded)',
    mono: 'var(--font-mono)',
  },
});

export const Spacing = {
  half: 2,
  one: 4,
  two: 8,
  three: 16,
  four: 24,
  five: 32,
  six: 64,
} as const;

export const BottomTabInset = Platform.select({ ios: 50, android: 80 }) ?? 0;
export const MaxContentWidth = 800;
