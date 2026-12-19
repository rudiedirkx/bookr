<?php

namespace rdx\bookr;

use db_generic_model;
use Stringable;

abstract class Model extends db_generic_model {

	/**
	 * @param array<int, self&Stringable> $models
	 * @return array<int, string>
	 */
	static public function options( array $models ) : array {
		return array_map(function($model) {
			return (string) $model;
		}, $models);
	}

}
