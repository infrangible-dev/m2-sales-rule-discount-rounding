<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\SalesRuleDiscountRounding\Model;

/**
 * Rounds a discount so that it can be divided by the quantity in whole cents.
 */
class Rounding
{
    public const FAVOR_CUSTOMER = 'customer';

    public const NEAREST = 'nearest';

    /** Differences below are caused by the calculation with floating point numbers. */
    private const PRECISION = 6;

    /**
     * Returns the rounded discount.
     *
     * @param float $amount
     * @param float $quantity
     * @param string $mode
     *
     * @return float
     */
    public function round(float $amount, float $quantity, string $mode): float
    {
        if ($amount <= 0 || $quantity < 1 || floor($quantity) !== $quantity) {
            return $amount;
        }

        // Magento rounds the discount to cents, so a single piece keeps the discount that it has without this module
        $cents = round(round($amount, 2) * 100 / $quantity, self::PRECISION);
        $cents = $mode === self::NEAREST ? round($cents) : ceil($cents);

        return round($cents * $quantity / 100, 2);
    }
}
