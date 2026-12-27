<?php

declare(strict_types=1);

namespace HiTechCloud\Paymenter\Extension\Tests;

use HiTechCloud\Paymenter\Testing\ServerTestCase;
use Paymenter\Extensions\Servers\HiTechCloudServices\HiTechCloudServices;

final class ExtensionTest extends ServerTestCase
{
    protected function extensionClass(): string
    {
        return HiTechCloudServices::class;
    }

    public function testMetadata(): void
    {
        $attr = (new \ReflectionClass(HiTechCloudServices::class))->getAttributes(\App\Attributes\ExtensionMeta::class)[0]->newInstance();
        self::assertSame('HiTechCloud Managed & Network Services', $attr->name);
        self::assertSame('services', HiTechCloudServices::GROUP);
    }
}
