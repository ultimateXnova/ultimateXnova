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
        $steps = array_keys(array_filter(['name' => true, 'uni' => $universes !== [], 'design' => $designs !== [] || $colors, 'save' => Accounts::isGuest($USER)]));

        $this->assign([
            'ob_steps'     => $steps,
            'ob_universes' => $universes,
            'ob_designs'   => $designs,
            'ob_colors_on' => $colors,
            'ob_alt_on'    => in_array(true, array_column($designs, 'on'), true),
            'ob_presets'   => array_map(static fn ($key) => $LNG[$key], ThemeColor::PRESETS),
            'ob_uni_color' => ThemeColor::resolve((int) $USER['universe']),
            'ob_own'       => ThemeColor::normalize((string) $USER['theme_color']),
            'ob_user'      => (string) $USER['username'],
            'ob_must_save' => !isModuleAvailable(MODULE_GUEST, (int) $USER['universe']),
            'ob_extra'     => Accounts::isGuest($USER) ? Modules::html('register.fields') : '',
            'ob_pw_hint'   => $this->passwordHint(),
        ]);
        $this->display('page.onboarding.default.tpl');
    }

    private function passwordHint(): string
    {
        require_once 'includes/classes/SecureLogin.php';

        return SecureLogin::passwordHint();
    }

    /** '' = the name is fine, otherwise a language key */
    private function nameProblem(string $name): string
    {
        global $USER;
        if (mb_strlen($name) < 3 || mb_strlen($name) > 25 || !PlayerUtil::isNameValid($name))
        {
            return 'ob_name_bad';
        }
        if (!NameGuard::allows($name))
        {
            return 'name_not_allowed';
        }

        return Accounts::nameTaken($name, Accounts::ofUser($USER), (int) $USER['id']) ? 'ob_name_taken' : '';
    }

    /** What the player typed, as text (not HTTP::_GP: that one turns characters into HTML) */
    private static function typed(string $field): string
    {
        return is_string($_POST[$field] ?? null) ? trim($_POST[$field]) : '';
    }

    /** Asked by onboarding.js before a step is left: [field => text] of what is wrong */
    public function check(): void
    {
        global $USER, $LNG;

        $bad = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && Onboarding::state($USER) === Onboarding::CHOOSE)
        {
            $bad = isset($_POST['username']) ? array_filter(['username' => $this->nameProblem(self::typed('username'))])
                : Accounts::secureProblems($USER, self::typed('email'), (string) ($_POST['password'] ?? ''));
        }
        $this->sendJSON(array_map(static fn (string $key): string => $LNG[$key], $bad));
    }

    public function choose(): void
    {
        global $USER;

        $guest = Accounts::isGuest($USER);
        $save = $guest && (self::typed('email') !== '' || !isModuleAvailable(MODULE_GUEST, (int) $USER['universe']));
        if ($save && $_SERVER['REQUEST_METHOD'] === 'POST' && Accounts::secureProblems($USER, self::typed('email'), (string) ($_POST['password'] ?? '')) !== [])
        {
            HTTP::redirectTo('game.php?page=onboarding');
        }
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
        $name = self::typed('username');
        if ($name !== (string) $USER['username'] && $this->nameProblem($name) === '')
        {
            Accounts::rename($USER, $name);
            $USER['username'] = $name;
        }
        if ($save)
        {
            Accounts::secure($USER, self::typed('email'), (string) $_POST['password']);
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
            if (!empty($_POST['skip']))
            {
                Onboarding::mute($USER);
            }
        }
        $this->sendJSON(['ok' => true]);
    }

    /** The reward of a first step */
    public function step(): void
    {
        global $USER, $PLANET;

        if ($_SERVER['REQUEST_METHOD'] === 'POST')
        {
            FirstSteps::take($USER, $PLANET);
        }
        $from = (string) ($_POST['from'] ?? '');
        $this->redirectTo('game.php?page='.(in_array($from, ['buildings', 'research', 'shipyard'], true) ? $from : 'overview'));
    }

    /** A new area was shown (tour.js) */
    public function area(): void
    {
        global $USER;

        if ($_SERVER['REQUEST_METHOD'] === 'POST')
        {
            empty($_POST['off']) ? Onboarding::areaSeen($USER, (string) ($_POST['key'] ?? '')) : Onboarding::mute($USER);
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
