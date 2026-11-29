# Origin uBlock (Lowji Edition)

An independent Chromium Manifest V3 content blocker with a modern interface, privacy controls, and English/Vietnamese localization.

[![Build MV3](https://github.com/lowji194/Origin-uBlock/actions/workflows/origin-build.yml/badge.svg)](https://github.com/lowji194/Origin-uBlock/actions/workflows/origin-build.yml)
[![Latest release](https://img.shields.io/github/v/release/lowji194/Origin-uBlock?label=Release)](https://github.com/lowji194/Origin-uBlock/releases/latest)
[![GPL-3.0](https://img.shields.io/badge/License-GPL--3.0-087f78.svg)](LICENSE.txt)

[Releases](https://github.com/lowji194/Origin-uBlock/releases/latest) · [Website](https://theloi.io.vn) · [Issues](https://github.com/lowji194/Origin-uBlock/issues) · [Tiếng Việt](README-VI.md)

## Features

- Streamlined core filter selection for ads, tracking, security and regional filters.
- Per-site controls, temporary pause, filtering presets and element hiding.
- Stealth mode for supported tracking parameters and selected cross-site requests.
- Custom filters, allowlist management and user-script permission guidance.
- Light, dark and system appearance; local statistics without remote telemetry.

Regional Vietnamese lists are included alongside international filters. Browser permission requirements and MV3 rule limits still apply.

## Screenshots

| Dashboard | Popup |
| --- | --- |
| ![Dashboard](docs/origin/dashboard.png) | ![Popup](docs/origin/popup.png) |

| Filter lists | Privacy controls |
| --- | --- |
| ![Filters](docs/origin/filters.png) | ![Privacy](docs/origin/privacy.png) |

The documented configuration previously achieved 130/130 in the [Ad Blocker Test](https://adblock.turtlecute.org/). Results depend on browser and filter versions.

## Installation

1. Download the Chromium ZIP from [Releases](https://github.com/lowji194/Origin-uBlock/releases/latest) and extract it.
2. Open chrome://extensions (or your browser's equivalent).
3. Enable Developer mode and load the directory containing manifest.json.
4. Review permissions. Enable Allow User Scripts if needed for supported advanced custom rules.

## Build from source

See [ORIGIN.md](ORIGIN.md).

```bash
git clone --recurse-submodules https://github.com/lowji194/Origin-uBlock.git
cd Origin-uBlock
bash origin/build.sh
```

## License and attribution

Developed by [The Loi](https://theloi.io.vn) as an unofficial fork of [gorhill/uBlock](https://github.com/gorhill/uBlock). Not affiliated with uBlock Origin, AdGuard or Adblock Plus. Copyright Raymond Hill and upstream contributors; GPL-3.0. See [LICENSE.txt](LICENSE.txt), [README.upstream.md](README.upstream.md) and bundled third-party licenses.
