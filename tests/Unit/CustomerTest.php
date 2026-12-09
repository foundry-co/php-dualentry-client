<?php

use FoundryCo\DualEntry\Resources\Data\Customer;
use FoundryCo\DualEntry\ValueObjects\Enums\SystemCurrencies;

function newCustomer(?SystemCurrencies $defaultCurrency = null): Customer
{
    return Customer::make(
        name: 'Acme',
        email: 'ap@acme.test',
        address: '1 Main St',
        country: 'US',
        phone: '555-123-4567',
        website: 'https://acme.test',
        defaultCurrency: $defaultCurrency,
    );
}

test('a default currency is sent on create', function () {
    expect(newCustomer(SystemCurrencies::Eur)->toWire())->toHaveKey('default_currency', 'EUR');
});

test('a missing default currency is left out of the payload', function () {
    expect(newCustomer()->toWire())->not->toHaveKey('default_currency');
});

test('default currency round-trips from the wire', function () {
    $customer = Customer::fromWire([
        'name' => 'Acme', 'email' => 'e', 'address' => 'a', 'country' => 'US',
        'phone' => 'p', 'website' => 'w', 'default_currency' => 'GBP',
    ]);

    expect($customer->defaultCurrency)->toBe(SystemCurrencies::Gbp);
});
