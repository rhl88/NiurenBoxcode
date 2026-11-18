<?php

namespace App\Apps\NiurenBoxcode\Helpers;

use App\Http\Responses\ApiResponse;

/**
 * 盒码应用统一响应 Trait
 * 封装框架 ApiResponse，保持与前端 JS 的 msg 字段兼容
 */
trait ResponseTrait
{
    /**
     * 操作成功响应
     */
    protected function apiSuccess(mixed $data = null, string $msg = 'success'): \Illuminate\Http\JsonResponse
    {
        $resp = ApiResponse::success($data, $msg);

        return response()->json([
            'code'      => $resp['code'],
            'msg'       => $resp['message'],
            'data'      => $resp['data'],
            'timestamp' => $resp['timestamp'],
        ]);
    }

    /**
     * 操作失败响应
     *
     * @param int $code 五位业务错误码（如 40401/42201/50001），与框架 ApiResponse 保持一致
     */
    protected function apiError(int $code, string $msg, mixed $data = null): \Illuminate\Http\JsonResponse
    {
        $resp = ApiResponse::error($code, $msg, $data);

        return response()->json([
            'code'      => $resp['code'],
            'msg'       => $resp['message'],
            'data'      => $resp['data'],
            'timestamp' => $resp['timestamp'],
        ]);
    }

    /**
     * Layui Table 列表响应（兼容 Layui 表格数据格式）
     */
    protected function apiTable($items, int $total, string $msg = ''): \Illuminate\Http\JsonResponse
    {
        return response()->json([
            'code'      => 0,
            'msg'       => $msg,
            'count'     => $total,
            'data'      => $items,
            'timestamp' => time(),
        ]);
    }

    /**
     * 分页列表响应（前台/用户端，非 Layui 表格）
     */
    protected function apiPaginate($items, int $total, int $currentPage = 1, int $lastPage = 1): \Illuminate\Http\JsonResponse
    {
        return response()->json([
            'code'         => 0,
            'data'         => $items,
            'total'        => $total,
            'current_page' => $currentPage,
            'last_page'    => $lastPage,
            'timestamp'    => time(),
        ]);
    }
}