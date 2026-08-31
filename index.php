<?php

//print_r($_SERVER);die();

$sitepad['db_name'] = 'u9_sp756';
$sitepad['db_user'] = 'u9_sp756';
$sitepad['db_pass'] = 'S.!p79ul8T';
$sitepad['db_host'] = 'localhost';
$sitepad['db_table_prefix'] = 'sp27_';
$sitepad['charset'] = 'utf8mb4';
$sitepad['collate'] = 'utf8mb4_unicode_ci';
$sitepad['serving_url'] = 'scrup.art';// URL without protocol but with directory as well
$sitepad['url'] = 'https://scrup.art';
$sitepad['relativeurl'] = '';
$sitepad['.sitepad'] = '/home/u9';
$sitepad['sitepad_plugin_path'] = '/var/softaculous/sitepad';
$sitepad['editor_path'] = '/var/softaculous/sitepad/editor';
$sitepad['path'] = dirname(__FILE__);
$sitepad['AUTH_KEY'] = 'a8k18g9xjvnqmwbu8cfc5adx8jthktlrb1yzlvjz8fxc1h7hzka9khtkfui2bfra';
$sitepad['SECURE_AUTH_KEY'] = '8d1apxdvlzxk1bx9yxc73pdbtqj3wg27cnhka2lygjvtnn9clrpyrsob0o1yioa2';
$sitepad['LOGGED_IN_KEY'] = 'qn7dwoprhqubhesdagscxg9eftbcoc6vpcmbvmpjlpki4wych65d8bektp0xgdz8';
$sitepad['NONCE_KEY'] = 'hbahp4l0bvnpatcum6s1qcdufxuienuminjdnoeb5mgwgvkh7ezxicwgd0xinozz';
$sitepad['AUTH_SALT'] = 'jx1xikyawnalpxogkefvxq4wkve6f2ufb60mgs3fwlthpyxcngdn9mxrr3jqtmw0';
$sitepad['SECURE_AUTH_SALT'] = 'v79tddvwxqlt8imsye5ecncucga6zbt7scsqxpolfnqia5dqxokwkwxbg1mifwde';
$sitepad['LOGGED_IN_SALT'] = 'wjstnwfolzlfvl9vjawpeur3vexgfyukm6xszta93r36gv91pqxljh7wzzonnprj';
$sitepad['NONCE_SALT'] = 'xgipooo15206uistegsoab2m9dshkca6dvvpaops9wyfunagzu8izbpsl1qionke';

if(!include_once($sitepad['editor_path'].'/site-inc/bootstrap.php')){
	die('Could not include the bootstrap.php. One of the reasons could be open_basedir restriction !');
}

