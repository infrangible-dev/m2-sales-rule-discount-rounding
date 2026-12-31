# Infrangible Sales Rule Discount Rounding

Rounds the discounts of cart price rules so that every single piece of an item has the same discount in whole cents.

Magento calculates the discount for the whole row. A discount of 1.00 for three pieces is 0.3333 for each piece. ERP and
fulfillment systems that expect a discounted price per piece cannot represent that, so their invoices differ from the
order by a cent. The same happens with partial shipments and refunds.

## Example

Three pieces at 9.99 with a discount of 10.00 for the row:

|                          | Discount per piece | Discount of the row |
|--------------------------|--------------------|---------------------|
| Magento                  | 3.3333             | 10.00               |
| In favor of the customer | 3.34               | 10.02               |
| To the nearest cent      | 3.33               | 9.99                |

## How it works

- The discount is rounded for each item and each cart price rule, before Magento calculates the taxes. All totals, the
  order, invoices and refunds use the rounded discount.
- **In favor of the customer** (default): the discount is never lower than the rule promises. It can be higher by less
  than one cent for each piece.
- **To the nearest cent:** the difference is smaller on average, but the discount can be lower than promised, for example
  9.99 instead of a voucher of 10.00.
- A discount that can be divided does not change. A discount never exceeds the price of the item.
- With several currencies, the amounts in the base currency are rounded in the same way.
- Quantities with decimals, for example 1.5 kg, are not rounded. The discount of the shipping costs does not change.

## Configuration

Stores > Configuration > Infrangible Solutions > Discount Rounding, per website. The module is disabled by default.

| Setting  | Default                  |
|----------|--------------------------|
| Enabled  | No                       |
| Rounding | In favor of the customer |

Existing orders do not change.

## Requirements

- Magento Open Source or Adobe Commerce 2.4.6 or newer
- PHP 8.1 or newer

## Installation

```bash
composer require infrangible/m2-sales-rule-discount-rounding
bin/magento module:enable Infrangible_SalesRuleDiscountRounding
bin/magento setup:upgrade
```

In production mode, also run `bin/magento setup:di:compile`.

## License

Infrangible Sales Rule Discount Rounding is licensed under the MIT License - see the LICENSE file for details.
