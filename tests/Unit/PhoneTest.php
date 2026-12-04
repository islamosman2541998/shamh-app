<?php

namespace Tests\Unit;

use App\Support\Phone;
use PHPUnit\Framework\Attributes\DataProvider;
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

    #[DataProvider('valid')]
    public function test_normalize_accepts_common_saudi_formats(string $raw): void
    {
        $this->assertSame('+966505595750', Phone::normalize($raw));
    }

    public static function valid(): array
    {
        return [['0505595750'], ['505595750'], ['966505595750'], ['+966505595750'], ['00966505595750'], ['٠٥٠ ٥٥٩ ٥٧٥٠'], ['050-559-5750'], ['(050) 559 5750'], ['۰۵۰۵۵۹۵۷۵۰'], [' +966 50 559 5750 ']];
    }

    public function test_normalize_rejects_landline_short_and_foreign(): void
    {
        $this->assertNull(Phone::normalize('0112345678'));
        $this->assertNull(Phone::normalize('05055'));
        $this->assertNull(Phone::normalize('+201005595750'));
        $this->assertNull(Phone::normalize(''));
    }
}
