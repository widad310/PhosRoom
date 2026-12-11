<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Stichoza\GoogleTranslate\GoogleTranslate;

class TranslateGoogleFree extends Command
{
    protected $signature = 'translate:googlefree {file} {--from=fr} {--to=en}';
    protected $description = 'Traduire un fichier langue Laravel via Google Translate (libre)';

    public function handle()
    {
        $file = $this->argument('file');
        $from = $this->option('from');
        $to = $this->option('to');

        $sourcePath = resource_path("lang/$from/{$file}.php");
        $targetPath = resource_path("lang/$to/{$file}.php");

        if (!file_exists($sourcePath)) {
            $this->error("Fichier source introuvable : $sourcePath");
            return;
        }

        if (!is_dir(resource_path("lang/$to"))) {
            mkdir(resource_path("lang/$to"), 0755, true);
        }

        $entries = include $sourcePath;
        $translated = [];

        $tr = new GoogleTranslate();
        $tr->setSource($from);
        $tr->setTarget($to);

        foreach ($entries as $key => $value) {
            if (is_array($value)) {
                $this->error("Clé \"$key\" contient un tableau, elle sera ignorée.");
                continue; // ou gérer récursivement si besoin
            }
        
            $this->info("Traduction de : \"$value\"...");
        
            try {
                $translatedText = $tr->translate($value);
                $translated[$key] = $translatedText;
            } catch (\Exception $e) {
                $this->error("Erreur de traduction pour : $value");
                $translated[$key] = $value;
            }
        }

        $output = "<?php\n\nreturn [\n";
        foreach ($translated as $k => $v) {
            $output .= "    '$k' => '" . addslashes($v) . "',\n";
        }
        $output .= "];\n";

        file_put_contents($targetPath, $output);
        $this->info("✅ Fichier traduit créé dans : $targetPath");
    }
}
