<?php

namespace App\Apps\NiurenBoxcode\Controllers\Admin;

use App\Apps\NiurenBoxcode\Helpers\ResponseTrait;
use App\Apps\NiurenBoxcode\Models\Category;
use App\Apps\NiurenBoxcode\Models\Developer;
use App\Apps\NiurenBoxcode\Models\DeveloperApplication;
use App\Apps\NiurenBoxcode\Models\Report;
use App\Apps\NiurenBoxcode\Models\Software;
use App\Http\Controllers\Controller;

/**
 * 盒码 · 后台仪表盘
 */
class DashboardController extends Controller
{
    use ResponseTrait;
    /**
     * 仪表盘首页
     */
    public function index()
    {
        $stats = [
            'software_total' => Software::count(),
            'software_pending' => Software::where('audit_status', 0)->count(),
            'software_published' => Software::where('audit_status', 1)->count(),
            'category_total' => Category::count(),
            'developer_total' => Developer::count(),
            'application_pending' => DeveloperApplication::where('review_status', 0)->count(),
            'report_pending' => Report::where('handle_status', 0)->count(),
        ];

        return view('niuren.boxcode::Admin.dashboard.index', compact('stats'));
    }

    /**
     * 仪表盘统计概览
     */
    public function overview()
    {
        return $this->apiSuccess([
            'software_total' => Software::count(),
            'software_pending' => Software::where('audit_status', 0)->count(),
            'software_published' => Software::where('audit_status', 1)->count(),
            'category_total' => Category::count(),
            'developer_total' => Developer::count(),
            'application_pending' => DeveloperApplication::where('review_status', 0)->count(),
            'report_pending' => Report::where('handle_status', 0)->count(),
        ]);
    }
}