<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $submission->type_label }}</title>
</head>
<body style="margin:0;padding:24px;background:#f4f4f5;font-family:Arial,Helvetica,sans-serif;color:#1f2937;">
    <div style="max-width:640px;margin:0 auto;background:#ffffff;border-radius:8px;padding:28px;">
        <h1 style="margin:0 0 4px;font-size:18px;">{{ $submission->type_label }}</h1>
        <p style="margin:0 0 20px;color:#6b7280;font-size:13px;">
            Submission #{{ $submission->id }} &middot; {{ $submission->created_at->format('M j, Y \a\t g:i A') }}
        </p>

        <table cellpadding="0" cellspacing="0" style="width:100%;border-collapse:collapse;font-size:14px;">
            <tbody>
            @foreach ($rows as $label => $value)
                <tr>
                    <td style="padding:8px 12px;border:1px solid #e5e7eb;background:#f9fafb;font-weight:bold;vertical-align:top;white-space:nowrap;">
                        {{ $label }}
                    </td>
                    <td style="padding:8px 12px;border:1px solid #e5e7eb;vertical-align:top;">
                        {!! nl2br(e($value)) !!}
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        <p style="margin:20px 0 0;color:#6b7280;font-size:12px;">
            Reply directly to this email to respond to {{ $submission->name ?: 'the applicant' }}.
        </p>
    </div>
</body>
</html>
