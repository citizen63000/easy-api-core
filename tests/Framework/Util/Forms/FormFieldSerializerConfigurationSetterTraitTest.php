<?php

namespace EasyApiCore\Tests\Framework\Util\Forms;

use EasyApiCore\Util\Forms\FormFieldSerializerConfigurationSetterTrait;
use EasyApiCore\Util\Forms\SerializedFormField;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Form\FormConfigBuilderInterface;

/**
 * Concrete class using FormFieldSerializerConfigurationSetterTrait for testing
 */
class FormFieldSerializerConfigurationSetterTraitTestClass
{
    use FormFieldSerializerConfigurationSetterTrait;

    // Mock formFactory for collection tests
    public $formFactory;

    public function callGetAuthorizedBlockPrefixes(): array
    {
        return static::getAuthorizedBlockPrefixes();
    }

    public function callSetFieldConfiguration(FormConfigBuilderInterface $config, string $blockPrefix, SerializedFormField $field): SerializedFormField
    {
        return $this->setFieldConfiguration($config, $blockPrefix, $field);
    }

    public function callSetTextFieldConfiguration(FormConfigBuilderInterface $config, SerializedFormField $field): SerializedFormField
    {
        return $this->setTextFieldConfiguration($config, $field);
    }

    public function callSetTextareaFieldConfiguration(FormConfigBuilderInterface $config, SerializedFormField $field): SerializedFormField
    {
        return $this->setTextareaFieldConfiguration($config, $field);
    }

    public function callSetNumberFieldConfiguration(FormConfigBuilderInterface $config, SerializedFormField $field): SerializedFormField
    {
        return $this->setNumberFieldConfiguration($config, $field);
    }

    public function callSetIntegerFieldConfiguration(FormConfigBuilderInterface $config, SerializedFormField $field): SerializedFormField
    {
        return $this->setIntegerFieldConfiguration($config, $field);
    }

    public function callSetHiddenFieldConfiguration(FormConfigBuilderInterface $config, SerializedFormField $field): SerializedFormField
    {
        return $this->setHiddenFieldConfiguration($config, $field);
    }

    public function callSetDateFieldConfiguration(FormConfigBuilderInterface $config, SerializedFormField $field): SerializedFormField
    {
        return $this->setDateFieldConfiguration($config, $field);
    }

    public function callSetDatetimeFieldConfiguration(FormConfigBuilderInterface $config, SerializedFormField $field): SerializedFormField
    {
        return $this->setDatetimeFieldConfiguration($config, $field);
    }

    public function callSetTimeFieldConfiguration(FormConfigBuilderInterface $config, SerializedFormField $field): SerializedFormField
    {
        return $this->setTimeFieldConfiguration($config, $field);
    }

    public function callSetChoiceFieldConfiguration(FormConfigBuilderInterface $config, SerializedFormField $field): SerializedFormField
    {
        return $this->setChoiceFieldConfiguration($config, $field);
    }

    public function callSetCheckboxFieldConfiguration(FormConfigBuilderInterface $config, SerializedFormField $field): SerializedFormField
    {
        return $this->setCheckboxFieldConfiguration($config, $field);
    }

    public function callSetPasswordFieldConfiguration(FormConfigBuilderInterface $config, SerializedFormField $field): SerializedFormField
    {
        return $this->setPasswordFieldConfiguration($config, $field);
    }

    public function callSetFileFieldConfiguration(FormConfigBuilderInterface $config, SerializedFormField $field): SerializedFormField
    {
        return $this->setFileFieldConfiguration($config, $field);
    }
}

class FormFieldSerializerConfigurationSetterTraitTest extends TestCase
{
    private FormFieldSerializerConfigurationSetterTraitTestClass $testClass;

    protected function setUp(): void
    {
        $this->testClass = new FormFieldSerializerConfigurationSetterTraitTestClass();
    }

    public function testGetAuthorizedBlockPrefixes(): void
    {
        $prefixes = $this->testClass->callGetAuthorizedBlockPrefixes();

        $this->assertIsArray($prefixes);
        $this->assertContains('text', $prefixes);
        $this->assertContains('textarea', $prefixes);
        $this->assertContains('number', $prefixes);
        $this->assertContains('integer', $prefixes);
        $this->assertContains('hidden', $prefixes);
        $this->assertContains('date', $prefixes);
        $this->assertContains('datetime', $prefixes);
        $this->assertContains('time', $prefixes);
        $this->assertContains('choice', $prefixes);
        $this->assertContains('checkbox', $prefixes);
        $this->assertContains('password', $prefixes);
        $this->assertContains('collection', $prefixes);
        $this->assertContains('entity', $prefixes);
        $this->assertContains('file', $prefixes);
    }

