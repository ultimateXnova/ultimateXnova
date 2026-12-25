<?php

/**
*  ultimateXnova
*  based on work by Jan-Otto Kröpke 2009-2016
 *
 * For the full copyright and license information, please view the LICENSE
 *
 * @package ultimateXnova
 * @author Jan-Otto Kröpke <slaver7@gmail.com>
 * @copyright 2009 Lucky
 * @copyright 2016 Jan-Otto Kröpke <slaver7@gmail.com>
 * @copyright 2022 Koray Karakuş <koraykarakus@yahoo.com>
 * @copyright 2024 Pfahli (https://github.com/Pfahli)
 * @licence MIT
 * @version 1.8.x Koray Karakuş <koraykarakus@yahoo.com>
 * @link https://github.com/ultimateXnova/ultimateXnova
 */

class ShowQuestionsPage extends AbstractGamePage
{
    public static int $require_module = MODULE_QUESTIONS;

    public function __construct()
    {
        parent::__construct();
    }

    public function show(): void
    {
        global $USER;

        // the FAQ is part of the help and support page when tickets are on
        if (isModuleAvailable(MODULE_SUPPORT))
        {
            $this->redirectTo('game.php?page=ticket');
        }

        $this->assign(['questions' => Wiki::questions($USER)]);
        $this->display('page.questions.default.tpl');
    }

    public function single(): void
    {
        global $USER;

        $questions = Wiki::questions($USER);

        $category_id = HTTP::_GP('categoryID', 0);
        $question_id = HTTP::_GP('questionID', 0);

        if (!isset($questions[$category_id][$question_id]))
        {
            HTTP::redirectTo('game.php?page=questions');
        }

        $this->assign([
            'question_row' => $questions[$category_id][$question_id],
        ]);

        $this->display('page.questions.single.tpl');
    }
}
