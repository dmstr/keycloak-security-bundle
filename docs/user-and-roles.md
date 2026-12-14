<!-- file generated with AI assistance: Claude Code - 2026-12-14 22:31:34 UTC -->

# User and roles

[Documentation index](README.md) · [Package README](../README.md)

`KeycloakUserProvider` implements Lexik's `PayloadAwareUserProviderInterface`. After Lexik has verified a token, it passes the identifier and the decoded payload, and the provider builds a `KeycloakUser` from them. No user is loaded from a database and nothing is stored; `refreshUser()` returns the user unchanged, so the firewall should be stateless.

## Claims

| `KeycloakUser` method | Source | When missing |
|---|---|---|
| `getUserIdentifier()` | the claim named by Lexik's `user_id_claim`, see [configuration.md](configuration.md) | Lexik rejects the token |
| `getRoles()` | `realm_access.roles`, mapped as below | only `ROLE_USER` |
| `getEmail()` | `email` | `''` |
| `getGivenName()` | `given_name` | `''` |
| `getFamilyName()` | `family_name` | `''` |

Keycloak puts `email`, `given_name` and `family_name` into the access token through the client scopes `email` and `profile`; if a client does not request them, the getters return empty strings.

`loadUserByIdentifier()` without a payload returns a `KeycloakUser` with the identifier only and no roles besides `ROLE_USER`. Lexik does not call it while the provider is payload-aware.

## Role mapping

Each realm role becomes `ROLE_` plus the role name in upper case:

| Realm role | Symfony role |
|---|---|
| `admin` | `ROLE_ADMIN` |
| `editor` | `ROLE_EDITOR` |
| `api-reader` | `ROLE_API-READER` (the hyphen stays) |

Skipped, because Keycloak assigns them to every user:

- roles starting with `default-roles-` (the realm's composite default role)
- `offline_access`
- `uma_authorization`

`getRoles()` always adds `ROLE_USER`, so every authenticated user satisfies `ROLE_USER` even without realm roles. Duplicates are removed.

Client roles (`resource_access.<client>.roles`) are not read. To use them, map them into `realm_access.roles` with a Keycloak protocol mapper (the "User Client Role" mapper with the token claim name `realm_access.roles`). `role_hierarchy` in `security.yaml` can then group the mapped roles.

See also: [configuration.md](configuration.md), [test-authenticator.md](test-authenticator.md)
