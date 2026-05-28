<?php
class DashboardController extends Controller
{
    public function index()
    {
        $this->requireAuth();

        $userModel = new User();

        $this->render('dashboard/index', [
            'totalUsers' => count($userModel->all()),
            'currentRole' => $this->currentUserRole() ?? 'user',
        ]);
    }
}
