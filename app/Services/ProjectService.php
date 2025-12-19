<?php

namespace App\Services;

use App\Models\Project;
use Slowlyo\OwlAdmin\Services\AdminService;

/**
 * 项目管理
 *
 * @method Project getModel()
 * @method Project|\Illuminate\Database\Query\Builder query()
 */
class ProjectService extends AdminService
{
	protected string $modelName = Project::class;
}
