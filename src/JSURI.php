<?php
declare(strict_types=1);

const ENCODE_URI_RESERVED = [
    '%21' => '!',
    '%2A' => '*',
    '%27' => "'",
    '%28' => '(',
    '%29' => ')',
    '%3B' => ';',
    '%2F' => '/',
    '%3F' => '?',
    '%3A' => ':',
    '%40' => '@',
    '%26' => '&',
    '%3D' => '=',
    '%2B' => '+',
    '%24' => '$',
    '%2C' => ',',
    '%23' => '#',
    '%5B' => '[',
    '%5D' => ']',
];

const DECODE_URI_RESERVED = [
    '3b' => true,
    '2f' => true,
    '3f' => true,
    '3a' => true,
    '40' => true,
    '26' => true,
    '3d' => true,
    '2b' => true,
    '24' => true,
    '2c' => true,
    '23' => true,
];

function _encodeURIComponent(callable $fail, callable $succeed, string $input): mixed
{
    try {
        if (!\mb_check_encoding($input, 'UTF-8')) {
            return $fail('URI malformed');
        }
        return $succeed(\rawurlencode($input));
    } catch (\Throwable $e) {
        return $fail($e->getMessage());
    }
}

function _decodeURIComponent(callable $fail, callable $succeed, string $input): mixed
{
    try {
        if (\preg_match('/%(?![0-9A-Fa-f]{2})/', $input) === 1) {
            return $fail('URI malformed');
        }
        $decoded = \rawurldecode($input);
        if (!\mb_check_encoding($decoded, 'UTF-8')) {
            return $fail('URI malformed');
        }
        return $succeed($decoded);
    } catch (\Throwable $e) {
        return $fail($e->getMessage());
    }
}

function _encodeFormURLComponent(callable $fail, callable $succeed, string $input): mixed
{
    try {
        if (!\mb_check_encoding($input, 'UTF-8')) {
            return $fail('URI malformed');
        }
        return $succeed(\str_replace('%20', '+', \rawurlencode($input)));
    } catch (\Throwable $e) {
        return $fail($e->getMessage());
    }
}

function _decodeFormURLComponent(callable $fail, callable $succeed, string $input): mixed
{
    try {
        if (\preg_match('/%(?![0-9A-Fa-f]{2})/', $input) === 1) {
            return $fail('URI malformed');
        }
        $decoded = \rawurldecode(\str_replace('+', ' ', $input));
        if (!\mb_check_encoding($decoded, 'UTF-8')) {
            return $fail('URI malformed');
        }
        return $succeed($decoded);
    } catch (\Throwable $e) {
        return $fail($e->getMessage());
    }
}

function _encodeURI(callable $fail, callable $succeed, string $input): mixed
{
    try {
        if (!\mb_check_encoding($input, 'UTF-8')) {
            return $fail('URI malformed');
        }
        return $succeed(\strtr(\rawurlencode($input), ENCODE_URI_RESERVED));
    } catch (\Throwable $e) {
        return $fail($e->getMessage());
    }
}

function _decodeURI(callable $fail, callable $succeed, string $input): mixed
{
    try {
        if (\preg_match('/%(?![0-9A-Fa-f]{2})/', $input) === 1) {
            return $fail('URI malformed');
        }
        $protected = \preg_replace_callback(
            '/%([0-9A-Fa-f]{2})/',
            static fn(array $m): string => isset(DECODE_URI_RESERVED[\strtolower($m[1])])
                ? '%25' . $m[1]
                : $m[0],
            $input,
        );
        if ($protected === null) {
            return $fail('URI malformed');
        }
        $decoded = \rawurldecode($protected);
        if (!\mb_check_encoding($decoded, 'UTF-8')) {
            return $fail('URI malformed');
        }
        return $succeed($decoded);
    } catch (\Throwable $e) {
        return $fail($e->getMessage());
    }
}
