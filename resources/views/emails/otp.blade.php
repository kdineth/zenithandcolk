@php
    $appUrl       = config('app.url', 'https://example.com');
    $supportEmail = $supportEmail ?? config('mail.from.address', 'support@example.com');
    $minutes      = $minutes ?? 10;
@endphp

@component('mail::message')
# Zenith & Co — One‑Time Passcode

Thanks for using Zenith & Co. To continue securely, enter this one‑time passcode:

@component('mail::panel')
## {{ $code }}
@endcomponent

> This code expires in **{{ $minutes }} minutes** and can be used only once.

@if(!empty($actionUrl))
@component('mail::button', ['url' => $actionUrl])
Enter Code
@endcomponent
@endif

### Security Tips
- Never share this code with anyone, including Zenith & Co staff.  
- We will **never** ask for your password or full OTP by phone, chat, or email.  
- If you didn’t request this code, you can safely ignore this email.

### Need help?
Reply to this email or contact us at **{{ $supportEmail }}**.

---

#### Legal  
By continuing, you agree to our [Terms]({{ $appUrl }}/terms) and [Privacy Policy]({{ $appUrl }}/privacy).  
© {{ date('Y') }} Zenith & Co. All rights reserved.

@slot('subcopy')
If the button doesn’t work, copy and paste this link into your browser:  
{{ $actionUrl ?? $appUrl }}
@endslot
@endcomponent
