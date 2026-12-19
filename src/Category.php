<?php

namespace rdx\bookr;

class Category extends UserModel {

	static public $_table = 'categories';

	/**
	 * @return array<self>
	 */
	static public function allSorted() : array {
		return self::all('1 ORDER BY weight');
	}

	public function __toString() {
		return (string) $this->name;
	}

}
