# Brand M3dia Demo: WordPress Agency Website

A portfolio project: a fictional digital agency website built with WordPress, Elementor Free and a custom child theme, developed to demonstrate the skills of a Full-Stack WordPress Developer.

> **Note:** Brand M3dia is a fictional agency. Projects and testimonials on the site are clearly labelled as samples or placeholders.

---

## Project status

| Area | Status |
|---|---|
| Local environment (WordPress Studio + MySQL 8.4) | ✅ Done |
| Child theme with header, menu and footer styling | ✅ Done |
| Homepage (hero, services, projects, why choose us, testimonials, call to action, footer) | ✅ Done |
| Services, Portfolio, About and Contact pages | ⏳ Planned |
| Quote calculator (JavaScript) | ⏳ Planned |
| Lead capture form | ⏳ Planned |
| **Agency Lead Manager** plugin (custom table, admin dashboard) | ⏳ Planned |
| REST API endpoints and webhook integration | ⏳ Planned |

---

## Tech stack

- **WordPress 7.2** running locally in **WordPress Studio** (Windows 11)
- **PHP 8.3**
- **MySQL 8.4** (external server, not Studio's default SQLite)
- **Elementor Free 4** (atomic elements: Flexbox, Grid, Heading, Paragraph, Button, Image)
- **Hello Elementor** parent theme with a custom **child theme**
- **Git and GitHub** for version control
- **PowerShell** for local tooling and database backups

No paid plugins or Elementor Pro features are used.

---

## Repository structure

```
brand-m3dia-demo/
├── themes/
│   └── hello-elementor-child/
│       ├── style.css        # Theme header and CSS that Elementor Free cannot handle
│       └── functions.php    # Enqueues the child stylesheet (with cache busting)
├── tools/
│   └── check-elementor-css.ps1   # Detects Elementor elements missing generated CSS
├── .gitignore
└── README.md
```

Only custom code lives in this repository. WordPress core, third-party plugins, uploads, `wp-config.php` and database dumps are excluded by `.gitignore`.

### Where the project data lives

| What | Where | How it is saved |
|---|---|---|
| Child theme and tools (code) | This repository | Git commits |
| Page designs (Elementor), menus, site settings | MySQL database | `mysqldump` backups (kept outside Git) |
| Uploaded images | `wp-content/uploads` | Site folder and database backups |

---

## Child theme features

- **Header:** compact navy site title, dark menu links, blue highlight for the current page (using WordPress's `current-menu-item` class) and an amber **Get a Quote** menu button (custom `nav-cta` class).
- **Mobile menu:** light-blue current-page highlight and a full-width quote row.
- **Footer:** vertical spacing, menu hover colours and a divider above the copyright line, which the Hello theme's settings do not provide.
- **Cache busting:** the stylesheet version is the file's last-modified time (`filemtime()`), so browsers load the new CSS immediately after each change.

All colours follow the site's design system:

| Role | Colour |
|---|---|
| Primary (navy) | `#0B1F3A` |
| Secondary (blue) | `#2563EB` |
| Text (slate) | `#1E293B` |
| Accent (amber) | `#F59E0B` |
| Accent dark (hover) | `#D97706` |
| Light background | `#F8FAFC` |

Fonts: **Plus Jakarta Sans** (headings) and **Inter** (body).

---

## Local development setup

### Requirements

- Windows 11
- [WordPress Studio](https://developer.wordpress.com/studio/)
- MySQL 8.4 Server (Windows service `MySQL84`, set to start automatically)
- Visual Studio Code, Git

### 1. Database

The site uses an external MySQL database instead of Studio's default SQLite.

- Database name: **`wordpress`** (Studio rewrites `DB_NAME` to this value on every start, so the database must use this name)
- A dedicated MySQL user with privileges **only** on that database (principle of least privilege), connecting from `127.0.0.1`

Credentials are stored only in the local `wp-config.php`, which is never committed.

### 2. Studio site rules

Studio enforces two rules when it starts a site. Breaking either one causes a generic "PHP error during startup":

1. `DB_NAME` must be `wordpress`.
2. The WordPress administrator username must be **`admin`**, with the email Studio has on record.

Studio's **File access** setting must be **All files**, because the child theme is linked into the site with a directory junction (see below).

### 3. Linking the child theme

The child theme lives in this repository and is linked into the Studio site with a Windows directory junction, so there is a single copy of the files:

```powershell
New-Item -ItemType Junction `
  -Path   "C:\Users\<you>\Desktop\WordPress\brand-m3dia-demo\wp-content\themes\hello-elementor-child" `
  -Target "C:\Users\<you>\Desktop\portfolio-projects\brand-m3dia-demo\themes\hello-elementor-child"
```

Then activate **Brand M3dia (Hello Elementor Child)** under **Appearance → Themes**.

### 4. Starting work

1. Check MySQL is running: `Get-Service MySQL84`
2. Start the site in WordPress Studio.
3. Open `http://localhost:8881` and `http://localhost:8881/wp-admin/`.

---

## Development workflow

### Checkpoint after every Elementor change

Elementor 4 can occasionally fail to save an element's styles, which leaves that element unstyled on the live site even though the editor looks correct. After each change:

1. **Publish** in Elementor.
2. **Elementor → Tools → Clear Files & Data**.
3. Run the check script:

```powershell
.\tools\check-elementor-css.ps1
# Other pages:
.\tools\check-elementor-css.ps1 http://localhost:8881/services/
```

No output under **"Elements without CSS"** means every element on the page has its generated CSS.

### Database backups

Back up after each finished section (enter the database password when prompted):

```powershell
& "C:\Program Files\MySQL\MySQL Server 8.4\bin\mysqldump.exe" -u <db-user> -p -h 127.0.0.1 `
  --single-transaction --no-tablespaces --skip-add-locks `
  --result-file="C:\Users\<you>\Desktop\WordPress\db-backups\wordpress-YYYY-MM-DD-note.sql" wordpress
```

Backups are stored outside the repository because they contain user data and password hashes.

### Commits

- Commit only code changes; design changes are covered by database backups.
- Review staged files before committing: `git diff --staged --stat`
- Use short, imperative commit messages (for example, "Style header menu links").

---

## Troubleshooting

| Symptom | Cause and fix |
|---|---|
| Studio shows "PHP error during startup" | Read the real error in Studio's daemon log: `Get-ChildItem "$env:USERPROFILE\.studio\daemon\logs" -Filter "*error*" \| Sort-Object LastWriteTime -Descending \| Select-Object -First 1 \| Get-Content -Tail 20` |
| "Briefly unavailable for scheduled maintenance" | An automatic WordPress update is running. Wait and reload. If it stays, check the update finished before removing the `.maintenance` file. |
| Editor looks right, live site is unstyled | Run the checkpoint. If the script lists elements, restore an earlier page revision or recreate those elements. |
| An element sits 10px off from the others | Elementor 4 gives Flexbox and Grid elements a default 10px padding. Set padding to `0` on nested containers. |
| Text sits side by side instead of stacked | The Flexbox's direction defaults to a row. Set **Direction ↓**. |

---

## Security practices

Applied now and planned for the plugin:

- Credentials never committed; `wp-config.php` and database dumps are ignored by Git.
- Least-privilege database user.
- SVG uploads left disabled (SVG files can contain scripts).
- Planned for the plugin: nonces, capability checks, input sanitisation, output escaping and prepared SQL statements.

---

## Author

**Jhon Cedric Susmerano** · [GitHub](https://github.com/Cedric-81495)
