<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\PortfolioDataService;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(PortfolioDataService $portfolioDataService): View
    {
        return view('pages.home', $portfolioDataService->getPublicPortfolioData());
    }
}
