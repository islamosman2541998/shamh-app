<?php

namespace Tests\Unit;

use App\Support\Phone;
use PHPUnit\Framework\TestCase;

class PhoneTest extends TestCase
{
    public function test_display_groups_saudi_mobile(): void
    {
        $this->assertSame('+966 50 559 5750', Phone::display('+966505595750'));
    }

    public function test_display_leaves_unknown_formats_untouched(): void
    {
        $this->assertSame('12345', Phone::display('12345'));
    }
}
