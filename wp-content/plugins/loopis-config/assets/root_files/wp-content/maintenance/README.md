# Maintenance Folder

This folder contains the maintenance mode page displayed to users when LOOPIS.app is undergoing updates or maintenance.

## Files

- **bootstrap.php** - Entry point that activates the maintenance gate. Must be loaded early via `wp-config.php` to intercept requests before WordPress fully loads.
- **maintenance.php** - The actual maintenance page template with IP-based access control and optional countdown timer.
- **maintenance.css** - Styling for the maintenance page (Swedish interface).
- **loopis-timer.js** - JavaScript for displaying a countdown timer showing when the site will be ready.
- **LOOPIS_mail_header.png** - Logo image used on the maintenance page.
- **maintenance.jpg** - Background/decorative image for maintenance page.

## Setup

### 1. Enable Maintenance Mode

To activate maintenance mode, add the following to your `wp-config.php`:

```php
// Load maintenance gate early (before ABSPATH check if needed)
$maintenance_file = __DIR__ . '/../wp-content/maintenance/bootstrap.php';
if (file_exists($maintenance_file)) {
    require $maintenance_file;
}
```

### 2. Configure Allowed IPs (Optional)

To allow specific IP addresses to bypass maintenance mode (e.g., for internal testing), define this constant in `wp-config.php`:

```php
define('LOOPIS_MAINTENANCE_ALLOWED_IPS', '192.168.1.1, 10.0.0.1, your.external.ip');
```

The bootstrap will check for:
- Cloudflare IP (`HTTP_CF_CONNECTING_IP`)
- Forwarded IPs (`HTTP_X_FORWARDED_FOR`)
- Direct client IP (`REMOTE_ADDR`)

### 3. Configure Countdown Timer (Optional)

Edit `maintenance.php` and update the `$ready_timestamp` variable to show when the site will be back online:

```php
$ready_timestamp = strtotime('2026-06-16 12:00:00'); // Site ready at this date/time
```

Set to `0` to disable the countdown timer.

## How It Works

1. **bootstrap.php** hooks into the `wp_loaded` action to run early in WordPress initialization
2. When triggered, it sends a 503 (Service Unavailable) HTTP status
3. **maintenance.php** is loaded and may check allowed IPs
4. If the client IP is not in the allowed list, the maintenance page is displayed
5. If the IP is allowed, the function returns `false`, allowing normal WordPress execution to continue

## Disabling Maintenance Mode

Simply remove or comment out the maintenance mode loader from `wp-config.php`.
