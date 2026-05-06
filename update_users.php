<?php
\App\Models\User::query()->where('created_at', '<', now()->subMinutes(60))->update(['datos_actualizados' => true]);
