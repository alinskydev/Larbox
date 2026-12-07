interface ImageSize {
    raw: string;
    webp: string;
}

export type Image = string | { original: ImageSize; scaleDown_100?: ImageSize };

export interface Model {
    id: number;
    created_at: string;
    updated_at: string;
    is_deleted?: boolean;
}

export interface RecordOption {
    id: number;
    name: string;
}

export interface System {
    enums: Record<string, Record<string, Record<string, string>>>;
    translations: {
        fields: Record<string, string>;
    };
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
