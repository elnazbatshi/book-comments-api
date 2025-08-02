<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\ApiController;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReportRequest;
use App\Services\ReportService;
use Illuminate\Http\Request;

class ReportController extends ApiController
{
    protected $reportService;
    public function __construct(ReportService $reportService)
    {
        $this->reportService=$reportService;
    }
    /**
     *store Report for Book/Comment
     * @bodyParam reportable_id integer required آیدی مدل مورد نظر برای گزارش‌دهی.
     * @bodyParam reportable_type string required نام کامل کلاس مدل (مثال: App\Models\Comment).
     */
    public function store(StoreReportRequest $request)
    {
      $report=$this->reportService->createReport($request->validated());
      return $this->responseSuccess($report,'گزارش شما ثبت شد .',201);
    }
}
