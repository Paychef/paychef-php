<?php

/**
 * The PayChef Exception for any exception occurred during the API process
 *
 * @author    PayChef Development <info@paychef.com>
 * @copyright PayChef AG
 * @since     v1.0
 */

namespace PayChef;

use Exception;

/**
 * Class PayChefException
 *
 * @package PayChef
 */
class PayChefException extends Exception
{
    private string $reason = '';

    public function getReason(): string
    {
        return $this->reason;
    }

    public function setReason(string $reason = ''): void
    {
        $this->reason = $reason;
    }
}
