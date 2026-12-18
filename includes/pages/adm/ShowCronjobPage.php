<?php

/**
*  ultimateXnova
*  based on 2moons by Jan-Otto Kröpke 2009-2016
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

/**
 *
 */
class ShowCronjobPage extends AbstractAdminPage
{
    public function __construct()
    {
        parent::__construct();
    }

    // TODO: set return type
    public function getCronjobTimes(string $row, int $max)
    {
        $arr = explode(',', $row);
        if (count($arr) > 1)
        {
            return $arr;
        }

        if (substr($arr[0], 0, (2 - strlen($arr[0]))) == '*/')
        {
            return range(0, $max, (int) substr($arr[0], (2 - strlen($arr[0]))));
        }
        else
        {
            return $arr[0];
        }
    }

    // TODO : set return type
    public function checkPostData(string $column, int $max)
    {
        $all = HTTP::_GP($column.'_all', 0);
        if ($all)
        {
            return '*';
        }

        $post = HTTP::_GP($column, []);
        $post = array_filter($post, 'is_numeric');
        if (empty($post))
        {
            return false;
        }

        $check = [2, 3, 5, 6, 7, 10, 14, 15, 20, 30];
        $result = [];
        foreach ($check as $i)
        {
            if ($i <= $max && range(0, $max, $i) == $post)
            {
                $result[] = $i;
            }
        }
        if (!empty($result))
        {
            return '*/'.max($result);
        }
        else
        {
            return implode(',', $post);
        }

    }

    public function show(): void
    {
        global $LNG;
        $db = Database::get();

        $sql = "SELECT * FROM %%CRONJOBS%%;";

        $data = $db->select($sql);

        if (!$data)
        {
            $this->printMessage($LNG['cronjob_no_data']);
        }

        $cronjob_array = [];
        foreach ($data as $c_data)
        {
            $cronjob_array[] = [
                'id'       => $c_data['cronjobID'],
                'isActive' => $c_data['isActive'],
                'name'     => $c_data['name'],
                'min'      => $c_data['min'],
                'hours'    => $c_data['hours'],
                'dom'      => $c_data['dom'],
                'month'    => $this->getCronjobTimes($c_data['month'], 12),
                'dow'      => $this->getCronjobTimes($c_data['dow'], 6),
                'class'    => $c_data['class'],
                'nextTime' => $c_data['nextTime'],
                'lock'     => !empty($c_data['lock']),
            ];
        }

        $this->assign([
            'CronjobArray' => $cronjob_array,
        ]);

        $this->display("page.cronjob.overview.tpl");
    }

    public function showCronjobDetail(): void
    {
        $db = Database::get();

        $cronjob_id = HTTP::_GP('id', 0);

        $avalible_crons = [];

        $dir = new DirectoryIterator('includes/classes/cronjob/');

        foreach ($dir as $file_info)
        {
            if ($file_info->isFile()
                && $file_info->getBasename('.class.php') != $file_info->getFilename())
            {
                $avalible_crons[] = $file_info->getBasename('.class.php');
            }
        }

        $sql = "SELECT * FROM %%CRONJOBS%% WHERE cronjobID = :cronjob_id";

        $cronjob_row = $db->selectSingle($sql, [
            ':cronjob_id' => $cronjob_id,
        ]);

        if (!$cronjob_row)
        {
            $this->printMessage('Cronjob could not be found !');
        }

        $this->assign([
            'avalibleCrons' => $avalible_crons,
            'cronjobID'     => $cronjob_id,
            'name'          => isset($_POST['name']) ? HTTP::_GP('name', '') : $cronjob_row['name'],
            'min'           => isset($_POST['min_all']) ? [0 => '*'] : (isset($_POST['min']) ? HTTP::_GP('min', []) : $this->getCronjobTimes($cronjob_row['min'], 59)),
            'hours'         => isset($_POST['hours_all']) ? [0 => '*'] : (isset($_POST['hours']) ? HTTP::_GP('hours', []) : $this->getCronjobTimes($cronjob_row['hours'], 23)),
            'dom'           => isset($_POST['dom_all']) ? [0 => '*'] : (isset($_POST['dom']) ? HTTP::_GP('dom', []) : $this->getCronjobTimes($cronjob_row['dom'], 31)),
            'month'         => isset($_POST['month_all']) ? [0 => '*'] : (isset($_POST['month']) ? HTTP::_GP('month', []) : $this->getCronjobTimes($cronjob_row['month'], 12)),
            'dow'           => isset($_POST['dow_all']) ? [0 => '*'] : (isset($_POST['dow']) ? HTTP::_GP('dow', []) : $this->getCronjobTimes($cronjob_row['dow'], 6)),
            'class'         => isset($_POST['class']) ? HTTP::_GP('class', '') : $cronjob_row['class'],
            'error_msg'     => null,
        ]);

        $this->display("page.cronjob.detail.tpl");
    }

