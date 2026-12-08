'use client';

import { useState, useTransition } from 'react';
import { useToast } from '@/components/layout/ToastProvider';
import type { ApiError, ApiResponse } from '@/types/response';

export function useRequest() {
    const toast = useToast();
    const [errors, setErrors] = useState<ApiError['errors']>({});
    const [isPending, startTransition] = useTransition();

    function send(request: () => Promise<ApiResponse>, onSuccess: () => void): void {
        startTransition(async () => {
            try {
                const { ok, data } = await request();

                if (ok) {
                    setErrors({});
                    onSuccess();
                } else {
                    showError(data);
                }
            } catch {
                toast('Нет связи с сервером', 'error');
            }
        });
    }

    function showError({ message, errors }: ApiError): void {
        setErrors(errors);

        if (!errors) {
            toast(message, 'error');
            return;
        }

        for (const [field, [text]] of Object.entries(errors)) {
            const hasField = document.getElementById(field) !== null;
            if (!hasField) toast(text, 'error');
        }
    }

    return { errors, isPending, send };
}
