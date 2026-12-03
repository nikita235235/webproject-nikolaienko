import react from '@vitejs/plugin-react'
import { defineConfig } from 'vite'

// Навчальна заглушка сервера для ПР12. Дані не зберігаються.
function feedbackApi() {
  const middleware = (req, res, next) => {
    const url = new URL(req.url, 'http://localhost');
    if (url.pathname !== '/api/feedback') return next();
    const reply = (status, body) => {
      res.writeHead(status, { 'Content-Type': 'application/json; charset=utf-8' });
      res.end(JSON.stringify(body));
    };
    if (req.method !== 'POST') return reply(405, { error: 'Method Not Allowed' });
    let body = '';
    req.on('data', chunk => { body += chunk; });
    req.on('end', () => {
      try { JSON.parse(body); } catch { return reply(400, { error: 'Invalid JSON' }); }
      // Затримка дозволяє перевірити блокування кнопки під час запиту.
      setTimeout(() => {
        if (url.searchParams.get('fail') === '1') reply(500, { error: 'Test server error' });
        else reply(201, { success: true });
      }, 2500);
    });
  };
  return {
    name: 'pr12-feedback-api',
    configureServer(server) { server.middlewares.use(middleware); },
    configurePreviewServer(server) { server.middlewares.use(middleware); },
  };
}

export default defineConfig({
  plugins: [react(), feedbackApi()],
})
