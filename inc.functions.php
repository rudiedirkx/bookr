<?php

use rdx\bookr\User;

function set_message( string $text, string $type = 'success' ) : void {
	$_SESSION['message'] = compact('type', 'text');
}

/**
 * @return ?AssocArray
 */
function get_message() : ?array {
	$message = $_SESSION['message'] ?? null;
	unset($_SESSION['message']);
	return $message;
}

function get_ip() : string {
	return $_SERVER['REMOTE_ADDR'] ?? '';
}

function is_debug_ip() : bool {
	return defined('DEBUG_IPS') && in_array(get_ip(), DEBUG_IPS);
}

function html_asset( string $src ) : string {
	$local = is_int(strpos($_SERVER['HTTP_HOST'], 'home.'));
	$mobile = is_int(stripos($_SERVER['HTTP_USER_AGENT'], 'mobile'));
	$buster = $local && !$mobile ? '' : '?_' . filemtime($src);
	return $src . $buster;
}

function csv_escape( ?string $val ) : string {
	return str_replace('"', '""', (string) $val);
}

/**
 * @param list<?string> $data
 */
function csv_row( array $data ) : string {
	return '"' . implode('","', array_map('csv_escape', $data)) . '"' . "\r\n";
}

/**
 * @param array<int|string, string|Closure> $data
 * @return list<string>
 */
function csv_cols( array $data ) : array {
	$cols = array();
	foreach ( $data as $i => $name ) {
		$cols[] = !is_int($i) && is_callable($name) ? $i : $name;
	}
	return $cols;
}

/**
 * @param list<list<?string>> $data
 */
function csv_rows( array $data ) : string {
	return implode(array_map('csv_row', $data));
}

function csv_header( string $filename ) : void {
	header('Content-Type: text/plain; charset=utf-8');
	header('Content-Disposition: attachment; filename="' . $filename . '"');
}

/**
 * @template TObject of object
 * @param list<TObject> $data
 * @param array<int|string, string|(Closure(TObject): string)> $cols
 */
function csv_file( array $data, array $cols, string $filename ) : never {
	csv_header($filename);

	echo csv_row(csv_cols($cols));
	foreach ( $data AS $row ) {
		$data = array();
		foreach ( $cols as $i => $name ) {
			$data[] = !is_int($i) && is_callable($name) ? $name($row) : $row->$name;
		}
		echo csv_row($data);
	}

	exit;
}

/**
 * @param array<int|string, string|array<int|string, string>> $options
 */
function html_options( array $options, null|int|string $selected = null, string $empty = '', bool $datalist = false ) : string {
	$selected = (array) $selected;

	$html = '';

	$isSelected = in_array('', $selected, true) ? ' selected' : '';
	if ( $empty ) $html .= '<option value=""' . $isSelected . '>' . $empty . '</option>';

	foreach ( $options AS $value => $label ) {
		if ( is_array($label) ) {
			$html .= '<optgroup label="' .  html($value) . '">';
			foreach ( $label as $value2 => $label2) {
				$isSelected = in_array($value2, $selected) ? ' selected' : '';
				$html .= '<option value="' . html($value2) . '"' . $isSelected . '>' . html($label2) . '</option>';
			}
			$html .= '</optgroup>';
		}
		else {
			$isSelected = in_array($value, $selected) ? ' selected' : '';
			$value = $datalist ? html($label) : html($value);
			$label = $datalist ? '' : html($label);
			$html .= '<option value="' . $value . '"' . $isSelected . '>' . $label . '</option>';
		}
	}
	return $html;
}

function get_date( ?string $date ) : string {
	$components = $date ? array_map('intval', explode('-', $date)) : [0, 0];

	// With month
	if ( $components[1] ) {
		$utc = mktime(0, 0, 0, $components[1], 1, $components[0]);
		return date('M Y', $utc);
	}

	// Only year
	elseif ( $components[0] ) {
		return (string) $components[0];
	}

	return '';
}

/**
 * @param AssocArray $query
 */
function get_url( ?string $path, array $query = [] ) : string {
	$query = $query ? '?' . http_build_query($query) : '';
	$path = $path ? $path . '.php' : basename($_SERVER['SCRIPT_NAME']);
	return $path . $query;
}

/**
 * @param AssocArray $query
 */
function do_redirect( ?string $path, array $query = [] ) : never {
	$url = get_url($path, $query);
	header('Location: ' . $url);
	exit;
}

function html( null|int|string $text ) : string {
	return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8') ?: htmlspecialchars((string)$text, ENT_QUOTES, 'ISO-8859-1');
}

/**
 * @param list<string> $keepCols
 * @return list<AssocArray>
 */
function csv_read_doc( string $data, bool $withHeader = true, array $keepCols = [] ) : array {
	if ($keepCols) $keepCols = array_flip($keepCols);

	$header = array();
	$csv = array_map(function($line) use (&$header, $withHeader, $keepCols) {
		$data = str_getcsv(trim($line), ',', '"', '"');
		if ( $withHeader ) {
			if ( $header ) {
				$data = array_combine($header, $data);
				if ($keepCols) $data = array_intersect_key($data, $keepCols);
			}
			else {
				$header = $data;
			}
		}
		return $data;
	}, explode("\n", trim($data)));
	if ($withHeader) $csv = array_slice($csv, 1);
	return $csv;
}

function db() : db_generic {
	return $GLOBALS['db'];
}

function user() : ?User {
	return $GLOBALS['g_user'];
}
