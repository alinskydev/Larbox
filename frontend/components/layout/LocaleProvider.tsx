'use client';

import { createContext, type ReactNode, use } from 'react';
import { defaultLocale } from '@/config/app';
import type { Translate } from '@/types';

interface Locale {
    locale: string;
    __: Translate;
}

interface Props {
    locale: string;
    translations: Record<string, string>;
    children: ReactNode;
}

const LocaleContext = createContext<Locale>({ locale: defaultLocale, __: (text) => text });

export function useLocale(): Locale {
    return use(LocaleContext);
}

export default function LocaleProvider({ locale, translations, children }: Props) {
    function __(text: string): string {
        return translations[text] ?? text;
    }

    return <LocaleContext value={{ locale, __ }}>{children}</LocaleContext>;
}
