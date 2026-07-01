<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class DbStatus extends Command
{
    protected $signature = 'ipp:db-status';

    protected $description = 'Show DB connection details and article counts (compare with HeidiSQL)';

    public function handle(): int
    {
        $connection = config('database.default');
        $config = config('database.connections.'.$connection);

        $identity = DB::selectOne('
            SELECT
                DATABASE() AS database_name,
                USER() AS mysql_user,
                @@hostname AS hostname,
                @@port AS port,
                @@version AS version
        ');

        $this->info('Laravel is connected to:');
        $this->table(
            ['Setting', 'Value'],
            [
                ['DB_CONNECTION', $connection],
                ['DB_HOST (.env)', $config['host'] ?? ''],
                ['DB_PORT (.env)', $config['port'] ?? ''],
                ['DB_DATABASE (.env)', $config['database'] ?? ''],
                ['DB_USERNAME (.env)', $config['username'] ?? ''],
                ['DATABASE() (active)', $identity->database_name],
                ['USER() (active)', $identity->mysql_user],
                ['@@hostname', $identity->hostname],
                ['@@port', $identity->port],
                ['@@version', $identity->version],
            ]
        );

        $total = DB::table('articles')->count();
        $this->line("articles COUNT(*): {$total}");

        $categories = DB::table('articles')
            ->select('category', DB::raw('count(*) as total'))
            ->groupBy('category')
            ->get();

        if ($categories->isEmpty()) {
            $this->warn('No rows in articles table on this connection.');
        } else {
            $this->table(['category', 'count'], $categories->map(fn ($r) => [(string) $r->category, $r->total])->all());
            $this->line('Sample rows:');
            $this->table(
                ['id', 'title', 'category'],
                DB::table('articles')->select('id', 'title', 'category')->limit(5)->get()
                    ->map(fn ($r) => [$r->id, $r->title, $r->category])->all()
            );
        }

        $status = DB::selectOne("SHOW TABLE STATUS FROM `{$identity->database_name}` LIKE 'articles'");
        if ($status) {
            $this->line("SHOW TABLE STATUS Rows (InnoDB estimate): {$status->Rows}, Auto_increment: {$status->Auto_increment}");
            if ((int) $status->Rows > 0 && $total === 0) {
                $this->warn('InnoDB stats suggest rows existed; table may be empty after delete or import was rolled back.');
            }
        }

        $openTrx = DB::selectOne('SELECT COUNT(*) AS c FROM information_schema.innodb_trx');
        if ($openTrx && (int) $openTrx->c > 0) {
            $this->warn("Open InnoDB transactions: {$openTrx->c} — commit or rollback in HeidiSQL if import is pending.");
        }

        $this->newLine();
        $this->line('Run this same query in HeidiSQL on the session where you see articles:');
        $this->line("  SELECT DATABASE(), USER(), @@hostname, @@port, COUNT(*) FROM articles;");

        return self::SUCCESS;
    }
}
