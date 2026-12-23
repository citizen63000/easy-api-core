<?php

namespace EasyApiCore\Tests\Framework\Command;

use Doctrine\Persistence\ManagerRegistry;
use EasyApiCore\Command\AbstractCommand;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Concrete command class for testing AbstractCommand
 */
class TestCommand extends AbstractCommand
{
    public function callGet(string $id, int $invalidBehavior = ContainerInterface::EXCEPTION_ON_INVALID_REFERENCE): ?object
    {
        return $this->get($id, $invalidBehavior);
    }

    public function callGetContainer(): ContainerInterface
    {
        return $this->getContainer();
    }

    public function callGetDoctrine(): ManagerRegistry
    {
        return $this->getDoctrine();
    }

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

        $this->assertEquals('test:command', $command->getName());
    }

    public function testConstructorWithoutName(): void
    {
        $command = new TestCommand();

        $this->assertNull($command->getName());
    }

    public function testConstructorWithContainer(): void
    {
        $container = $this->createMock(ContainerInterface::class);
        $command = new TestCommand('test:command', $container);

        $this->assertSame($container, $command->callGetContainer());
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

    public function testGet(): void
    {
        $service = new \stdClass();
        $container = $this->createMock(ContainerInterface::class);
        $container->expects($this->once())
            ->method('get')
            ->with('test.service', ContainerInterface::EXCEPTION_ON_INVALID_REFERENCE)
            ->willReturn($service);

        $command = new TestCommand('test:command', $container);

        $result = $command->callGet('test.service');

        $this->assertSame($service, $result);
    }

    public function testGetDoctrineWhenServiceExists(): void
    {
        $doctrine = $this->createMock(ManagerRegistry::class);
        $container = $this->createMock(ContainerInterface::class);
        $container->expects($this->once())
            ->method('has')
            ->with('doctrine')
            ->willReturn(true);
        $container->expects($this->once())
            ->method('get')
            ->with('doctrine')
            ->willReturn($doctrine);

        $command = new TestCommand('test:command', $container);

        $result = $command->callGetDoctrine();

        $this->assertSame($doctrine, $result);
    }

    public function testGetDoctrineWhenServiceNotExists(): void
    {
        $container = $this->createMock(ContainerInterface::class);
        $container->expects($this->once())
            ->method('has')
            ->with('doctrine')
            ->willReturn(false);

        $command = new TestCommand('test:command', $container);

        $this->expectException(\LogicException::class);
        $this->expectExceptionMessage('The DoctrineBundle is not registered in your application');

        $command->callGetDoctrine();
    }

    public function testGetParameter(): void
    {
        $container = $this->createMock(ContainerInterface::class);
        $container->expects($this->once())
            ->method('getParameter')
            ->with('kernel.environment')
            ->willReturn('test');

        $command = new TestCommand('test:command', $container);

        $result = $command->getParameter('kernel.environment');

        $this->assertEquals('test', $result);
    }

    public function testGetParameterWithDifferentTypes(): void
    {
        $container = $this->createMock(ContainerInterface::class);
        $container->method('getParameter')
            ->willReturnMap([
                ['string.param', 'value'],
                ['int.param', 42],
                ['bool.param', true],
                ['array.param', ['key' => 'value']],
                ['null.param', null],
            ]);

        $command = new TestCommand('test:command', $container);

        $this->assertEquals('value', $command->getParameter('string.param'));
        $this->assertEquals(42, $command->getParameter('int.param'));
        $this->assertTrue($command->getParameter('bool.param'));
        $this->assertEquals(['key' => 'value'], $command->getParameter('array.param'));
        $this->assertNull($command->getParameter('null.param'));
    }

    public function testCommandExtendsSymfonyCommand(): void
    {
        $command = new TestCommand('test:command');

        $this->assertInstanceOf(\Symfony\Component\Console\Command\Command::class, $command);
    }
}
