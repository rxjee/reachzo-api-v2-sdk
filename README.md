# Reachzo API v2 SDK (PHP, Python, Node.js)

Official zero-dependency API v2 client libraries and code examples for **[Reachzo](https://reachzo.online)** — India's automated INR (₹) wholesale SMM panel with instant Razorpay UPI (0% extra fee), drip-feed scheduling, and standard SMM API v2 support.

- **Website:** https://reachzo.online
- **API Endpoint:** `https://reachzo.online/api/v2`
- **Currency:** Native INR (`₹`)
- **Support:** Dashboard Support Ticket or `support@reachzo.online`

---

## Supported API v2 Actions

| Action | Description | Required Parameters |
| --- | --- | --- |
| `services` | List all active services with live INR rates, min/max limits, drip-feed & refill flags | `key`, `action=services` |
| `add` | Place a standard, custom-comments, or drip-feed order | `key`, `action=add`, `service`, `link`, `quantity` *(optional: `runs`, `interval`, `comments`)* |
| `status` | Check status, start count, charge & remains for 1 order or up to 100 comma-separated orders | `key`, `action=status`, `order` *(or `orders=101,102`)* |
| `balance` | Fetch your current Reachzo wallet balance in INR | `key`, `action=balance` |
| `refill` | Request a refill on an eligible completed order | `key`, `action=refill`, `order` |
| `refill_status` | Check status of a submitted refill request | `key`, `action=refill_status`, `refill` |
| `cancel` | Request cancellation on a cancel-eligible active order | `key`, `action=cancel`, `order` |

---

## Quick Start

Generate your API key from **Reachzo Dashboard → API** after signing in at [reachzo.online](https://reachzo.online), then set it as an environment variable (`REACHZO_API_KEY`).

### 1. PHP (Zero Dependencies — PHP 8.0+ with cURL)

```php
<?php
require_once __DIR__ . '/ReachzoClient.php';

$client = new ReachzoClient(getenv('REACHZO_API_KEY') ?: 'YOUR_API_KEY');

// 1. Check INR wallet balance
$balance = $client->balance();
print_r($balance);

// 2. Fetch live INR service catalog
$services = $client->services();

// 3. Place an order
$order = $client->addOrder(
    serviceId: 1,
    link: 'https://www.instagram.com/reel/EXAMPLE/',
    quantity: 1000
);
print_r($order);

// 4. Check order status
$status = $client->status($order['order']);
print_r($status);
```

### 2. Python (Zero Dependencies — Python 3.8+)

```python
import os
from reachzo_client import ReachzoClient

client = ReachzoClient(os.environ.get("REACHZO_API_KEY", "YOUR_API_KEY"))

print("Balance:", client.balance())
services = client.services()
print("Active services:", len(services))

order = client.add_order(
    service_id=1,
    link="https://www.instagram.com/reel/EXAMPLE/",
    quantity=1000,
)
print("Order placed:", order)
print("Status:", client.status(order["order"]))
```

### 3. Node.js (Zero Dependencies — Node 18+)

```javascript
import { ReachzoClient } from './reachzoClient.js';

const client = new ReachzoClient(process.env.REACHZO_API_KEY || 'YOUR_API_KEY');

const balance = await client.balance();
console.log('Balance:', balance);

const order = await client.addOrder({
  service: 1,
  link: 'https://www.instagram.com/reel/EXAMPLE/',
  quantity: 1000,
});
console.log('Order:', order);

const status = await client.status(order.order);
console.log('Status:', status);
```

---

## Sample JSON Responses

**Balance (`action=balance`):**
```json
{
  "balance": "1250.0000",
  "currency": "INR"
}
```

**Place Order (`action=add`):**
```json
{
  "order": 1042
}
```

**Order Status (`action=status`):**
```json
{
  "charge": "12.5000",
  "start_count": "1420",
  "status": "In progress",
  "remains": "350",
  "currency": "INR"
}
```

---

## Security Best Practices

- Never hardcode your `REACHZO_API_KEY` in source control — always load it from environment variables.
- Always pass public post, Reel, video, or channel URLs only (Reachzo never requires social media passwords).

## License

MIT License — see [LICENSE](LICENSE).
