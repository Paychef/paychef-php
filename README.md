# paychef-php SDK

## Overview

This is the official PHP client library for the PayChef API, supporting API version **1.0 - 1.11**. It enables easy integration with PayChef payment services from your PHP applications.

---

## Versioning

- This client library targets **PayChef API version 1.11**.
- Make sure to use the compatible library version to avoid compatibility issues.
- The current stable release is **2.0.0**, which requires PHP 8.0 or higher.

---

## Requirements

- **PHP version:** 8.0 or higher (recommended from version 2.0.0 onwards)
- **PHP modules:** cURL extension enabled

---

## Installation

### Using Composer (recommended)

If you do not have Composer installed, please visit [https://getcomposer.org/download/](https://getcomposer.org/download/) for installation instructions.

Add the PayChef SDK to your project via Composer:

```bash
composer require paychef/paychef
```

Alternatively, add this to your composer.json and run composer update:

```JSON
{
  "require": {
    "paychef/paychef": "^2.0"
  }
}
```

This will install the SDK and generate the necessary autoload files.

---

## Quick Start

1. Instantiate the PayChef client
    ```PHP
    $instance = 'your-instance-name'; // e.g., 'demo' for https://demo.paychef.com
    $apiSecret = 'your-api-secret';   // Find this in your PayChef instance admin panel

    $paychef = new \PayChef\PayChef($instance, $apiSecret);
    ```

2. Create a model object

    For example, to work with subscriptions:
    ```PHP
    use PayChef\Models\Request\Subscription;

    $subscription = new Subscription();
    $subscription->setId(1);
    ```

3. Call API methods

    For example, to cancel a subscription:
    ```PHP
    try {
        $response = $paychef->cancel($subscription);
        $subscriptionId = $response->getId();
    } catch (\PayChef\PayChefException $e) {
        // Handle errors
        echo 'Error Code: ' . $e->getCode() . PHP_EOL;
        echo 'Error Message: ' . $e->getMessage() . PHP_EOL;
    }
    ```

### Specifying the API Version

The PayChef PHP SDK constructor supports an optional `$version` parameter that allows you to specify the API version you want to use.

```PHP
$instance = 'your-instance-name';
$apiSecret = 'your-api-secret';

// Specify the API version explicitly (e.g., "1.8")
$apiVersion = '1.8';

$paychef = new \PayChef\PayChef(
    $instance,
    $apiSecret,
    \PayChef\Communicator::DEFAULT_COMMUNICATION_HANDLER,
    \PayChef\Communicator::API_URL_BASE_DOMAIN,
    $apiVersion   // specify the API version here
);
```

---

## Documentation and Support

For detailed information about the API endpoints and data models, please refer to the PayChef REST API documentation or contact PayChef support.

---

## License and Attribution

This SDK is released under the MIT License. It is based on the [payrexx-php](https://github.com/payrexx/payrexx-php) SDK, Copyright (c) 2014-2025 PAYREXX AG, used under the MIT License. See the [LICENSE](LICENSE) file for details.
