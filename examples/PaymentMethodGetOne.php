<?php

/**
 * Example: PaymentMethod request model
 *
 * @author    PayChef Development <info@paychef.com>
 * @copyright PayChef AG
 * @since     v1.7.5
 */

use PayChef\Models\Request\PaymentMethod;
use PayChef\PayChef;
use PayChef\PayChefException;

spl_autoload_register(function ($class) {
    $root = dirname(__DIR__);
    $classFile = $root . '/lib/' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($classFile)) {
        require_once $classFile;
    }
});

// $instanceName is a part of the url where you access your paychef installation.
// https://{$instanceName}.paychef.com
$instanceName = 'YOUR_INSTANCE_NAME';

// $secret is the paychef secret for the communication between the applications
// if you think someone got your secret, just regenerate it in the paychef administration
$secret = 'YOUR_SECRET';

$paychef = new PayChef($instanceName, $secret);

$paymentMethod = new PaymentMethod();
$paymentMethod->setId('visa');
// $paymentMethod->setFilterCurrency('CHF');
// $paymentMethod->setFilterPaymentType('one-time');
// $paymentMethod->setFilterPsp(36);

try {
    $response = $paychef->getOne($paymentMethod);
    echo '<pre>';
    var_dump($response);
    echo '</pre>';
    exit();
} catch (PayChefException $e) {
    print $e->getMessage();
}
