export default {
  async fetch(request, env) {
    try {
      const incomingUrl = new URL(request.url);
      const hostname = incomingUrl.hostname.toLowerCase();
      const primaryDomain = (env.PRIMARY_DOMAIN || 'sumanonline.com').trim().toLowerCase();
      const fallbackOrigin = (env.FALLBACK_ORIGIN || 'domains.sumanonline.com').trim().toLowerCase();
      const extraPassthrough = (env.PASSTHROUGH_HOSTS || '')
        .split(',')
        .map((h) => h.trim().toLowerCase())
        .filter(Boolean);

      const isPrimaryOrSubdomain =
        hostname === primaryDomain ||
        hostname.endsWith('.' + primaryDomain) ||
        hostname === fallbackOrigin ||
        extraPassthrough.includes(hostname);

      if (isPrimaryOrSubdomain || request.headers.get('X-CF-Worker-Loop') === '1') {
        return fetch(request);
      }

      if ((request.headers.get('Upgrade') || '').toLowerCase() === 'websocket') {
        return fetch(request);
      }

      const originUrl = new URL(request.url);
      originUrl.hostname = fallbackOrigin;

      const headers = new Headers(request.headers);
      headers.delete('X-CF-Worker-Secret');
      headers.set('X-Custom-Host', hostname);
      headers.set('X-Forwarded-Host', hostname);
      headers.set('X-CF-Worker-Loop', '1');

      const clientIp = request.headers.get('CF-Connecting-IP');
      if (clientIp) {
        headers.set('X-Real-IP', clientIp);
      }

      if (env.CF_WORKER_SECRET) {
        headers.set('X-CF-Worker-Secret', env.CF_WORKER_SECRET);
      }

      const method = request.method.toUpperCase();
      const hasBody = method !== 'GET' && method !== 'HEAD';

      const proxiedRequest = new Request(originUrl.toString(), {
        method,
        headers,
        body: hasBody ? request.body : undefined,
        redirect: 'manual',
      });

      return await fetch(proxiedRequest);
    } catch (err) {
      return new Response('Origin temporarily unavailable.', {
        status: 502,
        headers: { 'Content-Type': 'text/plain; charset=utf-8' },
      });
    }
  },
};
