<?php

declare(strict_types=1);

namespace App\Tests\Entity;

use App\Entity\Image;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\File\UploadedFile;

final class ImageTest extends TestCase
{
    public function testClearingUploadPreservesEncodedImage(): void
    {
        $file = new UploadedFile(__DIR__ . '/../../assets/images/minus.png', 'minus.png', test: true);
        $image = new Image();
        $image->setFile($file);
        self::assertSame($file, $image->getFile());
        $image->setFile(null);
        self::assertNull($image->getFile());
        self::assertSame(base64_encode($file->getContent()), $image->getImage());
    }
}
