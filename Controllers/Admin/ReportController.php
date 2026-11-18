<?php

namespace App\Apps\NiurenBoxcode\Controllers\Admin;

use App\Apps\NiurenBoxcode\Helpers\NotificationHelper;
use App\Apps\NiurenBoxcode\Helpers\ResponseTrait;
use App\Apps\NiurenBoxcode\Models\Report;
use App\Apps\NiurenBoxcode\Models\ReportAppeal;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

/**
 * 盒码 · 举报管理
 */
class ReportController extends Controller
{
    use ResponseTrait;
    /**
     * 举报列表页
     */
    public function index()
    {
        return view('niuren.boxcode::Admin.report.index');
    }

    /**
     * 举报详情页
     */
    public function show($id)
    {
        $report = Report::with('software')->find($id);
        if (! $report) {
            abort(404, '举报不存在');
        }

        return view('niuren.boxcode::Admin.report.show', compact('report'));
    }

    /**
     * 举报分页列表
     */
    public function list(Request $request)
    {
        $query = Report::query();

        if ($request->filled('keyword')) {
            $keyword = trim($request->input('keyword'));
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                    ->orWhereHas('software', function ($sq) use ($keyword) {
                        $sq->where('name', 'like', "%{$keyword}%");
                    });
            });
        }

        if ($request->filled('report_type')) {
            $query->where('report_type', (int) $request->input('report_type'));
        }

        if ($request->filled('handle_status') && $request->input('handle_status') !== '') {
            $query->where('handle_status', (int) $request->input('handle_status'));
        }

        $list = $query->orderByDesc('id')->paginate($request->integer('limit', 20));

        $items = $list->getCollection()->map(function ($item) {
            return [
                'id' => $item->id,
                'user_id' => $item->user_id,
                'software_id' => $item->software_id,
                'report_type' => $item->report_type,
                'title' => $item->title,
                'handle_status' => $item->handle_status,
                'penalty_level' => $item->penalty_level,
                'create_time' => $item->create_time?->format('Y-m-d H:i:s'),
                'handle_time' => $item->handle_time?->format('Y-m-d H:i:s'),
            ];
        })->values();

        return $this->apiTable($items, $list->total());
    }

    /**
     * 举报详情
     */
    public function detail($id)
    {
        $report = Report::with('software')->find($id);
        if (! $report) {
            return $this->apiError(40401, '举报不存在');
        }

        return $this->apiSuccess([
            'id' => $report->id,
            'user_id' => $report->user_id,
            'software_id' => $report->software_id,
            'software_name' => $report->software?->name ?? '',
            'report_type' => $report->report_type,
            'title' => $report->title,
            'description' => $report->description,
            'evidence' => json_decode($report->evidence ?? '[]', true) ?: [],
            'handle_status' => $report->handle_status,
            'penalty_level' => $report->penalty_level,
            'handle_remark' => $report->handle_remark,
            'create_time' => $report->create_time?->format('Y-m-d H:i:s'),
            'handle_time' => $report->handle_time?->format('Y-m-d H:i:s'),
        ]);
    }

    /**
     * 处理举报
     */
    public function handle(Request $request, $id)
    {
        $request->validate([
            'penalty_level' => 'required|in:0,1,2,3,4',
            'handle_remark' => 'required|string|max:500',
        ]);

        $report = Report::with('software')->find($id);
        if (! $report) {
            return $this->apiError(40401, '举报不存在');
        }

        if ($report->handle_status === 2) {
            return $this->apiError(40902, '该举报已处理');
        }

        $report->update([
            'handle_status' => (int) $request->input('penalty_level') === 0 ? 3 : 2,
            'penalty_level' => (int) $request->input('penalty_level'),
            'handle_remark' => $request->input('handle_remark'),
            'handle_user_id' => auth()->id(),
            'handle_time' => now()->format('Y-m-d H:i:s'),
        ]);

        // 发送举报处理通知（通知举报人）
        $penaltyMap = [
            0 => '不予处理',
            1 => '警告',
            2 => '扣除信用分',
            3 => '限制功能',
            4 => '封禁账号',
        ];
        $penaltyText = $penaltyMap[$request->input('penalty_level')] ?? '已处理';
        $resultText = "处理结果：{$penaltyText}。{$request->input('handle_remark')}";
        NotificationHelper::sendReportResult($report->user_id, $report->software?->name ?? '未知软件', $resultText);

        return $this->apiSuccess(null, '举报已处理');
    }

    /**
     * 申诉列表
     */
    public function appealList(Request $request)
    {
        $query = ReportAppeal::with('report');

        if ($request->filled('report_id')) {
            $query->where('report_id', (int) $request->input('report_id'));
        }

        if ($request->filled('review_status') && $request->input('review_status') !== '') {
            $query->where('review_status', $request->input('review_status'));
        }

        $list = $query->orderByDesc('id')->paginate($request->integer('limit', 20));

        $items = $list->getCollection()->map(function ($item) {
            return [
                'id' => $item->id,
                'report_id' => $item->report_id,
                'user_id' => $item->user_id,
                'title' => $item->title,
                'review_status' => $item->review_status,
                'create_time' => $item->create_time?->format('Y-m-d H:i:s'),
                'review_time' => $item->review_time?->format('Y-m-d H:i:s'),
            ];
        })->values();

        return $this->apiTable($items, $list->total());
    }

    /**
     * 处理申诉
     */
    public function reviewAppeal(Request $request, $id)
    {
        $request->validate([
            'review_status' => 'required|in:1,2',
            'review_remark' => 'required|string|max:500',
        ]);

        $appeal = ReportAppeal::find($id);
        if (! $appeal) {
            return $this->apiError(40401, '申诉不存在');
        }

        $appeal->update([
            'review_status' => $request->input('review_status'),
            'review_remark' => $request->input('review_remark'),
            'review_user_id' => auth()->id(),
            'review_time' => now()->format('Y-m-d H:i:s'),
        ]);

        return $this->apiSuccess(null, '申诉已处理');
    }
}