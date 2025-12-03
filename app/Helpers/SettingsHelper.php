<?php

namespace App\Helpers;

use App\Models\Setting;

class SettingsHelper
{
    /**
     * Get setting value
     */
    public static function get($key, $default = null)
    {
        return Setting::get($key, $default);
    }

    /**
     * Get firm name
     */
    public static function firmName()
    {
        return self::get('firm_name', 'Law Firm Management');
    }

    /**
     * Get firm logo URL
     */
    public static function firmLogo()
    {
        $logo = self::get('firm_logo');
        return $logo ? asset('storage/' . $logo) : null;
    }

    /**
     * Get mail from name
     */
    public static function mailFromName()
    {
        return self::get('mail_from_name', 'Law Firm Management');
    }

    /**
     * Get mail from email
     */
    public static function mailFromEmail()
    {
        return self::get('mail_from_email', 'noreply@lawfirm.com');
    }
}

