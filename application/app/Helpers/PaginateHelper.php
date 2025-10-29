<?php

namespace App\Helpers;

use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Pagination\LengthAwarePaginator;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class PaginateHelper extends Helper
{
    public int $perPage;
    public int $currentPage = 1;
    public int $lastPage = 1;
    public int $total = 0;
    public int $from = 0;
    public int $to = 0;
    public array $items = [];

    public function __construct($data)
    {
        parent::__construct();

        $this->initPerPage();

        $isThrowException = true;

        if ($data instanceof EloquentBuilder || $data instanceof QueryBuilder) {
            $data = $data->paginate($this->perPage);

            $isThrowException = false;
        }

        if ($data instanceof LengthAwarePaginator) {
            $this->currentPage = $data->currentPage();
            $this->lastPage = $data->lastPage();
            $this->total = $data->total();
            $this->from = $data->firstItem();
            $this->to = $data->lastItem();
            $this->items = $data->items();

            $isThrowException = false;
        }

        if ($data instanceof PaginateHelper) {
            $paginate = $data->getPaginationData();
            $this->perPage = $paginate['per_page'];
            $this->currentPage = $paginate['current_page'];
            $this->lastPage = $paginate['last_page'];
            $this->total = $paginate['total'];
            $this->from = $paginate['from'];
            $this->to = $paginate['to'];
            $this->items = $data->getItems();

            $isThrowException = false;
        }

        if ($isThrowException) {
            throw new \Exception('PaginateHelper: $data must be an instance of PaginateHelper, EloquentBuilder, QueryBuilder or LengthAwarePaginator.');
        }
    }

    private function initPerPage(): void
    {
        $perPage = (int)config('system.settings_system_pagination_limits', 10);
        if (request()->has('per_page')) {
            $perPage = (int)request('per_page');
        }
        $this->perPage = $perPage;
    }

    public static function create($data): static
    {
        return new static($data);
    }

    public function getPaginationData(): array
    {
        return [
            'per_page' => $this->perPage,
            'current_page' => $this->currentPage,
            'last_page' => $this->lastPage,
            'total' => $this->total,
            'from' => $this->from,
            'to' => $this->to,
        ];
    }

    public function getItems(): array
    {
        return $this->items;
    }

    public function getPaginateHtml($placement = 'middle', $maxLinks = 5, $isOnlyData = false): string
    {
        return view('components.pagination', [
            'currentPage' => $this->currentPage,
            'totalPages'  => $this->lastPage,
            'maxLinks'    => $maxLinks,
            'placement'   => $placement,
            'onlyData'    => $isOnlyData
        ])->render();
    }
}
