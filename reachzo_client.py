"""Official Zero-Dependency Python Client for Reachzo API v2 (https://reachzo.online/api/v2)."""

from __future__ import annotations

import json
import urllib.parse
import urllib.request
from typing import Any, Iterable


class ReachzoApiError(RuntimeError):
    """Raised when the Reachzo API returns an error payload."""


class ReachzoClient:
    def __init__(
        self,
        api_key: str,
        api_url: str = "https://reachzo.online/api/v2",
        timeout: int = 20,
    ) -> None:
        self.api_key = api_key.strip()
        self.api_url = api_url.strip().rstrip("/")
        self.timeout = max(5, int(timeout))

    def services(self) -> list[dict[str, Any]]:
        return self._request({"action": "services"})

    def balance(self) -> dict[str, Any]:
        return self._request({"action": "balance"})

    def add_order(
        self,
        service_id: int,
        link: str,
        quantity: int,
        runs: int | None = None,
        interval: int | None = None,
        comments: str | None = None,
    ) -> dict[str, Any]:
        payload: dict[str, Any] = {
            "action": "add",
            "service": int(service_id),
            "link": link,
            "quantity": int(quantity),
        }
        if runs is not None and runs >= 2:
            payload["runs"] = int(runs)
            if interval is not None and interval > 0:
                payload["interval"] = int(interval)
        if comments and comments.strip():
            payload["comments"] = comments
        return self._request(payload)

    def status(self, order_id: int | str) -> dict[str, Any]:
        return self._request({"action": "status", "order": str(order_id)})

    def multi_status(self, order_ids: Iterable[int | str]) -> dict[str, Any]:
        return self._request(
            {"action": "status", "orders": ",".join(str(x) for x in order_ids)}
        )

    def refill(self, order_id: int | str) -> dict[str, Any]:
        return self._request({"action": "refill", "order": str(order_id)})

    def refill_status(self, refill_id: int | str) -> dict[str, Any]:
        return self._request({"action": "refill_status", "refill": str(refill_id)})

    def cancel(self, order_id: int | str) -> dict[str, Any]:
        return self._request({"action": "cancel", "order": str(order_id)})

    def _request(self, params: dict[str, Any]) -> Any:
        body_dict = dict(params)
        body_dict["key"] = self.api_key
        data = urllib.parse.urlencode(body_dict).encode("utf-8")

        req = urllib.request.Request(
            self.api_url,
            data=data,
            method="POST",
            headers={
                "Content-Type": "application/x-www-form-urlencoded",
                "Accept": "application/json",
                "User-Agent": "Reachzo-Python-SDK/1.0",
            },
        )
        with urllib.request.urlopen(req, timeout=self.timeout) as resp:
            raw = resp.read().decode("utf-8", errors="replace")

        parsed = json.loads(raw)
        if isinstance(parsed, dict) and "error" in parsed:
            raise ReachzoApiError(str(parsed["error"]))
        return parsed
