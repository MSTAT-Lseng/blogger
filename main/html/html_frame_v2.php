<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no, maximum-scale=1, minimum-scale=1">
<title><?php echo htmlentities($this->getTitle(), ENT_QUOTES, 'utf-8'); ?></title>
<!-- MDUI CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/mdui@1.0.1/dist/css/mdui.min.css" integrity="sha384-cLRrMq39HOZdvE0j6yBojO4+1PrHfB7a9l5qLcmRm/fiWXYY+CndJPmyu5FV/9Tw" crossorigin="anonymous"/>
<!-- MDUI JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/mdui@1.0.1/dist/js/mdui.min.js" integrity="sha384-gCMZcshYKOGRX9r6wbDrvF+TcCCswSHFucUzUPwka+Gr+uHgjlYvkABr95TCOz3A" crossorigin="anonymous"></script>
<link rel="stylesheet" type="text/css" href="<?php echo site_url; ?>main/?type=css&is_v2=true">
<!-- Quote jQuery -->
<script src="<?php echo site_url;?>main/js/jquery/jquery-3.4.1.min.js"></script>
<link rel="shortcut icon" href="<?php echo site_url; ?>main/img/favicon.ico">
<meta name="renderer" content="webkit">
<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
<script>var SITE_URL="<?php echo site_url; ?>";</script>
</head>
<body class="mdui-theme-primary-indigo mdui-theme-accent-pink<?php if ($b) { echo " mdui-drawer-body-left"; }?>">
<div class="blogger">
<div id="update_information_displayed"></div>
<?php if ($b) { require 'header_v2.php'; } ?>
<?php echo $this->pagehtml; ?>
<?php if ($c) { require 'footer_v2.php'; } ?>
</div>
<script type="text/javascript" src="<?php echo site_url; ?>main/?type=js&is_v2=true"></script>
<?php if (enabled_umeng_web) { echo '<div style="display: none"><script type="text/javascript" src="https://v1.cnzz.com/z_stat.php?id=1279138661&web_id=1279138661"></script></div>'; } ?>
</body>
</html>
