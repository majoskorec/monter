<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use PHPUnit\Framework\Attributes\DataProvider;

final class SecurityControllerTest extends ControllerTestCase
{
    /** @return iterable<string, array{string}> */
    public static function adminUrls(): iterable
    {
        $urls = [
            '/admin',
            '/admin/page',
            '/admin/page/create',
            '/admin/page/1/edit',
            '/admin/page/1/delete',
            '/admin/page/1/content',
            '/admin/gallery/1',
            '/admin/gallery/create/1',
            '/admin/gallery/1/edit',
            '/admin/gallery/1/delete',
            '/admin/image/create/1/title',
            '/admin/image/1/edit/1',
            '/admin/image/1/delete/1',
        ];
        foreach ($urls as $url) {
            yield $url => [$url];
        }
    }

    #[DataProvider('adminUrls')]
    public function testAnonymousAccessRedirectsToLogin(string $url): void
    {
        $this->client->request('GET', $url);
        self::assertResponseRedirects('http://localhost/login');
    }

    public function testLoginAndLogout(): void
    {
        $this->client->request('GET', '/admin');
        $this->submit('/login', 'Login', ['_username' => 'admin', '_password' => 'test-only']);
        self::assertResponseRedirects('http://localhost/admin/page');
        $this->client->followRedirect();
        self::assertResponseIsSuccessful();
        $this->client->request('GET', '/logout');
        self::assertResponseRedirects('http://localhost/');
        $this->client->request('GET', '/admin');
        self::assertResponseRedirects('http://localhost/login');
    }

    public function testInvalidPassword(): void
    {
        $this->submit('/login', 'Login', ['_username' => 'admin', '_password' => 'wrong']);
        self::assertResponseRedirects('http://localhost/login');
        $this->client->followRedirect();
        self::assertSelectorExists('.alert-danger');
        $this->client->request('GET', '/admin');
        self::assertResponseRedirects('http://localhost/login');
    }
}
