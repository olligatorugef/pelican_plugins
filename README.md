# System Status Monitor

![System Status Monitor](https://raw.githubusercontent.com/olligatorugef/pelican_plugins/system-status-monitor/docs/cover.png)

🇫🇷 [Lire en français](https://github.com/olligatorugef/pelican_plugins/blob/system-status-monitor/README.fr.md)

Real-time health of your **panel and every node**, right in the Pelican admin panel.
CPU, memory, swap, disk, load and uptime at a glance, refreshed every 10 seconds, **without running a single shell command**.

![The full dashboard](https://raw.githubusercontent.com/olligatorugef/pelican_plugins/system-status-monitor/docs/screen-1.png)

![The admin dashboard widget](https://raw.githubusercontent.com/olligatorugef/pelican_plugins/system-status-monitor/docs/screen-2.png)

## Features

- **Panel host metrics**, read straight from `/proc` and `/sys`:
  - **CPU**: live usage (sampled from `/proc/stat`), model and core count.
  - **Memory & Swap**: used / total with progress bars.
  - **Disk**: used, free and total space.
  - **Load average**: 1, 5 and 15 minutes.
  - **Uptime**: time since boot and date of the last reboot.
  - **System info**: OS, PHP version, hostname, running processes.
- **Every node, through Wings**: CPU, RAM, swap, disk, load and online / offline status for each node, even when Wings runs on other machines than the panel.
- **Docker aware**: inside a container, memory comes from the cgroup limit (v1 and v2) instead of the host total, so readings stay correct.
- **Color-coded** thresholds: green, yellow, red.
- **Auto-refresh** every 10 seconds, no page reload.
- **18 languages**: English, French, German, Spanish, Italian, Portuguese, Dutch, Polish, Russian, Turkish, Swedish, Norwegian, Danish, Finnish, Arabic, Japanese, Korean, Chinese.

## What's included

| Where | What you get |
|---|---|
| **Admin dashboard** | A full-width widget: CPU, memory and disk of the panel, plus a compact card for each node |
| **Admin → System Status** | The full dashboard: every metric above, system info and detailed node cards |

## Installation

**From the Hub (recommended):** click **Install to Panel** on this page, or download the zip.

**Manually:**
1. Admin → **Plugins** → **Import**, then upload the zip.
2. Click **Install**.
3. Open **Admin → System Status**, or look at the widget on the admin dashboard.

Updates are delivered through the Hub.

## Requirements

- Pelican Panel **1.0.0-beta30** or newer.
- A **Linux** panel host (bare metal, VM or Docker).
- `/proc` readable by the PHP user (it is by default).
- For node stats: Wings reachable from the panel, as for normal server management.

## Permissions

- The plugin adds a **System Status Monitor** group in **Admin → Roles** with `view systemStatus`: it shows the page and the dashboard widget. Root admins always have it.
- **Node stats** also need the panel's `viewList node` permission; without it only the panel host is shown.

## Pelican MCP

With the [Pelican MCP](https://github.com/olligatorugef/pelican_mcp) plugin installed, AI assistants also get `system_status`: the panel host and every node, with the same permissions (scope `admin:read`).

## Security & privacy

- **No `exec`, `shell_exec` or external binaries**: everything comes from `/proc`, `/sys`, native PHP functions and the Wings API already used by Pelican.
- Nothing is stored, nothing is sent anywhere: metrics are read when the page refreshes and shown to you only.

## Troubleshooting

**"Unable to load system information"**
- Make sure the panel runs on Linux.
- Check that the PHP user can read `/proc` (some hardened hosts mount it with `hidepid`).

**A node shows as offline or empty**
- Wings is unreachable from the panel: check that the node is green on **Admin → Nodes**.

**Memory looks wrong in Docker**
- Update to the latest version: memory is read from the container's cgroup limit.

## Support

Bug or idea? Open an issue on [GitHub](https://github.com/olligatorugef/pelican_plugins/issues) or join the [Pelican Discord](https://discord.gg/pelican-panel).

---

Made by **X_olli** · MIT License
