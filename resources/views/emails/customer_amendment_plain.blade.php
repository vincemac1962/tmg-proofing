{{ $subject }}

Advert Location: {{ $advert_location }}
Contract Reference: {{ $contract_reference }}
Company Name: {{ $company_name }}

Dear {{ $recipient_name }},

Your advertisement has been amended per your instructions.

To view your amended proof(s), please click on the link below and enter the username and password provided.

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

@if(!empty($proofingCompany->email_signatory))
    {{ $proofingCompany->email_signatory }}
@endif
@if(!empty($proofingCompany->signatory_role))
    {{ $proofingCompany->signatory_role }}
@endif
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