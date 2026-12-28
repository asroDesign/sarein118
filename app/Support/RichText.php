<?php

namespace App\Support;

class RichText
{
    /** Keep only basic editor formatting and remove all user supplied attributes. */
    public static function sanitize($value)
    {
        $html = strip_tags((string) $value, '<p><br><strong><b><em><i><u><ul><ol><li><blockquote><h2><h3>');

        return preg_replace_callback('/<(\/?)(p|br|strong|b|em|i|u|ul|ol|li|blockquote|h2|h3)\b[^>]*>/i', function ($match) {
            return '<' . $match[1] . strtolower($match[2]) . '>';
        }, $html);
    }
}
