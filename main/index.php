<?php
require '../config.php';
if (isset($_GET['type'])) {
    switch ($_GET['type']) {
        case 'css':
            header('content-type: text/css; charset=utf-8');
            @(require 'css/base.css');
            @(require 'css/header.css');
            @(require 'css/mainpage.css');
            @(require 'css/loginview.css');
            @(require 'css/footer.css');
            @(require 'css/user_reg_login_module.css');
            @(require 'css/failed_module.css');
            @(require 'css/user_module.css');
            @(require 'css/forum.css');
            @(require 'css/doc.css');
            @(require 'css/control.css');
            @(require 'css/topic.css');
            @(require 'css/vbaike.css');
            @(require 'css/search.css');
            @(require 'css/about.css');
            @(require 'css/feedback.css');
            @(require 'css/api.css');
            @(require 'css/lottery.css');
            break;
        case 'js':
            header('content-type: application/x-javascript; charset=utf-8');
            @(require 'js/header.js');
            @(require 'js/user_register.js');
            @(require 'js/editor.js');
            @(require 'js/forum.js');
            @(require 'js/topic.js');
            @(require 'js/vbaike.js');
            if ($v_domain_checker && site_domain != $_SERVER['SERVER_NAME']) {
              @(require 'js/dsmap.js');
            }
            break;
    }
}
