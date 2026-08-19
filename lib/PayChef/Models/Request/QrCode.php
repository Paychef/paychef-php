<?php

/**
 * The QrCode request model
 *
 * @author    PayChef Development <info@paychef.com>
 * @copyright PayChef AG
 * @since     v1.7.5
 */

namespace PayChef\Models\Request;

use PayChef\Models\Base;
use PayChef\Models\Response\QrCode as ResponseQrCode;

/**
 * QrCode request class
 *
 * @package PayChef\Models\Request
 */
class QrCode extends Base
{
    /** mandatory */
    protected string $webshopUrl;

    public function getWebshopUrl(): string
    {
        return $this->webshopUrl;
    }

    public function setWebshopUrl(string $webshopUrl): void
    {
        $this->webshopUrl = $webshopUrl;
    }

    /**
     * @return ResponseQrCode
     */
    public function getResponseModel(): object
    {
        return new ResponseQrCode();
    }
}
