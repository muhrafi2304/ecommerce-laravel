<title>{{ $seoTitle ?? 'SneakerID' }}</title>
<meta name="description" content="{{ $seoDescription ?? 'Premium sneakers' }}">
<meta property="og:title" content="{{ $seoTitle ?? 'SneakerID' }}">
<meta property="og:description" content="{{ $seoDescription ?? 'Premium sneakers' }}">
<meta property="og:type" content="website">
@if(isset($ogImage))
<meta property="og:image" content="{{ $ogImage }}">
@endif
