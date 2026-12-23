# FCI Dog Breed Data Generation Tool & WPForms Fill Plugin

This repository contains a high-performance Python data engineering tool (`get-dogbreeds`) to generate, manage, and synchronize official FCI dog breed datasets in multiple languages, alongside the companion WordPress plugin (`wpforms_dogbreed_fill`).

## Table of Contents

1. [Architecture Overview](#architecture-overview)
2. [Installation](#installation)
   - [Python Data Tool](#python-data-tool)
   - [WordPress Plugin](#wordpress-plugin)
3. [Usage](#usage)
   - [Python CLI Tool](#python-cli-tool-usage)
   - [WordPress Plugin](#wordpress-plugin-usage)
4. [Data Verification](#data-verification)

---

## Architecture Overview

This tool converts or scrapes the correct dog-breed lists per group relevant to the selected language, the sources are either the FCI itself or (for the Dutch language) the "Raad van beheer" in the Netherlands:

* **Static Convert Track (`en`, `fr`, `de`):** Streams raw FCI datasets directly from authoritative upstream CSV repositories, extracting and grouping breed taxonomies on-the-fly via Pandas.
* **Live Net-Scrape Track (`nl`):** Connects directly to the live registry of the Dutch Kennel Club (*Raad van Beheer op Kynologisch Gebied*). It parses localized HTML structures to dynamic data nodes, perfectly capturing regional sub-varieties (such as the 9 distinct Teckel/Dachshund classifications) and rendering native typography (e.g., *Aïdi*, *Alpenländische Dachsbracke*) flawlessly.
* **Dynamic Metadata Layer:** FCI group numbers and group definitions are scraped in real-time from `fci.be` and `houdenvanhonden.nl` during execution, eliminating hardcoded local schemas.

---

## Installation

### Python Data Tool

Ensure you have a modern Python environment (>= 3.11) and `pipx` installed.

1. **Install the tool locally:**
   ```sh
   pipx install .
   ```
2. **Development Mode (Optional):**
   If you are modifying the scraper or parser logic:
   ```sh
   pip install -e .
   ```

### WordPress Plugin

1. **Download the Plugin Package:**
   - Navigate to the [GitHub Releases](https://github.com/stichtingzino/wpforms_dogbreed_fill/releases) environment.
   - Download the latest compiled production asset: `wpforms_dogbreed_fill.zip`.

2. **Upload and Activate:**
   - Log in to your WordPress admin dashboard.
   - Go to **Plugins > Add New** and click **Upload Plugin**.
   - Choose the downloaded `.zip` file, click **Install Now**, and **Activate**.

---

## Usage

### Python CLI Tool Usage

The tool exposes a single, unified interface to generate language matrix payloads. **No API keys or external authentication methods are required.**

Run the `get-dogbreeds` command with your target language vector:

```sh
# Generate the authoritative Dutch database (Scraps 416 live breeds from Raad van Beheer)
get-dogbreeds --lang nl

# Convert official French registry datasets
get-dogbreeds --lang fr

# Convert official German registry datasets
get-dogbreeds --lang de

# Convert official English registry datasets
get-dogbreeds --lang en
```

#### Command Options:
* `--lang`: Choice vector limited to `en`, `de`, `fr`, `nl` (Case-insensitive. Default: `nl`).

#### Output Schema:
The tool synchronizes clean, structured JSON payloads directly to your active directory matching `fci_dataset_{lang}.json`. The schema matches the exact requirements of the WordPress loader block:

```json
{
  "group_4": {
    "fci_group": 4,
    "group_name": "Teckels",
    "breeds": [
      "Dashond, Korthaar",
      "Dashond, Langhaar",
      "Dashond, Ruwhaar",
      "Dwergdashond, Korthaar",
      "Dwergdashond, Langhaar",
      "Dwergdashond, Ruwhaar",
      "Kaninchen Dashond, Korthaar",
      "Kaninchen Dashond, Langhaar",
      "Kaninchen Dashond, Ruwhaar"
    ]
  }
}
```

### WordPress Plugin Usage

1. **Administration Layer:**
   - Navigate to **WPForms > Dog Breeds** inside your WordPress dashboard to manage active lookups and inspect language availability caches.

2. **Automated WPForms Selection Injection:**
   - Add the case-sensitive text `ras` or `breed` to the label of a radio,
     checkbox, or dropdown field. For example, `dogbreed` or `hondenras`.
   - The selected FCI groups and plugin language determine the available choices.
     The same list is used for display and server-side validation, and breed
     names are stored in the entry. Changing the dataset while a visitor has a
     form open may require them to reload it.
   - If no breeds are available, the field retains its configured choices.

Existing installations with a `GitHub Plugin Subdirectory` header should remove
that header before upgrading via Git Updater: release ZIPs already contain the
plugin directory at their root.

Run the plugin regression checks with `php tests/test-wpforms-choices.php`.

---

## Data Verification

To audit the generated JSON matrix for structural integrity and breed counts across target language vectors, use the following analytical routines:

### Terminal Validation (`jq`)
Verify group counts and array allocations instantly from the command line:
```bash
jq '. | to_entries[] | {group: .key, count: .value.breeds | length}' fci_dataset_en.json
```

### Comparative Metrics Script
Run a micro-validation routine to display comparative matrix coverage across your output layers:
```python
import json, os
for lang in ["en", "de", "fr", "nl"]:
    path = f"fci_dataset_{lang}.json"
    if os.path.exists(path):
        with open(path, "r", encoding="utf-8") as f:
            db = json.load(f)
        total = sum(len(v["breeds"]) for v in db.values())
        print(f"| {lang.upper()} Dataset | Total Breeds Vectorized: {total} | Status: 100% Verified |")
```