    public function testSetTextFieldConfiguration(): void
    {
        $config = $this->createMock(FormConfigBuilderInterface::class);
        $field = new SerializedFormField();

        $result = $this->testClass->callSetTextFieldConfiguration($config, $field);

        $this->assertEquals('string', $result->getType());
    }

    public function testSetTextareaFieldConfiguration(): void
    {
        $config = $this->createMock(FormConfigBuilderInterface::class);
        $field = new SerializedFormField();

        $result = $this->testClass->callSetTextareaFieldConfiguration($config, $field);

        $this->assertEquals('text', $result->getType());
    }

    public function testSetNumberFieldConfiguration(): void
    {
        $config = $this->createMock(FormConfigBuilderInterface::class);
        $field = new SerializedFormField();

        $result = $this->testClass->callSetNumberFieldConfiguration($config, $field);

        $this->assertEquals('number', $result->getType());
    }

    public function testSetIntegerFieldConfiguration(): void
    {
        $config = $this->createMock(FormConfigBuilderInterface::class);
        $field = new SerializedFormField();

        $result = $this->testClass->callSetIntegerFieldConfiguration($config, $field);

        $this->assertEquals('integer', $result->getType());
    }

    public function testSetHiddenFieldConfiguration(): void
    {
        $config = $this->createMock(FormConfigBuilderInterface::class);
        $field = new SerializedFormField();

        $result = $this->testClass->callSetHiddenFieldConfiguration($config, $field);

        $this->assertEquals('string', $result->getType());
        $this->assertEquals('hidden', $result->getWidget());
    }

    public function testSetDateFieldConfiguration(): void
    {
        $config = $this->createMock(FormConfigBuilderInterface::class);
        $field = new SerializedFormField();

        $result = $this->testClass->callSetDateFieldConfiguration($config, $field);

        $this->assertEquals('string', $result->getType());
        $this->assertEquals('date', $result->getFormat());
        $this->assertEquals('datepicker', $result->getWidget());
    }

    public function testSetDatetimeFieldConfiguration(): void
    {
        $config = $this->createMock(FormConfigBuilderInterface::class);
        $field = new SerializedFormField();

        $result = $this->testClass->callSetDatetimeFieldConfiguration($config, $field);

        $this->assertEquals('string', $result->getType());
        $this->assertEquals('date-time', $result->getFormat());
        $this->assertEquals('datepicker', $result->getWidget());
    }

    public function testSetTimeFieldConfiguration(): void
    {
        $config = $this->createMock(FormConfigBuilderInterface::class);
        $field = new SerializedFormField();

        $result = $this->testClass->callSetTimeFieldConfiguration($config, $field);

        $this->assertEquals('string', $result->getType());
        $this->assertEquals('time', $result->getFormat());
        $this->assertEquals('time', $result->getWidget());
    }

    public function testSetPasswordFieldConfiguration(): void
    {
        $config = $this->createMock(FormConfigBuilderInterface::class);
        $field = new SerializedFormField();

        $result = $this->testClass->callSetPasswordFieldConfiguration($config, $field);

        $this->assertEquals('string', $result->getType());
        $this->assertEquals('password', $result->getFormat());
    }

    public function testSetFileFieldConfiguration(): void
    {
        $config = $this->createMock(FormConfigBuilderInterface::class);
        $field = new SerializedFormField();

        $result = $this->testClass->callSetFileFieldConfiguration($config, $field);

        $this->assertEquals('string', $result->getType());
    }

    public function testSetCheckboxFieldConfiguration(): void
    {
        $config = $this->createMock(FormConfigBuilderInterface::class);
        $config->method('getOption')->with('attr')->willReturn(null);
        $field = new SerializedFormField();

        $result = $this->testClass->callSetCheckboxFieldConfiguration($config, $field);

        $this->assertEquals('boolean', $result->getType());
        $this->assertEquals('checkbox', $result->getWidget());
    }

