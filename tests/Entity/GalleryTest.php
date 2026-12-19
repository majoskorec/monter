<?php

declare(strict_types=1);

namespace App\Tests\Entity;

use App\Entity\Gallery;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\File\UploadedFile;

final class GalleryTest extends TestCase
{
    public function testUploadWithoutFileLeavesImageUnset(): void
    {
        $gallery = new Gallery();
        $gallery->upload();
        self::assertNull($gallery->getImage());
    }

    public function testReplacingUploadUpdatesExistingImageAndTitle(): void
    {
        $gallery = new Gallery();
        $gallery->setTitle('Original');
        $gallery->setFile(new UploadedFile(__DIR__ . '/../../assets/images/minus.png', 'minus.png', test: true));
        $gallery->upload();
        $image = $gallery->getImage();
        self::assertNotNull($image);
        self::assertSame('Original', $image->getTitle());

        $replacement = new UploadedFile(__DIR__ . '/../../assets/images/fotacik.png', 'camera.png', test: true);
        $gallery->setFile($replacement);
        $gallery->setTitle('Camera');
        $gallery->upload();
        self::assertSame($image, $gallery->getImage());
        self::assertSame('Camera', (string) $gallery);
        self::assertSame('Camera', $image->getTitle());
        self::assertSame(base64_encode($replacement->getContent()), $image->getImage());
    }
}
