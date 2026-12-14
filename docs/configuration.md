<!-- file generated with AI assistance: Claude Code - 2026-12-14 22:31:34 UTC -->

# Configuration

[Documentation index](README.md) · [Package README](../README.md)

## Bundle keys

The root key is `dmstr_keycloak_security`. Both keys are optional; without them the bundle only registers the user provider and the console command (and the test authenticator in the `test` environment).

| Key | Default | Effect |
|---|---|---|
| `realm_url` | `null` | Keycloak realm URL, which is the OIDC issuer, e.g. `https://kc.example.com/realms/acme`. Setting it registers the [protected resource metadata](protected-resource-metadata.md) controller and the 401 listener. An empty string counts as unset. |
| `resource` | `null` | RFC 9728 resource identifier of the API. `null` uses the scheme and host of each request. An empty string is used as is; leave the key out (or set it to `~`) to fall back to the request host. Has no effect without `realm_url`. |

```yaml
# config/packages/dmstr_keycloak_security.yaml
dmstr_keycloak_security:
    realm_url: '%env(KEYCLOAK_REALM_URL)%'
    resource: 'https://api.example.com'
```

The environment variable name is the application's choice; the bundle reads no environment variable itself.

## Route

With `realm_url` set, import the metadata route:

```yaml
# config/routes/dmstr_keycloak_security.yaml
dmstr_keycloak_security:
    resource: '@KeycloakSecurityBundle/config/routes.yaml'
```

It defines `dmstr_keycloak_security.protected_resource_metadata`: `GET /.well-known/oauth-protected-resource`. Without `realm_url` the controller service does not exist, so the route must not be imported.

## Lexik and the firewall

The bundle does not validate tokens. LexikJWTAuthenticationBundle does, and it needs two settings for Keycloak tokens:

- A key to verify the signature: `public_key` with the realm's RS256 public key (Keycloak admin console, realm settings, keys), or any other verification setup Lexik supports.
- `user_id_claim`: Lexik's default is `username`, a claim Keycloak does not issue. Use `sub` (stable, survives a rename in Keycloak) or `preferred_username`. The value becomes `KeycloakUser::getUserIdentifier()`.

```yaml
# config/packages/lexik_jwt_authentication.yaml
lexik_jwt_authentication:
    public_key: '%env(resolve:JWT_PUBLIC_KEY)%'
    encoder:
        signature_algorithm: RS256
    user_id_claim: sub
```

The admin console shows the public key as bare base64 without PEM armour, and Lexik uses a value that is not a file path as the key itself, so a pasted console value does not verify. Save the key as a PEM file, wrapped in `-----BEGIN PUBLIC KEY-----` and `-----END PUBLIC KEY-----`, and point `JWT_PUBLIC_KEY` to that file.

The firewall uses Lexik's `jwt` authenticator with the bundle's provider. The service id is the class name:

```yaml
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
    access_control:
        - { path: ^/api, roles: IS_AUTHENTICATED_FULLY }
```

If the metadata endpoint is enabled and a firewall covers `/.well-known/`, leave that path anonymous (`PUBLIC_ACCESS`).

## Services

| Service id | Registered | Purpose |
|---|---|---|
| `Dmstr\KeycloakSecurity\Security\KeycloakUserProvider` | always, public | user provider, see [user-and-roles.md](user-and-roles.md) |
| `Dmstr\KeycloakSecurity\Command\GetTokenCommand` | always | `za:auth:token`, see [console-commands.md](console-commands.md) |
| `Dmstr\KeycloakSecurity\Security\TestAuthenticator` | `test` environment only, public | see [test-authenticator.md](test-authenticator.md) |
| `Dmstr\KeycloakSecurity\Controller\ProtectedResourceMetadataController` | with `realm_url`, public | metadata endpoint |
| `Dmstr\KeycloakSecurity\EventListener\ProtectedResourceMetadataListener` | with `realm_url` | `kernel.response` listener for 401 responses |

See also: [user-and-roles.md](user-and-roles.md), [protected-resource-metadata.md](protected-resource-metadata.md)
