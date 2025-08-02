<?php

namespace App\Services;

use App\Repositories\ReportRepository;

class ReportService
{
    /**
     * Create a new class instance.
     */
    protected $ReportRepository;

    public function __construct(ReportRepository $ReportRepository)
    {
        $this->ReportRepository = $ReportRepository;
    }

    public function createReport(array $data)
    {
        return $this->ReportRepository->create($data);
    }
}
