<?php

namespace App\Apps\NiurenBoxcode\Services;

use App\Apps\NiurenBoxcode\Models\Software;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * 盒码 · 统一搜索服务
 *
 * 多维度搜索、增强排序（Wilson评分/综合评分）、条件筛选
 */
class SearchService
{
    /** Wilson置信区间z值（95%置信度） */
    private const WILSON_Z = 1.96;

    /** 综合排序权重 */
    private const WEIGHT_DOWNLOADS = 0.35;
    private const WEIGHT_RATING = 0.35;
    private const WEIGHT_RELEVANCE = 0.30;

    /** 字段匹配权重（用于相关度评分） */
    private const FIELD_WEIGHT_NAME = 3;
    private const FIELD_WEIGHT_SUMMARY = 2;
    private const FIELD_WEIGHT_DESCRIPTION = 1;
    private const FIELD_WEIGHT_DEVELOPER = 2;
    private const FIELD_WEIGHT_TAG = 1;

    /**
     * 构建搜索查询
     *
     * @param array $params 搜索参数
     *   - keyword: string      搜索关键词
     *   - platform: string     平台筛选 (pc|mobile|web|other)
     *   - category_id: int     分类筛选
     *   - has_source_code: int 是否含源码 (0|1)
     *   - license: string      开源协议筛选
     *   - developer: string    开发者名称搜索
     *   - tag: string          标签搜索
     *   - order_by: string     排序方式 (default|latest|downloads|rating)
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public static function buildQuery(array $params)
    {
        $keyword = trim($params['keyword'] ?? '');
        $query = Software::published()->with(['category', 'developer', 'tags']);

        // 多维度关键词搜索
        if ($keyword !== '') {
            $query->where(function ($q) use ($keyword) {
                // 软件名称/简介/详情
                $q->where('app_niuren_boxcode_software.name', 'like', "%{$keyword}%")
                    ->orWhere('app_niuren_boxcode_software.summary', 'like', "%{$keyword}%")
                    ->orWhere('app_niuren_boxcode_software.description', 'like', "%{$keyword}%");

                // 开发者名称
                $q->orWhereHas('developer', function ($dq) use ($keyword) {
                    $dq->where('name', 'like', "%{$keyword}%");
                });

                // 标签名称
                $q->orWhereHas('tags', function ($tq) use ($keyword) {
                    $tq->where('tag_name', 'like', "%{$keyword}%");
                });
            });
        }

        // 平台筛选
        if (! empty($params['platform'] ?? '')) {
            $query->where('platform', $params['platform']);
        }

        // 分类筛选
        if (! empty($params['category_id'] ?? '')) {
            $query->where('category_id', (int) $params['category_id']);
        }

        // 源码筛选
        if (isset($params['has_source_code']) && $params['has_source_code'] !== '') {
            $query->where('has_source_code', (int) $params['has_source_code']);
        }

        // 开源协议筛选
        if (! empty($params['license'] ?? '')) {
            $query->where('open_source_license', $params['license']);
        }

        // 开发者筛选
        if (! empty($params['developer'] ?? '')) {
            $query->whereHas('developer', function ($dq) use ($params) {
                $dq->where('name', 'like', "%{$params['developer']}%");
            });
        }

        // 标签筛选
        if (! empty($params['tag'] ?? '')) {
            $query->whereHas('tags', function ($tq) use ($params) {
                $tq->where('tag_name', $params['tag']);
            });
        }

        // 排序
        $orderBy = $params['order_by'] ?? 'default';
        switch ($orderBy) {
            case 'latest':
                $query->orderByDesc('id');
                break;
            case 'downloads':
                $query->orderByDesc('download_count');
                break;
            case 'rating':
                // Wilson评分排序：评分人数多且评分高的优先
                $query->orderByRaw(self::wilsonScoreExpression() . ' DESC');
                break;
            default:
                // 综合排序：下载量 + Wilson评分 + 关键词相关度（LIKE参数绑定防注入）
                if ($keyword !== '') {
                    [$scoreSql, $scoreBindings] = self::compositeScoreExpression($keyword);
                    $query->orderByRaw($scoreSql . ' DESC', $scoreBindings);
                } else {
                    $query->orderByDesc('download_count')->orderByDesc('rating_avg');
                }
                break;
        }

        return $query;
    }

    /**
     * 执行分页搜索
     *
     * @param array $params 搜索参数
     * @param int   $perPage 每页数量
     * @return LengthAwarePaginator
     */
    public static function search(array $params, int $perPage = 12): LengthAwarePaginator
    {
        return self::buildQuery($params)->paginate($perPage);
    }

