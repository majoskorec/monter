<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use App\Entity\Gallery;
use App\Entity\Page;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Override;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\File\UploadedFile;

abstract class ControllerTestCase extends WebTestCase
{
    protected const string PNG = __DIR__ . '/../../assets/images/minus.png';

    protected KernelBrowser $client;
    protected EntityManagerInterface $em;
    protected Page $page;

    protected static function pngData(): string
    {
        $contents = file_get_contents(self::PNG);
        self::assertIsString($contents);

        return base64_encode($contents);
    }

    #[Override]
    protected function setUp(): void
    {
        $this->client = self::createClient([], ['HTTP_ORIGIN' => 'http://localhost']);
        // Keep the in-memory connection alive across form requests.
        $this->client->disableReboot();
        $this->em = self::getContainer()->get(EntityManagerInterface::class);
        self::assertTrue($this->em->getConnection()->getParams()['memory'] ?? false);
        new SchemaTool($this->em)->createSchema($this->em->getMetadataFactory()->getAllMetadata());
        $this->em->getConnection()->executeStatement('PRAGMA foreign_keys = ON');

        $this->page = new Page();
        $this->page->setTitle('Úvod');
        $this->page->setUrlKey('index');
        $this->page->setRow(1);
        $this->page->setExternalLink(null);
        $this->em->persist($this->page);
        $this->em->flush();
    }

    protected function login(): void
    {
        $provider = self::getContainer()->get('security.user.provider.concrete.users_in_memory');
        $this->client->loginUser($provider->loadUserByIdentifier('admin'));
    }

    protected function gallery(string $key): Gallery
    {
        $gallery = new Gallery();
        $gallery->setPage($this->page);
        $gallery->setTitle(ucfirst($key));
        $gallery->setUrlKey($key);
        $gallery->setFile(new UploadedFile(self::PNG, 'test.png', test: true));
        $gallery->upload();
        $this->em->persist($gallery);
        $this->em->flush();

        return $gallery;
    }

    /** @param array<string, string> $fields */
    protected function submit(string $path, string $button, array $fields): void
    {
        $crawler = $this->client->request('GET', $path);
        self::assertResponseIsSuccessful();
        $this->client->submit($crawler->selectButton($button)->form($fields));
        $this->em->clear();
    }
}
