<?php

use FoundryCo\DualEntry\Resources\Data\Bill;
use FoundryCo\DualEntry\Resources\Data\Customer;
use FoundryCo\DualEntry\Resources\Data\Vendor;

function vendorWithId(?int $id): Vendor
{
    return Vendor::fromWire([
        'is_active' => true,
        'vendor_type' => 'x',
        'name' => 'n',
        'email' => 'e',
        'phone' => 'p',
        'website' => 'w',
        'id' => $id,
    ]);
}

test('vendor uses the VN prefix', function () {
    expect(vendorWithId(42)->displayId())->toBe('VN-42');
});

test('a missing identifier returns null', function () {
    expect(vendorWithId(null)->displayId())->toBeNull();
});

test('a class without a prefix defaults to XX', function () {
    expect(Customer::idPrefix())->toBe('XX')
        ->and(Vendor::idPrefix())->toBe('VN');
});

test('bill uses the BI prefix', function () {
    $bill = Bill::fromWire(['date' => '2026-01-15', 'number' => 7]);

    expect(Bill::idPrefix())->toBe('BI')
        ->and($bill->displayId())->toBe('BI-7');
});
