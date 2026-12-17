<?php

namespace App\Libraries;

use App\Models\NotificationModel;
use Config\Database;

class NotificationService
{
    private static bool $schemaReady = false;

    public static function ensureSchema(): void
    {
        if (self::$schemaReady) {
            return;
        }

        $db = Database::connect();
        $db->query(
            'CREATE TABLE IF NOT EXISTS `notifications` ('
            . '`id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,'
            . '`recipient_role` VARCHAR(30) NULL,'
            . '`organization_id` INT(11) UNSIGNED NULL,'
            . '`recipient_user_id` INT(11) UNSIGNED NULL,'
            . '`type` VARCHAR(50) NOT NULL,'
            . '`title` VARCHAR(180) NOT NULL,'
            . '`message` TEXT NOT NULL,'
            . '`link` VARCHAR(255) NULL,'
            . '`is_read` TINYINT(1) NOT NULL DEFAULT 0,'
            . '`read_at` DATETIME NULL,'
            . '`created_at` DATETIME NULL,'
            . 'PRIMARY KEY (`id`),'
            . 'KEY `idx_notif_role_read` (`recipient_role`, `is_read`),'
            . 'KEY `idx_notif_org_read` (`organization_id`, `is_read`),'
            . 'KEY `idx_notif_user_read` (`recipient_user_id`, `is_read`)'
            . ') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci'
        );

        self::$schemaReady = true;
    }

    public static function notifyAdmins(string $type, string $title, string $message, ?string $link = null): void
    {
        try {
            self::ensureSchema();
            (new NotificationModel())->insert([
                'recipient_role'    => 'admin',
                'organization_id'   => null,
                'recipient_user_id' => null,
                'type'              => $type,
                'title'             => mb_substr($title, 0, 180),
                'message'           => $message,
                'link'              => $link,
                'is_read'           => 0,
                'created_at'        => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'notifyAdmins failed: ' . $e->getMessage());
        }
    }

    public static function notifyOrmawa(int $organizationId, string $type, string $title, string $message, ?string $link = null): void
    {
        if ($organizationId <= 0) {
            return;
        }
        try {
            self::ensureSchema();
            (new NotificationModel())->insert([
                'recipient_role'    => 'mahasiswa',
                'organization_id'   => $organizationId,
                'recipient_user_id' => null,
                'type'              => $type,
                'title'             => mb_substr($title, 0, 180),
                'message'           => $message,
                'link'              => $link,
                'is_read'           => 0,
                'created_at'        => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'notifyOrmawa failed: ' . $e->getMessage());
        }
    }

    private static function applyUserScope(NotificationModel $model, array $user): ?NotificationModel
    {
        $role   = (string) ($user['role'] ?? '');
        $userId = (int) ($user['id'] ?? 0);
        $orgId  = (int) ($user['organization_id'] ?? 0);

        if ($role === 'mahasiswa') {
            if ($orgId <= 0 && $userId <= 0) {
                return null;
            }
            $model->where('recipient_role', 'mahasiswa');
            $model->groupStart();
            if ($orgId > 0) {
                $model->where('organization_id', $orgId);
            }
            if ($userId > 0) {
                if ($orgId > 0) {
                    $model->orWhere('recipient_user_id', $userId);
                } else {
                    $model->where('recipient_user_id', $userId);
                }
            }
            $model->groupEnd();
            return $model;
        }

        if (in_array($role, ['admin', 'wadir'], true)) {
            $model->where('recipient_role', 'admin');
            return $model;
        }

        return null;
    }

    public static function getForUser(array $user, int $limit = 15, bool $unreadOnly = false): array
    {
        try {
            self::ensureSchema();
            $model = new NotificationModel();
            if (self::applyUserScope($model, $user) === null) {
                return [];
            }
            if ($unreadOnly) {
                $model->where('is_read', 0);
            }

            return $model
                ->orderBy('is_read', 'ASC')
                ->orderBy('id', 'DESC')
                ->findAll($limit);
        } catch (\Throwable $e) {
            return [];
        }
    }

    public static function unreadCount(array $user): int
    {
        try {
            self::ensureSchema();
            $model = new NotificationModel();
            if (self::applyUserScope($model, $user) === null) {
                return 0;
            }

            return (int) $model->where('is_read', 0)->countAllResults();
        } catch (\Throwable $e) {
            return 0;
        }
    }

    public static function findForUser(int $id, array $user): ?array
    {
        try {
            self::ensureSchema();
            $model = new NotificationModel();
            if (self::applyUserScope($model, $user) === null) {
                return null;
            }

            return $model->where('id', $id)->first();
        } catch (\Throwable $e) {
            return null;
        }
    }

    public static function markAsRead(int $id, array $user): bool
    {
        $row = self::findForUser($id, $user);
        if (! $row) {
            return false;
        }

        if ((int) ($row['is_read'] ?? 0) === 1) {
            return true;
        }

        return (new NotificationModel())->update($id, [
            'is_read' => 1,
            'read_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public static function markAllRead(array $user): void
    {
        try {
            self::ensureSchema();
            $model = new NotificationModel();
            if (self::applyUserScope($model, $user) === null) {
                return;
            }

            $model->where('is_read', 0)->set([
                'is_read' => 1,
                'read_at' => date('Y-m-d H:i:s'),
            ])->update();
        } catch (\Throwable $e) {
            log_message('error', 'markAllRead failed: ' . $e->getMessage());
        }
    }
}
