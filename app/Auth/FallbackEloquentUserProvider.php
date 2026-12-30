<?php

namespace App\Auth;

use App\Support\DatabaseFallback;
use Illuminate\Auth\EloquentUserProvider;

class FallbackEloquentUserProvider extends EloquentUserProvider
{
    public function retrieveById($identifier)
    {
        if ($identifier === null || $identifier === '') {
            return null;
        }

        if (DatabaseFallback::isOffline()) {
            return $this->restoreFromSession($identifier);
        }

        try {
            $user = parent::retrieveById($identifier);

            if ($user !== null && app()->bound('session')) {
                $current = session('_auth_user_snapshot');
                if (!is_array($current) || (string) ($current['id'] ?? '') !== (string) $user->getAuthIdentifier()) {
                    session([
                        '_auth_user_snapshot' => [
                            'id'    => $user->getAuthIdentifier(),
                            'name'  => $user->name ?? 'User',
                            'email' => $user->email ?? null,
                        ],
                    ]);
                }
            }

            return $user;
        } catch (\Throwable $e) {
            if (DatabaseFallback::isConnectionException($e)) {
                DatabaseFallback::markOffline();
                return $this->restoreFromSession($identifier);
            }

            throw $e;
        }
    }

    protected function restoreFromSession(mixed $identifier)
    {
        if (!app()->bound('session')) {
            return null;
        }

        $snapshot = session('_auth_user_snapshot');
        if (!is_array($snapshot) || (string) ($snapshot['id'] ?? '') !== (string) $identifier) {
            return null;
        }

        $model = $this->createModel();
        $model->forceFill([
            $model->getAuthIdentifierName() => $snapshot['id'],
            'name'                          => $snapshot['name'] ?? 'User',
            'email'                         => $snapshot['email'] ?? null,
        ]);
        $model->exists = true;

        return $model;
    }
}
