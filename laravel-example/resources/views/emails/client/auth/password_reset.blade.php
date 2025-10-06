@extends('layouts.email')

@section('content')
<h2 style="color: #333;">Password Reset Request</h2>

</br>
<p style="font-size: 16px; color: #555;">Dear {{ $name }},</p>

<p style="font-size: 16px; color: #555;">We received a request to reset your password for your Laravel example account. Please use the code below to reset your password:</p>

<p style="text-align: center;">
    <span style="display: inline-block; background-color: #5490F3; color: #ffffff; padding: 10px 20px; font-size: 18px; border-radius: 5px;">{{ $code }}</span>
</p>

</br>
<p style="font-size: 16px; color: #555;">This code will expire in 10 minutes.</p>

</br>
<p style="font-size: 16px; color: #555;">If you did not request a password reset, please ignore this email or contact our support team.</p>

</br>
<p style="font-size: 16px; color: #555;">Best regards,</p>
<p style="font-size: 16px; color: #555;">The Laravel example Team</p>
@endsection
