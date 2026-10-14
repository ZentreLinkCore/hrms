<?php

namespace Tests\Feature\Messages;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;

/**
 * The upload endpoint stores a client file on the public disk, so the content type decides what may
 * be stored and under which extension: nothing executable or browser-active, whatever the file is
 * named, and no request shape may crash it.
 */
class UploadAttachmentTest extends MessagesFeatureTestCase
{
    use UsesPrivatePublicDisk;

    private const PNG = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==';

    protected function setUp(): void
    {
        parent::setUp();

        $this->usePrivatePublicDisk();
    }

    private function upload($user, UploadedFile $file, array $extra = [])
    {
        return $this->actingAs($user, 'sanctum')->post('/api/employee/messages/upload', ['file' => $file] + $extra, ['Accept' => 'application/json']);
    }

    /** @var string[] temp files created for the test, removed afterwards */
    private array $tempFiles = [];

    protected function tearDown(): void
    {
        foreach ($this->tempFiles as $file) {
            @unlink($file);
        }
        $this->removePrivatePublicDisk();

        parent::tearDown();
    }

    /**
     * A real uploaded file: its content type is detected from the bytes (finfo), as in production.
     * `UploadedFile::fake()` reports the type from the client's file name, which would hide exactly
     * the disguises these tests are about.
     */
    private function realFile(string $name, string $content): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'upl');
        file_put_contents($path, $content);
        $this->tempFiles[] = $path;

        return new UploadedFile($path, $name, null, null, true);
    }

    private function png(string $name = 'photo.png'): UploadedFile
    {
        return $this->realFile($name, base64_decode(self::PNG));
    }

    public static function filesThatMustBeRefused(): array
    {
        return [
            'html page'        => ['page.html', '<html><body><script>alert(document.cookie)</script></body></html>'],
            'svg with a script' => ['logo.svg', '<?xml version="1.0"?><svg xmlns="http://www.w3.org/2000/svg" onload="alert(1)"><script>alert(2)</script></svg>'],
            'php source'       => ['shell.php', '<?php system($_GET["c"]); ?>'],
            'php disguised as an image name' => ['photo.png', '<?php system($_GET["c"]); ?>'],
            'javascript'       => ['app.js', 'fetch("/api/employee/messages")'],
        ];
    }

    #[Test]
    #[DataProvider('filesThatMustBeRefused')]
    public function an_executable_or_browser_active_file_is_refused_and_nothing_is_stored(string $name, string $content): void
    {
        $user = $this->makeAccount();

        $this->upload($user, $this->realFile($name, $content))
            ->assertStatus(422)
            ->assertJson(['success' => false]);

        $this->assertSame([], Storage::disk('public')->allFiles(), 'a refused upload left a file behind');
    }

    #[Test]
    public function an_image_whose_name_ends_in_php_is_refused_even_though_its_content_is_a_gif(): void
    {
        $user = $this->makeAccount();
        $gifWithPayload = "GIF89a\x01\x00\x01\x00\x80\x00\x00\x00\x00\x00\xff\xff\xff!\xf9\x04\x01\x00\x00\x00\x00,\x00\x00\x00\x00\x01\x00\x01\x00\x00\x02\x02D\x01\x00;<?php system(\$_GET['c']); ?>";

        foreach (['avatar.php', 'avatar.phtml', 'avatar.PHP'] as $name) {
            $this->upload($user, $this->realFile($name, $gifWithPayload))
                ->assertStatus(422)
                ->assertJson(['success' => false, 'message' => 'This file type is not allowed.']);
        }

        $this->assertSame([], Storage::disk('public')->allFiles(), 'a refused upload left a file behind');
    }

    #[Test]
    public function a_gif_is_stored_under_a_generated_gif_name_whatever_its_client_extension_claims(): void
    {
        $user = $this->makeAccount();
        $gif = "GIF89a\x01\x00\x01\x00\x80\x00\x00\x00\x00\x00\xff\xff\xff!\xf9\x04\x01\x00\x00\x00\x00,\x00\x00\x00\x00\x01\x00\x01\x00\x00\x02\x02D\x01\x00;";

        $response = $this->upload($user, $this->realFile('avatar.exe', $gif))->assertOk();

        $this->assertMatchesRegularExpression('#^storage/messages/[0-9a-f-]{36}\.gif$#', $response->json('data.path'));
        $this->assertSame('image', $response->json('data.type'));
        $files = Storage::disk('public')->allFiles();
        $this->assertCount(1, $files);
        $this->assertStringEndsWith('.gif', $files[0]);
    }

    #[Test]
    public function a_double_extension_does_not_let_the_client_name_the_stored_file(): void
    {
        $user = $this->makeAccount();

        $response = $this->upload($user, $this->png('invoice.php.png'))->assertOk();

        $this->assertMatchesRegularExpression('#^storage/messages/[0-9a-f-]{36}\.png$#', $response->json('data.path'));
        $this->assertSame('invoice.php.png', $response->json('data.name'), 'the display name is kept, the stored name is generated');
    }

    #[Test]
    public function a_file_over_the_limit_is_refused(): void
    {
        $user = $this->makeAccount();

        $response = $this->upload($user, UploadedFile::fake()->create('big.pdf', 102401, 'application/pdf'))
            ->assertStatus(422)
            ->assertJson(['success' => false]);

        $this->assertStringContainsString('102400 kilobytes', json_encode($response->json('errors')));
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    #[Test]
    public function a_type_sent_as_an_array_is_a_422_not_a_server_error(): void
    {
        $user = $this->makeAccount();

        $this->upload($user, $this->png(), ['type' => ['x']])
            ->assertStatus(422)
            ->assertJson(['success' => false]);

        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    #[Test]
    public function a_type_hint_of_audio_still_classifies_the_upload_as_audio(): void
    {
        $user = $this->makeAccount();

        $response = $this->upload($user, $this->realFile('voice_note.m4a', "\x00\x00\x00\x20ftypM4A \x00\x00\x00\x00M4A mp42isom\x00\x00\x00\x00"), ['type' => 'audio']);

        $response->assertOk();
        $this->assertSame('audio', $response->json('data.type'));
    }
}
