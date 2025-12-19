<?php

namespace App\Admin\Controllers;

use App\Services\ProjectService;
use Slowlyo\OwlAdmin\Controllers\AdminController;

/**
 * 项目管理
 *
 * @property ProjectService $service
 */
class ProjectController extends AdminController
{
	protected string $serviceName = ProjectService::class;

	public function list()
	{
		$crud = $this->baseCRUD()
			->filterTogglable(false)
			->headerToolbar([
				$this->createButton('dialog'),
				...$this->baseHeaderToolBar()
			])
			->columns([
				amis()->TableColumn('id', 'ID')->sortable(),
				amis()->TableColumn('name', '项目名称'),
				amis()->TableColumn('description', '项目描述'),
				amis()->TableColumn('note', '备注'),
				amis()->TableColumn('status', '项目状态(active:活跃/inactive:非活跃)'),
				amis()->TableColumn('created_at', admin_trans('admin.created_at'))->type('datetime')->sortable(),
				amis()->TableColumn('updated_at', admin_trans('admin.updated_at'))->type('datetime')->sortable(),
				$this->rowActions('dialog')
			]);

		return $this->baseList($crud);
	}

	public function form($isEdit = false)
	{
		return $this->baseForm()->body([
			amis()->TextControl('name', '项目名称'),
			amis()->TextControl('description', '项目描述'),
			amis()->TextControl('note', '备注'),
			amis()->TextControl('status', '项目状态(active:活跃/inactive:非活跃)'),
		]);
	}

	public function detail()
	{
		return $this->baseDetail()->body([
			amis()->TextControl('id', 'ID')->static(),
			amis()->TextControl('name', '项目名称')->static(),
			amis()->TextControl('description', '项目描述')->static(),
			amis()->TextControl('note', '备注')->static(),
			amis()->TextControl('status', '项目状态(active:活跃/inactive:非活跃)')->static(),
			amis()->TextControl('created_at', admin_trans('admin.created_at'))->static(),
			amis()->TextControl('updated_at', admin_trans('admin.updated_at'))->static(),
		]);
	}

    /**
     * 详情 获取数据
     *
     * @return string
     */
    public function getShowGetDataPath()
    {
        $path = $this->queryPath;
        if (blank(request()->route()->signatureParameters())) {
            $path .= '/${' . $this->service->primaryKey() . '}';
        }

        return admin_url($path . '?_action=getData');
    }
}
