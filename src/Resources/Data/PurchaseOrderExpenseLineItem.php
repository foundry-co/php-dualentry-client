<?php

namespace FoundryCo\DualEntry\Resources\Data;

use FoundryCo\DualEntry\Resources\Data\Concerns\ImmutableAttributes;
use FoundryCo\DualEntry\ValueObjects\RecordClassification;

/**
 * An account-based (non-item) purchase order line.
 *
 * @method $this withPosition(int $position)
 * @method $this withAccountId(int $accountId)
 * @method $this withExpenseDescription(string $expenseDescription)
 * @method $this withQuantity(string $quantity)
 * @method $this withRate(string $rate)
 * @method $this withClassifications(array $classifications)
 * @method $this withId(?int $id)
 * @method $this withAmount(?string $amount)
 */
final class PurchaseOrderExpenseLineItem
{
    use ImmutableAttributes;

    public function __construct(
        public readonly int $position,
        public readonly int $accountId,
        public readonly string $expenseDescription,
        public readonly string $quantity,
        public readonly string $rate,
        /** @var array<int, RecordClassification> */
        public readonly array $classifications = [],
        public readonly ?int $id = null,
        public readonly ?string $amount = null,
    ) {}

    public static function fromWire(array $data): self
    {
        return new self(
            position: $data['position'],
            accountId: $data['account_id'],
            expenseDescription: $data['expense_description'] ?? '',
            quantity: $data['quantity'],
            rate: $data['rate'],
            classifications: array_map(static fn (array $row): RecordClassification => RecordClassification::fromWire($row), $data['classifications'] ?? []),
            id: $data['id'] ?? null,
            amount: $data['amount'] ?? null,
        );
    }

    public function toWire(): array
    {
        return array_filter([
            'position' => $this->position,
            'account_id' => $this->accountId,
            'expense_description' => $this->expenseDescription,
            'quantity' => $this->quantity,
            'rate' => $this->rate,
            'classifications' => array_map(static fn (RecordClassification $row): array => $row->toWire(), $this->classifications),
            'id' => $this->id,
        ], static fn (mixed $value): bool => $value !== null);
    }
}
