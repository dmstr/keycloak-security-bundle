<!-- file generated with AI assistance: Claude Code - 2026-06-09 19:27:00 UTC -->

# dmstr/keycloak-security-bundle

[![Packagist](https://img.shields.io/packagist/v/dmstr/keycloak-security-bundle)](https://packagist.org/packages/dmstr/keycloak-security-bundle) [![Tests](https://github.com/dmstr/keycloak-security-bundle/actions/workflows/tests.yml/badge.svg)](https://github.com/dmstr/keycloak-security-bundle/actions/workflows/tests.yml) [![License](https://img.shields.io/packagist/l/dmstr/keycloak-security-bundle)](LICENSE)

Symfony Security for APIs whose users log in with Keycloak. LexikJWTAuthenticationBundle validates the access token; this bundle turns its claims into a `KeycloakUser` with `ROLE_*` roles from the realm roles, so the application needs no user table. It also ships a header-driven authenticator for functional tests, an opt-in RFC 9728 metadata endpoint that tells clients which Keycloak realm protects the API, and a console command that fetches a token for manual API calls.

## Installation

Requirements: PHP >= 8.4, Symfony 7 with FrameworkBundle, SecurityBundle, Console and HttpClient, [LexikJWTAuthenticationBundle](https://github.com/lexik/LexikJWTAuthenticationBundle) 3, configured to verify the tokens of your Keycloak realm.

```bash
composer require dmstr/keycloak-security-bundle
```

Symfony Flex registers the bundle. Without Flex, add it and LexikJWTAuthenticationBundle to `config/bundles.php`:

```php
Lexik\Bundle\JWTAuthenticationBundle\LexikJWTAuthenticationBundle::class => ['all' => true],
Dmstr\KeycloakSecurity\KeycloakSecurityBundle::class => ['all' => true],
```

## Configuration

Use the user provider on a JWT firewall and let Lexik read the user identifier from a Keycloak claim:

```yaml
# config/packages/lexik_jwt_authentication.yaml
lexik_jwt_authentication:
    public_key: '%env(resolve:JWT_PUBLIC_KEY)%'   # the realm's public key
    user_id_claim: sub                             # or preferred_username

# config/packages/security.yaml
security:
    providers:
        keycloak:
            id: Dmstr\KeycloakSecurity\Security\KeycloakUserProvider
    firewalls:
        api:
            pattern: ^/api
            stateless: true
            provider: keycloak
            jwt: ~
```

The bundle's own tree has two optional keys. Setting `realm_url` enables the RFC 9728 metadata endpoint; then also import the route:

```yaml
# config/packages/dmstr_keycloak_security.yaml
dmstr_keycloak_security:
    realm_url: '%env(KEYCLOAK_REALM_URL)%'
    # resource: 'https://api.example.com'   # default: scheme and host of the request

# config/routes/dmstr_keycloak_security.yaml
dmstr_keycloak_security:
    resource: '@KeycloakSecurityBundle/config/routes.yaml'
```

Without `realm_url`, do not import the route: its controller is not registered. Keys, defaults and the Lexik settings are in [docs/configuration.md](docs/configuration.md).

## Usage

```php
// In a controller: the authenticated user
/** @var \Dmstr\KeycloakSecurity\Security\KeycloakUser $user */
$user = $this->getUser();
$user->getUserIdentifier();      // the claim named by user_id_claim
$user->getEmail();               // email claim, '' if missing
$this->isGranted('ROLE_EDITOR'); // realm role "editor"
```

```yaml
# config/packages/security.yaml: functional tests without Keycloak
when@test:
    security:
        firewalls:
            api:
                custom_authenticators:
                    - Dmstr\KeycloakSecurity\Security\TestAuthenticator
```

```bash
# A token for manual API calls
bin/console za:auth:token --realm-url=https://kc.example.com/realms/acme \
  --client-id=my-cli -u alice --format=curl
```

| Entry point | Purpose |
|---|---|
| `Dmstr\KeycloakSecurity\Security\KeycloakUserProvider` | user provider service for Lexik's `jwt` authenticator |
| `Dmstr\KeycloakSecurity\Security\TestAuthenticator` | test-only authenticator, steered by `X-Test-*` headers |
| `GET /.well-known/oauth-protected-resource` | RFC 9728 metadata, only with `realm_url` |
| `za:auth:token` | fetch an access token with the password grant |

## Features

- `KeycloakUser` with identifier, roles, e-mail, given and family name from the token claims ([docs/user-and-roles.md](docs/user-and-roles.md))
- Realm roles mapped to `ROLE_*`, Keycloak's built-in roles skipped, `ROLE_USER` always added ([docs/user-and-roles.md](docs/user-and-roles.md))
- Test authenticator that sets roles and identifier per request and exists only in the `test` environment ([docs/test-authenticator.md](docs/test-authenticator.md))
- RFC 9728 protected resource metadata and a `resource_metadata` hint on 401 responses ([docs/protected-resource-metadata.md](docs/protected-resource-metadata.md))
- Console command for an access token, printed raw, as JSON, as curl header or as shell export ([docs/console-commands.md](docs/console-commands.md))

## Documentation

Detailed documentation: [docs/README.md](docs/README.md). Changes per release: [CHANGELOG.md](CHANGELOG.md).

## License

MIT, see [LICENSE](LICENSE).
