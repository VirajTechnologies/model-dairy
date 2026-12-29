(function (window) {
  'use strict';

  const PING_INTERVAL_MS = 60000;
  const MIN_POST_GAP_MS = 25000;
  const STORAGE_KEY_LAST = 'dairy_last_loc_ping';

  function getPostUrl() {
    return document.body.getAttribute('data-location-url') || '';
  }

  function getCsrfToken() {
    const meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.getAttribute('content') : '';
  }

  function canPingNow() {
    try {
      const last = Number(sessionStorage.getItem(STORAGE_KEY_LAST) || '0');
      return Date.now() - last >= MIN_POST_GAP_MS;
    } catch (_) {
      return true;
    }
  }

  function markPinged() {
    try {
      sessionStorage.setItem(STORAGE_KEY_LAST, String(Date.now()));
    } catch (_) {}
  }

  function sendLocation(pos, eventName) {
    const url = getPostUrl();
    const token = getCsrfToken();
    if (!url || !token || !pos || !pos.coords) return;

    const payload = {
      lat: pos.coords.latitude,
      lng: pos.coords.longitude,
      accuracy: pos.coords.accuracy || null,
      event: eventName || 'ping'
    };

    fetch(url, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': token,
        'Accept': 'application/json'
      },
      body: JSON.stringify(payload),
      keepalive: true
    }).then((res) => {
      if (res.ok) markPinged();
    }).catch(() => {});
  }

  function captureAndSend(eventName, force) {
    if (!navigator.geolocation) return;
    if (!force && !canPingNow()) return;

    navigator.geolocation.getCurrentPosition(
      (pos) => sendLocation(pos, eventName),
      () => {},
      {
        enableHighAccuracy: true,
        timeout: 12000,
        maximumAge: 20000
      }
    );
  }

  document.addEventListener('DOMContentLoaded', () => {
    if (!getPostUrl()) return;
    captureAndSend('ping', false);

    setInterval(() => {
      if (document.visibilityState === 'visible') {
        captureAndSend('ping', false);
      }
    }, PING_INTERVAL_MS);

    document.addEventListener('visibilitychange', () => {
      if (document.visibilityState === 'visible') {
        captureAndSend('resume', false);
      }
    });

    window.addEventListener('focus', () => {
      captureAndSend('resume', false);
    });

    document.addEventListener('submit', (e) => {
      const form = e.target;
      if (!form || !form.action) return;
      const action = form.action.toLowerCase();
      if (action.includes('/orders') || action.includes('/collections') || action.includes('/shops')) {
        captureAndSend('activity', true);
      }
    });
  });

  window.EmployeeLocationTracker = {
    ping: (eventName) => captureAndSend(eventName || 'ping', true)
  };
})(window);