    public function showCronjobCreate(): void
    {

        $avalible_crons = [];

        $dir = new DirectoryIterator('includes/classes/cronjob/');

        foreach ($dir as $file_info)
        {
            if ($file_info->isFile()
                && $file_info->getBasename('.class.php') != $file_info->getFilename())
            {
                $avalible_crons[] = $file_info->getBasename('.class.php');
            }
        }

        $this->assign([
            'avalibleCrons' => $avalible_crons,
            'cronjobID'     => 'add',
            'name'          => HTTP::_GP('name', ''),
            'min'           => isset($_POST['min_all']) ? [0 => '*'] : HTTP::_GP('min', [0 => 0]),
            'hours'         => isset($_POST['hours_all']) ? [0 => '*'] : HTTP::_GP('hours', [0 => 0]),
            'dom'           => isset($_POST['dom_all']) ? [0 => '*'] : HTTP::_GP('dom', [0 => 0]),
            'month'         => isset($_POST['month_all']) ? [0 => '*'] : HTTP::_GP('month', [0 => 0]),
            'dow'           => isset($_POST['dow_all']) ? [0 => '*'] : HTTP::_GP('dow', [0 => 0]),
            'class'         => HTTP::_GP('class', ''),
            'error_msg'     => 'NOT FOUND',
        ]);

        $this->display("page.cronjob.create.tpl");
    }

    public function lock(): void
    {
        $cronjob_id = HTTP::_GP('id', 0);

        $sql = "UPDATE %%CRONJOBS%% SET `lock` = MD5(UNIX_TIMESTAMP()) 
        WHERE cronjobID = :cronjob_id;";

        Database::get()->update($sql, [
            ':cronjob_id' => $cronjob_id,
        ]);

        HTTP::redirectTo('admin.php?page=cronjob');
    }

    public function unlock(): void
    {
        $cronjob_id = HTTP::_GP('id', 0);

        $sql = "UPDATE %%CRONJOBS%% SET `lock` = NULL WHERE cronjobID = :cronjob_id;";

        Database::get()->update($sql, [
            ':cronjob_id' => $cronjob_id,
        ]);

        HTTP::redirectTo('admin.php?page=cronjob');
    }

    public function enable(): void
    {
        $cronjob_id = HTTP::_GP('id', 0);

        $sql = "UPDATE %%CRONJOBS%% SET `isActive` = :isActive WHERE cronjobID = :cronjob_id;";

        Database::get()->update($sql, [
            ':isActive'   => HTTP::_GP('enable', 0),
            ':cronjob_id' => $cronjob_id,
        ]);

        HTTP::redirectTo('admin.php?page=cronjob');
    }

    public function delete(): void
    {
        $cronjob_id = HTTP::_GP('id', 0);

        $sql = "DELETE FROM %%CRONJOBS%% WHERE cronjobID = :cronjob_id;";

        Database::get()->delete($sql, [
            ':cronjob_id' => $cronjob_id,
        ]);

        $sql = "DELETE FROM %%CRONJOBS_LOG%% WHERE cronjobId = :cronjob_id;";

        Database::get()->delete($sql, [
            ':cronjob_id' => $cronjob_id,
        ]);

        HTTP::redirectTo('admin.php?page=cronjob');
    }

