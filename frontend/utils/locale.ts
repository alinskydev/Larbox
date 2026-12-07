import { cookies } from 'next/headers';
import { defaultLocale, languages } from '@/config/app';
import en from '@/lang/en.json';
import uz from '@/lang/uz.json';
import type { Translate } from '@/types';
import { getSystem } from '@/utils/system';

const translations: Record<string, Record<string, string>> = { en, uz };

export async function getLocale(): Promise<string> {
    const locale = (await cookies()).get('locale')?.value ?? defaultLocale;

    return Object.hasOwn(languages, locale) ? locale : defaultLocale;
}

export async function getTranslations(): Promise<Record<string, string>> {
    const locale = await getLocale();
    const isGuest = !(await cookies()).has('token');
    const system = isGuest ? null : await getSystem().catch(() => null);

    return { ...translations[locale], ...system?.translations.fields };
}

export async function getTranslator(): Promise<Translate> {
    const translations = await getTranslations();

    return (text) => translations[text] ?? text;
}
