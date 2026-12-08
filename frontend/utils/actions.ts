'use server';

import { revalidatePath } from 'next/cache';
import { cookies, headers } from 'next/headers';
import { redirect } from 'next/navigation';
import type { ApiResponse, Paginated } from '@/types/response';
import { request } from '@/utils/api';
import { type Params, toApiQuery } from '@/utils/data';

export interface RecordOption {
    id: number;
    name: string;
}

export async function sendRequest(method: string, url: string, data = new FormData()): Promise<ApiResponse> {
    const body = new FormData();
    body.append('_method', method);

    for (const [name, value] of data) {
        const isEmptyFile = value instanceof File && value.size === 0;
        const isEmptyPassword = name.endsWith('password') && value === '';

        if (isEmptyFile || isEmptyPassword) continue;

        body.append(name.replace(/\.(\w+)/g, '[$1]'), value);
    }

    const response = await request<unknown>('POST', url, body);

    if (response.ok || response.status === 401) revalidatePath('/', 'layout');

    return response;
}

export async function searchRecords(url: string, params: Params, search = ''): Promise<RecordOption[]> {
    const nameField = url.startsWith('common/record') ? 'value' : 'name';
    const query = toApiQuery({ ...params, [`filter.${nameField}`]: search });

    const { ok, data } = await request<Paginated<{ id: number; name: string; value: string }>>('GET', `${url}?${query}`);

    return ok ? data.data.map((record) => ({ id: record.id, name: record[nameField] })) : [];
}

export async function saveToken(token: string): Promise<void> {
    const isSecure = (await headers()).get('x-forwarded-proto') === 'https';

    (await cookies()).set('token', token, {
        httpOnly: true,
        sameSite: 'lax',
        secure: isSecure,
        maxAge: 60 * 60 * 24 * 3,
    });
}

export async function logout(): Promise<void> {
    await request('POST', 'common/auth/logout').catch(() => null);
    (await cookies()).delete('token');

    redirect('/common/auth/login');
}

export async function setLocale(locale: string): Promise<void> {
    (await cookies()).set('locale', locale, { maxAge: 60 * 60 * 24 * 365 });
}
