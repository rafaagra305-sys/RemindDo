<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengingat Tugas - RemindDo</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f5f7; font-family: Arial, Helvetica, sans-serif; color:#1f2937;">
    @php
        $badgeStyle = match($urgency) {
            'high', 'tinggi' => ['bg' => '#fee2e2', 'text' => '#b91c1c', 'label' => 'Urgensi Tinggi'],
            'medium', 'sedang' => ['bg' => '#fef3c7', 'text' => '#b45309', 'label' => 'Urgensi Sedang'],
            default => ['bg' => '#dcfce7', 'text' => '#15803d', 'label' => 'Urgensi Rendah'],
        };
    @endphp

    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f5f7; padding:32px 16px;">
        <tr>
            <td align="center">
                <table width="100%" cellpadding="0" cellspacing="0" style="max-width:560px; background-color:#ffffff; border-radius:12px; overflow:hidden; border:1px solid #e5e7eb;">

                    <!-- Header -->
                    <tr>
                        <td style="background-color:#111827; padding:24px 32px;">
                            <h1 style="margin:0; color:#ffffff; font-size:20px; letter-spacing:0.5px;">RemindDo</h1>
                            <p style="margin:4px 0 0; color:#9ca3af; font-size:13px;">Pengingat Tugas Otomatis</p>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding:32px;">
                            <p style="margin:0 0 16px; font-size:15px;">Halo <strong>{{ $userName }}</strong>,</p>
                            <p style="margin:0 0 24px; font-size:14px; line-height:1.6; color:#4b5563;">
                                Ini adalah pengingat untuk tugas yang mendekati tenggat waktu. Berikut detailnya:
                            </p>

                            <!-- Task Card -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f9fafb; border:1px solid #e5e7eb; border-radius:8px; padding:20px; margin-bottom:24px;">
                                <tr>
                                    <td>
                                        <span style="display:inline-block; padding:4px 10px; border-radius:999px; font-size:12px; font-weight:bold; background-color:{{ $badgeStyle['bg'] }}; color:{{ $badgeStyle['text'] }}; margin-bottom:12px;">
                                            {{ $badgeStyle['label'] }}
                                        </span>

                                        <h2 style="margin:0 0 8px; font-size:18px; color:#111827;">{{ $taskTitle }}</h2>

                                        @if($description)
                                            <p style="margin:0 0 12px; font-size:14px; color:#4b5563; line-height:1.5;">
                                                {{ $description }}
                                            </p>
                                        @endif

                                        <p style="margin:0; font-size:13px; color:#6b7280;">
                                            <strong>Deadline:</strong> <span style="color:#111827;">{{ $deadline }}</span>
                                        </p>
                                    </td>
                                </tr>
                            </table>

                            <!-- CTA Button -->
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td align="center">
                                        <a href="{{ $taskUrl }}" style="display:inline-block; background-color:#2563eb; color:#ffffff; text-decoration:none; font-size:14px; font-weight:bold; padding:12px 28px; border-radius:8px;">
                                            Buka Tugas di RemindDo
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color:#f9fafb; padding:16px 32px; border-top:1px solid #e5e7eb; text-align:center;">
                            <p style="margin:0; font-size:12px; color:#9ca3af;">
                                Email ini dikirim otomatis oleh sistem RemindDo. Jangan membalas email ini.
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
