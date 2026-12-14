<!-- file generated with AI assistance: Claude Code - 2026-12-14 22:29:40 UTC -->

# Upgrading

[Documentation index](README.md) · [Package README](../README.md)

Steps for the releases that need action. All other changes are listed in the [CHANGELOG](../CHANGELOG.md).

## 0.4.x to the next release

The defaults of `za:auth:token` point at Keycloak's built-in realm and client: `--realm-url` defaults to `http://keycloak:8080/realms/master` and `--client-id` to `admin-cli`. Scripts that relied on the old defaults pass both options explicitly:

```bash
bin/console za:auth:token --realm-url=https://kc.example.com/realms/acme --client-id=my-client -u alice
```

The command was not registered as a service before this release, so only applications that defined the service themselves are affected.
