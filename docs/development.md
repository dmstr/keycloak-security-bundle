<!-- file generated with AI assistance: Claude Code - 2026-12-14 22:31:34 UTC -->

# Development

[Documentation index](README.md) · [Package README](../README.md)

PHPUnit runs in a CLI-only container with PHP 8.5; no host PHP and no Keycloak are needed:

```bash
docker compose run --rm php
```

The container runs `composer install` and then `vendor/bin/phpunit`. The same suite runs on GitHub Actions (`.github/workflows/tests.yml`) on PHP 8.5 for pushes to `main`, `master` and `feature/**` and for pull requests. The package itself still supports PHP 8.4.

The functional tests boot `tests/Functional/TestKernel.php`, a minimal kernel with FrameworkBundle, SecurityBundle, LexikJWTAuthenticationBundle and this bundle, in two firewall variants (`jwt` as entry point, or an explicit `entry_point`).

See also: [test-authenticator.md](test-authenticator.md)
