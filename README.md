# Origin uBlock (Lowji Edition)

**An independent Chromium Manifest V3 content blocker with a dedicated privacy dashboard and customizable filtering.**

[![Build MV3](https://github.com/lowji194/Origin-uBlock/actions/workflows/origin-build.yml/badge.svg)](https://github.com/lowji194/Origin-uBlock/actions/workflows/origin-build.yml)
[![Latest release](https://img.shields.io/github/v/release/lowji194/Origin-uBlock?label=Release)](https://github.com/lowji194/Origin-uBlock/releases/latest)
[![GPL-3.0](https://img.shields.io/badge/license-GPL--3.0-087f78)](LICENSE.txt)

[Download](https://github.com/lowji194/Origin-uBlock/releases/latest) · [Build guide](ORIGIN.md) · [Tiếng Việt](README-VI.md)

Origin uBlock is an unofficial fork of uBlock Origin with an independent product interface built for the Manifest V3 browser extension model. It combines international and regional filter lists, per-site controls and local privacy settings.

## Screenshots

| Protection dashboard | Quick controls |
| --- | --- |
| ![Dashboard](docs/origin/dashboard.png) | ![Popup](docs/origin/popup.png) |
| **Filter lists** | **Regional filters and permission guidance** |
| ![Filters](docs/origin/filters.png) | ![Regional filters](docs/origin/filters-vn.png) |
| **Stealth controls** | **Settings** |
| ![Privacy](docs/origin/privacy.png) | ![Settings](docs/origin/settings.png) |

## Features

| Area | Capabilities |
| --- | --- |
| Quick controls | Site-level enable/disable, timed pause, filtering presets and element hiding |
| Filter subscriptions | Curated advertising, tracking, security and optional nuisance lists |
| Custom filtering | Allowlist, custom rules and supported cosmetic filtering |
| Privacy | Remove supported tracking parameters and control selected third-party requests |
| Permission guidance | Explains the browser's Allow User Scripts requirement for advanced custom rules |
| Appearance | Light, dark and system themes; English and Vietnamese localization |
| Statistics | Local counters; no remote analytics described by the project |

## Filter coverage

The included list selection draws on EasyList, EasyPrivacy, AdGuard, uBlock filters, Peter Lowe and other supported sources. Regional lists include ABPVN and [Lowji Shield](https://github.com/lowji194/AdsBlock-Filter). See the filter dashboard for the actual list state in your installed build.

Manifest V3 imposes browser-specific rule and permission limits. More enabled filters do not necessarily mean better performance. Choose lists appropriate to your browsing needs.

## Installation

1. Download the Chromium archive from [GitHub Releases](https://github.com/lowji194/Origin-uBlock/releases/latest).
2. Extract it to a persistent folder.
3. Open chrome://extensions (or edge://extensions for Edge).
4. Enable Developer mode and select Load unpacked.
5. Choose the extracted directory containing manifest.json.

Use the browser's extension details page to review permissions. Where supported, Allow User Scripts is needed for certain advanced custom filters. Enable it only if you trust the source and require those capabilities.

## Daily use

Open the toolbar popup to review protection for the current site. Use the dashboard to manage filter subscriptions, preferences, allowlist and custom rules. If a legitimate site breaks, temporarily disable protection for that site to diagnose the problem, then narrow the responsible rule or list.

## Build from source

```bash
git clone --recurse-submodules https://github.com/lowji194/Origin-uBlock.git
cd Origin-uBlock
bash origin/build.sh
```

The build requires the upstream project resources and the tooling described in [ORIGIN.md](ORIGIN.md). See [CONTRIBUTING.md](CONTRIBUTING.md) for contribution guidance.

| Directory | Purpose |
| --- | --- |
| origin/ | Product branding, build and verification tooling |
| platform/ | Browser-specific extension packaging |
| src/ | Upstream filtering engine and extension resources |
| assets/ | Filter assets and configuration |
| docs/origin/ | Product screenshots |

## Verification and limitations

The documented default configuration previously achieved 130/130 on the [Ad Blocker Test](https://adblock.turtlecute.org/).

![Recorded test result](docs/origin/adblocker-test.jpg)

This is a recorded test, not a guarantee for all sites or future builds. Actual results depend on browser, enabled lists, rule versions and MV3 limitations. For security issues, see [SECURITY.md](SECURITY.md).

## Contributing

Include the extension version, browser version, enabled lists and a reproducible example when reporting issues. Do not submit private browsing history or sensitive URLs. Respect upstream licenses and attribution.

## License and attribution

GPL-3.0 — [LICENSE.txt](LICENSE.txt). Unofficial fork of [gorhill/uBlock](https://github.com/gorhill/uBlock), copyright Raymond Hill and upstream contributors. See [README.upstream.md](README.upstream.md) and the bundled third-party notices. Not affiliated with uBlock Origin, AdGuard or Adblock Plus.

Maintained independently by [The Loi](https://theloi.io.vn).
