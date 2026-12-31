<?php

namespace App\Console\Commands;

use App\Models\Fonte;
use App\Models\Santo;
use Carbon\Carbon;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Date;
use Override;

class ImportaFileCathopediaCommand extends Command
{
    #[Override]
    protected $signature = 'importa:file-cathopedia {file}';

    #[Override]
    protected $description = 'Carica i dati da un file del formato DATA\nNome,Descrizione';

    public function handle(): int
    {
        $file = $this->argument('file');

        $this->info('Caricamento da '.$file);

        $fonte = Fonte::query()->firstOrCreate([
            'nome' => 'Cathopedia',
            'url' => 'https://it.cathopedia.org/wiki/Cathopedia:Pagina_principale',
            'note' => 'Wikipedia Cattolica',
        ]);

        try {
            $file = fopen($file, 'r');

            $giornoAttuale = 0;
            $meseAttuale = 0;
            while (($line = fgets($file)) !== false) {
                $line = rtrim($line, "\r\n");
                if (ctype_digit(substr($line, 0, 1))) {
                    $dataTime = self::convertiDataItalianoInDateTime($line);
                    if ($dataTime) {
                        $giornoAttuale = $dataTime->day;
                        $meseAttuale = $dataTime->month;
                    } else {
                        $this->error('Non è possibile trasformare la data '.$line);
                    }
                } else {
                    $parti = str($line)
                        ->remove(';')
                        ->explode(',');
                    $nome = $parti[0];
                    $descrizione = $parti->slice(1)->join(', ');
                    Santo::query()->create([
                        'nome' => $nome,
                        'note' => $descrizione,
                        'fonte_id' => $fonte->id,
                        'giorno' => $giornoAttuale,
                        'mese' => $meseAttuale,
                    ]);
                }
            }
            fclose($file);
        } catch (Exception $e) {
            $this->error('Impossibile aprire il file. Errore: '.$e->getMessage());

            return self::FAILURE;
        }

        return self::SUCCESS;
    }

    public static function convertiDataItalianoInDateTime($dataItaliano): ?Carbon
    {
        $mesiItalianoInglese = [
            'gennaio' => 'January',
            'febbraio' => 'February',
            'marzo' => 'March',
            'aprile' => 'April',
            'maggio' => 'May',
            'giugno' => 'June',
            'luglio' => 'July',
            'agosto' => 'August',
            'settembre' => 'September',
            'ottobre' => 'October',
            'novembre' => 'November',
            'dicembre' => 'December',
        ];

        $partiData = explode(' ', (string) $dataItaliano);

        if (count($partiData) == 2) {
            if (array_key_exists($partiData[1], $mesiItalianoInglese)) {
                $partiData[1] = $mesiItalianoInglese[$partiData[1]];
                $dataInglese = implode(' ', $partiData);

                // Anno bisestile fisso, altrimenti il 29 febbraio diventerebbe 1 marzo
                return Date::createFromFormat('j F Y', $dataInglese.' 2024');
            }
        }

        return null;
    }
}
