<?php

namespace App;

use Illuminate\Support\Carbon;
use \Illuminate\Support\Uri;

class Loader
{
    private $basePath;
    private $pastDate;
    private $uri;
    private $currentDate;
    private $currentPath;
    private $currentQuery;
    private $entity;
    private $page = 1;
    private $limit = 500;
    private $lastPage;
    private $rawData;
    /**
     * Create a new class instance.
     */
    public function __construct(string $entity)
    {
        $this->entity = $entity;
        $this->currentDate = Carbon::now()->format('Y-m-d');
        $this->pastDate = env('REMOTE_START_DATE');
        $this->basePath = env('REMOTE_START_PATH');
        $this->buildUri();
    }

    private function buildUri(): void
    {
        if($this->currentPath == ''){
            $this->buildPath();
        }
        $this->buildQuery();
        $this->uri = Uri::of(env('REMOTE_HOST'))
            ->withPort(env('REMOTE_ACCESS_PORT'))
            ->withPath($this->currentPath)
            ->withQuery($this->currentQuery);
    }

    private function buildPath(): void
    {
        $entityPath = app($this->entity)->getTable();
        $this->currentPath = $this->basePath.$entityPath;
    }

    private function buildQuery(): void
    {
        $this->currentQuery = array_merge(
            $this->buildAdditionalQuery(),
            $this->buildBaseQuery(),
        );
    }

    private function buildBaseQuery(): array
    {
        return [
            'limit' => $this->limit,
            'page' => $this->page,
            'key' => env('REMOTE_PRIVATE_KEY')
        ];
    }

    private function buildAdditionalQuery(): array
    {
        $additionalQuery = app($this->entity)->getAdditionalData();
        array_walk($additionalQuery, fn(string &$value) => $value == 'past' ? $value = $this->pastDate : $value = $this->currentDate);
        return $additionalQuery;
    }

    public function loadRawData(): void
    {
        $this->rawData = json_decode(file_get_contents($this->getUri()), true);
        if((int)$this->lastPage === 0){
            $this->setLastPageFromMeta();
        }
    }

    private function getUri(): string
    {
        return $this->uri->value();
    }

    private function setLastPageFromMeta(): void
    {
        $this->lastPage = $this->getMeta()['last_page'];
    }

    private function getMeta(): array
    {
        return $this->rawData['meta'];
    }

    public function getData(): array
    {
        return $this->rawData['data'];
    }

    public function updateUri(int $page, int $limit = null): void
    {
        $this->setPage($page);
        if($limit !== null) $this->setLimit($limit);
        $this->buildUri();
    }

    public function getPage(): int
    {
        return $this->page;
    }

    private function setPage(int $page): void
    {
        $this->page = $page > 0 ? $page : 1;
    }

    public function getLastPage(): int
    {
        return $this->lastPage;
    }

    private function setLimit(int $limit): void{
        $this->limit = $limit > 0 && $limit <= 500 ? $limit : 500;;
    }

    public function isDone(): bool
    {
        return (int)$this->lastPage !== 0 && $this->page > $this->lastPage;
    }
}
