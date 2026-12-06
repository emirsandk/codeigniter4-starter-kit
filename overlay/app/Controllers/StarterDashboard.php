<?php
namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;

final class StarterDashboard extends BaseController
{
    public function index(): string
    {
        return view('starter_dashboard', ['username' => auth()->user()->username ?? 'User']);
    }

    public function health(): ResponseInterface
    {
        return $this->response->setJSON(['status' => 'ok']);
    }
}
