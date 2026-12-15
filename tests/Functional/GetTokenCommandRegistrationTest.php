<?php
// file generated with AI assistance: Claude Code - 2026-12-14 22:29:40 UTC

declare(strict_types=1);

namespace Dmstr\KeycloakSecurity\Tests\Functional;

use Dmstr\KeycloakSecurity\Command\GetTokenCommand;
use PHPUnit\Framework\TestCase;
use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Component\Console\Command\LazyCommand;
use Symfony\Component\Filesystem\Filesystem;

/**
 * The bundle registers {@see GetTokenCommand}, so an application that only
 * enables the bundle gets the console command `za:auth:token`.
 */
final class GetTokenCommandRegistrationTest extends TestCase
{
    protected function setUp(): void
    {
        (new Filesystem())->remove(TestKernel::baseDir('test', TestKernel::VARIANT_JWT));
    }

    public function testCommandIsRegistered(): void
    {
        $kernel = new TestKernel('test', true, TestKernel::VARIANT_JWT);
        $kernel->boot();

        try {
            $application = new Application($kernel);

            self::assertTrue($application->has('za:auth:token'));

            $command = $application->find('za:auth:token');
            if ($command instanceof LazyCommand) {
                $command = $command->getCommand();
            }
            self::assertInstanceOf(GetTokenCommand::class, $command);
        } finally {
            $kernel->shutdown();
        }
    }
}
