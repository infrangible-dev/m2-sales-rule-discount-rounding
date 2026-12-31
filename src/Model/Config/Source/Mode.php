<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\SalesRuleDiscountRounding\Model\Config\Source;

use Infrangible\SalesRuleDiscountRounding\Model\Rounding;
use Magento\Framework\Data\OptionSourceInterface;

/**
 * The directions of the rounding.
 */
class Mode implements OptionSourceInterface
{
    /**
     * Returns the options.
     *
     * @return array
     * @phpstan-return array<int, array{value: string, label: string}>
     */
    public function toOptionArray(): array
    {
        return [
            ['value' => Rounding::FAVOR_CUSTOMER, 'label' => __('In favor of the customer')->render()],
            ['value' => Rounding::NEAREST, 'label' => __('To the nearest cent')->render()]
        ];
    }
}
