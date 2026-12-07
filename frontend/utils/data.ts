import type { Params } from '@/types';
import type { Image } from '@/types/models';

type Data = Record<string, unknown> | null | undefined;

export function dataGet(data: unknown, path: string): unknown {
    return (data as Data)?.[path] ?? path.split('.').reduce((value, key) => (value as Data)?.[key], data);
}

export function toArray<T>(value: T | T[] | null | undefined): T[] {
    if (value === null || value === undefined) return [];

    return Array.isArray(value) ? value : [value];
}

export function toQuery(params: Params): string {
    const query = new URLSearchParams();

    for (const [name, values] of Object.entries(params)) {
        for (const value of toArray(values)) {
            if (value !== '') query.append(name, value);
        }
    }

    return query.toString();
}

export function toApiQuery(params: Params): string {
    const apiParams: Params = {};

    for (const [name, value] of Object.entries(params)) {
        const apiName = name.replace(/\.(\d+)$/, '[$1]').replace(/^filter\.([^[]+)/, 'filter[$1]');
        apiParams[apiName] = value;
    }

    return toQuery(apiParams);
}

export function imageUrl(image: Image): string {
    if (typeof image === 'string') return image;

    return (image.scaleDown_100 ?? image.original).webp;
}

export function fileName(url: string): string {
    return decodeURIComponent(url.slice(url.lastIndexOf('/') + 1));
}
