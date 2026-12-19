<?php

declare(strict_types=1);

namespace App\Tests\Repository;

use App\Entity\Gallery;
use App\Entity\Page;
use App\Repository\GalleryRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\NonUniqueResultException;
use Doctrine\ORM\NoResultException;
use Doctrine\ORM\Tools\SchemaTool;
use Override;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\HttpFoundation\File\UploadedFile;

final class GalleryRepositoryTest extends KernelTestCase
{
    private EntityManagerInterface $em;
    private GalleryRepository $repository;

    /** @return iterable<string, array{string, string}> */
    public static function missingKeys(): iterable
    {
        yield 'unknown page' => ['missing', 'album'];
        yield 'unknown gallery' => ['home', 'missing'];
    }

    public function testBothKeysIdentifyTheGallery(): void
    {
        $home = $this->page('home');
        $this->gallery($home, 'other');
        $this->gallery($this->page('archive'), 'album');
        $expected = $this->gallery($home, 'album');
        $this->em->flush();
        $this->em->clear();

        $result = $this->repository->findByKeys('home', 'album');
        self::assertNotNull($result);
        self::assertSame($expected->getId(), $result->getId());
    }

    #[DataProvider('missingKeys')]
    public function testMissingMatch(string $page, string $gallery): void
    {
        $this->gallery($this->page('home'), 'album');
        $this->em->flush();

        $this->expectException(NoResultException::class);
        $this->repository->findByKeys($page, $gallery);
    }

    public function testAmbiguousMatch(): void
    {
        $page = $this->page('home');
        $this->gallery($page, 'album');
        $this->gallery($page, 'album');
        $this->em->flush();

        $this->expectException(NonUniqueResultException::class);
        $this->repository->findByKeys('home', 'album');
    }

    #[Override]
    protected function setUp(): void
    {
        self::bootKernel();
        $this->em = self::getContainer()->get(EntityManagerInterface::class);
        self::assertTrue($this->em->getConnection()->getParams()['memory'] ?? false);
        new SchemaTool($this->em)->createSchema($this->em->getMetadataFactory()->getAllMetadata());
        $this->repository = self::getContainer()->get(GalleryRepository::class);
    }

    private function page(string $key): Page
    {
        $page = new Page();
        $page->setUrlKey($key);
        $page->setTitle($key);
        $page->setExternalLink(null);
        $this->em->persist($page);

        return $page;
    }

    private function gallery(Page $page, string $key): Gallery
    {
        $gallery = new Gallery();
        $gallery->setPage($page);
        $gallery->setUrlKey($key);
        $gallery->setTitle($key);
        $gallery->setFile(new UploadedFile(__DIR__ . '/../../assets/images/minus.png', 'minus.png', test: true));
        $gallery->upload();
        $this->em->persist($gallery);

        return $gallery;
    }
}
