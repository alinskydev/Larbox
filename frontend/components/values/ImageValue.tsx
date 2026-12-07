import ImagesValue from '@/components/values/ImagesValue';
import type { ValueProps } from '@/types';
import type { Image } from '@/types/models';

export default function ImageValue({ value }: ValueProps<Image>) {
    return value && <ImagesValue value={[value]} />;
}
