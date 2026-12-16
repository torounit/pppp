# AGENTS.md

## Commands

### PHP

```bash
composer install          # Install dependencies
composer lint             # Run PHPCS (uses phpcs.xml.dist)
composer lint:fix         # Auto-fix with PHPCBF
pnpm run test:php         # Run PHPUnit tests on wp-env (single site, then multisite)
```

Run `composer install` before `pnpm run test:php`: PHPUnit runs from `vendor/` inside the wp-env container.

To test another WordPress or PHP version, set `WP_ENV_CORE` (e.g. `WordPress/WordPress#6.8-branch`) and `WP_ENV_PHP_VERSION` before `pnpm run test:php:setup`.

### JavaScript tooling

The plugin has no JavaScript; Node is only used for wp-env and formatting.

```bash
pnpm install              # Install dependencies
pnpm run format           # Format JSON/YAML files
pnpm run lint:pkg-json    # Lint package.json
```

## Releasing

`README.md` is the WordPress.org readme. Add changelog entries under `### Unreleased`, then follow `.claude/skills/bump-version/SKILL.md`.

## Coding Standards

Follows WordPress Coding Standards (see `phpcs.xml.dist`). Classes are autoloaded from their name: `PPPP_Module_Core` lives in `PPPP/Module/Core.php`.
