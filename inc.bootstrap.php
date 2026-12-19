<?php

use rdx\bookr\Model;
use rdx\bookr\User;
use rdx\bookr\search\Provider;

require 'vendor/autoload.php';
require 'env.php';

const FORMAT_DATETIME = "j M 'y H:i";
const FORMAT_DATE = "j M 'y";

$db = new db_sqlite(DB_FILE);
Model::$_db = $db;
$db->ensureSchema(require 'inc.db-schema.php');

session_name('bookrsession');
session_set_cookie_params([
	'lifetime' => 86400 * 60,
	'path' => '/',
]);
session_start();
if (rand(1, 5) == 1) {
	session_regenerate_id(true);
}

$g_user = User::fromSession($_SESSION['login']['id'] ?? 0);
if ( !$g_user && !in_array(basename($_SERVER['SCRIPT_NAME']), ['login.php', 'logout.php']) ) {
	if ( basename($_SERVER['SCRIPT_NAME']) != 'index.php' ) {
		set_message("You must log in.", 'error');
	}
	do_redirect('login');
}

/** @var list<Provider> $g_searchers */
$g_searchers = array_values(array_map(function(array $args) {
	return new $args[0](...array_slice($args, 1));
}, BOOKR_SEARCHERS));

header('Access-Control-Expose-Headers: Location');
header('Content-type: text/plain; charset=utf-8');
