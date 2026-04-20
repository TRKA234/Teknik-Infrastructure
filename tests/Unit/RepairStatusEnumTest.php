<?php

namespace Tests\Unit;

use App\Enums\RepairStatus;
use PHPUnit\Framework\TestCase;

class RepairStatusEnumTest extends TestCase
{
    public function test_resolved_label(): void
    {
        $this->assertSame('Selesai (Alat Ready)', RepairStatus::Resolved->label());
    }

    public function test_label_for_null(): void
    {
        $this->assertSame('-', RepairStatus::labelFor(null));
    }

    public function test_allowed_values_contains_workflow(): void
    {
        $values = RepairStatus::allowedValues();
        $this->assertContains(RepairStatus::Troubleshooting->value, $values);
        $this->assertContains(RepairStatus::Resolved->value, $values);
    }
}
