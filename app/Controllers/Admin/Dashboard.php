<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PostModel;
use App\Models\CategoryModel;
use App\Models\OrganizationModel;
use CodeIgniter\I18n\Time;

class Dashboard extends BaseController
{
    public function index()
    {
        $postModel = new PostModel();
        $catModel  = new CategoryModel();
        $db        = db_connect();

        $user     = session('user');
        $isOrmawa = ($user['role'] ?? '') === 'mahasiswa';
        $myUserId = (int) ($user['id'] ?? 0);
        $myOrgId  = (int) ($user['organization_id'] ?? 0);

        $org = null;
        if ($isOrmawa && $myOrgId > 0) {
            $org = (new OrganizationModel())->find($myOrgId);
        }

        if ($isOrmawa) {
            $postCount = $postModel->where('user_id', $myUserId)->countAllResults();
            $viewsSum  = $db->table('posts')->where('user_id', $myUserId)->selectSum('views')->get()->getRow('views');

            $publishedCount = $db->table('posts')
                ->where('user_id', $myUserId)
                ->where('is_published', 1)
                ->where('deleted_at IS NULL', null, false)
                ->countAllResults();

            $draftCount = $db->table('posts')
                ->where('user_id', $myUserId)
                ->where('is_published', 0)
                ->where('deleted_at IS NULL', null, false)
                ->countAllResults();

            $stats = [
                'totalPosts' => $postCount,
                'totalViews' => (int) ($viewsSum ?? 0),
                'published'  => $publishedCount,
                'draft'      => $draftCount,
            ];

            $latestPosts = $db->table('posts')
                ->select('posts.id, posts.title, posts.is_published, posts.published_at, categories.name as category_name')
                ->join('categories', 'categories.id = posts.category_id', 'left')
                ->where('posts.user_id', $myUserId)
                ->where('posts.deleted_at IS NULL', null, false)
                ->orderBy('posts.created_at', 'DESC')
                ->limit(6)
                ->get()
                ->getResultArray();

            $chartData = $this->getMonthlyChartData($db, $myUserId);

            return view('admin/dashboard', compact('stats', 'latestPosts', 'chartData', 'isOrmawa', 'org'));
        }

        // ─── Statistik dasar Admin & Wadir ────────────────────────
        $postCount = $postModel->countAllResults();
        $catCount  = $catModel->countAllResults();

        $viewsSum = $db->table('posts')
            ->selectSum('views')
            ->get()->getRow('views');

        $publishedCount = $db->table('posts')
            ->where('is_published', 1)
            ->where('deleted_at IS NULL', null, false)
            ->where('published_at <=', Time::now()->toDateTimeString())
            ->countAllResults();

        $scheduledCount = $db->table('posts')
            ->where('is_published', 1)
            ->where('deleted_at IS NULL', null, false)
            ->where('published_at >', Time::now()->toDateTimeString())
            ->countAllResults();

        $stats = [
            'totalPosts'      => $postCount,
            'totalCategories' => $catCount,
            'totalViews'      => (int) ($viewsSum ?? 0),
            'published'       => $publishedCount,
            'scheduled'       => $scheduledCount,
        ];

        // ─── 5 artikel terbaru ──────────────────────────────────
        $latestPosts = $db->table('posts')
            ->select('posts.id, posts.title, posts.is_published, posts.published_at, categories.name as category_name')
            ->join('categories', 'categories.id = posts.category_id', 'left')
            ->where('posts.deleted_at IS NULL', null, false)
            ->orderBy('posts.created_at', 'DESC')
            ->limit(5)
            ->get()
            ->getResultArray();

        // ─── Chart: tren artikel per bulan (12 bulan terakhir) ──
        $chartData = $this->getMonthlyChartData($db);

        return view('admin/dashboard', compact('stats', 'latestPosts', 'chartData', 'isOrmawa', 'org'));
    }

    /**
     * Ambil data artikel per bulan untuk 12 bulan terakhir.
     */
    private function getMonthlyChartData($db, ?int $userId = null): array
    {
        $labels = [];
        $values = [];

        $months = [];
        for ($i = 11; $i >= 0; $i--) {
            $dt       = Time::now('Asia/Jakarta')->subMonths($i);
            $months[] = [
                'year'  => (int) $dt->format('Y'),
                'month' => (int) $dt->format('n'),
                'label' => $dt->toLocalizedString('MMM yyyy'),
            ];
        }

        try {
            $sql = "
                SELECT
                    YEAR(published_at)  AS yr,
                    MONTH(published_at) AS mo,
                    COUNT(*)            AS total
                FROM posts
                WHERE is_published = 1
                  AND deleted_at IS NULL
                  AND published_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
            ";
            if ($userId !== null) {
                $sql .= " AND user_id = " . (int)$userId;
            }
            $sql .= " GROUP BY YEAR(published_at), MONTH(published_at)";

            $rows = $db->query($sql)->getResultArray();

            $indexed = [];
            foreach ($rows as $r) {
                $indexed[$r['yr'] . '-' . $r['mo']] = (int) $r['total'];
            }
        } catch (\Throwable $e) {
            $indexed = [];
        }

        foreach ($months as $m) {
            $key      = $m['year'] . '-' . $m['month'];
            $labels[] = $m['label'];
            $values[] = $indexed[$key] ?? 0;
        }

        return compact('labels', 'values');
    }
}