    public function edit(): void
    {
        global $LNG;
        $post_id = HTTP::_GP('id', 0);

        $post_name = HTTP::_GP('name', '');
        $post_min = $this->checkPostData('min', 59);
        $post_hours = $this->checkPostData('hours', 23);
        $post_month = $this->checkPostData('month', 12);
        $post_dow = $this->checkPostData('dow', 6);
        $post_dom = $this->checkPostData('dom', 31);
        $post_class = HTTP::_GP('class', '');
        $error = [];

        if ($post_name == '')
        {
            $error[] = $LNG['cronjob_error_name'];
        }
        if ($post_min === false)
        {
            $error[] = $LNG['cronjob_error_min'];
        }
        if ($post_hours === false)
        {
            $error[] = $LNG['cronjob_error_hours'];
        }
        if ($post_month === false)
        {
            $error[] = $LNG['cronjob_error_month'];
        }
        if ($post_dow === false)
        {
            $error[] = $LNG['cronjob_error_dow'];
        }
        if ($post_dom === false)
        {
            $error[] = $LNG['cronjob_error_dom'];
        }
        if ($post_class == '')
        {
            $error[] = $LNG['cronjob_error_class'];
        }
        elseif (!file_exists('includes/classes/cronjob/'.$post_class.'.class.php'))
        {
            $error[] = $LNG['cronjob_error_filenotfound'].'includes/classes/cronjobs/'.$post_class.'.class.php';
        }

        if (!empty($error_msg))
        {
            $this->printMessage($error_msg);
        }

        if ($post_id != 0)
        {

            $sql = "UPDATE %%CRONJOBS%% SET name = :post_name, min = :post_min, hours = :post_hours, month = :post_month, dow = :post_dow, dom = :post_dom, class = :post_class WHERE cronjobID = :post_id;";

            Database::get()->update($sql, [
                ':post_name'  => $post_name,
                ':post_min'   => $post_min,
                ':post_hours' => $post_hours,
                ':post_month' => $post_month,
                ':post_dow'   => $post_dow,
                ':post_dom'   => $post_dom,
                ':post_class' => $post_class,
                ':post_id'    => $post_id,
            ]);

        }
        else
        {

            $sql = "INSERT INTO %%CRONJOBS%% SET name = :post_name, min = :post_min, hours = :post_hours, month = :post_month, dow = :post_dow, dom = :post_dom, class = :post_class;";

            Database::get()->insert($sql, [
                ':post_name'  => $post_name,
                ':post_min'   => $post_min,
                ':post_hours' => $post_hours,
                ':post_month' => $post_month,
                ':post_dow'   => $post_dow,
                ':post_dom'   => $post_dom,
                ':post_class' => $post_class,
            ]);

        }

        $redirect_button = [];
        $redirect_button[] = [
            'url'   => 'admin.php?page=cronjob&mode=show',
            'label' => $LNG['uvs_back'],
        ];

        $this->printMessage($LNG['settings_successful'], $redirect_button);
    }

    public function create(): void
    {
        global $LNG;

        $post_name = HTTP::_GP('name', '');
        $post_min = $this->checkPostData('min', 59);
        $post_hours = $this->checkPostData('hours', 23);
        $post_month = $this->checkPostData('month', 12);
        $post_dow = $this->checkPostData('dow', 6);
        $post_dom = $this->checkPostData('dom', 31);
        $post_class = HTTP::_GP('class', '');
        $error = [];

        if ($post_name == '')
        {
            $error[] = $LNG['cronjob_error_name'];
        }
        if ($post_min === false)
        {
            $error[] = $LNG['cronjob_error_min'];
        }
        if ($post_hours === false)
        {
            $error[] = $LNG['cronjob_error_hours'];
        }
        if ($post_month === false)
        {
            $error[] = $LNG['cronjob_error_month'];
        }
        if ($post_dow === false)
        {
            $error[] = $LNG['cronjob_error_dow'];
        }
        if ($post_dom === false)
        {
            $error[] = $LNG['cronjob_error_dom'];
        }
        if ($post_class == '')
        {
            $error[] = $LNG['cronjob_error_class'];
        }
        elseif (!file_exists('includes/classes/cronjob/'.$post_class.'.class.php'))
        {
            $error[] = $LNG['cronjob_error_filenotfound'].'includes/classes/cronjobs/'.$post_class.'.class.php';
        }

        if (!empty($error_msg))
        {
            $this->printMessage($error_msg);
        }

        $sql = "INSERT INTO %%CRONJOBS%% SET name = :post_name, min = :post_min, hours = :post_hours, month = :post_month, dow = :post_dow, dom = :post_dom, class = :post_class;";

        Database::get()->insert($sql, [
            ':post_name'  => $post_name,
            ':post_min'   => $post_min,
            ':post_hours' => $post_hours,
            ':post_month' => $post_month,
            ':post_dow'   => $post_dow,
            ':post_dom'   => $post_dom,
            ':post_class' => $post_class,
        ]);

        $redirect_button = [];
        $redirect_button[] = [
            'url'   => 'admin.php?page=cronjob&mode=show',
            'label' => $LNG['uvs_back'],
        ];

        $this->printMessage($LNG['settings_successful'], $redirect_button);
    }

}