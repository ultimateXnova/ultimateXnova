<?php

/**
 *  ultimateXnova
 *
 * Page for errors of the web server (403, 404, 500 ...), called through ErrorDocument in .htaccess.
 * Needs neither the database nor the game, so it also works when those are the problem.
 *
 * @package ultimateXnova
 * @licence MIT
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

$status = (int) ($_GET['c'] ?? $_SERVER['REDIRECT_STATUS'] ?? 404);
if (!in_array($status, [400, 401, 403, 404, 405, 410, 429, 500, 502, 503, 504], true))
{
    $status = 404;
}
http_response_code($status);
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');

// scripts, pictures and calls of the game only need the status
if (!str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'text/html'))
{
    header('Content-Type: text/plain; charset=UTF-8');
    exit((string) $status);
}

header('Content-Type: text/html; charset=UTF-8');
header("Content-Security-Policy: default-src 'none'; img-src 'self'; style-src 'self'; font-src 'self'; frame-ancestors 'self'; base-uri 'none'");

// title and text of: no access, not found, too many requests, server problem, everything else; then the button
$texts = [
    'de'  => [['Kein Zutritt', 'Dieser Bereich ist gesperrt.'], ['Verirrt im All', 'Diese Seite gibt es nicht.'], ['Zu schnell unterwegs', 'Bitte warte einen Moment.'], ['Störung an Bord', 'Bitte versuche es gleich noch einmal.'], ['Das hat nicht geklappt', 'Diese Anfrage war ungültig.'], 'Zur Startseite'],
    'en'  => [['No access', 'This area is locked.'], ['Lost in space', 'This page does not exist.'], ['Too fast', 'Please wait a moment.'], ['Trouble on board', 'Please try again in a moment.'], ['That did not work', 'This request was not valid.'], 'To the start page'],
    'es'  => [['Sin acceso', 'Esta zona está bloqueada.'], ['Perdido en el espacio', 'Esta página no existe.'], ['Demasiado rápido', 'Espera un momento.'], ['Avería a bordo', 'Inténtalo de nuevo en un momento.'], ['No ha funcionado', 'La solicitud no era válida.'], 'Ir al inicio'],
    'fr'  => [['Accès refusé', 'Cette zone est verrouillée.'], ["Perdu dans l'espace", "Cette page n'existe pas."], ['Trop rapide', 'Patiente un instant.'], ['Panne à bord', 'Réessaie dans un instant.'], ["Ça n'a pas marché", "Cette requête n'était pas valide."], "Vers l'accueil"],
    'it'  => [['Accesso negato', "Quest'area è bloccata."], ['Perso nello spazio', 'Questa pagina non esiste.'], ['Troppo veloce', 'Attendi un momento.'], ['Guasto a bordo', 'Riprova tra un momento.'], ['Non ha funzionato', 'La richiesta non era valida.'], 'Alla pagina iniziale'],
    'pl'  => [['Brak dostępu', 'Ten obszar jest zablokowany.'], ['Zagubiony w kosmosie', 'Ta strona nie istnieje.'], ['Za szybko', 'Poczekaj chwilę.'], ['Awaria na pokładzie', 'Spróbuj ponownie za chwilę.'], ['To się nie udało', 'Zapytanie było nieprawidłowe.'], 'Do strony głównej'],
    'pt'  => [['Sem acesso', 'Esta área está bloqueada.'], ['Perdido no espaço', 'Esta página não existe.'], ['Depressa demais', 'Espera um momento.'], ['Avaria a bordo', 'Tenta de novo daqui a pouco.'], ['Não funcionou', 'O pedido não era válido.'], 'Para a página inicial'],
    'ru'  => [['Нет доступа', 'Эта область закрыта.'], ['Затерян в космосе', 'Такой страницы нет.'], ['Слишком быстро', 'Подожди немного.'], ['Неполадка на борту', 'Попробуй ещё раз чуть позже.'], ['Не получилось', 'Запрос был неверным.'], 'На главную'],
    'tr'  => [['Erişim yok', 'Bu alan kilitli.'], ['Uzayda kayboldun', 'Böyle bir sayfa yok.'], ['Çok hızlı', 'Lütfen biraz bekle.'], ['Gemide arıza', 'Lütfen birazdan yeniden dene.'], ['Olmadı', 'İstek geçerli değildi.'], 'Ana sayfaya'],
    'zh'  => [['禁止进入', '此区域已锁定。'], ['迷失太空', '该页面不存在。'], ['速度过快', '请稍候片刻。'], ['飞船故障', '请稍后再试。'], ['操作失败', '该请求无效。'], '返回首页'],
    'ar'  => [['لا يمكن الدخول', 'هذه المنطقة مقفلة.'], ['تائه في الفضاء', 'هذه الصفحة غير موجودة.'], ['سرعة زائدة', 'يرجى الانتظار لحظة.'], ['عطل على متن السفينة', 'يرجى المحاولة مجددًا بعد لحظات.'], ['لم ينجح ذلك', 'الطلب غير صالح.'], 'إلى الصفحة الرئيسية'],
    'bar' => [['Koa Zuatritt', 'Do is zuagsperrt.'], ['Valaffa im Oi', 'De Seitn gibts ned.'], ['Ned so hudln', 'Wart bittschee an Moment.'], ['Do hods wos', 'Probiers glei no amoi.'], ['Des hod ned hihaut', 'De Ofrog hod ned basst.'], 'Zua Startseitn'],
];

$lang = $_COOKIE['lang'] ?? '';
if (!is_string($lang) || !isset($texts[$lang]))
{
    $lang = 'en';
    foreach (explode(',', $_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '') as $wanted)
    {
        $code = strtolower(substr(trim($wanted), 0, 2));
        if (isset($texts[$code]))
        {
            $lang = $code;
            break;
        }
    }
}

$kind = match (true)
{
    $status === 401, $status === 403 => 0,
    $status === 404, $status === 410 => 1,
    $status === 429 => 2,
    $status >= 500 => 3,
    default => 4,
};
[$title, $text] = $texts[$lang][$kind];
$root = htmlspecialchars(rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/').'/', ENT_QUOTES);
$asset = (int) @filemtime(__DIR__.'/styles/theme/nextgen/css/install.css');
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>"<?= $lang === 'ar' ? ' dir="rtl"' : '' ?>>
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="theme-color" content="#05070c">
	<meta name="robots" content="noindex">
	<title><?= $status ?> · <?= $title ?></title>
	<link rel="icon" type="image/png" sizes="32x32" href="<?= $root ?>styles/resource/favicon/favicon-32x32.png">
	<link rel="stylesheet" href="<?= $root ?>styles/theme/nextgen/css/fonts.css">
	<link rel="stylesheet" href="<?= $root ?>styles/theme/nextgen/css/install.css?v=<?= $asset ?>">
</head>
<body>
<div class="su-sky" aria-hidden="true"></div>
<main class="su">
	<div class="su-box is-error">
		<header class="su-head"><img src="<?= $root ?>styles/resource/images/ultimatexnova.svg" alt="ultimateXnova"></header>
		<p class="su-code" aria-hidden="true"><?= $status ?></p>
		<h1><?= $title ?></h1>
		<p class="su-sub"><?= $text ?></p>
		<footer class="su-foot is-mid"><a class="su-btn is-main" href="<?= $root ?>"><?= $texts[$lang][5] ?></a></footer>
	</div>
</main>
</body>
</html>
