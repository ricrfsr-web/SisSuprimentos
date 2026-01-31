<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Suprimento;

class CheckSuprimentos extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'suprimentos:check';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Verifica suprimentos e marca como em_prestacao quando o período ou prazo tiver passado';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Iniciando checagem de suprimentos...');
        $count = 0;

        $suprimentos = Suprimento::all();
        foreach ($suprimentos as $s) {
            if ($s->checkAndMarkPrestacao()) {
                $this->info("Suprimento #{$s->id} marcado como em_prestacao");
                $count++;
            }
        }

        $this->info("Fim. Total atualizado: {$count}");
        return 0;
    }
}
