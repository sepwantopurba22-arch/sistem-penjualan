import type { Href } from 'expo-router';

/**
 * Halaman utama (index route) yang berada di dalam grup `(tabs)`.
 *
 * Generator typed-routes di expo-router SDK 54 tidak memunculkan `/`
 * untuk index route di dalam grup (hanya `/index` dan `/(tabs)/index`),
 * sehingga diperlukan cast agar kompilasi TypeScript lolos.
 *
 * Secara runtime, `/` adalah URL yang benar untuk index route.
 */
export const HOME_ROUTE = '/' as Href;
