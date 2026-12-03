<?php

namespace Tests\Unit;

use App\Enums\OrderStatus;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class OrderStatusTest extends TestCase
{
    /**
     * @return array<string, array{OrderStatus, OrderStatus, bool}>
     */
    public static function transitions(): array
    {
        return [
            'pending to paid' => [OrderStatus::Pending, OrderStatus::Paid, true],
            'pending to cancelled' => [OrderStatus::Pending, OrderStatus::Cancelled, true],
            'pending to shipped' => [OrderStatus::Pending, OrderStatus::Shipped, false],
            'paid to shipped' => [OrderStatus::Paid, OrderStatus::Shipped, true],
            'shipped to completed' => [OrderStatus::Shipped, OrderStatus::Completed, true],
            'completed is final' => [OrderStatus::Completed, OrderStatus::Paid, false],
            'cancelled is final' => [OrderStatus::Cancelled, OrderStatus::Pending, false],
        ];
    }

    #[DataProvider('transitions')]
    public function test_status_transitions(OrderStatus $from, OrderStatus $to, bool $expected): void
    {
        $this->assertSame($expected, $from->canTransitionTo($to));
    }

    public function test_every_status_has_russian_label(): void
    {
        foreach (OrderStatus::cases() as $status) {
            $this->assertNotSame('', $status->label());
        }
    }
}
