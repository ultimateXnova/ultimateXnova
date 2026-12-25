<!DOCTYPE html>
<html lang="{$lang}" class="no-js">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
        <!-- Bootstrap 5 - No IE support -->
        {assign var="REV" value=$smarty.const.ASSET_REV nocache}
        <link rel="stylesheet" href="./styles/resource/bootstrap/bootstrap.min.css?v={$REV}">
        <script src="./styles/resource/bootstrap/bootstrap.bundle.min.js?v={$REV}"></script>
        <link rel="stylesheet" href="./styles/resource/bootstrap/bootstrap-icons.css?v={$REV}">
        <link rel="stylesheet" type="text/css" href="{$dpath}formate.css?v={$REV}">
        <link rel="stylesheet" href="./styles/theme/nextgen/css/fonts.css?v={$REV}">
        <link rel="stylesheet" href="./styles/theme/nextgen/css/report.css?v=1.0.0.6">
    </head>

<body id="report" class="popup">