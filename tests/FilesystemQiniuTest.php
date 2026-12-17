<?php

namespace Overtrue\LaravelFilesystem\Qiniu\Tests;

use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;
use Overtrue\Flysystem\Qiniu\QiniuAdapter;

class FilesystemQiniuTest extends TestCase
{
    public function test_it_registers_qiniu_filesystem_driver(): void
    {
        $config = [
            'driver' => 'qiniu',
            'access_key' => 'dummy',
            'secret_key' => 'dummy',
            'bucket' => 'dummy',
            'domain' => 'https://example.com',
        ];

        config()->set('filesystems.disks.qiniu', $config);

        $disk = Storage::disk('qiniu');

        $this->assertInstanceOf(FilesystemAdapter::class, $disk);
        $this->assertInstanceOf(QiniuAdapter::class, $disk->getAdapter());
        $this->assertSame($config, $disk->getConfig());
    }
}
