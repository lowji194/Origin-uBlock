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

## Detailed filter and protection reference (documented v2.1.0)

The documented release curated 18 core and optional filter lists to reduce duplication within MV3 resource limits.

| Category | Included or optional lists |
| --- | --- |
| Regional | Lowji Shield Desktop (formerly Lowji194 Vietnam Filter), ABPVN List |
| Core advertising | AdGuard Base Filter, EasyList, uBlock Filters (Ads & Unbreak), Peter Lowe |
| Tracking | AdGuard Tracking Protection, AdGuard DNS Filter, EasyPrivacy, AdGuard URL Tracking Protection |
| Security | uBlock Badware risks, Malicious URL Blocklist (URLhaus) |
| Optional presets | AdGuard Mobile Ads, Block LAN Intrusion, AdGuard Annoyances, AdGuard Social Media, EasyList Cookies & Overlays |

The regional list names and enabled defaults may differ between builds. See the live filter dashboard for the installed configuration. The product does not include sponsored acceptable-ads exceptions or packaged paid subscriptions according to the original documentation.

### Protection controls

| Feature | Detailed behavior |
| --- | --- |
| Popup | Toggle the current domain; temporary snooze and automatic re-enable; Basic, Optimal and Maximum filtering presets |
| Element controls | Block or temporarily hide supported elements on a page |
| Tracking parameters | Remove supported parameters such as utm_*, fbclid, gclid, yclid, mc_cid and igshid |
| Stealth mode | Control selected ping, beacon and csp_report requests and selected third-party Referer / X-Client-Data headers, respecting exceptions |
| Allowlist | Add, edit, import and export text lists |
| Custom rules | Network rules, exceptions, cosmetic selectors and removeparam rules where supported |
| Hidden elements | Manage locally saved CSS hiding rules per website |
| User Scripts | Detect permission availability, display a warning and link to extension details |
| Statistics | Daily charts disabled by default in the documented release; counters are local |
| Appearance | Light, dark or system theme, with English and Vietnamese localization |
| Author footer | Website and optional donation dialog |

### Additional screenshots

| About | Protection settings |
| --- | --- |
| ![About](docs/origin/about.png) | ![Protection settings](docs/origin/settings.png) |

### Supported browser setup

For Chrome, Edge, Brave and Cốc Cốc, use the appropriate extensions page (chrome://extensions, edge://extensions or coccoc://extensions). Extract the archive into a permanent location before loading it. The documented release archive was Origin-uBlock-2.1.0-chromium.zip; select the correct asset for the version you intend to install.

The advanced custom URL lists and scriptlet/cosmetic capabilities depend on Allow User Scripts where the browser requires it. Review permissions in extension details. Some features may not work in every Chromium release.

The recorded 130/130 result covered cosmetic filters, ad scripts, ad networks, analytics and telemetry in that particular test configuration. It is not a universal blocking guarantee.

### Upstream dependencies

The product remains based on gorhill/uBlock and includes separate notices for third-party UI dependencies such as Vue, Lucide and Tailwind CSS. Retain these notices when redistributing builds.

## License and attribution

GPL-3.0 — [LICENSE.txt](LICENSE.txt). Unofficial fork of [gorhill/uBlock](https://github.com/gorhill/uBlock), copyright Raymond Hill and upstream contributors. See [README.upstream.md](README.upstream.md) and the bundled third-party notices. Not affiliated with uBlock Origin, AdGuard or Adblock Plus.

Maintained independently by [The Loi](https://theloi.io.vn).

## Support the project

If this project is useful, consider starring the repository, reporting issues or supporting ongoing development.

---

## ☕ Buy me a coffee

If you find this project useful, consider buying me a coffee to support its maintenance and development. Thank you!

<div align="center">
<a href="https://theloi.io.vn/pay/"><picture><source media="(prefers-color-scheme: dark)" srcset="https://theloi.io.vn/pay/embed/header-dark.svg?lang=en"><img src="https://theloi.io.vn/pay/embed/header-light.svg?lang=en" alt="Support open source" width="100%"></picture></a>

<a href="https://theloi.io.vn/pay/?tier=banh-mi"><picture><source media="(prefers-color-scheme: dark)" srcset="https://theloi.io.vn/pay/embed/banh-mi-dark.svg?lang=en"><img src="https://theloi.io.vn/pay/embed/banh-mi-light.svg?lang=en" alt="Treat a banh mi – 10,000 VND" width="48%"></picture></a>
<a href="https://theloi.io.vn/pay/?tier=ca-phe"><picture><source media="(prefers-color-scheme: dark)" srcset="https://theloi.io.vn/pay/embed/ca-phe-dark.svg?lang=en"><img src="https://theloi.io.vn/pay/embed/ca-phe-light.svg?lang=en" alt="Buy a coffee – 25,000 VND" width="48%"></picture></a>

<a href="https://theloi.io.vn/pay/?tier=pho"><picture><source media="(prefers-color-scheme: dark)" srcset="https://theloi.io.vn/pay/embed/pho-dark.svg?lang=en"><img src="https://theloi.io.vn/pay/embed/pho-light.svg?lang=en" alt="Treat a bowl of pho – 50,000 VND" width="48%"></picture></a>
<a href="https://theloi.io.vn/pay/?tier=bua-an"><picture><source media="(prefers-color-scheme: dark)" srcset="https://theloi.io.vn/pay/embed/bua-an-dark.svg?lang=en"><img src="https://theloi.io.vn/pay/embed/bua-an-light.svg?lang=en" alt="Treat a nice meal – 100,000 VND" width="48%"></picture></a>

<a href="https://theloi.io.vn/pay/?tier=tuy-tam"><picture><source media="(prefers-color-scheme: dark)" srcset="https://theloi.io.vn/pay/embed/tuy-tam-dark.svg?lang=en"><img src="https://theloi.io.vn/pay/embed/tuy-tam-light.svg?lang=en" alt="Custom support" width="48%"></picture></a>

<a href="https://theloi.io.vn/pay/"><picture><source media="(prefers-color-scheme: dark)" srcset="https://theloi.io.vn/pay/embed/footer-dark.svg?lang=en"><img src="https://theloi.io.vn/pay/embed/footer-light.svg?lang=en" alt="VietQR, PayPal and USDT" width="100%"></picture></a>
</div>
