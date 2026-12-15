<!-- file generated with AI assistance: Claude Code - 2026-12-14 22:31:34 UTC -->

# Console commands

[Documentation index](README.md) · [Package README](../README.md)

## za:auth:token

Fetches an access token from Keycloak with the OAuth 2.0 password grant, for manual API calls in development and tests.

```bash
bin/console za:auth:token [-u USERNAME] [-p PASSWORD] [--realm-url=URL] [-c CLIENT_ID] [-f FORMAT]
```

| Option | Default | Meaning |
|---|---|---|
| `-u`, `--username` | prompted | Keycloak username |
| `-p`, `--password` | prompted, hidden | password |
| `--realm-url` | `http://keycloak:8080/realms/master` | realm URL without trailing slash; a trailing slash is stripped |
| `-c`, `--client-id` | `admin-cli` | client that issues the token |
| `-f`, `--format` | `token` | output, see below |

The defaults are Keycloak's built-in realm and client on a host named `keycloak`, typical for a Docker Compose setup. A token from them is only accepted by an API configured for that realm, so pass `--realm-url` and `--client-id` of your application.

The command posts to `{realm-url}/protocol/openid-connect/token`. The client must allow the password grant: in Keycloak, a public client with "Direct access grants" enabled. It does not read `dmstr_keycloak_security.realm_url`.

| Format | Output |
|---|---|
| `token` | the raw access token |
| `json` | the full token response, pretty-printed |
| `curl` | `-H "Authorization: Bearer <token>"` |
| `env` | `export ACCESS_TOKEN=<token>` |

An unknown format prints the raw token.

```bash
eval "$(bin/console za:auth:token --realm-url=https://kc.example.com/realms/acme -c my-cli -u alice -f env)"
curl -H "Authorization: Bearer $ACCESS_TOKEN" https://api.example.com/api/things
```

The command exits with 1 if username or password is empty, the request fails, or Keycloak answers with a status other than 200; it then prints the error, for a Keycloak answer its `error_description`, and the endpoint. A password passed with `-p` ends up in the shell history; omit it to be prompted.

See also: [configuration.md](configuration.md), [upgrading.md](upgrading.md)
