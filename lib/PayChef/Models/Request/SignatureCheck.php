<?php

/**
 * The SignatureCheck request model
 *
 * @author    PayChef Development <info@paychef.com>
 * @copyright PayChef AG
 * @since     v1.5.0
 */

namespace PayChef\Models\Request;

use PayChef\Models\Base;
use PayChef\Models\Response\SignatureCheck as ResponseSignatureCheck;

/**
 * Class SignatureCheck
 *
 * @package PayChef\Models\Request
 */
class SignatureCheck extends Base
{
    /**
     * @return ResponseSignatureCheck
     */
    public function getResponseModel(): object
    {
        return new ResponseSignatureCheck();
    }
}
