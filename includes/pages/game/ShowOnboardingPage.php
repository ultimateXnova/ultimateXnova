<?php

/**
 *  ultimateXnova
 *
 * First visit: the choices of a new player (see Onboarding), and the end of the tour.
 *
 * @package ultimateXnova
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

class ShowOnboardingPage extends AbstractGamePage
{
    public static int $require_module = 0;

    public function __construct()
    {
        parent::__construct();
        if (!AJAX_REQUEST)
        {
            $this->setWindow('onboard');
        }
    }

    public function show(): void
    {
        global $USER, $LNG;

        if (Onboarding::state($USER) !== Onboarding::CHOOSE)
        {
            $this->redirectTo('game.php?page=overview');
        }
        $universes = Onboarding::universes($USER);
        $designs = Onboarding::designs($USER);
        $colors = $universes !== [] ? in_array(true, array_column($universes, 'own'), true) : Onboarding::colorAllowed((int) $USER['universe']);
        $steps = array_keys(array_filter(['uni' => $universes !== [], 'design' => $designs !== [], 'color' => $colors]));
        if ($steps === [])
        {
            Onboarding::claim((int) $USER['id']);
            $this->redirectTo('game.php?page=overview');
        }

        $this->assign([
            'ob_steps'     => $steps,
            'ob_universes' => $universes,
            'ob_designs'   => $designs,
            'ob_alt_on'    => in_array(true, array_column($designs, 'on'), true),
            'ob_presets'   => array_map(static fn ($key) => $LNG[$key], ThemeColor::PRESETS),
            'ob_uni_color' => ThemeColor::resolve((int) $USER['universe']),
            'ob_own'       => ThemeColor::normalize((string) $USER['theme_color']),
            'ob_user'      => (string) $USER['username'],
        ]);
        $this->display('page.onboarding.default.tpl');
    }

    public function choose(): void
    {
        global $USER;

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Onboarding::claim((int) $USER['id']))
        {
            HTTP::redirectTo('game.php?page=overview');
        }
        $universe = (int) $USER['universe'];
        $wish = (int) ($_POST['uni'] ?? 0); // not HTTP::_GP: the cookie of the start page would win
        try
        {
            if ($wish > 0 && $wish !== $universe && Onboarding::move($USER, $wish))
            {
                $universe = $wish;
            }
        }
        catch (Throwable $e)
        {
            reportError($e, 'onboarding', true);
        }
        Modules::fire('onboarding.design', $USER, (string) ($_POST['design'] ?? ''));
        if (Onboarding::colorAllowed($universe))
        {
            $color = ThemeColor::normalize((string) ($_POST[($_POST['color'] ?? '') === 'own' ? 'color_own' : 'color'] ?? ''));
            Database::get()->update('UPDATE %%USERS%% SET theme_color = :c WHERE id = :id;', [':c' => $color, ':id' => (int) $USER['id']]);
            Accounts::share((int) $USER['id']);
        }
        // no save of the old planet here: it is gone after a move
        HTTP::redirectTo('game.php?page=overview');
    }

    /** The tour is over or was skipped */
    public function done(): void
    {
        global $USER;

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && Onboarding::state($USER) === Onboarding::TOUR)
        {
            Onboarding::set((int) $USER['id'], Onboarding::DONE);
        }
        $this->sendJSON(['ok' => true]);
    }

    /** A new area was shown (tour.js) */
    public function area(): void
    {
        global $USER;

        if ($_SERVER['REQUEST_METHOD'] === 'POST')
        {
            Onboarding::areaSeen($USER, (string) ($_POST['key'] ?? ''));
        }
        $this->sendJSON(['ok' => true]);
    }

    /** From the settings: show the tour again */
    public function again(): void
    {
        global $USER;

        if (Onboarding::state($USER) === Onboarding::DONE)
        {
            Onboarding::again($USER);
        }
        $this->redirectTo('game.php?page=overview');
    }
}
