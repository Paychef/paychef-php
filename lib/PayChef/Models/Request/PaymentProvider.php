<?php

/**
 * The PaymentProvider request model.
 *
 * @author    PayChef Development <info@paychef.com>
 * @copyright PayChef AG
 * @since     v1.5.5
 */

namespace PayChef\Models\Request;

use PayChef\Models\Base;
use PayChef\Models\Response\PaymentProvider as ResponsePaymentProvider;

/**
 * Class PaymentProvider
 *
 * @package PayChef\Models\Request
 */
class PaymentProvider extends Base
{
    protected string $name;
    protected array $paymentMethods;
    protected array $activePaymentMethods;

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getPaymentMethods(): array
    {
        return $this->paymentMethods;
    }

    public function setPaymentMethods(array $paymentMethods): void
    {
        $this->paymentMethods = $paymentMethods;
    }

    public function getActivePaymentMethods(): array
    {
        return $this->activePaymentMethods;
    }

    public function setActivePaymentMethods(array $activePaymentMethods): void
    {
        $this->activePaymentMethods = $activePaymentMethods;
    }

    /**
     * @return ResponsePaymentProvider
     */
    public function getResponseModel(): object
    {
        return new ResponsePaymentProvider();
    }
}
