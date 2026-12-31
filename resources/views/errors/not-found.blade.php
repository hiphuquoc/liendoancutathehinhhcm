<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,follow">
    @php
        $shareBrand = config('schema.name', config('app.name'));
        $share = \App\Support\Share\ShareMeta::build([
            'title' => 'Không tìm thấy trang | '.$shareBrand,
            'description' => 'Đường dẫn này không còn hoặc chưa từng tồn tại trên '.$shareBrand.'.',
            'canonical' => url()->current(),
            'image' => '',
            'type' => 'website',
            'locale' => 'vi_VN',
            'site_name' => $shareBrand,
        ]);
    @endphp
    @include('share.meta', ['share' => $share])
    <style>
        body { margin: 0; font-family: Arial, sans-serif; background: #f4f7fb; color: #10233f; }
        main { max-width: 640px; margin: 12vh auto; padding: 32px 24px; background: #fff; border-radius: 16px; box-shadow: 0 10px 30px rgba(16, 35, 63, .08); }
        h1 { margin: 0 0 12px; font-size: 28px; }
        p { line-height: 1.6; }
        a { color: #0b4ea2; }
    </style>
</head>
<body>
    <main>
        <h1>Không tìm thấy trang</h1>
        <p>Đường dẫn này không còn hoặc chưa từng tồn tại trên {{ $shareBrand }}.</p>
        <p><a href="/">Về trang chủ</a></p>
    </main>
</body>
</html>
