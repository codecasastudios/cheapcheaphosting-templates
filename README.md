# CheapCheapHosting Starter Templates

[![Install in Claude](https://img.shields.io/badge/Install%20in-Claude-D97757?style=for-the-badge)](https://claude.ai/customize/plugins/id/09e63056-beaf-43f4-b571-0e604a980e37%40anthropic-plugin-directory?via=directory)

Minimal, production-ready starter templates for **[CheapCheapHosting](https://cheapcheaphosting.com)** — free web hosting with no credit card required (Static HTML, Node.js 22, PHP 8.3, WordPress, PostgreSQL, MySQL) plus instant domain registration.

- **Website:** [cheapcheaphosting.com](https://cheapcheaphosting.com)
- **Drag-and-drop publish:** [cheapcheaphosting.com/drop](https://cheapcheaphosting.com/drop)
- **Domain search & registration:** [cheapcheaphosting.com/domains](https://cheapcheaphosting.com/domains)
- **AI Agent & MCP docs:** [cheapcheaphosting.com/agents](https://cheapcheaphosting.com/agents)
- **MCP Server:** [codecasastudios/cheapcheaphosting-mcp](https://github.com/codecasastudios/cheapcheaphosting-mcp)

## Templates

| Template | Folder | Runtime | What it includes |
| --- | --- | --- | --- |
| **Static HTML** | [`static-html/`](./static-html) | Static | Zero-build responsive landing page (`index.html`, `style.css`) |
| **Node.js + Express** | [`nodejs-express/`](./nodejs-express) | Node.js 22 | Express server bound to `process.env.PORT || 3000` with `/health` JSON endpoint |
| **PHP + MySQL/Postgres** | [`php-mysql/`](./php-mysql) | PHP 8.3 | PDO connection helper for `MYSQL_URL` / `DATABASE_URL` with safe fallback when no DB is attached |
| **Claude Artifact Starter** | [`claude-artifact-starter/`](./claude-artifact-starter) | Static | Self-contained single-file HTML/CSS/JS app ready for `/drop` or the official Claude plugin |

## Deploy in One Command

### Option 1: Deploy via Claude, Cursor, or any MCP client

Install the [CheapCheapHosting plugin in Claude](https://claude.ai/customize/plugins/id/09e63056-beaf-43f4-b571-0e604a980e37%40anthropic-plugin-directory?via=directory) or add the MCP server from [`cheapcheaphosting-mcp`](https://github.com/codecasastudios/cheapcheaphosting-mcp), then ask your assistant:

- **Static HTML:**
  > "Create a static site on CheapCheapHosting using the `static-html` files from `https://github.com/codecasastudios/cheapcheaphosting-templates`."
- **Node.js + Express:**
  > "Deploy the `nodejs-express` starter from `https://github.com/codecasastudios/cheapcheaphosting-templates` as a Node.js site on CheapCheapHosting and verify `/health`."
- **PHP + MySQL:**
  > "Provision a free MySQL database and deploy the `php-mysql` starter from `https://github.com/codecasastudios/cheapcheaphosting-templates` as a PHP site on CheapCheapHosting."
- **Claude Artifact:**
  > "Publish this HTML artifact to CheapCheapHosting using `deploy_files`."

### Option 2: Deploy via Git or `/drop`

1. **Instant upload (no signup required):** Drop `static-html/` or `claude-artifact-starter/index.html` at [cheapcheaphosting.com/drop](https://cheapcheaphosting.com/drop).
2. **Git deploy:** Fork this repo (or copy any template folder into your own repo) and deploy its Git URL from the [CheapCheapHosting dashboard](https://cheapcheaphosting.com) or via the `deploy_git` MCP tool.

## License

MIT
