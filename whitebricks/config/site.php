<?php
/**
 * WHITEBRICKS: site configuration (Phase 1).
 *
 * Nothing in this file is invented. Contact fields stay empty until the
 * project owner supplies real details. Empty values are handled gracefully:
 * the WhatsApp button falls back to the quotation page, and the footer
 * simply omits the phone and email lines.
 */

declare(strict_types=1);

return [
    'name'         => 'WHITEBRICKS',
    'default_lang' => 'sw', // Approved: Kiswahili is the default language.
    'languages'    => [
        'sw' => 'Kiswahili',
        'en' => 'English',
    ],

    // From the project brief.
    'location'     => 'Tanga, Tanzania',
    'founded_year' => 2010,

    // Set to a string such as '/whitebricks' if the site lives in a sub-folder.
    // Leave null to auto-detect from the web server.
    'base_path'    => null,

    'contact' => [
        // International format, digits only, no "+" (for example 255712345678).
        // Leave empty until the real WhatsApp Business number is confirmed.
        'whatsapp_number' => '',
        'phone'           => '',
        'email'           => '',
    ],
];
