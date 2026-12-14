<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Schema;

class AuditLogger
{
    public function logModelEvent(Model $model, string $event): void
    {
        // Config checks
        $excludeModels = config('audit.exclude_models', []);
        foreach ($excludeModels as $excluded) {
            if ($model instanceof $excluded) {
                return;
            }
        }
        $table = $model->getTable();
        if (in_array($table, config('audit.exclude_tables', []), true)) {
            return;
        }
        if (config('audit.skip_console', false) && app()->runningInConsole()) {
            return;
        }

        // Build properties
        $userId = optional(Auth::user())->id;
        $ip = Request::ip();
        $ua = Request::header('User-Agent');
        $route = optional(Request::route())->getName() ?? Request::path();
        $url = Request::fullUrl();

        $properties = [
            'table' => $table,
            'attributes' => [],
            'changes' => [],
            'route' => $route,
            'url' => $url,
            'ip' => $ip,
            'user_agent' => $ua,
            'method' => Request::method(),
        ];

        $excludeAttrs = (array) config('audit.exclude_attributes', []);
        $excludeTimestamps = (bool) config('audit.exclude_timestamps', true);

        if ($event === 'created') {
            $attrs = $model->getAttributes();
            $properties['attributes'] = $this->sanitizeAttributes($attrs, $excludeAttrs, $excludeTimestamps);
        } elseif ($event === 'updated') {
            $changes = $model->getChanges();
            $original = $model->getOriginal();
            $filtered = [];
            foreach ($changes as $key => $newVal) {
                if ($excludeTimestamps && in_array($key, ['updated_at', 'created_at', 'deleted_at'], true)) { continue; }
                if (in_array($key, $excludeAttrs, true)) { continue; }
                $filtered[$key] = [
                    'old' => Arr::get($original, $key),
                    'new' => $newVal,
                ];
            }
            if (empty($filtered)) {
                return; // no meaningful changes
            }
            $properties['changes'] = $filtered;
        } elseif ($event === 'deleted') {
            $attrs = $model->getAttributes();
            $properties['attributes'] = $this->sanitizeAttributes($attrs, $excludeAttrs, $excludeTimestamps);
        } elseif ($event === 'restored') {
            $attrs = $model->getAttributes();
            $properties['attributes'] = $this->sanitizeAttributes($attrs, $excludeAttrs, $excludeTimestamps);
        }

        // Create audit record
        $audit = new AuditLog();
        $audit->description = $event;
        $audit->subject_id = method_exists($model, 'getKey') ? $model->getKey() : null;
        $audit->subject_type = get_class($model);
        $audit->user_id = $userId;
        $audit->properties = $properties;
        $audit->host = $ip;
        $audit->save();
    }

    private function sanitizeAttributes(array $attrs, array $excludeAttrs, bool $excludeTimestamps): array
    {
        if ($excludeTimestamps) {
            unset($attrs['created_at'], $attrs['updated_at'], $attrs['deleted_at']);
        }
        foreach ($excludeAttrs as $key) {
            if (array_key_exists($key, $attrs)) {
                $attrs[$key] = '[hidden]';
            }
        }
        return $attrs;
    }
}
