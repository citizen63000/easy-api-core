<?php

namespace EasyApiCore\Tests\DependencyInjection;

use EasyApiCore\DependencyInjection\EasyApiCoreExtension;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;

class EasyApiCoreExtensionTest extends TestCase
{
    public function testLoadWithEmptyConfiguration(): void
    {
        $extension = new EasyApiCoreExtension();
        $container = new ContainerBuilder();

        $extension->load([], $container);

        // With empty config, the extension processes it and may set parameters
        // Check that no exception is thrown
        $this->assertTrue(true);
    }

    public function testLoadWithInheritanceConfiguration(): void
    {
        $extension = new EasyApiCoreExtension();
        $container = new ContainerBuilder();

        $configs = [
            [
                'inheritance' => [],
            ],
        ];

        // This should not throw an exception
        $extension->load($configs, $container);
        $this->assertTrue(true);
    }

    public function testExtensionClass(): void
    {
        $extension = new EasyApiCoreExtension();
        $this->assertInstanceOf(\Symfony\Component\HttpKernel\DependencyInjection\Extension::class, $extension);
    }

    public function testLoadWithSimpleConfig(): void
    {
        $extension = new EasyApiCoreExtension();
        $container = new ContainerBuilder();

        $configs = [
            [
                'inheritance' => [],
            ],
        ];

        $extension->load($configs, $container);
        
        // Just verify it doesn't throw
        $this->assertTrue(true);
    }
}
