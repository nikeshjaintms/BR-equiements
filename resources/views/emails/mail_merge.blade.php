<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body style="margin:0; padding:0; background-color:#f4f6f9; font-family: Arial, Helvetica, sans-serif; color:#333333;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#f4f6f9; padding:24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellspacing="0" cellpadding="0" style="max-width:600px; width:100%; background-color:#ffffff; border-radius:8px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,0.06);">
                    <!-- Header -->
                    <tr>
                        <td style="background-color:#b91c1c; padding:20px 28px; text-align:left;">
                            <h2 style="margin:0; color:#ffffff; font-size:20px; font-weight:600;">BR Equipments</h2>
                        </td>
                    </tr>
                    <!-- Body -->
                    <tr>
                        <td style="padding:28px; font-size:15px; line-height:1.6; color:#333333;">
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
                                    <div style="{{ $loop->first ? 'margin-bottom:20px;' : 'margin-top:20px;' }} text-align:center;">
                                        <img src="{{ $resolvedImageSrc }}" alt="Email Image" style="max-width:100%; max-height:260px; width:auto; height:auto; object-fit:contain; border-radius:6px; display:inline-block;">
                                    </div>
                                @elseif($block === 'body')
                                    <div>{!! $body !!}</div>
                                @endif
                            @endforeach
                        </td>
                    </tr>
                    <!-- Footer -->
                    <tr>
                        <td style="background-color:#f8fafc; padding:16px 28px; text-align:center; font-size:12px; color:#64748b; border-top:1px solid #e2e8f0;">
                            &copy; {{ date('Y') }} BR Equipments. All rights reserved.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
