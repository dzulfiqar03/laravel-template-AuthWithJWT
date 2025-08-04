<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class MakeService extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:service {name}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $name = $this->argument('name');

        $servicePath = app_path("Http/Services/{$name}.php");

        if (File::exists($servicePath)) {
            $this->error("Service {$name} already exists.");
            return;
        }

        if (!File::isDirectory(app_path('Http/Services'))) {
            File::makeDirectory(app_path('Http/Services'));
        }

        $stub = "<?php

namespace App\Services;

class {$name}
{
    // Implement your service methods here

    public function yourFunction()
    {
        
    
    }
}
";
        File::put($servicePath, $stub);

        $this->info("Service {$name} created successfully.");
    }
}
