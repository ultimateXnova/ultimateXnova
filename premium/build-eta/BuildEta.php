<?php

final class BuildEta
{
    public const MAX_MINUTES = 2147483647;
    private static ?array $settings = null;

    public static function settings(): array
    {
        if (self::$settings === null)
        {
            try
            {
                // A missing optional module table must not reset the core setup state.
                $row = Database::get()->getHandle()->query(
                    'SELECT show_from, long_from FROM `'.DB_PREFIX.'build_eta_settings` WHERE id = 1'
                )->fetch(PDO::FETCH_ASSOC);
            }
            catch (PDOException $e)
            {
                if ($e->getCode() !== '42S02')
                {
                    throw $e;
                }
                $row = false;
            }
            self::$settings = ['show_from' => (int) ($row['show_from'] ?? 0), 'long_from' => (int) ($row['long_from'] ?? 1440)];
        }

        return self::$settings;
    }

    public static function saveSettings(int $showFrom, int $longFrom): void
    {
        $table = '`'.DB_PREFIX.'build_eta_settings`';
        $db = Database::get()->getHandle();
        $db->exec('CREATE TABLE IF NOT EXISTS '.$table.' (
            id TINYINT UNSIGNED NOT NULL PRIMARY KEY,
            show_from INT UNSIGNED NOT NULL,
            long_from INT UNSIGNED NOT NULL
        ) ENGINE=InnoDB');
        $db->prepare('REPLACE INTO '.$table.' (id, show_from, long_from) VALUES (1, ?, ?)')->execute([$showFrom, $longFrom]);
        self::$settings = null;
    }

    public static function hint(array $costs, array $user, array $planet): string
    {
        if (!isModuleAvailable(117) || !empty($user['vacation_mode']))
        {
            return '';
        }

        $wait = self::waitSeconds($costs, $user, $planet, Config::get((int) $user['universe']));
        if ($wait === 0)
        {
            return '';
        }

        if ($wait === false || $wait >= PHP_INT_MAX - TIMESTAMP)
        {
            $label = Modules::say('Rohstoffe');
            $value = Modules::say('Produktion oder Lager reichen nicht');
            $warning = true;
        }
        else
        {
            $settings = self::settings();
            if ($wait < $settings['show_from'] * 60)
            {
                return '';
            }

            $warning = $wait >= $settings['long_from'] * 60;
            $label = $warning ? Modules::say('Zu lange · Rohstoffe ab') : Modules::say('Rohstoffe voraussichtlich ab');
            $availableAt = (new DateTimeImmutable())->setTimestamp(TIMESTAMP + (int) $wait);
            $serverTimezone = Config::get(ROOT_UNI)->timezone ?? '';
            if ($serverTimezone !== '')
            {
                try
                {
                    $availableAt = $availableAt->setTimezone(new DateTimeZone($serverTimezone));
                }
                catch (Exception $e)
                {
                    // Keep PHP's default timezone if the server setting is invalid.
                }
            }
            $value = $availableAt->format('d.m.Y, H:i:s');
        }

        return '<div class="ng-bi-stat'.($warning ? ' is-bad' : '').'">'
            .'<i class="bi '.($warning ? 'bi-exclamation-triangle' : 'bi-hourglass-split').'" aria-hidden="true"></i>'
            .'<span><small>'.htmlspecialchars($label, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8').'</small>'
            .'<b>'.htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8').'</b></span></div>';
    }

    /** Whole seconds until all resources can be paid, or false if production alone cannot cover the costs. */
    public static function waitSeconds(array $costs, array $user, array $planet, Config $config): int|float|false
    {
        global $RESOURCE;

        $earliest = 0;
        $latest = INF;
        foreach ($costs as $id => $price)
        {
            // The core compares the cost against the stock rounded down.
            $needed = ceil($price);
            $resource = $RESOURCE[$id];
            $stock = (float) ($planet[$resource] ?? $user[$resource] ?? 0);
            $rate = 0;
            $capacity = $stock;
            if (in_array($id, [901, 902, 903], true) && (int) $planet['planet_type'] !== 3)
            {
                // Match ResourceUpdate::ExecCalc(), including base income and storage overflow.
                $rate = ($planet[$resource.'_perhour'] + $config->{$resource.'_basic_income'} * $config->resource_multiplier) / 3600;
                $capacity = $planet[$resource.'_max'] * $config->max_overflow;
            }

            if ($stock < $needed)
            {
                if ($rate <= 0 || $capacity < $needed)
                {
                    return false;
                }
                $earliest = max($earliest, ceil(($needed - $stock) / $rate));
            }
            elseif ($rate < 0 && $needed > 0)
            {
                $latest = min($latest, ($stock - $needed) / -$rate);
            }
        }

        return $earliest <= $latest ? $earliest : false;
    }
}
