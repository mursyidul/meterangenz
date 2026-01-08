<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SettingModel;

class StaffSettingController extends Controller
{       
    public function index()
    {
        $data = SettingModel::all();
        return $this->sendResponse($data, 'Daftar setting berhasil diambil');
    }
}
