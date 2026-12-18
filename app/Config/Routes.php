<?php

namespace Config;

use CodeIgniter\Router\RouteCollection;
use Config\Services;

/** @var RouteCollection $routes */
$routes = Services::routes();

/*
|--------------------------------------------------------------------------
| ⚙️ Routing Core
|--------------------------------------------------------------------------
*/
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->setAutoRoute(false);

/*
|--------------------------------------------------------------------------
| 🧭 404 Override (CI 4.6.x)
|--------------------------------------------------------------------------
*/
$routes->set404Override(function (string $message = '') {
    http_response_code(404);
    header('Content-Type: text/html; charset=UTF-8');

    return view('errors/html/error_404_custom', [
        'title'   => 'Halaman tidak ditemukan',
        'message' => $message ?: 'Maaf, rute yang kamu tuju tidak ada atau sedang dipindahkan.',
    ]);
});

/*
|--------------------------------------------------------------------------
| 🖼️ Static Uploads via Controller
|--------------------------------------------------------------------------
*/
$routes->group('uploads', ['namespace' => 'App\Controllers'], static function (RouteCollection $routes) {
    $routes->get('(:segment)/(:any)', 'Assets::generic/$1/$2');
});
$routes->get('media/(:segment)/(:any)', 'Assets::generic/$1/$2', ['namespace' => 'App\Controllers']);

/*
|--------------------------------------------------------------------------
| 🌐 HOME / POST / SEARCH
|--------------------------------------------------------------------------
*/
$routes->get('/', 'Home::index', ['as' => 'home']);
$routes->get('post/(:segment)', 'Home::show/$1', ['as' => 'post.show']);
$routes->get('search', 'Home::index', ['as' => 'search']); // gunakan ?q=

/*
|--------------------------------------------------------------------------
| 🏛️ ORGANISASI MAHASISWA (Publik)
|--------------------------------------------------------------------------
*/
if (class_exists(\App\Controllers\OrganisasiController::class)) {

    $routes->get('organisasi', method_exists(\App\Controllers\OrganisasiController::class, 'index')
        ? 'OrganisasiController::index'
        : static fn() => redirect()->to('/'), ['as' => 'organisasi.index']);

    $routes->get('organisasi/(:segment)', method_exists(\App\Controllers\OrganisasiController::class, 'show')
        ? 'OrganisasiController::show/$1'
        : static fn() => redirect()->to('/'), ['as' => 'organisasi.show']);

} else {
    $routes->get('organisasi', static fn() => redirect()->to('/'), ['as' => 'organisasi.index']);
    $routes->get('organisasi/(:segment)', static fn() => redirect()->to('/'), ['as' => 'organisasi.show']);
}

/*
|--------------------------------------------------------------------------
| 🧩 HMJ (Publik) - FIX link mega menu
|--------------------------------------------------------------------------
*/
if (class_exists(\App\Controllers\OrganisasiController::class)
    && method_exists(\App\Controllers\OrganisasiController::class, 'hmjIndex')) {
    $routes->get('hmj', 'OrganisasiController::hmjIndex', ['as' => 'hmj.index']);
} else {
    $routes->get('hmj', static fn() => redirect()->to('/organisasi'), ['as' => 'hmj.index']);
}

if (class_exists(\App\Controllers\OrganisasiController::class)
    && method_exists(\App\Controllers\OrganisasiController::class, 'hmj')) {
    $routes->get('hmj/(:segment)', 'OrganisasiController::hmj/$1', ['as' => 'hmj.show']);
} else {
    $routes->get('hmj/(:segment)', static fn() => redirect()->to('/organisasi'), ['as' => 'hmj.show']);
}

/*
|--------------------------------------------------------------------------
| 🔁 Alias lama / kebutuhan layout mobile
|--------------------------------------------------------------------------
*/
$routes->get('organisasi-mahasiswa', static fn() => redirect()->to('/organisasi'), ['as' => 'organisasi.legacy']);

