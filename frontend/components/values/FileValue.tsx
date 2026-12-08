import LinkValue from '@/components/values/LinkValue';
import type { ValueProps } from '@/types/props';
import { fileName } from '@/utils/data';

export default function FileValue({ value }: ValueProps<string>) {
    return value && <LinkValue value={fileName(value)} href={value} target="_blank" />;
}
