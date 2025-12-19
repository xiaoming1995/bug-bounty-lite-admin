<?php

namespace App\Admin\Controllers;

use App\Services\ReportService;
use Slowlyo\OwlAdmin\Controllers\AdminController;

/**
 * 漏洞列表
 *
 * @property ReportService $service
 */
class ReportController extends AdminController
{
	protected string $serviceName = ReportService::class;

    public function index()
    {
        if ($this->actionOfGetData()) {
            return $this->response()->success($this->service->list());
        }

        if ($this->actionOfExport()) {
            return $this->export();
        }

        return $this->response()->success($this->list());
    }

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
				amis()->TableColumn('project_name', '项目名称'),
				amis()->TableColumn('vulnerability_name', '漏洞名称'),
				amis()->TableColumn('vulnerability_impact', '漏洞的危害'),
				amis()->TableColumn('vulnerability_url', '漏洞链接'),
				amis()->TableColumn('severity', '危害等级'),
				amis()->TableColumn('status', '报告状态'),
				amis()->TableColumn('author_id', '提交者ID'),
				amis()->TableColumn('created_at', admin_trans('admin.created_at'))->type('datetime')->sortable(),
				amis()->TableColumn('updated_at', admin_trans('admin.updated_at'))->type('datetime')->sortable(),
				$this->rowActions('dialog')
			]);

		return $this->baseList($crud);
	}

	public function form($isEdit = false)
	{
		return $this->baseForm()->body([
			amis()->TextControl('project_id', '关联项目ID(必填，关联projects表)'),
			amis()->TextControl('vulnerability_name', '漏洞名称(必填，文本输入)'),
			amis()->TextControl('vulnerability_type_id', '关联漏洞类型配置ID(必填，关联system_configs表，config_type=\'vulnerability_type\')'),
			amis()->TextControl('vulnerability_impact', '漏洞的危害(文本输入，描述漏洞可能造成的危害)'),
			amis()->TextControl('self_assessment_id', '危害自评配置ID(关联system_configs表，config_type=severity_level)'),
			amis()->TextControl('vulnerability_url', '漏洞链接(URL格式，指向漏洞相关页面)'),
			amis()->TextControl('vulnerability_detail', '漏洞详情(文本输入，详细描述漏洞情况)'),
			amis()->TextControl('attachment_url', '附件地址(文件上传后的URL，单个文件，后续可扩展为多个)'),
			amis()->TextControl('severity', '危害等级(Low/Medium/High/Critical)'),
			amis()->TextControl('status', '报告状态(Pending/Triaged/Resolved/Closed)'),
			amis()->TextControl('author_id', '提交者ID'),
		]);
	}

	public function detail()
	{
		return $this->baseDetail()->body([
			amis()->TextControl('id', 'ID')->static(),
			amis()->TextControl('project_id', '关联项目ID(必填，关联projects表)')->static(),
			amis()->TextControl('vulnerability_name', '漏洞名称(必填，文本输入)')->static(),
			amis()->TextControl('vulnerability_type_id', '关联漏洞类型配置ID(必填，关联system_configs表，config_type=\'vulnerability_type\')')->static(),
			amis()->TextControl('vulnerability_impact', '漏洞的危害(文本输入，描述漏洞可能造成的危害)')->static(),
			amis()->TextControl('self_assessment_id', '危害自评配置ID(关联system_configs表，config_type=severity_level)')->static(),
			amis()->TextControl('vulnerability_url', '漏洞链接(URL格式，指向漏洞相关页面)')->static(),
			amis()->TextControl('vulnerability_detail', '漏洞详情(文本输入，详细描述漏洞情况)')->static(),
			amis()->TextControl('attachment_url', '附件地址(文件上传后的URL，单个文件，后续可扩展为多个)')->static(),
			amis()->TextControl('severity', '危害等级(Low/Medium/High/Critical)')->static(),
			amis()->TextControl('status', '报告状态(Pending/Triaged/Resolved/Closed)')->static(),
			amis()->TextControl('author_id', '提交者ID')->static(),
			amis()->TextControl('created_at', admin_trans('admin.created_at'))->static(),
			amis()->TextControl('updated_at', admin_trans('admin.updated_at'))->static(),
		]);
	}
}
