<?php
namespace App\Http\Controllers\adminweb;
use App\Http\Controllers\Controller;

class DashboardController extends Controller {
    public function index() {
        return view('adminweb.dashboard.index');
    }
}