@php
    $b = $booking;
    $rows = array_filter([
        'الاسم' => $b->name,
        'الجوال' => \App\Support\Phone::display($b->phone),
        'نوع الطلب' => $b->type === 'bride' ? 'حمّام العروس' : 'حجز عام',
        'الخدمات' => implode('، ', $b->serviceNames('ar')),
        'اليوم' => $b->day,
        'الوقت' => $b->time,
        'موعد الزفاف' => $b->wedding_date?->locale('ar')->translatedFormat('j F Y'),
        'عدد المرافقات' => $b->guests,
        'الإضافات' => $b->extras ? implode('، ', $b->extras) : null,
        'ملاحظات' => $b->notes,
        'لغة الموقع' => $b->locale === 'en' ? 'الإنجليزية' : 'العربية',
        'وقت الإرسال' => $b->created_at?->timezone(config('app.timezone'))->locale('ar')->translatedFormat('j F Y، g:i a'),
    ], fn ($v) => $v !== null && $v !== '');
    $taupe = settings('design.color_taupe', '#7B6B57');
@endphp
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"></head>
<body style="margin:0;background:#F7F2EC;font-family:Tahoma,Arial,sans-serif;color:#2F271F">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#F7F2EC;padding:28px 12px">
<tr><td align="center">
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;background:#ffffff;border-radius:18px;overflow:hidden" dir="rtl">
    <tr><td style="background:{{ $taupe }};color:#fff;padding:22px 26px;font-size:20px;font-weight:bold;text-align:right">
      {{ $b->type === 'bride' ? 'طلب حمّام عروس جديد' : 'طلب حجز جديد' }}
    </td></tr>
    <tr><td style="padding:22px 26px">
      <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:15px;line-height:1.7">
        @foreach ($rows as $label => $value)
        <tr>
          <td style="padding:8px 0;color:#7D7063;width:120px;vertical-align:top;text-align:right">{{ $label }}</td>
          <td style="padding:8px 0;text-align:right">{{ $value }}</td>
        </tr>
        @endforeach
      </table>
    </td></tr>
    <tr><td style="padding:4px 26px 28px;text-align:right">
      <a href="{{ \App\Support\WhatsApp::url('', $b->phone) }}" style="display:inline-block;background:{{ $taupe }};color:#fff;text-decoration:none;padding:12px 22px;border-radius:999px;font-weight:bold;margin:0 0 8px 8px">مراسلة العميلة على واتساب</a>
      <a href="{{ route('admin.requests.show', $b) }}" style="display:inline-block;border:1.5px solid {{ $taupe }};color:{{ $taupe }};text-decoration:none;padding:11px 22px;border-radius:999px;font-weight:bold">فتح الطلب في اللوحة</a>
    </td></tr>
  </table>
  <p style="color:#7D7063;font-size:12px;margin-top:14px">وصلكِ هذا البريد لأن بريدكِ مضاف في إعدادات إشعارات موقع شامة.</p>
</td></tr>
</table>
</body>
</html>
