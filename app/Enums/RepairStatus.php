<?php

namespace App\Enums;

/**
 * Status perbaikan breakdown — diselaraskan dengan alur operator (modal update).
 * Nilai legacy `reported` tetap didukung untuk data lama.
 */
enum RepairStatus: string
{
    case Reported = 'reported';
    case Troubleshooting = 'troubleshooting';
    case WorkOrder = 'work_order';
    case OrderPart = 'order_part';
    case OnProgress = 'on_progress';
    case Testing = 'testing';
    case Resolved = 'resolved';

    public function label(): string
    {
        return match ($this) {
            self::Reported => 'Dilaporkan',
            self::Troubleshooting => 'Identifikasi / Trouble Shoot',
            self::WorkOrder => 'Berita Acara / Work Order',
            self::OrderPart => 'Proses PR / PO / Order Part',
            self::OnProgress => 'Pekerjaan Berlangsung',
            self::Testing => 'Commissioning Test',
            self::Resolved => 'Selesai (Alat Ready)',
        };
    }

    /** Urutan untuk dropdown (workflow umum). */
    public static function workflowCases(): array
    {
        return [
            self::Troubleshooting,
            self::WorkOrder,
            self::OrderPart,
            self::OnProgress,
            self::Testing,
            self::Resolved,
        ];
    }

    /** Semua nilai yang boleh disimpan (termasuk legacy). */
    public static function allowedValues(): array
    {
        return array_map(fn(self $c) => $c->value, self::cases());
    }

    public static function labelFor(?string $value): string
    {
        if ($value === null || $value === '') {
            return '-';
        }

        $case = self::tryFrom($value);

        return $case ? $case->label() : ucwords(str_replace('_', ' ', $value));
    }

    public function isResolved(): bool
    {
        return $this === self::Resolved;
    }
}
