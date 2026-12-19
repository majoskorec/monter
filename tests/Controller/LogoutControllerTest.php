<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use App\Controller\LogoutController;
use PHPUnit\Framework\TestCase;

final class LogoutControllerTest extends TestCase
{
    public function testLogoutActionEmitsNoOutput(): void
    {
        // The firewall handles HTTP logout, tested in SecurityControllerTest.
        $this->expectOutputString('');
        $controller = new LogoutController();
        $controller();
    }
}
