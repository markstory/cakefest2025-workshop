<?php
declare(strict_types=1);

namespace App\Command;

use Authentication\AuthenticationService;
use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;
use Cake\Database\Schema\TableSchema;
use Cake\Datasource\ConnectionManager;
use Cake\Mailer\Mailer;
use Cake\View\View;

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

        // Database Improvements //

        // Query optimizer hints (MySQL)
        $table = $this->fetchTable('Users');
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
        /** @var \Cake\Database\Schema\TableSchema $schema */
        $schema = $dialect->describe('emails');

        // Access indexes as objects
        $index = $schema->index('is_verified');
        debug($index->getColumns());

        // Same for foreign keys and unique keys
        $fk = $schema->constraint('user_id_fk');
        $unique = $schema->constraint('email_unique_idx');

        // And for columns
        $col = $schema->column('email');

        // Column, Constraint and Index objects can be converted to arrays
        debug([$col->toArray(), $fk->toArray(), $unique->toArray()]);

        // Unfortunately, you can't add Index, Column, Constraint objects back
        // into TableSchema :( That will come in 6.0

        // New lower level APIs for interacting with schema
        $tableExists = $dialect->hasTable('emails');
        $keyExists = $dialect->hasForeignKey('stores', name: 'owner_fk');
        $indexExists = $dialect->hasIndex('emails', name: 'is_verified');
        $columnExists = $dialect->hasColumn('emails', 'is_verified');
        debug([$tableExists, $keyExists, $indexExists, $columnExists]);

        // These methods bring in good ideas from migrations.
        // They will also help maintain compatibility with migrations.

        // Console Improvements //

        // FrankenPHP support in local server
        // > bin/cake server --frankenphp

        // FrankenPHP is a go/caddy application server that fills
        // the same role as PHP-FPM & nginx as an application server.
        // FrankenPHP is great for containerized environments,
        // and it should be operated behind a webserver


        // TreeHelper
        // Ideal for outputing tree shaped structures like filesystem trees, or object graphs.
        $tree = [
            'one',
            'two' => [
                'two_1' => ['two_1_1', 'two_1_2'],
                'two_2' => ['two_2_1', 'two_2_2'],
            ],
        ];
        $io->helper('Tree')->output($tree);
        /*
        '├── one',
        '└── two',
        '    ├── two_1',
        '    │   ├── two_1_1',
        '    │   └── two_1_2',
        '    └── two_2',
        '        ├── two_2_1',
        '        └── two_2_2',
        */


        // Email //

        // addAttachment() gives a fluent interface for adding attachments incrementally.
        $mailer = new Mailer();
        $mailer->addAttachment('path/to/attachment.jpg', name: 'photo.jpg', mimetype: 'image/jpeg');

        // View Helpers //
        $view = new View();
        $view->loadHelper('Form');
        $view->loadHelper('Html');

        // Same as postLink() but uses a simulated DELETE request instead.
        $view->Form->deleteLink(...);

        // script blocks now support simple script tags
        // enabling syntax highlighting and LSP for inline scripts.
        $view->Html->scriptStart();
        ?>
        <script>
        alert('hello');
        </script>
        <?php
        $view->Html->scriptEnd();

        // Create a Javascript import map for ES6 modules
        // I'll demo this later.
        $view->Html->importMap($map);

        // Authentication improvements //
        $authentication = new AuthenticationService();

        // Shared Identifiers are deprecated
        // Don't do this anymore.
        $authentication->loadIdentifier('Authentication.Password');

        // Instead define an identifier with the Authenticator
        $authentication->loadAuthenticator('Authentication.Session', [
            'identifier' => 'Authentication.Password',
        ]);

        // PrimaryKeySessionAuthenticator
        // Instead of storing the username and/or password in the session, only
        // the primary key is stored. On each request the record is reloaded,
        // avoiding problems with stale entities in sessions.
        $authentication->loadAuthenticator('Authentication.PrimaryKeySession', [
            'identifier' => 'Authentication.Password',
        ]);

        // unauthenticatedRedirect as a URL array
        $authentication->setConfig('unauthenticatedRedirect', [
            '_name' => 'users:login',
        ]);

        // Migrations //

        // Migrations now uses cakephp/database for all of its schema reflection and generation.
        // The APIs between migrations and the database package are now the same.
        function up(): void
        {
            $this->table('locations')
                ->addColumn('location_point', 'point', [
                    'default' => null,
                    'null' => false,
                ])
                ->addColumn('delivery_area', 'polygon', [
                    'default' => null,
                    'null' => true,
                ])
                ->addColumn('opening_year', 'year')
                ->save();
        }
    }
}
