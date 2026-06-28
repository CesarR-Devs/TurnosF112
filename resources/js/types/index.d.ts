export interface User {
    id: number;
    name: string;
    username: string;
    role: 'admin' | 'developer' | 'operator' | 'doctor' | 'due' | 'tes';
    email: string | null;
    is_protected: boolean;
}

export interface Resource {
    id: number;
    type: 'vehicle' | 'tes' | 'due' | 'doctor';
    name: string;
    color_hex: string;
    full_name: string | null;
    dni: string | null;
    college_num: string | null;
    phone: string | null;
    active: boolean;
}

export interface Location { id: number; name: string; active: boolean; }
export interface Service  { id: number; name: string; active: boolean; }
export interface Tramo    { id: number; code: string; label: string; }

export interface Shift {
    id: number;
    date: string;
    day_name: string;
    location: Location | null;
    service: Service | null;
    tramo: Tramo | null;
    departure_time: string | null;
    start_time: string | null;
    end_time: string | null;
    total_minutes: number;
    extra_minutes: number;
    total_formatted: string;
    extra_formatted: string;
    vehicle: Resource | null;
    vehicle_raw: string | null;
    tes: Resource | null;
    tes_raw: string | null;
    due: Resource | null;
    due_raw: string | null;
    doctor: Resource | null;
    doctor_raw: string | null;
    billed: string | null;
    repeat_group_id: string | null;
}

export interface PageProps extends Record<string, unknown> {
    auth: { user: User };
    flash?: { success?: string; error?: string };
    errors?: Record<string, string>;
    colorRegistry: Record<number, { name: string; colorHex: string; type: string }>;
}

export interface DashboardKPIs {
    total_services: number;
    total_hours_minutes: number;
    extra_hours_minutes: number;
    active_locations: number;
    assigned_doctors: number;
    pending_billing: number;
}

export interface DoctorStat {
    resource: Resource;
    total_minutes: number;
    extra_minutes: number;
    service_count: number;
}

export interface BarStat { name: string; count: number; color?: string; }
export interface TimelinePoint { date: string; count: number; }
export interface ImportResult {
    imported: number;
    skipped: number;
    total: number;
    errors: string[];
    warnings: string[];
}
