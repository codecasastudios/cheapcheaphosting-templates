import express from "express";

const app = express();
const port = Number(process.env.PORT) || 3000;

app.get("/health", (_req, res) => {
  res.json({
    ok: true,
    runtime: "node",
    nodeVersion: process.version,
    uptimeSeconds: Math.round(process.uptime()),
    timestamp: new Date().toISOString(),
  });
});

app.get("/", (_req, res) => {
  res.type("html").send(`<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Node.js Express Starter — CheapCheapHosting</title>
  <style>
    body { margin: 0; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; background: #0f172a; color: #f8fafc; display: grid; place-items: center; min-height: 100vh; padding: 1.5rem; }
    main { max-width: 580px; background: #1e293b; border: 1px solid #334155; border-radius: 14px; padding: 2rem; }
    h1 { margin: 0 0 0.75rem; font-size: 1.85rem; }
    p { color: #cbd5e1; line-height: 1.6; }
    a { color: #38bdf8; }
    code { background: #0f172a; padding: 0.15rem 0.4rem; border-radius: 4px; }
    .meta { margin-top: 1.5rem; font-size: 0.9rem; color: #94a3b8; }
  </style>
</head>
<body>
  <main>
    <h1>Node.js + Express is running</h1>
    <p>Listening on port <code>${port}</code> with Node <code>${process.version}</code>.</p>
    <p>Check the JSON health endpoint at <a href="/health">/health</a>, or edit <code>index.js</code> to add your routes and connect Postgres or MySQL via <code>DATABASE_URL</code>.</p>
    <p class="meta">Deployed on <a href="https://cheapcheaphosting.com">CheapCheapHosting</a></p>
  </main>
</body>
</html>`);
});

app.listen(port, "0.0.0.0", () => {
  console.log(`Server listening on http://0.0.0.0:${port}`);
});
