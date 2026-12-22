<?php
/**
 * Represents a database foreign key constraint definition, allowing for the specification
 * of relationships between tables, including the actions on update and delete operations.
 */

namespace RadiusTheme\RadiusHotelBooking\Core\Database\Schema;

use Exception;
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}
/**
 * Represents a database foreign key constraint definition.
 */
class ForeignKeyDefinition {
	/**
	 * ON UPDATE clauses by action (fixed text; '' = no clause).
	 */
	public const ON_UPDATE_SQL = array(
		''            => '',
		'CASCADE'     => ' ON UPDATE CASCADE',
		'SET NULL'    => ' ON UPDATE SET NULL',
		'RESTRICT'    => ' ON UPDATE RESTRICT',
		'NO ACTION'   => ' ON UPDATE NO ACTION',
		'SET DEFAULT' => ' ON UPDATE SET DEFAULT',
	);

	/**
	 * ON DELETE clauses by action (fixed text; '' = no clause).
	 */
	public const ON_DELETE_SQL = array(
		''            => '',
		'CASCADE'     => ' ON DELETE CASCADE',
		'SET NULL'    => ' ON DELETE SET NULL',
		'RESTRICT'    => ' ON DELETE RESTRICT',
		'NO ACTION'   => ' ON DELETE NO ACTION',
		'SET DEFAULT' => ' ON DELETE SET DEFAULT',
	);

	/**
	 * An array of columns that are part of the foreign key constraint.
	 *
	 * @var array<string>
	 */
	private array $columns;
	/**
	 * The name of the table that this foreign key references.
	 *
	 * @var string|null
	 */
	private ?string $referencedTable = null;
	/**
	 * An array of columns in the referenced table that this foreign key points to.
	 *
	 * @var array
	 */
	private array $referencedColumns = array();
	/**
	 * The action to take when the referenced row is updated.
	 * This can be 'CASCADE', 'SET NULL', 'RESTRICT', etc.
	 *
	 * @var string|null
	 */
	private ?string $onUpdate = null;
	/**
	 * The action to take when the referenced row is deleted.
	 * This can be 'CASCADE', 'SET NULL', 'RESTRICT', etc.
	 *
	 * @var string|null
	 */
	private ?string $onDelete = null;
	/**
	 * The name of the foreign key constraint.
	 *
	 * @var string|null
	 */
	private ?string $name = null;

	/**
	 * Constructor method to initialize the foreign key definition with the specified columns.
	 *
	 * @param array $columns An array of column definitions or attributes.
	 *
	 * @return void
	 */
	public function __construct( array $columns ) {
		$this->columns = $columns;
	}

	/**
	 * Sets the referenced columns for a database relationship.
	 *
	 * @param string|array $columns The column(s) to reference. Can be a single column as a string or multiple columns as an array.
	 *
	 * @return self
	 */
	public function references( string|array $columns ): self {
		$this->referencedColumns = is_array( $columns ) ? $columns : array( $columns );

		return $this;
	}

	/**
	 * Sets the referenced table for a relation.
	 *
	 * @param string $table The name of the table to be referenced.
	 *
	 * @return self Returns the current instance.
	 */
	public function on( string $table ): self {
		$this->referencedTable = $table;

		return $this;
	}

	/**
	 * Sets the action to be performed during an update operation on the foreign key.
	 *
	 * @param string $action The action to be performed during an update operation.
	 *
	 * @return self Returns the current instance for method chaining.
	 */
	public function onUpdate( string $action ): self {
		$this->onUpdate = strtoupper( $action );

		return $this;
	}

	/**
	 * Sets the delete action for the current instance.
	 *
	 * @param string $action The action to be performed on delete (e.g., CASCADE, SET NULL, RESTRICT).
	 *
	 * @return self Returns the current instance.
	 */
	public function onDelete( string $action ): self {
		$this->onDelete = strtoupper( $action );

		return $this;
	}

