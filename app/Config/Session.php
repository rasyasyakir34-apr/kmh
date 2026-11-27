<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Session\Handlers\BaseHandler;
use CodeIgniter\Session\Handlers\DatabaseHandler;
use CodeIgniter\Session\Handlers\FileHandler;

class Session extends BaseConfig
{
    /**
     * @var class-string<BaseHandler>
     */
    public string $driver = FileHandler::class;

    public string $cookieName = 'ci_session';

    public int $expiration = 7200;

    /**
     * IMPORTANT: savePath harus ABSOLUTE PATH.
     * Nilai ini bisa dioverride lewat .env: session.savePath
     */
    public string $savePath = '';

    public bool $matchIP = false;

    public int $timeToUpdate = 300;

    public bool $regenerateDestroy = false;

    public ?string $DBGroup = null;

    public int $lockRetryInterval = 100_000;

    public int $lockMaxRetries = 300;

    public function __construct()
    {
        parent::__construct();

        // Pada Vercel serverless, gunakan DatabaseHandler (tabel ci_sessions) secara default agar sesi login tidak hilang antar instance
        if ((getenv('VERCEL') || getenv('VERCEL_ENV')) && empty(env('session.driver'))) {
            $this->driver   = DatabaseHandler::class;
            $this->savePath = (string) env('session.savePath', 'ci_sessions');
            return;
        }

        // Ambil dari .env kalau ada, kalau tidak gunakan WRITEPATH.'session'
        $path = (string) env('session.savePath', rtrim(WRITEPATH, '/\\') . DIRECTORY_SEPARATOR . 'session');

        // Jika masih relatif (mis: "writable/session"), jadikan absolute berbasis ROOTPATH
        // Deteksi absolute path (Linux: /..., Windows: C:\..., UNC: \\server\share)
        $isAbsolute = (bool) preg_match('~^(?:[A-Za-z]:[\\\\/]|\\\\\\\\|/)~', $path);

        if (! $isAbsolute) {
            $path = rtrim(ROOTPATH, '/\\') . DIRECTORY_SEPARATOR . trim($path, '/\\');
        }

        // Normalisasi: trailing separator
        $path = rtrim($path, '/\\') . DIRECTORY_SEPARATOR;

        // Pastikan folder ada (kalau environment mengizinkan)
        if (! is_dir($path)) {
            @mkdir($path, 0775, true);
        }

        $this->savePath = $path;
    }
}
