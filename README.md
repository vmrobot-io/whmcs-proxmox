# VMRobot WHMCS Proxmox Automation Module (`v1.1.1`)

[![VMRobot](https://img.shields.io/badge/VMRobot-WHMCS%20Module%20v1.1.1-0ea5e9?style=flat-square)](https://vmrobot.io/en/whmcs-proxmox)
[![PHP](https://img.shields.io/badge/PHP-8.1%2B-777bb4?style=flat-square)](https://vmrobot.io/en/docs/whmcs-modul-kurulumu)
[![Proxmox VE](https://img.shields.io/badge/Proxmox%20VE-API%20v1-e57000?style=flat-square)](https://vmrobot.io)

Official **WHMCS provisioning and server management module** for **VMRobot** - automate **Proxmox VE** VPS and VDS hosting directly from WHMCS orders.

- **Product Page:** https://vmrobot.io/en/whmcs-proxmox
- **Setup Guide (TR/EN):** https://vmrobot.io/en/docs/whmcs-modul-kurulumu
- **VMRobot Panel:** https://vmrobot.io

---

## Features

- **Automated Provisioning:** Provisions KVM & LXC virtual servers on Proxmox VE automatically upon invoice payment (`CreateAccount`), with async status polling (`AfterCronJob` + optional `provisioning-cron.php`).
- **Checkout OS & App Selection:** `includes/hooks/vmrobot_checkout.php` renders OS and one-click app templates during WHMCS checkout.
- **Full Client Area Controls:** Start, stop, reboot, shutdown, noVNC web console, OS rebuild, password reset, snapshot & backup management, rDNS/PTR management, and real-time SSH/RDP connection details.
- **Admin Existing VM Binding (`v1.1.1`):** Bind an already-imported Proxmox VM to a WHMCS service by Proxmox VMID or machine ID without re-provisioning.
- **Multi-Pool Proxmox Recovery (`Panel 1.6.25+`):** Deterministic recovery matching via `connection_id` and `resource_pool_id`.
- **Service-Scoped Event Logs:** Clean per-service audit trail (`mod_vmrobot_activity_logs`) without exposing API tokens or passwords.
- **Bilingual UI:** Built-in English (`lang/english.php`) and Turkish (`lang/turkish.php`) translations.

---

## Requirements

- **WHMCS:** Supported WHMCS version with PHP `8.1+`
- **PHP Extensions:** `curl`, `zip` (`ZipArchive`), `json`
- **VMRobot Panel:** Active VMRobot panel (`1.6.25-beta` or compatible) with HTTPS + Bearer API token
- **Cron:** Standard WHMCS system cron configured

---

## Installation

1. Copy the contents of this repository (`modules/` and `includes/`) into your **WHMCS root directory**:
   - `modules/servers/vmrobot/`
   - `includes/hooks/vmrobot_checkout.php`
2. In **WHMCS Admin -> System Settings -> Servers -> Add New Server**:
   - **Module:** `VMRobot`
   - **Hostname:** Your VMRobot panel HTTPS URL (e.g., `https://panel.yourdomain.com`)
   - **Access Hash:** Your VMRobot Bearer API token
3. In **Product -> Module Settings**:
   - Select your VMRobot server group, Proxmox connection, default OS template, CPU, RAM (MB), and Disk (GB).
   - Choose **Automatically setup the product as soon as the first payment is received**.

For detailed instructions, see the [WHMCS Module Documentation](https://vmrobot.io/en/docs/whmcs-modul-kurulumu) and the bundled [`modules/servers/vmrobot/README.md`](modules/servers/vmrobot/README.md).

---

## Repository Structure

```text
├── includes/
│   └── hooks/
│       └── vmrobot_checkout.php       # Checkout OS/App template selector hook
└── modules/
    └── servers/
        └── vmrobot/
            ├── vmrobot.php            # Core WHMCS server module
            ├── hooks.php              # WHMCS lifecycle & cron hooks
            ├── install.php            # Database table setup
            ├── clientarea.tpl         # Client area UI template
            ├── provisioning-cron.php  # Optional read-only status poller
            ├── manifest.json          # Module metadata
            ├── version.json           # Version & build info
            ├── lang/                  # English & Turkish language files
            └── lib/                   # API client, checkout, updater & helpers
```

---

## Security & Support

- TLS certificate verification is strictly enforced on all panel API requests.
- Never commit API tokens or Access Hashes to version control.
- Website: https://vmrobot.io | Support: https://vmrobot.io/en/company/destek-yukumlulukleri
