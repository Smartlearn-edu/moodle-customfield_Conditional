# Conditional Field (`customfield_conditional`)

A Moodle course custom field plugin for building **multi-root, unlimited-depth hierarchical conditional fields** with progressive disclosure, live preview, Report Builder integration, Backup & Restore support, and Moodle Mobile App compatibility.

## Example Use Cases

- **Course Delivery Mode:**
  - `Online` → `Synchronous` (Platform, Meeting link) or `Asynchronous`
  - `Offline` → Place / Venue + Session time
- **Certificate & Fees:**
  - `Includes certificate?` → `Yes` → `With fees` (`Electronic` / `Paper`) or `Free`
- **Combined Multi-Root Fields:** Bundle multiple independent conditional trees (e.g., Delivery Mode + Certificate) inside a single custom field, or create separate fields per topic.

## Features

- **11 Supported Node Types:**
  - **Branching (support nested child fields per option):** Dropdown select (`select`), Radio buttons (`radio`), Yes / No toggle (`yesno`), Multi-select (`multiselect`)
  - **Leaf inputs:** Short text (`text`), Textarea (`textarea`), Number (`number` with min/max/step), Date (`date`), Time (`time`), Date & time (`datetime`), URL (`url`)
- **Interactive Visual Tree Builder:**
  - Built directly inside Moodle's custom field configuration modal
  - **Expand / Fullscreen** mode for deep trees
  - **Live Preview** tab using the exact same progressive-disclosure widget as course settings
  - **JSON Import / Export** tab for backing up or sharing schemas
  - **Starter Presets** (Delivery Mode, Certificate & Fees, Combined)
  - Per-node **Required when visible**, **Hide from course display**, placeholder, help text, and numeric/text constraints
- **3 Course Display Modes:**
  - **Compact breadcrumb** (e.g. `Delivery mode: Online › Session type: Synchronous › Platform: Google Meet`)
  - **Labeled badges**
  - **Structured key-value list**
- **Moodle Ecosystem Integrations:**
  - **Report Builder:** Exposes columns and text filtering via searchable summary storage
  - **Backup & Restore:** Native `core_customfield` backup and restore round-trip support
  - **Multilang & RTL:** Full `format_string()` support (`{mlang}` / `<span class="multilang">`) and RTL-safe CSS logical properties
  - **Moodle Mobile App:** Includes `db/mobile.php` (`CoreCourseOptionsDelegate`) and Ionic 8 templates
  - **Privacy API:** Implements `null_provider` and `customfield_provider`
- **15 Languages Included:** `en`, `ar` (RTL), `es`, `fr`, `de`, `pt_br`, `it`, `nl`, `tr`, `zh_cn`, `pl`, `ja`, `ko`, `id`, `ru`.

## Requirements

- **Moodle:** 5.2 or 5.3 (`$plugin->requires = 2026042000`)
- **PHP:** 8.2 or higher

## Installation

### Option 1: Install via Moodle Admin UI (ZIP)
1. Download the release ZIP package.
2. Go to **Site administration → Plugins → Install plugins**.
3. Upload the ZIP file (plugin type: `Custom field type (customfield)`).
4. Complete the upgrade wizard.

### Option 2: Install via Git / CLI
```bash
git clone https://github.com/mohammad-nabil/moodle-customfield_conditional.git /path/to/moodle/public/customfield/field/conditional
php /path/to/moodle/public/admin/cli/upgrade.php --non-interactive
```

## Usage

1. Navigate to **Site administration → Courses → Course custom fields**.
2. Add a field of type **Conditional field**.
3. Choose your **Course display mode**, then use the **Builder** (or **Starter presets**) to create your conditional tree.
4. Edit any course's **Settings** to fill in the conditional fields — only active branches are validated and saved.

## Privacy

`customfield_conditional` implements Moodle's Privacy API (`\customfield_conditional\privacy\provider`). It does not store any personal data of its own; course metadata is stored in Moodle's core `{customfield_data}` table and exported cleanly via `customfield_provider`.

## License

This plugin is licensed under the [GNU GPL v3 or later](https://www.gnu.org/copyleft/gpl.html).
Copyright © 2026 Mohammad Nabil (<mohammad@smartlearn.education>).
