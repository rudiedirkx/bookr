<?php

namespace rdx\bookr;

abstract class UserModel extends Model {

	static public function insert( array $data ) {
		$data['user_id'] ??= user()->id;

		return parent::insert($data);
	}



	static public function count( $conditions, array $params = array() ) : int {
		self::_extendUserConditions($conditions, $params);
		return parent::count($conditions, $params);
	}

	static public function first( $conditions, array $params = [] ) {
		self::_extendUserConditions($conditions, $params);
		return parent::first($conditions, $params);
	}

	static public function all( $conditions, array $params = [] ) {
		self::_extendUserConditions($conditions, $params);
		return parent::all($conditions, $params);
	}



	/**
	 * @param string|AssocArray $conditions
	 * @param list<scalar> $params
	 */
	static protected function _extendUserConditions( &$conditions, array &$params ) : void {
		if ( is_array($conditions) ) {
			$conditions['user_id'] = user()->id;
		}
		else {
			$conditions = "user_id = ? AND $conditions";
			array_unshift($params, user()->id);
		}
	}

}
