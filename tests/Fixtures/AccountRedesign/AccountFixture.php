<?php

namespace Tests\Fixtures\AccountRedesign;

use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;

/** Datos públicos ficticios de presentación; sin credenciales ni sesiones persistidas. */
final class AccountFixture
{
    public const STATES = ['list', 'empty', 'errors', 'status', 'long', 'many', 'other', 'unavailable'];

    public static function make(string $state = 'list'): array
    {
        $identity = (object) ['name' => 'Ana Carmona', 'username' => 'ana.fixture', 'roles' => ['cashier', 'supervisor']];
        $sessions = [];
        foreach (['active', 'expired', 'revoked'] as $index => $status) {
            $sessions[] = ['id' => '01ARZ3NDEKTSV4RRFFQ69G5FA'.($index + 1), 'channel' => $index === 0 ? 'web' : 'api', 'client_name' => $index === 0 ? null : 'Dispositivo de prueba',
                'created_at' => '2026-12-09T16:17:25.053000Z', 'last_activity_at' => '2026-12-09T16:18:12.000001Z', 'expires_at' => '2026-12-09T20:18:12.999999Z', 'state' => $status];
        }
        $errors = new ViewErrorBag;
        if ($state === 'errors') {
            $errors->put('default', new MessageBag(['current_password' => 'No fue posible verificar las credenciales.', 'pin' => 'El PIN debe contener de 4 a 6 dígitos.', 'userId' => 'El identificador requiere revisión. <script>bad()</script>']));
        }
        if ($state === 'empty') {
            $sessions = [];
        }
        if ($state === 'long') {
            $identity->name = 'María del Carmen Apellidos de prueba <img src=x onerror=bad()>';
            $identity->username = str_repeat('usuario_', 7);
            $identity->roles = ['cashier', 'supervisor', 'audit_viewer', 'nombre_de_rol_extenso_de_prueba'];
            $sessions[0]['client_name'] = str_repeat('Dispositivo autorizado de prueba ', 6).'<script>bad()</script>';
        }
        if ($state === 'many') {
            for ($index = 3; $index < 50; $index++) {
                $row = $sessions[$index % 3];
                $row['id'] = str_pad((string) $index, 26, '0', STR_PAD_LEFT);
                $sessions[] = $row;
            }
        }
        if ($state === 'other') {
            $identity->name = 'Luis Pérez · usuario consultado';
            $identity->roles = ['waiter'];
        }
        if ($state === 'unavailable') {
            $identity = null;
            $sessions = [];
        }

        return ['identity' => $identity, 'sessions' => $sessions, 'status' => $state === 'status' ? 'Acceso revocado.' : '', 'errors' => $errors];
    }
}
