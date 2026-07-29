# Website image inventory

This is the source of truth for website photography. Check this list before commissioning, downloading, or uploading an image so that one subject is not sourced more than once.

## Public image structure

| Folder | Purpose |
|---|---|
| `public/images/brand` | Approved logo and brand marks |
| `public/images/home` | Homepage-only cards and supporting imagery |
| `public/images/institutions` | Education and professional-membership logos |
| `public/images/people` | Approved team portraits |
| `public/images/placeholders` | Deliberate generic fallbacks only |
| `public/images/practices/immigration` | Immigration photography, including the immigration hero |
| `public/images/practices/privacy-compliance` | Privacy, compliance, healthcare, AI, cyber, contracts, and governance photography |
| `public/images/resources` | Optimized resource-card banners |
| `public/images/resource-covers` | One unique cover photograph per published seeded resource |
| `public/images/services` | Two coordinated photographs per legal service |
| `public/images/pwa` | App and install icons |

High-quality source archives belong in `docs/image-sources`, not in the web-accessible `public` directory.
Unsplash source identifiers for downloaded service and resource photography are recorded in `docs/image-sources/unsplash-photo-ids.csv`.

## Images already present

| Subject ID | Canonical public asset |
|---|---|
| Immigration hero | `images/practices/immigration/immigration-hero.png` |
| Immigration family consultation | `images/practices/immigration/immigration-family.jpg` |
| Immigration journey | `images/practices/immigration/immigration-journey.jpg` |
| Immigration document planning | `images/practices/immigration/immigration-documents.jpg` |
| Privacy and compliance hero | `orina_law_pc_hero_images/privacy-compliance.webp` |
| Privacy executive counsel | `images/practices/privacy-compliance/privacy-executive-counsel.jpg` |
| Regulatory governance | `images/practices/privacy-compliance/regulatory-governance.jpg` |
| Healthcare compliance | `images/practices/privacy-compliance/healthcare-compliance.jpg` |
| AI governance | `images/practices/privacy-compliance/ai-governance.jpg` |
| Technology contracts | `images/practices/privacy-compliance/technology-contracts.jpg` |
| Cyber legal readiness | `images/practices/privacy-compliance/cyber-legal-readiness.jpg` |
| Industries we serve | `images/home/industries-we-serve.webp` |
| Dr. Jephnei Orina portrait | `images/people/jephnei-orina.jpeg` |

The `home` and `resources` folders also contain section-specific optimized derivatives. Those derivatives are not new subject requirements.

## Images still needed

Only the following new subjects are missing:

1. `winny-koech-1200x1500.webp` — approved leadership portrait matching Dr. Orina’s framing and lighting.
2. `legal-resources-1600x1200.webp` — neutral legal guides/resources scene for the homepage resource feature.
3. `professional-workspace-1600x1200.webp` — neutral law-office fallback suitable for both practice areas.

Until the last two are supplied, the site intentionally reuses existing relevant imagery through `config/site-images.php`; do not source additional substitutes.

## Duplicate-prevention rules

1. Search this inventory and `public/images` by subject before adding an asset.
2. Reuse a canonical subject and create crop/format derivatives only when the layout needs another aspect ratio.
3. Keep exactly one approved portrait master per person in `images/people`.
4. Name derivatives as `<subject>-<width>x<height>.<format>`.
5. Add every genuinely new subject to this file before placing it in `public/images`.
6. Keep editable originals, ZIP archives, and licensed masters outside `public`.

For production dimensions, cropping, licensing, accessibility, and art direction, see [canva-image-guide.md](canva-image-guide.md).