/*
|--------------------------------------------------------------------------
| 🎯 PROGRAM (Publik)
|--------------------------------------------------------------------------
*/
if (class_exists(\App\Controllers\ProgramController::class)) {

    if (method_exists(\App\Controllers\ProgramController::class, 'index')) {
        $routes->get('program', 'ProgramController::index', ['as' => 'program.index']);
        $routes->get('layanan', 'ProgramController::index', ['as' => 'layanan.index']);
    } elseif (class_exists(\App\Controllers\Home::class) && method_exists(\App\Controllers\Home::class, 'program')) {
        $routes->get('program', 'Home::program', ['as' => 'program.index']);
        $routes->get('layanan', 'Home::program', ['as' => 'layanan.index']);
    } else {
        $routes->get('program', static fn() => redirect()->to('/?section=program'), ['as' => 'program.index']);
        $routes->get('layanan', static fn() => redirect()->to('/?section=program'), ['as' => 'layanan.index']);
    }

    if (method_exists(\App\Controllers\ProgramController::class, 'show')) {
        $routes->get('program/(:segment)', 'ProgramController::show/$1', ['as' => 'program.show']);
    }

} elseif (class_exists(\App\Controllers\Home::class) && method_exists(\App\Controllers\Home::class, 'program')) {
    $routes->get('program', 'Home::program', ['as' => 'program.index']);
} else {
    $routes->get('program', static fn() => redirect()->to('/?section=program'), ['as' => 'program.index']);
}

/*
|--------------------------------------------------------------------------
| 🎓 BEASISWA & LAYANAN (Publik)
|--------------------------------------------------------------------------
*/
$routes->get('beasiswa', 'Home::beasiswa', ['as' => 'beasiswa.list']);
$routes->get('kreativitas', 'Home::kreativitas', ['as' => 'kreativitas.list']);
$routes->get('pengabdian', 'Home::pengabdian', ['as' => 'pengabdian.list']);
$routes->get('umum', 'Home::umum', ['as' => 'umum.list']);

/*
|--------------------------------------------------------------------------
| 👨‍🎓 ALUMNI (Publik)
|--------------------------------------------------------------------------
*/
if (class_exists(\App\Controllers\AlumniController::class)) {

    $routes->get('alumni', method_exists(\App\Controllers\AlumniController::class, 'index')
        ? 'AlumniController::index'
        : static fn() => redirect()->to('/?section=alumni'), ['as' => 'alumni.index']);

    if (method_exists(\App\Controllers\AlumniController::class, 'show')) {
        $routes->get('alumni/(:segment)', 'AlumniController::show/$1', ['as' => 'alumni.show']);
    }

} elseif (class_exists(\App\Controllers\Home::class) && method_exists(\App\Controllers\Home::class, 'alumni')) {
    $routes->get('alumni', 'Home::alumni', ['as' => 'alumni.index']);
} else {
    $routes->get('alumni', static fn() => redirect()->to('/?section=alumni'), ['as' => 'alumni.index']);
}

/*
|--------------------------------------------------------------------------
| 📌 Halaman opsional publik lain (guard method)
|--------------------------------------------------------------------------
*/
if (class_exists(\App\Controllers\Home::class) && method_exists(\App\Controllers\Home::class, 'agenda')) {
    $routes->get('agenda', 'Home::agenda', ['as' => 'agenda.list']);
}
if (class_exists(\App\Controllers\Home::class) && method_exists(\App\Controllers\Home::class, 'galeri')) {
    $routes->get('galeri', 'Home::galeri', ['as' => 'galeri.list']);
}

/*
|--------------------------------------------------------------------------
| 📁 DOWNLOAD (Publik) ✅ anti bentrok Admin
|--------------------------------------------------------------------------
| Publik pakai: App\Controllers\DownloadsController
| Admin pakai:  App\Controllers\Admin\DownloadController
*/
if (class_exists(\App\Controllers\DownloadsController::class)) {

    $routes->group('download', ['namespace' => 'App\Controllers'], static function (RouteCollection $routes) {
        $routes->get('/',                   'DownloadsController::index',    ['as' => 'download.list']);
        $routes->get('file/(:segment)',     'DownloadsController::file/$1',  ['as' => 'download.file']);
        $routes->get('template/(:segment)', 'DownloadsController::template/$1', ['as' => 'download.template']);
        $routes->get('(:segment)',          'DownloadsController::show/$1',  ['as' => 'download.show']);
    });

} else {
    $routes->get('download', static fn() => redirect()->to('/'), ['as' => 'download.list']);
    $routes->get('download/file/(:segment)', static fn() => redirect()->to('/'), ['as' => 'download.file']);
    $routes->get('download/(:segment)', static fn() => redirect()->to('/'), ['as' => 'download.show']);
}

