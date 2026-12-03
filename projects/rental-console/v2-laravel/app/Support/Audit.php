<?php
// Small audit helper; records changes without storing passwords or identity data.
namespace App\Support;

use Illuminate\Support\Facades\DB;

class Audit
{
    public static function record(string $action, string $entity, ?int $id, array $details = []): void
    {
        DB::table('audit_logs')->insert([
            'user_id' => auth()->id(),
            'action' => $action,
            'entity_type' => $entity,
            'entity_id' => $id,
            'ip_address' => request()->ip(),
            'details' => json_encode($details, JSON_UNESCAPED_UNICODE),
            'created_at' => now(),
        ]);
    }
}
