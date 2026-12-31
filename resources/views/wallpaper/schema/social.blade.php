@php
    $seoMeta = $itemSeo ?? (is_object($item ?? null) ? ($item->seo ?? null) : null);
    $title = $seoMeta?->seo_title ?? $item?->seo?->seo_title ?? config('schema.name');
    $description = $seoMeta?->seo_description ?? $item?->seo?->seo_description ?? config('schema.description');
    $url = !empty($seoMeta->link_canonical)
        ? ($seoMeta->source ? $seoMeta->source->slug_full : $seoMeta->slug_full)
        : ($seoMeta->slug_full ?? null);
    $urlFull = !empty($url) ? rtrim((string) config('app.url'), '/').'/'.ltrim((string) $url, '/') : rtrim((string) config('app.url'), '/');
    $imagePage = \App\Support\Share\ShareImage::from($item->seo ?? null, $seoMeta, $item ?? null);
    $author = $seoMeta->rating_author_name ?? ($item->seo->rating_author_name ?? null);
    $share = \App\Support\Share\ShareMeta::build([
        'title' => $title,
        'description' => $description,
        'canonical' => $urlFull,
        'image' => $imagePage,
        'type' => $ogType ?? 'website',
        'seo_type' => $seoMeta->type ?? ($item->seo->type ?? ''),
        'locale' => (($language ?? 'vi') === 'en') ? 'en_US' : 'vi_VN',
        'site_name' => config('schema.name', config('app.name')),
        'published' => !empty($seoMeta->created_at) ? date('c', strtotime($seoMeta->created_at)) : (!empty($item->seo->created_at) ? date('c', strtotime($item->seo->created_at)) : ''),
        'modified' => !empty($seoMeta->updated_at) ? date('c', strtotime($seoMeta->updated_at)) : (!empty($item->seo->updated_at) ? date('c', strtotime($item->seo->updated_at)) : ''),
        'twitter_creator' => $author,
    ]);
@endphp
@include('share.meta', ['share' => $share])
