<?php

namespace Tests\Unit;

use App\Support\Money;
use PHPUnit\Framework\TestCase;

class MoneyTest extends TestCase
{
    public function test_it_formats_cents_as_rubles_with_spaces(): void
    {
        $this->assertSame('1 234 ₽', Money::format(123400));
        $this->assertSame('0 ₽', Money::format(0));
        $this->assertSame('999 ₽', Money::format(99900));
    }
}
