<?php

return [
    "_encodeURIComponent" => function ($fail, $succeed, $input) {
        try {
            if (!mb_check_encoding($input, "UTF-8")) {
                return $fail(new \Exception("URI malformed"));
            }
            return $succeed(rawurlencode($input));
        } catch (\Throwable $e) {
            return $fail($e);
        }
    },

    "_decodeURIComponent" => function ($fail, $succeed, $input) {
        try {
            if (\preg_match("/%(?![0-9A-Fa-f]{2})/", $input) === 1) {
                return $fail(new \Exception("URI malformed"));
            }
            $decoded = \rawurldecode($input);
            if (!\mb_check_encoding($decoded, "UTF-8")) {
                return $fail(new \Exception("URI malformed"));
            }
            return $succeed($decoded);
        } catch (\Throwable $e) {
            return $fail($e);
        }
    },

    "_encodeFormURLComponent" => function ($fail, $succeed, $input) {
        try {
            if (!\mb_check_encoding($input, "UTF-8")) {
                return $fail(new \Exception("URI malformed"));
            }
            return $succeed(\str_replace("%20", "+", \rawurlencode($input)));
        } catch (\Throwable $e) {
            return $fail($e);
        }
    },

    "_decodeFormURLComponent" => function ($fail, $succeed, $input) {
        try {
            if (\preg_match("/%(?![0-9A-Fa-f]{2})/", $input) === 1) {
                return $fail(new \Exception("URI malformed"));
            }
            $decoded = \rawurldecode(\str_replace("+", " ", $input));
            if (!\mb_check_encoding($decoded, "UTF-8")) {
                return $fail(new \Exception("URI malformed"));
            }
            return $succeed($decoded);
        } catch (\Throwable $e) {
            return $fail($e);
        }
    },

    "_encodeURI" => function ($fail, $succeed, $input) {
        try {
            if (!\mb_check_encoding($input, "UTF-8")) {
                return $fail(new \Exception("URI malformed"));
            }
            $reserved = [
                "%21" => "!",
                "%2A" => "*",
                "%27" => "'",
                "%28" => "(",
                "%29" => ")",
                "%3B" => ";",
                "%2F" => "/",
                "%3F" => "?",
                "%3A" => ":",
                "%40" => "@",
                "%26" => "&",
                "%3D" => "=",
                "%2B" => "+",
                "%24" => '$',
                "%2C" => ",",
                "%23" => "#",
                "%5B" => "[",
                "%5D" => "]",
            ];
            return $succeed(\strtr(\rawurlencode($input), $reserved));
        } catch (\Throwable $e) {
            return $fail($e);
        }
    },

    "_decodeURI" => function ($fail, $succeed, $input) {
        try {
            if (\preg_match("/%(?![0-9A-Fa-f]{2})/", $input) === 1) {
                return $fail(new \Exception("URI malformed"));
            }
            $reserved = [
                "3b" => true,
                "2f" => true,
                "3f" => true,
                "3a" => true,
                "40" => true,
                "26" => true,
                "3d" => true,
                "2b" => true,
                "24" => true,
                "2c" => true,
                "23" => true,
            ];
            $protected = \preg_replace_callback(
                "/%([0-9A-Fa-f]{2})/",
                function ($m) use ($reserved) {
                    return isset($reserved[\strtolower($m[1])])
                        ? "%25" . $m[1]
                        : $m[0];
                },
                $input,
            );
            $decoded = \rawurldecode($protected);
            if (!\mb_check_encoding($decoded, "UTF-8")) {
                return $fail(new \Exception("URI malformed"));
            }
            return $succeed($decoded);
        } catch (\Throwable $e) {
            return $fail($e);
        }
    },
];
