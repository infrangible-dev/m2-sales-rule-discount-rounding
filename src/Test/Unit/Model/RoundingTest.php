<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\SalesRuleDiscountRounding\Test\Unit\Model;

use Infrangible\SalesRuleDiscountRounding\Model\Rounding;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Tests rounding the discounts.
 */
class RoundingTest extends TestCase
{
    /**
     * The discount can be divided by the quantity in whole cents.
     *
     * @param float $amount
     * @param float $quantity
     * @param float $favorCustomer
     * @param float $nearest
     *
     * @dataProvider getAmounts
     * @return void
     */
    #[DataProvider('getAmounts')]
    public function testRound(float $amount, float $quantity, float $favorCustomer, float $nearest): void
    {
        $rounding = new Rounding();

        $this->assertSame($favorCustomer, $rounding->round($amount, $quantity, Rounding::FAVOR_CUSTOMER));
        $this->assertSame($nearest, $rounding->round($amount, $quantity, Rounding::NEAREST));
    }

    /**
     * Returns the discount, the quantity and the expected discounts of both modes.
     *
     * @return array<string, array{float, float, float, float}>
     */
    public static function getAmounts(): array
    {
        return [
            'three pieces'     => [10.0, 3.0, 10.02, 9.99],
            'seven pieces'     => [1.0, 7.0, 1.05, 0.98],
            'divisible'        => [0.3, 3.0, 0.3, 0.3],
            'one piece'        => [0.991, 1.0, 0.99, 0.99],
            'less than a cent' => [0.01, 3.0, 0.03, 0.0],
            'decimal quantity' => [1.0, 1.5, 1.0, 1.0],
            'quantity below 1' => [1.0, 0.0, 1.0, 1.0],
            'without discount' => [0.0, 3.0, 0.0, 0.0]
        ];
    }
}
