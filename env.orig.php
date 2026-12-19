<?php

use rdx\bookr\search\Bol;

const DB_FILE = __DIR__ . '/db/bookr.sqlite3';

const BOOKR_SEARCHERS = [
	[Bol::class, 'YOUR_API_KEY'], // Get it at https://developers.bol.com/documentatie/open-api/
];
