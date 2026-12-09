<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PostModel;
use App\Models\CategoryModel;
use App\Models\EventModel;
use App\Models\CarouselImageModel;
use App\Models\DownloadModel;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\I18n\Time;

class Home extends BaseController
{
    private const PER_PAGE       = 9;
    private const SIDEBAR_UPLOAD = 6;
    private const PAGER_GROUP    = 'default';

    // TTL cache (detik)
    // NOTE: TTL_PAGE dipakai untuk "shell cache" (tanpa pager object)
    private const TTL_PAGE      = 300;
    private const TTL_FEATURED  = 300;
    private const TTL_SIDEBAR   = 300;
    private const TTL_STATS     = 60;
    private const TTL_CAROUSEL  = 300;
    private const TTL_CAT_INDEX = 300;
    private const TTL_ARCHIVES  = 300;
    private const TTL_EVENTS    = 180;
    private const TTL_DOWNLOADS = 300;

    /** Zona waktu default */
    private const TZ = 'Asia/Jakarta';

    /** Cache key aman */
    private function safeCacheKey(string $base, array $parts = []): string
    {
        $raw = $base . '|' . json_encode($parts, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        return $base . '_' . substr(sha1($raw), 0, 24);
    }

    /** Waktu sekarang (string) dengan TZ */
    private function now(): string
    {
        return Time::now(self::TZ)->toDateTimeString();
    }

    /** Slugify sederhana */
    private function slugify(?string $s): ?string
    {
        $s = trim((string) $s);
        if ($s === '') return null;

        $s = strtolower($s);
        $s = preg_replace('/\s+/', '-', $s);
        $s = preg_replace('/[^a-z0-9\-]/', '', $s);
        $s = trim($s, '-');

        return $s !== '' ? $s : null;
    }

    /** Validasi & normalisasi parameter archive (YYYY-MM) */
    private function parseArchive(?string $archive): ?array
    {
        $archive = trim((string) $archive);
        if ($archive === '') return null;

        if (!preg_match('/^\d{4}\-(0[1-9]|1[0-2])$/', $archive)) return null;

        [$y, $m] = array_map('intval', explode('-', $archive));
        $start = Time::createFromDate($y, $m, 1, self::TZ)->setTime(0, 0, 0);
        $end   = (clone $start)->addMonths(1); // exclusive

        return [
            'start' => $start->toDateTimeString(),
            'end'   => $end->toDateTimeString(),
            'label' => $start->toLocalizedString('MMMM yyyy'),
        ];
    }

    /** Ambil agenda (upcoming + ongoing) + cache */
    private function getEventsCached(int $limit = 5): array
    {
        $cache = cache();
        $now   = $this->now();

        $key = $this->safeCacheKey('home_events_v2', ['limit' => $limit]);
        $events = $cache->get($key);
        if ($events !== null) return (array) $events;

        try {
            $m = new EventModel();

            if (method_exists($m, 'upcoming')) {
                $events = (array) $m->upcoming($limit);
            } else {
                $events = (array) $m->select('id, title, slug, location, starts_at, ends_at, summary')
                    ->groupStart()
                        ->where('starts_at >=', $now)
                        ->orGroupStart()
                            ->where('starts_at <=', $now)
                            ->where('ends_at >=', $now)
                        ->groupEnd()
                    ->groupEnd()
                    ->orderBy('starts_at', 'ASC')
                    ->findAll($limit);
            }
        } catch (\Throwable $e) {
            $events = [];
        }

        $cache->save($key, $events, self::TTL_EVENTS);
        return $events;
    }

    /** Ambil downloads publish + cache (untuk section Dokumen di Home) */
    private function getDownloadsCached(int $limit = 9): array
    {
        $cache = cache();
        $key   = $this->safeCacheKey('home_downloads_v2', ['limit' => $limit]);

        $rows = $cache->get($key);
        if ($rows !== null) return (array) $rows;

        try {
            $m = new DownloadModel();

            $rows = (array) $m->select('*')
                ->where('is_published', 1)
                ->orderBy('id', 'DESC')
                ->findAll($limit);
        } catch (\Throwable $e) {
            $rows = [];
        }

        $cache->save($key, $rows, self::TTL_DOWNLOADS);
        return $rows;
    }

    /**
     * Ambil maksimal 5 artikel terbaru yang dipublikasikan (dari semua kategori
     * dan semua penulis, baik admin maupun ormawa) untuk hero carousel homepage.
     * Artikel ke-6+ otomatis menggantikan artikel terlama, dan jika seluruh
     * artikel berada dalam periode terbaru yang sama, diurutkan mulai dari yang duluan upload.
     */
    private function getHeroSlidesCached(int $limit = 5): array
    {
        $now = $this->now();
        $slides = [];

        // 1. Ambil maksimal $limit artikel terbaru yang sudah terbit (semua kategori, admin & ormawa)
        try {
            $postModel = new PostModel();
            $posts = $postModel
                ->select('posts.*, categories.name AS category_name, categories.slug AS category_slug, users.name AS author_name')
                ->join('categories', 'categories.id = posts.category_id', 'left')
                ->join('users', 'users.id = posts.user_id', 'left')
                ->where('posts.is_published', 1)
                ->groupStart()
                    ->where('posts.published_at', null)
                    ->orWhere('posts.published_at <=', $now)
                ->groupEnd()
                ->orderBy('COALESCE(posts.published_at, posts.created_at)', 'DESC', false)
                ->orderBy('posts.id', 'DESC')
                ->findAll($limit);

            foreach ($posts as $p) {
                $slides[] = [
                    'id'            => (int) ($p['id'] ?? 0),
                    'slug'          => $p['slug'] ?? '',
                    'title'         => $p['title'] ?? '',
                    'excerpt'       => $p['excerpt'] ?? '',
                    'content'       => $p['content'] ?? '',
                    'cover_image'   => $p['cover_image'] ?? '',
                    'category_name' => $p['category_name'] ?? '',
                    'category_slug' => $p['category_slug'] ?? '',
                    'author_name'   => $p['author_name'] ?? '',
                    'published_at'  => $p['published_at'] ?? ($p['created_at'] ?? null),
                    'created_at'    => $p['created_at'] ?? ($p['published_at'] ?? null),
                    'source'        => 'post',
                ];
            }
        } catch (\Throwable $e) {
            // ignore
        }

        // 2. Fallback dari events terbaru hanya jika jumlah artikel terbit masih kurang dari $limit
        if (count($slides) < $limit) {
            try {
                $eventModel = new EventModel();
                $needed = $limit - count($slides);
                $events = $eventModel
                    ->select('id, title, slug, summary, starts_at, created_at')
                    ->orderBy('starts_at', 'DESC')
                    ->findAll($needed);

                foreach ($events as $ev) {
                    $slides[] = [
                        'id'            => (int) ($ev['id'] ?? 0),
                        'slug'          => $ev['slug'] ?? null,
                        'title'         => $ev['title'] ?? '',
                        'excerpt'       => $ev['summary'] ?? '',
                        'cover_image'   => $ev['cover_image'] ?? '',
                        'category_name' => 'Agenda / Event',
                        'published_at'  => $ev['starts_at'] ?? ($ev['created_at'] ?? null),
                        'created_at'    => $ev['created_at'] ?? ($ev['starts_at'] ?? null),
                        'source'        => 'event',
                    ];
                }
            } catch (\Throwable $e) {
                // ignore
            }
        }

        // 3. Batasi max $limit dan urutkan:
        //    - Jika semua slide berada pada rentang terbaru (<= 24 jam) -> urutkan yang duluan upload tampil pertama (ASC)
        //    - Jika berbeda hari/periode -> hari terbaru di depan (DESC), dan di dalam hari yang sama duluan upload (ASC)
        $slides = array_slice($slides, 0, $limit);
        if (count($slides) > 1) {
            $pubTs = static function (array $row): int {
                return strtotime((string) ($row['published_at'] ?: ($row['created_at'] ?? ''))) ?: 0;
            };
            $uploadTs = static function (array $row): int {
                return strtotime((string) ($row['created_at'] ?: ($row['published_at'] ?? ''))) ?: 0;
            };

            $allPubTs = array_map($pubTs, $slides);
            $maxPub   = max($allPubTs);
            $minPub   = min($allPubTs);
            $allRecentSameWindow = ($maxPub - $minPub) <= 86400;

            usort($slides, static function (array $a, array $b) use ($pubTs, $uploadTs, $allRecentSameWindow): int {
                if (! $allRecentSameWindow) {
                    $dayA = date('Y-m-d', $pubTs($a));
                    $dayB = date('Y-m-d', $pubTs($b));
                    if ($dayA !== $dayB) {
                        return $dayB <=> $dayA;
                    }
                }

                $ua = $uploadTs($a);
                $ub = $uploadTs($b);
                if ($ua !== $ub) {
                    return $ua <=> $ub;
                }

                return ((int) ($a['id'] ?? 0)) <=> ((int) ($b['id'] ?? 0));
            });
        }

        return $slides;
    }

    /** Base query posts (dipakai ulang latest/popular/paginate) */
    private function basePostsBuilder(PostModel $postModel, string $q, ?string $catSlug, ?array $archive)
    {
        $now = $this->now();

        $builder = $postModel->select(
                'posts.*, categories.name AS category_name, categories.slug AS category_slug, users.name AS author_name'
            )
            ->join('categories', 'categories.id = posts.category_id', 'left')
            ->join('users', 'users.id = posts.user_id', 'left')
            ->where('posts.is_published', 1)
            ->groupStart()
                ->where('posts.published_at', null)
                ->orWhere('posts.published_at <=', $now)
            ->groupEnd();

        if ($q !== '') {
            $builder->groupStart()
                ->like('posts.title', $q)
                ->orLike('posts.excerpt', $q)
                ->orLike('posts.content', $q)
            ->groupEnd();
        }

        if ($catSlug) {
            $builder->where('categories.slug', $catSlug);
        }

        if ($archive) {
            $builder->where('posts.published_at >=', $archive['start'])
                    ->where('posts.published_at <',  $archive['end']);
        }

        return $builder;
    }

    /** Detect ekstensi/type dokumen dari path/url */
    private function detectDocType(string $file, ?string $fallback = 'FILE'): string
    {
        $file = trim($file);
        if ($file === '' || $file === '#') return strtoupper((string)($fallback ?: 'FILE'));

        $path = parse_url($file, PHP_URL_PATH) ?: $file;
        $ext  = pathinfo($path, PATHINFO_EXTENSION);
        if ($ext) return strtoupper($ext);

        return strtoupper((string)($fallback ?: 'FILE'));
    }

    public function index()
    {
        $postModel = new PostModel();
        $catModel  = new CategoryModel();
        $cache     = cache();

        // --- sanitize input
        $q        = trim(strip_tags((string) ($this->request->getGet('q') ?? '')));
        $catSlug0 = trim(strip_tags((string) ($this->request->getGet('category') ?? '')));
        $catSlug  = $this->slugify($catSlug0) ?? '';
        $sortRaw  = trim(strip_tags((string) ($this->request->getGet('sort') ?? 'latest')));
        $archiveQ = trim(strip_tags((string) ($this->request->getGet('archive') ?? '')));

        // whitelist sort
        $sort = in_array($sortRaw, ['latest', 'popular', 'featured'], true) ? $sortRaw : 'latest';

        // archive parse
        $archive = $this->parseArchive($archiveQ);

        /**
         * ✅ Upgrade: cache hanya "shell" (tanpa pager object)
         * - Shell tergantung q/cat/sort/archive (bukan page)
         * - posts + pager dihitung live (supaya pagination selalu benar)
         */
        $shellKey = $this->safeCacheKey('homepolsri_shell_v2', [
            'q'       => $q,
            'cat'     => $catSlug,
            'sort'    => $sort,
            'archive' => $archiveQ,
        ]);

        $shell = $cache->get($shellKey);

        if ($shell === null) {
            /* =========== Carousel (dari Admin) =========== */
            $carouselKey = $this->safeCacheKey('home_carousel_v2', ['active' => 1]);
            $carousel = $cache->get($carouselKey);
            if ($carousel === null) {
                $carousel = (new CarouselImageModel())
                    ->select('id, title, image, link, sort_order, is_active, created_at, updated_at')
                    ->where('is_active', 1)
                    ->orderBy('sort_order', 'ASC')
                    ->orderBy('id', 'DESC')
                    ->findAll();

                $cache->save($carouselKey, $carousel, self::TTL_CAROUSEL);
            }

            /* =========== Featured =========== */
            $featuredKey = $this->safeCacheKey('home_featured_v2', ['limit' => 3]);
            $featured = $cache->get($featuredKey);
            if ($featured === null) {
                $featured = $postModel->select('posts.*, categories.name AS category_name, users.name AS author_name')
                    ->join('categories', 'categories.id=posts.category_id', 'left')
                    ->join('users', 'users.id=posts.user_id', 'left')
                    ->where('posts.is_published', 1)
                    ->groupStart()
                        ->where('posts.published_at', null)
                        ->orWhere('posts.published_at <=', $this->now())
                    ->groupEnd()
                    ->where('posts.is_featured', 1)
                    ->orderBy('posts.headline_order', 'ASC')
                    ->orderBy('posts.published_at', 'DESC')
                    ->findAll(3);

                $cache->save($featuredKey, $featured, self::TTL_FEATURED);
            }

            /* =========== Validasi kategori slug =========== */
            $activeCategorySlug = null;
            if ($catSlug !== '') {
                $catIndexKey = $this->safeCacheKey('cat_index_v2', ['v' => 1]);
                $categoryIndex = $cache->get($catIndexKey);

                if ($categoryIndex === null) {
                    $categoryIndex = [];
                    foreach ((array) $catModel->select('id, slug')->findAll() as $c) {
                        $s = $this->slugify($c['slug'] ?? '') ?? '';
                        if ($s !== '') $categoryIndex[$s] = (int) $c['id'];
                    }
                    $cache->save($catIndexKey, $categoryIndex, self::TTL_CAT_INDEX);
                }

                if (!array_key_exists($catSlug, (array)$categoryIndex)) {
                    return redirect()->to('/')->with('error', 'Kategori tidak ditemukan.');
                }

                $activeCategorySlug = $catSlug;
            }

            /* =========== Sidebar Uploads =========== */
            $uploadsKey = $this->safeCacheKey('sidebar_uploads_v2', ['limit' => self::SIDEBAR_UPLOAD]);
            $latestUploads = $cache->get($uploadsKey);
            if ($latestUploads === null) {
                $latestUploads = $postModel->select('id, slug, title, cover_image, published_at')
                    ->where('is_published', 1)
                    ->where('cover_image IS NOT NULL', null, false)
                    ->orderBy('published_at', 'DESC')
                    ->findAll(self::SIDEBAR_UPLOAD);

                $cache->save($uploadsKey, $latestUploads, self::TTL_SIDEBAR);
            }

            /* =========== Sidebar Categories =========== */
            $catsKey = $this->safeCacheKey('sidebar_categories_v2', ['v' => 1]);
            $categories = $cache->get($catsKey);
            if ($categories === null) {
                $categories = $catModel->select('id, name, slug')->orderBy('name')->findAll();
                $cache->save($catsKey, $categories, self::TTL_SIDEBAR);
            }

            /* =========== Archives =========== */
            $archivesKey = $this->safeCacheKey('sidebar_archives_v2', ['limit' => 12]);
            $archives = $cache->get($archivesKey);
            if ($archives === null) {
                try {
                    $db  = db_connect();
                    $now = $this->now();

                    $rows = $db->query(
                        "
                        SELECT 
                            YEAR(published_at) AS year,
                            MONTH(published_at) AS month,
                            DATE_FORMAT(MIN(published_at), '%M %Y') AS label,
                            COUNT(*) AS count
                        FROM posts
                        WHERE is_published = 1
                          AND deleted_at IS NULL
                          AND published_at <= ?
                        GROUP BY YEAR(published_at), MONTH(published_at)
                        ORDER BY year DESC, month DESC
                        LIMIT 12
                        ",
                        [$now]
                    )->getResultArray() ?? [];

                    $archives = $rows;
                } catch (DatabaseException $e) {
                    $archives = [];
                }

                $cache->save($archivesKey, $archives, self::TTL_ARCHIVES);
            }

            /* =========== Events / Agenda =========== */
            $events = $this->getEventsCached(5);

            /* =========== Hero Slides (Dynamic) =========== */
            $heroSlides = $this->getHeroSlidesCached(5);

            /* =========== Downloads (dokumen di home) =========== */
            $downloadRows = $this->getDownloadsCached(9);

            $documents = array_values(array_filter(array_map(function ($r) {
                $r = is_object($r) ? (method_exists($r, 'toArray') ? $r->toArray() : get_object_vars($r)) : (array)$r;

                $id   = $r['id'] ?? null;
                $slug = $r['slug'] ?? null;
                $slugOrId = $slug ?: ($id ?? '');

                $file =
                    $r['file'] ??
                    $r['file_path'] ??
                    $r['path'] ??
                    $r['url'] ??
                    $r['link'] ??
                    null;

                if (!$file && $slugOrId !== '') {
                    $file = 'download/file/' . $slugOrId;
                }

                $title = (string)($r['title'] ?? 'Dokumen');
                $desc  = (string)($r['description'] ?? $r['desc'] ?? '');
                $cat   = (string)($r['category'] ?? $r['category_name'] ?? 'Dokumen');

                $published =
                    $r['published_at'] ??
                    $r['created_at'] ??
                    $r['updated_at'] ??
                    null;

                $type = $this->detectDocType((string)$file, (string)($r['type'] ?? 'FILE'));

                return [
                    'title'        => $title ?: 'Dokumen',
                    'desc'         => $desc,
                    'file'         => ltrim((string)$file, '/'),
                    'type'         => $type,
                    'category'     => $cat ?: 'Dokumen',
                    'published_at' => $published,
                ];
            }, $downloadRows), fn($x) => !empty($x['file']) && $x['file'] !== '#'));

            /* =========== Stats =========== */
            $statsKey = $this->safeCacheKey('header_stats_v2', ['v' => 1]);
            $stats = $cache->get($statsKey);
            if ($stats === null) {
                $stats = [
                    'totalPosts'      => (int) (new PostModel())->where('is_published', 1)->countAllResults(true),
                    'totalCategories' => (int) (new CategoryModel())->countAllResults(true),
                ];
                $cache->save($statsKey, $stats, self::TTL_STATS);
            }

            /* =========== latest & popular section =========== */
            $latestPosts = $this->basePostsBuilder($postModel, $q, $activeCategorySlug, $archive)
                ->orderBy('posts.published_at', 'DESC')
                ->findAll(12);

            $popularPosts = $this->basePostsBuilder($postModel, $q, $activeCategorySlug, $archive)
                ->orderBy('posts.views', 'DESC')
                ->orderBy('posts.published_at', 'DESC')
                ->findAll(12);

            $archiveLabel = $archive['label'] ?? null;
            $titleBase = $q
                ? 'Hasil Pencarian: ' . $q . ' – Kemahasiswaan Polsri'
                : ($archiveLabel ? ('Arsip ' . $archiveLabel . ' – Kemahasiswaan Polsri') : 'Kemahasiswaan Polsri – Portal Layanan Mahasiswa Politeknik Negeri Sriwijaya');

            $metaDesc = $q
                ? 'Hasil pencarian informasi kemahasiswaan untuk "' . $q . '" di Portal Layanan Kemahasiswaan Politeknik Negeri Sriwijaya.'
                : ($archiveLabel
                    ? 'Arsip berita dan kegiatan Kemahasiswaan Politeknik Negeri Sriwijaya edisi ' . $archiveLabel . '.'
                    : 'Portal resmi Layanan Kemahasiswaan Politeknik Negeri Sriwijaya: informasi beasiswa, prestasi mahasiswa, organisasi (Ormawa), agenda, dan arsip dokumen.');

            /* =========== Galeri =========== */
            $galleriesKey = $this->safeCacheKey('home_galleries_v2', ['limit' => 6]);
            $galleries = $cache->get($galleriesKey);
            if ($galleries === null) {
                try {
                    $galleries = db_connect()->table('galleries')
                        ->where('is_published', 1)
                        ->orderBy('id', 'DESC')
                        ->limit(6)
                        ->get()
                        ->getResultArray();
                } catch (\Throwable $e) {
                    $galleries = [];
                }
                $cache->save($galleriesKey, $galleries, self::TTL_EVENTS); // using TTL_EVENTS for simplicity
            }

            // ✅ Shell data (tanpa posts paginate + tanpa pager object)
            $shell = [
                'title'              => $titleBase,
                'metaDescription'    => $metaDesc,
                'activeNav'          => 'home',

                'featured'           => $featured,
                'latestPosts'        => $latestPosts,
                'popularPosts'       => $popularPosts,

                'categories'         => $categories,
                'activeCategorySlug' => $activeCategorySlug,
                'latestUploads'      => $latestUploads,
                'archives'           => $archives,

                'q'                  => $q,
                'query'              => $q,
                'sort'               => $sort,
                'archiveQuery'       => $archiveQ,

                'events'             => $events,
                'documents'          => $documents,
                'galleries'          => $galleries,
                'heroSlides'         => $heroSlides,

                'stats'              => $stats,
                'carousel'           => $carousel,

                'siteLogo'           => 'img/logo-polsri.png',
                'siteName'           => 'POLSRI Blog',
            ];

            $cache->save($shellKey, $shell, self::TTL_PAGE);
        }

        // ✅ Selalu hitung paginate LIVE (biar pager aman)
        $builderPaginate = $this->basePostsBuilder(
            $postModel,
            (string)($shell['q'] ?? $q),
            $shell['activeCategorySlug'] ?? null,
            $this->parseArchive((string)($shell['archiveQuery'] ?? $archiveQ))
        );

        $sortNow = (string)($shell['sort'] ?? $sort);

        switch ($sortNow) {
            case 'popular':
                $builderPaginate->orderBy('posts.views', 'DESC')
                                ->orderBy('posts.published_at', 'DESC');
                break;
            case 'featured':
                $builderPaginate->orderBy('posts.is_featured', 'DESC')
                                ->orderBy('posts.headline_order', 'ASC')
                                ->orderBy('posts.published_at', 'DESC');
                break;
            default:
                $builderPaginate->orderBy('posts.published_at', 'DESC');
        }

        $posts = $builderPaginate->paginate(self::PER_PAGE, self::PAGER_GROUP);

        // gabungkan shell + paginate (+ heroSlides live agar perubahan admin/ormawa langsung tampil)
        $data = $shell;
        $data['heroSlides'] = $this->getHeroSlidesCached(5);
        $data['posts'] = $posts;
        $data['pager'] = $postModel->pager;

        // safety defaults
        $data['siteLogo']        = $data['siteLogo'] ?? 'img/logo-polsri.png';
        $data['siteName']        = $data['siteName'] ?? 'POLSRI Blog';
        $data['documents']       = $data['documents'] ?? [];
        $data['events']          = $data['events'] ?? [];
        $data['carousel']        = $data['carousel'] ?? [];
        $data['activeNav']       = 'home';
        if (empty($q) && empty($archiveQ)) {
            $data['title'] = 'Kemahasiswaan Polsri – Portal Layanan Mahasiswa Politeknik Negeri Sriwijaya';
        }
        $data['metaDescription'] = $data['metaDescription'] ?? 'Portal resmi Layanan Kemahasiswaan Politeknik Negeri Sriwijaya: informasi beasiswa, prestasi mahasiswa, organisasi (Ormawa), agenda, dan arsip dokumen.';

        return view('public/home_polsri', $data);
    }

    protected function getSamplePosts(): array
    {
        return [
            'foodtopia-competition-2026' => [
                'id'            => 101,
                'title'         => 'Foodtopia Competition 2026 - Bronze Medal D3 Teknologi Pangan Polsri',
                'slug'          => 'foodtopia-competition-2026',
                'excerpt'       => 'Selamat dan apresiasi setinggi-tingginya atas pencapaian gemilang Bronze Medal oleh Delegasi Tim D3 Teknologi Pangan Politeknik Negeri Sriwijaya dalam Kompetisi Nasional Foodtopia Competition 2026.',
                'content'       => '<p>Selamat dan apresiasi setinggi-tingginya atas pencapaian gemilang <strong>Bronze Medal</strong> oleh Delegasi Tim D3 Teknologi Pangan Politeknik Negeri Sriwijaya dalam ajang kompetisi bergengsi tingkat nasional <strong>Foodtopia Competition 2026</strong> bidang <em>Research Paper Competition (RPC)</em>.</p><p>Karya inovasi pangan lokal yang diusung oleh tim mahasiswa Polsri berhasil menarik perhatian dewan juri melalui pendekatan sains terapan dan pemanfaatan komoditas pangan nusantara yang bernilai gizi tinggi dan berdaya saing global.</p>',
                'category_name' => 'Prestasi',
                'category_slug' => 'prestasi',
                'author_name'   => 'Tim Kemahasiswaan',
                'published_at'  => '2026-11-09 10:00:00',
                'cover_image'   => '',
                'views'         => 142,
                'is_published'  => 1,
            ],
            'empat-tim-ksatria-lolos-gemastik-2026' => [
                'id'            => 102,
                'title'         => 'Empat Tim Ksatria Lolos ke Tahap Nasional GEMASTIK 2026',
                'slug'          => 'empat-tim-ksatria-lolos-gemastik-2026',
                'excerpt'       => 'Delegasi mahasiswa berhasil menembus seleksi ketat dan melaju ke babak final Pagelaran Mahasiswa Nasional Bidang TIK (GEMASTIK) 2026.',
                'content'       => '<p>Kabar membanggakan datang dari kontingen Politeknik Negeri Sriwijaya. Sebanyak <strong>Empat Tim Ksatria Polsri</strong> berhasil lolos ke babak final Pagelaran Mahasiswa Nasional Bidang Teknologi Informasi dan Komunikasi (GEMASTIK) tahun 2026.</p><p>Ajang yang diselenggarakan oleh Balai Pengembangan Talenta Indonesia (BPTI) Kemendiktisaintek ini mempertandingkan berbagai cabang bergengsi seperti Pengembangan Perangkat Lunak, Keamanan Siber, Data Mining, dan Smart City.</p>',
                'category_name' => 'Nasional',
                'category_slug' => 'nasional',
                'author_name'   => 'Ananda Aqeel Fathur Rahman',
                'published_at'  => '2026-10-22 08:30:00',
                'cover_image'   => '',
                'views'         => 218,
                'is_published'  => 1,
            ],
            'airlangga-ukm-showcase-2026' => [
                'id'            => 103,
                'title'         => 'Airlangga UKM Showcase Digelar 13 Oktober – 6 November 2026',
                'slug'          => 'airlangga-ukm-showcase-2026',
                'excerpt'       => 'Ajang pengenalan dan unjuk bakat seluruh Unit Kegiatan Mahasiswa dalam menyambut mahasiswa berprestasi di lingkungan kampus.',
                'content'       => '<p>Unit Kegiatan Mahasiswa (UKM) Politeknik Negeri Sriwijaya kembali menyelenggarakan agenda tahunan bertajuk <strong>Airlangga UKM Showcase 2026</strong> yang berlangsung mulai tanggal 13 Oktober hingga 6 November 2026.</p><p>Acara ini dirancang untuk memfasilitasi mahasiswa baru dalam mengeksplorasi minat, bakat, kepemimpinan, dan organisasi di berbagai bidang keilmuan, seni, penalaran, keagamaan, dan olahraga.</p>',
                'category_name' => 'Kegiatan',
                'category_slug' => 'kegiatan',
                'author_name'   => 'Ananda Aqeel Fathur Rahman',
                'published_at'  => '2026-10-20 09:15:00',
                'cover_image'   => '',
                'views'         => 98,
                'is_published'  => 1,
            ],
            'peserta-lolos-beasiswa-baznas-2026' => [
                'id'            => 104,
                'title'         => 'Peserta Lolos Administrasi Beasiswa Cendekia BAZNAS 2026',
                'slug'          => 'peserta-lolos-beasiswa-baznas-2026',
                'excerpt'       => 'Pengumuman hasil seleksi berkas administrasi penerima Beasiswa Cendekia BAZNAS tahun 2026 beserta tahapan wawancara lanjutan.',
                'content'       => '<p>Bagian Kemahasiswaan Politeknik Negeri Sriwijaya secara resmi mengumumkan daftar mahasiswa yang dinyatakan <strong>Lolos Seleksi Berkas Administrasi Beasiswa Cendekia BAZNAS (BCB) 2026</strong>.</p><p>Para peserta yang namanya tercantum berhak mengikuti tahapan wawancara dan verifikasi faktual sesuai jadwal yang telah ditentukan oleh panitia seleksi kemahasiswaan Polsri.</p>',
                'category_name' => 'Beasiswa',
                'category_slug' => 'beasiswa',
                'author_name'   => 'Ananda Aqeel Fathur Rahman',
                'published_at'  => '2026-10-09 14:00:00',
                'cover_image'   => '',
                'views'         => 340,
                'is_published'  => 1,
            ],
            'raih-dua-prestasi-kmi-expo-2026' => [
                'id'            => 105,
                'title'         => 'Raih Dua Prestasi di Kewirausahaan Mahasiswa Indonesia Expo 2026',
                'slug'          => 'raih-dua-prestasi-kmi-expo-2026',
                'excerpt'       => 'Inovasi wirausaha mahasiswa sukses menorehkan prestasi gemilang pada ajang KMI Expo tingkat nasional.',
                'content'       => '<p>Delegasi wirausaha muda Politeknik Negeri Sriwijaya berhasil menyabet dua penghargaan prestisius dalam perhelatan <strong>Kewirausahaan Mahasiswa Indonesia (KMI) Expo 2026</strong> tingkat Nasional.</p><p>Prestasi ini membuktikan keunggulan inovasi bisnis berbasis vokasi terapan mahasiswa Polsri yang mampu bersaing dengan ratusan perguruan tinggi lainnya di seluruh Indonesia.</p>',
                'category_name' => 'Prestasi',
                'category_slug' => 'prestasi',
                'author_name'   => 'Tim Kemahasiswaan',
                'published_at'  => '2026-10-05 11:20:00',
                'cover_image'   => '',
                'views'         => 185,
                'is_published'  => 1,
            ],
            'seleksi-bakti-nusa-16-resmi-dibuka' => [
                'id'            => 106,
                'title'         => 'Seleksi BAKTI NUSA 16 Resmi Dibuka untuk Mahasiswa Berprestasi',
                'slug'          => 'seleksi-bakti-nusa-16-resmi-dibuka',
                'excerpt'       => 'Program pembinaan kepemimpinan dan beasiswa aktivis nusantara membuka kesempatan bagi mahasiswa penggerak perubahan.',
                'content'       => '<p>Program Beasiswa Aktivis Nusantara (BAKTI NUSA) Angkatan 16 kini resmi dibuka bagi mahasiswa berprestasi dan aktif dalam gerakan sosial kemasyarakatan di Politeknik Negeri Sriwijaya.</p><p>Program ini memberikan pembinaan kapasitas kepemimpinan berkarakter, jejaring tokoh nasional, serta dukungan finansial bagi aktivis kampus masa depan.</p>',
                'category_name' => 'Program',
                'category_slug' => 'program',
                'author_name'   => 'Tim Kemahasiswaan',
                'published_at'  => '2026-09-28 16:45:00',
                'cover_image'   => '',
                'views'         => 112,
                'is_published'  => 1,
            ],
            'beasiswa-disabilitas-kemendiktisaintek-2026' => [
                'id'            => 107,
                'title'         => 'Beasiswa Disabilitas Kemendiktisaintek 2026 Dibuka bagi Mahasiswa',
                'slug'          => 'beasiswa-disabilitas-kemendiktisaintek-2026',
                'excerpt'       => 'Peluang bantuan biaya pendidikan dan fasilitas afirmasi perguruan tinggi bagi mahasiswa disabilitas berprestasi.',
                'content'       => '<p>Kementerian Pendidikan Tinggi, Sains, dan Teknologi (Kemendiktisaintek) meluncurkan program <strong>Beasiswa Disabilitas 2026</strong> guna menjamin akses pendidikan tinggi yang inklusif dan ramah bagi mahasiswa disabilitas di seluruh Indonesia, termasuk Politeknik Negeri Sriwijaya.</p><p>Pendaftaran dapat dilakukan melalui portal kemahasiswaan dengan melampirkan berkas persyaratan akademik dan dokumen pendukung.</p>',
                'category_name' => 'Beasiswa',
                'category_slug' => 'beasiswa',
                'author_name'   => 'Tim Kemahasiswaan',
                'published_at'  => '2026-09-24 10:10:00',
                'cover_image'   => '',
                'views'         => 270,
                'is_published'  => 1,
            ],
        ];
    }

    public function show($slug)
    {
        $cleanSlug = trim(strtolower((string) $slug));
        $post = null;

        try {
            $postModel = new PostModel();
            $now = $this->now();

            // ✅ Upgrade: pastikan hanya post published yang tampil
            $builder = $postModel->select(
                    'posts.*, categories.name AS category_name, categories.slug AS category_slug, users.name AS author_name'
                )
                ->join('categories', 'categories.id = posts.category_id', 'left')
                ->join('users', 'users.id = posts.user_id', 'left')
                ->where('posts.is_published', 1)
                ->groupStart()
                    ->where('posts.published_at', null)
                    ->orWhere('posts.published_at <=', $now)
                ->groupEnd();

            if (ctype_digit($cleanSlug)) {
                $builder->where('posts.id', (int) $cleanSlug);
            } else {
                $builder->where('posts.slug', $cleanSlug);
            }

            $post = $builder->first();
        } catch (\Throwable $e) {
            $post = null;
        }

        if (!$post) {
            $samples = $this->getSamplePosts();
            if (isset($samples[$cleanSlug])) {
                $post = $samples[$cleanSlug];
            } else {
                throw PageNotFoundException::forPageNotFound();
            }
        }

        // Hit counter: sekali per sesi
        $key = 'viewed_' . ($post['id'] ?? '');
        if ($key !== 'viewed_' && !session()->get($key)) {
            if (method_exists($postModel, 'increaseViews')) {
                $postModel->increaseViews((int)$post['id']);
            }
            session()->set($key, true);
        }

        // Normalisasi kategori
        $catRaw   = $post['category_slug'] ?? ($post['category_name'] ?? null);
        $catSlug  = $this->slugify($catRaw);
        $catLabel = $post['category_name'] ?? 'Tanpa Kategori';

        $breadcrumbs = [
            ['label' => 'Home', 'url' => '/'],
            ['label' => $catLabel, 'url' => $catSlug ? '/?category=' . $catSlug : null],
            ['label' => $post['title'] ?? 'Detail', 'url' => null],
        ];

        $recent = [];
        try {
            $recent = method_exists($postModel, 'latest')
                ? $postModel->latest(6, 0)
                : (new PostModel())->orderBy('id', 'DESC')->findAll(6);
        } catch (\Throwable $e) {
            $recent = [];
        }

        return view('public/post', [
            'title'           => format_title_case($post['title'] ?? 'Detail') . ' – Kemahasiswaan Polsri',
            'metaDescription' => safe_excerpt($post['excerpt'] ?? '', $post['content'] ?? '', 'Berita dan dokumentasi resmi Layanan Kemahasiswaan Politeknik Negeri Sriwijaya.'),
            'post'            => $post,
            'breadcrumbs'     => $breadcrumbs,
            'recent'          => $recent,
            'siteLogo'        => 'img/logo-polsri.png',
            'siteName'        => 'POLSRI Blog',
        ]);
    }

    /**
     * GET /beasiswa
     * Halaman daftar beasiswa — ambil dari posts ber-kategori 'beasiswa'.
     */
    public function beasiswa()
    {
        $catModel = new CategoryModel();
        $postModel = new PostModel();
        $now = $this->now();

        // Cari kategori beasiswa
        $cat = $catModel->where('slug', 'beasiswa')->first();

        $items = [];
        if ($cat) {
            $items = $postModel
                ->select('posts.*, categories.name AS category_name')
                ->join('categories', 'categories.id = posts.category_id', 'left')
                ->where('posts.is_published', 1)
                ->where('posts.category_id', (int)$cat['id'])
                ->groupStart()
                    ->where('posts.published_at', null)
                    ->orWhere('posts.published_at <=', $now)
                ->groupEnd()
                ->orderBy('posts.published_at', 'DESC')
                ->findAll(30);
        }

        return view('public/beasiswa', [
            'title'           => 'Beasiswa & Bantuan Pendidikan – Kemahasiswaan Polsri',
            'metaDescription' => 'Informasi resmi program beasiswa internal, KIP Kuliah, dan mitra industri bagi mahasiswa Politeknik Negeri Sriwijaya.',
            'items'           => $items,
            'siteLogo'        => 'img/logo-polsri.png',
            'siteName'        => 'POLSRI Blog',
            'activeNav'       => 'beasiswa',
        ]);
    }

    /**
     * GET /galeri
     * Halaman galeri foto.
     */
    public function galeri()
    {
        try {
            $db   = db_connect();
            $rows = $db->table('galleries')
                ->where('is_published', 1)
                ->orderBy('id', 'DESC')
                ->limit(60)
                ->get()
                ->getResultArray();
        } catch (\Throwable $e) {
            $rows = [];
        }

        return view('public/galeri', [
            'title'           => 'Galeri Dokumentasi Mahasiswa – Kemahasiswaan Polsri',
            'metaDescription' => 'Galeri foto dan dokumentasi resmi kegiatan, prestasi, serta aktivitas organisasi mahasiswa Politeknik Negeri Sriwijaya.',
            'items'           => $rows,
            'siteLogo'        => 'img/logo-polsri.png',
            'siteName'        => 'POLSRI Blog',
            'activeNav'       => 'galeri',
        ]);
    }

    /**
     * GET /kreativitas
     */
    public function kreativitas()
    {
        $catModel = new CategoryModel();
        $postModel = new PostModel();
        $now = $this->now();

        $cat = $catModel->where('slug', 'kreativitas')->first();

        $items = [];
        if ($cat) {
            $items = $postModel
                ->select('posts.*, categories.name AS category_name')
                ->join('categories', 'categories.id = posts.category_id', 'left')
                ->where('posts.is_published', 1)
                ->where('posts.category_id', (int)$cat['id'])
                ->groupStart()
                    ->where('posts.published_at', null)
                    ->orWhere('posts.published_at <=', $now)
                ->groupEnd()
                ->orderBy('posts.published_at', 'DESC')
                ->findAll(30);
        }

        return view('public/kreativitas', [
            'title'           => 'Program Kreativitas Mahasiswa – Kemahasiswaan Polsri',
            'metaDescription' => 'Informasi pembinaan, pengajuan proposal, dan inovasi Program Kreativitas Mahasiswa (PKM) Politeknik Negeri Sriwijaya.',
            'items'           => $items,
            'siteLogo'        => 'img/logo-polsri.png',
            'siteName'        => 'POLSRI Blog',
            'activeNav'       => 'kreativitas',
        ]);
    }

    /**
     * GET /pengabdian
     */
    public function pengabdian()
    {
        $catModel = new CategoryModel();
        $postModel = new PostModel();
        $now = $this->now();

        $cat = $catModel->where('slug', 'pengabdian')->first();

        $items = [];
        if ($cat) {
            $items = $postModel
                ->select('posts.*, categories.name AS category_name')
                ->join('categories', 'categories.id = posts.category_id', 'left')
                ->where('posts.is_published', 1)
                ->where('posts.category_id', (int)$cat['id'])
                ->groupStart()
                    ->where('posts.published_at', null)
                    ->orWhere('posts.published_at <=', $now)
                ->groupEnd()
                ->orderBy('posts.published_at', 'DESC')
                ->findAll(30);
        }

        return view('public/pengabdian', [
            'title'           => 'Pengabdian Masyarakat Mahasiswa – Kemahasiswaan Polsri',
            'metaDescription' => 'Dokumentasi dan program pengabdian masyarakat, desa binaan, serta bakti sosial mahasiswa Politeknik Negeri Sriwijaya.',
            'items'           => $items,
            'siteLogo'        => 'img/logo-polsri.png',
            'siteName'        => 'POLSRI Blog',
            'activeNav'       => 'pengabdian',
        ]);
    }


    /**
     * Halaman agenda kegiatan.
     */
    public function agenda()
    {
        $events = (new \App\Models\EventModel())
            ->orderBy('starts_at', 'DESC')
            ->findAll(100);

        return view('public/agenda', [
            'title'           => 'Agenda & Event Kemahasiswaan – Kemahasiswaan Polsri',
            'metaDescription' => 'Jadwal agenda, seminar, perlombaan, dan kegiatan kemahasiswaan terbaru di Politeknik Negeri Sriwijaya.',
            'events'          => $events,
            'activeNav'       => 'agenda',
        ]);
    }

    /**
     * GET /umum
     * Halaman daftar artikel umum.
     */
    public function umum()
    {
        $catModel = new CategoryModel();
        $postModel = new PostModel();
        $now = $this->now();

        $cat = $catModel->where('slug', 'umum')->first();

        $items = [];
        if ($cat) {
            $items = $postModel
                ->select('posts.*, categories.name AS category_name')
                ->join('categories', 'categories.id = posts.category_id', 'left')
                ->where('posts.is_published', 1)
                ->where('posts.category_id', (int)$cat['id'])
                ->groupStart()
                    ->where('posts.published_at', null)
                    ->orWhere('posts.published_at <=', $now)
                ->groupEnd()
                ->orderBy('posts.published_at', 'DESC')
                ->findAll(30);
        }

        return view('public/umum', [
            'title'           => 'Berita & Artikel Umum – Kemahasiswaan Polsri',
            'metaDescription' => 'Kabar kampus, pengumuman resmi, dan artikel umum seputar kegiatan kemahasiswaan Politeknik Negeri Sriwijaya.',
            'items'           => $items,
            'siteLogo'        => 'img/logo-polsri.png',
            'siteName'        => 'POLSRI Blog',
            'activeNav'       => 'umum',
        ]);
    }
}
