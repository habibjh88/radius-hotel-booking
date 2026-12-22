<?php
/**
 * Provides static methods for common database operations,
 * including querying and executing raw statements.
 */

namespace RadiusTheme\RadiusHotelBooking\Core\ORM;

use RadiusTheme\RadiusHotelBooking\Core\ORM\QueryBuilder;
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}
/**
 * Core/ORM/DB.php
 * Static entry point for database operations
 */
class DB {

	/**
	 * Sets the table for the query builder.
	 *
	 * @param string $table The name of the table to set.
	 *
	 * @return QueryBuilder An instance of the query builder for the specified table.
	 */
	public static function table( string $table ): QueryBuilder {
		return new QueryBuilder( $table );
	}
}