// alias optional: /dokumen => /download
$routes->get('dokumen', static fn() => redirect()->to('/download'), ['as' => 'dokumen.list']);

/*
|--------------------------------------------------------------------------
| 🏆 PRESTASI (Publik)
|--------------------------------------------------------------------------
*/
$routes->get('prestasi', 'Prestasi::index', ['as' => 'prestasi.list']);
$routes->get('prestasi/template-excel', 'Prestasi::templateExcel', ['as' => 'prestasi.template']);
$routes->get('prestasi/excel', 'Prestasi::excelSheet', ['as' => 'prestasi.excel']);
$routes->post('prestasi/excel/store', 'Prestasi::storeExcelRow', ['as' => 'prestasi.excel.store']);
$routes->get('prestasi/excel/export', 'Prestasi::exportExcel', ['as' => 'prestasi.excel.export']);
$routes->post('prestasi/excel/(:num)/delete', 'Prestasi::deleteExcelRow/$1', ['as' => 'prestasi.excel.delete']);
$routes->get('prestasi/(:segment)', 'Prestasi::show/$1', ['as' => 'prestasi.show']);

// Verifikasi Tanda Tangan Digital Sertifikat (Publik)
$routes->get('sertifikat/cek', 'SertifikatVerifikasiController::index', ['as' => 'sertifikat.verify']);
$routes->get('sertifikat/cek/(:segment)', 'SertifikatVerifikasiController::index/$1');

/*
|--------------------------------------------------------------------------
| 🏷️ TAG / CATEGORY / ARCHIVE / BERITA (safe redirect & aliases)
|--------------------------------------------------------------------------
*/
$routes->get('tag/(:segment)', static fn(string $slug) => redirect()->to('/?tag=' . urlencode($slug)), ['as' => 'tag']);
$routes->get('category/(:segment)', static fn(string $slug) => redirect()->to('/?category=' . urlencode($slug)), ['as' => 'category']);
$routes->get('kategori/(:segment)', static fn(string $slug) => redirect()->to('/?category=' . urlencode($slug)), ['as' => 'kategori.alias']);
$routes->get('archive/(:segment)', static fn(string $ym) => redirect()->to('/?archive=' . urlencode($ym)), ['as' => 'archive']);

$routes->get('berita', 'Home::index', ['as' => 'berita.index']);
$routes->get('berita/(:segment)', 'Home::show/$1', ['as' => 'berita.show']);

/*
|--------------------------------------------------------------------------
| 🧾 FEED
|--------------------------------------------------------------------------
*/
$routes->get('rss.xml', 'FeedController::rss', ['as' => 'feed.rss']);
$routes->get('sitemap.xml', 'FeedController::sitemap', ['as' => 'feed.sitemap']);

/*
|--------------------------------------------------------------------------
| 🔐 AUTH
|--------------------------------------------------------------------------
*/
$routes->get('login',  'AuthController::login',   ['as' => 'auth.login']);
$routes->post('login', 'AuthController::doLogin', ['as' => 'auth.login.do']);
$routes->get('logout', 'AuthController::logout',  ['as' => 'auth.logout']);

