<?php

namespace App\Foundation\Bootstrap;

use Illuminate\Foundation\Bootstrap\HandleExceptions as BaseHandleExceptions;

/**
 * PHP 8.1/8.2 compatibility shim for Laravel 7.
 *
 * PHP 8.1+ requires ArrayAccess, Countable, and Iterator implementations to
 * declare compatible return types. Laravel 7 vendor classes do not, which
 * causes E_WARNING being converted to ErrorException by the base handler.
 * This override suppresses those warnings from vendor code only.
 */
class HandleExceptions extends BaseHandleExceptions
{
    public function handleError($level, $message, $file = '', $line = 0, $context = [])
    {
        if ($this->isPhp82VendorCompatibilityWarning($level, $message, $file)) {
            return;
        }

        parent::handleError($level, $message, $file, $line, $context);
    }

    private function isPhp82VendorCompatibilityWarning($level, $message, $file)
    {
        // Only act on deprecation/warning levels
        if ($level !== E_WARNING && $level !== E_DEPRECATED) {
            return false;
        }

        // Only suppress errors originating from vendor code
        if (strpos($file, DIRECTORY_SEPARATOR . 'vendor' . DIRECTORY_SEPARATOR) === false) {
            return false;
        }

        // Suppress ALL deprecations from vendor — Laravel 7 was not built for PHP 8.1/8.2.
        // Common cases: null passed to rtrim/ltrim/trim/strlen, interface return-type
        // incompatibilities, dynamic property deprecations, etc.
        if ($level === E_DEPRECATED) {
            return true;
        }

        // Suppress E_WARNING only for known PHP 8.2 interface-compatibility issues
        $interfaceKeywords = [
            'ArrayAccess',
            'Countable',
            'ReturnTypeWillChange',
            'Iterator',
            'IteratorAggregate',
            'Serializable',
        ];

        foreach ($interfaceKeywords as $keyword) {
            if (strpos($message, $keyword) !== false) {
                return true;
            }
        }

        return false;
    }
}
