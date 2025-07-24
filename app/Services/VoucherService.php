<?php

namespace App\Services;

use App\Models\Voucher;

class VoucherService
{
    public function isInvalid(Voucher $voucher): bool
    {
        return $this->getInvalidReason($voucher) !== null;
    }

    public function getInvalidReason(Voucher $voucher): ?string
    {
        if ($voucher->expiry_date && $voucher->expiry_date < now()) {
            return 'Voucher telah kadaluarsa';
        }
        if ($voucher->uses >= $voucher->max_uses) {
            return 'Batas penggunaan voucher telah tercapai';
        }
        // Tambah validasi lain jika perlu
        return null;
    }

    public function calculateDiscount(Voucher $voucher, float $sumEligible): float
    {
        if ($voucher->min_amount && $sumEligible < $voucher->min_amount) return 0;

        $discount = 0;
        if ($voucher->type == 'fixed') {
            $discount = $voucher->value;
        } elseif ($voucher->type == 'percentage') {
            $discount = ($sumEligible * $voucher->value) / 100;
        }

        return min($discount, $sumEligible);
    }
}
