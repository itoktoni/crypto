<?php

namespace App\Http\Controllers\Core\Web;

use App\Http\Controllers\Core\MasterController;
use App\Http\Requests\Core\UserRequest;
use App\Services\Master\CreateService;
use App\Services\Master\SingleService;
use App\Services\Master\UpdateService;
use App\Traits\UserOperations;
use Plugins\Response;

class UserController extends MasterController
{
    use UserOperations;

    public function __construct(SingleService $service)
    {
        $this->model = $this->getUserModel();
        self::$service = self::$service ?? $service;
        self::$is_core = true;
    }

    protected function beforeForm()
    {
        self::$share = [
            'roles' => $this->getRoles(),
        ];
    }

    public function postCreate(UserRequest $request, CreateService $service)
    {
        $data = $service->save($this->model, $request);
        return Response::redirectBack($data);
    }

    public function postUpdate($code, UserRequest $request, UpdateService $service)
    {
        $data = $service->update($this->model, $request, $code);
        return Response::redirectBack($data);
    }

    public function getTable()
    {
        $data = $this->getData();
        return moduleView(modulePathTable('user', true), [
            'data' => $data,
            'fields' => $this->model::getModel()->getShowField(),
        ]);
    }

    public function changePassword()
    {
        if (request()->method() == 'POST') {
            $this->updateUserPassword(auth()->user(), request()->get('password'));
            return redirect()->route('home');
        }
        return view('auth.change_password')->with($this->share());
    }

    public function getProfile()
    {
        $this->beforeForm();
        return moduleView(modulePathForm(name: 'form', path: 'core.profile'), $this->share([
            'model' => auth()->user(),
        ]));
    }

    public function updateProfile(UserRequest $request, UpdateService $service)
    {
        $data = $service->update($this->model, $request, auth()->id());
        return Response::redirectBack($data);
    }
}