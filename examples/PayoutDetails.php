<?php

/**
 * Example: Payout request model
 *
 * @author    PayChef Development <info@paychef.com>
 * @copyright PayChef AG
 * @since     v1.8.4
 */

use PayChef\Models\Request\Payout;
use PayChef\PayChef;
use PayChef\PayChefException;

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

$paychef = new PayChef($instanceName, $secret);

$payout = new Payout();
$payout->setUuid('YOUR_UUID');

try {
    $response = $paychef->details($payout);
    var_dump($response);
} catch (PayChefException $e) {
    print $e->getMessage();
}
