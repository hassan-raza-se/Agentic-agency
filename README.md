# Birunix website (birunix.com)

This repository rebuilds the Birunix WordPress + Elementor website in one step: pages, blog posts, case studies, Elementor header, footer and templates, menus, media, the custom theme and the custom plugins.

Exported from the live site on 19 December 2026.

## One-step rebuild

You need [Docker Desktop](https://www.docker.com/products/docker-desktop/) and Git (on Windows, use Git Bash or WSL).

```bash
git clone https://github.com/hassan-raza-se/Agentic-agency.git
cd Agentic-agency
cp .env.example .env      # optional: change ports, admin user, passwords
./setup.sh
```

When it finishes, open http://localhost:8080. The script prints the admin login (user from `.env`, password generated once if you left it empty).

To move it onto a real domain, set `SITE_URL` in `.env` to that domain before running `./setup.sh`. All links are rewritten from `https://birunix.com` to `SITE_URL`.

## What `setup.sh` does

1. Starts WordPress (PHP 8.3) and MariaDB in Docker.
2. Installs WordPress and activates the **Hello Elementor** theme.
3. Installs the public plugins from WordPress.org (`data/plugins-wporg.txt`).
4. Copies the bundled plugins from `wp-content/plugins/` (custom Birunix and CodeTodo plugins, PRO Elements, MCP Adapter).
5. Activates the plugins that are active on the live site (`data/plugins-active.txt`).
6. Imports all content from `data/birunix-content.xml`, taking images from `media/`, so it works even if birunix.com is offline.
7. Restores the settings an export doesn't carry (`data/site-settings.php`): home page, blog page, Elementor kit, header and footer on the entire site, permalinks.
8. Rebuilds Elementor CSS.

## What's in here

| Path | Contents |
|---|---|
| `data/birunix-content.xml` | Every page, post, case study, Elementor template, menu and custom code snippet (WordPress export format) |
| `data/case-studies/`, `data/pages/` | The case study, Privacy Policy, Terms of Service and Case Studies pages as standalone HTML |
| `QA-REPORT.md` | Site-wide QA results and fixes (19 Dec 2026) |
| `media/` | The site's uploaded images and files (`wp-content/uploads`) |
| `wp-content/themes/` | Hello Elementor (active) and Ipsum |
| `wp-content/plugins/` | Plugins that aren't on WordPress.org |
| `data/plugins-wporg.txt` | Plugins installed from WordPress.org |
| `data/plugins-active.txt` | Plugins that are switched on |
| `data/site-settings.php` | Settings restored after import |
| `docker-compose.yml`, `setup.sh` | The one-step setup |

## Deliberately left out (security)

This repository is public, so it does **not** contain:

- the database dump (user accounts, password hashes, form submissions, plugin licence and API keys)
- `wp-config.php` and any `.env` file
- the Gemini API key for the chatbot. After setup, add it in **Settings → Birunix AI Chat**.
- the old "Birunix Assistant" chatbot plugin (replaced by Birunix AI Chat)
- the commercial All-in-One WP Migration Pro plugin

A full private backup, database included, is kept on the server by **UpdraftPlus** (Settings → UpdraftPlus). For an exact clone with users and form entries, restore that backup on a fresh WordPress with UpdraftPlus.

## After setup

- Add the Gemini API key: **Settings → Birunix AI Chat**.
- Connect Google Analytics in **Insights** (MonsterInsights) and Search Console in **All in One SEO**.
- Wordfence: run **Wordfence → Firewall → Optimize** again on the new server.
- Image IDs inside Elementor are re-mapped by the importer. If an image shows the wrong size, re-select it in Elementor.
