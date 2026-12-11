<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
@php
    $resolvedImageSrc = $imageSrc ?? null;
    if (empty($resolvedImageSrc) && !empty($imagePath) && file_exists($imagePath)) {
        if (isset($message) && method_exists($message, 'embed')) {
            $resolvedImageSrc = $message->embed($imagePath);
        } else {
            $resolvedImageSrc = asset('mail_merge_images/' . basename($imagePath));
        }
    }
    $blockOrder = ($contentOrder ?? 'details_first') === 'image_first'
        ? ['image', 'body']
        : ['body', 'image'];
@endphp
@foreach($blockOrder as $block)
    @if($block === 'image' && !empty($resolvedImageSrc))
        <img src="{{ $resolvedImageSrc }}" alt="Email Image" style="width:100%; max-width:600px; height:auto; display:block;">
    @elseif($block === 'body')
        <p>{!! $body !!}</p>
    @endif
@endforeach
</body>
</html>
