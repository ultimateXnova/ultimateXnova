<?php

/**
 * Words that player names must not contain, see NameGuard. Lower case, without accents.
 * Digits, look-alike and repeated letters are recognised by themselves; a capital letter stands for exactly this letter.
 *
 * Left out on purpose because they are names or everyday words as well: Jude, Dick, negro (Spanish for black), Coon, Troia.
 */

return [
    // anywhere in the name; from six letters on also across gaps
    'anywhere' => [
        // German
        'arschloch', 'arschlo', 'arschgeig', 'arschgesicht', 'arschfick', 'wichser', 'wichsa', 'wixer', 'wixxer', 'fotze', 'votze', 'hurensohn', 'hurenson', 'hurnsohn', 'hurnson',
        'huansohn', 'nuttensohn', 'schlampe', 'missgeburt', 'misgeburt', 'schwuchtel', 'schwuchtl', 'fick', 'fikken', 'scheisse', 'scheise', 'scheiss', 'drecksau', 'dreckssau', 'dreksau',
        'vollidiot', 'spasti', 'hackfresse', 'kanake', 'kanacke', 'kameltreiber', 'schlitzauge', 'judensau', 'judenschwein', 'saujud', 'drecksjud', 'judenhass', 'judenkill', 'judenraus',
        'neger', 'zigeuner', 'auslanderraus', 'kinderschander', 'kinderporn', 'schwanzlutsch', 'verpiss', 'kackbratze',
        // National Socialism and racism
        'hitler', 'hittler', 'hidler', 'hitlar', 'heilhit', 'siegheil', 'sigheil', 'seigheil', 'himmler', 'gobbels', 'gobels', 'auschwitz', 'ausschwitz', 'holocaust', 'holokaust', 'holocost',
        'hakenkreuz', 'swastika', 'swastica', 'svastica', 'gaskammer', 'kukluxklan', 'cucluxclan', 'whitepower', 'whitesuprem', 'waffenss', 'neonaZi', 'killjews', 'killalljew', 'gasthejew',
        // English
        'fuck', 'fukk', 'phuck', 'motherfuk', 'nigger', 'nigga', 'niggr', 'niggu', 'asshole', 'arsehole', 'bitch', 'biatch', 'cunt', 'faggot', 'whore', 'bullshit', 'dipshit', 'horseshit',
        'cocksuck', 'dickhead', 'suckmydick', 'pussy', 'blowjob', 'handjob', 'cumshot', 'wanker', 'bastard', 'rapist', 'pedophil', 'padophil', 'pedofil', 'childporn', 'dildo', 'vagina',
        'wetback', 'raghead', 'towelhead', 'sandnig', 'jigaboo', 'retarded', 'killyourself', 'idiot',
        // Spanish
        'mierda', 'cabron', 'pendejo', 'pendeja', 'gilipolla', 'gilipoya', 'maricon', 'hijodeputa', 'hijoputa', 'hijueputa', 'hijaputa', 'jueputa', 'joputa', 'chingad', 'chingatu', 'comepinga',
        'mamaguevo', 'mamahuevo', 'mamabicho', 'malparid', 'careverga', 'carapolla', 'putonegro', 'putanegra', 'negrata', 'soplapolla', 'tuputamadre', 'putamadre',
        // French
        'salope', 'connard', 'connasse', 'encule', 'niquetamere', 'niquetarace', 'filsdepute', 'bougnoul', 'negresse',
        // Italian
        'cazzo', 'stronzo', 'stronza', 'puttana', 'fanculo', 'coglion', 'minchia', 'porcodio', 'diocane', 'porcamadonna', 'frocio', 'negraccio', 'figlioditroia',
        // Polish
        'kurwa', 'kurwy', 'skurwy', 'pierdol', 'pizda', 'jebany', 'jebana', 'jebac', 'dziwka', 'czarnuch',
        // Portuguese
        'caralho', 'fodase', 'buceta', 'boceta', 'arrombado', 'filhodaputa', 'filhadaputa', 'punheta', 'piroca',
        // Russian in Latin letters
        'pizdec', 'blyat', 'blyad', 'pidoras', 'pidaras', 'mudak', 'nahuy',
        // Turkish
        'orospu', 'siktir', 'sikerim', 'aminakoy', 'yarrak', 'gotveren', 'pezevenk', 'serefsiz', 'gerizekal',
        // Arabic in Latin letters
        'sharmuta', 'sharmouta', 'kosomak', 'kusomak', 'kosomek',
    ],

    // at the beginning of a word
    'begin' => ['arsch', 'huren', 'nutte', 'nazis', 'naZischwein', 'naZikill', 'naZisau', 'spast', 'titten', 'muschi', 'pissn', 'pisser', 'kacker', 'shitt', 'shithead', 'slut', 'penis', 'porno', 'putain', 'chuj'],

    // only as a word of its own
    'whole' => [
        'naZi', 'nazy', 'naZist', 'fuk', 'fuq', 'fuc', 'fck', 'fcuk', 'phuk', 'fuker', 'fuking', 'fik', 'fiker', 'fiken', 'nigg', 'niger', 'nigar', 'niga', 'nigor', 'nggr', 'ngga', 'negah',
        'hitla', 'hitlr', 'htler', 'kkk', 'gestapo', 'hure', 'spacko', 'spako', 'mongo', 'mongolo', 'mongoloid', 'penner', 'trottel', 'bimbo', 'kacke', 'piSSe', 'piSSa', 'wichs', 'wix', 'fotz', 'votz',
        'shit', 'shity', 'fag', 'fags', 'fagot', 'fagg', 'chink', 'gook', 'spic', 'kike', 'paki', 'beaner', 'tranny', 'rape', 'cock', 'twat', 'btch', 'porn', 'kys', 'retard', 'negroid',
        'puta', 'puto', 'putas', 'putos', 'marica', 'verga', 'culo', 'sudaca', 'singao', 'pinga', 'joder', 'follar', 'gonorrea', 'pute', 'putes', 'salaud', 'conard', 'merde', 'batard', 'bamboula', 'youpin',
        'tapette', 'ntm', 'merda', 'huj', 'cipa', 'gowno', 'jebal', 'viado', 'porra', 'foder', 'suka', 'pidor', 'pidar', 'amk', 'amcik', 'ibne', 'kahpe', 'gavat', 'sikik',
    ],

    // also with one typing mistake
    'typo' => [
        'arschloch', 'hurensohn', 'schlampe', 'schwuchtel', 'missgeburt', 'vollidiot', 'nigger', 'hitler', 'motherfucker', 'asshole', 'faggot', 'bastard', 'hakenkreuz', 'auschwitz', 'holocaust',
        'gilipollas', 'pendejo', 'maricon', 'connard', 'stronzo', 'puttana', 'orospu', 'kinderficker', 'judensau',
    ],

    // harmless words close to those above
    'no_typo' => ['hitter', 'hiller', 'hitlex', 'hister', 'niggle', 'schlappe', 'schlamme', 'schlampf', 'bustard', 'pendeo', 'marion', 'marico', 'maricor', 'maricone', 'conard', 'leonard', 'connart'],

    // harmless words that contain one of those above
    'safe' => ['(?<![a-z])faq(?![a-z])', 'schwarzenegger', 'scunthorpe', 'snigger', 'therapist', 'arschawin', 'arshavin', 'fagott', 'fodder', 'eksiktir', 'fickle', 'idioti[ck]', 'pussycat', 'pussy ?cat', 'henneger', 'dildora', 'schwanker', 'kurwanow'],

    // other scripts, exactly as written (Cyrillic look-alikes are recognised): anywhere, at the beginning of a word, as a word of its own
    'exact' => [
        'пизд', 'бляд', 'блят', 'пидор', 'пидар', 'мудак', 'мудил', 'гандон', 'залуп', 'нахуй', 'похуй', 'охуе', 'дохуя', 'заеб', 'уебок', 'уебан', 'шлюх', 'ниггер', 'нигер(?!ия)', 'гитлер', 'зигхайль', 'долбоеб',
        'كسمك', 'كس امك', 'كس أمك', 'شرموط', 'قحبة', 'قحبه', 'منيوك', 'ابن الكلب', 'هتلر',
        '傻逼', '傻屄', '煞笔', '傻b', '操你', '草泥马', '肏', '他妈的', '妈逼', '婊子', '王八蛋', '贱人', '鸡巴', '强奸', '黑鬼', '支那', '希特勒', '纳粹',
        'coño', '1488',
    ],
    'exact_begin' => ['хуй', 'хуе', 'хуя', 'хуи', 'ебан', 'ебат', 'ебал', 'еблан', 'ебуч'],
    'exact_whole' => ['сука', 'суки', 'жид', 'жиды', 'чурка', 'хач', 'нацист', 'piç', 'كس', 'نيك', 'طيز', 'hh88', '88hh', 'ss88', '88ss'],
];
