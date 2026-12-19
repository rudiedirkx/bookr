<?php

namespace rdx\bookr\search;

interface Provider {

	/**
	 * @return list<SearchResult>
	 */
	public function search( string $text, bool $debug = false ) : array;

}