/*
|--------------------------------------------------------------------------
| 🗂️ ADMIN AREA (Auth Filter + Namespace)
|--------------------------------------------------------------------------
*/
$routes->group('admin', [
    'filter'    => 'auth',
    'namespace' => 'App\Controllers\Admin',
], static function (RouteCollection $routes) {

    // Dashboard
    $routes->get('/', 'Dashboard::index', ['as' => 'admin.dashboard']);

    // Settings
    $routes->get('settings',  'SettingsController::index',  ['as' => 'admin.settings.index']);
    $routes->post('settings', 'SettingsController::update', ['as' => 'admin.settings.update']);

    // Posts
    $routes->get('posts',                 'PostAdmin::index',        ['as' => 'admin.posts.index']);
    $routes->get('posts/create',          'PostAdmin::create',       ['as' => 'admin.posts.create']);
    $routes->post('posts',                'PostAdmin::store',        ['as' => 'admin.posts.store']);
    $routes->get('posts/(:num)/edit',     'PostAdmin::edit/$1',      ['as' => 'admin.posts.edit']);
    $routes->post('posts/(:num)/update',  'PostAdmin::update/$1',    ['as' => 'admin.posts.update']);
    $routes->delete('posts/(:num)',       'PostAdmin::delete/$1',    ['as' => 'admin.posts.destroy']);
    $routes->post('posts/(:num)/delete',  'PostAdmin::delete/$1');

    // Categories
    $routes->get('categories',                'CategoryAdmin::index',      ['as' => 'admin.categories.index']);
    $routes->get('categories/create',         'CategoryAdmin::create',     ['as' => 'admin.categories.create']);
    $routes->post('categories',               'CategoryAdmin::store',      ['as' => 'admin.categories.store']);
    $routes->get('categories/(:num)/edit',    'CategoryAdmin::edit/$1',    ['as' => 'admin.categories.edit']);
    $routes->post('categories/(:num)/update', 'CategoryAdmin::update/$1');
    $routes->post('categories/(:num)',        'CategoryAdmin::update/$1',  ['as' => 'admin.categories.update']);
    $routes->delete('categories/(:num)',      'CategoryAdmin::delete/$1',  ['as' => 'admin.categories.destroy']);
    $routes->post('categories/(:num)/delete', 'CategoryAdmin::delete/$1');

    // Widget Manager
    $routes->get('widgets',       'WidgetController::index', ['as' => 'admin.widgets.index']);
    $routes->post('widgets/save', 'WidgetController::save',  ['as' => 'admin.widgets.save']);

    // Menu Builder
    $routes->get('menus',                 'MenuController::index',     ['as' => 'admin.menus.index']);
    $routes->post('menus',                'MenuController::store',     ['as' => 'admin.menus.store']);
    $routes->post('menus/(:num)',         'MenuController::update/$1', ['as' => 'admin.menus.update']);
    $routes->delete('menus/(:num)',       'MenuController::delete/$1', ['as' => 'admin.menus.destroy']);
    $routes->post('menus/(:num)/delete',  'MenuController::delete/$1');

    // Beasiswa
    $routes->get('beasiswa',                 'BeasiswaController::index',     ['as' => 'admin.beasiswa.index']);
    $routes->get('beasiswa/create',          'BeasiswaController::create',    ['as' => 'admin.beasiswa.create']);
    $routes->post('beasiswa',                'BeasiswaController::store',     ['as' => 'admin.beasiswa.store']);
    $routes->get('beasiswa/(:num)/edit',     'BeasiswaController::edit/$1',   ['as' => 'admin.beasiswa.edit']);
    $routes->post('beasiswa/(:num)/update',  'BeasiswaController::update/$1', ['as' => 'admin.beasiswa.update']);
    $routes->delete('beasiswa/(:num)',       'BeasiswaController::delete/$1', ['as' => 'admin.beasiswa.destroy']);
    $routes->post('beasiswa/(:num)/delete',  'BeasiswaController::delete/$1');

    // Kreativitas
    $routes->get('kreativitas',                 'KreativitasController::index',     ['as' => 'admin.kreativitas.index']);
    $routes->get('kreativitas/create',          'KreativitasController::create',    ['as' => 'admin.kreativitas.create']);
    $routes->post('kreativitas',                'KreativitasController::store',     ['as' => 'admin.kreativitas.store']);
    $routes->get('kreativitas/(:num)/edit',     'KreativitasController::edit/$1',   ['as' => 'admin.kreativitas.edit']);
    $routes->post('kreativitas/(:num)/update',  'KreativitasController::update/$1', ['as' => 'admin.kreativitas.update']);
    $routes->delete('kreativitas/(:num)',       'KreativitasController::delete/$1', ['as' => 'admin.kreativitas.destroy']);
    $routes->post('kreativitas/(:num)/delete',  'KreativitasController::delete/$1');

    // Pengabdian
    $routes->get('pengabdian',                 'PengabdianController::index',     ['as' => 'admin.pengabdian.index']);
    $routes->get('pengabdian/create',          'PengabdianController::create',    ['as' => 'admin.pengabdian.create']);
    $routes->post('pengabdian',                'PengabdianController::store',     ['as' => 'admin.pengabdian.store']);
    $routes->get('pengabdian/(:num)/edit',     'PengabdianController::edit/$1',   ['as' => 'admin.pengabdian.edit']);
    $routes->post('pengabdian/(:num)/update',  'PengabdianController::update/$1', ['as' => 'admin.pengabdian.update']);
    $routes->delete('pengabdian/(:num)',       'PengabdianController::delete/$1', ['as' => 'admin.pengabdian.destroy']);
    $routes->post('pengabdian/(:num)/delete',  'PengabdianController::delete/$1');

    // Umum (Artikel Umum)
    $routes->get('umum',                 'UmumController::index',     ['as' => 'admin.umum.index']);
    $routes->get('umum/create',          'UmumController::create',    ['as' => 'admin.umum.create']);
    $routes->post('umum',                'UmumController::store',     ['as' => 'admin.umum.store']);
    $routes->get('umum/(:num)/edit',     'UmumController::edit/$1',   ['as' => 'admin.umum.edit']);
    $routes->post('umum/(:num)/update',  'UmumController::update/$1', ['as' => 'admin.umum.update']);
    $routes->delete('umum/(:num)',       'UmumController::delete/$1', ['as' => 'admin.umum.destroy']);
    $routes->post('umum/(:num)/delete',  'UmumController::delete/$1');

    // Events
    $routes->get('events',                 'EventsController::index',     ['as' => 'admin.events.index']);
    $routes->get('events/create',          'EventsController::create',    ['as' => 'admin.events.create']);
    $routes->post('events',                'EventsController::store',     ['as' => 'admin.events.store']);
    $routes->get('events/(:num)/edit',     'EventsController::edit/$1',   ['as' => 'admin.events.edit']);
    $routes->post('events/(:num)/update',  'EventsController::update/$1', ['as' => 'admin.events.update']);
    $routes->delete('events/(:num)',       'EventsController::delete/$1', ['as' => 'admin.events.destroy']);
    $routes->post('events/(:num)/delete',  'EventsController::delete/$1');

    /*
    |--------------------------------------------------------------------------
    | 🏛️ ORGANISASI (Admin)
    |--------------------------------------------------------------------------
    | Controller: App\Controllers\Admin\OrganisasiController
    */
    if (class_exists(\App\Controllers\Admin\OrganisasiController::class)) {
        $routes->group('organisasi', static function (RouteCollection $routes) {
            $routes->get('/',               'OrganisasiController::index',    ['as' => 'admin.organisasi.index']);
            $routes->get('create',          'OrganisasiController::create',   ['as' => 'admin.organisasi.create']);
            $routes->post('store',          'OrganisasiController::store',    ['as' => 'admin.organisasi.store']);
            $routes->get('(:num)/edit',     'OrganisasiController::edit/$1',  ['as' => 'admin.organisasi.edit']);
            $routes->post('(:num)/update',  'OrganisasiController::update/$1',['as' => 'admin.organisasi.update']);
            $routes->post('(:num)/delete',  'OrganisasiController::delete/$1',['as' => 'admin.organisasi.delete']);
            $routes->post('(:num)/toggle',  'OrganisasiController::toggle/$1',['as' => 'admin.organisasi.toggle']);
        });
    } else {
        $routes->get('organisasi', static fn() => redirect()->to('/admin'), ['as' => 'admin.organisasi.index']);
    }

    /*
    |--------------------------------------------------------------------------
    | 🧩 ORGANISASI SECTIONS (Admin) ✅ NEW
    |--------------------------------------------------------------------------
    | Controller: App\Controllers\Admin\OrganisasiSectionController
    | URL:
    | - /admin/organisasi/{orgId}/sections
    | - /admin/organisasi/{orgId}/sections/create
    | - /admin/organisasi/{orgId}/sections/store
    | - /admin/organisasi/{orgId}/sections/{id}/edit
    | - /admin/organisasi/{orgId}/sections/{id}/update
    | - /admin/organisasi/{orgId}/sections/{id}/delete
    | - /admin/organisasi/{orgId}/sections/{id}/toggle
    */
    if (class_exists(\App\Controllers\Admin\OrganisasiSectionController::class)) {
        $routes->group('organisasi/(:num)/sections', static function (RouteCollection $routes) {
            $routes->get('/',                'OrganisasiSectionController::index/$1',         ['as' => 'admin.organisasi.sections.index']);
            $routes->get('create',           'OrganisasiSectionController::create/$1',        ['as' => 'admin.organisasi.sections.create']);
            $routes->post('store',           'OrganisasiSectionController::store/$1',         ['as' => 'admin.organisasi.sections.store']);

            $routes->get('(:num)/edit',      'OrganisasiSectionController::edit/$1/$2',       ['as' => 'admin.organisasi.sections.edit']);
            $routes->post('(:num)/update',   'OrganisasiSectionController::update/$1/$2',     ['as' => 'admin.organisasi.sections.update']);

            $routes->post('(:num)/delete',   'OrganisasiSectionController::delete/$1/$2',     ['as' => 'admin.organisasi.sections.delete']);
            $routes->post('(:num)/toggle',   'OrganisasiSectionController::toggle/$1/$2',     ['as' => 'admin.organisasi.sections.toggle']);
        });
    } else {
        // fallback kalau controller sections belum dibuat
        $routes->get('organisasi/(:num)/sections', static fn() => redirect()->to('/admin/organisasi'), ['as' => 'admin.organisasi.sections.index']);
    }

    // Downloads ✅ group rapih
    $routes->group('downloads', static function (RouteCollection $routes) {
        $routes->get('/',               'DownloadController::index',     ['as' => 'admin.downloads.index']);
        $routes->get('create',          'DownloadController::create',    ['as' => 'admin.downloads.create']);
        $routes->post('store',          'DownloadController::store',     ['as' => 'admin.downloads.store']);
        $routes->get('(:num)/edit',     'DownloadController::edit/$1',   ['as' => 'admin.downloads.edit']);
        $routes->post('(:num)/update',  'DownloadController::update/$1', ['as' => 'admin.downloads.update']);
        $routes->post('(:num)/delete',  'DownloadController::delete/$1', ['as' => 'admin.downloads.delete']);
        $routes->post('(:num)/toggle',  'DownloadController::toggle/$1', ['as' => 'admin.downloads.toggle']);
    });

    // Banners
    // (modul banners dihapus — beranda memakai modul Carousel `carousel_images`)

    // Galeri
    if (class_exists(\App\Controllers\Admin\GaleriController::class)) {
        $routes->get('galeri',                 'GaleriController::index',     ['as' => 'admin.galeri.index']);
        $routes->get('galeri/create',          'GaleriController::create',    ['as' => 'admin.galeri.create']);
        $routes->post('galeri',                'GaleriController::store',     ['as' => 'admin.galeri.store']);
        $routes->get('galeri/(:num)/edit',     'GaleriController::edit/$1',   ['as' => 'admin.galeri.edit']);
        $routes->post('galeri/(:num)/update',  'GaleriController::update/$1', ['as' => 'admin.galeri.update']);
        $routes->delete('galeri/(:num)',       'GaleriController::delete/$1', ['as' => 'admin.galeri.destroy']);
        $routes->post('galeri/(:num)/delete',  'GaleriController::delete/$1');
    }

    // Carousel
    $routes->get('carousel',                 'CarouselController::index',        ['as' => 'admin.carousel.index']);
    $routes->get('carousel/create',          'CarouselController::create',       ['as' => 'admin.carousel.create']);
    $routes->post('carousel/store',          'CarouselController::store',        ['as' => 'admin.carousel.store']);
    $routes->get('carousel/edit/(:num)',     'CarouselController::edit/$1',      ['as' => 'admin.carousel.edit']);
    $routes->post('carousel/update/(:num)',  'CarouselController::update/$1',    ['as' => 'admin.carousel.update']);
    $routes->post('carousel/toggle/(:num)',  'CarouselController::toggle/$1',    ['as' => 'admin.carousel.toggle']);
    $routes->post('carousel/delete/(:num)',  'CarouselController::delete/$1',    ['as' => 'admin.carousel.delete']);

    // Prestasi (Admin)
    $routes->get('prestasi',                 'PrestasiController::index',         ['as' => 'admin.prestasi.index']);
    $routes->post('prestasi/excel-link',     'PrestasiController::saveExcelLink', ['as' => 'admin.prestasi.excel_link']);
    $routes->get('prestasi/create',          'PrestasiController::create',        ['as' => 'admin.prestasi.create']);
    $routes->post('prestasi/store',          'PrestasiController::store',      ['as' => 'admin.prestasi.store']);
    $routes->get('prestasi/edit/(:num)',     'PrestasiController::edit/$1',    ['as' => 'admin.prestasi.edit']);
    $routes->post('prestasi/update/(:num)',  'PrestasiController::update/$1',  ['as' => 'admin.prestasi.update']);
    $routes->post('prestasi/delete/(:num)',  'PrestasiController::delete/$1',  ['as' => 'admin.prestasi.delete']);
    $routes->post('prestasi/toggle/(:num)',  'PrestasiController::toggle/$1',  ['as' => 'admin.prestasi.toggle']);

    // Notifikasi (Admin & Ormawa)
    $routes->get('notifikasi',              'NotificationController::index',       ['as' => 'admin.notifikasi.index']);
    $routes->get('notifikasi/poll',         'NotificationController::poll',        ['as' => 'admin.notifikasi.poll']);
    $routes->get('notifikasi/(:num)/open',  'NotificationController::open/$1',     ['as' => 'admin.notifikasi.open']);
    $routes->post('notifikasi/(:num)/read', 'NotificationController::markRead/$1', ['as' => 'admin.notifikasi.read']);
    $routes->post('notifikasi/read-all',    'NotificationController::markAllRead', ['as' => 'admin.notifikasi.read_all']);

    // Sertifikat, Proposal & LPJ Proker (Ormawa & Admin)
    $routes->get('sertifikat',                        'SertifikatController::index',                 ['as' => 'admin.sertifikat.index']);
    $routes->get('sertifikat/create',                 'SertifikatController::create',                ['as' => 'admin.sertifikat.create']);
    $routes->post('sertifikat/store',                 'SertifikatController::store',                 ['as' => 'admin.sertifikat.store']);
    $routes->get('sertifikat/template-excel',         'SertifikatController::downloadTemplateExcel', ['as' => 'admin.sertifikat.template']);
    $routes->get('sertifikat/settings',               'SertifikatController::settings',              ['as' => 'admin.sertifikat.settings']);
    $routes->post('sertifikat/settings',              'SertifikatController::saveSettings');
    $routes->get('sertifikat/(:num)',                 'SertifikatController::show/$1',                ['as' => 'admin.sertifikat.show']);
    $routes->post('sertifikat/(:num)/approve',        'SertifikatController::approveLpj/$1');
    $routes->post('sertifikat/(:num)/revision',       'SertifikatController::requestRevision/$1');
    $routes->post('sertifikat/(:num)/reply',          'SertifikatController::replyRevision/$1');
    $routes->post('sertifikat/(:num)/upload-excel',   'SertifikatController::uploadExcel/$1');
    $routes->post('sertifikat/(:num)/generate',       'SertifikatController::generate/$1');
    $routes->post('sertifikat/(:num)/gdrive',         'SertifikatController::saveGdriveCertificate/$1');
    $routes->post('sertifikat/(:num)/purge-db',       'SertifikatController::purgeDb/$1');
    $routes->get('sertifikat/(:num)/download/(:num)', 'SertifikatController::downloadOne/$1/$2');
    $routes->get('sertifikat/(:num)/download-all',    'SertifikatController::downloadAllPdf/$1');
    $routes->get('sertifikat/(:num)/download-zip',    'SertifikatController::downloadZip/$1');
    $routes->get('sertifikat/(:num)/file/(:segment)', 'SertifikatController::downloadAttachment/$1/$2');

    /*
    |--------------------------------------------------------------------------
    | 👤 MANAJEMEN USER / AKUN (Admin)
    |--------------------------------------------------------------------------
    */
    $routes->group('users', ['filter' => 'adminonly'], static function (RouteCollection $routes) {
        $routes->get('/',               'UserController::index',      ['as' => 'admin.users.index']);
        $routes->get('create',          'UserController::create',     ['as' => 'admin.users.create']);
        $routes->post('store',          'UserController::store',      ['as' => 'admin.users.store']);
        $routes->get('(:num)/edit',     'UserController::edit/$1',    ['as' => 'admin.users.edit']);
        $routes->post('(:num)/update',  'UserController::update/$1',  ['as' => 'admin.users.update']);
        $routes->post('(:num)/delete',  'UserController::delete/$1',  ['as' => 'admin.users.delete']);
    });
});

/*
|--------------------------------------------------------------------------
| 📦 System & Environment routes
|--------------------------------------------------------------------------
*/
if (is_file(SYSTEMPATH . 'Config/Routes.php')) {
    require SYSTEMPATH . 'Config/Routes.php';
}
if (is_file(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}
