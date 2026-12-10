
<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../config/config.php';

class FileTypeTest extends TestCase
{
    private string $projectRoot;

    private array $projectFiles = [
        'index.php',
        'browse.php',
        'search.php',
        'detail.php',
        'playable.php',
        'watch.php',
        'config/config.php',
        'includes/header.php',
        'includes/footer.php'
    ];

    protected function setUp(): void
    {
        $this->projectRoot = dirname(__DIR__);
    }

    // 1. Memeriksa keberadaan file proyek
    public function test_project_files_exist(): void
    {
        foreach ($this->projectFiles as $file) {
            $this->assertFileExists(
                $this->projectRoot . '/' . $file,
                "File $file tidak ditemukan!"
            );
        }
    }

    // 2. Memeriksa sintaks seluruh file PHP
    public function test_project_php_syntax_is_valid(): void
    {
        foreach ($this->projectFiles as $file) {
            $path = $this->projectRoot . '/' . $file;

            $this->assertFileExists($path);

            $output = [];
            $exitCode = 0;

            exec(
                escapeshellarg(PHP_BINARY) .
                ' -l ' . escapeshellarg($path) . ' 2>&1',
                $output,
                $exitCode
            );

            $this->assertSame(
                0,
                $exitCode,
                "Syntax error pada $file: " . implode("\n", $output)
            );
        }
    }

    // 3. Memastikan API Base tersedia
    public function test_api_base_is_defined(): void
    {
        $this->assertTrue(defined('API_BASE'));

        $this->assertSame(
            'https://api.animedoc.cloud/api/v2/anime/',
            API_BASE
        );
    }

    // 4. Memastikan API Key didefinisikan
    public function test_api_key_is_defined(): void
    {
        $this->assertTrue(defined('API_KEY'));
        $this->assertIsString(API_KEY);
    }

    // 5. Memastikan API Key tidak ditulis langsung di config
    public function test_api_key_is_not_hardcoded(): void
    {
        $config = file_get_contents(
            $this->projectRoot . '/config/config.php'
        );

        $this->assertStringNotContainsString(
            'ad_live_',
            $config,
            'API Key tidak boleh ditulis langsung di config.php!'
        );
    }

    // 6. Memeriksa fungsi utama API AnimeCloud
    public function test_animecloud_api_functions_exist(): void
    {
        $functions = [
            'apiRequest',
            'getAnimeHome',
            'getAnimeSection',
            'getAnimeTrending',
            'getAnimeBrowse',
            'getAnimeSuggest',
            'getAnimeSearch',
            'getAnimeDetail',
            'getAnimeMediaSources',
            'getAnimePlayable',
            'getAnimeSample'
        ];

        foreach ($functions as $function) {
            $this->assertTrue(
                function_exists($function),
                "Fungsi $function tidak ditemukan!"
            );
        }
    }

    // 7. Memeriksa fungsi helper AnimeCloud
    public function test_helper_functions_exist(): void
    {
        $this->assertTrue(function_exists('e'));
        $this->assertTrue(function_exists('getCover'));
        $this->assertTrue(function_exists('getItems'));
    }

    // 8. Menguji keamanan output HTML
    public function test_html_output_is_escaped(): void
    {
        $input = '<script>alert("test")</script>';

        $expected = '&lt;script&gt;alert(&quot;test&quot;)&lt;/script&gt;';

        $this->assertSame($expected, e($input));
    }

    // 9. Menguji pengambilan cover dari cover.url
    public function test_get_cover_from_nested_url(): void
    {
        $anime = [
            'cover' => [
                'url' => 'https://example.com/anime.jpg'
            ]
        ];

        $this->assertSame(
            'https://example.com/anime.jpg',
            getCover($anime)
        );
    }

    // 10. Menguji pengambilan cover dari string
    public function test_get_cover_from_string(): void
    {
        $anime = [
            'cover' => 'https://example.com/cover.jpg'
        ];

        $this->assertSame(
            'https://example.com/cover.jpg',
            getCover($anime)
        );
    }

    // 11. Menguji fallback gambar
    public function test_get_cover_from_image(): void
    {
        $anime = [
            'image' => 'https://example.com/image.jpg'
        ];

        $this->assertSame(
            'https://example.com/image.jpg',
            getCover($anime)
        );
    }

    // 12. Menguji fallback poster
    public function test_get_cover_from_poster(): void
    {
        $anime = [
            'poster' => 'https://example.com/poster.jpg'
        ];

        $this->assertSame(
            'https://example.com/poster.jpg',
            getCover($anime)
        );
    }

    // 13. Menguji cover kosong
    public function test_get_cover_when_not_available(): void
    {
        $this->assertSame('', getCover([]));
    }

    // 14. Menguji pengambilan data items
    public function test_get_items_from_items_key(): void
    {
        $data = [
            'items' => [
                ['title' => 'Anime A']
            ]
        ];

        $this->assertCount(1, getItems($data));
    }

    // 15. Menguji pengambilan data results
    public function test_get_items_from_results_key(): void
    {
        $data = [
            'results' => [
                ['title' => 'Anime B']
            ]
        ];

        $this->assertCount(1, getItems($data));
    }

    // 16. Menguji pengambilan data subjects
    public function test_get_items_from_subjects_key(): void
    {
        $data = [
            'subjects' => [
                ['title' => 'Anime C']
            ]
        ];

        $this->assertCount(1, getItems($data));
    }

    // 17. Menguji pengambilan data list
    public function test_get_items_from_list_key(): void
    {
        $data = [
            'list' => [
                ['title' => 'Anime D']
            ]
        ];

        $this->assertCount(1, getItems($data));
    }

    // 18. Menguji data kosong
    public function test_get_items_when_data_is_empty(): void
    {
        $this->assertSame([], getItems([]));
    }

    // 19. Menguji prioritas items jika beberapa key tersedia
    public function test_get_items_uses_items_as_first_priority(): void
    {
        $data = [
            'items' => [['title' => 'Prioritas']],
            'results' => [['title' => 'Alternatif']]
        ];

        $this->assertSame(
            [['title' => 'Prioritas']],
            getItems($data)
        );
    }

    // 20. Memastikan endpoint API menggunakan HTTPS
    public function test_api_base_uses_https(): void
    {
        $this->assertSame('https', parse_url(API_BASE, PHP_URL_SCHEME));
    }
}
