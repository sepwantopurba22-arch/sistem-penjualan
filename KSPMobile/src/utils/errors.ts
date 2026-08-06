import axios from 'axios';

/**
 * Menghasilkan pesan error yang ramah pengguna dari berbagai sumber error,
 * termasuk format error dari API Laravel.
 */
export function getErrorMessage(error: unknown): string {
  if (axios.isAxiosError(error)) {
    const data = error.response?.data as
      | { message?: string; errors?: Record<string, string[]> }
      | undefined;

    if (data?.errors) {
      const firstMessage = Object.values(data.errors).flat().find(Boolean);
      if (firstMessage) {
        return firstMessage;
      }
    }

    if (data?.message) {
      return data.message;
    }

    if (error.code === 'ECONNABORTED') {
      return 'Permintaan waktu habis. Silakan coba lagi.';
    }

    if (!error.response) {
      return 'Tidak dapat terhubung ke server. Periksa koneksi internet Anda.';
    }

    if (error.response.status === 401) {
      return 'Sesi Anda telah berakhir. Silakan masuk kembali.';
    }

    return `Terjadi kesalahan (${error.response.status}). Silakan coba lagi.`;
  }

  if (error instanceof Error && error.message) {
    return error.message;
  }

  return 'Terjadi kesalahan. Silakan coba lagi.';
}
