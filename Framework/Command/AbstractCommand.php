<?php

namespace EasyApiCore\Command;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Output\OutputInterface;

abstract class AbstractCommand extends Command
{
    /**
     * Write log with time.
     */
    public function writeLog(OutputInterface $output, string $message, int $option = 0): void
    {
        $output->writeln(date('Y-m-d H:i:s', time())." {$message}", $option);
    }
}
