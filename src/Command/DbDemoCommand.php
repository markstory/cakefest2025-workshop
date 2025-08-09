<?php
declare(strict_types=1);

namespace App\Command;

use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;
use Cake\Database\Schema\TableSchema;
use Cake\Datasource\ConnectionManager;

/**
 * DbDemo command.
 */
class DbDemoCommand extends Command
{
    /**
     * The name of this command.
     *
     * @var string
     */
    protected string $name = 'db_demo';

    /**
     * Get the default command name.
     *
     * @return string
     */
    public static function defaultName(): string
    {
        return 'db_demo';
    }

    /**
     * Get the command description.
     *
     * @return string
     */
    public static function getDescription(): string
    {
        return 'Database improvement demo';
    }

    /**
     * Hook method for defining this command's option parser.
     *
     * @see https://book.cakephp.org/5/en/console-commands/commands.html#defining-arguments-and-options
     * @param \Cake\Console\ConsoleOptionParser $parser The parser to be defined
     * @return \Cake\Console\ConsoleOptionParser The built parser.
     */
    public function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        return parent::buildOptionParser($parser)
            ->setDescription(static::getDescription());
    }

    /**
     * Implement this method with your command's logic.
     *
     * @param \Cake\Console\Arguments $args The command arguments.
     * @param \Cake\Console\ConsoleIo $io The console io
     * @return int|null|void The exit code or null for success
     */
    public function execute(Arguments $args, ConsoleIo $io)
    {
        $table = $this->fetchTable('Users');

        // Query optimizer hints (MySQL)
        $query = $table->find()
            ->contain('Emails')
            ->optimizerHint(['BKA(emails)']);


        // New column types
        // Support depends on SQL dialect
        $table = new TableSchema('stores');
        $table
            ->addColumn('name', ['type' => 'string'])

            // Geometry types are available on MySQL and Postgres
            ->addColumn('location', ['type' => 'point'])
            ->addColumn('delivery_area', ['type' => 'polygon'])

            // Year is available on MySQL
            ->addColumn('established', ['type' => 'year'])

            // CIText is available on postgres
            ->addColumn('slug', ['type' => 'citext']);

        // Get a schema dialect to do some reflection
        /** @var \Cake\Database\Schema\SchemaDialect $dialect */
        $dialect = ConnectionManager::get('test')->getDriver()->schemaDialect();

        // Get a TableSchema instance
        $schema = $dialect->describe('emails');

        // Access indexes as objects
        $index = $schema->index('is_verified');

        // // This works on all sql dialects now.
        // $keyExists = $dialect->hasForeignKey('stores', name: 'owner_fk');

        // $ = $dialect->hasForeignKey('stores', name: 'owner_fk');
    }
}
