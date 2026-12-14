<!-- file generated with AI assistance: Claude Code - 2026-12-14 22:31:34 UTC -->

# Protected resource metadata (RFC 9728)

[Documentation index](README.md) · [Package README](../README.md)

A client that knows only the API's URL can discover which authorization server protects it ([RFC 9728](https://www.rfc-editor.org/rfc/rfc9728)). The feature is opt-in: set `dmstr_keycloak_security.realm_url` and import the route, see [configuration.md](configuration.md).

## Endpoint

`GET /.well-known/oauth-protected-resource`, route name `dmstr_keycloak_security.protected_resource_metadata`:

```json
{
  "resource": "https://api.example.com",
  "authorization_servers": ["https://kc.example.com/realms/acme"],
  "bearer_methods_supported": ["header"]
}
```

| Field | Value |
|---|---|
| `resource` | `dmstr_keycloak_security.resource`, or the scheme and host of the request |
| `authorization_servers` | one entry, `realm_url` |
| `bearer_methods_supported` | always `["header"]` |

`authorization_servers[0]` is the OIDC issuer, so standard OIDC discovery (`{issuer}/.well-known/openid-configuration`) takes over from there.

The document is public metadata: the response carries `Access-Control-Allow-Origin: *` and `Cache-Control: max-age=3600, public`. A firewall that covers `/.well-known/` must leave it anonymous.

## Hint on 401 responses

With `realm_url` set, a `kernel.response` listener points every 401 response of a main request to the document (RFC 9728 section 5.1):

```
WWW-Authenticate: Bearer resource_metadata="https://api.example.com/.well-known/oauth-protected-resource"
```

The base URL is `resource` again, or the scheme and host of the request. The listener runs for every firewall, not only the API's.

It **replaces** an existing `WWW-Authenticate` header, such as Lexik's `Bearer` challenge, including any `error` or `error_description` parameters in it. A header that already contains `resource_metadata` is left alone, so a more specific authenticator can set its own.

See also: [configuration.md](configuration.md), [console-commands.md](console-commands.md)
