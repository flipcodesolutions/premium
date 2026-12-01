<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\ContactMessage;
use App\Models\InspectionAgreement;
use App\Models\QuoteRequest;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class CustomerMailService
{
    /**
     * Get sender email address.
     */
    public static function getFromAddress(): string
    {
        $from = config('mail.from.address');
        if (empty($from) || $from === 'premiumbapi@gmail.com') {
            return config('mail.mailers.smtp.username') ?: 'premiumbapi@gmail.com';
        }
        return $from;
    }

    /**
     * Get sender name.
     */
    public static function getFromName(): string
    {
        return config('mail.from.name') ?: 'Premium Building & Pest Inspections';
    }

    /**
     * Get all admin/company email addresses that should receive website notifications & copies.
     *
     * @return array<int, string>
     */
    public static function getAdminEmails(): array
    {
        $configured = config('mail.admin_emails', []);
        if (!is_array($configured)) {
            $configured = [];
        }

        $candidates = array_merge(
            [self::getFromAddress()],
            $configured,
            ['premiumbapi@gmail.com', 'premiumbapimelbourne@gmail.com']
        );

        $unique = [];
        $seenLower = [];
        foreach ($candidates as $email) {
            $clean = trim((string) $email);
            if ($clean === '' || !filter_var($clean, FILTER_VALIDATE_EMAIL)) {
                continue;
            }
            $lower = strtolower($clean);
            if (!in_array($lower, $seenLower, true)) {
                $seenLower[] = $lower;
                $unique[] = $clean;
            }
        }

        return $unique;
    }

    /**
     * Check if an email belongs to the admin/company recipient list.
     */
    public static function isAdminEmail(?string $email): bool
    {
        $clean = strtolower(trim((string) $email));
        if ($clean === '') {
            return false;
        }

        return in_array($clean, array_map('strtolower', self::getAdminEmails()), true);
    }

    /**
     * Attach all admin recipients as To addresses on an admin notification email.
     */
    public static function applyAdminRecipients($message, string $adminName = 'Ronak Gami'): void
    {
        foreach (self::getAdminEmails() as $adminEmail) {
            $message->to($adminEmail, $adminName);
        }
    }

    /**
     * Attach all admin emails as BCC copies on outgoing customer emails.
     */
    public static function applyAdminBcc($message, ?string $excludeEmail = null): void
    {
        $excludeLower = strtolower(trim((string) $excludeEmail));
        $fromName = self::getFromName();

        foreach (self::getAdminEmails() as $adminEmail) {
            if ($excludeLower !== '' && strtolower($adminEmail) === $excludeLower) {
                continue;
            }
            $message->bcc($adminEmail, $fromName);
        }
    }

    /**
     * Send automatic confirmation when customer submits an inspection booking.
     * 1. Dispatches notification to Admin Team (premiumbapi@gmail.com & premiumbapimelbourne@gmail.com).
     * 2. Dispatches confirmation copy to the client.
     */
    public static function sendBookingConfirmation(Booking $booking): bool
    {
        try {
            $fromAddress = self::getFromAddress();
            $fromName = self::getFromName();
            $adminEmails = self::getAdminEmails();
            $customerEmail = trim($booking->email ?? '');
            $customerName = trim($booking->name ?? '') ?: 'Valued Client';
            $refNumber = 'PBI-B' . str_pad($booking->id, 4, '0', STR_PAD_LEFT);

            // 1. Send Admin Notification to all admin addresses
            $adminSubject = 'New Booking Request' . ($booking->name ? (' - ' . $booking->name) : '') . ' - Premium Building & Pest Inspections';

            Mail::send('emails.booking-admin-notification', [
                'booking' => $booking,
                'subjectLine' => $adminSubject,
                'refNumber' => $refNumber,
            ], function ($message) use ($customerEmail, $customerName, $adminSubject, $fromAddress, $fromName) {
                self::applyAdminRecipients($message, 'Ronak Gami');
                $message->from($fromAddress, $fromName)
                        ->replyTo($customerEmail ?: $fromAddress, $customerName)
                        ->subject($adminSubject);
            });

            Log::info("Booking admin notification sent for Booking #{$booking->id} to " . implode(', ', $adminEmails));

            // 2. Send Customer Confirmation directly to Customer
            if (!empty($customerEmail) && !self::isAdminEmail($customerEmail)) {
                $customerSubject = 'Booking Request Received - Premium Building & Pest Inspections';

                Mail::send('emails.booking-notification', [
                    'booking' => $booking,
                    'subjectLine' => $customerSubject,
                    'introMessage' => 'Thank you for choosing Premium Building & Pest Inspections. We have received your booking request and our licensed inspection team is currently organizing your property inspection.',
                    'customMessage' => null,
                ], function ($message) use ($customerEmail, $customerName, $customerSubject, $fromAddress, $fromName) {
                    $message->to($customerEmail, $customerName)
                            ->from($fromAddress, $fromName)
                            ->replyTo($fromAddress, $fromName)
                            ->subject($customerSubject);
                });

                Log::info("Booking confirmation email sent to {$customerEmail} for Booking #{$booking->id}");
            }

            return true;
        } catch (\Throwable $e) {
            Log::error("Failed to send booking notification emails for Booking #{$booking->id}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Send booking status update to customer.
     */
    public static function sendBookingStatusUpdate(Booking $booking, ?string $customNote = null): bool
    {
        if (empty($booking->email)) {
            return false;
        }

        try {
            $statusTitle = ucfirst($booking->status);
            $subject = "Booking #{$booking->id} Status Update: {$statusTitle} - Premium Building & Pest Inspections";
            $fromAddress = self::getFromAddress();
            $fromName = self::getFromName();

            $intro = match ($booking->status) {
                'confirmed' => "Good news! Your {$booking->service_type} booking has been officially CONFIRMED. Our inspector is scheduled to attend the property at the agreed date and time.",
                'completed' => "Your {$booking->service_type} has been officially COMPLETED. We appreciate your business and trust in our licensed inspection services.",
                'cancelled' => "Your {$booking->service_type} booking has been marked as CANCELLED. If this was unexpected or if you wish to reschedule, please get in touch with our team.",
                default => "Your inspection booking status has been updated to {$statusTitle}.",
            };

            Mail::send('emails.booking-notification', [
                'booking' => $booking,
                'subjectLine' => $subject,
                'introMessage' => $intro,
                'customMessage' => $customNote,
            ], function ($message) use ($booking, $subject, $fromAddress, $fromName) {
                $recipient = trim($booking->email);
                $message->to($recipient, $booking->name)
                        ->from($fromAddress, $fromName)
                        ->replyTo($fromAddress, $fromName)
                        ->subject($subject);
                self::applyAdminBcc($message, $recipient);
            });

            Log::info("Booking status update ({$booking->status}) email sent to {$booking->email}");
            return true;
        } catch (\Throwable $e) {
            Log::error("Failed to send booking status email to {$booking->email}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Send official inspection report notification to booking customer.
     */
    public static function sendBookingInspectionReport(Booking $booking, ?string $customNote = null): bool
    {
        if (empty($booking->email)) {
            return false;
        }

        try {
            $refNumber = 'PBI-REP-' . str_pad($booking->id, 5, '0', STR_PAD_LEFT);
            $subject = "Official Inspection Report #{$refNumber} - {$booking->service_type} - Premium Building & Pest Inspections";
            $fromAddress = self::getFromAddress();
            $fromName = self::getFromName();

            $intro = "Your {$booking->service_type} for property '{$booking->property_address}' has been officially completed. Your Inspection Completion Report #{$refNumber} has been finalized and issued by Licensed Building Inspector Ronak Gami.";

            Mail::send('emails.booking-notification', [
                'booking' => $booking,
                'subjectLine' => $subject,
                'introMessage' => $intro,
                'customMessage' => $customNote ?? 'Please retain this document for your official records and building compliance verification. If you have any questions or require further clarification, do not hesitate to contact our office.',
            ], function ($message) use ($booking, $subject, $fromAddress, $fromName) {
                $recipient = trim($booking->email);
                $message->to($recipient, $booking->name)
                        ->from($fromAddress, $fromName)
                        ->replyTo($fromAddress, $fromName)
                        ->subject($subject);
                self::applyAdminBcc($message, $recipient);
            });

            Log::info("Inspection report notification sent to {$booking->email} for Booking #{$booking->id}");
            return true;
        } catch (\Throwable $e) {
            Log::error("Failed to send inspection report notification to {$booking->email}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Send a custom email composed by admin directly to booking customer.
     */
    public static function sendBookingCustomEmail(Booking $booking, string $subject, string $messageContent): bool
    {
        if (empty($booking->email)) {
            return false;
        }

        try {
            $fromAddress = self::getFromAddress();
            $fromName = self::getFromName();

            Mail::send('emails.general-message', [
                'recipientName' => $booking->name,
                'subjectLine' => $subject,
                'introMessage' => "Regarding your inspection booking (Ref #{$booking->id}):",
                'messageContent' => $messageContent,
                'referenceDetails' => [
                    'Booking Reference' => '#' . $booking->id,
                    'Service' => $booking->service_type,
                    'Property' => $booking->property_address,
                    'Booking Status' => ucfirst($booking->status),
                ],
            ], function ($message) use ($booking, $subject, $fromAddress, $fromName) {
                $recipient = trim($booking->email);
                $message->to($recipient, $booking->name)
                        ->from($fromAddress, $fromName)
                        ->replyTo($fromAddress, $fromName)
                        ->subject($subject);
                self::applyAdminBcc($message, $recipient);
            });

            Log::info("Custom admin email sent to booking customer {$booking->email}");
            return true;
        } catch (\Throwable $e) {
            Log::error("Failed to send custom email to {$booking->email}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Send automatic confirmation when customer requests an inspection quote.
     */
    public static function sendQuoteConfirmation(QuoteRequest $quote): bool
    {
        try {
            $fromAddress = self::getFromAddress();
            $fromName = self::getFromName();
            $adminEmails = self::getAdminEmails();
            $customerEmail = trim($quote->email ?? '');
            $customerName = trim($quote->name ?? '') ?: 'Valued Client';

            // 1. Send Admin Notification to all admin addresses
            $adminSubject = 'New Quote Request' . ($quote->name ? (' - ' . $quote->name) : '') . ' - Premium Building & Pest Inspections';

            Mail::send('emails.quote-admin-notification', [
                'quote' => $quote,
                'subjectLine' => $adminSubject,
            ], function ($message) use ($customerEmail, $customerName, $adminSubject, $fromAddress, $fromName) {
                self::applyAdminRecipients($message, 'Ronak Gami');
                $message->from($fromAddress, $fromName)
                        ->replyTo($customerEmail ?: $fromAddress, $customerName)
                        ->subject($adminSubject);
            });

            // 2. Send Customer Confirmation directly to Customer (addressing "Hello {name}")
            if (!empty($customerEmail) && !self::isAdminEmail($customerEmail)) {
                $customerSubject = 'Thank you for your Quote Request - Premium Building & Pest Inspections';

                Mail::send('emails.quote-notification', [
                    'quote' => $quote,
                    'subjectLine' => $customerSubject,
                    'introMessage' => 'Thank you for reaching out to Premium Building & Pest Inspections. We have received your inquiry and our licensed inspection team is currently preparing a transparent, fixed-price quote tailored to your property.',
                    'customMessage' => null,
                ], function ($message) use ($customerEmail, $customerName, $customerSubject, $fromAddress, $fromName) {
                    $message->to($customerEmail, $customerName)
                            ->from($fromAddress, $fromName)
                            ->replyTo($fromAddress, $fromName)
                            ->subject($customerSubject);
                });
            }

            Log::info("Quote confirmation notification sent for Quote #{$quote->id} to " . implode(', ', $adminEmails));
            return true;
        } catch (\Throwable $e) {
            Log::error("Failed to send quote confirmation for Quote #{$quote->id}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Send quote status update to customer.
     */
    public static function sendQuoteStatusUpdate(QuoteRequest $quote, ?string $customNote = null, ?string $quoteAmount = null, ?string $quoteDescription = null): bool
    {
        $recipientEmail = trim($quote->email ?? '');
        if (empty($recipientEmail)) {
            Log::warning("Cannot send quote status update for Quote #{$quote->id}: No email address provided.");
            return false;
        }

        try {
            $statusTitle = ucfirst($quote->status);
            $subject = "Quotation Details for Quote #{$quote->id} - Premium Building & Pest Inspections";

            $intro = match ($quote->status) {
                'contacted' => 'Our team has reviewed your quote request and our inspector has reached out to discuss your property inspection requirements.',
                'quoted' => 'Your inspection quote has been prepared. Based on your enquiry, please find the quotation details below:',
                'closed' => "Your quote request has been marked as completed/closed. Thank you for considering Premium Building & Pest Inspections.",
                default => "Your quote request status has been updated to {$statusTitle}.",
            };

            $fromAddress = self::getFromAddress();
            $fromName = self::getFromName();
            $recipientName = trim($quote->name ?? '') ?: 'Valued Client';

            Mail::send('emails.quote-notification', [
                'quote' => $quote,
                'subjectLine' => $subject,
                'introMessage' => $intro,
                'customMessage' => $customNote,
                'quoteAmount' => $quoteAmount ?: $quote->quote_amount,
                'quoteDescription' => $quoteDescription ?: ($quote->quote_description ?: $customNote),
            ], function ($message) use ($recipientEmail, $recipientName, $subject, $fromAddress, $fromName) {
                $message->to($recipientEmail, $recipientName)
                        ->from($fromAddress, $fromName)
                        ->replyTo($fromAddress, $fromName)
                        ->subject($subject);

                // Also BCC company emails so all admins always have a record and delivery confirmation
                self::applyAdminBcc($message, $recipientEmail);
            });

            Log::info("Quote status email sent to {$recipientEmail} for Quote #{$quote->id} (Status: {$quote->status})");
            return true;
        } catch (\Throwable $e) {
            Log::error("Failed to send quote status email to {$recipientEmail}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Send a custom email composed by admin directly to quote client.
     */
    public static function sendQuoteCustomEmail(QuoteRequest $quote, string $subject, string $messageContent): bool
    {
        if (empty($quote->email)) {
            return false;
        }

        try {
            $fromAddress = self::getFromAddress();
            $fromName = self::getFromName();

            Mail::send('emails.general-message', [
                'recipientName' => $quote->name,
                'subjectLine' => $subject,
                'introMessage' => "Regarding your quote inquiry (Ref #{$quote->id}):",
                'messageContent' => $messageContent,
                'referenceDetails' => [
                    'Quote Reference' => '#' . $quote->id,
                    'Requested Service' => $quote->service_type ?? 'General Inspection',
                    'Property' => $quote->property_address ?? 'Not specified',
                    'Status' => ucfirst($quote->status),
                ],
            ], function ($message) use ($quote, $subject, $fromAddress, $fromName) {
                $recipient = trim($quote->email);
                $message->to($recipient, $quote->name)
                        ->from($fromAddress, $fromName)
                        ->replyTo($fromAddress, $fromName)
                        ->subject($subject);
                self::applyAdminBcc($message, $recipient);
            });

            Log::info("Custom quote email sent to {$quote->email}");
            return true;
        } catch (\Throwable $e) {
            Log::error("Failed to send custom quote email to {$quote->email}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Send automatic confirmation when customer sends contact form inquiry.
     */
    public static function sendContactConfirmation(ContactMessage $contactMessage): bool
    {
        if (empty($contactMessage->email)) {
            return false;
        }

        try {
            $subject = 'We Received Your Message - Premium Building & Pest Inspections';
            $fromAddress = self::getFromAddress();
            $fromName = self::getFromName();

            Mail::send('emails.general-message', [
                'recipientName' => $contactMessage->name,
                'subjectLine' => $subject,
                'introMessage' => 'Thank you for getting in touch with Premium Building & Pest Inspections. We have received your inquiry and our support team will reply to you as soon as possible.',
                'messageContent' => "A copy of your message:\n\nSubject: {$contactMessage->subject}\n\n\"{$contactMessage->message}\"",
                'referenceDetails' => [
                    'Inquiry Ref' => '#' . $contactMessage->id,
                    'Date Received' => $contactMessage->australian_received_time_with_tz,
                ],
            ], function ($message) use ($contactMessage, $subject, $fromAddress, $fromName) {
                $recipient = trim($contactMessage->email);
                $message->to($recipient, $contactMessage->name)
                        ->from($fromAddress, $fromName)
                        ->replyTo($fromAddress, $fromName)
                        ->subject($subject);
                self::applyAdminBcc($message, $recipient);
            });

            Log::info("Contact confirmation email sent to {$contactMessage->email}");
            return true;
        } catch (\Throwable $e) {
            Log::error("Failed to send contact confirmation email to {$contactMessage->email}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Send email reply to a contact inquiry directly from Admin.
     */
    public static function sendContactReply(ContactMessage $contactMessage, string $subject, string $replyContent): bool
    {
        if (empty($contactMessage->email)) {
            return false;
        }

        try {
            $fromAddress = self::getFromAddress();
            $fromName = self::getFromName();

            Mail::send('emails.general-message', [
                'recipientName' => $contactMessage->name,
                'subjectLine' => $subject,
                'introMessage' => "In response to your inquiry regarding '{$contactMessage->subject}':",
                'messageContent' => $replyContent,
                'referenceDetails' => [
                    'Original Inquiry Ref' => '#' . $contactMessage->id,
                    'Original Subject' => $contactMessage->subject,
                ],
            ], function ($message) use ($contactMessage, $subject, $fromAddress, $fromName) {
                $recipient = trim($contactMessage->email);
                $message->to($recipient, $contactMessage->name)
                        ->from($fromAddress, $fromName)
                        ->replyTo($fromAddress, $fromName)
                        ->subject($subject);
                self::applyAdminBcc($message, $recipient);
            });

            Log::info("Admin reply email sent to {$contactMessage->email} for Message #{$contactMessage->id}");
            return true;
        } catch (\Throwable $e) {
            Log::error("Failed to send reply email to {$contactMessage->email}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Send automatic notification when a client submits & accepts an Inspection Agreement.
     * 1. Sends admin notification to premiumbapi@gmail.com with all agreement details.
     * 2. Sends confirmation email to client.
     */
    public static function sendAgreementNotification(InspectionAgreement $agreement): bool
    {
        try {
            $fromAddress = self::getFromAddress();
            $fromName = self::getFromName();
            $adminEmails = self::getAdminEmails();
            $customerEmail = trim($agreement->email ?? '');
            $customerName = trim($agreement->name ?? '') ?: 'Valued Client';

            // 1. Send Admin Notification to all admin addresses
            $adminSubject = 'New Inspection Agreement Submitted - ' . ($agreement->name ?: trim($agreement->first_name . ' ' . $agreement->last_name));

            Mail::send('emails.agreement-admin-notification', [
                'agreement' => $agreement,
                'subjectLine' => $adminSubject,
            ], function ($message) use ($customerEmail, $customerName, $adminSubject, $fromAddress, $fromName) {
                self::applyAdminRecipients($message, 'Ronak Gami');
                $message->from($fromAddress, $fromName)
                        ->replyTo($customerEmail ?: $fromAddress, $customerName)
                        ->subject($adminSubject);
            });

            Log::info("Inspection agreement admin notification dispatched for Agreement #{$agreement->id} to " . implode(', ', $adminEmails));

            // 2. Send Customer Confirmation directly to Customer
            if (!empty($customerEmail) && !self::isAdminEmail($customerEmail)) {
                $customerSubject = 'Pre-Engagement Inspection Agreement Confirmation - Premium Building & Pest Inspections';

                Mail::send('emails.agreement-customer-notification', [
                    'agreement' => $agreement,
                    'subjectLine' => $customerSubject,
                ], function ($message) use ($customerEmail, $customerName, $customerSubject, $fromAddress, $fromName) {
                    $message->to($customerEmail, $customerName)
                            ->from($fromAddress, $fromName)
                            ->replyTo($fromAddress, $fromName)
                            ->subject($customerSubject);
                });

                Log::info("Inspection agreement confirmation dispatched to client {$customerEmail} for Agreement #{$agreement->id}");
            }

            return true;
        } catch (\Throwable $e) {
            Log::error("Failed to dispatch agreement notification for Agreement #{$agreement->id}: " . $e->getMessage());
            return false;
        }
    }
}