    public function testSetCheckboxFieldConfigurationWithTrueFalseFormat(): void
    {
        $config = $this->createMock(FormConfigBuilderInterface::class);
        $config->method('getOption')->with('attr')->willReturn(['format' => 'true_false']);
        $field = new SerializedFormField();

        $result = $this->testClass->callSetCheckboxFieldConfiguration($config, $field);

        $this->assertEquals('boolean', $result->getType());
        $this->assertEquals('true_false', $result->getWidget());
    }

    public function testSetChoiceFieldConfigurationSingle(): void
    {
        $config = $this->createMock(FormConfigBuilderInterface::class);
        $config->method('getOption')->willReturnCallback(function ($option) {
            return match ($option) {
                'multiple' => false,
                'choices' => ['Value1' => 'key1', 'Value2' => 'key2'],
                default => null,
            };
        });
        $field = new SerializedFormField();

        $result = $this->testClass->callSetChoiceFieldConfiguration($config, $field);

        $this->assertEquals('string', $result->getType());
        $this->assertEquals('choice', $result->getWidget());
        $this->assertEquals(['key1' => 'Value1', 'key2' => 'Value2'], $result->getValues());
    }

    public function testSetChoiceFieldConfigurationMultiple(): void
    {
        $config = $this->createMock(FormConfigBuilderInterface::class);
        $config->method('getOption')->willReturnCallback(function ($option) {
            return match ($option) {
                'multiple' => true,
                'choices' => ['Value1' => 'key1', 'Value2' => 'key2'],
                default => null,
            };
        });
        $field = new SerializedFormField();

        $result = $this->testClass->callSetChoiceFieldConfiguration($config, $field);

        $this->assertEquals('array', $result->getType());
        $this->assertEquals('choice-multiple', $result->getWidget());
        $this->assertEquals(['Value1', 'Value2'], $result->getValues());
    }

    public function testSetChoiceFieldConfigurationWithoutChoices(): void
    {
        $config = $this->createMock(FormConfigBuilderInterface::class);
        $config->method('getOption')->willReturnCallback(function ($option) {
            return match ($option) {
                'multiple' => false,
                'choices' => null,
                default => null,
            };
        });
        $field = new SerializedFormField();

        $result = $this->testClass->callSetChoiceFieldConfiguration($config, $field);

        $this->assertEquals('string', $result->getType());
        $this->assertEquals('choice', $result->getWidget());
        $this->assertEmpty($result->getValues());
    }

    public function testSetFieldConfigurationWithAuthorizedPrefix(): void
    {
        $config = $this->createMock(FormConfigBuilderInterface::class);
        $field = new SerializedFormField();

        $result = $this->testClass->callSetFieldConfiguration($config, 'text', $field);

        $this->assertEquals('string', $result->getType());
    }

    public function testSetFieldConfigurationWithUnauthorizedPrefix(): void
    {
        $config = $this->createMock(FormConfigBuilderInterface::class);
        $field = new SerializedFormField();

        $result = $this->testClass->callSetFieldConfiguration($config, 'custom_type', $field);

        $this->assertEquals('custom_type', $result->getType());
    }

    public function testSetFieldConfigurationWithUnauthorizedPrefixAndExistingType(): void
    {
        $config = $this->createMock(FormConfigBuilderInterface::class);
        $field = new SerializedFormField();
        $field->setType('existing_type');

        $result = $this->testClass->callSetFieldConfiguration($config, 'custom_type', $field);

        // Type should not be changed if already set
        $this->assertEquals('existing_type', $result->getType());
    }

    public function testSetFieldConfigurationWithIntegerPrefix(): void
    {
        $config = $this->createMock(FormConfigBuilderInterface::class);
        $field = new SerializedFormField();

        $result = $this->testClass->callSetFieldConfiguration($config, 'integer', $field);

        $this->assertEquals('integer', $result->getType());
    }

    public function testSetFieldConfigurationWithDatePrefix(): void
    {
        $config = $this->createMock(FormConfigBuilderInterface::class);
        $field = new SerializedFormField();

        $result = $this->testClass->callSetFieldConfiguration($config, 'date', $field);

        $this->assertEquals('string', $result->getType());
        $this->assertEquals('date', $result->getFormat());
        $this->assertEquals('datepicker', $result->getWidget());
    }
}
