<?php

/**
 * This class is a template for all communication handler classes.
 *
 * @author    PayChef Development <info@paychef.com>
 * @copyright PayChef AG
 * @since     v1.0
 */

namespace PayChef\CommunicationAdapter;

/**
 * Class AbstractCommunication
 * @package PayChef\CommunicationAdapter
 */
abstract class AbstractCommunication
{
    /**
     * Perform an API request
     */
    abstract public function requestApi(
        string $apiUrl,
        array $params = [],
        string $method = 'POST',
        array $httpHeader = []
    ): array;
}
