<?php

if (!defined('ABSPATH')) {
    exit;
}


/**
 * Returns a clean decimal value from stored currency text.
 */
function malak_core_decimal($value) {
    return (float) preg_replace('/[^0-9.]/', '', (string) $value);
}


/**
 * Returns a sanitized date in Y-m-d format.
 */
function malak_core_date($value) {
    $value = sanitize_text_field((string) $value);

    if (!$value) {
        return '';
    }

    $timestamp = strtotime($value);

    return $timestamp ? gmdate('Y-m-d', $timestamp) : '';
}


/**
 * Checks whether the current user may manage Malak operations.
 */
function malak_core_user_can_manage() {
    return current_user_can('manage_options');
}


/**
 * Formats a Namibia dollar amount.
 */
function malak_core_money($amount) {
    return 'N$' . number_format(malak_core_decimal($amount), 2);
}