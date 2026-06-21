## TruthWhisper

An anonymous feedback platform. Each user gets a private share link; senders submit
feedback without an account, and the recipient sees everything in their personal inbox.

### Stack
- PHP 8+ with PDO (no framework)
- SQLite database (`data/app.db`, auto-created on first run)
- Tailwind via CDN
- Vanilla JS in `assets/app.js`

### Run
```bash
php -S localhost:8000
```

### First run
On first request the database is created and the legacy `data/users.json` /
`feedback.json` files are imported automatically (legacy passwords keep working).

### Layout
```
config.php                 # bootstrap (session, base URL, autoload)
classes/                   # Database, User, Feedback
includes/helpers.php       # csrf, e(), redirect, time_ago
partials/                  # shared head/header/footer
assets/app.js              # mobile menu, dark mode, toasts, search, copy
index.php                  # landing
login.php  register.php    # auth
dashboard.php              # private inbox (stats, search, read, delete)
feedback.php               # public submission form (?u=<slug>)
store_feedback.php         # POST handler
feedback-success.php       # thank you
```

### Security
- CSRF token on every form
- Passwords bcrypt-hashed (raw input, never HTML-escaped)
- Public submissions rate-limited per session, honeypot field for bots
- IP addresses hashed before storage
# truthwhisper-anonymous-feedback-app
