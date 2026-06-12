<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Member;
use App\Models\Team;

class TeamController extends Controller
{
     public function members(Request $request)
     {
        
       $query = Team::query();

       $members = Member::all();
        

       if ($request->filled('member')) {
    $query->where('member_id', $request->input('member'));

        }

        $teams = $query->latest()->paginate(12);

        

        return view('Team', compact(
            'teams',
            'members'
        ));

            
        


     }    

}
