<?php

namespace Tests\Unit;

use App\Enums\JenjangJabatanEnum;
use PHPUnit\Framework\TestCase;

class JenjangJabatanEnumTest extends TestCase
{
    public function test_ahli_muda_requires_four_aspects_at_level_two_or_above(): void
    {
        $this->assertTrue(JenjangJabatanEnum::AHLI_MUDA->meetsPassingThreshold([2, 2, 2, 2, 1]));
        $this->assertFalse(JenjangJabatanEnum::AHLI_MUDA->meetsPassingThreshold([2, 2, 2, 1, 1]));
    }

    public function test_ahli_madya_requires_four_aspects_at_level_three_or_above(): void
    {
        $this->assertTrue(JenjangJabatanEnum::AHLI_MADYA->meetsPassingThreshold([3, 3, 3, 3, 2]));
        $this->assertFalse(JenjangJabatanEnum::AHLI_MADYA->meetsPassingThreshold([3, 3, 3, 2, 2]));
    }
}
