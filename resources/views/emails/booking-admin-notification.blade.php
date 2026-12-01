@extends('emails.layouts.default', ['title' => $subjectLine ?? 'New Inspection Booking Request'])

@section('content')
    <div class="email-greeting" style="font-size: 17px; font-weight: 700; color: #05213F; margin-bottom: 14px;">
        Hello Ronak Gami,
    </div>

    <p style="margin-top: 0; margin-bottom: 14px; font-size: 14.5px; line-height: 1.6; color: #334155;">
        A new <strong>Property Inspection Booking Request</strong> has been submitted through the website.
    </p>

    <p style="margin-top: 0; margin-bottom: 20px; font-size: 14.5px; line-height: 1.6; color: #334155;">
        Please find the submitted booking details below:
    </p>

    <!-- Booking Information Card -->
    <div class="info-card" style="background-color: #f8fafc; border-left: 4px solid #48A900; border-radius: 6px; padding: 20px 22px; margin: 22px 0; border-top: 1px solid #e2edf6; border-right: 1px solid #e2edf6; border-bottom: 1px solid #e2edf6;">
        <div class="info-card-header" style="font-size: 13px; font-weight: 800; color: #05213F; text-transform: uppercase; letter-spacing: 0.8px; margin-bottom: 14px; padding-bottom: 8px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
            <span>Booking Request Details</span>
            <span style="background-color: #fef3c7; color: #92400e; padding: 3px 10px; border-radius: 12px; font-size: 11px; font-weight: 700;">PENDING</span>
        </div>

        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td class="label" style="padding: 8px 0; width: 38%; color: #64748b; font-weight: 700; font-size: 13.5px; border-bottom: 1px dashed #edf2f7;">
                    Booking Ref:
                </td>
                <td class="val" style="padding: 8px 0; color: #05213F; font-weight: 800; font-size: 14px; border-bottom: 1px dashed #edf2f7;">
                    #{{ $refNumber ?? ('PBI-B' . str_pad($booking->id, 4, '0', STR_PAD_LEFT)) }}
                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 8px 0; color: #64748b; font-weight: 700; font-size: 13.5px; border-bottom: 1px dashed #edf2f7;">
                    Customer Name:
                </td>
                <td class="val" style="padding: 8px 0; color: #05213F; font-weight: 700; font-size: 14px; border-bottom: 1px dashed #edf2f7;">
                    {{ $booking->name }}
                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 8px 0; color: #64748b; font-weight: 700; font-size: 13.5px; border-bottom: 1px dashed #edf2f7;">
                    Phone:
                </td>
                <td class="val" style="padding: 8px 0; color: #05213F; font-weight: 700; font-size: 14px; border-bottom: 1px dashed #edf2f7;">
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $booking->phone) }}" style="color: #48A900; text-decoration: none; font-weight: 700;">{{ $booking->phone }}</a>
                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 8px 0; color: #64748b; font-weight: 700; font-size: 13.5px; border-bottom: 1px dashed #edf2f7;">
                    Email:
                </td>
                <td class="val" style="padding: 8px 0; color: #05213F; font-size: 14px; border-bottom: 1px dashed #edf2f7;">
                    @if(!empty($booking->email))
                        <a href="mailto:{{ $booking->email }}" style="color: #05213F; text-decoration: underline; font-weight: 600;">{{ $booking->email }}</a>
                    @else
                        <span style="color: #94a3b8;">Not provided</span>
                    @endif
                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 8px 0; color: #64748b; font-weight: 700; font-size: 13.5px; border-bottom: 1px dashed #edf2f7;">
                    Inspection Service:
                </td>
                <td class="val" style="padding: 8px 0; color: #05213F; font-weight: 700; font-size: 14px; border-bottom: 1px dashed #edf2f7;">
                    {{ $booking->service_type }}
                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 8px 0; color: #64748b; font-weight: 700; font-size: 13.5px; border-bottom: 1px dashed #edf2f7;">
                    Property Address:
                </td>
                <td class="val" style="padding: 8px 0; color: #05213F; font-weight: 600; font-size: 14px; border-bottom: 1px dashed #edf2f7;">
                    {{ $booking->property_address }}
                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 8px 0; color: #64748b; font-weight: 700; font-size: 13.5px; border-bottom: 1px dashed #edf2f7;">
                    Preferred Date:
                </td>
                <td class="val" style="padding: 8px 0; color: #05213F; font-size: 14px; border-bottom: 1px dashed #edf2f7;">
                    {{ $booking->inspection_date ? \Carbon\Carbon::parse($booking->inspection_date)->format('l, d F Y') : 'Flexible / To be confirmed' }}
                </td>
            </tr>
            @if(!empty($booking->inspection_time))
                <tr>
                    <td class="label" style="padding: 8px 0; color: #64748b; font-weight: 700; font-size: 13.5px; border-bottom: 1px dashed #edf2f7;">
                        Preferred Time:
                    </td>
                    <td class="val" style="padding: 8px 0; color: #05213F; font-size: 14px; border-bottom: 1px dashed #edf2f7;">
                        {{ $booking->inspection_time }}
                    </td>
                </tr>
            @endif
            @if(!empty($booking->message))
                <tr>
                    <td class="label" style="padding: 8px 0; color: #64748b; font-weight: 700; font-size: 13.5px; border-bottom: 1px dashed #edf2f7;">
                        Special Instructions:
                    </td>
                    <td class="val" style="padding: 8px 0; color: #05213F; font-size: 14px; line-height: 1.6; border-bottom: 1px dashed #edf2f7;">
                        {{ $booking->message }}
                    </td>
                </tr>
            @endif
            <tr>
                <td class="label" style="padding: 8px 0; color: #64748b; font-weight: 700; font-size: 13.5px;">
                    Received Time:
                </td>
                <td class="val" style="padding: 8px 0; color: #05213F; font-weight: 600; font-size: 14px;">
                    {{ $booking->australian_received_time_with_tz }}
                </td>
            </tr>
        </table>
    </div>

    <p style="margin-top: 20px; margin-bottom: 12px; font-size: 14px; line-height: 1.65; color: #334155;">
        Please review this booking request in the Admin Panel and get in touch with the customer to confirm their appointment and organize property access.
    </p>

    <!-- Quick Action Buttons for Admin -->
    <div class="email-cta-bar" style="margin-top: 26px; padding-top: 20px; border-top: 1px solid #e2e8f0; text-align: center;">
        <a href="{{ route('admin.bookings.show', $booking->id) }}" class="email-btn" style="background-color: #48A900; color: #ffffff; padding: 11px 22px; font-size: 13px; font-weight: 700; text-decoration: none; border-radius: 4px; display: inline-block; margin: 4px 6px;">
            View in Admin Panel
        </a>
        @if(!empty($booking->phone))
            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $booking->phone) }}" class="email-btn-secondary" style="background-color: #05213F; color: #ffffff; padding: 11px 22px; font-size: 13px; font-weight: 700; text-decoration: none; border-radius: 4px; display: inline-block; margin: 4px 6px;">
                Call Customer
            </a>
        @endif
        @if(!empty($booking->email))
            <a href="mailto:{{ $booking->email }}?subject={{ rawurlencode('Your Inspection Booking #' . $booking->id . ' - Premium Building & Pest Inspections') }}" class="email-btn-secondary" style="background-color: #0f3761; color: #ffffff; padding: 11px 22px; font-size: 13px; font-weight: 700; text-decoration: none; border-radius: 4px; display: inline-block; margin: 4px 6px;">
                Email Customer
            </a>
        @endif
    </div>
@endsection
