<?php

/**
 * Example: Transaction request model
 *
 * @author    PayChef Development <info@paychef.com>
 * @copyright PayChef AG
 * @since     v1.5.0
 */

spl_autoload_register(function($class) {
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

$paychef = new \PayChef\PayChef($instanceName, $secret);

$transaction = new \PayChef\Models\Request\Transaction();
$transaction->setFilterDatetimeUtcGreaterThan(new \DateTime('2019-12-01 00:00:00'));
$transaction->setFilterDatetimeUtcLessThan(new \DateTime('2020-10-01 00:00:00'));
$transaction->getFilterMyTransactionsOnly(true);
$transaction->setOrderByTime('ASC');
$transaction->setOffset(40);
$transaction->setLimit(20);

try {
    $response = $paychef->getAll($transaction);
    var_dump($response);
} catch (\PayChef\PayChefException $e) {
    print $e->getMessage();
}
