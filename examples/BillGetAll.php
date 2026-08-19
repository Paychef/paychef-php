<?php

/**
 * Example for get all Bills
 *
 * @author    PayChef Development <info@paychef.com>
 * @copyright PayChef AG
 * @since     v2.0.0
 */

use PayChef\Models\Request\Bill;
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

try {
    $paychef = new PayChef($instanceName, $secret);
} catch (PayChefException $e) {
    print $e->getMessage();
    exit();
}

$bill = new Bill();
$bill->setOffset(1);
$bill->setLimit(5);

try {
    $response = $paychef->getAll($bill);
    var_dump($response);
} catch (PayChefException $e) {
    print $e->getMessage();
}
