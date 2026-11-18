<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $siteName }} 通知</title>
</head>
<body style="margin:0;padding:0;background-color:#f5f5f5;font-family:Arial,'PingFang SC','Microsoft YaHei',sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f5f5f5;padding:30px 0;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background-color:#ffffff;border-radius:8px;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,0.06);">
                    {{-- 头部 --}}
                    <tr>
                        <td style="background:linear-gradient(135deg,#2563eb,#1d4ed8);padding:28px 32px;text-align:center;">
                            <div style="color:#ffffff;font-size:22px;font-weight:700;letter-spacing:1px;">{{ $siteName }}</div>
                        </td>
                    </tr>

                    {{-- 问候语 --}}
                    <tr>
                        <td style="padding:24px 32px 8px;color:#333333;font-size:15px;line-height:1.8;">
                            {{ $userName }}，您好！
                        </td>
                    </tr>

                    {{-- 标题 --}}
                    <tr>
                        <td style="padding:8px 32px 16px;">
                            <div style="color:#1a1a1a;font-size:18px;font-weight:600;line-height:1.6;">{{ $title }}</div>
                        </td>
                    </tr>

                    {{-- 内容 --}}
                    <tr>
                        <td style="padding:0 32px 24px;color:#555555;font-size:15px;line-height:1.8;">
                            {{ $content }}
                        </td>
                    </tr>

                    {{-- 链接按钮 --}}
                    @if($link)
                    <tr>
                        <td style="padding:0 32px 28px;text-align:center;">
                            <a href="{{ $link }}" target="_blank" style="display:inline-block;background-color:#2563eb;color:#ffffff;padding:12px 32px;border-radius:6px;text-decoration:none;font-size:15px;font-weight:500;">
                                查看详情
                            </a>
                        </td>
                    </tr>
                    @endif

                    {{-- 分割线 --}}
                    <tr>
                        <td style="padding:0 32px;">
                            <hr style="border:none;border-top:1px solid #eeeeee;">
                        </td>
                    </tr>

                    {{-- 底部 --}}
                    <tr>
                        <td style="padding:18px 32px 24px;color:#999999;font-size:12px;line-height:1.8;">
                            <p style="margin:0;">此为系统自动发送的通知邮件，请勿直接回复。</p>
                            <p style="margin:4px 0 0;">如需取消邮件通知，请登录 <a href="{{ $siteUrl }}" target="_blank" style="color:#2563eb;">{{ $siteName }}</a> 在通知设置中关闭。</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>