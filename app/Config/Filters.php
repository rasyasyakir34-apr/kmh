<?php

namespace Config;

use CodeIgniter\Config\Filters as BaseFilters;
use CodeIgniter\Filters\Cors;
use CodeIgniter\Filters\CSRF;
use CodeIgniter\Filters\DebugToolbar;
use CodeIgniter\Filters\ForceHTTPS;
use CodeIgniter\Filters\Honeypot;
use CodeIgniter\Filters\InvalidChars;
use CodeIgniter\Filters\PageCache;
use CodeIgniter\Filters\PerformanceMetrics;
use CodeIgniter\Filters\SecureHeaders;

class Filters extends BaseFilters
{
    /**
     * Alias untuk filter.
     */
    public array $aliases = [
        'csrf'          => CSRF::class,
        'toolbar'       => DebugToolbar::class,
        'honeypot'      => Honeypot::class,
        'invalidchars'  => InvalidChars::class,
        'secureheaders' => SecureHeaders::class,
        'cors'          => Cors::class,
        'forcehttps'    => ForceHTTPS::class,
        'pagecache'     => PageCache::class,
        'performance'   => PerformanceMetrics::class,

        // 🔒 Custom auth filter (yang kita buat di App\Filters\AuthFilter)
        'auth'          => \App\Filters\AuthFilter::class,

        // 🔐 Hanya role admin (mis. Manajemen User)
        'adminonly'     => \App\Filters\AdminOnlyFilter::class,
    ];

    /**
     * Filter “wajib” yang selalu diterapkan sebelum/sesudah routing,
     * bahkan jika route tidak ditemukan.
     *
     * Catatan:
     * - Di DEV, jangan paksa HTTPS atau cache halaman agar nyaman debugging.
     * - Di PROD, aktifkan forcehttps & pagecache.
     */
    public array $required = [
        'before' => [],
        'after'  => [],
    ];

    /**
     * Filter global (selalu dijalankan).
     *
     * - CSRF diaktifkan global, tetapi dikecualikan untuk endpoint API.
     * - SecureHeaders diterapkan setelah response untuk semua halaman.
     * - DebugToolbar otomatis di DEV (diinisialisasi di constructor).
     */
    public array $globals = [
        'before' => [
            'csrf' => ['except' => ['api/*']], // biar request API (AJAX/JSON) fleksibel
            // 'invalidchars', // aktifkan jika perlu hardening input
        ],
        'after' => [
            'secureheaders',
            // 'honeypot',
        ],
    ];

    /**
     * Filter per-HTTP method (opsional).
     */
    public array $methods = [
        // Contoh: 'post' => ['csrf'],
    ];

    /**
     * Filter berdasarkan pola URI.
     *
     * - /admin/* wajib login (AuthFilter).
     * - /api/* diberi CORS.
     * - DebugToolbar, PerformanceMetrics, PageCache diatur via constructor (berdasarkan ENV).
     */
    public array $filters = [
        'auth' => [
            'before' => ['admin', 'admin/*'],
        ],
        'cors' => [
            'before' => ['api', 'api/*'],
        ],
    ];

    /**
     * Constructor: set pengaturan dinamis berdasar ENVIRONMENT.
     */
    public function __construct()
    {
        parent::__construct();

        // DEV/TEST: aktifkan Debug Toolbar & Performance
        if (ENVIRONMENT !== 'production') {
            // tambahkan toolbar & performance ke "after"
            $this->globals['after'][] = 'toolbar';
            $this->globals['after'][] = 'performance';

            // jangan paksa HTTPS & jangan cache halaman di DEV
            // (biarkan $required kosong)
        } else {
            // PRODUCTION: paksa HTTPS & cache halaman secara global
            $this->required['before'][] = 'forcehttps';
            $this->required['before'][] = 'pagecache';
            $this->required['after'][]  = 'pagecache';
            $this->required['after'][]  = 'performance';
            // toolbar tidak diaktifkan di production
        }
    }
}
