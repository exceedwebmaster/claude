# Prompt: build one Figma section for both platforms

Build this Figma section for WordPress (Pro + Cornerstone) and Shopify, following CLAUDE.md:
<FIGMA FRAME LINK — right-click the Section/<Name> frame → Copy link to selection>

1. Pull the design, variables and a screenshot from Figma (desktop, tablet, mobile frames).
2. Write a short spec: editable fields (from `@` layers), layout per breakpoint, tokens used.
3. WordPress: add `ex_<name>` shortcode to `wordpress/pro-child/inc/components.php`,
   styles to `assets/components.css`, and give me Cornerstone steps
   (Section/Row/Column settings + where to place the shortcode + example shortcode with attributes).
4. Shopify: create `shopify/theme/sections/ex-<name>.liquid` with schema + presets,
   same markup/classes as the shortcode. Repeating items become blocks.
5. Copy components.css to the Shopify assets folder.
6. List anything that doesn't match Figma exactly.
