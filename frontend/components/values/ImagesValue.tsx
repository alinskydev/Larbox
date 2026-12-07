import type { ValueProps } from '@/types';
import type { Image } from '@/types/models';
import { imageUrl } from '@/utils/data';

export default function ImagesValue({ value }: ValueProps<Image[]>) {
    if (!value?.length) return null;

    return (
        <div className="flex gap-1.5">
            {value.map((image, index) => (
                <img key={index} src={imageUrl(image)} alt="" className="size-9 object-contain" />
            ))}
        </div>
    );
}
