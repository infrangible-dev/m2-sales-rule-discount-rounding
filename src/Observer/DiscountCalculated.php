<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\SalesRuleDiscountRounding\Observer;

use FeWeDev\Base\Variables;
use Infrangible\Core\Helper\Stores;
use Infrangible\SalesRuleDiscountRounding\Model\Rounding;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Quote\Model\Quote\Item\AbstractItem;
use Magento\SalesRule\Model\Rule\Action\Discount\Data;

/**
 * Rounds the discount of a cart price rule for an item, before Magento adds it to the item.
 */
class DiscountCalculated implements ObserverInterface
{
    private const CONFIG_PATH = 'infrangible_salesrulediscountrounding/general/';

    /**
     * @param Stores $storeHelper
     * @param Variables $variables
     * @param Rounding $rounding
     */
    public function __construct(
        protected Stores $storeHelper,
        protected Variables $variables,
        protected Rounding $rounding
    ) {
    }

    /**
     * Rounds the discount.
     *
     * @param Observer $observer
     *
     * @return void
     */
    public function execute(Observer $observer): void
    {
        $discount = $observer->getData('result');
        $item = $observer->getData('item');

        if (! $discount instanceof Data || ! $item instanceof AbstractItem) {
            return;
        }

        // carts can be calculated in the admin, so the store of the cart counts
        $storeId = $this->variables->intValue($item->getQuote()->getStoreId());

        if (! $this->storeHelper->getStoreConfigFlag(self::CONFIG_PATH . 'enabled', false, $storeId)) {
            return;
        }

        $mode = $this->variables->stringValueOrDefault(
            $this->storeHelper->getStoreConfig(self::CONFIG_PATH . 'mode', '', false, $storeId)
        );

        $quantity = (float)$item->getTotalQty();

        $discount->setAmount($this->rounding->round((float)$discount->getAmount(), $quantity, $mode));
        $discount->setBaseAmount($this->rounding->round((float)$discount->getBaseAmount(), $quantity, $mode));
        $discount->setOriginalAmount($this->rounding->round((float)$discount->getOriginalAmount(), $quantity, $mode));
        $discount->setBaseOriginalAmount(
            $this->rounding->round((float)$discount->getBaseOriginalAmount(), $quantity, $mode)
        );
    }
}
