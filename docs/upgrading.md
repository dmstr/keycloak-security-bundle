<!-- file generated with AI assistance: Claude Code - 2026-12-14 22:29:40 UTC -->

# Upgrading

[Documentation index](README.md) · [Package README](../README.md)

Steps for the releases that need action. All other changes are listed in the [CHANGELOG](../CHANGELOG.md).

## 0.4.x to the next release

The defaults of `za:auth:token` point at Keycloak's built-in realm and client: `--realm-url` defaults to `http://keycloak:8080/realms/master` and `--client-id` to `admin-cli`. Applications that defined the service themselves and relied on its former project-specific defaults pass the realm URL and client id of their own Keycloak explicitly:

```bash
bin/console za:auth:token --realm-url=https://kc.example.com/realms/acme --client-id=my-client -u alice
```

The command was not registered as a service before this release, so only applications that defined the service themselves are affected.

## 0.3.x to 0.4.0

`TestAuthenticator` is registered only in the `test` environment. An application that references it in `dev` or `prod` fails at container compile time with `ServiceNotFoundException`. Move the `custom_authenticators` entry under `when@test`, see [test-authenticator.md](test-authenticator.md).

## 0.1.x to 0.2.0

PHP >= 8.4 is required.

See also: [console-commands.md](console-commands.md), [test-authenticator.md](test-authenticator.md)
