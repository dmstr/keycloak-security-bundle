<!-- file generated with AI assistance: Claude Code - 2026-12-14 22:31:34 UTC -->

# Test authenticator

[Documentation index](README.md) · [Package README](../README.md)

Functional tests of an API should not need a running Keycloak or a real token. `Dmstr\KeycloakSecurity\Security\TestAuthenticator` authenticates requests without any credential check for that purpose.

The bundle registers the service **only in the `test` environment** (a `when@test` block in its `config/services.yaml`). A reference to it from `dev` or `prod` fails at container compile time with a `ServiceNotFoundException`, instead of silently authenticating every request as an administrator.

> **Warning:** never wire `TestAuthenticator` outside a `when@test` block. It accepts every request without checking any credential.

## Wiring

Add the authenticator to the API firewall inside `when@test`:

```yaml
# config/packages/security.yaml
when@test:
    security:
        firewalls:
            api:
                custom_authenticators:
                    - Dmstr\KeycloakSecurity\Security\TestAuthenticator
```

Under `when@test` the firewall is merged into the base definition of `api`, so `jwt: ~` (or an `entry_point`) of the base firewall stays, and the test authenticator runs next to the JWT authenticator. The test authenticator supports every request unless the anonymous header is set. Lexik's authenticator only supports requests with an `Authorization: Bearer` header, so a test request without a token is handled by the test authenticator alone. A request that does send a bearer token also goes through the JWT authenticator, so tests should not send one.

The authenticator builds the `KeycloakUser` itself; the firewall's user provider is not called.

## Default user

Without any of the headers below, every request is authenticated as:

| | |
|---|---|
| Identifier | `test-admin` |
| Roles | `ROLE_ADMIN`, plus `ROLE_USER` from `KeycloakUser` |
| E-mail | `admin@test.example.com` |
| Name | `Test` `Admin` (given, family) |

## Headers

Three request headers change the user per request. Their names are a public contract and available as class constants (`TestAuthenticator::HEADER_ROLES`, `HEADER_USER`, `HEADER_AUTH`), as are the two derived identifiers (`ADMIN_IDENTIFIER`, `USER_IDENTIFIER`).

| Header | Effect |
|---|---|
| `X-Test-Roles: ROLE_FOO, ROLE_BAR` | Comma-separated, whitespace trimmed, empty entries ignored; replaces `ROLE_ADMIN`. The identifier becomes `test-user` (e-mail `user@test.example.com`, name `Test User`) unless the list contains `ROLE_ADMIN`, then it stays `test-admin`. An empty value means authenticated with only `ROLE_USER`. |
| `X-Test-User: alice` | Replaces the derived identifier, for example to test ownership with two users. Roles, e-mail and name still follow `X-Test-Roles`. An empty or whitespace-only value falls back to the derived identifier. |
| `X-Test-Auth: anonymous` | Case-insensitive. The authenticator steps back (`supports()` returns `false`), no token is created, and `access_control` answers 401 regardless of the other headers. Any other value is ignored. |

## Anonymous requests and the entry point

The bundle ships **no** entry point: Symfony refuses two entry-point authenticators on one firewall without an explicit `entry_point`, and Lexik's authenticator already is one. A 401 is produced in any case, because without an entry point Symfony throws an `HttpException(401)`; the entry point only shapes body and headers:

1. The `jwt: ~` authenticator of the base firewall is the entry point. An anonymous test request then gets Lexik's JSON body and a `WWW-Authenticate: Bearer` header, like a real client without a token.
2. The application sets `entry_point: App\Security\MyEntryPoint` on the firewall, and that service answers.

## Example

Symfony's test client passes the headers as `HTTP_*` server parameters:

```php
$client->request('GET', '/api/things', server: [
    'HTTP_X_TEST_ROLES' => 'ROLE_EDITOR',
    'HTTP_X_TEST_USER' => 'alice',
]);
self::assertResponseIsSuccessful();

$client->request('GET', '/api/things', server: [
    'HTTP_X_TEST_AUTH' => 'anonymous',
]);
self::assertResponseStatusCodeSame(401);
```

See also: [user-and-roles.md](user-and-roles.md), [configuration.md](configuration.md)
