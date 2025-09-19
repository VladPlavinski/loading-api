<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Loader;

class LoadRemote extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:load-remote';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Loading data from remote server';

    private $entities = [
        'income',
        'stock',
        'sale',
        'order',
    ];
    private $currentEntity;
    private $currentLoader;

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try{
            foreach ($this->entities as $entity){
                $this->currentEntity = $entity;
                $this->saveEntityData();
            }
            echo "Done!\n";
        }catch (\Exception $e){
            echo $e->getMessage()."\n";
        }
    }

    private function saveEntityData(): void
    {
        $this->currentLoader = new Loader($this->currentEntity);
        while(!$this->currentLoader->isDone()) {
            $page = $this->currentLoader->getPage();
            $this->loadPage();
            $this->saveData();
            $this->currentLoader->updateUri(++$page);
        }
    }

    private function loadPage(): void
    {
        $this->currentLoader->loadRawData();
        $page = $this->currentLoader->getPage();
        echo "Data loaded for $this->currentEntity page $page in ".$this->currentLoader->getLastPage()." pages\n";
    }

    private function saveData(): void
    {
        $data = $this->currentLoader->getData();
        $startTime = microtime(true);
        foreach ($data as $datum){
            app($this->currentEntity)::create($datum);
        }
        $endTime = microtime(true);
        $workTime = number_format($endTime-$startTime, 3);
        echo "Data saved in $workTime seconds \n";
    }
}
