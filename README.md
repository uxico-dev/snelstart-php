# Snelstart B2B API

PHP client library to use the Snelstart B2B API.
[![Tests](https://github.com/uxico-dev/snelstart-php/actions/workflows/tests.yml/badge.svg?branch=master)](https://github.com/uxico-dev/snelstart-php/actions/workflows/tests.yml)

__Note that this library is not created, or maintained, by Snelstart.__

# Pre-word
This is a fork of [iwd-nl/snelstart-php](https://github.com/iwd-nl/snelstart-php) with extra connectors and fixes.

This library only supports version 2 of the API. Version 1 is no longer available at Snelstart. See [UPGRADE.md](UPGRADE.md) if you still use the classes for version 1.

# Installation
This fork is not on Packagist, so add the repository first. It keeps the name of the original package and requires PHP 7.2 or higher.
```bash
composer config repositories.snelstart-php vcs https://github.com/uxico-dev/snelstart-php
composer require iwd-nl/snelstart-php:dev-master
```

# Usage
Create an account at [https://b2bapi-developer.snelstart.nl/] and subscribe to 'Verkenning'. Obtain the Primary and Secondary key from your Profile and generate a key on the web interface of Snelstart under 'Maatwerk'. You are going to need these credentials for the next chapter.

## Authentication
Now that you have obtained the credentials you can start by connection the library to the API.
```php
$primaryKey = "<primary>";
$secondaryKey = "<secondary>";
$clientKey = "<maatwerksleutel>";

$bearerToken = new \SnelstartPHP\Secure\BearerToken\ClientKeyBearerToken($clientKey);
$accessTokenConnection = new \SnelstartPHP\Secure\AccessTokenConnection($bearerToken);
$accessToken = $accessTokenConnection->getToken();

$connection = new \SnelstartPHP\Secure\V2Connector(
    new \SnelstartPHP\Secure\ApiSubscriptionKey($primaryKey, $secondaryKey),
    $accessToken
);
```

_Please note that there is also a class named `SnelstartPHP\Secure\CachedAccessTokenConnection` for when you are done with developing. This will automatically take care of renewing expired access tokens. _

### Check if you are really authenticated
We implemented the `SnelstartPHP\Connector\V2\EchoConnector` to test to see if you are authenticated.

## Fetch data
For an example see ``var/doc/v2/inkoopboeking_find_all.php``

## Add data
For an example see ``var/doc/v2/inkoopboeking_add.php``

## Supported resources
Not all resources are currently implemented. Feel free to create a pull request.

# Links
- [https://b2bapi-developer.snelstart.nl/]