<?php
$u = \App\Models\User::first();
if ($u) {
    dump($u->roles->pluck('name'));
    dump($u->datos_actualizados);
}
