<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class MigrateSqliteToMysql extends Command
{
    /**
     * One-time cutover helper: copies every row from the old SQLite
     * database file into the MySQL connection configured in .env,
     * preserving primary keys so existing relations/URLs keep working.
     *
     * Run this on the server, after `php artisan migrate --force` has
     * created the (empty) MySQL schema, and before removing the old
     * database/database.sqlite file.
     */
    protected $signature = 'app:migrate-sqlite-to-mysql
        {--sqlite-path= : Path to the source SQLite file (defaults to database/database.sqlite)}
        {--force : Run without the interactive confirmation}';

    protected $description = 'Copy all data from the legacy SQLite database into the configured MySQL database';

    /**
     * Order matters only for readability here — foreign key checks are
     * disabled for the duration of the copy, so dependency order is not
     * required.
     */
    private const TABLES = [
        'users',
        'events',
        'donations',
        'submissions',
        'blog_posts',
        'media',
        'page_contents',
        'sponsor_logos',
        'testimonials',
        'program_images',
    ];

    public function handle(): int
    {
        if (config('database.default') !== 'mysql') {
            $this->error('DB_CONNECTION is not "mysql" — check your .env before running this.');

            return self::FAILURE;
        }

        $sqlitePath = $this->option('sqlite-path') ?: database_path('database.sqlite');

        if (! file_exists($sqlitePath)) {
            $this->error("SQLite file not found at {$sqlitePath}");

            return self::FAILURE;
        }

        config(['database.connections.sqlite_legacy' => [
            'driver' => 'sqlite',
            'database' => $sqlitePath,
            'prefix' => '',
            'foreign_key_constraints' => false,
        ]]);

        $counts = [];
        foreach (self::TABLES as $table) {
            $counts[$table] = DB::connection('sqlite_legacy')->table($table)->count();
        }

        $this->table(['Table', 'Rows to copy'], collect($counts)->map(fn ($n, $t) => [$t, $n])->values());

        if (! $this->option('force') && ! $this->confirm('This will TRUNCATE each MySQL table above and replace it with the SQLite data. Continue?')) {
            $this->warn('Aborted — no changes made.');

            return self::SUCCESS;
        }

        DB::connection('mysql')->statement('SET FOREIGN_KEY_CHECKS=0');

        foreach (self::TABLES as $table) {
            $rows = DB::connection('sqlite_legacy')->table($table)->orderBy('id')->get();
            $destinationColumns = DB::connection('mysql')->getSchemaBuilder()->getColumnListing($table);

            DB::connection('mysql')->table($table)->truncate();

            foreach ($rows->chunk(200) as $chunk) {
                DB::connection('mysql')->table($table)->insert(
                    $chunk->map(fn ($row) => array_intersect_key((array) $row, array_flip($destinationColumns)))->all()
                );
            }

            if ($rows->isNotEmpty() && isset($rows->first()->id)) {
                $nextId = $rows->max('id') + 1;
                DB::connection('mysql')->statement("ALTER TABLE `{$table}` AUTO_INCREMENT = {$nextId}");
            }

            $this->info("{$table}: copied {$rows->count()} row(s)");
        }

        DB::connection('mysql')->statement('SET FOREIGN_KEY_CHECKS=1');

        $this->newLine();
        $this->info('Done. Verify the site, then remove database/database.sqlite from the server.');

        return self::SUCCESS;
    }
}
