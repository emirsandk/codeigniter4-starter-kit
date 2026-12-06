<?php
namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;

final class StarterDashboard extends BaseController
{
    public function index(): string
    {
        return view('starter_dashboard', ['username' => auth()->user()->username ?? 'User']);
    }

    public function language(string $locale): ResponseInterface
    {
        if (in_array($locale, ['en', 'tr'], true)) {
            session()->set('starter_locale', $locale);
        }
        return redirect()->to(site_url('dashboard'));
    }

    public function health(): ResponseInterface
    {
        return $this->response->setJSON(['status' => 'ok']);
    }
}
