<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use App\Entity\Page;

final class AdminPageControllerTest extends ControllerTestCase
{
    public function testAdminIndex(): void
    {
        $this->login();
        $this->client->request('GET', '/admin');
        self::assertResponseRedirects('/admin/page');
    }

    public function testIndexAndContent(): void
    {
        $this->login();
        $this->client->request('GET', '/admin/page');
        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('body', 'Úvod');
        $id = $this->page->getId();
        $this->client->request('GET', '/admin/page/' . $id . '/content');
        self::assertResponseIsSuccessful();
        self::assertSelectorExists('turbo-frame#admin-page-content-' . $id);
    }

    public function testCreateChild(): void
    {
        $this->login();
        $id = $this->page->getId();
        $this->submit('/admin/page/create/' . $id, 'Vytvor', [
            'page[urlKey]' => 'child',
            'page[title]' => 'Child',
            'page[row]' => '2',
            'page[parentPage]' => (string) $id,
        ]);
        self::assertResponseRedirects();
        $child = $this->em->getRepository(Page::class)->findOneBy(['urlKey' => 'child']);
        self::assertNotNull($child);
        self::assertSame($id, $child->getParentPage()?->getId());
        self::assertResponseRedirects('/admin/page/' . $child->getId() . '/edit');
    }

    public function testEdit(): void
    {
        $this->login();
        $id = $this->page->getId();
        $path = '/admin/page/' . $id . '/edit';
        $this->submit($path, 'Uprav', ['page[title]' => 'Updated']);
        self::assertResponseRedirects($path);
        self::assertSame('Updated', $this->em->find(Page::class, $id)?->getTitle());
    }

    public function testInvalidRow(): void
    {
        $this->login();
        $this->submit('/admin/page/create', 'Vytvor', [
            'page[urlKey]' => 'invalid',
            'page[title]' => 'Invalid',
            'page[row]' => '10',
        ]);
        self::assertResponseStatusCodeSame(422);
        self::assertSelectorExists('#page_row.is-invalid');
        self::assertSame(1, $this->em->getRepository(Page::class)->count([]));
    }

    public function testDelete(): void
    {
        $this->login();
        $id = $this->page->getId();
        $this->client->request('GET', '/admin/page/' . $id . '/delete');
        self::assertResponseRedirects('/admin/page');
        $this->em->clear();
        self::assertNull($this->em->find(Page::class, $id));
    }
}
