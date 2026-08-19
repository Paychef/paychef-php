<?php

/**
 * The Page response model
 *
 * @author    PayChef Development <info@paychef.com>
 * @copyright PayChef AG
 * @since     v1.0
 */

namespace PayChef\Models\Response;

/**
 * Class Page
 *
 * @package PayChef\Models\Response
 */
class Page extends \PayChef\Models\Request\Page
{
    protected int $createdAt = 0;

    public function getCreatedDate(): int
    {
        return $this->createdAt;
    }

    public function setCreatedDate(int $createdAt): void
    {
        $this->createdAt = $createdAt;
    }

    public function setFields(array $fields): void
    {
        $this->fields = $fields;
    }
}
