<?php

namespace App\Support;

use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;
use PDOException;

class DatabaseFallback
{
    public static function isOffline(): bool
    {
        return app()->bound('db.offline') && app('db.offline') === true;
    }

    public static function markOffline(): void
    {
        if (!self::isOffline()) {
            app()->instance('db.offline', true);
            View::share('dbOffline', true);
        }
    }

    public static function isConnectionException(\Throwable $e): bool
    {
        for ($cur = $e; $cur !== null; $cur = $cur->getPrevious()) {
            if ($cur instanceof PDOException || $cur instanceof QueryException) {
                $msg = strtolower($cur->getMessage());
                $code = (string) $cur->getCode();

                if (
                    str_starts_with($code, '08') ||
                    $code === '7' ||
                    str_contains($msg, 'connection') ||
                    str_contains($msg, 'timed out') ||
                    str_contains($msg, 'could not connect') ||
                    str_contains($msg, 'refused') ||
                    str_contains($msg, 'server closed') ||
                    str_contains($msg, 'no such host') ||
                    str_contains($msg, 'name or service not known')
                ) {
                    return true;
                }
            }
        }

        return false;
    }

    public static function run(callable $callback, mixed $default = null): mixed
    {
        if (self::isOffline()) {
            return $default;
        }

        try {
            return $callback();
        } catch (\Throwable $e) {
            if (self::isConnectionException($e)) {
                self::markOffline();
                Log::warning('Database offline fallback triggered: ' . $e->getMessage());
                return $default;
            }

            throw $e;
        }
    }

    public static function emptyDatatable(Request $request): JsonResponse
    {
        return response()->json([
            'draw'            => (int) $request->input('draw', 0),
            'recordsTotal'    => 0,
            'recordsFiltered' => 0,
            'data'            => [],
            'db_offline'      => true,
        ]);
    }
}
