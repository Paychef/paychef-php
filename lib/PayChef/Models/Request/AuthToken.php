<?php

/**
 * The AuthToken request model
 *
 * @author    PayChef Development <info@paychef.com>
 * @copyright PayChef AG
 * @since     v1.1.0
 */

namespace PayChef\Models\Request;

use PayChef\Models\Base;
use PayChef\Models\Response\AuthToken as ResponseAuthToken;

/**
 * Class AuthToken
 *
 * @package PayChef\Models\Request
 */
class AuthToken extends Base
{
    protected int $userId = 0;

    /**
     * The user id of the user you want an auth token for
     */
    public function getUserId(): int
    {
        return $this->userId;
    }

    /**
     * Set the user id you would like to get an auth token for
     */
    public function setUserId(int $userId): void
    {
        $this->userId = $userId;
    }

    /**
     * @return ResponseAuthToken
     */
    public function getResponseModel(): object
    {
        return new ResponseAuthToken();
    }
}
