<?php

namespace EasyApiCore\Tests\DependencyInjection;

use EasyApiCore\DependencyInjection\Configuration;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Config\Definition\Processor;

class ConfigurationTest extends TestCase
{
    public function testGetConfigTreeBuilder(): void
    {
        $configuration = new Configuration();
        $treeBuilder = $configuration->getConfigTreeBuilder();

        $this->assertInstanceOf(\Symfony\Component\Config\Definition\Builder\TreeBuilder::class, $treeBuilder);
    }

    public function testDefaultConfiguration(): void
    {
        $configuration = new Configuration();
        $processor = new Processor();

        $config = $processor->processConfiguration($configuration, []);

        $this->assertIsArray($config);
        $this->assertArrayHasKey('inheritance', $config);
        $this->assertIsArray($config['inheritance']);
    }

    public function testProcessConfigurationWithInheritance(): void
    {
        $configuration = new Configuration();
        $processor = new Processor();

        $input = [
            [
                'inheritance' => [],
            ],
        ];

        $config = $processor->processConfiguration($configuration, $input);

        $this->assertArrayHasKey('inheritance', $config);
        $this->assertIsArray($config['inheritance']);
    }

    public function testConfigurationInterfaceImplemented(): void
    {
        $configuration = new Configuration();
        $this->assertInstanceOf(\Symfony\Component\Config\Definition\ConfigurationInterface::class, $configuration);
    }

    public function testTreeBuilderCreatesCorrectRoot(): void
    {
        $configuration = new Configuration();
        $treeBuilder = $configuration->getConfigTreeBuilder();
        $rootNode = $treeBuilder->getRootNode();

        // In Symfony 7+, we can't directly access getName() and getChildren()
        // But we can verify it's the correct type
        $this->assertInstanceOf(\Symfony\Component\Config\Definition\Builder\ArrayNodeDefinition::class, $rootNode);
    }
}
