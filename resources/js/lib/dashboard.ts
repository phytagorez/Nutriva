export function formatReading(
    value: number | null,
    maximumFractionDigits = 1,
): string {
    return value === null
        ? '—'
        : new Intl.NumberFormat('id-ID', { maximumFractionDigits }).format(
              value,
          );
}

export function formatDashboardTime(
    value: string | null,
    timezone: string,
    withDate = false,
): string {
    if (!value) return 'Belum ada pembacaan';
    return new Intl.DateTimeFormat('id-ID', {
        timeZone: timezone,
        hour: '2-digit',
        minute: '2-digit',
        ...(withDate ? ({ day: 'numeric', month: 'short' } as const) : {}),
    }).format(new Date(value));
}

export function formatDataAge(seconds: number | null): string {
    if (seconds === null) return 'Belum ada pembacaan';
    if (seconds < 60) return `${seconds} detik lalu`;
    if (seconds < 3600) return `${Math.floor(seconds / 60)} menit lalu`;
    if (seconds < 86400) return `${Math.floor(seconds / 3600)} jam lalu`;
    return `${Math.floor(seconds / 86400)} hari lalu`;
}
