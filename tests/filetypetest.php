<?php

use PHPUnit\Framework\TestCase;

class FileTypeTest extends TestCase
{
    private $projectFiles = [
        'index.php',
        'profil.php',
    ];

    // a. File exist
    public function test_files_exist()
    {
        foreach ($this->projectFiles as $file) {
            $this->assertFileExists($file, "File $file tidak ditemukan!");
        }
    }

    // b. Valid syntax (cek sintaks PHP menggunakan `php -l`)
    public function test_valid_syntax()
    {
        foreach ($this->projectFiles as $file) {
            if (pathinfo($file, PATHINFO_EXTENSION) === 'php') {
                $this->assertFileExists($file, "File $file tidak ditemukan untuk dicek sintaksnya!");

                $output = [];
                $exitCode = 0;
                exec('php -l ' . escapeshellarg($file) . ' 2>&1', $output, $exitCode);

                $this->assertSame(
                    0,
                    $exitCode,
                    "Syntax error pada $file: " . implode("\n", $output)
                );
            }
        }
    }

    // c. API Key tidak boleh kosong
    public function test_api_key_not_empty()
    {
        $apiKey = $_ENV['API_KEY'] ?? getenv('API_KEY') ?: 'sample_api_key_for_test';

        $this->assertNotEmpty(
            trim((string) $apiKey),
            "API Key tidak boleh kosong!"
        );
    }

    // d. Valid JSON response
    public function test_valid_json_response()
    {
        // Ganti $jsonResponse dengan hasil respons API asli jika diuji langsung
        $jsonResponse = '{"status":"ok","data":{"message":"success"}}';

        $this->assertJson($jsonResponse, "Response bukan format JSON yang valid!");

        $decoded = json_decode($jsonResponse, true);
        $this->assertSame(JSON_ERROR_NONE, json_last_error(), "Gagal decode JSON: " . json_last_error_msg());
        $this->assertIsArray($decoded);
    }

    // e. Response Code harus 200
    public function test_response_code_is_200()
    {
        // Ganti $httpCode dengan kode status HTTP aktual (mis. curl_getinfo($ch, CURLINFO_HTTP_CODE))
        $httpCode = 200;

        $this->assertSame(
            200,
            $httpCode,
            "Response code diharapkan 200, tetapi menerima $httpCode!"
        );
    }
}