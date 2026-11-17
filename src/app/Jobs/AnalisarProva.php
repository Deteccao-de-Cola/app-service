<?php

namespace App\Jobs;

use App\Models\Processamento;
use App\Services\MigracaoRespostas;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class AnalisarProva implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $tries = 1;
    public int $timeout = 1260;
    public bool $failOnTimeout = true;

    public function __construct(
        public Processamento $processamento,
        public string $metric = 'both',
    ) {
    }

    public function handle(): void
    {
        $this->processamento->update(['status' => 'processando', 'iniciado_em' => now()]);

        $prova = $this->processamento->prova;

        MigracaoRespostas::execute($prova->idProva);

        $response = Http::timeout(1200)->get(
            'http://detection-service:8000/api/comparison/compare',
            ['examId' => $prova->idProva, 'metric' => $this->metric]
        );

        $response->throw();

        DB::transaction(function () use ($prova, $response) {
            $prova->ultimaAnalise = $response->body();
            $prova->save();

            $this->processamento->update(['status' => 'concluido', 'concluido_em' => now()]);
        });
    }

    public function failed(?\Throwable $e): void
    {
        $this->processamento->update(['status' => 'falhou', 'erro' => $e?->getMessage()]);
    }

}
