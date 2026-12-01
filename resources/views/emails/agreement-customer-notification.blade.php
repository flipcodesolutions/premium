@extends('emails.layouts.default', ['title' => $subjectLine ?? 'Inspection Agreement Confirmation - Premium Building & Pest Inspections'])

@section('content')
    <div class="email-greeting" style="font-size: 17px; font-weight: 700; color: #05213F; margin-bottom: 14px;">
        Hello {{ $agreement->first_name }},
    </div>

    <p style="margin-top: 0; margin-bottom: 14px; font-size: 14.5px; line-height: 1.65; color: #334155;">
        Thank you for submitting and accepting the <strong>Pre-Engagement Inspection Agreement</strong> with <strong>Premium Building &amp; Pest Inspections</strong>.
    </p>

    <p style="margin-top: 0; margin-bottom: 20px; font-size: 14.5px; line-height: 1.65; color: #334155;">
        Your agreement has been successfully registered under Australian Standards <strong>AS 4349.1-2007</strong> and <strong>AS 4349.3-2010</strong>. Please find the agreement summary below for your records:
    </p>

    <!-- Agreement Summary Card -->
    <div class="info-card" style="background-color: #f8fafc; border-left: 4px solid #48A900; border-radius: 6px; padding: 20px 22px; margin: 22px 0; border-top: 1px solid #e2edf6; border-right: 1px solid #e2edf6; border-bottom: 1px solid #e2edf6;">
        <div class="info-card-header" style="font-size: 13px; font-weight: 800; color: #05213F; text-transform: uppercase; letter-spacing: 0.8px; margin-bottom: 14px; padding-bottom: 8px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
            <span>Agreement Summary</span>
            <span style="background-color: #dcfce7; color: #166534; padding: 3px 10px; border-radius: 12px; font-size: 11px; font-weight: 700;">ACCEPTED</span>
        </div>

        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td class="label" style="padding: 8px 0; width: 38%; color: #64748b; font-weight: 700; font-size: 13.5px; border-bottom: 1px dashed #edf2f7;">
                    Agreement Reference:
                </td>
                <td class="val" style="padding: 8px 0; color: #05213F; font-weight: 800; font-size: 14px; border-bottom: 1px dashed #edf2f7;">
                    {{ $agreement->reference_code }}
                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 8px 0; color: #64748b; font-weight: 700; font-size: 13.5px; border-bottom: 1px dashed #edf2f7;">
                    Client Name:
                </td>
                <td class="val" style="padding: 8px 0; color: #05213F; font-weight: 700; font-size: 14px; border-bottom: 1px dashed #edf2f7;">
                    {{ $agreement->name }}
                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 8px 0; color: #64748b; font-weight: 700; font-size: 13.5px; border-bottom: 1px dashed #edf2f7;">
                    Property Address:
                </td>
                <td class="val" style="padding: 8px 0; color: #05213F; font-weight: 600; font-size: 14px; border-bottom: 1px dashed #edf2f7;">
                    {{ $agreement->property_address }}
                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 8px 0; color: #64748b; font-weight: 700; font-size: 13.5px; border-bottom: 1px dashed #edf2f7;">
                    Contact Phone:
                </td>
                <td class="val" style="padding: 8px 0; color: #05213F; font-weight: 600; font-size: 14px; border-bottom: 1px dashed #edf2f7;">
                    {{ $agreement->phone }}
                </td>
            </tr>
            @if(!empty($agreement->agent_mobile))
                <tr>
                    <td class="label" style="padding: 8px 0; color: #64748b; font-weight: 700; font-size: 13.5px; border-bottom: 1px dashed #edf2f7;">
                        Agent Mobile:
                    </td>
                    <td class="val" style="padding: 8px 0; color: #05213F; font-size: 14px; border-bottom: 1px dashed #edf2f7;">
                        {{ $agreement->agent_mobile }}
                    </td>
                </tr>
            @endif
            <tr>
                <td class="label" style="padding: 8px 0; color: #64748b; font-weight: 700; font-size: 13.5px; border-bottom: 1px dashed #edf2f7;">
                    Inspection Standards:
                </td>
                <td class="val" style="padding: 8px 0; color: #05213F; font-size: 13.5px; border-bottom: 1px dashed #edf2f7;">
                    AS 4349.1-2007 &amp; AS 4349.3-2010
                </td>
            </tr>
            <tr>
                <td class="label" style="padding: 8px 0; color: #64748b; font-weight: 700; font-size: 13.5px;">
                    Date &amp; Time Accepted:
                </td>
                <td class="val" style="padding: 8px 0; color: #05213F; font-size: 13.5px;">
                    {{ $agreement->accepted_at_australia ? $agreement->accepted_at_australia->format('d M Y, h:i A T') : $agreement->australian_received_time_with_tz }}
                </td>
            </tr>
        </table>
    </div>

    <!-- Next Steps Box -->
    <div class="steps-box" style="background-color: #f8fafc; border-radius: 6px; padding: 18px 20px; margin: 22px 0; border: 1px solid #e2e8f0;">
        <div class="steps-box-title" style="margin: 0 0 10px 0; color: #05213F; font-size: 13.5px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px;">
            What Happens Next?
        </div>
        <ul class="steps-list" style="margin: 0; padding-left: 20px; font-size: 13.5px; color: #475569; line-height: 1.7;">
            <li>Our licensed inspector will coordinate property access with your real estate agent or vendor.</li>
            <li>We will carry out a meticulous building and timber pest inspection adhering strictly to Victorian and Australian Standards.</li>
            <li>Your comprehensive inspection report including high-resolution photographic evidence will be finalized and delivered within 24 hours.</li>
        </ul>
    </div>

    <p style="margin-top: 20px; margin-bottom: 24px; font-size: 14.5px; line-height: 1.65; color: #334155;">
        If you have any questions or need to provide additional property access instructions, please feel free to reach out to our team at any time.
    </p>

    <!-- Sign-off Block -->
    <div style="border-top: 1px solid #e2e8f0; padding-top: 18px; margin-top: 24px; font-size: 13.5px; color: #475569; line-height: 1.6;">
        <strong style="color: #05213F; font-size: 14px;">Kind Regards,</strong><br>
        <span style="font-weight: 700; color: #05213F;">Premium Building &amp; Pest Inspections Team</span><br>
        Phone: <a href="tel:0466001551" style="color: #48A900; font-weight: 700; text-decoration: none;">0466 001 551</a><br>
        Email: <a href="mailto:info@premiumbuildinginspections.com.au" style="color: #05213F; text-decoration: underline;">info@premiumbuildinginspections.com.au</a><br>
        Website: <a href="https://premiumbuildinginspections.com.au/" style="color: #48A900; text-decoration: none; font-weight: 600;">https://premiumbuildinginspections.com.au/</a>
    </div>

    <!-- Direct Action Button -->
    <div class="email-cta-bar" style="margin-top: 24px; padding-top: 20px; border-top: 1px solid #e2e8f0; text-align: center;">
        <a href="tel:0466001551" class="email-btn-secondary" style="background-color: #05213F; color: #ffffff; padding: 11px 24px; font-size: 13px; font-weight: 700; text-decoration: none; border-radius: 4px; display: inline-block; margin: 4px 6px;">
            Call 0466 001 551
        </a>
        <a href="https://premiumbuildinginspections.com.au/" class="email-btn" style="background-color: #48A900; color: #ffffff; padding: 11px 24px; font-size: 13px; font-weight: 700; text-decoration: none; border-radius: 4px; display: inline-block; margin: 4px 6px;">
            Visit Our Website
        </a>
    </div>
@endsection
