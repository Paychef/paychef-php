<?php

/**
 * The QrCodeScan request model
 *
 * @author    PayChef Development <info@paychef.com>
 * @copyright PayChef AG
 * @since     v1.7.5
 */

namespace PayChef\Models\Request;

use PayChef\Models\Base;
use PayChef\Models\Response\QrCodeScan as ResponseQrCodeScan;

/**
 * QrCodeScan request class
 *
 * @package PayChef\Models\Request
 */
class QrCodeScan extends Base
{
    /** mandatory */
    protected string $sessionId;

    public function getSessionId(): string
    {
        return $this->sessionId;
    }

    public function setSessionId(string $sessionId): void
    {
        $this->sessionId = $sessionId;
    }

    /**
     * @return ResponseQrCodeScan
     */
    public function getResponseModel(): object
    {
        return new ResponseQrCodeScan();
    }
}
