<?php

namespace rdx\bookr;

class Label extends UserModel {

	static public $_table = 'labels';

	/** @var array<int, self> */
	static protected array $allSorted;



	protected function relate_category() {
		return $this->to_one(Category::class, 'category_id');
	}

	protected function relate_num_books() {
		return $this->to_count('books_labels', 'label_id');
	}



	/**
	 * @param list<int> $ids
	 * @return array<int, string>
	 */
	static public function names( array $ids, ?Category $category = null ) : array {
		$all = self::allSorted();
		if ( $category ) {
			$all = array_filter($all, function(Label $label) use ($category) {
				return $label->category_id == $category->id;
			});
		}
		$enabled = array_intersect_key($all, array_flip($ids));
		return self::options($enabled);
	}

	/**
	 * @return array<int, self>
	 */
	static public function allSorted( bool $withDisabled = false ) : array {
		if ( !isset(self::$allSorted) ) {
			$enabled = $withDisabled ? '1' : "enabled = '1'";
			self::$allSorted = self::all("$enabled ORDER BY (SELECT weight FROM categories WHERE id = category_id), weight");
		}

		return self::$allSorted;
	}



	public function __toString() {
		return (string) $this->name;
	}

}
