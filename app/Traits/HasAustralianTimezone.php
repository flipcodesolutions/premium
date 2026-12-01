<?php

namespace App\Traits;

use Carbon\Carbon;

trait HasAustralianTimezone
{
    /**
     * Get the configured Australian display timezone.
     */
    public static function australianTimezone(): string
    {
        return config('app.display_timezone', 'Australia/Melbourne');
    }

    /**
     * Convert any Carbon/datetime value (or now) to Australian timezone.
     */
    public function toAustralianTime($dateTime = null): ?Carbon
    {
        $tz = self::australianTimezone();

        if ($dateTime === null) {
            return Carbon::now($tz);
        }

        return Carbon::parse($dateTime)->copy()->setTimezone($tz);
    }

    /**
     * Get created_at converted to the Australian timezone.
     */
    public function getCreatedAtAustraliaAttribute(): ?Carbon
    {
        if (!$this->created_at) {
            return null;
        }

        return $this->created_at->copy()->setTimezone(self::australianTimezone());
    }

    /**
     * Get formatted Australian received time (e.g. "13 Oct 2026, 09:36 PM").
     */
    public function getAustralianReceivedTimeAttribute(): string
    {
        $dt = $this->created_at_australia;

        return $dt ? $dt->format('d M Y, h:i A') : 'N/A';
    }

    /**
     * Get formatted Australian received time with timezone abbreviation (e.g. "13 Oct 2026, 09:36 PM AEDT").
     */
    public function getAustralianReceivedTimeWithTzAttribute(): string
    {
        $dt = $this->created_at_australia;

        return $dt ? $dt->format('d M Y, h:i A T') : Carbon::now(self::australianTimezone())->format('d M Y, h:i A T');
    }

    /**
     * Get Australian timezone abbreviation (e.g. "AEDT" or "AEST").
     */
    public function getAustralianTimezoneAbbrAttribute(): string
    {
        $dt = $this->created_at_australia ?? Carbon::now(self::australianTimezone());

        return $dt->format('T');
    }
}