    /**
     * 获取搜索建议
     *
     * @param string $keyword 关键词
     * @param int    $limit   返回数量
     * @return array 格式 [{type: 'software'|'tag'|'developer', text: '...'}]
     */
    public static function suggest(string $keyword, int $limit = 8): array
    {
        if (trim($keyword) === '') {
            return [];
        }

        $suggestions = [];
        $remaining = $limit;

        // 软件名称建议（最多5条）
        $softwareNames = Software::published()
            ->where('name', 'like', "%{$keyword}%")
            ->limit(min(5, $remaining))
            ->pluck('name')
            ->toArray();

        foreach ($softwareNames as $name) {
            $suggestions[] = ['type' => 'software', 'text' => $name];
        }
        $remaining -= count($softwareNames);

        // 标签建议（最多3条）
        if ($remaining > 0) {
            $tagNames = \App\Apps\NiurenBoxcode\Models\SoftwareTag::query()
                ->where('tag_name', 'like', "%{$keyword}%")
                ->select('tag_name')
                ->distinct()
                ->limit(min(3, $remaining))
                ->pluck('tag_name')
                ->toArray();

            foreach ($tagNames as $tag) {
                $suggestions[] = ['type' => 'tag', 'text' => $tag];
            }
            $remaining -= count($tagNames);
        }

        // 开发者名称建议
        if ($remaining > 0) {
            $devNames = \App\Apps\NiurenBoxcode\Models\Developer::enabled()
                ->where('name', 'like', "%{$keyword}%")
                ->limit($remaining)
                ->pluck('name')
                ->toArray();

            foreach ($devNames as $dev) {
                $suggestions[] = ['type' => 'developer', 'text' => $dev];
            }
        }

        return $suggestions;
    }

    /**
     * 获取可选的开源协议列表
     *
     * @return array
     */
    public static function licenseOptions(): array
    {
        return Software::published()
            ->whereNotNull('open_source_license')
            ->where('open_source_license', '!=', '')
            ->select('open_source_license')
            ->distinct()
            ->orderBy('open_source_license')
            ->pluck('open_source_license')
            ->toArray();
    }

    /**
     * 判断当前数据库连接是否支持 MySQL 数学函数（GREATEST/SQRT/LOG10 等）
     *
     * SQLite（测试内存库）/PostgreSQL 不支持时自动降级为通用 SQL 表达式
     *
     * @return bool
     */
    private static function supportsMathFunctions(): bool
    {
        return (new Software())->getConnection()->getDriverName() === 'mysql';
    }

    /**
     * Wilson评分排序SQL表达式
     *
     * Wilson lower bound: (p + z²/2n - z*sqrt(p(1-p)/n + z²/4n²)) / (1 + z²/n)
     * 降权评分人数少的项目，防止1个5星评分超越100个4.5星
     *
     * 非MySQL驱动降级为：评分均值 × 样本量置信因子（同样实现"评分人数多且分高者优先"）
     *
     * @return string
     */
    private static function wilsonScoreExpression(): string
    {
        if (! self::supportsMathFunctions()) {
            return '(rating_avg * rating_count / (rating_count + 10.0))';
        }

        $z = self::WILSON_Z;
        $z2 = $z * $z;

        return <<<SQL
(
    (rating_avg / 5 + {$z2} / (2 * GREATEST(rating_count, 1))
     - {$z} * SQRT(
         (rating_avg / 5) * (1 - rating_avg / 5) / GREATEST(rating_count, 1)
         + {$z2} / (4 * GREATEST(rating_count, 1) * GREATEST(rating_count, 1))
     ))
    / (1 + {$z2} / GREATEST(rating_count, 1))
)
SQL;
    }

    /**
     * 综合评分排序SQL表达式（含绑定参数）
     *
     * 综合 = 下载量权重*log10归一化 + 评分权重*Wilson评分 + 相关度权重*字段匹配分
     * 关键词通过 LIKE ? 参数绑定传入，杜绝SQL注入；非MySQL驱动降级为饱和函数近似
     *
     * @param string $keyword 搜索关键词
     * @return array{0: string, 1: array} [SQL表达式, 绑定参数]
     */
    private static function compositeScoreExpression(string $keyword): array
    {
        $wd = self::WEIGHT_DOWNLOADS;
        $wr = self::WEIGHT_RATING;
        $wv = self::WEIGHT_RELEVANCE;

        $wn = self::FIELD_WEIGHT_NAME;
        $ws = self::FIELD_WEIGHT_SUMMARY;
        $wdsc = self::FIELD_WEIGHT_DESCRIPTION;

        // 下载量归一化（基础分0~1）：MySQL用log10，其他驱动用饱和函数近似（单调性一致）
        $downloadScore = self::supportsMathFunctions()
            ? "({$wd} * LEAST(LOG10(GREATEST(download_count + 1, 1)) / 6, 1))"
            : "({$wd} * (download_count / (download_count + 100000.0)))";

        // Wilson评分归一化（0~1）
        $wilsonScore = "({$wr} * " . self::wilsonScoreExpression() . ")";

        // 关键词相关度评分（LIKE参数绑定，防止SQL注入）
        $like = '%' . $keyword . '%';
        $relevanceScore = "({$wv} * (
            {$wn} * (CASE WHEN name LIKE ? THEN 1 ELSE 0 END)
            + {$ws} * (CASE WHEN summary LIKE ? THEN 1 ELSE 0 END)
            + {$wdsc} * (CASE WHEN description LIKE ? THEN 1 ELSE 0 END)
        ) / ({$wn} + {$ws} + {$wdsc}))";

        return ["({$downloadScore} + {$wilsonScore} + {$relevanceScore})", [$like, $like, $like]];
    }
}
