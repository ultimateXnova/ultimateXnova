<?php

/**
 *  ultimateXnova
 *
 * First page of the setup: language, then installation or update.
 *
 * @package ultimateXnova
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

class ShowDefaultPage extends AbstractInstallPage
{
    public function show(): void
    {
        if ($this->state() === 'ready')
        {
            $this->go('?page=upgrade');
        }
        $this->display('start.tpl', [], 'start');
    }
}
