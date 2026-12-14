<?php
// file generated with AI assistance: Claude Code - 2026-12-14 22:29:40 UTC

declare(strict_types=1);

namespace Dmstr\KeycloakSecurity\Tests\Command;

use Dmstr\KeycloakSecurity\Command\GetTokenCommand;
use PHPUnit\Framework\TestCase;

final class GetTokenCommandTest extends TestCase
{
    public function testDefaultsPointAtKeycloakBuiltIns(): void
    {
        $definition = (new GetTokenCommand())->getDefinition();

        self::assertSame('http://keycloak:8080/realms/master', $definition->getOption('realm-url')->getDefault());
        self::assertSame('admin-cli', $definition->getOption('client-id')->getDefault());
        self::assertSame('token', $definition->getOption('format')->getDefault());
    }
}
