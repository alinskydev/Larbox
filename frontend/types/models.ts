import type { Image } from '@/types/image';

export interface Model {
    id: number;
    created_at: string;
    updated_at: string;
    is_deleted?: boolean;
}

export interface User extends Model {
    username: string;
    phone: string | null;
}

export interface Profile extends User {
    all_role_routes: string[] | Record<string, string>;
}

export interface Subscription extends Model {
    name: string;
    description: string | null;
    record_limits: Record<string, number>;
}

export interface Company extends Model {
    parent_id: number | null;
    subscription_id: number;
    name: string;
    logo: Image | null;
    address: string;
    parent?: Company | null;
    subscription?: Subscription | null;
    director?: User | null;
}
