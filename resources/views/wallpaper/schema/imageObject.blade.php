@php
    $images = [];
    $lang = $language ?? 'vi';
    foreach (($data ?? []) as $row) {
        $seo = $row->seo ?? null;
        $type = $seo->type ?? '';
        $name = $seo->seo_title ?? $seo->title ?? '';
        $description = $seo->seo_description ?? '';
        foreach (($row->seos ?? []) as $rel) {
            if (($rel->infoSeo->language ?? null) === $lang) {
                $name = $rel->infoSeo->seo_title ?? $name;
                $description = $rel->infoSeo->seo_description ?? $description;
                break;
            }
        }
        if ($type === 'product_info') {
            foreach (($row->prices ?? []) as $price) {
                foreach (($price->wallpapers ?? []) as $wallpaper) {
                    $file = $wallpaper->infoWallpaper->file_cloud_wallpaper ?? '';
                    if ($file === '') {
                        continue;
                    }
                    $images[] = [
                        '@type' => 'ImageObject',
                        'contentUrl' => \App\Helpers\Image::getUrlImageCloud($file),
                        'name' => $name,
                        'description' => $description,
                    ];
                }
            }
        } elseif ($type === 'free_wallpaper_info' && ! empty($row->file_cloud)) {
            $images[] = [
                '@type' => 'ImageObject',
                'contentUrl' => \App\Helpers\Image::getUrlImageCloud($row->file_cloud),
                'name' => $name,
                'description' => $description,
            ];
        }
    }
@endphp
@if($images !== [])
{!! \App\Support\Schema\JsonLd::script([
    '@@context' => 'https://schema.org',
    '@graph' => $images,
]) !!}
@endif
