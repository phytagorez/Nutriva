export type DataQuality = 'valid' | 'invalid' | 'stale' | 'missing';
export type MetricKey = 'ph' | 'tds' | 'level';
export type SensorSummary = {
    key: MetricKey | 'temperature';
    label: string;
    unit: string;
    value: number | null;
    quality: DataQuality;
    measuredAt: string | null;
    ageSeconds: number | null;
    tdsFactor: number | null;
};
export type TrendPoint = { timestamp: number; value: number | null };
export type DashboardOverview = {
    generatedAt: string;
    site: { name: string; timezone: string; hasLocation: boolean } | null;
    device: {
        id: number;
        name: string;
        code: string;
        online: boolean;
        lastSeenAt: string | null;
        mode: 'auto' | 'manual' | null;
        measuredAt: string | null;
        receivedAt: string | null;
    } | null;
    sensors: SensorSummary[];
    actuators: {
        key: string;
        label: string;
        state: 'on' | 'off' | 'unknown';
    }[];
    trend: {
        range: '24h' | '7d';
        metric: MetricKey;
        unit: string;
        points: TrendPoint[];
    };
    alerts: {
        activeCount: number;
        items: {
            id: number;
            message: string;
            severity: string;
            occurredAt: string;
        }[];
    };
    activity: {
        id: number;
        actuator: string;
        state: string;
        source: string;
        occurredAt: string;
    }[];
    weather: {
        condition: string;
        temperature: number | null;
        humidity: number | null;
        windSpeed: number | null;
        startsAt: string;
        endsAt: string;
        producedAt: string | null;
        fetchedAt: string;
        stale: boolean;
        syncFailed: boolean;
        upcoming: boolean;
    } | null;
};
