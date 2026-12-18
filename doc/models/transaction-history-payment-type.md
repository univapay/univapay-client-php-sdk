
# Transaction History Payment Type

The payment method used for the underlying charge.

## Enumeration

`TransactionHistoryPaymentType`

## Fields

| Name |
|  --- |
| `CARD` |
| `KONBINI` |
| `APPLE_PAY` |
| `PAIDY` |
| `ONLINE` |
| `BANK_TRANSFER` |

## Example

```php
use UnivaPay\Models\TransactionHistoryPaymentType;

$transactionHistoryPaymentType = TransactionHistoryPaymentType::APPLE_PAY;
```

