<?php

require_once __DIR__.'/BuildEta.php';

Modules::on('build.cost_hint', [BuildEta::class, 'hint']);

Modules::addPage('adm', 'ShowBuildetaPage', __DIR__.'/ShowBuildetaPage.php');
Modules::on('admin.nav', static function (): array {
    return ['adm_grp_uni' => [[Modules::say('Bauprognose'), 'bi-hourglass-split', ['page' => 'buildeta'],
        (int) $GLOBALS['USER']['authlevel'] === AUTH_ADM]]];
});
