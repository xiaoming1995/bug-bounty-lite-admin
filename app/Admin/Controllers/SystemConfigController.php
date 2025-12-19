<?php

namespace App\Admin\Controllers;

use App\Services\SystemConfigService;
use Slowlyo\OwlAdmin\Controllers\AdminController;

/**
 * 系统参数配置
 *
 * @property SystemConfigService $service
 */
class SystemConfigController extends AdminController
{
	protected string $serviceName = SystemConfigService::class;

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
				amis()->TableColumn('config_type', '配置类型'),
				amis()->TableColumn('config_key', '配置键'),
				amis()->TableColumn('config_value', '配置值'),
				amis()->TableColumn('description', '配置描述'),
				amis()->TableColumn('sort_order', '排序顺序'),
				amis()->TableColumn('status', '配置状态'),
				amis()->TableColumn('extra_data', '扩展数据'),
				amis()->TableColumn('created_at', admin_trans('admin.created_at'))->type('datetime')->sortable(),
				amis()->TableColumn('updated_at', admin_trans('admin.updated_at'))->type('datetime')->sortable(),
				$this->rowActions('dialog')
			]);

		return $this->baseList($crud);
	}

	public function form($isEdit = false)
	{
		return $this->baseForm()->body([
			amis()->TextControl('config_type', '配置类型(vulnerability_type:漏洞类型/severity_level:危害等级/project_category:项目分类等)'),
			amis()->TextControl('config_key', '配置键(如:SQL_INJECTION/XSS/CSRF等，用于程序内部识别)'),
			amis()->TextControl('config_value', '配置值(显示名称，如:SQL注入/XSS跨站脚本，用于前端显示)'),
			amis()->TextControl('description', '配置描述'),
			amis()->TextControl('sort_order', '排序顺序(数字越小越靠前)'),
			amis()->TextControl('status', '配置状态(active:启用/inactive:禁用)'),
			amis()->TextControl('extra_data', '扩展数据(JSON格式，存储额外信息如图标、颜色等)'),
		]);
	}

	public function detail()
	{
		return $this->baseDetail()->body([
			amis()->TextControl('id', 'ID')->static(),
			amis()->TextControl('config_type', '配置类型(vulnerability_type:漏洞类型/severity_level:危害等级/project_category:项目分类等)')->static(),
			amis()->TextControl('config_key', '配置键(如:SQL_INJECTION/XSS/CSRF等，用于程序内部识别)')->static(),
			amis()->TextControl('config_value', '配置值(显示名称，如:SQL注入/XSS跨站脚本，用于前端显示)')->static(),
			amis()->TextControl('description', '配置描述')->static(),
			amis()->TextControl('sort_order', '排序顺序(数字越小越靠前)')->static(),
			amis()->TextControl('status', '配置状态(active:启用/inactive:禁用)')->static(),
			amis()->TextControl('extra_data', '扩展数据(JSON格式，存储额外信息如图标、颜色等)')->static(),
			amis()->TextControl('created_at', admin_trans('admin.created_at'))->static(),
			amis()->TextControl('updated_at', admin_trans('admin.updated_at'))->static(),
		]);
	}
}
