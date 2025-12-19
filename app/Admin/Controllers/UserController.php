<?php

namespace App\Admin\Controllers;

use App\Services\UserService;
use Illuminate\Http\Request;
use Slowlyo\OwlAdmin\Controllers\AdminController;

/**
 * 用户管理
 *
 * @property UserService $service
 */
class UserController extends AdminController
{
	protected string $serviceName = UserService::class;

//    public function index()
//    {
//        // 通过页面标识获取页面结构
//        $schema = admin_pages('dashboard');
//
//        // 返回页面数据
//        return $this->response()->success($schema);
//    }

	public function list()
	{
		$crud = $this->baseCRUD()
			->filterTogglable(false)
			->headerToolbar([
                $this->createButton('dialog','','新增用户'),
				...$this->baseHeaderToolBar()
			])
			->columns([
				amis()->TableColumn('id', 'ID')->sortable(),
				amis()->TableColumn('username', '用户名'),
				amis()->TableColumn('phone', '手机号'),
				amis()->TableColumn('email', '邮箱'),
				amis()->TableColumn('name', '姓名'),
				amis()->TableColumn('created_at', admin_trans('admin.created_at'))->type('datetime')->sortable(),
				amis()->TableColumn('updated_at', admin_trans('admin.updated_at'))->type('datetime')->sortable(),
				$this->rowActions('dialog')
			]);

		return $this->baseList($crud);
	}

	public function form($isEdit = false)
	{
		return $this->baseForm()->body([
			amis()->TextControl('username', '用户名')->required(),
			amis()->TextControl('password', '密码')->required(),
			amis()->TextControl('phone', '手机号'),
			amis()->TextControl('email', '邮箱'),
			amis()->TextControl('name', '姓名'),
		]);
	}

    public function store(Request $request)
    {
        $response = fn($result) => $this->autoResponse($result, admin_trans('admin.save'));
        $password = password_hash($request->input('password'),PASSWORD_DEFAULT);
        $request->merge(['password'=> $password]);

        return $response($this->service->store($request->all()));
    }

	public function detail()
	{
		return $this->baseDetail()->body([
			amis()->TextControl('id', 'ID')->static(),
			amis()->TextControl('username', '用户名')->static(),
			amis()->TextControl('password', '密码(bcrypt加密)')->static(),
			amis()->TextControl('role', '用户角色(whitehat/vendor/admin)')->static(),
			amis()->TextControl('phone', '手机号')->static(),
			amis()->TextControl('email', '邮箱')->static(),
			amis()->TextControl('name', '姓名')->static(),
			amis()->TextControl('created_at', admin_trans('admin.created_at'))->static(),
			amis()->TextControl('updated_at', admin_trans('admin.updated_at'))->static(),
		]);
	}
}
