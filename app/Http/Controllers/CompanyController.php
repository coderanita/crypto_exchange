<?php

namespace App\Http\Controllers;

use App\Services\CompanySettings;
class CompanyController extends Controller
{
    protected $companyData;

    public function __construct(CompanySettings $settings)
    {
        $this->companyData = $settings->get();
    }
}
