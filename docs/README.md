<!-- file generated with AI assistance: Claude Code - 2026-12-14 22:31:34 UTC -->

# Documentation

[Package README](../README.md)

| File | Content |
|---|---|
| [configuration.md](configuration.md) | Bundle keys, Lexik settings, firewall, route import |
| [user-and-roles.md](user-and-roles.md) | Which claims fill `KeycloakUser`, how realm roles become `ROLE_*` |
| [test-authenticator.md](test-authenticator.md) | Functional tests without Keycloak: wiring, headers, entry point |
| [protected-resource-metadata.md](protected-resource-metadata.md) | RFC 9728 endpoint and the `WWW-Authenticate` hint on 401 responses |
| [console-commands.md](console-commands.md) | `za:auth:token`: options, output formats, Keycloak client setup |
| [upgrading.md](upgrading.md) | Upgrade steps for breaking releases |
| [development.md](development.md) | Running the tests |

Where to start: [configuration.md](configuration.md), because the bundle only works on a firewall where Lexik verifies Keycloak's tokens.
