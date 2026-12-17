<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\NotificationService;

class NotificationController extends BaseController
{
    private function currentUser(): array
    {
        return (array) (session('user') ?? []);
    }

    public function index()
    {
        $user       = $this->currentUser();
        $filter     = trim((string) ($this->request->getGet('filter') ?? ''));
        $unreadOnly = ($filter === 'unread');

        $items       = NotificationService::getForUser($user, 100, $unreadOnly);
        $unreadCount = NotificationService::unreadCount($user);

        return view('admin/notifikasi/index', [
            'title'       => 'Notifikasi',
            'pageTitle'   => 'Pusat Notifikasi',
            'activeNav'   => 'notifikasi',
            'items'       => $items,
            'unreadCount' => $unreadCount,
            'filter'      => $filter,
        ]);
    }

    public function poll()
    {
        $user  = $this->currentUser();
        $items = NotificationService::getForUser($user, 8);
        $count = NotificationService::unreadCount($user);

        $formatted = array_map(static function (array $n): array {
            $ts = ! empty($n['created_at']) ? strtotime((string) $n['created_at']) : false;
            return [
                'id'         => (int) $n['id'],
                'type'       => (string) ($n['type'] ?? ''),
                'title'      => (string) ($n['title'] ?? ''),
                'message'    => (string) ($n['message'] ?? ''),
                'open_url'   => base_url('admin/notifikasi/' . (int) $n['id'] . '/open'),
                'is_read'    => (int) ($n['is_read'] ?? 0) === 1,
                'time_label' => $ts ? date('d M H:i', $ts) : '',
            ];
        }, $items);

        return $this->response->setJSON([
            'unreadCount' => $count,
            'items'       => $formatted,
        ]);
    }

    public function open(int $id)
    {
        $user = $this->currentUser();
        $row  = NotificationService::findForUser($id, $user);

        if (! $row) {
            return redirect()->to(base_url('admin/notifikasi'))->with('error', 'Notifikasi tidak ditemukan.');
        }

        NotificationService::markAsRead($id, $user);

        $link = trim((string) ($row['link'] ?? ''));
        if ($link !== '') {
            $target = str_starts_with($link, 'http://') || str_starts_with($link, 'https://')
                ? $link
                : base_url(ltrim($link, '/'));
            return redirect()->to($target);
        }

        return redirect()->to(base_url('admin/notifikasi'));
    }

    public function markRead(int $id)
    {
        NotificationService::markAsRead($id, $this->currentUser());
        return redirect()->back()->with('success', 'Notifikasi ditandai sudah dibaca.');
    }

    public function markAllRead()
    {
        NotificationService::markAllRead($this->currentUser());
        return redirect()->back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }
}
