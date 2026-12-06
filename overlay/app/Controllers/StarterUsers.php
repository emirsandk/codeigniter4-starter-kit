<?php
namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Shield\Models\UserModel;

final class StarterUsers extends BaseController
{
    public function index(): string|ResponseInterface
    {
        // Defense in depth in addition to route filters.
        if (! auth()->loggedIn() || ! auth()->user()->inGroup('admin')) {
            return $this->response->setStatusCode(403)->setBody('Forbidden');
        }
        $model = model(UserModel::class);
        $users = $model->orderBy('id', 'DESC')->paginate(25, 'starter_users');
        return view('starter_users', ['users' => $users, 'pager' => $model->pager]);
    }
}
