<?php

namespace App\Http\Controllers;

use App\Staff;
use App\StaffImplementJob;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    // lấy tất cả các nhân viên hiện có
    public function getAllStaff(){
        $listStaff = Staff::all();
        return response()->json($listStaff);
    }
    // lấy nhân viên thực hiện job có id
    public function getStaffImplementJob(string $id) {
        $staffImplementJob = StaffImplementJob::where('job_id',$id)->first();
        $listStaffImplementJob = [];
        if($staffImplementJob){
            $idStaffImplementJob = explode(',',$staffImplementJob->staff_id);
            foreach($idStaffImplementJob as $staffId){
                $listStaffImplementJob[] = Staff::where('id',$staffId)->first();
            }
        }
        return response()->json($listStaffImplementJob);
    }
    
}
