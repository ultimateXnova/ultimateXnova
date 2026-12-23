<?php

/**
 *  ultimateXnova
 *
 * Shown as long as the key file of the setup is missing.
 *
 * @package ultimateXnova
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

class ShowLockedPage extends AbstractInstallPage
{
    public function show(): void
    {
        $this->display('locked.tpl', ['key_file' => self::KEY_FILE, 'installed' => $this->config() !== null, 'other' => false]);
    }
}