	/**
	 * Sets the "ON UPDATE" behavior to "CASCADE", ensuring that when a parent record is updated,
	 *
	 * @return self
	 */
	public function cascadeOnUpdate(): self {
		return $this->onUpdate( 'CASCADE' );
	}

	/**
	 * Sets the "ON DELETE" behavior to "CASCADE", ensuring that when a parent record is deleted,
	 * all associated child records are also deleted automatically.
	 *
	 * @return self
	 */
	public function cascadeOnDelete(): self {
		return $this->onDelete( 'CASCADE' );
	}

	/**
	 * Sets the update action to 'RESTRICT'.
	 *
	 * @return self Returns the current instance for method chaining.
	 */
	public function restrictOnUpdate(): self {
		return $this->onUpdate( 'RESTRICT' );
	}

	/**
	 * Sets the delete action to 'RESTRICT'.
	 *
	 * @return self
	 */
	public function restrictOnDelete(): self {
		return $this->onDelete( 'RESTRICT' );
	}

	/**
	 *
	 * Configures the database behavior to set the value to null upon deletion of a related record.
	 *
	 * @return self Returns the current instance for method chaining.
	 */
	public function nullOnDelete(): self {
		return $this->onDelete( 'SET NULL' );
	}

	/**
	 * Sets the name.
	 *
	 * @param string $name The name to set.
	 *
	 * @return self Returns the current instance.
	 */
	public function name( string $name ): self {
		$this->name = $name;

		return $this;
	}

	/**
	 * Returns the constraint name (explicit or auto-generated).
	 *
	 * @return string|null The constraint name, or null if references are not set.
	 */
	public function getConstraintName(): ?string {
		if ( $this->name ) {
			return $this->name;
		}

		if ( ! $this->referencedTable || empty( $this->referencedColumns ) ) {
			return null;
		}

		return $this->generateName();
	}

	/**
	 * The constraint's parts, each checked, for Schema::addForeignKeys() to bind:
	 * names go in through %i, the referential actions pick one of the fixed
	 * ON_UPDATE_SQL / ON_DELETE_SQL fragments ('' = none).
	 *
	 * @return array{name: string, columns: string[], table: string, references: string[], on_update: string, on_delete: string}
	 * @throws Exception If the referenced table or columns are not properly defined.
	 */
	public function parts(): array {
		global $wpdb;

		if ( ! $this->referencedTable || empty( $this->referencedColumns ) ) {
			throw new Exception( 'Foreign key must reference a table and columns' );
		}

		$name            = $this->name ?: $this->generateName(); //phpcs:ignore
		$referencedTable = $wpdb->prefix . $this->referencedTable;
		foreach ( array_merge( array( $name, $referencedTable ), $this->columns, $this->referencedColumns ) as $identifier ) {
			if ( ! is_string( $identifier ) || ! preg_match( '/^[A-Za-z0-9_]{1,64}$/', $identifier ) ) {
				throw new Exception( 'Foreign key names must be plain identifiers' );
			}
		}
		$on_update = strtoupper( (string) $this->onUpdate );
		$on_delete = strtoupper( (string) $this->onDelete );
		if ( ! isset( self::ON_UPDATE_SQL[ $on_update ], self::ON_DELETE_SQL[ $on_delete ] ) ) {
			throw new Exception( 'Unknown foreign key action' );
		}

		return array(
			'name'       => $name,
			'columns'    => array_values( $this->columns ),
			'table'      => $referencedTable,
			'references' => array_values( $this->referencedColumns ),
			'on_update'  => $on_update,
			'on_delete'  => $on_delete,
		);
	}

	/**
	 * Generates a default name for the foreign key constraint based on the columns and referenced table.
	 *
	 * @return string The generated name based on the columns and the referenced table.
	 */
	private function generateName(): string {
		return 'fk_' . implode( '_', $this->columns ) . '_' . $this->referencedTable;
	}
}
