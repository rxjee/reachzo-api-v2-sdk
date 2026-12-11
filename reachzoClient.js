/**
 * Official Zero-Dependency Node.js (18+) Client for Reachzo API v2
 * Endpoint: https://reachzo.online/api/v2
 */
export class ReachzoClient {
  constructor(apiKey, apiUrl = 'https://reachzo.online/api/v2', timeoutMs = 20000) {
    this.apiKey = String(apiKey || '').trim();
    this.apiUrl = String(apiUrl || '').trim().replace(/\/+$/, '');
    this.timeoutMs = Math.max(5000, Number(timeoutMs) || 20000);
  }

  services() {
    return this._request({ action: 'services' });
  }

  balance() {
    return this._request({ action: 'balance' });
  }

  addOrder({ service, link, quantity, runs, interval, comments }) {
    const payload = { action: 'add', service, link, quantity };
    if (runs && Number(runs) >= 2) {
      payload.runs = Number(runs);
      if (interval && Number(interval) > 0) {
        payload.interval = Number(interval);
      }
    }
    if (comments && String(comments).trim() !== '') {
      payload.comments = String(comments);
    }
    return this._request(payload);
  }

  status(orderId) {
    return this._request({ action: 'status', order: String(orderId) });
  }

  multiStatus(orderIds) {
    return this._request({ action: 'status', orders: orderIds.map(String).join(',') });
  }

  refill(orderId) {
    return this._request({ action: 'refill', order: String(orderId) });
  }

  refillStatus(refillId) {
    return this._request({ action: 'refill_status', refill: String(refillId) });
  }

  cancel(orderId) {
    return this._request({ action: 'cancel', order: String(orderId) });
  }

  async _request(params) {
    const body = new URLSearchParams({ ...params, key: this.apiKey });
    const controller = new AbortController();
    const timer = setTimeout(() => controller.abort(), this.timeoutMs);

    try {
      const res = await fetch(this.apiUrl, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded',
          Accept: 'application/json',
          'User-Agent': 'Reachzo-Node-SDK/1.0',
        },
        body,
        signal: controller.signal,
      });

      const data = await res.json();
      if (data && typeof data === 'object' && data.error) {
        throw new Error(`Reachzo API error: ${data.error}`);
      }
      return data;
    } finally {
      clearTimeout(timer);
    }
  }
}
