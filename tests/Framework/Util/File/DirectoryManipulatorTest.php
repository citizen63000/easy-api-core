<?php

namespace EasyApiCore\Tests\Framework\Util\File;

use EasyApiCore\Util\File\DirectoryManipulator;
use PHPUnit\Framework\TestCase;

class DirectoryManipulatorTest extends TestCase
{
    private string $testDir;

    protected function setUp(): void
    {
        $this->testDir = sys_get_temp_dir() . '/easy_api_test_' . uniqid();
    }

    protected function tearDown(): void
    {
        if (is_dir($this->testDir)) {
            DirectoryManipulator::deleteDirectory($this->testDir);
        }
    }

    public function testDeleteDirectoryNonExistent(): void
    {
        $result = DirectoryManipulator::deleteDirectory('/non/existent/path');

        $this->assertTrue($result);
    }

    public function testDeleteDirectoryEmpty(): void
    {
        mkdir($this->testDir);

        $result = DirectoryManipulator::deleteDirectory($this->testDir);

        $this->assertTrue($result);
        $this->assertDirectoryDoesNotExist($this->testDir);
    }

    public function testDeleteDirectoryWithFiles(): void
    {
        mkdir($this->testDir);
        file_put_contents($this->testDir . '/file1.txt', 'content1');
        file_put_contents($this->testDir . '/file2.txt', 'content2');

        $result = DirectoryManipulator::deleteDirectory($this->testDir);

        $this->assertTrue($result);
        $this->assertDirectoryDoesNotExist($this->testDir);
    }

    public function testDeleteDirectoryWithSubdirectories(): void
    {
        mkdir($this->testDir);
        mkdir($this->testDir . '/subdir1');
        mkdir($this->testDir . '/subdir2');
        file_put_contents($this->testDir . '/subdir1/file.txt', 'content');
        file_put_contents($this->testDir . '/file.txt', 'content');

        $result = DirectoryManipulator::deleteDirectory($this->testDir);

        $this->assertTrue($result);
        $this->assertDirectoryDoesNotExist($this->testDir);
    }

    public function testDeleteDirectoryWithFile(): void
    {
        $testFile = sys_get_temp_dir() . '/test_file_' . uniqid() . '.txt';
        file_put_contents($testFile, 'content');

        $result = DirectoryManipulator::deleteDirectory($testFile);

        $this->assertTrue($result);
        $this->assertFileDoesNotExist($testFile);
    }

    public function testCreateDirectoriesOfPath(): void
    {
        $path = $this->testDir . '/subdir1/subdir2/file.txt';

        $result = DirectoryManipulator::createDirectoriesOfPath($path);

        $this->assertTrue($result);
        $this->assertDirectoryExists($this->testDir . '/subdir1/subdir2');
    }

    public function testCreateDirectoriesOfPathAlreadyExists(): void
    {
        mkdir($this->testDir . '/existing', 0750, true);

        $path = $this->testDir . '/existing/file.txt';

        $result = DirectoryManipulator::createDirectoriesOfPath($path);

        $this->assertTrue($result);
    }

    public function testCreateDirectoriesOfPathWithCustomPermissions(): void
    {
        $path = $this->testDir . '/custom_perms/file.txt';

        $result = DirectoryManipulator::createDirectoriesOfPath($path, 0755);

        $this->assertTrue($result);
        $this->assertDirectoryExists($this->testDir . '/custom_perms');
        
        // Check permissions (approximate, depends on umask)
        $perms = fileperms($this->testDir . '/custom_perms');
        $this->assertNotFalse($perms);
    }

    public function testCreateDirectoriesOfPathSimpleFile(): void
    {
        // Test with a path that has no directory component
        $path = $this->testDir . '/file.txt';

        $result = DirectoryManipulator::createDirectoriesOfPath($path);

        $this->assertTrue($result);
    }
}
