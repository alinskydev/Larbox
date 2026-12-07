import { cache } from 'react';
import type { System } from '@/types/models';
import { get } from '@/utils/api';

export const getSystem = cache(() => get<System>('common/system'));
