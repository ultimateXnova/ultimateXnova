# Premium modules

Premium modules are not part of the public repository. Each one is a folder here:

    premium/<name>/module.php   returns ['id' => <module id>, 'name' => '...', 'version' => '1.0', 'boot' => 'boot.php']
    premium/<name>/boot.php     included on every request; registers what the module adds

The module then shows up in the admin centre under Spielkonfiguration → Module and can be
switched on per universe. Everything in this folder except this file is ignored by git.

`build.cost_hint` is an HTML hook with arguments `($costs, $user, $planet)`.
Buildings, research and shipyard/defence call it when resources are missing.
`$costs` is the resource ID to price map for the next level or one unit.
