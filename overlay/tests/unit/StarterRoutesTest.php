<?php
use PHPUnit\Framework\TestCase;

final class StarterRoutesTest extends TestCase
{
    public function testDashboardEscapesUserContent(): void
    {
        $view = file_get_contents(APPPATH . 'Views/starter_dashboard.php');
        self::assertStringContainsString('esc($username)', $view);
    }

    public function testAdminRouteDeclaresGroupFilter(): void
    {
        $routes = file_get_contents(APPPATH . 'Config/StarterRoutes.php');
        self::assertStringContainsString("'group:admin'", $routes);
    }
}
