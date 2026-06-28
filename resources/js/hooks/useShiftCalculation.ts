import { useMemo } from 'react';

function parseTime(t: string): number | null {
    if (!t) return null;
    const parts = t.split(':');
    if (parts.length < 2) return null;
    const h = parseInt(parts[0], 10);
    const m = parseInt(parts[1], 10);
    if (isNaN(h) || isNaN(m)) return null;
    return h * 60 + m;
}

export function useShiftCalculation(startTime: string, endTime: string) {
    return useMemo(() => {
        const start = parseTime(startTime);
        const end   = parseTime(endTime);
        if (start === null || end === null) {
            return { totalMinutes: 0, extraMinutes: 0, totalFormatted: '—', extraFormatted: '—' };
        }
        let diff = end - start;
        if (diff < 0) diff += 1440; // midnight crossover
        const extra = diff > 240 ? diff - 240 : 0;
        const fmt = (m: number) => {
            if (m === 0) return '—';
            const h = Math.floor(m / 60);
            const min = m % 60;
            return min > 0 ? `${h}h ${min}m` : `${h}h`;
        };
        return {
            totalMinutes: diff,
            extraMinutes: extra,
            totalFormatted: fmt(diff),
            extraFormatted: fmt(extra),
        };
    }, [startTime, endTime]);
}
