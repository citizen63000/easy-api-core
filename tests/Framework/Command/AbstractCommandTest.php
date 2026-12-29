<?php

namespace EasyApiCore\Tests\Framework\Command;

use EasyApiCore\Command\AbstractCommand;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Output\OutputInterface;

/**
 * Concrete command class for testing AbstractCommand.
 */
class TestCommand extends AbstractCommand
{
    protected function configure(): void
    {
        // Empty configure for testing
    }

    protected function execute($input, $output): int
    {
        return 0;
    }
}

class AbstractCommandTest extends TestCase
{
    public function testConstructorWithName(): void
    {
        $command = new TestCommand('test:command');

        $this->assertSame('test:command', $command->getName());
    }

    public function testConstructorWithoutName(): void
    {
        $command = new TestCommand();

        $this->assertNull($command->getName());
    }

    public function testWriteLog(): void
    {
        $output = $this->createMock(OutputInterface::class);
        $output->expects($this->once())
            ->method('writeln')
            ->with($this->stringContains('Test message'), 0);

        $command = new TestCommand('test:command');
        $command->writeLog($output, 'Test message');
    }

    public function testWriteLogWithOption(): void
    {
        $output = $this->createMock(OutputInterface::class);
        $output->expects($this->once())
            ->method('writeln')
            ->with($this->stringContains('Error message'), OutputInterface::VERBOSITY_VERBOSE);

        $command = new TestCommand('test:command');
        $command->writeLog($output, 'Error message', OutputInterface::VERBOSITY_VERBOSE);
    }

    public function testCommandExtendsSymfonyCommand(): void
    {
        $command = new TestCommand('test:command');

        $this->assertInstanceOf(\Symfony\Component\Console\Command\Command::class, $command);
    }
}
