import DateValue from '@/components/values/DateValue';
import type { ValueProps } from '@/types';

export default function DateTimeValue({ value }: ValueProps<string>) {
    return <DateValue value={value} hasTime />;
}
