# Boilerplate Child Theme

A modern child theme for the [Boilerplate](https://github.com/folkhack/boilerplate) WordPress parent theme.

This child theme is intentionally small. The parent theme owns the reusable WordPress systems, templates, SASS architecture, Bootstrap 5 integration, JavaScript behavior, media handling, comments, search, layout, and build conventions. The child theme owns project-specific configuration, SASS variable overrides, final CSS/JS additions, and optional template overrides.

https://wp-boilerplate.folkhack.com

---

## Parent theme requirement

Install this theme next to the parent theme using the standard WordPress child theme layout:

```text
wp-content/themes/boilerplate/
wp-content/themes/boilerplate-child/
```

The child theme `style.css` uses:

```css
Template: boilerplate
```

---

## What this child theme owns

- [`config.php`](config.php) - full Boilerplate configuration override layer.
- [`functions.php`](functions.php) - child bootstrap and asset enqueue fallback logic.
- [`assets/sass/variables.scss`](assets/sass/variables.scss) - compile-time SASS variable overrides.
- [`assets/sass/child.scss`](assets/sass/child.scss) - final front-end child styles.
- [`assets/js/child.js`](assets/js/child.js) - final front-end child JavaScript.
- [`vite.config.mjs`](vite.config.mjs) - Vite build pipeline aligned with the parent theme.

---

## Build model

The parent theme enqueue layer uses the active stylesheet directory. That means when a child theme is active, WordPress expects the child theme to provide the compiled theme bundle.

This child theme preserves that model:

```text
dist/js/theme.js
dist/css/theme.css
dist/css/admin.css
dist/css/editor.css
dist/font/...
```

Before the child theme has been built, [`functions.php`](functions.php) falls back to the parent theme's compiled assets so the site does not break during early setup. After `npm run build`, the child theme's full compiled bundle is used.

---

## Install

```bash
npm install
```

## Build commands

```bash
npm run build
npm run build:dev
npm run compile
npm run compile:dev
npm run watch
```

Command behavior:

- `build` - production build and install/font asset copy.
- `build:dev` - development build with sourcemaps and install/font asset copy.
- `compile` - production compile without copying install/font assets.
- `compile:dev` - development compile with sourcemaps and without install/font asset copy.
- `watch` - development watch mode with sourcemaps and build-error beep support.

---

## Parent path

By default, the build expects the parent theme at:

```text
../boilerplate
```

Override that path with:

```bash
BP_PARENT_THEME_ROOT=/absolute/path/to/boilerplate npm run build
```

---

## SASS override flow

[`assets/sass/theme.scss`](assets/sass/theme.scss) compiles the full parent theme stack and loads child override files in the correct order.

Important order:

1. Parent SASS functions.
2. Bootstrap functions.
3. Child [`variables.scss`](assets/sass/variables.scss).
4. Parent Bootstrap variable overrides.
5. Bootstrap 5 variables/maps/mixins.
6. Parent theme variables.
7. Bootstrap 5 modules.
8. Parent theme modules.
9. Child [`child.scss`](assets/sass/child.scss).

Use [`variables.scss`](assets/sass/variables.scss) for compile-time token overrides. Use [`child.scss`](assets/sass/child.scss) for final CSS/SASS additions.

---

## JavaScript flow

[`assets/js/main.js`](assets/js/main.js) imports the same Bootstrap 5 and parent theme JavaScript systems used by the parent theme, then loads [`assets/js/child.js`](assets/js/child.js) last.

Use [`child.js`](assets/js/child.js) for project-specific JavaScript.

---

## Git / dist policy

`dist/` is intentionally **not ignored**.

For GitHub/Composer/ZIP installs, a WordPress theme should be usable without requiring Node on the server. Commit production build output after running:

```bash
npm run build
```

Do not commit `node_modules/` or development sourcemaps.

---

## Composer

This theme is a WordPress theme package:

```json
"type": "wordpress-theme"
```

The matching site seat can install it from GitHub by tag, for example `1.0.0`.

---

## Template overrides

Add template overrides only when a project needs different markup or behavior. Prefer parent configuration, hooks, and small partial overrides before copying full templates.

---

## Rule of thumb

Keep reusable systems in the parent theme. Keep client/project-specific behavior in this child theme. Build the child before release, commit `dist/`, and tag releases for the site seat to consume.

---

## Header image attribution

Photo by [Masaaki Komori](https://unsplash.com/photos/pink-flowers-with-green-leaves-8arpKmsEQuA?utm_source=unsplash&utm_medium=referral&utm_content=creditCopyText)
