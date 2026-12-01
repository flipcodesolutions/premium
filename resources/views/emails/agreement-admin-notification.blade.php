@extends('emails.layouts.default', ['title' => $subjectLine ?? 'New Inspection Agreement Submitted'])

@section('content')
    <div style="font-size: 16px; font-weight: 700; color: #05213F; margin-bottom: 14px;">
        Dear Inspector,
    </div>

    <p style="margin-top: 0; margin-bottom: 18px; font-size: 15px; line-height: 1.6; color: #1e293b;">
        A new client has submitted the Inspection Agreement.
    </p>

    <div style="font-size: 15px; font-weight: 700; color: #05213F; margin-bottom: 16px;">
        Client Information:
    </div>

    <div style="margin-bottom: 14px; font-size: 14.5px; color: #1e293b;">
        <span style="font-weight: 600; color: #334155; display: inline-block; min-width: 95px;">First Name:</span>
        <span style="display: inline-block; padding: 4px 10px; background-color: #f3f4f6; border: 1px solid #d1d5db; border-radius: 4px; color: #0f172a; font-weight: 600;">{{ $agreement->first_name }}</span>
    </div>

    <div style="margin-bottom: 14px; font-size: 14.5px; color: #1e293b;">
        <span style="font-weight: 600; color: #334155; display: inline-block; min-width: 95px;">Last Name:</span>
        <span style="display: inline-block; padding: 4px 10px; background-color: #f3f4f6; border: 1px solid #d1d5db; border-radius: 4px; color: #0f172a; font-weight: 600;">{{ $agreement->last_name }}</span>
    </div>

    <div style="margin-bottom: 14px; font-size: 14.5px; color: #1e293b;">
        <span style="font-weight: 600; color: #334155; display: inline-block; min-width: 95px;">Contact:</span>
        <span style="display: inline-block; padding: 4px 10px; background-color: #f3f4f6; border: 1px solid #d1d5db; border-radius: 4px; color: #0f172a; font-weight: 600;">
            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $agreement->phone) }}" style="color: #0f172a; text-decoration: none;">{{ $agreement->phone }}</a>
        </span>
    </div>

    <div style="margin-bottom: 14px; font-size: 14.5px; color: #1e293b;">
        <span style="font-weight: 600; color: #334155; display: inline-block; min-width: 95px;">Email:</span>
        <span style="display: inline-block; padding: 4px 10px; background-color: #f3f4f6; border: 1px solid #d1d5db; border-radius: 4px;">
            <a href="mailto:{{ $agreement->email }}" style="color: #1d4ed8; text-decoration: underline;">{{ $agreement->email }}</a>
        </span>
    </div>

    <div style="margin-bottom: 14px; font-size: 14.5px; color: #1e293b;">
        <div style="font-weight: 600; color: #334155; margin-bottom: 5px;">Property Address:</div>
        <div style="display: inline-block; padding: 6px 12px; background-color: #f3f4f6; border: 1px solid #d1d5db; border-radius: 4px; color: #0f172a; font-weight: 600; line-height: 1.45;">
            {{ $agreement->property_address }}
        </div>
    </div>

    <div style="margin-bottom: 14px; font-size: 14.5px; color: #1e293b;">
        <span style="font-weight: 600; color: #334155; display: inline-block; min-width: 160px;">Agent Mobile Number:</span>
        <span style="display: inline-block; padding: 4px 10px; background-color: #f3f4f6; border: 1px solid #d1d5db; border-radius: 4px; color: #0f172a; font-weight: 600;">
            @if(!empty($agreement->agent_mobile))
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $agreement->agent_mobile) }}" style="color: #0f172a; text-decoration: none;">{{ $agreement->agent_mobile }}</a>
            @else
                <span style="color: #94a3b8; font-weight: normal;">Not provided</span>
            @endif
        </span>
    </div>

    

    <p style="margin-top: 18px; margin-bottom: 14px; font-size: 14.5px; line-height: 1.6; color: #334155;">
        The client has reviewed and agreed to the inspection terms and conditions.
    </p>

    <p style="margin-top: 0; margin-bottom: 24px; font-size: 14.5px; line-height: 1.6; color: #334155;">
        Please review the details and proceed with the next steps.
    </p>

    <!-- Quick Action Button to Admin Panel -->
    <div class="email-cta-bar" style="margin-top: 24px; padding-top: 20px; border-top: 1px solid #e2e8f0; text-align: center;">
        <a href="{{ route('admin.agreements.show', $agreement->id) }}" class="email-btn" style="background-color: #48A900; color: #ffffff; padding: 11px 24px; font-size: 13px; font-weight: 700; text-decoration: none; border-radius: 4px; display: inline-block; margin: 4px 6px;">
            View in Admin Panel
        </a>
    </div>
@endsection
