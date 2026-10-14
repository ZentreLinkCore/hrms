<?php

namespace Tests\Feature\Messages;

use App\Queries\Messages\GetMessagesQuery;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * `resolveAvatarUrl` hid any photo whose value contained "mock" or "placeholder" anywhere (a file `hammock.png`, a
 * host `https://mock-hrms.example.com/...`). Only the known default images stand for "no photo", compared by the
 * last path segment, exactly.
 */
class AvatarUrlResolutionTest extends TestCase
{
    public static function realPhotos(): array
    {
        return [
            'file containing mock'                 => ['hammock.png', 'assets/images/profile/hammock.png'],
            'file containing placeholder'          => ['placeholder-amy.jpg', 'assets/images/profile/placeholder-amy.jpg'],
            'mockup photo'                         => ['mockup.jpg', 'assets/images/profile/mockup.jpg'],
            'a file that merely ends like a default' => ['my_default.png', 'assets/images/profile/my_default.png'],
            'host containing mock'                 => ['https://mock-hrms.example.com/photos/amy.jpg', 'https://mock-hrms.example.com/photos/amy.jpg'],
            'a folder named placeholder'           => ['https://cdn.example.com/placeholder/amy.jpg', 'https://cdn.example.com/placeholder/amy.jpg'],
        ];
    }

    #[Test]
    #[DataProvider('realPhotos')]
    public function a_real_photo_is_returned_whatever_its_name_or_host_contains(string $stored, string $expectedEnd): void
    {
        $url = GetMessagesQuery::resolveAvatarUrl($stored);

        $this->assertNotNull($url, "`{$stored}` was treated as no photo");
        $this->assertStringEndsWith($expectedEnd, $url);
    }

    public static function defaultImages(): array
    {
        return [
            'bare webp'      => ['default.webp'],
            'bare png'       => ['default.png'],
            'bare jpg'       => ['default.jpg'],
            'upper case'     => ['DEFAULT.PNG'],
            'in a folder'    => ['profile/default.jpg'],
            'absolute url'   => ['https://hrms.example.com/assets/images/profile/default.png'],
            'with a version' => ['https://hrms.example.com/assets/images/profile/default.webp?v=3'],
        ];
    }

    #[Test]
    #[DataProvider('defaultImages')]
    public function a_default_image_means_no_photo(string $stored): void
    {
        $this->assertNull(GetMessagesQuery::resolveAvatarUrl($stored));
    }

    #[Test]
    public function an_empty_value_means_no_photo_and_a_plain_file_name_becomes_the_profile_url(): void
    {
        $this->assertNull(GetMessagesQuery::resolveAvatarUrl(null));
        $this->assertNull(GetMessagesQuery::resolveAvatarUrl(''));
        $this->assertSame(asset('assets/images/profile/amy.png'), GetMessagesQuery::resolveAvatarUrl(' amy.png '));
        $this->assertSame('https://cdn.example.com/amy.png', GetMessagesQuery::resolveAvatarUrl('https://cdn.example.com/amy.png'));
    }
}
