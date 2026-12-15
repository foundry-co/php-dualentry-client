<?php

use FoundryCo\DualEntry\Resources\Data\Bill;
use FoundryCo\DualEntry\Resources\Data\Customer;
use FoundryCo\DualEntry\Resources\Data\PurchaseOrder;
use FoundryCo\DualEntry\Resources\Data\Vendor;
use FoundryCo\DualEntry\ValueObjects\RecordClassification;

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

test('purchase order uses the PO prefix', function () {
    $order = PurchaseOrder::fromWire([
        'date' => '2026-01-15',
        'company_id' => 1,
        'vendor_id' => 2,
        'currency_iso_4217_code' => 'USD',
        'exchange_rate' => '1',
        'memo' => 'm',
        'number' => 12,
    ]);

    expect($order::idPrefix())->toBe('PO')
        ->and($order->displayId())->toBe('PO-12');
});

test('record classification sends names on the wire', function () {
    $classification = new RecordClassification(id: 1, name: 'Business Unit', lineId: 2, lineName: 'Media');

    expect($classification->toWire())->toBe(['id' => 1, 'name' => 'Business Unit', 'line_id' => 2, 'line_name' => 'Media']);
});
