<?php
namespace App\Models;
use CodeIgniter\Model;

class SettingModel extends Model
{
    protected $table = 'settings';
    protected $allowedFields = ['key','value'];
    protected $useTimestamps = true;

    /**
     * Ambil nilai setting dan decode JSON.
     * Mendukung nilai array maupun skalar (string, int, bool) karena
     * sebagian setting disimpan sebagai skalar (mis. site_name, maintenance_mode).
     */
    public function getJson($key, $default = [])
    {
        $row = $this->where('key', $key)->first();
        if (!$row) return $default;

        $raw = (string) ($row['value'] ?? '');

        // Nilai lama yang bukan JSON valid -> kembalikan apa adanya (string polos).
        $data = json_decode($raw, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return $raw !== '' ? $raw : $default;
        }

        return $data;
    }

    /**
     * Simpan setting sebagai JSON.
     * Menerima array maupun skalar (string/int/bool) agar bisa dipakai untuk
     * pengaturan sederhana seperti site_name.
     *
     * @param mixed $value
     */
    public function setJson($key, $value): bool
    {
        $row = $this->where('key', $key)->first();
        $payload = [
            'key'   => $key,
            'value' => json_encode($value, JSON_UNESCAPED_UNICODE),
        ];

        if ($row) {
            return (bool) $this->update($row['id'], $payload);
        }

        return (bool) $this->insert($payload);
    }
}
