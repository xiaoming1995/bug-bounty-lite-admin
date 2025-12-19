<?php

namespace App\Services;

use App\Models\Report;
use Slowlyo\OwlAdmin\Services\AdminService;

/**
 * 漏洞列表
 *
 * @method Report getModel()
 * @method Report|\Illuminate\Database\Query\Builder query()
 */
class ReportService extends AdminService
{
	protected string $modelName = Report::class;

    public function list()
    {
        $query = $this->listQuery();
        // 👇 在这里添加联表逻辑
        $query->leftJoin('projects', 'reports.project_id', '=', 'projects.id')
            ->select(
                'reports.*',                // 1. 必须保留主表的所有字段，否则模型可能会缺 ID
                'projects.name as project_name',    // 2. 取关联表字段，建议起别名防止冲突
            );
        $list  = $query->paginate(request()->input('perPage', 20));
        $items = $this->formatRows($list->items());
        $total = $list->total();

        return compact('items', 'total');
    }
}
