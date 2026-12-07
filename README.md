# Figma → Claude → WordPress (Pro + Cornerstone) & Shopify

One design source (Figma), one set of design tokens, two build targets.
Claude reads the Figma file through the Figma MCP server and generates the code
for each platform from the same tokens and component specs.

```
                ┌──────────────────────────┐
                │  FIGMA (single source)   │
                │  Variables = tokens      │
                │  Components = blocks     │
                └────────────┬─────────────┘
                             │ Figma MCP server (Dev Mode)
                             ▼
                ┌──────────────────────────┐
                │  CLAUDE (Code / Project) │
                │  CLAUDE.md rules         │
                │  prompts/*.md            │
                └──────┬────────────┬──────┘
          tokens/tokens.json        │ component specs
                       │            │
        scripts/build-tokens.mjs    │
          ┌────────────┴───┐   ┌────┴─────────────┐
          ▼                ▼   ▼                  ▼
  wordpress/pro-child   shopify/theme (OS 2.0)
  - tokens.css          - assets/tokens.css
  - [shortcodes] used   - sections/*.liquid
    inside Cornerstone  - settings_schema colors
```

## Folder map

| Path | What it is |
|---|---|
| `CLAUDE.md` | Rules Claude follows. Paste into a **Claude Project's instructions**, or keep at the repo root for **Claude Code**. |
| `tokens/tokens.json` | Design tokens exported from Figma Variables (colors, type, spacing, radius). |
| `scripts/build-tokens.mjs` | Turns tokens into CSS for WordPress and Shopify, plus Shopify theme settings. `node scripts/build-tokens.mjs` |
| `wordpress/pro-child/` | Themeco Pro child theme. Loads tokens and registers reusable components as shortcodes you drop into Cornerstone. |
| `shopify/theme/` | Files to merge into a Shopify Online Store 2.0 theme (e.g. a Dawn copy). |
| `prompts/` | Copy-paste prompts for each step (Figma frame → Cornerstone, Figma frame → Shopify section, QA). |

## Phase 1 — Set up Figma so it converts cleanly

1. **Variables, not loose styles.** Create collections `color`, `type`, `space`, `radius`.
   Names like `color/primary`, `space/md` become `--color-primary`, `--space-md` on both platforms.
2. **Auto Layout everywhere.** Auto Layout maps to flexbox; absolute positioning does not convert well.
3. **Name frames by block**: `Section/Hero`, `Section/Feature Grid`, `Card/Product`. Each `Section/*`
   becomes one Cornerstone component and one Shopify section.
4. **Mark editable content** with layer names prefixed `@` (e.g. `@heading`, `@cta_label`, `@image`).
   Claude turns these into Cornerstone/shortcode attributes and Shopify schema settings.
5. **Breakpoints**: design Desktop 1440, Tablet 768, Mobile 375 for each section.

## Phase 2 — Connect Claude to Figma

Figma's official MCP server gives Claude the frame's layout, variables, and code hints.

**Claude Code (recommended for building files):**
```powershell
claude mcp add --transport http figma https://mcp.figma.com/mcp
```
Then run `/mcp` inside Claude Code and sign in to Figma. (Alternative: enable the
*Dev Mode MCP server* in the Figma desktop app → Preferences, which serves locally at
`http://127.0.0.1:3845/mcp`.) Needs a Figma plan with Dev Mode seats.

**Claude.ai Project (for planning/review):** create a Project, paste `CLAUDE.md` into its
instructions, and upload `tokens/tokens.json` plus Figma screenshots as project knowledge.

## Phase 3 — Tokens (one build, both platforms)

1. In Claude Code: *"Read the variables from this Figma file <link> and update tokens/tokens.json."*
2. `node scripts/build-tokens.mjs` writes:
   - `wordpress/pro-child/assets/tokens.css`
   - `shopify/theme/assets/tokens.css`
   - `shopify/theme/config/settings_schema.tokens.json` (merge into `settings_schema.json`)
3. In **Pro → Theme Options**, set Global Colors / Fonts to the same values (or reference
   `var(--color-primary)` in Cornerstone's color fields) so editors pick from the brand palette.

## Phase 4 — WordPress: Themeco Pro + Cornerstone

Cornerstone stores layouts as its own internal data, so generating that data directly is fragile.
The dependable path:

- **Global look** → `tokens.css` + `components.css` in the child theme.
- **Reusable Figma components** → PHP shortcodes in `wordpress/pro-child/inc/components.php`
  (example: `[ex_hero]`). Place them with Cornerstone's *Shortcode* or *Raw Content* element;
  editors change text via attributes.
- **Page layout** → build the Section/Row/Column structure in Cornerstone once, using the token
  values, then **save it as a Template/Component** and reuse it.
- Advanced: convert stable shortcodes to native Cornerstone custom elements
  (`cs_register_element`) so attributes show as builder controls. Check the API against your
  Cornerstone version's docs first.

Install: zip `wordpress/pro-child`, upload in **Appearance → Themes**, activate (Pro must be installed).

## Phase 5 — Shopify (Online Store 2.0)

```powershell
npm install -g @shopify/cli
```
```powershell
shopify theme init my-store-theme
```
Copy `shopify/theme/*` into it, merge `settings_schema.tokens.json` into `config/settings_schema.json`,
and add these two lines inside `<head>` in `layout/theme.liquid`:
```liquid
{{ 'tokens.css' | asset_url | stylesheet_tag }}
{% render 'ex-tokens-override' %}
```
Then preview:
```powershell
shopify theme dev --store your-store.myshopify.com
```
Each Figma `Section/*` becomes `sections/<name>.liquid` with a `{% schema %}` whose settings come
from the `@` layers, so merchants edit it in the theme editor. Push with `shopify theme push --unpublished`.

## Phase 6 — QA loop

Use `prompts/qa-visual-compare.md`: Claude compares a screenshot of the built page with the
Figma frame at 1440/768/375 and lists spacing/typography/color differences to fix.

## Definition of done per section

- [ ] Uses only token variables (no hard-coded hex/px outside tokens)
- [ ] Matches Figma at 1440 / 768 / 375 within ~4px
- [ ] All `@` layers editable (Cornerstone attribute / Shopify setting)
- [ ] Images lazy-loaded, alt text editable, headings in order
- [ ] Same section name in Figma, WP, and Shopify
