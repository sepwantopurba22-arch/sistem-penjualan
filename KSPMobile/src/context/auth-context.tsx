import axios from 'axios';
import {
  createContext,
  useCallback,
  useContext,
  useEffect,
  useMemo,
  useState,
  type ReactNode,
} from 'react';

import { apiClient, setAuthToken, setUnauthorizedHandler } from '@/services/api-client';
import { clearSession, loadSession, saveSession } from '@/services/auth-storage';
import { API_ENDPOINTS } from '@/constants/api';
import type { ApiResponse, ApiUser, LoginResponse } from '@/types/api';

type AuthContextValue = {
  user: ApiUser | null;
  isLoading: boolean;
  signIn: (identifier: string, password: string) => Promise<void>;
  signOut: () => Promise<void>;
};

const AuthContext = createContext<AuthContextValue | undefined>(undefined);

export function AuthProvider({ children }: { children: ReactNode }) {
  const [user, setUser] = useState<ApiUser | null>(null);
  const [isLoading, setIsLoading] = useState(true);

  useEffect(() => {
    let mounted = true;

    (async () => {
      try {
        const session = await loadSession();
        if (mounted && session) {
          if (session.user.role === 'customer') {
            setAuthToken(session.token);
            setUser(session.user);
          } else {
            await clearSession();
          }
        }
      } finally {
        if (mounted) {
          setIsLoading(false);
        }
      }
    })();

    setUnauthorizedHandler(() => {
      clearSession().finally(() => setUser(null));
    });

    return () => {
      mounted = false;
      setUnauthorizedHandler(null);
    };
  }, []);

  const signIn = useCallback(async (identifier: string, password: string) => {
    let token: string;
    try {
      const { data } = await apiClient.post<LoginResponse>(API_ENDPOINTS.login, {
        email: identifier,
        username: identifier,
        password,
        device_name: 'ksp-mobile',
      });

      if (!data.success || !data.data?.token) {
        throw new Error(data.message || 'Gagal masuk.');
      }
      token = data.data.token;
    } catch (error) {
      if (axios.isAxiosError(error)) {
        const serverMessage = error.response?.data?.message;
        if (serverMessage && typeof serverMessage === 'string' && !error.response?.data?.errors) {
          throw new Error(serverMessage);
        }
      }
      throw error;
    }

    setAuthToken(token);

    const { data: userData } = await apiClient.get<ApiResponse<{ user: ApiUser }>>(
      API_ENDPOINTS.user,
    );
    const fetchedUser = userData.data?.user;

    if (!fetchedUser) {
      throw new Error('Gagal memuat data akun. Silakan coba lagi.');
    }

    if (fetchedUser.role !== 'customer') {
      setAuthToken(null);
      throw new Error(
        'Aplikasi ini khusus untuk akun pelanggan (customer). Silakan masuk dengan akun pelanggan.',
      );
    }

    await saveSession(token, fetchedUser);
    setUser(fetchedUser);
  }, []);

  const signOut = useCallback(async () => {
    try {
      await apiClient.post(API_ENDPOINTS.logout);
    } catch {
      // Abaikan error jaringan saat logout; sesi lokal tetap dibersihkan.
    } finally {
      setAuthToken(null);
      await clearSession();
      setUser(null);
    }
  }, []);

  const value = useMemo(
    () => ({ user, isLoading, signIn, signOut }),
    [user, isLoading, signIn, signOut],
  );

  return <AuthContext.Provider value={value}>{children}</AuthContext.Provider>;
}

export function useAuth(): AuthContextValue {
  const context = useContext(AuthContext);
  if (!context) {
    throw new Error('useAuth harus dipakai di dalam AuthProvider.');
  }
  return context;
}
