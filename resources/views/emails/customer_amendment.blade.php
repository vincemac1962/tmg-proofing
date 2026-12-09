@php
    /** @var \Illuminate\Mail\Message $message */
    $logo_src = !empty($logo)
        ? $message->embed(storage_path('app/public/images/' . $logo))
        : null;
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subject ?? 'Advertisement Proof' }}</title>
</head>
<body style="margin: 0; padding: 0; background-color: #eef1f0; font-family: Arial, Helvetica, sans-serif; color: #222222;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #eef1f0; padding: 24px 12px;">
    <tr>
        <td align="center">
            <table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="width: 100%; max-width: 600px; background-color: #f5f5f5; border-radius: 12px; overflow: hidden;">
                <!-- Header Logo -->
                @if(!empty($logo_src))
                    <tr>
                        <td align="center" style="background-color: #f5f5f5; padding: 24px 24px 12px 24px;">
                            <img src="{{ $logo_src }}" alt="Logo" width="220" style="display: block; width: 220px; max-width: 90%; height: auto; border: 0; margin: 0 auto;">
                        </td>
                    </tr>
                @endif

                <!-- Main Body -->
                <tr>
                    <td style="padding: 16px 28px 24px 28px; font-size: 15px; line-height: 1.6; color: #333333; text-align: left;">
                        <h1 style="margin: 0 0 18px 0; font-size: 22px; line-height: 1.3; color: #008160; font-family: Arial, Helvetica, sans-serif;">
                            {{ $subject }}
                        </h1>

                        <table role="presentation" width="100%" cellpadding="6" cellspacing="0" border="0" style="background-color: #ffffff; border-left: 4px solid #008160; margin-bottom: 18px; font-size: 14px;">
                            <tr>
                                <td style="font-weight: bold; width: 175px; color: #333333;">Advert Location:</td>
                                <td style="color: #222222;">{{ $advert_location }}</td>
                            </tr>
                            <tr>
                                <td style="font-weight: bold; color: #333333;">Contract Reference:</td>
                                <td style="color: #222222;">{{ $contract_reference }}</td>
                            </tr>
                            <tr>
                                <td style="font-weight: bold; color: #333333;">Company Name:</td>
                                <td style="color: #222222;">{{ $company_name }}</td>
                            </tr>
                        </table>

                        <p style="margin: 0 0 14px 0;">Dear {{ $recipient_name }},</p>

                        <p style="margin: 0 0 14px 0;">
                            Your advertisement has been amended per your instructions.
                        </p>

                        <p style="margin: 0 0 14px 0;">
                            To view your amended proof(s), please click on the link below and enter the username and password provided. Please update your password after logging in.
                        </p>

                        <table role="presentation" width="100%" cellpadding="8" cellspacing="0" border="0" style="background-color: #ffffff; border: 1px solid #e0e4e3; border-radius: 6px; margin-bottom: 18px; font-size: 14px;">
                            <tr>
                                <td style="font-weight: bold; width: 155px; color: #333333;">Proofing Website:</td>
                                <td>
                                    <a href="{{ $login_url }}" style="color: #008160; text-decoration: underline; word-break: break-all;">{{ $login_url }}</a>
                                </td>
                            </tr>
                            <tr>
                                <td style="font-weight: bold; color: #333333;">Username:</td>
                                <td style="color: #222222;">{{ $recipient_email }}</td>
                            </tr>
                            <tr>
                                <td style="font-weight: bold; color: #333333;">Password:</td>
                                <td style="font-family: Consolas, 'Courier New', monospace; font-weight: bold; color: #111111;">{{ $recipient_password }}</td>
                            </tr>
                        </table>

                        @if(!empty($notes))
                            <p style="margin: 0 0 6px 0;">The following notes were added to the proof:</p>
                            <p style="margin: 0 0 14px 0;"><strong>Additional Notes:</strong> {{ $notes }}</p>
                        @endif

                        <p style="margin: 0 0 14px 0;">
                            If you have any questions or concerns regarding the design process of your advertisement, please reply to this email or contact us using the details below.
                        </p>

                        <p style="margin: 0 0 14px 0;">
                            Please note that if we do not hear back from you within 28 days, we will assume that the advertisement is approved on your behalf.
                        </p>

                        <p style="margin: 0;">
                            Thank you for choosing us to help showcase your brand. We look forward to hearing back from you and finalizing your advertisement.
                        </p>
                    </td>
                </tr>

                <!-- Dynamic Signatory Footer -->
                <tr>
                    <td style="background-color: #f5f5f5; padding: 18px 28px 24px 28px; border-top: 1px solid #e2e6e5; font-size: 13px; line-height: 1.5; color: #444444;">
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                            <tr>
                                @if(!empty($logo_src))
                                    <td width="90" valign="top" style="padding-right: 16px;">
                                        <img src="{{ $logo_src }}" alt="Company Logo" width="75" style="display: block; width: 75px; height: auto; border: 0;">
                                    </td>
                                @endif
                                <td valign="top" style="text-align: left;">
                                    @if(!empty($proofingCompany->email_signatory))
                                        <strong>{{ $proofingCompany->email_signatory }}</strong><br>
                                    @endif
                                    @if(!empty($proofingCompany->signatory_role))
                                        {{ $proofingCompany->signatory_role }}<br>
                                    @endif
                                    @if(!empty($proofingCompany->telephone_1))
                                        {{ $proofingCompany->telephone_1 }}<br>
                                    @endif
                                    @if(!empty($proofingCompany->telephone_2))
                                        {{ $proofingCompany->telephone_2 }}<br>
                                    @endif
                                    @if(!empty($proofingCompany->telephone_3))
                                        {{ $proofingCompany->telephone_3 }}<br>
                                    @endif
                                    @if(!empty($proofingCompany->web_url))
                                        <a href="{{ \Illuminate\Support\Str::startsWith($proofingCompany->web_url, ['http://', 'https://']) ? $proofingCompany->web_url : 'https://' . $proofingCompany->web_url }}" style="color: #008160; text-decoration: underline;">{{ $proofingCompany->web_url }}</a>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>