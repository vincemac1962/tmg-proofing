{{ $subject }}

Advert Location: {{ $advert_location }}
Contract Reference: {{ $contract_reference }}
Company Name: {{ $company_name }}

Dear {{ $recipient_name }},

We are pleased to present the initial proof of your advertisement for display at the site(s) listed above. Please review it and share any feedback or requested changes.

To view your proof, open the link below and sign in using the username and password provided.

Proofing Website: {{ $login_url }}
Username: {{ $recipient_email }}
Password: {{ $recipient_password }}

@if(!empty($notes))
    The following notes were added to the proof:
    Additional Notes: {{ $notes }}

@endif
If you have any questions or concerns regarding the design process of your advertisement, please reply to this email or contact us using the details below.

Please note that if we do not hear back from you within 28 days, we will assume that the advertisement is approved on your behalf.

Thank you for choosing us to help showcase your brand. We look forward to hearing back from you and finalizing your advertisement.

{{ $proofingCompany->email_signatory }}
@if(!empty($proofingCompany->telephone_1))
    {{ $proofingCompany->telephone_1 }}
@endif
@if(!empty($proofingCompany->telephone_2))
    {{ $proofingCompany->telephone_2 }}
@endif
@if(!empty($proofingCompany->telephone_3))
    {{ $proofingCompany->telephone_3 }}
@endif
@if(!empty($proofingCompany->web_url))
    {{ \Illuminate\Support\Str::startsWith($proofingCompany->web_url, ['http://', 'https://']) ? $proofingCompany->web_url : 'https://' . $proofingCompany->web_url }}
@endif